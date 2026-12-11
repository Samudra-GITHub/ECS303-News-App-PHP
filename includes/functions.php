<?php
// Helper functions used by every page.

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

/** Escape text before printing it in HTML (prevents XSS). */
function e(?string $text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

/** All categories as slug => name, in menu order. */
function get_categories(): array
{
    // 'static' keeps the value between calls, so the database is asked only once per page
    static $cache = null;
    if ($cache === null) {
        $rows = db()->query("SELECT slug, name FROM categories
                             ORDER BY FIELD(slug, 'world', 'technology', 'business', 'education', 'sports'), name")
                    ->fetchAll();
        $cache = array_column($rows, 'name', 'slug');
    }
    return $cache;
}

function category_name(string $slug): string
{
    return get_categories()[$slug] ?? ucfirst($slug);
}

function article_url(array $article): string
{
    // Pretty link by slug, e.g. article.php?slug=my-title (article.php?id=5 also still works)
    return 'article.php?slug=' . urlencode($article['slug']);
}

function category_url(string $slug): string
{
    return 'category.php?slug=' . urlencode($slug);
}

/**
 * The first part of every article-list query, kept in one place so all pages share it.
 * 'summary AS excerpt' renames the column; LEFT JOIN still returns an article
 * even if it has no category or author; COALESCE() supplies a default author name.
 */
const ARTICLE_SELECT = "SELECT a.id, a.slug, a.title, a.summary AS excerpt, a.image, a.published_at, a.is_breaking, a.views,
                               c.slug AS category, COALESCE(u.name, 'Staff Reporter') AS author
                        FROM articles a
                        LEFT JOIN categories c ON c.id = a.category_id
                        LEFT JOIN users u ON u.id = a.author_id
                        WHERE a.status = 'published'";

/**
 * Run ARTICLE_SELECT plus extra SQL (more WHERE conditions and ORDER BY).
 * Values always travel in $params and are bound to the ? marks (prepared statement).
 * $limit and $offset are forced to int by the type declarations, so they are safe to join in.
 */
function fetch_articles(string $extraSql, array $params, int $limit, int $offset = 0): array
{
    $stmt = db()->prepare(ARTICLE_SELECT . $extraSql . ' LIMIT ' . $limit . ' OFFSET ' . $offset);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Get articles, newest first.
 * Options: category (slug), exclude (array of ids), limit (int)
 */
function get_articles(array $options = []): array
{
    $sql = '';
    $params = [];

    if (!empty($options['category'])) {
        $sql .= ' AND c.slug = ?';
        $params[] = $options['category'];
    }
    if (!empty($options['exclude'])) {
        $marks = implode(',', array_fill(0, count($options['exclude']), '?'));
        $sql .= " AND a.id NOT IN ($marks)";
        foreach ($options['exclude'] as $id) {
            $params[] = (int) $id;
        }
    }

    $offset = (int) ($options['offset'] ?? 0);
    return fetch_articles($sql . ' ORDER BY a.published_at DESC', $params, (int) ($options['limit'] ?? 10), $offset);
}

/** Number of published articles in a category (or all, if no slug). */
function count_articles(string $categorySlug = ''): int
{
    $sql = "SELECT COUNT(*) FROM articles a LEFT JOIN categories c ON c.id = a.category_id WHERE a.status = 'published'";
    $params = [];
    if ($categorySlug !== '') {
        $sql .= ' AND c.slug = ?';
        $params[] = $categorySlug;
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return (int) $stmt->fetchColumn();
}

/** Turn a search word into a LIKE pattern. % and _ typed by the user are escaped so they match literally. */
function like_pattern(string $term): string
{
    return '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $term) . '%';
}

/** Search title, summary and body of published articles. */
function search_articles(string $term, int $limit, int $offset = 0): array
{
    $p = like_pattern($term);
    return fetch_articles(' AND (a.title LIKE ? OR a.summary LIKE ? OR a.body LIKE ?) ORDER BY a.published_at DESC',
                          [$p, $p, $p], $limit, $offset);
}

function count_search(string $term): int
{
    $p = like_pattern($term);
    $stmt = db()->prepare("SELECT COUNT(*) FROM articles
                           WHERE status = 'published' AND (title LIKE ? OR summary LIKE ? OR body LIKE ?)");
    $stmt->execute([$p, $p, $p]);
    return (int) $stmt->fetchColumn();
}

/**
 * One published article with its full body, or null if not found.
 * Pass either the numeric id or the slug (text) from the URL.
 */
function get_article(int|string $key): ?array
{
    $column = is_int($key) ? 'a.id' : 'a.slug';   // fixed column names only, the value is bound with ?
    $stmt = db()->prepare("SELECT a.id, a.slug, a.title, a.summary AS excerpt, a.body, a.image, a.published_at,
                                  a.is_breaking, a.views, c.slug AS category,
                                  COALESCE(u.name, 'Staff Reporter') AS author
                           FROM articles a
                           LEFT JOIN categories c ON c.id = a.category_id
                           LEFT JOIN users u ON u.id = a.author_id
                           WHERE $column = ? AND a.status = 'published'");
    $stmt->execute([$key]);
    return $stmt->fetch() ?: null;
}

/** Count one more view for an article (used for the "trending" list). */
function add_view(int $id): void
{
    db()->prepare('UPDATE articles SET views = views + 1 WHERE id = ?')->execute([$id]);
}

/** Split article text at blank lines into <p> paragraphs. e() escapes each one, so the HTML is safe. */
function render_body(string $body): string
{
    $html = '';
    foreach (preg_split('/\R{2,}/', trim($body)) as $para) {
        $html .= '<p>' . nl2br(e(trim($para))) . '</p>';
    }
    return $html;
}

/** Most-viewed articles. */
function get_trending(int $limit = 5): array
{
    return fetch_articles(' ORDER BY a.views DESC', [], $limit);
}

/** Breaking headlines for the ticker. */
function get_breaking(int $limit = 6): array
{
    return fetch_articles(' AND a.is_breaking = 1 ORDER BY a.published_at DESC', [], $limit);
}

/** "Business & Finance!" -> "business-finance" */
function slugify(string $text): string
{
    $slug = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($text)), '-');
    return $slug !== '' ? $slug : 'item';
}

/** "25 minutes ago", "3 hours ago", or a date for older stories. */
function time_ago(string $datetime): string
{
    $seconds = time() - strtotime($datetime);
    if ($seconds < 3600) {
        $m = max(1, (int) floor($seconds / 60));
        return $m . ' min ago';
    }
    if ($seconds < 86400) {
        $h = (int) floor($seconds / 3600);
        return $h . ($h === 1 ? ' hour ago' : ' hours ago');
    }
    return date('j M Y', strtotime($datetime));
}

/** Read a text field from a form. Anything that is not plain text (e.g. field[]=x) becomes ''. */
function post_str(string $key): string
{
    $v = $_POST[$key] ?? '';
    return is_string($v) ? $v : '';
}

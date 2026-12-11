<?php
// Single article page: article.php?slug=my-title (or article.php?id=5)
require_once __DIR__ . '/includes/functions.php';

// Read the slug (or id) from the URL and validate it
$slug = $_GET['slug'] ?? '';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if (is_string($slug) && $slug !== '' && preg_match('/^[a-z0-9-]{1,300}$/', $slug)) {
    $article = get_article($slug);
} elseif ($id) {
    $article = get_article($id);
} else {
    $article = null;
}

if (!$article) {
    http_response_code(404);
    $pageTitle = 'Article not found — ' . SITE_NAME;
    require_once __DIR__ . '/includes/header.php'; ?>
    <main id="main" class="container py-5 text-center">
        <h1 class="page-title">Article not found</h1>
        <p class="text-muted">The story you are looking for does not exist or has been removed.</p>
        <a class="btn btn-dark" href="index.php">Back to homepage</a>
    </main>
    <?php require_once __DIR__ . '/includes/footer.php';
    exit;
}

add_view($article['id']);

$pageTitle = $article['title'] . ' — ' . SITE_NAME;
$activeCategory = $article['category'] ?? '';
$related = get_articles(['category' => $article['category'], 'exclude' => [$article['id']], 'limit' => 3]);
$trending = get_trending(5);
require_once __DIR__ . '/includes/header.php';
?>

<main id="main" class="container py-4 py-lg-5">
    <div class="row g-4 g-lg-5">
        <article class="col-lg-8">
            <nav class="crumbs" aria-label="Breadcrumb">
                <a href="index.php">Home</a> /
                <a href="<?= e(category_url($article['category'])) ?>"><?= e(category_name($article['category'])) ?></a>
            </nav>

            <?= kicker($article) ?>
            <h1 class="article-title"><?= e($article['title']) ?></h1>
            <p class="article-lead"><?= e($article['excerpt']) ?></p>
            <p class="meta article-meta">By <strong><?= e($article['author']) ?></strong> · <?= e(date('j F Y, g:i a', strtotime($article['published_at']))) ?></p>

            <figure class="article-figure">
                <div class="card-img-wrap ratio ratio-16x9">
                    <img src="<?= e($article['image']) ?>" alt="<?= e($article['title']) ?>">
                </div>
            </figure>

            <div class="article-body"><?= render_body($article['body']) ?></div>

            <?php if ($related): ?>
            <section class="category-section">
                <div class="section-head"><h2>More in <?= e(category_name($article['category'])) ?></h2></div>
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    <?php foreach ($related as $r): ?>
                        <div class="col"><?php card_standard($r, false); ?></div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
        </article>

        <aside class="col-lg-4" aria-label="Sidebar">
            <div class="sidebar-sticky">
                <section class="sidebar-box">
                    <h2 class="sidebar-title">Trending now</h2>
                    <ol class="trending list-unstyled mb-0">
                        <?php foreach ($trending as $i => $t): ?>
                            <li class="d-flex gap-3">
                                <span class="trend-number"><?= $i + 1 ?></span>
                                <div>
                                    <a class="trend-title" href="<?= e(article_url($t)) ?>"><?= e($t['title']) ?></a>
                                    <p class="meta mb-0"><?= e(category_name($t['category'])) ?> · <?= number_format($t['views']) ?> reads</p>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            </div>
        </aside>
    </div>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

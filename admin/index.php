<?php
// Admin dashboard: list of all articles (drafts included)
require_once __DIR__ . '/../includes/auth.php';
require_admin();

const PER_PAGE = 12;

$total = (int) db()->query('SELECT COUNT(*) FROM articles')->fetchColumn();
$pages = max(1, (int) ceil($total / PER_PAGE));
$page  = min($pages, max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT)));

$stmt = db()->prepare('SELECT a.id, a.slug, a.title, a.status, a.is_breaking, a.views, a.created_at, a.published_at, c.name AS category, u.name AS author
                       FROM articles a LEFT JOIN categories c ON c.id = a.category_id LEFT JOIN users u ON u.id = a.author_id
                       ORDER BY a.created_at DESC, a.id DESC LIMIT ? OFFSET ?');
$stmt->bindValue(1, PER_PAGE, PDO::PARAM_INT);
$stmt->bindValue(2, ($page - 1) * PER_PAGE, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();

$published = (int) db()->query("SELECT COUNT(*) FROM articles WHERE status = 'published'")->fetchColumn();

$adminTitle = 'Dashboard';
require __DIR__ . '/_header.php';
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="mb-0">Articles</h1>
        <p class="text-muted small mb-0">Welcome, <?= e($_SESSION['admin_name']) ?> · <?= $total ?> total · <?= $published ?> published · <?= $total - $published ?> drafts</p>
    </div>
    <a class="btn btn-dark" href="article_form.php">+ New article</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr><th>Title</th><th class="d-none d-md-table-cell">Category</th><th class="d-none d-lg-table-cell">Author</th><th>Status</th><th class="text-end d-none d-lg-table-cell">Views</th><th class="d-none d-md-table-cell">Date</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $r): ?>
                <tr>
                    <td class="table-title">
                        <?= e($r['title']) ?>
                        <?php if ($r['is_breaking']): ?><span class="badge text-bg-danger ms-1">Breaking</span><?php endif; ?>
                    </td>
                    <td class="d-none d-md-table-cell"><?= e($r['category'] ?? '—') ?></td>
                    <td class="d-none d-lg-table-cell text-nowrap"><?= e($r['author'] ?? '—') ?></td>
                    <td><span class="badge <?= $r['status'] === 'published' ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= e(ucfirst($r['status'])) ?></span></td>
                    <td class="text-end d-none d-lg-table-cell"><?= number_format($r['views']) ?></td>
                    <td class="text-nowrap d-none d-md-table-cell"><?= e(date('j M Y', strtotime($r['published_at'] ?? $r['created_at']))) ?></td>
                    <td class="text-end actions">
                        <a class="btn btn-sm btn-outline-dark" href="../article.php?slug=<?= e(urlencode($r['slug'])) ?>" target="_blank" rel="noopener">View</a>
                        <a class="btn btn-sm btn-outline-dark" href="article_form.php?id=<?= (int) $r['id'] ?>">Edit</a>
                        <form method="post" action="article_toggle.php" class="d-inline">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <input type="hidden" name="page" value="<?= $page ?>">
                            <button class="btn btn-sm btn-outline-secondary" type="submit"><?= $r['status'] === 'published' ? 'Unpublish' : 'Publish' ?></button>
                        </form>
                        <form method="post" action="article_delete.php" class="d-inline"
                              onsubmit="return confirm('Delete this article permanently?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?><tr><td colspan="7" class="text-center text-muted py-4">No articles yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php if ($pages > 1): ?>
<nav class="mt-3" aria-label="Pages"><ul class="pagination justify-content-center">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <li class="page-item <?= $i === $page ? 'active' : '' ?>"><a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a></li>
    <?php endfor; ?>
</ul></nav>
<?php endif; ?>
<?php require __DIR__ . '/_footer.php'; ?>

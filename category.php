<?php
// Category page: category.php?slug=world&page=2
require_once __DIR__ . '/includes/functions.php';

const PER_PAGE = 9;

// Only accept slugs that really exist (whitelist), never trust the URL
$slug = $_GET['slug'] ?? '';
if (!is_string($slug) || !array_key_exists($slug, get_categories())) {
    http_response_code(404);
    $pageTitle = 'Section not found — ' . SITE_NAME;
    require_once __DIR__ . '/includes/header.php'; ?>
    <main id="main" class="container py-5 text-center">
        <h1 class="page-title">Section not found</h1>
        <a class="btn btn-dark" href="index.php">Back to homepage</a>
    </main>
    <?php require_once __DIR__ . '/includes/footer.php';
    exit;
}

$total = count_articles($slug);
$pages = max(1, (int) ceil($total / PER_PAGE));
$page  = min($pages, max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT)));

$articles = get_articles(['category' => $slug, 'limit' => PER_PAGE, 'offset' => ($page - 1) * PER_PAGE]);

$name = category_name($slug);
$pageTitle = $name . ' — ' . SITE_NAME;
$activeCategory = $slug;
require_once __DIR__ . '/includes/header.php';
?>

<main id="main" class="container py-4 py-lg-5">
    <header class="page-head">
        <p class="kicker">Section</p>
        <h1 class="page-title"><?= e($name) ?></h1>
        <p class="meta"><?= $total ?> <?= $total === 1 ? 'story' : 'stories' ?></p>
    </header>

    <?php if (!$articles): ?>
        <p class="text-muted">No stories in this section yet.</p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            <?php foreach ($articles as $a): ?>
                <div class="col"><?php card_standard($a); ?></div>
            <?php endforeach; ?>
        </div>
        <div class="mt-5"><?php pagination($page, $pages, category_url($slug) . '&'); ?></div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

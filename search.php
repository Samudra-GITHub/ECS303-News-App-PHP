<?php
// Search page: search.php?q=school&page=1
require_once __DIR__ . '/includes/functions.php';

const PER_PAGE = 9;

// Clean the search term: trim, limit the length
$q = isset($_GET['q']) && is_string($_GET['q']) ? trim($_GET['q']) : '';
$q = mb_substr($q, 0, 100);
$error = '';

$articles = [];
$total = 0;
if ($q === '') {
    $error = 'Type a word or phrase to search the news.';
} elseif (mb_strlen($q) < 2) {
    $error = 'Please enter at least 2 characters.';
} else {
    $total = count_search($q);
}

$pages = max(1, (int) ceil($total / PER_PAGE));
$page  = min($pages, max(1, (int) filter_input(INPUT_GET, 'page', FILTER_VALIDATE_INT)));
if ($total > 0) {
    $articles = search_articles($q, PER_PAGE, ($page - 1) * PER_PAGE);
}

$searchTerm = $q;   // keeps the text in the search box (header.php)
$pageTitle = ($q !== '' ? 'Search: ' . $q : 'Search') . ' — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
?>

<main id="main" class="container py-4 py-lg-5">
    <header class="page-head">
        <p class="kicker">Search</p>
        <h1 class="page-title"><?= $q !== '' && !$error ? 'Results for “' . e($q) . '”' : 'Search the news' ?></h1>
        <?php if (!$error): ?>
            <p class="meta"><?= $total ?> <?= $total === 1 ? 'result' : 'results' ?></p>
        <?php endif; ?>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-light border"><?= e($error) ?></div>
    <?php elseif (!$articles): ?>
        <p class="text-muted">No stories matched your search. Try a different word.</p>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach (get_categories() as $slug => $name): ?>
                <a class="topic-pill" href="<?= e(category_url($slug)) ?>"><?= e($name) ?></a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
            <?php foreach ($articles as $a): ?>
                <div class="col"><?php card_standard($a); ?></div>
            <?php endforeach; ?>
        </div>
        <div class="mt-5"><?php pagination($page, $pages, 'search.php?q=' . urlencode($q) . '&'); ?></div>
    <?php endif; ?>
</main>

<?php require_once __DIR__ . '/includes/footer.php'; ?>

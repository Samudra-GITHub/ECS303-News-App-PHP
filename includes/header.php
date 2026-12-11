<?php
// Shared top of every public page.
// Before including this file, a page may set: $pageTitle, $activeCategory
require_once __DIR__ . '/auth.php';        // also starts the session
require_once __DIR__ . '/components.php';
$user = current_user();

$pageTitle = $pageTitle ?? SITE_NAME . ' — ' . SITE_TAGLINE;
$activeCategory = $activeCategory ?? '';
$searchTerm = $searchTerm ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e(SITE_TAGLINE) ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body id="top">

<a class="visually-hidden-focusable skip-link" href="#main">Skip to content</a>

<!-- Top bar -->
<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <span><?= e(date('l, j F Y')) ?></span>
        <span class="topbar-links d-flex align-items-center">
            <a href="about.php">About</a>
            <a href="contact.php">Contact</a>
            <a href="admin/login.php">Admin</a>
            <?php if ($user): ?>
                <span class="ms-3 text-white">Hi, <?= e($user['name']) ?></span>
                <form method="post" action="logout.php" class="d-inline ms-3">
                    <?= csrf_field() ?>
                    <button class="topbar-btn" type="submit">Log out</button>
                </form>
            <?php else: ?>
                <a href="login.php">Log in</a>
                <a class="topbar-signup" href="signup.php">Sign up</a>
            <?php endif; ?>
        </span>
    </div>
</div>

<!-- Logo -->
<header class="masthead text-center">
    <div class="container">
        <a class="logo" href="index.php"><?= e(SITE_NAME) ?></a>
        <p class="tagline d-none d-sm-block"><?= e(SITE_TAGLINE) ?></p>
    </div>
</header>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg main-nav sticky-top" aria-label="Main navigation">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <span class="d-lg-none nav-menu-label">Sections</span>

        <div class="collapse navbar-collapse" id="mainMenu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?= $activeCategory === 'home' ? 'active' : '' ?>" href="index.php">Home</a>
                </li>
                <?php foreach (get_categories() as $navSlug => $navName): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= $activeCategory === $navSlug ? 'active' : '' ?>"
                           href="<?= e(category_url($navSlug)) ?>"><?= e($navName) ?></a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <form class="search-form d-flex" action="search.php" method="get" role="search">
                <input class="form-control" type="search" name="q" value="<?= e($searchTerm) ?>"
                       placeholder="Search news" aria-label="Search news" maxlength="100">
                <button class="btn btn-dark" type="submit">Search</button>
            </form>
        </div>
    </div>
</nav>

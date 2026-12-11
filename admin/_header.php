<?php
// Shared top of admin pages. Set $adminTitle before including.
$adminTitle = $adminTitle ?? 'Dashboard';
$flash = take_flash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title><?= e($adminTitle) ?> — <?= e(SITE_NAME) ?> Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../assets/css/style.css" rel="stylesheet">
    <link href="../assets/css/admin.css" rel="stylesheet">
</head>
<body class="admin">
<?php if (is_admin()): ?>
<nav class="navbar admin-bar">
    <div class="container flex-wrap gap-2">
        <a class="navbar-brand" href="index.php"><?= e(SITE_NAME) ?> <small>Admin</small></a>
        <div class="d-flex flex-wrap align-items-center gap-2 gap-sm-3 admin-nav">
            <a class="admin-link" href="index.php">Articles</a>
            <a class="admin-link" href="categories.php">Categories</a>
            <a class="admin-link" href="../index.php" target="_blank" rel="noopener">View site</a>
            <a class="admin-link" href="article_form.php">+ New article</a>
            <form method="post" action="logout.php" class="m-0">
                <?= csrf_field() ?>
                <button class="btn btn-sm btn-outline-light" type="submit">Log out</button>
            </form>
        </div>
    </div>
</nav>
<?php endif; ?>
<div class="container py-4">
<?php if ($flash): ?>
    <div class="alert alert-<?= e($flash['type']) ?>" role="alert"><?= e($flash['message']) ?></div>
<?php endif; ?>

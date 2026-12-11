<?php
$pageTitle = 'About — The Meridian';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main" class="container py-4 py-lg-5">
    <header class="page-head">
        <p class="kicker">About us</p>
        <h1 class="page-title">About <?= e(SITE_NAME) ?></h1>
    </header>
    <div class="static-body">
        <p><?= e(SITE_NAME) ?> is a student-built news portal created for the ECS303 Web Technologies course. It shows how a PHP and MySQL website can publish articles, organise them into sections, and let an editor manage them securely.</p>
        <p>Sections cover World, Technology, Business, Education and Sports. Readers can search stories, browse by section and create an account. Editors use a protected dashboard to write, publish and manage articles and categories.</p>
        <p>All stories on this site are fictional sample content written for the project.</p>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

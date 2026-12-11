<?php
// Publish / unpublish an article (POST only).
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
csrf_check();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id) {
    // Flip the status; set the publish date the first time it goes live
    $stmt = db()->prepare("UPDATE articles
                           SET status = IF(status = 'published', 'draft', 'published'),
                               published_at = IF(status = 'draft' AND published_at IS NULL, NOW(), published_at)
                           WHERE id = ?");
    $stmt->execute([$id]);
    flash('success', 'Article status updated.');
}
header('Location: index.php' . '?page=' . max(1, (int) filter_var(post_str('page'), FILTER_VALIDATE_INT)));
exit;

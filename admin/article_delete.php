<?php
require_once __DIR__ . '/../includes/auth.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
csrf_check();

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
if ($id) {
    $stmt = db()->prepare('SELECT image FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    $image = $stmt->fetchColumn();

    $del = db()->prepare('DELETE FROM articles WHERE id = ?');
    $del->execute([$id]);

    if ($del->rowCount() > 0) {
        // Remove the uploaded picture too (never the built-in placeholder images)
        if ($image && str_starts_with($image, 'uploads/') && is_file(__DIR__ . '/../' . $image)) {
            unlink(__DIR__ . '/../' . $image);
        }
        flash('success', 'Article deleted.');
    } else {
        flash('warning', 'Article not found.');
    }
}
header('Location: index.php');
exit;

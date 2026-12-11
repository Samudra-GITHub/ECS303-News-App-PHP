<?php
// Create a new article, or edit one: article_form.php  /  article_form.php?id=5
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$article = null;

if ($id) {
    $stmt = db()->prepare('SELECT * FROM articles WHERE id = ?');
    $stmt->execute([$id]);
    $article = $stmt->fetch();
    if (!$article) {
        flash('warning', 'Article not found.');
        header('Location: index.php');
        exit;
    }
}

$categoryRows = db()->query('SELECT id, name FROM categories ORDER BY name')->fetchAll();
$categoryIds  = array_column($categoryRows, 'id');

// Values shown in the form (existing article, or empty for a new one)
$old = [
    'title'       => $article['title'] ?? '',
    'category_id' => $article['category_id'] ?? '',
    'summary'     => $article['summary'] ?? '',
    'body'        => $article['body'] ?? '',
    'status'      => $article['status'] ?? 'draft',
    'is_breaking' => $article['is_breaking'] ?? 0,
];
$errors = [];

/** URL-friendly unique slug: "My Title!" -> "my-title" (adds -2, -3 ... if taken). */
function make_slug(string $title, ?int $ignoreId): string
{
    $base = trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-');
    $base = substr($base !== '' ? $base : 'article', 0, 200);
    $slug = $base;
    $n = 2;
    $check = db()->prepare('SELECT COUNT(*) FROM articles WHERE slug = ? AND id <> ?');
    while (true) {
        $check->execute([$slug, $ignoreId ?? 0]);
        if ((int) $check->fetchColumn() === 0) {
            return $slug;
        }
        $slug = $base . '-' . $n++;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    // 1. Read and clean the input
    $old['title']       = trim(post_str('title'));
    $old['category_id'] = (int) filter_var(post_str('category_id'), FILTER_VALIDATE_INT);
    $old['summary']     = trim(post_str('summary'));
    $old['body']        = trim(post_str('body'));
    $old['status']      = post_str('status') === 'published' ? 'published' : 'draft';
    $old['is_breaking'] = isset($_POST['is_breaking']) ? 1 : 0;

    // 2. Validate on the server
    if (mb_strlen($old['title']) < 5 || mb_strlen($old['title']) > 255) {
        $errors['title'] = 'Title must be 5 to 255 characters.';
    }
    if (!in_array($old['category_id'], $categoryIds, true)) {
        $errors['category_id'] = 'Choose a category.';
    }
    if (mb_strlen($old['summary']) < 10 || mb_strlen($old['summary']) > 500) {
        $errors['summary'] = 'Summary must be 10 to 500 characters.';
    }
    if (mb_strlen($old['body']) < 20) {
        $errors['body'] = 'Article text must be at least 20 characters.';
    }

    // Optional picture upload: JPG / PNG / WebP, max 2 MB
    $imagePath = $article['image'] ?? null;
    $file = $_FILES['image'] ?? null;
    if ($file && $file['error'] !== UPLOAD_ERR_NO_FILE) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $mime = $file['error'] === UPLOAD_ERR_OK ? (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) : '';
        if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 2 * 1024 * 1024) {
            $errors['image'] = 'Upload failed or file is larger than 2 MB.';
        } elseif (!isset($allowed[$mime])) {
            $errors['image'] = 'Only JPG, PNG or WebP images are allowed.';
        } else {
            $newImage = 'uploads/' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        }
    }

    // 3. Save only if everything is valid
    if (!$errors) {
        if (isset($newImage)) {
            if (!is_dir(__DIR__ . '/../uploads')) {
                mkdir(__DIR__ . '/../uploads', 0755, true);
            }
            move_uploaded_file($file['tmp_name'], __DIR__ . '/../' . $newImage);
            // Delete the old uploaded picture (never a placeholder)
            if ($imagePath && str_starts_with($imagePath, 'uploads/') && is_file(__DIR__ . '/../' . $imagePath)) {
                unlink(__DIR__ . '/../' . $imagePath);
            }
            $imagePath = $newImage;
        }
        if (!$imagePath) {
            $slugRow = db()->prepare('SELECT slug FROM categories WHERE id = ?');
            $slugRow->execute([$old['category_id']]);
            $imagePath = 'assets/img/' . $slugRow->fetchColumn() . '-1.svg';   // placeholder picture
        }

        $slug = make_slug($old['title'], $id ?: null);

        if ($id) {
            // keep the original publish date; set it the first time the article goes live
            $sql = "UPDATE articles SET category_id = ?, title = ?, slug = ?, summary = ?, body = ?, image = ?,
                           status = ?, is_breaking = ?,
                           published_at = IF(? = 'published', COALESCE(published_at, NOW()), published_at)
                    WHERE id = ?";
            db()->prepare($sql)->execute([$old['category_id'], $old['title'], $slug, $old['summary'], $old['body'],
                $imagePath, $old['status'], $old['is_breaking'], $old['status'], $id]);
            flash('success', 'Article updated.');
        } else {
            $sql = "INSERT INTO articles (category_id, author_id, title, slug, summary, body, image, status, is_breaking, published_at)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, IF(? = 'published', NOW(), NULL))";
            db()->prepare($sql)->execute([$old['category_id'], $_SESSION['admin_id'], $old['title'], $slug,
                $old['summary'], $old['body'], $imagePath, $old['status'], $old['is_breaking'], $old['status']]);
            flash('success', 'Article created.');
        }
        header('Location: index.php');
        exit;
    }
}

$adminTitle = $id ? 'Edit article' : 'New article';
require __DIR__ . '/_header.php';

function field_error(array $errors, string $key): void
{
    if (isset($errors[$key])) {
        echo '<div class="invalid-feedback d-block">' . e($errors[$key]) . '</div>';
    }
}
?>
<h1 class="mb-3"><?= e($adminTitle) ?></h1>

<form method="post" enctype="multipart/form-data" class="card" novalidate>
    <div class="card-body p-4">
        <?= csrf_field() ?>

        <div class="mb-3">
            <label class="form-label" for="title">Headline</label>
            <input class="form-control <?= isset($errors['title']) ? 'is-invalid' : '' ?>" id="title" name="title"
                   maxlength="255" value="<?= e($old['title']) ?>" required>
            <?php field_error($errors, 'title'); ?>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label class="form-label" for="category_id">Category</label>
                <select class="form-select <?= isset($errors['category_id']) ? 'is-invalid' : '' ?>" id="category_id" name="category_id" required>
                    <option value="">Choose…</option>
                    <?php foreach ($categoryRows as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (int) $old['category_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php field_error($errors, 'category_id'); ?>
            </div>
            <div class="col-md-6">
                <label class="form-label" for="status">Status</label>
                <select class="form-select" id="status" name="status">
                    <option value="draft" <?= $old['status'] === 'draft' ? 'selected' : '' ?>>Draft (hidden)</option>
                    <option value="published" <?= $old['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label" for="summary">Summary (shown on cards)</label>
            <textarea class="form-control <?= isset($errors['summary']) ? 'is-invalid' : '' ?>" id="summary" name="summary"
                      rows="2" maxlength="500" required><?= e($old['summary']) ?></textarea>
            <?php field_error($errors, 'summary'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="body">Article text <span class="text-muted fw-normal">(leave a blank line between paragraphs)</span></label>
            <textarea class="form-control <?= isset($errors['body']) ? 'is-invalid' : '' ?>" id="body" name="body"
                      rows="12" required><?= e($old['body']) ?></textarea>
            <?php field_error($errors, 'body'); ?>
        </div>

        <div class="mb-3">
            <label class="form-label" for="image">Picture (JPG, PNG or WebP, max 2 MB)</label>
            <?php if (!empty($article['image'])): ?>
                <div class="mb-2"><img class="admin-thumb" src="../<?= e($article['image']) ?>" alt="Current picture"></div>
            <?php endif; ?>
            <input class="form-control <?= isset($errors['image']) ? 'is-invalid' : '' ?>" type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <?php field_error($errors, 'image'); ?>
            <div class="form-text">Leave empty to keep the current picture (or use a placeholder for new articles).</div>
        </div>

        <div class="form-check mb-4">
            <input class="form-check-input" type="checkbox" id="is_breaking" name="is_breaking" value="1" <?= $old['is_breaking'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_breaking">Breaking news (shows in the red ticker)</label>
        </div>

        <button class="btn btn-dark" type="submit"><?= $id ? 'Save changes' : 'Create article' ?></button>
        <a class="btn btn-outline-dark" href="index.php">Cancel</a>
    </div>
</form>
<?php require __DIR__ . '/_footer.php'; ?>

<?php
// Category management: list, add, edit (?edit=ID), delete.
require_once __DIR__ . '/../includes/auth.php';
require_admin();

$errors = [];
$editId = filter_input(INPUT_GET, 'edit', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
$name = '';

if ($editId) {
    $stmt = db()->prepare('SELECT name FROM categories WHERE id = ?');
    $stmt->execute([$editId]);
    $name = $stmt->fetchColumn();
    if ($name === false) {
        flash('warning', 'Category not found.');
        header('Location: categories.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $action = post_str('action');

    if ($action === 'delete') {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        $count = db()->prepare('SELECT COUNT(*) FROM articles WHERE category_id = ?');
        $count->execute([$id ?: 0]);
        if (!$id) {
            flash('warning', 'Category not found.');
        } elseif ((int) $count->fetchColumn() > 0) {
            // Safe handling: never leave articles without a category
            flash('danger', 'This category still has articles. Move or delete them first.');
        } else {
            db()->prepare('DELETE FROM categories WHERE id = ?')->execute([$id]);
            flash('success', 'Category deleted.');
        }
        header('Location: categories.php');
        exit;
    }

    // add or edit
    $name = trim(post_str('name'));
    $id = $action === 'edit' ? filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : null;

    if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
        $errors[] = 'Category name must be 2 to 100 characters.';
    } else {
        $dup = db()->prepare('SELECT COUNT(*) FROM categories WHERE (name = ? OR slug = ?) AND id <> ?');
        $dup->execute([$name, slugify($name), $id ?: 0]);
        if ((int) $dup->fetchColumn() > 0) {
            $errors[] = 'A category with this name already exists.';
        }
    }

    if (!$errors) {
        if ($action === 'edit' && $id) {
            // Slug stays the same so existing links and menu order keep working
            db()->prepare('UPDATE categories SET name = ? WHERE id = ?')->execute([$name, $id]);
            flash('success', 'Category renamed.');
        } else {
            db()->prepare('INSERT INTO categories (name, slug) VALUES (?, ?)')->execute([$name, slugify($name)]);
            flash('success', 'Category added.');
        }
        header('Location: categories.php');
        exit;
    }
    $editId = $action === 'edit' ? $id : null;
}

$rows = db()->query('SELECT c.id, c.name, c.slug, COUNT(a.id) AS articles
                     FROM categories c LEFT JOIN articles a ON a.category_id = c.id
                     GROUP BY c.id, c.name, c.slug ORDER BY c.name')->fetchAll();

$adminTitle = 'Categories';
require __DIR__ . '/_header.php';
?>
<h1 class="mb-3">Categories</h1>

<?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <form method="post" class="card">
            <div class="card-body">
                <h2 class="h6 mb-3"><?= $editId ? 'Rename category' : 'Add category' ?></h2>
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= $editId ? 'edit' : 'add' ?>">
                <?php if ($editId): ?><input type="hidden" name="id" value="<?= (int) $editId ?>"><?php endif; ?>
                <label class="form-label" for="name">Name</label>
                <input class="form-control mb-3" id="name" name="name" maxlength="100" value="<?= e($name) ?>" required>
                <button class="btn btn-dark" type="submit"><?= $editId ? 'Save' : 'Add' ?></button>
                <?php if ($editId): ?><a class="btn btn-outline-dark" href="categories.php">Cancel</a><?php endif; ?>
            </div>
        </form>
    </div>
    <div class="col-lg-8">
        <div class="card"><div class="table-responsive">
            <table class="table mb-0">
                <thead class="table-light"><tr><th>Name</th><th class="d-none d-sm-table-cell">Slug</th><th class="text-end">Articles</th><th class="text-end">Actions</th></tr></thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="fw-semibold"><?= e($r['name']) ?></td>
                        <td class="text-muted d-none d-sm-table-cell"><?= e($r['slug']) ?></td>
                        <td class="text-end"><?= (int) $r['articles'] ?></td>
                        <td class="text-end text-nowrap">
                            <a class="btn btn-sm btn-outline-dark" href="?edit=<?= (int) $r['id'] ?>">Rename</a>
                            <form method="post" class="d-inline" onsubmit="return confirm('Delete this category?');">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger" type="submit" <?= $r['articles'] > 0 ? 'title="Has articles; will be refused"' : '' ?>>Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div></div>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>

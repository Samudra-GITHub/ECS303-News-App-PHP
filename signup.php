<?php
// Public sign-up. New accounts are ALWAYS readers; the role is never taken from the form.
require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    header('Location: index.php');
    exit;
}

$values = ['name' => '', 'email' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();

    $values['name']  = trim(post_str('name'));
    $values['email'] = trim(post_str('email'));
    $password = post_str('password');
    $confirm  = post_str('confirm_password');

    if (mb_strlen($values['name']) < 2 || mb_strlen($values['name']) > 100) {
        $errors['name'] = 'Name must be 2 to 100 characters.';
    }
    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($values['email']) > 150) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
        $errors['password'] = 'Password must be at least 8 characters and include a letter and a number.';
    }
    if ($password !== $confirm) {
        $errors['confirm_password'] = 'The two passwords do not match.';
    }

    // Unique email check
    if (!isset($errors['email'])) {
        $stmt = db()->prepare('SELECT COUNT(*) FROM users WHERE email = ?');
        $stmt->execute([$values['email']]);
        if ((int) $stmt->fetchColumn() > 0) {
            $errors['email'] = 'An account with this email already exists. Try logging in.';
        }
    }

    if (!$errors) {
        try {
            db()->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'reader')")
                ->execute([$values['name'], $values['email'], password_hash($password, PASSWORD_DEFAULT)]);
            flash('success', 'Account created. You can now log in.');
            header('Location: login.php');
            exit;
        } catch (PDOException $ex) {
            // 23000 = duplicate key: someone registered this email a moment ago
            $errors['email'] = $ex->getCode() === '23000'
                ? 'An account with this email already exists.'
                : 'Could not create the account. Please try again.';
        }
    }
}

$pageTitle = 'Sign up — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';

function err(array $errors, string $k): string
{
    return isset($errors[$k]) ? '<div class="invalid-feedback d-block">' . e($errors[$k]) . '</div>' : '';
}
?>
<main id="main" class="container py-4">
    <div class="auth-card">
        <h1 class="page-title">Create account</h1>
        <p class="text-muted">Join <?= e(SITE_NAME) ?> as a reader.</p>

        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="name">Full name</label>
                <input class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" id="name" name="name" value="<?= e($values['name']) ?>" maxlength="100" required>
                <?= err($errors, 'name') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" type="email" id="email" name="email" value="<?= e($values['email']) ?>" maxlength="150" required>
                <?= err($errors, 'email') ?>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" type="password" id="password" name="password" required>
                <div class="form-text">At least 8 characters, with a letter and a number.</div>
                <?= err($errors, 'password') ?>
            </div>
            <div class="mb-4">
                <label class="form-label" for="confirm_password">Confirm password</label>
                <input class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>" type="password" id="confirm_password" name="confirm_password" required>
                <?= err($errors, 'confirm_password') ?>
            </div>
            <button class="btn btn-dark w-100" type="submit">Sign up</button>
        </form>
        <p class="text-center mt-3 mb-0 small">Already registered? <a href="login.php"><strong>Log in</strong></a></p>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

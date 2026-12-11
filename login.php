<?php
// Public (reader) login. Administrators use admin/login.php.
require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email    = trim(post_str('email'));
    $password = post_str('password');

    if (login_blocked()) {
        $error = 'Too many attempts. Please wait a minute and try again.';
    } elseif ($email === '' || $password === '') {
        $error = 'Enter your email and password.';
    } else {
        $stmt = db()->prepare('SELECT id, name, password FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();

        if ($row && password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION = ['user_id' => (int) $row['id'], 'user_name' => $row['name']];
            header('Location: index.php');
            exit;
        }
        login_failed();
        $error = 'Wrong email or password.';
    }
}

$pageTitle = 'Log in — ' . SITE_NAME;
require_once __DIR__ . '/includes/header.php';
$flash = take_flash();
?>
<main id="main" class="container py-4">
    <div class="auth-card">
        <h1 class="page-title">Log in</h1>
        <p class="text-muted">Welcome back to <?= e(SITE_NAME) ?>.</p>

        <?php if ($flash): ?><div class="alert alert-<?= e($flash['type']) ?> py-2"><?= e($flash['message']) ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>

        <form method="post" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" type="email" id="email" name="email" value="<?= e($email) ?>" required autofocus>
            </div>
            <div class="mb-4">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" type="password" id="password" name="password" required>
            </div>
            <button class="btn btn-dark w-100" type="submit">Log in</button>
        </form>
        <p class="text-center mt-3 mb-0 small">New here? <a href="signup.php"><strong>Create an account</strong></a></p>
    </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>

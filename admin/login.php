<?php
require_once __DIR__ . '/../includes/auth.php';

if (is_admin()) {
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
        $stmt = db()->prepare("SELECT id, name, password FROM users WHERE email = ? AND role = 'admin'");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);          // new session id after login
            $_SESSION = ['admin_id' => (int) $user['id'], 'admin_name' => $user['name']];
            header('Location: index.php');
            exit;
        }

        login_failed();
        $error = 'Wrong email or password.';     // same message for both, on purpose
    }
}

$adminTitle = 'Log in';
require __DIR__ . '/_header.php';
?>
<div class="card login-card">
    <div class="card-body p-4">
        <h1 class="mb-1">Admin login</h1>
        <p class="text-muted small mb-4"><?= e(SITE_NAME) ?> staff only</p>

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
        <p class="text-center mt-3 mb-0 small"><a href="../index.php">&larr; Back to site</a></p>
    </div>
</div>
<?php require __DIR__ . '/_footer.php'; ?>

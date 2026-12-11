<?php
// Admin sessions, CSRF protection and flash messages.
require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

function is_admin(): bool
{
    return isset($_SESSION['admin_id']);
}

/** Put this at the top of every admin page that needs a login. */
function require_admin(): void
{
    if (!is_admin()) {
        header('Location: login.php');
        exit;
    }
}

/** A random secret kept in the session. Forms send it back; a forged request from another site cannot know it (CSRF defence). */
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

/** Stop the request if the token is missing or wrong. hash_equals() compares without leaking timing information. */
function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals(csrf_token(), $sent)) {
        http_response_code(400);
        exit('Invalid form token. Go back, reload the page and try again.');
    }
}

/** One-time message shown after a redirect (e.g. "Article saved"). */
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/** Logged-in reader/member (public site). Separate from the admin session. */
function current_user(): ?array
{
    return isset($_SESSION['user_id']) ? ['id' => $_SESSION['user_id'], 'name' => $_SESSION['user_name']] : null;
}

/** Brake against password guessing: after 5 wrong tries, wait one minute. */
function login_blocked(): bool
{
    return time() < ($_SESSION['locked_until'] ?? 0);
}

function login_failed(): void
{
    $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;
    if ($_SESSION['attempts'] >= 5) {
        $_SESSION['locked_until'] = time() + 60;
        $_SESSION['attempts'] = 0;
    }
}

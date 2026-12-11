<?php
require_once __DIR__ . '/../includes/auth.php';

// Logging out is a POST with a token, so another site cannot log you out.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $_SESSION = [];
    session_destroy();
}
header('Location: login.php');
exit;

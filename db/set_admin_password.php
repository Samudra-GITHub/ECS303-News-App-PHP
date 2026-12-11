<?php
// Set (or create) the admin account password. Run in YOUR OWN terminal:
//   C:\xampp\php\php.exe db\set_admin_password.php
// The password is typed hidden, hashed with password_hash() and never stored in a file.

if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Run this from the command line only."); }

require_once __DIR__ . '/../includes/config.php';

/** Read one line without echoing it (Windows PowerShell, or stty on other systems). */
function ask_hidden(string $prompt): string
{
    echo $prompt;
    if (DIRECTORY_SEPARATOR === '\\') {
        $cmd = 'powershell -NoProfile -Command "$s = Read-Host -AsSecureString; '
             . '[Runtime.InteropServices.Marshal]::PtrToStringAuto([Runtime.InteropServices.Marshal]::SecureStringToBSTR($s))"';
        $line = shell_exec($cmd);
    } else {
        system('stty -echo');
        $line = fgets(STDIN);
        system('stty echo');
    }
    echo "\n";
    return rtrim((string) $line, "\r\n");
}

$email = 'admin@meridian.test';
$pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
               DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

$password = ask_hidden("New password for $email (min 12 characters): ");
$again    = ask_hidden('Type it again: ');

if ($password !== $again) { exit("The two entries do not match. Nothing changed.\n"); }
if (strlen($password) < 12 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password)) {
    exit("Use at least 12 characters, with letters and numbers. Nothing changed.\n");
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ? AND role = 'admin'");
$stmt->execute([$hash, $email]);

if ($stmt->rowCount() === 0) {
    $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES ('Site Admin', ?, ?, 'admin')")
        ->execute([$email, $hash]);
    echo "Admin account created.\n";
} else {
    echo "Admin password updated.\n";
}

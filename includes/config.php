<?php
// Site-wide settings. Database login details are in includes/config.local.php.

define('SITE_NAME', 'The Meridian');
define('SITE_TAGLINE', 'Independent journalism for a curious world');

date_default_timezone_set('Asia/Kolkata');

// Database settings live in includes/config.local.php (private to this computer).
$local = __DIR__ . "/config.local.php";
if (!is_file($local)) {
    exit("Missing includes/config.local.php - copy config.local.example.php and edit it.");
}
foreach (require $local as $key => $value) {
    define($key, $value);
}

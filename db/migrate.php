<?php
// Run once from the command line:  C:\xampp\php\php.exe db\migrate.php
// Safe to run again: it only adds what is missing.
// It extends the existing news_app tables and adds sample data.

if (PHP_SAPI !== 'cli') { http_response_code(403); exit("Run this from the command line only."); }

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/sample_data.php';   // $categories, $sample_articles

$pdo = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
               DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

// 1. New columns on articles (only if missing)
$cols = $pdo->query("SHOW COLUMNS FROM articles")->fetchAll(PDO::FETCH_COLUMN);
if (!in_array('is_breaking', $cols)) {
    $pdo->exec("ALTER TABLE articles ADD is_breaking TINYINT(1) NOT NULL DEFAULT 0");
}
if (!in_array('views', $cols)) {
    $pdo->exec("ALTER TABLE articles ADD views INT NOT NULL DEFAULT 0");
}

// 2. Categories (INSERT IGNORE skips ones that exist, e.g. Technology)
$ins = $pdo->prepare("INSERT IGNORE INTO categories (name, slug) VALUES (?, ?)");
foreach ($categories as $slug => $name) {
    $ins->execute([$name, $slug]);
}

// 3. Admin user: create it with  php db\set_admin_password.php  (no password is kept in this file)
$st = $pdo->query("SELECT id FROM users WHERE role = 'admin' ORDER BY id LIMIT 1");
$adminId = $st->fetchColumn() ?: null;   // sample articles are credited to the admin if one exists

// 4. Sample articles (only when the table is empty)
if ((int) $pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn() === 0) {
    $catIds = $pdo->query("SELECT slug, id FROM categories")->fetchAll(PDO::FETCH_KEY_PAIR);
    $sql = "INSERT INTO articles (category_id, author_id, title, slug, summary, body, image, status, published_at, is_breaking, views)
            VALUES (?, ?, ?, ?, ?, ?, ?, 'published', ?, ?, ?)";
    $ins = $pdo->prepare($sql);
    foreach ($sample_articles as $a) {
        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $a['title']), '-')) . '-' . $a['id'];
        $body = $a['excerpt'] . "\n\nThis is placeholder article text for the course project. "
              . "Replace it from the admin dashboard with the full story.\n\nReported by " . $a['author'] . '.';
        $ins->execute([$catIds[$a['category']], $adminId, $a['title'], $slug, $a['excerpt'], $body,
                       $a['image'], $a['published_at'], $a['is_breaking'], $a['views']]);
    }
    echo "Inserted " . count($sample_articles) . " sample articles\n";
}

echo "Done.\n";

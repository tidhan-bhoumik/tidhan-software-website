<?php
// ============================================================
// Tidhan Software – Database Configuration
// File: config.php  (place in your root folder)
// ============================================================

define('DB_HOST', 'localhost');
define('DB_USER', 'u528845774_Shyamji');          // ← change to your DB username
define('DB_PASS', 'Tidhan@2025');              // ← change to your DB password
define('DB_NAME', 'u528845774_Ramram');

define('SITE_URL',   'https://tidhansolutations.com');
define('UPLOAD_DIR', __DIR__ . '/uploads/blogs/');
define('UPLOAD_URL', SITE_URL . '/uploads/blogs/');

// ─── PDO Connection ───
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('<div style="font-family:sans-serif;padding:30px;color:#c00;background:#fff0f0;border:1px solid #f5c0c0;border-radius:8px;max-width:500px;margin:40px auto;">
        <strong>Database Connection Failed</strong><br><br>
        Please check your <code>config.php</code> database credentials.<br><br>
        <small>' . htmlspecialchars($e->getMessage()) . '</small>
    </div>');
}

// ─── Session helper ───
session_start();

function isLoggedIn(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: admin-login.php');
        exit;
    }
}

// ─── Slug generator ───
function makeSlug(string $str): string {
    $str = strtolower(trim($str));
    $str = preg_replace('/[^a-z0-9\s-]/', '', $str);
    $str = preg_replace('/[\s-]+/', '-', $str);
    return trim($str, '-');
}

// ─── Time ago ───
function timeAgo(string $datetime): string {
    $now  = new DateTime();
    $past = new DateTime($datetime);
    $diff = $now->diff($past);
    if ($diff->y)  return $diff->y  . ' year'  . ($diff->y  > 1 ? 's' : '') . ' ago';
    if ($diff->m)  return $diff->m  . ' month' . ($diff->m  > 1 ? 's' : '') . ' ago';
    if ($diff->d)  return $diff->d  . ' day'   . ($diff->d  > 1 ? 's' : '') . ' ago';
    if ($diff->h)  return $diff->h  . ' hour'  . ($diff->h  > 1 ? 's' : '') . ' ago';
    if ($diff->i)  return $diff->i  . ' min'   . ($diff->i  > 1 ? 's' : '') . ' ago';
    return 'Just now';
}


// Folder (relative to this file) where featured images are stored
define('UPLOAD_DIR', __DIR__ . '/uploads/');
define('UPLOAD_URL', 'uploads/'); // used in <img src="">
 
// Max upload size in bytes (2 MB)
define('MAX_UPLOAD_SIZE', 2 * 1024 * 1024);
 
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
 
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    die('Database connection failed. Please check config.php settings.');
}

// ============================================================
// BLOG DATABASE (admin.tidhansolutions.com) — used by fetch.php
// Paste this block at the VERY END of your existing config.php.
// Nothing above it is changed. If this connection fails, the rest
// of the website keeps working ($blogDb simply stays null).
// ============================================================
define('BLOG_DB_HOST', 'localhost');
define('BLOG_DB_NAME', 'u528845774_admin');
define('BLOG_DB_USER', 'u528845774_admin');
define('BLOG_DB_PASS', 'Shyam@2026#');
define('BLOG_ADMIN_URL', 'https://admin.tidhansolutions.com');   // fallback host for blog images

$blogDb = null;
try {
    $blogDb = new PDO(
        'mysql:host=' . BLOG_DB_HOST . ';dbname=' . BLOG_DB_NAME . ';charset=utf8mb4',
        BLOG_DB_USER,
        BLOG_DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (Throwable $blogDbError) {
    error_log('Blog DB connection failed: ' . $blogDbError->getMessage());
    $blogDb = null;
}
 
session_start();
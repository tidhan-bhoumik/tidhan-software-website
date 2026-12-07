<?php
// Shared helpers used by index.php, admin.php and install.php.
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}
require_once __DIR__ . '/config.php';
define('UPLOAD_DIR', __DIR__ . '/uploads/');

function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
    return $pdo;
}
function q(string $sql, array $params = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($params);
    return $st;
}
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }

function base(): string {
    $d = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
    return rtrim($d, '/');
}
function url(string $path = ''): string { return base() . '/' . ltrim($path, '/'); }
function link_url(string $u): string {
    if ($u === '' || $u === '/') return url('');
    if (preg_match('~^(https?:|tel:|mailto:|#)~i', $u)) return $u;
    return url($u);
}
function file_url(?string $f): string { return $f ? url('uploads/' . $f) : ''; }
function site_origin(): string {
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    return ($https ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
}

function settings_all(): array {
    static $s = null;
    if ($s === null) {
        $s = [];
        try { foreach (q('SELECT k, v FROM settings')->fetchAll() as $r) $s[$r['k']] = $r['v']; } catch (Throwable $e) {}
    }
    return $s;
}
function setting(string $k, string $default = ''): string {
    $s = settings_all();
    return isset($s[$k]) && $s[$k] !== '' ? $s[$k] : $default;
}

function slugify(string $t): string {
    $t = strtolower(trim($t));
    $t = preg_replace('~[^a-z0-9]+~', '-', $t);
    return trim($t, '-') ?: 'item';
}

function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . h(csrf()) . '">'; }
function csrf_ok(): bool {
    return !empty($_POST['csrf']) && !empty($_SESSION['csrf']) && hash_equals($_SESSION['csrf'], (string)$_POST['csrf']);
}

function flash(?string $msg = null, string $type = 'ok') {
    if ($msg !== null) { $_SESSION['flash'] = [$msg, $type]; return null; }
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

// Saves an uploaded file and returns its stored name, or null when nothing was uploaded.
function save_upload(string $field, string $kind = 'image'): ?string {
    if (empty($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) return null;
    $f = $_FILES[$field];
    if ($f['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Upload failed. The file may be larger than the server allows (upload_max_filesize is ' . ini_get('upload_max_filesize') . ').');
    }
    $allowed = $kind === 'video'
        ? ['video/mp4' => 'mp4', 'video/webm' => 'webm']
        : ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif',
           'image/x-icon' => 'ico', 'image/vnd.microsoft.icon' => 'ico'];
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
    if (!isset($allowed[$mime])) {
        throw new RuntimeException('This file type is not allowed (' . $mime . '). Allowed: ' . implode(', ', array_unique($allowed)) . '.');
    }
    $max = $kind === 'video' ? 60 * 1024 * 1024 : 6 * 1024 * 1024;
    if ($f['size'] > $max) throw new RuntimeException('File is too large. Limit is ' . ($max / 1048576) . ' MB.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0755, true);
    $name = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($f['tmp_name'], UPLOAD_DIR . $name)) throw new RuntimeException('Could not save the uploaded file. Check that the uploads folder is writable.');
    return $name;
}
function delete_upload(?string $name): void {
    if ($name && preg_match('~^[a-f0-9]{16}\.[a-z0-9]+$~', $name) && is_file(UPLOAD_DIR . $name)) @unlink(UPLOAD_DIR . $name);
}

// Plain text becomes paragraphs. If the text already contains HTML tags it is output as written.
function rich(?string $t): string {
    $t = (string)$t;
    if ($t === strip_tags($t)) {
        $out = '';
        foreach (preg_split('~\R{2,}~', trim($t)) as $p) if (trim($p) !== '') $out .= '<p>' . nl2br(h(trim($p))) . '</p>';
        return $out;
    }
    return $t;
}

function category_map(bool $onlyActive = true): array {
    $sql = 'SELECT * FROM categories' . ($onlyActive ? ' WHERE active=1' : '') . ' ORDER BY position, name';
    $kids = [];
    foreach (q($sql)->fetchAll() as $c) $kids[(int)$c['parent_id']][] = $c;
    return $kids;
}
function category_ids_under(int $id, array $kids): array {
    $ids = [$id];
    foreach ($kids[$id] ?? [] as $c) $ids = array_merge($ids, category_ids_under((int)$c['id'], $kids));
    return $ids;
}

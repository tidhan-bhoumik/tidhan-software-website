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
    if ($pdo === null && isset($GLOBALS['pdo_override'])) $pdo = $GLOBALS['pdo_override'];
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
function is_https(): bool {
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}
function site_origin(): string {
    $pd = setting('primary_domain');
    if ($pd !== '') return ((setting('force_https') === '1' || is_https()) ? 'https://' : 'http://') . $pd;
    return (is_https() ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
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

// ---- Themes: /themes/<slug>/style.css + theme.json; shared structure lives in /themes/base.css ----
const HOME_SECTIONS = ['hero' => 'Slider or banner', 'categories' => 'Product categories', 'featured' => 'Featured products', 'about' => 'About block', 'cta' => 'Quotation banner'];

function font_pairs(): array {
    return [
        'barlow' => ['name' => 'Barlow Condensed + Barlow', 'q' => 'family=Barlow+Condensed:wght@600;700&family=Barlow:wght@400;500;600',
            'hf' => "'Barlow Condensed','Arial Narrow',sans-serif", 'bf' => "'Barlow',system-ui,sans-serif"],
        'archivo' => ['name' => 'Archivo + Source Sans', 'q' => 'family=Archivo:wght@600;800&family=Source+Sans+3:wght@400;600',
            'hf' => "'Archivo',system-ui,sans-serif", 'bf' => "'Source Sans 3',system-ui,sans-serif"],
        'serif' => ['name' => 'Merriweather + Source Sans', 'q' => 'family=Merriweather:wght@700&family=Source+Sans+3:wght@400;600',
            'hf' => "'Merriweather',Georgia,serif", 'bf' => "'Source Sans 3',system-ui,sans-serif"],
        'plex' => ['name' => 'IBM Plex Sans', 'q' => 'family=IBM+Plex+Sans:wght@400;500;600;700',
            'hf' => "'IBM Plex Sans',system-ui,sans-serif", 'bf' => "'IBM Plex Sans',system-ui,sans-serif"],
    ];
}
function theme_meta(string $slug): array {
    $d = ['name' => ucfirst($slug), 'description' => '', 'primary' => '#1d5c68', 'accent' => '#e0a31b', 'fonts' => 'barlow',
          'header' => 'left', 'hero' => 'full', 'cats' => 'tiles', 'head_bg' => '#ffffff'];
    $f = __DIR__ . '/themes/' . basename($slug) . '/theme.json';
    $m = is_file($f) ? json_decode((string)file_get_contents($f), true) : [];
    return array_merge($d, is_array($m) ? $m : []);
}
function theme_all(): array {
    $out = [];
    foreach (glob(__DIR__ . '/themes/*', GLOB_ONLYDIR) ?: [] as $d) if (is_file($d . '/style.css')) $out[basename($d)] = theme_meta(basename($d));
    return $out;
}
function theme_list(): array { return array_map(fn($m) => $m['name'], theme_all()); }
function theme(): string {
    $all = theme_all();
    $t = setting('theme', 'foundry');
    return isset($all[$t]) ? $t : (array_key_first($all) ?? 'foundry');
}
function font_pair_key(): string {
    $pairs = font_pairs(); $k = setting('font_pair');
    if (isset($pairs[$k])) return $k;
    $t = theme_meta(theme())['fonts'];
    return isset($pairs[$t]) ? $t : 'barlow';
}
// Small drawn preview of a theme's structure and colors (used by the installer and the Design page).
function theme_preview(array $m): string {
    $p = h($m['primary']); $a = h($m['accent']); $hb = h($m['head_bg']);
    $dark = in_array(strtolower($m['head_bg']), ['#ffffff', '#fff'], true) ? false : true;
    $bar = $dark ? '#d9e1e4' : '#14212b'; $nav = $dark ? '#8a979e' : '#9aa6ac';
    $o = '<div style="border:1px solid #d3dad8;background:#fff;border-radius:3px;overflow:hidden">';
    $o .= '<div style="background:' . $hb . ';padding:7px 9px;border-bottom:1px solid #e3e8e6;display:flex;gap:6px;'
        . ($m['header'] === 'center' ? 'flex-direction:column;align-items:center' : 'align-items:center;justify-content:space-between') . '">'
        . '<span style="display:block;width:46px;height:7px;background:' . $bar . '"></span><span style="display:flex;gap:5px"><i style="display:block;width:16px;height:4px;background:' . $nav . '"></i><i style="display:block;width:16px;height:4px;background:' . $nav . '"></i><i style="display:block;width:16px;height:4px;background:' . $nav . '"></i></span></div>';
    if ($m['hero'] === 'split') {
        $o .= '<div style="display:flex;height:62px"><div style="flex:1;background:#eef1f0;padding:10px"><i style="display:block;width:70%;height:7px;background:#14212b;margin-bottom:5px"></i><i style="display:block;width:45%;height:4px;background:#8a979e;margin-bottom:7px"></i><i style="display:block;width:26px;height:9px;background:' . $a . '"></i></div><div style="flex:1;background:' . $p . '"></div></div>';
    } else {
        $o .= '<div style="height:62px;background:linear-gradient(90deg,#14212b 0%,' . $p . ' 100%);padding:10px"><i style="display:block;width:46%;height:7px;background:#fff;margin-bottom:5px"></i><i style="display:block;width:30%;height:4px;background:#c9d3d8;margin-bottom:7px"></i><i style="display:block;width:26px;height:9px;background:' . $a . '"></i></div>';
    }
    if ($m['cats'] === 'rows') {
        $o .= '<div style="padding:8px 9px">';
        for ($i = 0; $i < 3; $i++) $o .= '<div style="display:flex;gap:6px;align-items:center;border-bottom:1px solid #e3e8e6;padding:3px 0"><i style="display:block;width:20px;height:13px;background:' . $p . '"></i><i style="display:block;width:50%;height:4px;background:#53626d"></i></div>';
        $o .= '</div>';
    } else {
        $o .= '<div style="display:flex;gap:4px;padding:8px 9px">';
        for ($i = 0; $i < 4; $i++) $o .= '<i style="display:block;flex:1;height:30px;background:' . $p . '"></i>';
        $o .= '</div>';
    }
    return $o . '</div>';
}
function home_order_all(): array {
    $order = array_values(array_unique(array_filter(array_map('trim', explode(',', setting('home_order', 'hero,categories,featured,about,cta'))), fn($k) => isset(HOME_SECTIONS[$k]))));
    foreach (array_keys(HOME_SECTIONS) as $k) if (!in_array($k, $order, true)) $order[] = $k;
    return $order;
}
function home_layout(): array {
    $hidden = array_map('trim', explode(',', setting('home_hidden')));
    return array_values(array_filter(home_order_all(), fn($k) => !in_array($k, $hidden, true)));
}

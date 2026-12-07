<?php
// Run once: creates the tables, the first admin login and starter content. Delete this file afterwards.
require __DIR__ . '/core.php';
$lock = __DIR__ . '/installed.lock';
$msg = '';
$done = false;
$manual = '';

function install_schema(): void {
    $t = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';
    $sql = [
        "CREATE TABLE IF NOT EXISTS settings (k VARCHAR(60) PRIMARY KEY, v TEXT) $t",
        "CREATE TABLE IF NOT EXISTS admins (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, username VARCHAR(60) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL) $t",
        "CREATE TABLE IF NOT EXISTS categories (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, parent_id INT UNSIGNED NULL,
            name VARCHAR(150) NOT NULL, slug VARCHAR(160) NOT NULL UNIQUE,
            short_desc VARCHAR(255) NOT NULL DEFAULT '', description MEDIUMTEXT NULL, image VARCHAR(60) NULL,
            position INT NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1,
            FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE SET NULL) $t",
        "CREATE TABLE IF NOT EXISTS products (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, category_id INT UNSIGNED NOT NULL,
            name VARCHAR(150) NOT NULL, slug VARCHAR(160) NOT NULL UNIQUE,
            short_desc VARCHAR(255) NOT NULL DEFAULT '', description MEDIUMTEXT NULL, specs TEXT NULL, image VARCHAR(60) NULL,
            featured TINYINT(1) NOT NULL DEFAULT 0, position INT NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT) $t",
        "CREATE TABLE IF NOT EXISTS slides (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL DEFAULT '', subtitle VARCHAR(300) NOT NULL DEFAULT '',
            image VARCHAR(60) NULL, video VARCHAR(60) NULL, button_label VARCHAR(60) NOT NULL DEFAULT '', button_url VARCHAR(255) NOT NULL DEFAULT '',
            position INT NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1) $t",
        "CREATE TABLE IF NOT EXISTS menu_items (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, area ENUM('header','footer') NOT NULL DEFAULT 'header',
            label VARCHAR(80) NOT NULL, url VARCHAR(255) NOT NULL DEFAULT '', parent_id INT UNSIGNED NULL,
            auto_cats TINYINT(1) NOT NULL DEFAULT 0, position INT NOT NULL DEFAULT 0, active TINYINT(1) NOT NULL DEFAULT 1,
            FOREIGN KEY (parent_id) REFERENCES menu_items(id) ON DELETE SET NULL) $t",
        "CREATE TABLE IF NOT EXISTS pages (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, slug VARCHAR(160) NOT NULL UNIQUE, title VARCHAR(200) NOT NULL,
            content MEDIUMTEXT NULL, active TINYINT(1) NOT NULL DEFAULT 1) $t",
        "CREATE TABLE IF NOT EXISTS enquiries (
            id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, phone VARCHAR(30) NOT NULL, email VARCHAR(150) NOT NULL DEFAULT '',
            message TEXT NULL, product_id INT UNSIGNED NULL, status ENUM('new','done') NOT NULL DEFAULT 'new',
            created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL) $t",
    ];
    foreach ($sql as $s) db()->exec($s);
}

function install_seed(string $site, bool $starterCats, string $theme): void {
    $tm = theme_meta($theme);
    $set = [
        'site_name' => $site, 'tagline' => '', 'primary' => $tm['primary'], 'accent' => $tm['accent'], 'font_pair' => '', 'anim' => 'none',
        'home_order' => 'hero,categories,featured,about,cta', 'home_hidden' => '', 'h_categories' => '', 'h_featured' => '', 'cta_title' => '', 'cta_text' => '',
        'primary_domain' => '', 'force_primary' => '', 'force_https' => '',
        'phone' => '', 'whatsapp' => '', 'email' => '', 'address' => '', 'gstin' => '', 'notify_email' => '',
        'footer_about' => '', 'footer_text' => '', 'meta_description' => '',
        'social_facebook' => '', 'social_instagram' => '', 'social_youtube' => '', 'social_linkedin' => '',
        'logo' => '', 'favicon' => '', 'theme' => $theme,
    ];
    foreach ($set as $k => $v) q('INSERT IGNORE INTO settings (k, v) VALUES (?, ?)', [$k, $v]);

    $privacy = "This policy explains how $site collects and uses information when you visit this website or send us an enquiry.\n\n"
        . "Information we collect. When you submit an enquiry we collect the name, phone number, email address and message you provide. Our web server may also record technical details such as your IP address and browser type for security and troubleshooting.\n\n"
        . "How we use it. We use enquiry details only to reply to you, prepare quotations and follow up on your request. We do not sell your personal information.\n\n"
        . "Sharing. We share information with transport or service partners only when needed to fulfil an order you have placed, or when the law requires it.\n\n"
        . "Retention and your choices. We keep enquiries for as long as needed for business and legal purposes. To correct or delete your information, contact us using the details on the Contact page.\n\n"
        . "Cookies. This website uses only the cookie needed for its enquiry form to work.\n\n"
        . "Changes. We may update this policy from time to time. The latest version is always on this page.";
    $terms = "By using this website you agree to these terms.\n\n"
        . "Information on this website. Product descriptions, specifications and images are provided for general guidance. Weights, sizes and grades can vary within industry tolerances. Please confirm exact specifications in a written quotation before ordering.\n\n"
        . "Prices and quotations. Steel prices change frequently. No price on this website is an offer. A price is valid only when given in a written quotation, for the period stated in it.\n\n"
        . "Orders. An order is confirmed only when we accept it in writing. Payment, delivery and cancellation terms are those stated in the quotation or invoice.\n\n"
        . "Intellectual property. The content of this website belongs to $site or its licensors. You may not copy or reuse it without written permission.\n\n"
        . "Liability. We make reasonable efforts to keep this website accurate and available, but we do not guarantee that it is free of errors or interruptions.\n\n"
        . "Governing law. These terms are governed by the laws of India. Disputes are subject to the courts at the location of our registered office.\n\n"
        . "Contact. Questions about these terms can be sent through the Contact page.";
    q('INSERT IGNORE INTO pages (slug, title, content, active) VALUES (?,?,?,0)', ['about', 'About Us', '']);
    q('INSERT IGNORE INTO pages (slug, title, content, active) VALUES (?,?,?,1)', ['privacy-policy', 'Privacy Policy', $privacy]);
    q('INSERT IGNORE INTO pages (slug, title, content, active) VALUES (?,?,?,1)', ['terms-and-conditions', 'Terms and Conditions', $terms]);

    if ((int)q('SELECT COUNT(*) FROM menu_items')->fetchColumn() === 0) {
        $m = 'INSERT INTO menu_items (area, label, url, auto_cats, position, active) VALUES (?,?,?,?,?,?)';
        foreach ([['header', 'Home', '', 0, 1, 1], ['header', 'Products', 'products', 1, 2, 1], ['header', 'About Us', 'page/about', 0, 3, 0], ['header', 'Contact', 'contact', 0, 4, 1],
                  ['footer', 'Home', '', 0, 1, 1], ['footer', 'Products', 'products', 0, 2, 1], ['footer', 'About Us', 'page/about', 0, 3, 0], ['footer', 'Contact', 'contact', 0, 4, 1],
                  ['footer', 'Privacy Policy', 'page/privacy-policy', 0, 5, 1], ['footer', 'Terms and Conditions', 'page/terms-and-conditions', 0, 6, 1]] as $r) q($m, $r);
    }
    if ($starterCats && (int)q('SELECT COUNT(*) FROM categories')->fetchColumn() === 0) {
        $names = ['TMT & Construction Steel', 'Heavy Structure', 'Light & Medium Structure', 'Pipes & Hollow Sections',
                  'Plates, Sheets & Roofing', 'Wire, Mesh & Fencing', 'Scaffolding & Fabrication', 'Fasteners & Small Steel Products'];
        foreach ($names as $i => $n) q('INSERT INTO categories (name, slug, position, active) VALUES (?,?,?,1)', [$n, slugify($n), $i + 1]);
    }
}

function config_php(array $c): string {
    $o = "<?php\n// Database settings. Written by install.php. Edit here if your hosting details change.\n";
    foreach (['DB_HOST' => $c['host'], 'DB_NAME' => $c['name'], 'DB_USER' => $c['user'], 'DB_PASS' => $c['pass']] as $k => $v) $o .= "define('$k', " . var_export($v, true) . ");\n";
    return $o;
}
function db_connect(string $host, string $name, string $user, string $pass): PDO {
    try {
        return new PDO('mysql:host=' . $host . ';dbname=' . $name . ';charset=utf8mb4', $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]);
    } catch (PDOException $e) {
        throw new RuntimeException('Could not connect to the database. Check the host, database name, user and password. (' . $e->getMessage() . ')');
    }
}

$checks = [
    'PHP 8.0 or newer (this server: ' . PHP_VERSION . ')' => version_compare(PHP_VERSION, '8.0.0', '>='),
    'PDO MySQL extension' => extension_loaded('pdo_mysql'),
    'Fileinfo extension (for safe uploads)' => extension_loaded('fileinfo'),
    'uploads folder is writable' => is_dir(UPLOAD_DIR) && is_writable(UPLOAD_DIR),
    'config.php can be written (otherwise you paste it by hand)' => is_writable(__DIR__ . '/config.php') || (!is_file(__DIR__ . '/config.php') && is_writable(__DIR__)),
];

$st = $_SESSION['inst'] ?? [];
$step = (int)($_GET['step'] ?? 1);
$msg = ''; $done = false; $manual = '';
if (is_file($lock)) { $msg = 'This site is already installed. Delete install.php from the server.'; $done = true; }
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $do = (string)($_POST['do'] ?? '');
    try {
        if ($do === 'db') {
            $v = ['host' => trim($_POST['db_host'] ?? ''), 'name' => trim($_POST['db_name'] ?? ''), 'user' => trim($_POST['db_user'] ?? ''), 'pass' => (string)($_POST['db_pass'] ?? '')];
            if ($v['host'] === '' || $v['name'] === '' || $v['user'] === '') throw new RuntimeException('Enter the database host, name and user from your hosting panel.');
            $pdo = db_connect($v['host'], $v['name'], $v['user'], $v['pass']);
            try { if ((int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() > 0) throw new RuntimeException('This database already contains an installed website. Use an empty database.'); }
            catch (PDOException $e) { /* tables do not exist yet, which is expected */ }
            $st['db'] = $v; $_SESSION['inst'] = $st; $step = 2;
        } elseif ($do === 'admin') {
            if (empty($st['db'])) { $step = 1; throw new RuntimeException('Start with the database details.'); }
            $site = trim($_POST['site_name'] ?? ''); $user = trim($_POST['username'] ?? ''); $pass = (string)($_POST['password'] ?? '');
            $st['site'] = $site; $st['user'] = $user; $_SESSION['inst'] = $st; $step = 2;
            if ($site === '' || $user === '') throw new RuntimeException('Enter the business name and an admin username.');
            if (strlen($pass) < 8) throw new RuntimeException('Use an admin password of at least 8 characters.');
            $st['hash'] = password_hash($pass, PASSWORD_DEFAULT); $_SESSION['inst'] = $st; $step = 3;
        } elseif ($do === 'install') {
            if (empty($st['db'])) { $step = 1; throw new RuntimeException('Start with the database details.'); }
            if (empty($st['hash'])) { $step = 2; throw new RuntimeException('Enter the business and admin details.'); }
            $step = 3;
            $theme = (string)($_POST['theme'] ?? '');
            if (!isset(theme_all()[$theme])) throw new RuntimeException('Choose a theme.');
            $d = $st['db'];
            $GLOBALS['pdo_override'] = db_connect($d['host'], $d['name'], $d['user'], $d['pass']);
            install_schema();
            install_seed($st['site'], isset($_POST['starter']), $theme);
            q('INSERT INTO admins (username, password_hash) VALUES (?, ?)', [$st['user'], $st['hash']]);
            $cfg = config_php($d);
            if (@file_put_contents(__DIR__ . '/config.php', $cfg, LOCK_EX) === false) $manual = $cfg;
            elseif (function_exists('opcache_invalidate')) @opcache_invalidate(__DIR__ . '/config.php', true);
            file_put_contents($lock, date('c'));
            unset($_SESSION['inst']);
            $done = true;
            $msg = $manual === '' ? 'Installed. Database connected. Delete install.php from the server, then sign in to the admin panel.'
                : 'Installed, but config.php could not be written. Replace the contents of config.php on the server with the code below, then delete install.php.';
        }
    } catch (Throwable $e) { $msg = $e->getMessage(); }
}
if (!$done) {
    if ($step >= 2 && empty($st['db'])) $step = 1;
    if ($step >= 3 && empty($st['hash'])) $step = 2;
    $step = max(1, min(3, $step));
}
$themes = theme_all();
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Set up website</title>
<style>body{font:16px/1.5 system-ui,sans-serif;background:#f3f5f4;margin:0;padding:36px 16px;color:#14212b}
.box{max-width:<?= $step === 3 && !$done ? '860px' : '520px' ?>;margin:0 auto;background:#fff;border:1px solid #d6dcda;border-radius:4px;padding:28px}
h1{font-size:22px;margin:0 0 4px}.steps{color:#53626d;margin:0 0 10px;font-size:14px}.steps b{color:#1d5c68}
label{display:block;margin:12px 0 4px;font-weight:600}
input[type=text],input[type=password]{width:100%;padding:10px;border:1px solid #b9c2bf;border-radius:3px;font:inherit;box-sizing:border-box}
button{margin-top:20px;background:#1d5c68;color:#fff;border:0;padding:11px 20px;border-radius:3px;font:inherit;cursor:pointer}
.m{padding:10px 12px;background:#fdf3d8;border:1px solid #e0c46a;border-radius:3px;margin:12px 0}a{color:#1d5c68}small{color:#53626d;font-weight:400}
ul.c{list-style:none;padding:0;margin:14px 0 0;font-size:14px}ul.c li{padding:2px 0}.ok{color:#1a7a43}.no{color:#a32727}pre{background:#14212b;color:#e6edf0;padding:12px;overflow:auto;font-size:13px;border-radius:3px}
.tg{display:grid;grid-template-columns:repeat(2,1fr);gap:16px;margin-top:14px}.tc{display:block;margin:0;font-weight:400;cursor:pointer}.tc input{position:absolute;opacity:0}
.tcb{display:block;border:2px solid #d6dcda;border-radius:4px;padding:12px}.tc input:checked+.tcb{border-color:#1d5c68;background:#f1f7f8}.tc input:focus-visible+.tcb{outline:3px solid #e0a31b}
.tcb b{display:block;margin:10px 0 2px}.sw{display:inline-block;width:14px;height:14px;vertical-align:middle;margin-right:4px;border:1px solid #c5ccca}
@media(max-width:700px){.tg{grid-template-columns:1fr}}</style></head>
<body><div class="box"><h1>Set up your website</h1>
<?php if (!$done): ?><p class="steps"><?php foreach ([1 => 'Database', 2 => 'Business and admin', 3 => 'Choose a theme'] as $n => $l): ?><?= $n === $step ? '<b>' . $n . '. ' . h($l) . '</b>' : $n . '. ' . h($l) ?><?= $n < 3 ? ' &nbsp;/&nbsp; ' : '' ?><?php endforeach; ?></p><?php endif; ?>
<?php if ($msg): ?><div class="m"><?= h($msg) ?></div><?php endif; ?>
<?php if ($manual !== ''): ?><pre><?= h($manual) ?></pre><?php endif; ?>
<?php if ($done): ?><p><a href="<?= h(url('admin.php')) ?>">Go to admin panel</a> &nbsp; <a href="<?= h(url('')) ?>">View website</a></p>
<?php elseif ($step === 1): ?>
<ul class="c"><?php foreach ($checks as $l => $ok): ?><li class="<?= $ok ? 'ok' : 'no' ?>"><?= $ok ? 'OK' : 'Problem' ?>: <?= h($l) ?></li><?php endforeach; ?></ul>
<form method="post" autocomplete="off"><input type="hidden" name="do" value="db">
<p class="steps">Enter the backend details from your hosting panel. The connection is tested before anything is saved.</p>
<label>Database host <small>(usually localhost)</small></label><input type="text" name="db_host" value="<?= h($st['db']['host'] ?? 'localhost') ?>" required>
<label>Database name</label><input type="text" name="db_name" value="<?= h($st['db']['name'] ?? '') ?>" required>
<label>Database user</label><input type="text" name="db_user" value="<?= h($st['db']['user'] ?? '') ?>" required>
<label>Database password</label><input type="password" name="db_pass" autocomplete="new-password">
<button type="submit">Test connection and continue</button></form>
<?php elseif ($step === 2): ?>
<form method="post" autocomplete="off"><input type="hidden" name="do" value="admin">
<p class="steps">Database connected. Now the business name and the login for the admin panel.</p>
<label>Business name</label><input type="text" name="site_name" value="<?= h($st['site'] ?? 'Shree Sadguru Steel Agency') ?>" required>
<label>Admin username</label><input type="text" name="username" value="<?= h($st['user'] ?? '') ?>" required>
<label>Admin password <small>(8 characters or more)</small></label><input type="password" name="password" required autocomplete="new-password">
<button type="submit">Continue</button> &nbsp; <a href="?step=1">Back</a></form>
<?php else: ?>
<form method="post"><input type="hidden" name="do" value="install">
<p class="steps">Pick a design. You can switch themes any time in the admin panel and your products and content stay as they are.</p>
<div class="tg"><?php foreach ($themes as $slug => $m): ?>
<label class="tc"><input type="radio" name="theme" value="<?= h($slug) ?>" required<?= $slug === 'foundry' ? ' checked' : '' ?>><span class="tcb"><?= theme_preview($m) ?>
<b><?= h($m['name']) ?></b><span><?= h($m['description']) ?></span><br><span class="sw" style="background:<?= h($m['primary']) ?>"></span><span class="sw" style="background:<?= h($m['accent']) ?>"></span></span></label>
<?php endforeach; ?></div>
<label style="font-weight:400"><input type="checkbox" name="starter" checked> Add starter product categories (you can edit or delete them)</label>
<button type="submit">Install website</button> &nbsp; <a href="?step=2">Back</a></form>
<?php endif; ?>
</div></body></html>

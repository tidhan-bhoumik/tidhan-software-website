<?php
// Run once: creates the tables, the first admin login and starter content. Delete this file afterwards.
require __DIR__ . '/core.php';
$lock = __DIR__ . '/installed.lock';
$msg = '';
$done = false;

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

function install_seed(string $site, bool $starterCats): void {
    $set = [
        'site_name' => $site, 'tagline' => '', 'primary' => '#1d5c68', 'accent' => '#e0a31b',
        'phone' => '', 'whatsapp' => '', 'email' => '', 'address' => '', 'gstin' => '', 'notify_email' => '',
        'footer_about' => '', 'footer_text' => '', 'meta_description' => '',
        'social_facebook' => '', 'social_instagram' => '', 'social_youtube' => '', 'social_linkedin' => '',
        'logo' => '', 'favicon' => '',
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

if (is_file($lock)) {
    $msg = 'This site is already installed. Delete install.php from the server.';
    $done = true;
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $site = trim($_POST['site_name'] ?? '');
    $user = trim($_POST['username'] ?? '');
    $pass = (string)($_POST['password'] ?? '');
    try {
        if ($site === '' || $user === '') throw new RuntimeException('Enter the business name and an admin username.');
        if (strlen($pass) < 8) throw new RuntimeException('Use a password of at least 8 characters.');
        install_schema();
        install_seed($site, isset($_POST['starter']));
        q('INSERT INTO admins (username, password_hash) VALUES (?, ?)', [$user, password_hash($pass, PASSWORD_DEFAULT)]);
        file_put_contents($lock, date('c'));
        $done = true;
        $msg = 'Installed. Delete install.php from the server, then sign in to the admin panel.';
    } catch (PDOException $e) {
        $msg = 'Database error: ' . $e->getMessage() . ' Check the values in config.php.';
    } catch (Throwable $e) {
        $msg = $e->getMessage();
    }
}
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Install</title>
<style>body{font:16px/1.5 system-ui,sans-serif;background:#f3f5f4;margin:0;padding:40px 16px;color:#14212b}
.box{max-width:460px;margin:0 auto;background:#fff;border:1px solid #d6dcda;border-radius:4px;padding:28px}
h1{font-size:22px;margin:0 0 16px}label{display:block;margin:14px 0 4px;font-weight:600}
input[type=text],input[type=password]{width:100%;padding:10px;border:1px solid #b9c2bf;border-radius:3px;font:inherit;box-sizing:border-box}
button{margin-top:20px;background:#1d5c68;color:#fff;border:0;padding:11px 20px;border-radius:3px;font:inherit;cursor:pointer}
.m{padding:10px 12px;background:#fdf3d8;border:1px solid #e0c46a;border-radius:3px;margin-bottom:12px}a{color:#1d5c68}</style></head>
<body><div class="box"><h1>Install website</h1>
<?php if ($msg): ?><div class="m"><?= h($msg) ?></div><?php endif; ?>
<?php if ($done): ?><p><a href="<?= h(url('admin.php')) ?>">Go to admin panel</a></p><?php else: ?>
<form method="post">
<label>Business name</label><input type="text" name="site_name" value="<?= h($_POST['site_name'] ?? 'Shree Sadguru Steel Agency') ?>" required>
<label>Admin username</label><input type="text" name="username" value="<?= h($_POST['username'] ?? '') ?>" required autocomplete="off">
<label>Admin password (8 characters or more)</label><input type="password" name="password" required autocomplete="new-password">
<label><input type="checkbox" name="starter" checked> Add starter product categories (you can edit or delete them)</label>
<button type="submit">Install</button></form><?php endif; ?>
</div></body></html>

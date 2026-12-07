<?php
require __DIR__ . '/core.php';
if (!is_file(__DIR__ . '/installed.lock')) { header('Location: ' . url('install.php')); exit; }
$self = url('admin.php');
const PROTECTED_PAGES = ['about', 'privacy-policy', 'terms-and-conditions'];

function go(string $qs = ''): void { header('Location: ' . url('admin.php') . ($qs !== '' ? '?' . $qs : '')); exit; }

/* ---------- login ---------- */
if (empty($_SESSION['admin'])) {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $fails = (int)($_SESSION['fails'] ?? 0);
        if (!csrf_ok()) $err = 'Session expired. Try again.';
        elseif ($fails >= 5 && time() - (int)($_SESSION['fail_at'] ?? 0) < 120) $err = 'Too many attempts. Wait two minutes and try again.';
        else {
            $u = q('SELECT * FROM admins WHERE username=?', [trim($_POST['username'] ?? '')])->fetch();
            if ($u && password_verify((string)($_POST['password'] ?? ''), $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin'] = (int)$u['id']; $_SESSION['fails'] = 0;
                go();
            }
            $_SESSION['fails'] = $fails + 1; $_SESSION['fail_at'] = time();
            sleep(1);
            $err = 'Wrong username or password.';
        }
    }
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title>Admin sign in</title><style>body{font:16px/1.5 system-ui,sans-serif;background:#eef1f0;margin:0;padding:60px 16px;color:#14212b}
.b{max-width:380px;margin:0 auto;background:#fff;border:1px solid #d3dad8;border-radius:4px;padding:28px}h1{font-size:21px;margin:0 0 14px}
label{display:block;margin:12px 0 4px;font-weight:600}input{width:100%;padding:10px;border:1px solid #aab6b3;border-radius:3px;font:inherit;box-sizing:border-box}
button{margin-top:18px;background:#1d5c68;color:#fff;border:0;padding:11px 20px;border-radius:3px;font:inherit;cursor:pointer;width:100%}.e{background:#fbeaea;border:1px solid #d99a9a;padding:9px 12px;border-radius:3px}</style></head>
<body><div class="b"><h1>Admin sign in</h1><?php if ($err): ?><div class="e"><?= h($err) ?></div><?php endif; ?>
<form method="post"><?= csrf_field() ?><label for="u">Username</label><input id="u" name="username" required autofocus autocomplete="username">
<label for="p">Password</label><input id="p" type="password" name="password" required autocomplete="current-password"><button type="submit">Sign in</button></form></div></body></html><?php
    exit;
}

/* ---------- configuration of editable things ---------- */
// field format: [label, type, required, extra]   extra = options array for select, help text for others
$E = [
    'categories' => ['table' => 'categories', 'title' => 'Categories', 'one' => 'category', 'name' => 'name', 'order' => 'COALESCE(parent_id,0), position, name',
        'list' => ['name' => 'Name', 'parent_id' => 'Parent', 'position' => 'Order', 'active' => 'Shown'],
        'fields' => [
            'name' => ['Name', 'text', true], 'parent_id' => ['Parent category', 'select_cat', false, 'Leave empty for a main category.'],
            'short_desc' => ['Short description', 'text', false, 'One line shown in search results and page descriptions.'],
            'description' => ['Description', 'textarea', false, 'Shown at the top of the category page. Plain text or HTML.'],
            'image' => ['Image', 'image'], 'position' => ['Order', 'number', false, 'Lower numbers show first.'],
            'active' => ['Show on website', 'check'], 'slug' => ['URL slug', 'text', false, 'Leave empty to create it from the name.']]],
    'products' => ['table' => 'products', 'title' => 'Products', 'one' => 'product', 'name' => 'name', 'order' => 'category_id, position, name',
        'list' => ['image' => '', 'name' => 'Name', 'category_id' => 'Category', 'featured' => 'Featured', 'active' => 'Shown'],
        'fields' => [
            'name' => ['Product name', 'text', true], 'category_id' => ['Category', 'select_cat', true],
            'short_desc' => ['Short description', 'text', false, 'One line shown on product cards.'],
            'specs' => ['Specifications', 'textarea', false, 'One per line, like  Grade: Fe 500D  or  Length: 12 m.'],
            'description' => ['Details', 'textarea', false, 'Plain text or HTML. A blank line starts a new paragraph.'],
            'image' => ['Image', 'image'], 'featured' => ['Show on home page', 'check'], 'position' => ['Order', 'number', false, 'Lower numbers show first.'],
            'active' => ['Show on website', 'check'], 'slug' => ['URL slug', 'text', false, 'Leave empty to create it from the name.']]],
    'slides' => ['table' => 'slides', 'title' => 'Home page slides', 'one' => 'slide', 'name' => 'title', 'order' => 'position, id',
        'list' => ['image' => '', 'title' => 'Title', 'position' => 'Order', 'active' => 'Shown'],
        'fields' => [
            'title' => ['Heading', 'text'], 'subtitle' => ['Text under the heading', 'text'],
            'image' => ['Image', 'image', false, 'Use a wide photo, at least 1600 px across. Also used as the video poster.'],
            'video' => ['Video (MP4 or WebM)', 'video', false, 'Optional. Keep it short and under 60 MB. It plays silently on loop.'],
            'button_label' => ['Button text', 'text'], 'button_url' => ['Button link', 'text', false, 'For example: products or contact or a full https:// address.'],
            'position' => ['Order', 'number'], 'active' => ['Show on website', 'check']]],
    'menus' => ['table' => 'menu_items', 'title' => 'Header and footer menus', 'one' => 'menu item', 'name' => 'label', 'order' => 'area, COALESCE(parent_id,0), position, id',
        'list' => ['label' => 'Label', 'area' => 'Where', 'parent_id' => 'Under', 'url' => 'Link', 'position' => 'Order', 'active' => 'Shown'],
        'fields' => [
            'area' => ['Where it appears', 'select', true, ['header' => 'Header', 'footer' => 'Footer']],
            'label' => ['Label', 'text', true], 'url' => ['Link', 'text', false, 'Examples: products, contact, page/about, or a full https:// address. Empty means the home page.'],
            'parent_id' => ['Show under (header dropdown)', 'select_menu', false, 'Only top-level header items can be chosen.'],
            'auto_cats' => ['Fill the dropdown with all product categories', 'check'],
            'position' => ['Order', 'number'], 'active' => ['Show on website', 'check']]],
    'pages' => ['table' => 'pages', 'title' => 'Pages', 'one' => 'page', 'name' => 'title', 'order' => 'title',
        'list' => ['title' => 'Title', 'slug' => 'Address', 'active' => 'Shown'],
        'fields' => [
            'title' => ['Title', 'text', true], 'content' => ['Content', 'textarea', false, 'Plain text or HTML. A blank line starts a new paragraph.'],
            'slug' => ['URL slug', 'text', false, 'Leave empty to create it from the title. Fixed for About, Privacy and Terms pages.'],
            'active' => ['Show on website', 'check']]],
];
$S = [
    'Business' => ['site_name' => ['Business name', 'text'], 'tagline' => ['Tagline (shown when there are no slides)', 'text'], 'logo' => ['Logo', 'image'], 'favicon' => ['Favicon (PNG or ICO, square)', 'image'],
        'meta_description' => ['Home page description for search engines', 'text']],
    'Contact' => ['phone' => ['Phone', 'text'], 'whatsapp' => ['WhatsApp number with country code, digits only', 'text'], 'email' => ['Email', 'email'],
        'notify_email' => ['Send new enquiries to this email (optional)', 'email'], 'address' => ['Address', 'textarea'], 'gstin' => ['GSTIN', 'text']],
    'Footer' => ['footer_about' => ['Short text about the business', 'textarea'], 'footer_text' => ['Extra line in the bottom bar', 'text'],
        'social_facebook' => ['Facebook page link', 'url'], 'social_instagram' => ['Instagram link', 'url'], 'social_youtube' => ['YouTube link', 'url'], 'social_linkedin' => ['LinkedIn link', 'url']],
];

/* ---------- helpers ---------- */
function cat_options(int $exclude = 0): array {
    $kids = [];
    foreach (q('SELECT id, parent_id, name FROM categories ORDER BY position, name')->fetchAll() as $c) $kids[(int)$c['parent_id']][] = $c;
    $out = [];
    $walk = function (int $p, int $d) use (&$walk, &$out, $kids, $exclude) {
        foreach ($kids[$p] ?? [] as $c) {
            if ((int)$c['id'] === $exclude) continue;
            $out[(int)$c['id']] = str_repeat('- ', $d) . $c['name'];
            $walk((int)$c['id'], $d + 1);
        }
    };
    $walk(0, 0);
    return $out;
}
function menu_options(int $exclude = 0): array {
    $out = [];
    foreach (q("SELECT id, label, area FROM menu_items WHERE parent_id IS NULL AND area='header' ORDER BY position, id")->fetchAll() as $m) if ((int)$m['id'] !== $exclude) $out[(int)$m['id']] = $m['label'];
    return $out;
}
function thumb(?string $f): string { return $f ? '<img class="th" src="' . h(file_url($f)) . '" alt="">' : ''; }

/* ---------- page shell ---------- */
function shell_open(string $title, string $active): void {
    $newCount = (int)q("SELECT COUNT(*) FROM enquiries WHERE status='new'")->fetchColumn();
    $nav = ['dashboard' => 'Dashboard', 'enquiries' => 'Enquiries' . ($newCount ? " ($newCount new)" : ''), 'products' => 'Products', 'categories' => 'Categories', 'slides' => 'Home page slides',
            'menus' => 'Menus', 'pages' => 'Pages', 'design' => 'Design and themes', 'domain' => 'Domain', 'settings' => 'Site settings', 'password' => 'Change password'];
    $fl = flash();
    ?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title><?= h($title) ?> | Admin</title>
<style>
*{box-sizing:border-box}body{margin:0;font:15px/1.5 system-ui,-apple-system,'Segoe UI',sans-serif;color:#14212b;background:#eef1f0;display:flex;min-height:100vh}
aside{width:230px;background:#14212b;color:#cfd8dc;padding:18px 0;flex-shrink:0}aside .t{padding:0 18px 14px;font-weight:700;color:#fff;font-size:17px}
aside a{display:block;padding:9px 18px;color:#cfd8dc;text-decoration:none}aside a:hover{background:#1f3140}aside a.on{background:#1d5c68;color:#fff}
aside form{padding:8px 18px}aside button{background:none;border:1px solid #4b5f6d;color:#cfd8dc;padding:7px 12px;border-radius:3px;cursor:pointer;width:100%}
main{flex:1;padding:26px;min-width:0}h1{font-size:23px;margin:0 0 16px}h2{font-size:17px;margin:22px 0 8px}
.card{background:#fff;border:1px solid #d3dad8;border-radius:4px;padding:18px;margin-bottom:18px}
table{width:100%;border-collapse:collapse;background:#fff;border:1px solid #d3dad8}th,td{text-align:left;padding:8px 10px;border-bottom:1px solid #e3e8e6;vertical-align:middle}
th{background:#f6f8f7;font-size:13px}.th{width:54px;height:40px;object-fit:cover;border-radius:2px}
.btn,button.btn{display:inline-block;background:#1d5c68;color:#fff;border:0;padding:8px 15px;border-radius:3px;font:inherit;cursor:pointer;text-decoration:none}
.btn.s{background:#fff;color:#1d5c68;border:1px solid #1d5c68}.btn.d{background:#fff;color:#a32727;border:1px solid #a32727}
label.f{display:block;margin:0 0 14px;font-weight:600}label.f small{display:block;font-weight:400;color:#53626d}
input[type=text],input[type=email],input[type=url],input[type=number],input[type=password],input[type=search],select,textarea{width:100%;max-width:640px;padding:9px 10px;border:1px solid #aab6b3;border-radius:3px;font:inherit;display:block;margin-top:4px;background:#fff}
textarea{min-height:130px}input[type=color]{width:70px;height:38px;padding:2px;margin-top:4px;display:block}.chk{font-weight:600;display:flex;gap:8px;align-items:center;margin-bottom:14px}
.m{padding:10px 14px;border-radius:3px;margin-bottom:16px;border:1px solid}.m.ok{background:#e8f4ec;border-color:#8cc29d}.m.err{background:#fbeaea;border-color:#d99a9a}
.row{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:14px}.row form{margin:0}.muted{color:#53626d}.ok{color:#1a7a43}.no{color:#a32727}
.cur{margin:6px 0}.cur img{max-height:90px;border:1px solid #d3dad8}.cur label{font-weight:400}
.stats{display:flex;gap:14px;flex-wrap:wrap;margin-bottom:18px}.stat{background:#fff;border:1px solid #d3dad8;border-radius:4px;padding:14px 20px;min-width:140px}.stat b{font-size:26px;display:block}
ul.chk-list{list-style:none;padding:0;margin:0}ul.chk-list li{padding:6px 0;border-bottom:1px solid #eef1f0}
@media(max-width:800px){body{display:block}aside{width:auto}aside a{display:inline-block}main{padding:16px}table{display:block;overflow-x:auto}}
</style></head><body>
<aside><div class="t">Admin panel</div>
<?php foreach ($nav as $k => $l): ?><a href="<?= h(url('admin.php?s=' . $k)) ?>"<?= $k === $active ? ' class="on"' : '' ?>><?= h($l) ?></a><?php endforeach; ?>
<a href="<?= h(url('')) ?>" target="_blank" rel="noopener">View website</a>
<form method="post" action="<?= h(url('admin.php?s=logout')) ?>"><?= csrf_field() ?><button type="submit">Sign out</button></form></aside>
<main><h1><?= h($title) ?></h1><?php if ($fl): ?><div class="m <?= $fl[1] === 'ok' ? 'ok' : 'err' ?>"><?= h($fl[0]) ?></div><?php endif;
}
function shell_close(): void { echo '</main></body></html>'; }

/* ---------- routing ---------- */
$s = $_GET['s'] ?? 'dashboard';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
if ($isPost && !csrf_ok()) { flash('Your session expired. Please try again.', 'err'); go('s=' . urlencode($s)); }

if ($s === 'logout' && $isPost) { $_SESSION = []; session_regenerate_id(true); go(); }

/* ----- dashboard ----- */
if ($s === 'dashboard') {
    shell_open('Dashboard', 'dashboard');
    $c = fn($sql) => (int)q($sql)->fetchColumn();
    $page = fn($slug) => q('SELECT * FROM pages WHERE slug=?', [$slug])->fetch();
    $priv = $page('privacy-policy'); $terms = $page('terms-and-conditions'); $about = $page('about');
    $checks = [
        'Favicon uploaded (Site settings)' => setting('favicon') !== '',
        'Logo uploaded (Site settings)' => setting('logo') !== '',
        'Phone and email added (Site settings)' => setting('phone') !== '' && setting('email') !== '',
        'Privacy policy page written and shown' => $priv && $priv['active'] && trim($priv['content']) !== '',
        'Terms and conditions page written and shown' => $terms && $terms['active'] && trim($terms['content']) !== '',
        'About page written and shown' => $about && $about['active'] && trim($about['content']) !== '',
        'At least one product category' => $c('SELECT COUNT(*) FROM categories WHERE active=1') > 0,
        'At least one product' => $c('SELECT COUNT(*) FROM products WHERE active=1') > 0,
        'Home page slide with image or video' => $c("SELECT COUNT(*) FROM slides WHERE active=1 AND (image IS NOT NULL OR video IS NOT NULL)") > 0,
        'Custom domain saved (Domain page)' => setting('primary_domain') !== '',
        'install.php deleted from the server' => !is_file(__DIR__ . '/install.php'),
    ];
    ?>
<div class="stats"><div class="stat"><b><?= $c("SELECT COUNT(*) FROM enquiries WHERE status='new'") ?></b>New enquiries</div>
<div class="stat"><b><?= $c('SELECT COUNT(*) FROM products') ?></b>Products</div>
<div class="stat"><b><?= $c('SELECT COUNT(*) FROM categories') ?></b>Categories</div></div>
<div class="card"><h2 style="margin-top:0">Before launch</h2><ul class="chk-list">
<?php foreach ($checks as $l => $ok): ?><li><span class="<?= $ok ? 'ok' : 'no' ?>"><?= $ok ? 'Done' : 'To do' ?></span> &nbsp; <?= h($l) ?></li><?php endforeach; ?>
<li><span class="muted">Check in hosting panel</span> &nbsp; SSL certificate active for the domain</li></ul></div>
<?php
    shell_close(); exit;
}

/* ----- enquiries ----- */
if ($s === 'enquiries') {
    if ($isPost) {
        $id = (int)($_POST['id'] ?? 0);
        if (isset($_POST['delete'])) { q('DELETE FROM enquiries WHERE id=?', [$id]); flash('Enquiry deleted.'); }
        else { q("UPDATE enquiries SET status=IF(status='new','done','new') WHERE id=?", [$id]); flash('Enquiry updated.'); }
        go('s=enquiries');
    }
    shell_open('Enquiries', 'enquiries');
    $rows = q('SELECT e.*, p.name AS pname FROM enquiries e LEFT JOIN products p ON p.id=e.product_id ORDER BY e.id DESC LIMIT 300')->fetchAll();
    if (!$rows) echo '<div class="card muted">No enquiries yet.</div>';
    else {
        echo '<table><tr><th>Date</th><th>Name</th><th>Phone / email</th><th>Product</th><th>Message</th><th>Status</th><th></th></tr>';
        foreach ($rows as $r) {
            echo '<tr><td>' . h(date('d M Y, H:i', strtotime($r['created_at']))) . '</td><td>' . h($r['name']) . '</td><td><a href="tel:' . h(preg_replace('~[^\d+]~', '', $r['phone'])) . '">' . h($r['phone']) . '</a>'
                . ($r['email'] ? '<br><a href="mailto:' . h($r['email']) . '">' . h($r['email']) . '</a>' : '') . '</td><td>' . h($r['pname'] ?? '') . '</td><td style="max-width:320px">' . nl2br(h($r['message'])) . '</td>'
                . '<td>' . ($r['status'] === 'new' ? '<b>New</b>' : 'Done') . '</td><td><form method="post" class="row" style="margin:0">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$r['id'] . '">'
                . '<button class="btn s" type="submit">' . ($r['status'] === 'new' ? 'Mark done' : 'Reopen') . '</button><button class="btn d" name="delete" value="1" type="submit" onclick="return confirm(\'Delete this enquiry?\')">Delete</button></form></td></tr>';
        }
        echo '</table>';
    }
    shell_close(); exit;
}

/* ----- design and themes ----- */
if ($s === 'design') {
    if ($isPost) {
        try {
            $set = function (string $k, string $v) { q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v=VALUES(v)', [$k, $v]); };
            if (isset($_POST['apply_theme'])) {
                $all = theme_all(); $slug = (string)$_POST['apply_theme'];
                if (!isset($all[$slug])) throw new RuntimeException('Choose a valid theme.');
                $set('theme', $slug);
                if (isset($_POST['reset_look'])) { $set('primary', $all[$slug]['primary']); $set('accent', $all[$slug]['accent']); $set('font_pair', ''); }
                flash('Theme applied. Your products, pages and settings are unchanged.');
            } else {
                foreach (['primary' => 'Main color', 'accent' => 'Highlight color'] as $k => $l) {
                    $v = trim((string)($_POST[$k] ?? ''));
                    if (!preg_match('~^#[0-9a-fA-F]{6}$~', $v)) throw new RuntimeException("$l must be a valid color.");
                    $set($k, $v);
                }
                $fpv = (string)($_POST['font_pair'] ?? '');
                if ($fpv !== '' && !isset(font_pairs()[$fpv])) throw new RuntimeException('Choose a valid font pairing.');
                $set('font_pair', $fpv);
                $an = (string)($_POST['anim'] ?? 'none');
                if (!in_array($an, ['none', 'fade', 'reveal'], true)) throw new RuntimeException('Choose a valid animation option.');
                $set('anim', $an);
                $ord = $_POST['sec_order'] ?? []; $keys = array_keys(HOME_SECTIONS);
                usort($keys, fn($x, $y) => ((int)($ord[$x] ?? 99)) <=> ((int)($ord[$y] ?? 99)));
                $hidden = array_values(array_filter($keys, fn($k) => empty($_POST['sec_show'][$k])));
                $set('home_order', implode(',', $keys)); $set('home_hidden', implode(',', $hidden));
                foreach (['h_categories', 'h_featured', 'cta_title', 'cta_text'] as $k) $set($k, mb_substr(trim((string)($_POST[$k] ?? '')), 0, 160));
                flash('Design saved.');
            }
        } catch (Throwable $ex) { flash($ex->getMessage(), 'err'); }
        go('s=design');
    }
    shell_open('Design and themes', 'design');
    $cur = theme();
    echo '<div class="card"><h2 style="margin-top:0">Theme</h2><p class="muted">A theme changes the layout and look of the website. Your products, categories, pages and settings stay as they are.</p><div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:16px">';
    foreach (theme_all() as $slug => $m) {
        echo '<form method="post" style="border:2px solid ' . ($slug === $cur ? '#1d5c68' : '#d3dad8') . ';border-radius:4px;padding:12px;background:#fff">' . csrf_field() . theme_preview($m)
            . '<b style="display:block;margin:10px 0 2px">' . h($m['name']) . ($slug === $cur ? ' (in use)' : '') . '</b><span class="muted" style="font-size:13px">' . h($m['description']) . '</span>'
            . '<label class="chk" style="font-weight:400;margin:10px 0 0"><input type="checkbox" name="reset_look" value="1" checked> Also use its colors and fonts</label>'
            . '<button class="btn' . ($slug === $cur ? ' s' : '') . '" style="margin-top:10px" name="apply_theme" value="' . h($slug) . '" type="submit">' . ($slug === $cur ? 'Apply again' : 'Use this theme') . '</button></form>';
    }
    echo '</div></div><form method="post">' . csrf_field();
    echo '<div class="card"><h2 style="margin-top:0">Colors and fonts</h2>'
        . '<label class="f">Main color<input type="color" name="primary" value="' . h(setting('primary', theme_meta($cur)['primary'])) . '"></label>'
        . '<label class="f">Button and highlight color<input type="color" name="accent" value="' . h(setting('accent', theme_meta($cur)['accent'])) . '"></label>'
        . '<label class="f">Fonts<select name="font_pair"><option value="">Theme default (' . h(font_pairs()[theme_meta($cur)['fonts']]['name'] ?? '') . ')</option>';
    foreach (font_pairs() as $k => $fpair) echo '<option value="' . h($k) . '"' . (setting('font_pair') === $k ? ' selected' : '') . '>' . h($fpair['name']) . '</option>';
    echo '</select></label></div>';
    echo '<div class="card"><h2 style="margin-top:0">Animation</h2><label class="f">Page motion<small>Off by default. Both options are gentle and switch themselves off for visitors who have reduced motion turned on.</small><select name="anim">';
    foreach (['none' => 'None', 'fade' => 'Soft fade-in when a page opens', 'reveal' => 'Sections slide in softly as you scroll'] as $k => $l) echo '<option value="' . $k . '"' . (setting('anim', 'none') === $k ? ' selected' : '') . '>' . h($l) . '</option>';
    echo '</select></label></div>';
    echo '<div class="card"><h2 style="margin-top:0">Home page sections</h2><p class="muted">Set the order with numbers (1 shows first) and untick a section to hide it.</p><table><tr><th>Section</th><th>Show</th><th>Order</th></tr>';
    $hid = array_map('trim', explode(',', setting('home_hidden')));
    foreach (home_order_all() as $n => $k) echo '<tr><td>' . h(HOME_SECTIONS[$k]) . '</td><td><input type="checkbox" name="sec_show[' . $k . ']" value="1"' . (in_array($k, $hid, true) ? '' : ' checked') . '></td><td><input type="number" name="sec_order[' . $k . ']" value="' . ($n + 1) . '" style="width:80px"></td></tr>';
    echo '</table><div style="height:14px"></div>'
        . '<label class="f">Heading above the categories<small>Leave empty for: Our products</small><input type="text" name="h_categories" value="' . h(setting('h_categories')) . '"></label>'
        . '<label class="f">Heading above featured products<small>Leave empty for: Featured products</small><input type="text" name="h_featured" value="' . h(setting('h_featured')) . '"></label>'
        . '<label class="f">Quotation banner heading<small>Leave empty for: Need a quotation?</small><input type="text" name="cta_title" value="' . h(setting('cta_title')) . '"></label>'
        . '<label class="f">Quotation banner text<small>Leave empty for the default line</small><input type="text" name="cta_text" value="' . h(setting('cta_text')) . '"></label>'
        . '<p class="muted">Slides, categories, products, menus and pages are edited from their own sections in the left menu. When you are logged in, an "Edit this page" button also shows on each website page.</p></div>'
        . '<button class="btn" type="submit">Save design</button></form>';
    shell_close(); exit;
}

/* ----- domain ----- */
if ($s === 'domain') {
    $curHost = strtolower(preg_replace('~:\d+$~', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
    $ip = (string)($_SERVER['SERVER_ADDR'] ?? '');
    $norm = function (string $d): string { $d = strtolower(trim($d)); $d = preg_replace('~^https?://~', '', $d); return rtrim(explode('/', $d)[0], '.'); };
    $valid = fn(string $d) => $d === 'localhost' || (bool)preg_match('~^([a-z0-9]([a-z0-9-]*[a-z0-9])?\.)+[a-z]{2,}$~', $d);
    if ($isPost) {
        try {
            $d = $norm((string)($_POST['domain'] ?? ''));
            if (isset($_POST['check'])) {
                if (!$valid($d)) throw new RuntimeException('Enter a domain like www.example.com');
                $ips = @gethostbynamel($d) ?: [];
                if (!$ips) flash($d . ' does not resolve yet. Add the DNS records below and wait a while (it can take from a few minutes to a day).', 'err');
                elseif ($ip !== '' && in_array($ip, $ips, true)) flash($d . ' points to this server (' . implode(', ', $ips) . '). DNS is ready.');
                else flash($d . ' resolves to ' . implode(', ', $ips) . ', but this server is ' . ($ip ?: 'unknown') . '. If you use Cloudflare or another proxy this is normal; otherwise update the DNS A record.', 'err');
            } else {
                $force = isset($_POST['force_primary']); $https = isset($_POST['force_https']);
                if ($d !== '' && !$valid($d)) throw new RuntimeException('Enter a domain like www.example.com');
                if ($force && $d === '') throw new RuntimeException('Enter the main domain before turning on redirects.');
                if ($force && $d !== $curHost && !isset($_POST['skip_dns'])) {
                    $ips = @gethostbynamel($d) ?: [];
                    if (!$ips || ($ip !== '' && !in_array($ip, $ips, true))) throw new RuntimeException('Redirects are not turned on because ' . $d . ' does not point to this server yet. Fix DNS first, or tick the proxy box if you use Cloudflare.');
                }
                if ($https && !is_https()) throw new RuntimeException('Open this admin page over https first, then turn on "Always use https". Otherwise you could lock yourself out.');
                foreach (['primary_domain' => $d, 'force_primary' => $force ? '1' : '', 'force_https' => $https ? '1' : ''] as $k => $v) q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v=VALUES(v)', [$k, $v]);
                flash('Domain settings saved.');
            }
        } catch (Throwable $ex) { flash($ex->getMessage(), 'err'); }
        go('s=domain');
    }
    shell_open('Domain', 'domain');
    echo '<div class="card"><p>You are viewing the site on <b>' . h($curHost) . '</b>. This server\'s address is <b>' . h($ip ?: 'unknown') . '</b>'
        . ($ip !== '' && !filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) ? ' (a private address, so copy the public IP from your hosting panel)' : '') . '.</p>'
        . '<h2 style="margin-top:0">Connect a domain</h2><ol><li>In your hosting panel, add the domain to this website (look for Domains, Addon domain or Parked domain). A website folder cannot do this step by itself.</li>'
        . '<li>At your domain registrar, create an <b>A record</b> for <b>@</b> and for <b>www</b> pointing to the server address above. If your host gave you nameservers, set those instead.</li>'
        . '<li>Wait for DNS to update, press Check below, then save your main domain here.</li></ol></div>';
    echo '<form method="post" class="card">' . csrf_field()
        . '<label class="f">Main domain<small>The one address visitors should always end up on, for example www.example.com</small><input type="text" name="domain" value="' . h(setting('primary_domain')) . '" placeholder="www.example.com"></label>'
        . '<label class="chk"><input type="checkbox" name="force_primary" value="1"' . (setting('force_primary') === '1' ? ' checked' : '') . '> Send visitors from any other address (like the non-www version) to the main domain</label>'
        . '<label class="chk"><input type="checkbox" name="force_https" value="1"' . (setting('force_https') === '1' ? ' checked' : '') . '> Always use https (only turn on after the SSL certificate works)</label>'
        . '<label class="chk"><input type="checkbox" name="skip_dns" value="1"> I use Cloudflare or another proxy, so skip the DNS address check</label>'
        . '<div class="row"><button class="btn" type="submit">Save</button><button class="btn s" name="check" value="1" type="submit">Check DNS</button></div>'
        . '<p class="muted">The sitemap and robots.txt use the main domain. The admin panel is never redirected, so you cannot lock yourself out of it.</p></form>';
    shell_close(); exit;
}

/* ----- settings ----- */
if ($s === 'settings') {
    if ($isPost) {
        $newFiles = [];
        try {
            $vals = [];
            foreach ($S as $group) foreach ($group as $k => [$label, $type]) {
                if ($type === 'image') {
                    $up = save_upload('f_' . $k, 'image');
                    if ($up) { $newFiles[$k] = $up; $vals[$k] = $up; }
                    elseif (isset($_POST['remove_' . $k])) $vals[$k] = '';
                    continue;
                }
                $v = trim((string)($_POST[$k] ?? ''));
                if ($type === 'theme' && !isset(theme_list()[$v])) throw new RuntimeException('Choose a valid theme.');
                if ($type === 'color' && !preg_match('~^#[0-9a-fA-F]{6}$~', $v)) throw new RuntimeException("$label must be a valid color.");
                if ($type === 'email' && $v !== '' && !filter_var($v, FILTER_VALIDATE_EMAIL)) throw new RuntimeException("$label is not a valid email address.");
                if ($type === 'url' && $v !== '' && !preg_match('~^https?://~i', $v)) throw new RuntimeException("$label must start with http:// or https://");
                if ($k === 'whatsapp') $v = preg_replace('~\D~', '', $v);
                if ($k === 'site_name' && $v === '') throw new RuntimeException('Business name cannot be empty.');
                $vals[$k] = $v;
            }
            $before = settings_all();
            foreach ($vals as $k => $v) q('INSERT INTO settings (k, v) VALUES (?, ?) ON DUPLICATE KEY UPDATE v=VALUES(v)', [$k, $v]);
            foreach (['logo', 'favicon'] as $k) if (isset($vals[$k]) && ($before[$k] ?? '') !== '' && $before[$k] !== $vals[$k]) delete_upload($before[$k]);
            flash('Settings saved.');
        } catch (Throwable $e) {
            foreach ($newFiles as $f) delete_upload($f);
            flash($e->getMessage(), 'err');
        }
        go('s=settings');
    }
    shell_open('Site settings', 'settings');
    echo '<form method="post" enctype="multipart/form-data">' . csrf_field();
    foreach ($S as $gname => $group) {
        echo '<div class="card"><h2 style="margin-top:0">' . h($gname) . '</h2>';
        foreach ($group as $k => [$label, $type]) {
            $val = setting($k);
            echo '<label class="f">' . h($label);
            if ($type === 'textarea') echo '<textarea name="' . $k . '">' . h($val) . '</textarea>';
            elseif ($type === 'image') {
                echo '<input type="file" name="f_' . $k . '" accept="image/*">';
                if ($val) echo '<span class="cur"><img src="' . h(file_url($val)) . '" alt=""><br><label><input type="checkbox" name="remove_' . $k . '" value="1"> Remove current file</label></span>';
            } elseif ($type === 'theme') {
                echo '<select name="' . $k . '">';
                foreach (theme_list() as $ts => $tn) echo '<option value="' . h($ts) . '"' . (theme() === $ts ? ' selected' : '') . '>' . h($tn) . '</option>';
                echo '</select>';
            } elseif ($type === 'color') echo '<input type="color" name="' . $k . '" value="' . h($val ?: '#000000') . '">';
            else echo '<input type="' . ($type === 'email' ? 'email' : ($type === 'url' ? 'url' : 'text')) . '" name="' . $k . '" value="' . h($val) . '">';
            echo '</label>';
        }
        echo '</div>';
    }
    echo '<button class="btn" type="submit">Save settings</button></form>';
    shell_close(); exit;
}

/* ----- password ----- */
if ($s === 'password') {
    if ($isPost) {
        $u = q('SELECT * FROM admins WHERE id=?', [(int)$_SESSION['admin']])->fetch();
        $new = (string)($_POST['new'] ?? '');
        if (!$u || !password_verify((string)($_POST['current'] ?? ''), $u['password_hash'])) flash('Current password is wrong.', 'err');
        elseif (strlen($new) < 8) flash('Use a new password of at least 8 characters.', 'err');
        elseif ($new !== (string)($_POST['again'] ?? '')) flash('The two new passwords do not match.', 'err');
        else { q('UPDATE admins SET password_hash=? WHERE id=?', [password_hash($new, PASSWORD_DEFAULT), (int)$u['id']]); flash('Password changed.'); }
        go('s=password');
    }
    shell_open('Change password', 'password');
    echo '<div class="card"><form method="post">' . csrf_field()
        . '<label class="f">Current password<input type="password" name="current" required autocomplete="current-password"></label>'
        . '<label class="f">New password (8 characters or more)<input type="password" name="new" required autocomplete="new-password"></label>'
        . '<label class="f">New password again<input type="password" name="again" required autocomplete="new-password"></label>'
        . '<button class="btn" type="submit">Change password</button></form></div>';
    shell_close(); exit;
}

/* ----- generic list / edit for categories, products, slides, menus, pages ----- */
if (!isset($E[$s])) go();
$e = $E[$s]; $t = $e['table']; $a = $_GET['a'] ?? 'list'; $id = (int)($_GET['id'] ?? 0);
$uploadKinds = [];
foreach ($e['fields'] as $k => $f) if (in_array($f[1], ['image', 'video'], true)) $uploadKinds[$k] = $f[1];

if ($isPost && isset($_POST['delete'])) {
    $did = (int)($_POST['id'] ?? 0);
    $row = q("SELECT * FROM `$t` WHERE id=?", [$did])->fetch();
    try {
        if (!$row) throw new RuntimeException('Item not found.');
        if ($s === 'pages' && in_array($row['slug'], PROTECTED_PAGES, true)) throw new RuntimeException('This page is linked from the site and cannot be deleted. Hide it instead.');
        if ($s === 'categories') {
            if ((int)q('SELECT COUNT(*) FROM categories WHERE parent_id=?', [$did])->fetchColumn() > 0) throw new RuntimeException('This category has subcategories. Move or delete them first.');
            if ((int)q('SELECT COUNT(*) FROM products WHERE category_id=?', [$did])->fetchColumn() > 0) throw new RuntimeException('This category still has products. Move or delete them first.');
        }
        q("DELETE FROM `$t` WHERE id=?", [$did]);
        foreach ($uploadKinds as $k => $_) delete_upload($row[$k] ?? null);
        flash('Deleted.');
    } catch (Throwable $ex) { flash($ex->getMessage(), 'err'); }
    go('s=' . $s);
}

if ($isPost) {
    $old = $id ? (q("SELECT * FROM `$t` WHERE id=?", [$id])->fetch() ?: []) : [];
    $newFiles = []; $data = [];
    try {
        if ($id && !$old) throw new RuntimeException('Item not found.');
        foreach ($e['fields'] as $k => $f) {
            [$label, $type] = $f; $req = $f[2] ?? false; $extra = $f[3] ?? null;
            switch ($type) {
                case 'check': $data[$k] = isset($_POST[$k]) ? 1 : 0; break;
                case 'number': $data[$k] = (int)($_POST[$k] ?? 0); break;
                case 'select_cat': case 'select_menu':
                    $v = (int)($_POST[$k] ?? 0);
                    $opts = $type === 'select_cat' ? cat_options($s === 'categories' ? $id : 0) : menu_options($id);
                    if ($v > 0 && !isset($opts[$v])) throw new RuntimeException("Choose a valid value for $label.");
                    if ($v <= 0 && $req) throw new RuntimeException("Choose a $label.");
                    $data[$k] = $v > 0 ? $v : null; break;
                case 'select':
                    $v = (string)($_POST[$k] ?? '');
                    if (!isset($extra[$v])) throw new RuntimeException("Choose a valid value for $label.");
                    $data[$k] = $v; break;
                case 'image': case 'video':
                    $up = save_upload('f_' . $k, $type);
                    if ($up) { $newFiles[] = $up; $data[$k] = $up; }
                    else $data[$k] = isset($_POST['remove_' . $k]) ? null : ($old[$k] ?? null);
                    break;
                default:
                    $v = trim((string)($_POST[$k] ?? ''));
                    if ($req && $v === '') throw new RuntimeException("$label is required.");
                    $data[$k] = $v;
            }
        }
        if ($s === 'slides' && empty($data['image']) && empty($data['video'])) throw new RuntimeException('Add an image or a video for the slide.');
        if ($s === 'menus' && !empty($data['parent_id']) && $data['area'] !== 'header') throw new RuntimeException('Dropdown items are only supported in the header menu.');
        if ($s === 'categories' && !empty($data['parent_id']) && $id) {
            $p = (int)$data['parent_id']; $guard = 0;
            while ($p && $guard++ < 20) { if ($p === $id) throw new RuntimeException('A category cannot be placed under itself or its own subcategory.'); $p = (int)q('SELECT parent_id FROM categories WHERE id=?', [$p])->fetchColumn(); }
        }
        if (isset($e['fields']['slug'])) {
            if ($s === 'pages' && $old && in_array($old['slug'], PROTECTED_PAGES, true)) $data['slug'] = $old['slug'];
            else {
                $base = slugify($data['slug'] !== '' ? $data['slug'] : (string)$data[$e['name']]); $slug = $base; $n = 1;
                while (q("SELECT id FROM `$t` WHERE slug=? AND id<>?", [$slug, $id])->fetch()) $slug = $base . '-' . (++$n);
                $data['slug'] = $slug;
            }
        }
        $cols = array_keys($data);
        if ($id) {
            q("UPDATE `$t` SET " . implode(', ', array_map(fn($c) => "`$c`=?", $cols)) . ' WHERE id=?', array_merge(array_values($data), [$id]));
            foreach ($uploadKinds as $k => $_) if (!empty($old[$k]) && ($data[$k] ?? null) !== $old[$k]) delete_upload($old[$k]);
        } else {
            q("INSERT INTO `$t` (" . implode(', ', array_map(fn($c) => "`$c`", $cols)) . ') VALUES (' . implode(', ', array_fill(0, count($cols), '?')) . ')', array_values($data));
        }
        flash('Saved.');
        go('s=' . $s);
    } catch (Throwable $ex) {
        foreach ($newFiles as $f) delete_upload($f);
        flash($ex->getMessage(), 'err');
        go('s=' . $s . '&a=edit' . ($id ? '&id=' . $id : ''));
    }
}

/* list view */
if ($a === 'list') {
    shell_open($e['title'], $s);
    $look = ['select_cat' => cat_options(), 'select_menu' => menu_options()];
    $search = trim((string)($_GET['q'] ?? ''));
    $where = ''; $par = [];
    if ($search !== '') { $where = ' WHERE `' . $e['name'] . '` LIKE ?'; $par[] = '%' . $search . '%'; }
    $rows = q("SELECT * FROM `$t`$where ORDER BY " . $e['order'] . ' LIMIT 500', $par)->fetchAll();
    echo '<div class="row"><a class="btn" href="' . h(url('admin.php?s=' . $s . '&a=edit')) . '">Add ' . h($e['one']) . '</a>'
        . '<form method="get"><input type="hidden" name="s" value="' . h($s) . '"><input type="search" name="q" value="' . h($search) . '" placeholder="Search by name" style="display:inline-block;width:220px"> <button class="btn s" type="submit">Search</button></form></div>';
    if (!$rows) echo '<div class="card muted">Nothing here yet.</div>';
    else {
        echo '<table><tr>';
        foreach ($e['list'] as $k => $l) echo '<th>' . h($l) . '</th>';
        echo '<th></th></tr>';
        foreach ($rows as $r) {
            echo '<tr>';
            foreach ($e['list'] as $k => $l) {
                $type = $e['fields'][$k][1] ?? 'text'; $v = $r[$k] ?? null;
                if ($k === 'image') echo '<td>' . thumb($v) . '</td>';
                elseif ($type === 'check') echo '<td>' . ($v ? 'Yes' : 'No') . '</td>';
                elseif (isset($look[$type])) echo '<td>' . h($look[$type][(int)$v] ?? '') . '</td>';
                elseif ($type === 'select') echo '<td>' . h($e['fields'][$k][3][$v] ?? $v) . '</td>';
                else echo '<td>' . h(mb_strimwidth((string)$v, 0, 70, '...')) . '</td>';
            }
            echo '<td><div class="row" style="margin:0"><a class="btn s" href="' . h(url('admin.php?s=' . $s . '&a=edit&id=' . $r['id'])) . '">Edit</a>'
                . '<form method="post">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$r['id'] . '"><button class="btn d" name="delete" value="1" type="submit" onclick="return confirm(\'Delete this ' . h($e['one']) . '?\')">Delete</button></form></div></td></tr>';
        }
        echo '</table>';
    }
    shell_close(); exit;
}

/* edit view */
$row = $id ? q("SELECT * FROM `$t` WHERE id=?", [$id])->fetch() : [];
if ($id && !$row) { flash('Item not found.', 'err'); go('s=' . $s); }
shell_open(($id ? 'Edit ' : 'Add ') . $e['one'], $s);
echo '<div class="card"><form method="post" enctype="multipart/form-data" action="' . h(url('admin.php?s=' . $s . '&a=edit' . ($id ? '&id=' . $id : ''))) . '">' . csrf_field();
foreach ($e['fields'] as $k => $f) {
    [$label, $type] = $f; $req = $f[2] ?? false; $extra = $f[3] ?? null;
    $help = is_string($extra) ? '<small>' . h($extra) . '</small>' : '';
    $val = $row[$k] ?? ($type === 'check' ? ($k === 'active' ? 1 : 0) : '');
    if ($type === 'check') { echo '<label class="chk"><input type="checkbox" name="' . $k . '" value="1"' . ($val ? ' checked' : '') . '> ' . h($label) . '</label>'; continue; }
    echo '<label class="f">' . h($label) . ($req ? ' *' : '') . $help;
    if ($type === 'textarea') echo '<textarea name="' . $k . '">' . h($val) . '</textarea>';
    elseif ($type === 'number') echo '<input type="number" name="' . $k . '" value="' . h($val === '' ? 0 : $val) . '">';
    elseif ($type === 'select') { echo '<select name="' . $k . '">'; foreach ($extra as $ov => $ol) echo '<option value="' . h($ov) . '"' . ((string)$val === (string)$ov ? ' selected' : '') . '>' . h($ol) . '</option>'; echo '</select>'; }
    elseif ($type === 'select_cat' || $type === 'select_menu') {
        $opts = $type === 'select_cat' ? cat_options($s === 'categories' ? $id : 0) : menu_options($id);
        echo '<select name="' . $k . '"><option value="">' . ($req ? 'Choose...' : 'None') . '</option>';
        foreach ($opts as $ov => $ol) echo '<option value="' . (int)$ov . '"' . ((int)$val === (int)$ov ? ' selected' : '') . '>' . h($ol) . '</option>';
        echo '</select>';
    } elseif ($type === 'image' || $type === 'video') {
        echo '<input type="file" name="f_' . $k . '" accept="' . ($type === 'image' ? 'image/*' : 'video/mp4,video/webm') . '">';
        if ($val) echo '<span class="cur">' . ($type === 'image' ? '<img src="' . h(file_url($val)) . '" alt=""><br>' : 'Current file: ' . h($val) . '<br>') . '<label><input type="checkbox" name="remove_' . $k . '" value="1"> Remove current file</label></span>';
    } else {
        $ro = ($k === 'slug' && $s === 'pages' && $row && in_array($row['slug'], PROTECTED_PAGES, true)) ? ' readonly' : '';
        echo '<input type="text" name="' . $k . '" value="' . h($val) . '"' . ($k === 'name' || $k === 'title' || $k === 'label' ? ' maxlength="200"' : '') . $ro . '>';
    }
    echo '</label>';
}
echo '<div class="row"><button class="btn" type="submit">Save</button><a class="btn s" href="' . h(url('admin.php?s=' . $s)) . '">Cancel</a></div></form></div>';
shell_close();

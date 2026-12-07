<?php
require __DIR__ . '/core.php';
if (!is_file(__DIR__ . '/installed.lock')) { header('Location: ' . url('install.php')); exit; }

// Optional: send every other host name (and http) to the primary domain chosen in Admin > Domain.
$pd = setting('primary_domain');
if ($pd !== '' && setting('force_primary') === '1' && in_array($_SERVER['REQUEST_METHOD'], ['GET', 'HEAD'], true)) {
    $curHost = strtolower(preg_replace('~:\d+$~', '', (string)($_SERVER['HTTP_HOST'] ?? '')));
    $wantHttps = setting('force_https') === '1';
    if ($curHost !== $pd || ($wantHttps && !is_https())) {
        header('Location: ' . ($wantHttps || is_https() ? 'https' : 'http') . '://' . $pd . ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
        exit;
    }
}

$route = trim((string)($_GET['r'] ?? ''), '/');
$editUrl = '';
$seg = $route === '' ? [] : explode('/', $route);
$title = ''; $desc = ''; $ogimg = ''; $status = 200;
$errors = []; $old = [];

/* ---------- small view helpers ---------- */
function img_tag(?string $f, string $alt, string $cls = ''): string {
    return $f ? '<img src="' . h(file_url($f)) . '" alt="' . h($alt) . '" loading="lazy"' . ($cls ? ' class="' . $cls . '"' : '') . '>' : '<span class="noimg" aria-hidden="true"></span>';
}
function cat_list(array $kids, int $parent = 0): string {
    if (empty($kids[$parent])) return '';
    $o = '<ul>';
    foreach ($kids[$parent] as $c) $o .= '<li><a href="' . h(url('products/' . $c['slug'])) . '">' . h($c['name']) . '</a>' . cat_list($kids, (int)$c['id']) . '</li>';
    return $o . '</ul>';
}
function menu_items(string $area): array {
    $kids = [];
    foreach (q('SELECT * FROM menu_items WHERE area=? AND active=1 ORDER BY position, id', [$area])->fetchAll() as $i) $kids[(int)$i['parent_id']][] = $i;
    return $kids;
}
function render_nav(array $catKids, string $route): string {
    $m = menu_items('header');
    $o = '';
    foreach ($m[0] ?? [] as $i) {
        $href = link_url($i['url']);
        $path = trim($i['url'], '/');
        $cur = ($path === $route) || ($path !== '' && strpos($route, $path . '/') === 0);
        $sub = $i['auto_cats'] ? cat_list($catKids) : '';
        if (!$sub && !empty($m[(int)$i['id']])) {
            $sub = '<ul>';
            foreach ($m[(int)$i['id']] as $c) $sub .= '<li><a href="' . h(link_url($c['url'])) . '">' . h($c['label']) . '</a></li>';
            $sub .= '</ul>';
        }
        $o .= '<li' . ($sub ? ' class="has-dd"' : '') . '><a href="' . h($href) . '"' . ($cur ? ' aria-current="page"' : '') . '>' . h($i['label']) . '</a>' . $sub . '</li>';
    }
    return $o;
}
function product_card(array $p): string {
    $u = h(url('product/' . $p['slug']));
    return '<article class="card"><a class="card-img" href="' . $u . '">' . img_tag($p['image'], $p['name']) . '</a><div class="card-body"><h3><a href="' . $u . '">' . h($p['name']) . '</a></h3>'
        . ($p['short_desc'] !== '' ? '<p>' . h($p['short_desc']) . '</p>' : '') . '<a class="more" href="' . $u . '">View details</a></div></article>';
}
function cat_tile(array $c): string {
    return '<a class="tile" href="' . h(url('products/' . $c['slug'])) . '">' . img_tag($c['image'], $c['name']) . '<span class="tile-name">' . h($c['name']) . '</span></a>';
}
function crumbs(array $items): string {
    $o = '<nav class="crumbs" aria-label="Breadcrumb"><a href="' . h(url('')) . '">Home</a>';
    foreach ($items as $label => $href) $o .= $href ? '<a href="' . h($href) . '">' . h($label) . '</a>' : '<span>' . h($label) . '</span>';
    return $o . '</nav>';
}
function pager(int $total, int $per, int $page, string $baseUrl): string {
    $n = (int)ceil($total / $per);
    if ($n < 2) return '';
    $sep = strpos($baseUrl, '?') === false ? '?' : '&';
    $o = '<nav class="pager" aria-label="Pages">';
    for ($i = 1; $i <= $n; $i++) $o .= $i === $page ? '<span aria-current="page">' . $i . '</span>' : '<a href="' . h($baseUrl . ($i > 1 ? $sep . 'p=' . $i : '')) . '">' . $i . '</a>';
    return $o . '</nav>';
}
function wa_link(string $text = ''): string {
    $n = preg_replace('~\D~', '', setting('whatsapp'));
    return $n ? 'https://wa.me/' . $n . ($text !== '' ? '?text=' . rawurlencode($text) : '') : '';
}
function enquiry_form(?array $product, array $errors, array $old): string {
    $msg = $old['message'] ?? ($product ? 'Please send a quotation for ' . $product['name'] . '. Quantity and delivery location: ' : '');
    $o = '<form method="post" class="enq" novalidate>' . csrf_field();
    if ($errors) $o .= '<div class="alert err" role="alert"><ul>' . implode('', array_map(fn($e) => '<li>' . h($e) . '</li>', $errors)) . '</ul></div>';
    $o .= '<div class="hp" aria-hidden="true"><label>Leave this empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>'
        . '<label>Name<input type="text" name="name" required maxlength="100" value="' . h($old['name'] ?? '') . '" autocomplete="name"></label>'
        . '<label>Phone<input type="tel" name="phone" required maxlength="30" value="' . h($old['phone'] ?? '') . '" autocomplete="tel"></label>'
        . '<label>Email (optional)<input type="email" name="email" maxlength="150" value="' . h($old['email'] ?? '') . '" autocomplete="email"></label>'
        . '<label>Message<textarea name="message" rows="5" maxlength="2000">' . h($msg) . '</textarea></label>'
        . '<button class="btn" type="submit">Send enquiry</button></form>';
    return $o;
}

/* ---------- plain-text routes ---------- */
if ($route === 'robots.txt') {
    header('Content-Type: text/plain; charset=utf-8');
    echo "User-agent: *\nDisallow: " . url('admin.php') . "\nDisallow: " . url('install.php') . "\nSitemap: " . site_origin() . url('sitemap.xml') . "\n";
    exit;
}
if ($route === 'sitemap.xml') {
    header('Content-Type: application/xml; charset=utf-8');
    $o = site_origin();
    $urls = ['', 'products', 'contact'];
    foreach (q('SELECT slug FROM categories WHERE active=1')->fetchAll() as $r) $urls[] = 'products/' . $r['slug'];
    foreach (q('SELECT p.slug FROM products p JOIN categories c ON c.id=p.category_id WHERE p.active=1 AND c.active=1')->fetchAll() as $r) $urls[] = 'product/' . $r['slug'];
    foreach (q('SELECT slug FROM pages WHERE active=1')->fetchAll() as $r) $urls[] = 'page/' . $r['slug'];
    echo '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $u) echo '<url><loc>' . h($o . url($u)) . '</loc></url>';
    echo '</urlset>';
    exit;
}

$catKids = category_map(true);
$reachable = category_ids_under(0, $catKids);
$isEnqRoute = $route === 'contact' || (count($seg) === 2 && $seg[0] === 'product');

/* ---------- enquiry submission ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $isEnqRoute) {
    $old = ['name' => trim($_POST['name'] ?? ''), 'phone' => trim($_POST['phone'] ?? ''), 'email' => trim($_POST['email'] ?? ''), 'message' => trim($_POST['message'] ?? '')];
    $pid = null;
    if ($seg[0] === 'product') {
        $pid = q('SELECT id FROM products WHERE slug=? AND active=1', [$seg[1]])->fetchColumn() ?: null;
    }
    if (trim($_POST['website'] ?? '') !== '') { flash('Thank you. We will get back to you soon.'); header('Location: ' . url($route)); exit; }
    if (!csrf_ok()) $errors[] = 'Your session expired. Reload the page and try again.';
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) $errors[] = 'Enter your name.';
    $digits = preg_replace('~\D~', '', $old['phone']);
    if (strlen($digits) < 7 || strlen($digits) > 15) $errors[] = 'Enter a valid phone number.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'The email address does not look right.';
    if (mb_strlen($old['message']) > 2000) $errors[] = 'Message is too long. Keep it under 2000 characters.';
    if (time() - (int)($_SESSION['last_enq'] ?? 0) < 15) $errors[] = 'Please wait a few seconds before sending another enquiry.';
    if (!$errors) {
        q('INSERT INTO enquiries (name, phone, email, message, product_id) VALUES (?,?,?,?,?)', [$old['name'], $old['phone'], $old['email'], $old['message'], $pid]);
        $_SESSION['last_enq'] = time();
        $to = setting('notify_email');
        if ($to && filter_var($to, FILTER_VALIDATE_EMAIL)) {
            $host = preg_replace('~:\d+$~', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
            $hdr = 'From: noreply@' . $host . "\r\n" . ($old['email'] ? 'Reply-To: ' . $old['email'] . "\r\n" : '') . 'Content-Type: text/plain; charset=UTF-8';
            @mail($to, 'New enquiry from ' . preg_replace('~[\r\n]+~', ' ', $old['name']), "Name: {$old['name']}\nPhone: {$old['phone']}\nEmail: {$old['email']}\n\n{$old['message']}", $hdr);
        }
        flash('Thank you. Your enquiry has been received and we will contact you soon.');
        header('Location: ' . url($route));
        exit;
    }
}

/* ---------- routing ---------- */
ob_start();
$page = $seg[0] ?? '';

if ($route === '') {
    $title = ''; $desc = setting('meta_description', setting('tagline'));
    $editUrl = url('admin.php?s=design');
    $secs = [
        'hero' => function () {
            $slides = q('SELECT * FROM slides WHERE active=1 ORDER BY position, id')->fetchAll();
            if ($slides) {
                echo '<section class="hero" aria-roledescription="carousel" aria-label="Highlights">';
                foreach ($slides as $i => $s) {
                    $tag = $i === 0 ? 'h1' : 'h2';
                    echo '<div class="slide' . ($i === 0 ? ' on' : '') . '">';
                    if ($s['video']) echo '<video muted loop playsinline preload="metadata"' . ($s['image'] ? ' poster="' . h(file_url($s['image'])) . '"' : '') . '><source src="' . h(file_url($s['video'])) . '"></video>';
                    elseif ($s['image']) echo '<img src="' . h(file_url($s['image'])) . '" alt=""' . ($i > 0 ? ' loading="lazy"' : '') . '>';
                    echo '<div class="shade"></div><div class="wrap slide-text">';
                    if ($s['title'] !== '') echo "<$tag>" . h($s['title']) . "</$tag>";
                    if ($s['subtitle'] !== '') echo '<p>' . h($s['subtitle']) . '</p>';
                    if ($s['button_label'] !== '') echo '<a class="btn" href="' . h(link_url($s['button_url'])) . '">' . h($s['button_label']) . '</a>';
                    echo '</div></div>';
                }
                if (count($slides) > 1) {
                    echo '<div class="dots">';
                    foreach ($slides as $i => $s) echo '<button type="button" aria-label="Show slide ' . ($i + 1) . '"' . ($i === 0 ? ' class="on"' : '') . '></button>';
                    echo '</div>';
                }
                echo '</section>';
            } else {
                echo '<section class="hero plain"><div class="wrap slide-text"><h1>' . h(setting('site_name')) . '</h1>';
                if (setting('tagline') !== '') echo '<p>' . h(setting('tagline')) . '</p>';
                echo '<a class="btn" href="' . h(url('contact')) . '">Get a quote</a></div></section>';
            }
        },
        'categories' => function () use ($catKids) {
            if (empty($catKids[0])) return;
            echo '<section class="sec"><div class="wrap"><div class="sec-head"><h2>' . h(setting('h_categories', 'Our products')) . '</h2><a class="more" href="' . h(url('products')) . '">All products</a></div><div class="tiles">';
            foreach (array_slice($catKids[0], 0, 12) as $c) echo cat_tile($c);
            echo '</div></div></section>';
        },
        'featured' => function () {
            $feat = q('SELECT p.* FROM products p JOIN categories c ON c.id=p.category_id WHERE p.active=1 AND c.active=1 AND p.featured=1 ORDER BY p.position, p.name LIMIT 8')->fetchAll();
            if (!$feat) return;
            echo '<section class="sec alt"><div class="wrap"><div class="sec-head"><h2>' . h(setting('h_featured', 'Featured products')) . '</h2></div><div class="grid">';
            foreach ($feat as $p) echo product_card($p);
            echo '</div></div></section>';
        },
        'about' => function () {
            $about = q('SELECT * FROM pages WHERE slug=? AND active=1', ['about'])->fetch();
            if (!$about || trim($about['content']) === '') return;
            $txt = trim(preg_replace('~\s+~', ' ', strip_tags($about['content'])));
            $txt = mb_strlen($txt) > 420 ? mb_substr($txt, 0, 420) . '...' : $txt;
            echo '<section class="sec"><div class="wrap narrow"><h2>' . h($about['title']) . '</h2><p class="lead">' . h($txt) . '</p><a class="more" href="' . h(url('page/about')) . '">Read more</a></div></section>';
        },
        'cta' => function () {
            echo '<section class="cta"><div class="wrap cta-in"><div><h2>' . h(setting('cta_title', 'Need a quotation?')) . '</h2><p>' . h(setting('cta_text', 'Tell us the product, quantity and delivery location.')) . '</p></div><div class="cta-btns"><a class="btn" href="' . h(url('contact')) . '">Send enquiry</a>';
            if (setting('phone') !== '') echo '<a class="btn ghost" href="tel:' . h(preg_replace('~[^\d+]~', '', setting('phone'))) . '">Call ' . h(setting('phone')) . '</a>';
            echo '</div></div></section>';
        },
    ];
    foreach (home_layout() as $k) $secs[$k]();

} elseif ($page === 'products' && count($seg) === 1) {
    $title = 'Products'; $desc = 'Browse our full range of steel products.'; $editUrl = url('admin.php?s=products');
    $q = trim((string)($_GET['q'] ?? ''));
    echo '<div class="wrap pagehead">' . crumbs(['Products' => '']) . '<h1>Products</h1>'
        . '<form class="search" method="get" action="' . h(url('products')) . '" role="search"><label class="sr" for="q">Search products</label><input id="q" type="search" name="q" value="' . h($q) . '" placeholder="Search products"><button class="btn" type="submit">Search</button></form></div><div class="wrap sec-body">';
    if ($q !== '') {
        $like = '%' . $q . '%';
        $per = 24; $pg = max(1, (int)($_GET['p'] ?? 1));
        $cnt = (int)q('SELECT COUNT(*) FROM products p JOIN categories c ON c.id=p.category_id WHERE p.active=1 AND c.active=1 AND (p.name LIKE ? OR p.short_desc LIKE ?)', [$like, $like])->fetchColumn();
        $off = ($pg - 1) * $per;
        $rows = q("SELECT p.* FROM products p JOIN categories c ON c.id=p.category_id WHERE p.active=1 AND c.active=1 AND (p.name LIKE ? OR p.short_desc LIKE ?) ORDER BY p.name LIMIT $per OFFSET $off", [$like, $like])->fetchAll();
        if ($rows) { echo '<div class="grid">'; foreach ($rows as $p) echo product_card($p); echo '</div>' . pager($cnt, $per, $pg, url('products') . '?q=' . rawurlencode($q)); }
        else echo '<p class="empty">No products match "' . h($q) . '". Try a shorter word, or <a href="' . h(url('contact')) . '">send us an enquiry</a>.</p>';
    } elseif (!empty($catKids[0])) {
        echo '<div class="tiles">'; foreach ($catKids[0] as $c) echo cat_tile($c); echo '</div>';
    } else echo '<p class="empty">Products will be listed here soon.</p>';
    echo '</div>';

} elseif ($page === 'products' && count($seg) === 2) {
    $cat = q('SELECT * FROM categories WHERE slug=? AND active=1', [$seg[1]])->fetch();
    if (!$cat || !in_array((int)$cat['id'], $reachable, true)) { $status = 404; }
    else {
        $editUrl = url('admin.php?s=categories&a=edit&id=' . (int)$cat['id']); $title = $cat['name']; $desc = $cat['short_desc'] ?: ('Buy ' . $cat['name'] . ' from ' . setting('site_name') . '.'); $ogimg = $cat['image'];
        $all = []; foreach (q('SELECT id, parent_id, name, slug FROM categories')->fetchAll() as $c) $all[(int)$c['id']] = $c;
        $trail = []; $cur = $cat; $guard = 0;
        while ($cur && $guard++ < 10) { array_unshift($trail, $cur); $cur = $cur['parent_id'] ? ($all[(int)$cur['parent_id']] ?? null) : null; }
        $cr = ['Products' => url('products')];
        foreach ($trail as $i => $t) $cr[$t['name']] = $i === count($trail) - 1 ? '' : url('products/' . $t['slug']);
        echo '<div class="wrap pagehead">' . crumbs($cr) . '<h1>' . h($cat['name']) . '</h1>';
        if (trim((string)$cat['description']) !== '') echo '<div class="prose">' . rich($cat['description']) . '</div>';
        echo '</div><div class="wrap sec-body">';
        if (!empty($catKids[(int)$cat['id']])) { echo '<div class="tiles">'; foreach ($catKids[(int)$cat['id']] as $c) echo cat_tile($c); echo '</div>'; }
        $in = implode(',', array_map('intval', category_ids_under((int)$cat['id'], $catKids)));
        $per = 24; $pg = max(1, (int)($_GET['p'] ?? 1)); $off = ($pg - 1) * $per;
        $cnt = (int)q("SELECT COUNT(*) FROM products WHERE active=1 AND category_id IN ($in)")->fetchColumn();
        $rows = q("SELECT * FROM products WHERE active=1 AND category_id IN ($in) ORDER BY position, name LIMIT $per OFFSET $off")->fetchAll();
        if ($rows) { echo '<h2 class="sub">Products</h2><div class="grid">'; foreach ($rows as $p) echo product_card($p); echo '</div>' . pager($cnt, $per, $pg, url('products/' . $cat['slug'])); }
        elseif (empty($catKids[(int)$cat['id']])) echo '<p class="empty">No products in this category yet. <a href="' . h(url('contact')) . '">Send us an enquiry</a> for availability.</p>';
        echo '</div>';
    }

} elseif ($page === 'product' && count($seg) === 2) {
    $p = q('SELECT p.*, c.name AS cname, c.slug AS cslug, c.id AS cid FROM products p JOIN categories c ON c.id=p.category_id WHERE p.slug=? AND p.active=1 AND c.active=1', [$seg[1]])->fetch();
    if (!$p || !in_array((int)$p['cid'], $reachable, true)) { $status = 404; }
    else {
        $editUrl = url('admin.php?s=products&a=edit&id=' . (int)$p['id']); $title = $p['name']; $desc = $p['short_desc'] ?: ($p['name'] . ' from ' . setting('site_name')); $ogimg = $p['image'];
        echo '<div class="wrap pagehead">' . crumbs(['Products' => url('products'), $p['cname'] => url('products/' . $p['cslug']), $p['name'] => '']) . '</div>';
        echo '<div class="wrap pdp"><div class="pdp-img">' . img_tag($p['image'], $p['name']) . '</div><div class="pdp-info"><h1>' . h($p['name']) . '</h1>';
        if ($p['short_desc'] !== '') echo '<p class="lead">' . h($p['short_desc']) . '</p>';
        $specs = array_filter(array_map('trim', preg_split('~\R~', (string)$p['specs'])));
        if ($specs) {
            echo '<table class="specs"><tbody>';
            foreach ($specs as $line) {
                if (strpos($line, ':') !== false) { [$k, $v] = array_map('trim', explode(':', $line, 2)); echo '<tr><th scope="row">' . h($k) . '</th><td>' . h($v) . '</td></tr>'; }
                else echo '<tr><td colspan="2">' . h($line) . '</td></tr>';
            }
            echo '</tbody></table>';
        }
        echo '<div class="cta-row"><a class="btn" href="#enquire">Get a quote</a>';
        if (wa_link()) echo '<a class="btn ghost" href="' . h(wa_link('Hello, I want a quotation for ' . $p['name'])) . '" rel="noopener">WhatsApp</a>';
        echo '</div></div></div>';
        if (trim((string)$p['description']) !== '') echo '<div class="wrap sec-body"><h2 class="sub">Details</h2><div class="prose">' . rich($p['description']) . '</div></div>';
        echo '<div class="wrap sec-body" id="enquire"><h2 class="sub">Request a quotation</h2><div class="enq-wrap">' . enquiry_form($p, $errors, $old) . '</div></div>';
        $rel = q('SELECT * FROM products WHERE active=1 AND category_id=? AND id<>? ORDER BY position, name LIMIT 4', [(int)$p['cid'], (int)$p['id']])->fetchAll();
        if ($rel) { echo '<div class="wrap sec-body"><h2 class="sub">More from ' . h($p['cname']) . '</h2><div class="grid">'; foreach ($rel as $r) echo product_card($r); echo '</div></div>'; }
    }

} elseif ($route === 'contact') {
    $editUrl = url('admin.php?s=settings'); $title = 'Contact Us'; $desc = 'Send an enquiry or contact ' . setting('site_name') . ' for a quotation.';
    echo '<div class="wrap pagehead">' . crumbs(['Contact Us' => '']) . '<h1>Contact us</h1></div><div class="wrap contact">';
    echo '<div class="contact-info">';
    if (setting('address') !== '') echo '<h2>Address</h2><p>' . nl2br(h(setting('address'))) . '</p>';
    if (setting('phone') !== '') echo '<h2>Phone</h2><p><a href="tel:' . h(preg_replace('~[^\d+]~', '', setting('phone'))) . '">' . h(setting('phone')) . '</a></p>';
    if (setting('email') !== '') echo '<h2>Email</h2><p><a href="mailto:' . h(setting('email')) . '">' . h(setting('email')) . '</a></p>';
    if (setting('gstin') !== '') echo '<h2>GSTIN</h2><p>' . h(setting('gstin')) . '</p>';
    if (wa_link()) echo '<p><a class="btn ghost" href="' . h(wa_link('Hello')) . '" rel="noopener">Chat on WhatsApp</a></p>';
    echo '</div><div class="enq-wrap">' . enquiry_form(null, $errors, $old) . '</div></div>';

} elseif ($page === 'page' && count($seg) === 2) {
    $pg = q('SELECT * FROM pages WHERE slug=? AND active=1', [$seg[1]])->fetch();
    if (!$pg) $status = 404;
    else {
        $editUrl = url('admin.php?s=pages&a=edit&id=' . (int)$pg['id']); $title = $pg['title']; $desc = trim(mb_substr(preg_replace('~\s+~', ' ', strip_tags($pg['content'])), 0, 155));
        echo '<div class="wrap pagehead">' . crumbs([$pg['title'] => '']) . '<h1>' . h($pg['title']) . '</h1></div><div class="wrap sec-body narrow"><div class="prose">' . rich($pg['content']) . '</div></div>';
    }
} else {
    $status = 404;
}

if ($status === 404) {
    ob_clean();
    http_response_code(404);
    $title = 'Page not found';
    echo '<div class="wrap pagehead"><h1>Page not found</h1><p>This page does not exist or has been removed. <a href="' . h(url('products')) . '">Browse products</a> or <a href="' . h(url('')) . '">go to the home page</a>.</p></div>';
}
$content = ob_get_clean();

/* ---------- layout ---------- */
$site = setting('site_name');
$fullTitle = $title !== '' ? $title . ' | ' . $site : ($site . (setting('tagline') !== '' ? ' | ' . setting('tagline') : ''));
$fl = flash();
$fm = menu_items('footer');
$logo = setting('logo');
$themeSlug = theme(); $tm = theme_meta($themeSlug);
$primary = preg_match('~^#[0-9a-f]{6}$~i', setting('primary')) ? setting('primary') : $tm['primary'];
$accent = preg_match('~^#[0-9a-f]{6}$~i', setting('accent')) ? setting('accent') : $tm['accent'];
$fp = font_pairs()[font_pair_key()];
$anim = in_array(setting('anim'), ['fade', 'reveal'], true) ? setting('anim') : 'none';
$bodyCls = 'h-' . ($tm['header'] === 'center' ? 'center' : 'left') . ' hero-' . ($tm['hero'] === 'split' ? 'split' : 'full') . ' cats-' . ($tm['cats'] === 'rows' ? 'rows' : 'tiles');
?><!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($fullTitle) ?></title>
<?php if ($desc !== ''): ?><meta name="description" content="<?= h($desc) ?>">
<?php endif; ?>
<meta property="og:title" content="<?= h($fullTitle) ?>"><meta property="og:type" content="website"><meta property="og:site_name" content="<?= h($site) ?>">
<?php $og = $ogimg ?: ($logo ?: ''); if ($og): ?><meta property="og:image" content="<?= h(site_origin() . file_url($og)) ?>">
<?php endif; if (setting('favicon') !== ''): ?><link rel="icon" href="<?= h(file_url(setting('favicon'))) ?>">
<?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?<?= h($fp['q']) ?>&display=swap">
<link rel="stylesheet" href="<?= h(url('themes/base.css')) ?>?v=<?= (int)@filemtime(__DIR__ . '/themes/base.css') ?>">
<link rel="stylesheet" href="<?= h(url('themes/' . $themeSlug . '/style.css')) ?>?v=<?= (int)@filemtime(__DIR__ . '/themes/' . $themeSlug . '/style.css') ?>">
<style>:root{--primary:<?= h($primary) ?>;--accent:<?= h($accent) ?>;--font-head:<?= $fp['hf'] ?>;--font-body:<?= $fp['bf'] ?>}</style>
</head>
<body class="<?= h($bodyCls) ?>" data-anim="<?= h($anim) ?>">
<a class="skip" href="#main">Skip to content</a>
<?php if (setting('phone') !== '' || setting('email') !== ''): ?>
<div class="topbar"><div class="wrap">
<?php if (setting('phone') !== ''): ?><a href="tel:<?= h(preg_replace('~[^\d+]~', '', setting('phone'))) ?>"><?= h(setting('phone')) ?></a><?php endif; ?>
<?php if (setting('email') !== ''): ?><a href="mailto:<?= h(setting('email')) ?>"><?= h(setting('email')) ?></a><?php endif; ?>
</div></div>
<?php endif; ?>
<header class="site-head"><div class="wrap head-in">
<a class="brand" href="<?= h(url('')) ?>"><?php if ($logo): ?><img src="<?= h(file_url($logo)) ?>" alt="<?= h($site) ?>"><?php else: ?><span><?= h($site) ?></span><?php endif; ?></a>
<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="nav">Menu</button>
<nav id="nav" class="nav" aria-label="Main"><ul><?= render_nav($catKids, $route) ?></ul></nav>
<a class="btn small head-cta" href="<?= h(url('contact')) ?>">Get a quote</a>
</div></header>
<?php if ($fl): ?><div class="wrap"><div class="alert <?= $fl[1] === 'ok' ? 'ok' : 'err' ?>" role="status"><?= h($fl[0]) ?></div></div><?php endif; ?>
<main id="main"><?= $content ?></main>
<footer class="site-foot"><div class="wrap foot-grid">
<div><div class="foot-brand"><?= h($site) ?></div><?php if (setting('footer_about') !== ''): ?><p><?= nl2br(h(setting('footer_about'))) ?></p><?php endif; ?>
<?php $soc = ['social_facebook' => 'Facebook', 'social_instagram' => 'Instagram', 'social_youtube' => 'YouTube', 'social_linkedin' => 'LinkedIn']; $sl = '';
foreach ($soc as $k => $lbl) if (setting($k) !== '') $sl .= '<a href="' . h(setting($k)) . '" rel="noopener" target="_blank">' . $lbl . '</a>';
if ($sl) echo '<div class="social">' . $sl . '</div>'; ?></div>
<div><h2>Quick links</h2><ul><?php foreach ($fm[0] ?? [] as $i): ?><li><a href="<?= h(link_url($i['url'])) ?>"><?= h($i['label']) ?></a></li><?php endforeach; ?></ul></div>
<div><h2>Products</h2><ul><?php foreach (array_slice($catKids[0] ?? [], 0, 8) as $c): ?><li><a href="<?= h(url('products/' . $c['slug'])) ?>"><?= h($c['name']) ?></a></li><?php endforeach; ?></ul></div>
<div><h2>Contact</h2>
<?php if (setting('address') !== ''): ?><p><?= nl2br(h(setting('address'))) ?></p><?php endif; ?>
<?php if (setting('phone') !== ''): ?><p><a href="tel:<?= h(preg_replace('~[^\d+]~', '', setting('phone'))) ?>"><?= h(setting('phone')) ?></a></p><?php endif; ?>
<?php if (setting('email') !== ''): ?><p><a href="mailto:<?= h(setting('email')) ?>"><?= h(setting('email')) ?></a></p><?php endif; ?>
<?php if (setting('gstin') !== ''): ?><p>GSTIN: <?= h(setting('gstin')) ?></p><?php endif; ?></div>
</div>
<div class="foot-bar"><div class="wrap">&copy; <?= date('Y') ?> <?= h($site) ?>. All rights reserved.<?php if (setting('footer_text') !== ''): ?> <?= h(setting('footer_text')) ?><?php endif; ?></div></div>
</footer>
<?php if (wa_link()): ?><a class="wa-float" href="<?= h(wa_link('Hello')) ?>" rel="noopener" aria-label="Chat on WhatsApp">WhatsApp</a><?php endif; ?>
<?php if (!empty($_SESSION['admin']) && $editUrl): ?><div class="editbar"><a href="<?= h($editUrl) ?>">Edit this page</a><a href="<?= h(url('admin.php')) ?>">Admin</a></div><?php endif; ?>
<script>
(function(){
if(document.body.dataset.anim==='reveal'&&'IntersectionObserver'in window&&!window.matchMedia('(prefers-reduced-motion: reduce)').matches){
var els=document.querySelectorAll('.sec,.cta,.pdp,.pagehead+.wrap');var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target);}});},{threshold:.12});
els.forEach(function(el){el.classList.add('rv');io.observe(el);});}
var t=document.querySelector('.nav-toggle'),n=document.getElementById('nav');
t.addEventListener('click',function(){var o=n.classList.toggle('open');t.setAttribute('aria-expanded',o);});
var hero=document.querySelector('.hero');if(!hero)return;
var sl=hero.querySelectorAll('.slide'),dots=hero.querySelectorAll('.dots button'),i=0,timer=null;
var still=window.matchMedia('(prefers-reduced-motion: reduce)').matches;
function show(k){sl[i].classList.remove('on');if(dots[i])dots[i].classList.remove('on');var v=sl[i].querySelector('video');if(v)v.pause();
i=k;sl[i].classList.add('on');if(dots[i])dots[i].classList.add('on');v=sl[i].querySelector('video');if(v&&!still){var p=v.play();if(p&&p.catch)p.catch(function(){});}}
dots.forEach(function(d,k){d.addEventListener('click',function(){show(k);restart();});});
function restart(){if(timer)clearInterval(timer);if(sl.length>1&&!still)timer=setInterval(function(){show((i+1)%sl.length);},7000);}
show(0);restart();
})();
</script>
</body>
</html>

<?php
declare(strict_types=1);
session_start();
$C = require __DIR__ . '/config.php';

function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
function url(string $p = ''): string { global $base; return $base . '/' . ltrim($p, '/'); }
function has_file(string $p): bool { return $p !== '' && is_file(__DIR__ . '/' . $p); }

$name   = trim($C['name']) !== '' ? trim($C['name']) : 'Business Name';
$legal  = trim($C['legal_name']) !== '' ? trim($C['legal_name']) : $name;
$digits = preg_replace('/\D/', '', $C['phone']);
$route  = trim((string)($_GET['route'] ?? ''), '/');
$routes = ['' => 'home', 'about' => 'about', 'products' => 'products', 'contact' => 'contact', 'privacy-policy' => 'privacy', 'terms-and-conditions' => 'terms'];
$page   = $routes[$route] ?? '404';
if (($page === 'about' && !$C['about']) || ($page === 'products' && !$C['categories'])) { $page = '404'; }
if ($page === '404') { http_response_code(404); }

$form_on = $C['db_name'] !== '' || $C['enquiry_email'] !== '';
$errors = []; $old = ['name' => '', 'phone' => '', 'email' => '', 'message' => ''];
if (empty($_SESSION['csrf'])) { $_SESSION['csrf'] = bin2hex(random_bytes(16)); }

if ($page === 'contact' && $form_on && $_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) { $old[$k] = trim((string)($_POST[$k] ?? '')); }
    if (!hash_equals($_SESSION['csrf'], (string)($_POST['csrf'] ?? '')) || ($_POST['website'] ?? '') !== '') {
        $errors[] = 'The form could not be verified. Reload the page and try again.';
    }
    if (isset($_SESSION['last_post']) && time() - $_SESSION['last_post'] < 20) { $errors[] = 'Please wait a few seconds before sending another message.'; }
    if ($old['name'] === '' || mb_strlen($old['name']) > 100) { $errors[] = 'Enter your name (up to 100 characters).'; }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $old['phone'])) { $errors[] = 'Enter a valid phone number.'; }
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) { $errors[] = 'Enter a valid email address or leave it blank.'; }
    if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 2000) { $errors[] = 'Message must be between 10 and 2000 characters.'; }
    if (!$errors) {
        $saved = false; $sent = false;
        if ($C['db_name'] !== '') {
            try {
                mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
                $db = new mysqli($C['db_host'], $C['db_user'], $C['db_pass'], $C['db_name']);
                $db->set_charset('utf8mb4');
                $st = $db->prepare('INSERT INTO enquiries (name, phone, email, message, ip, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
                $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
                $st->bind_param('sssss', $old['name'], $old['phone'], $old['email'], $old['message'], $ip);
                $st->execute(); $saved = true;
            } catch (Throwable $ex) { error_log('Enquiry save failed: ' . $ex->getMessage()); }
        }
        if ($C['enquiry_email'] !== '') {
            $body = "Name: {$old['name']}\nPhone: {$old['phone']}\nEmail: {$old['email']}\n\n{$old['message']}";
            $hdr = 'Content-Type: text/plain; charset=UTF-8';
            if ($old['email'] !== '') { $hdr .= "\r\nReply-To: " . $old['email']; }
            $sent = @mail($C['enquiry_email'], 'New website enquiry', $body, $hdr);
        }
        if ($saved || $sent) {
            $_SESSION['last_post'] = time(); $_SESSION['flash'] = 'Thank you. Your message has been received and we will contact you soon.';
            header('Location: ' . url('contact')); exit;
        }
        $errors[] = 'Your message could not be sent. Please call or email us directly.';
    }
}
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);

function title_desc(string $page, array $C, string $name): array {
    $map = ['home' => [$name, $C['description']], 'about' => ['About', ''], 'products' => ['Products', ''], 'contact' => ['Contact', ''],
            'privacy' => ['Privacy Policy', ''], 'terms' => ['Terms and Conditions', ''], '404' => ['Page not found', '']];
    [$t, $d] = $map[$page];
    return [$page === 'home' ? $t : $t . ' | ' . $name, $d];
}
[$title, $desc] = title_desc($page, $C, $name);
$canon = $C['site_url'] !== '' ? rtrim($C['site_url'], '/') . ($route === '' ? '/' : '/' . $route) : '';
$logo = has_file($C['logo']);
$nav = [['', 'Home']];
if ($C['about']) { $nav[] = ['about', 'About']; }
if ($C['categories']) { $nav[] = ['products', 'Products']; }
$nav[] = ['contact', 'Contact'];
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<?php if ($desc !== ''): ?><meta name="description" content="<?= e($desc) ?>">
<?php endif; ?>
<?php if (!$C['indexing'] || $page === '404'): ?><meta name="robots" content="noindex, nofollow">
<?php endif; ?>
<?php if ($canon !== ''): ?><link rel="canonical" href="<?= e($canon) ?>">
<meta property="og:url" content="<?= e($canon) ?>">
<?php endif; ?>
<meta property="og:type" content="website"><meta property="og:title" content="<?= e($title) ?>">
<?php if ($desc !== ''): ?><meta property="og:description" content="<?= e($desc) ?>">
<?php endif; ?>
<link rel="icon" href="<?= e(url('assets/favicon.svg')) ?>" type="image/svg+xml">
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@600;700&family=Public+Sans:wght@400;500;600&display=swap">
<link rel="stylesheet" href="<?= e(url('assets/style.css')) ?>">
<style>:root{--accent:<?= e($C['accent']) ?>;--ink:<?= e($C['ink']) ?>}</style>
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap bar">
    <a class="brand" href="<?= e(url()) ?>">
      <?php if ($logo): ?><img src="<?= e(url($C['logo'])) ?>" alt="<?= e($name) ?>" height="40"><?php else: ?><span><?= e($name) ?></span><?php endif; ?>
    </a>
    <nav aria-label="Main">
      <?php foreach ($nav as [$r, $label]): ?><a href="<?= e(url($r)) ?>"<?= $r === $route ? ' aria-current="page"' : '' ?>><?= e($label) ?></a><?php endforeach; ?>
    </nav>
  </div>
</header>
<main id="main">
<?php if ($page === 'home'): ?>
  <section class="hero">
    <div class="wrap hero-grid">
      <div>
        <h1><?= e($name) ?></h1>
        <?php if ($C['tagline'] !== ''): ?><p class="lead"><?= e($C['tagline']) ?></p><?php endif; ?>
        <p class="actions">
          <a class="btn" href="<?= e(url('contact')) ?>">Contact us</a>
          <?php if ($digits !== ''): ?><a class="btn ghost" href="tel:+<?= e(ltrim($digits, '+')) ?>">Call <?= e($C['phone']) ?></a><?php endif; ?>
        </p>
      </div>
      <?php if (has_file($C['hero_image'])): ?><img class="hero-img" src="<?= e(url($C['hero_image'])) ?>" alt="" width="640" height="480"><?php endif; ?>
    </div>
  </section>
  <?php if ($C['about']): ?>
  <section class="block"><div class="wrap narrow">
    <h2>About us</h2><p><?= e($C['about'][0]) ?></p><p><a class="text-link" href="<?= e(url('about')) ?>">Read more about us</a></p>
  </div></section>
  <?php endif; ?>
  <?php if ($C['categories']): ?>
  <section class="block"><div class="wrap">
    <h2>Products</h2>
    <div class="grid">
      <?php foreach ($C['categories'] as $cat): ?>
        <div class="cell"><h3><?= e($cat['name']) ?></h3><?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?></div>
      <?php endforeach; ?>
    </div>
    <p><a class="text-link" href="<?= e(url('products')) ?>">View all products</a></p>
  </div></section>
  <?php endif; ?>
  <?php if ($C['credentials']): ?>
  <section class="block"><div class="wrap">
    <h2>Registration details</h2>
    <dl class="facts"><?php foreach ($C['credentials'] as $c): ?><div><dt><?= e($c['label']) ?></dt><dd><?= e($c['value']) ?></dd></div><?php endforeach; ?></dl>
  </div></section>
  <?php endif; ?>

<?php elseif ($page === 'about'): ?>
  <section class="block page-head"><div class="wrap narrow"><h1>About <?= e($name) ?></h1>
    <?php foreach ($C['about'] as $p): ?><p><?= e($p) ?></p><?php endforeach; ?></div></section>

<?php elseif ($page === 'products'): ?>
  <section class="block page-head"><div class="wrap"><h1>Products</h1>
    <?php foreach ($C['categories'] as $cat): ?>
      <div class="cat"><h2><?= e($cat['name']) ?></h2>
        <?php if (!empty($cat['description'])): ?><p><?= e($cat['description']) ?></p><?php endif; ?>
        <?php if (!empty($cat['items'])): ?><ul class="items"><?php foreach ($cat['items'] as $it): ?><li><?= e($it) ?></li><?php endforeach; ?></ul><?php endif; ?>
      </div>
    <?php endforeach; ?>
    <p><a class="btn" href="<?= e(url('contact')) ?>">Ask for a quote</a></p>
  </div></section>

<?php elseif ($page === 'contact'): ?>
  <section class="block page-head"><div class="wrap contact-grid">
    <div>
      <h1>Contact</h1>
      <dl class="facts stack">
        <?php if ($C['phone'] !== ''): ?><div><dt>Phone</dt><dd><a href="tel:+<?= e(ltrim($digits, '+')) ?>"><?= e($C['phone']) ?></a></dd></div><?php endif; ?>
        <?php if ($C['whatsapp'] !== ''): ?><div><dt>WhatsApp</dt><dd><a href="https://wa.me/<?= e(preg_replace('/\D/', '', $C['whatsapp'])) ?>" rel="noopener">Message us</a></dd></div><?php endif; ?>
        <?php if ($C['email'] !== ''): ?><div><dt>Email</dt><dd><a href="mailto:<?= e($C['email']) ?>"><?= e($C['email']) ?></a></dd></div><?php endif; ?>
        <?php if ($C['address'] !== ''): ?><div><dt>Address</dt><dd><?= nl2br(e($C['address'])) ?></dd></div><?php endif; ?>
        <?php if ($C['hours'] !== ''): ?><div><dt>Hours</dt><dd><?= e($C['hours']) ?></dd></div><?php endif; ?>
      </dl>
    </div>
    <?php if ($form_on): ?>
    <form method="post" action="<?= e(url('contact')) ?>" novalidate>
      <h2>Send an enquiry</h2>
      <?php if ($flash): ?><p class="notice ok" role="status"><?= e($flash) ?></p><?php endif; ?>
      <?php if ($errors): ?><div class="notice err" role="alert"><?php foreach ($errors as $er): ?><p><?= e($er) ?></p><?php endforeach; ?></div><?php endif; ?>
      <input type="hidden" name="csrf" value="<?= e($_SESSION['csrf']) ?>">
      <div class="hp" aria-hidden="true"><label>Leave empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
      <label>Name<input type="text" name="name" value="<?= e($old['name']) ?>" maxlength="100" required autocomplete="name"></label>
      <label>Phone<input type="tel" name="phone" value="<?= e($old['phone']) ?>" maxlength="20" required autocomplete="tel"></label>
      <label>Email (optional)<input type="email" name="email" value="<?= e($old['email']) ?>" maxlength="150" autocomplete="email"></label>
      <label>Message<textarea name="message" rows="5" maxlength="2000" required><?= e($old['message']) ?></textarea></label>
      <button class="btn" type="submit">Send enquiry</button>
    </form>
    <?php endif; ?>
  </div></section>

<?php elseif ($page === 'privacy'): ?>
  <section class="block page-head"><div class="wrap narrow prose">
    <h1>Privacy Policy</h1>
    <p>This policy explains how <?= e($legal) ?> ("we", "us") handles personal information collected through this website.</p>
    <h2>Information we collect</h2>
    <p>If you use the enquiry form, we collect the name, phone number, email address (optional) and message you submit. Our server may also record technical data such as your IP address and browser type in standard access logs. We do not ask for payment details on this website.</p>
    <h2>How we use it</h2>
    <p>We use this information to reply to your enquiry, prepare quotations, and keep a record of our communication with you. We do not sell your personal information.</p>
    <h2>Sharing</h2>
    <p>We share information only with service providers who host or operate this website for us, or where the law requires it.</p>
    <h2>Cookies</h2>
    <p>This website uses a single session cookie to protect the enquiry form from misuse. It does not track you across other websites. Fonts are loaded from Google Fonts, which may receive your IP address when the page loads.</p>
    <h2>Retention and security</h2>
    <p>We keep enquiries for as long as needed to respond and for our business records, and we take reasonable steps to protect the data we hold.</p>
    <h2>Your choices</h2>
    <p>You may ask us to access, correct or delete the personal information you have given us, subject to applicable law including the Digital Personal Data Protection Act, 2023.</p>
    <h2>Contact</h2>
    <p>For privacy requests, contact <?= e($legal) ?><?= $C['email'] !== '' ? ' at ' . e($C['email']) : '' ?><?= $C['phone'] !== '' ? ' or ' . e($C['phone']) : '' ?>.<?= $C['address'] !== '' ? ' Address: ' . e(str_replace("\n", ', ', $C['address'])) . '.' : '' ?></p>
  </div></section>

<?php elseif ($page === 'terms'): ?>
  <section class="block page-head"><div class="wrap narrow prose">
    <h1>Terms and Conditions</h1>
    <p>By using this website you agree to these terms. The website is operated by <?= e($legal) ?>.</p>
    <h2>Information on this website</h2>
    <p>We try to keep product, specification and contact information accurate, but it may change without notice and is not an offer to sell. Images are for illustration unless stated otherwise.</p>
    <h2>Prices and quotations</h2>
    <p>Prices are confirmed only in a written quotation or invoice from us. Quoted prices, availability and delivery times may change until an order is confirmed.</p>
    <h2>Enquiries and orders</h2>
    <p>Submitting an enquiry does not create a contract. A contract is formed only when we confirm an order in writing and the terms in that confirmation apply.</p>
    <h2>Acceptable use</h2>
    <p>You agree not to misuse this website, attempt to gain unauthorised access, or submit false or harmful content through the enquiry form.</p>
    <h2>Intellectual property</h2>
    <p>The text, logos and images on this website belong to <?= e($legal) ?> or its licensors and may not be copied or reused without permission.</p>
    <h2>Liability</h2>
    <p>To the extent the law allows, we are not liable for loss arising from your use of this website or reliance on its content. Nothing here limits liability that cannot be limited by law.</p>
    <h2>Governing law</h2>
    <p>These terms are governed by the laws of India<?= $C['jurisdiction'] !== '' ? ', and the courts at ' . e($C['jurisdiction']) . ' have exclusive jurisdiction' : '' ?>.</p>
    <h2>Changes</h2>
    <p>We may update these terms from time to time. The version published on this page applies.</p>
  </div></section>

<?php else: ?>
  <section class="block page-head"><div class="wrap narrow"><h1>Page not found</h1><p>The page you asked for does not exist. <a class="text-link" href="<?= e(url()) ?>">Go to the home page</a>.</p></div></section>
<?php endif; ?>
</main>
<footer class="site-footer">
  <div class="wrap foot">
    <div>
      <strong><?= e($legal) ?></strong>
      <?php if ($C['address'] !== ''): ?><p><?= nl2br(e($C['address'])) ?></p><?php endif; ?>
      <?php if ($C['phone'] !== ''): ?><p><?= e($C['phone']) ?></p><?php endif; ?>
      <?php if ($C['email'] !== ''): ?><p><?= e($C['email']) ?></p><?php endif; ?>
    </div>
    <div>
      <?php foreach ($C['social'] as $s): ?><a href="<?= e($s['url']) ?>" rel="noopener"><?= e($s['label']) ?></a><?php endforeach; ?>
      <a href="<?= e(url('privacy-policy')) ?>">Privacy Policy</a>
      <a href="<?= e(url('terms-and-conditions')) ?>">Terms and Conditions</a>
    </div>
  </div>
  <div class="wrap copy">&copy; <?= date('Y') ?> <?= e($legal) ?>. All rights reserved.</div>
</footer>
</body>
</html>

<?php
require 'config.php';
require 'function.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $honeypot = trim($_POST['website'] ?? ''); // hidden field, real users leave it blank

    if ($honeypot === '') { // only process if not a bot
        if ($name === '') $errors[] = 'Please enter your name.';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Please enter a valid email address.';
        if ($message === '') $errors[] = 'Please enter a message.';

        if (empty($errors)) {
            $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param('sssss', $name, $email, $phone, $subject, $message);
            $stmt->execute();
            $stmt->close();

            // Optional: also try emailing you a copy (works if your host has mail() configured)
            $to = 'you@yourdomain.com'; // <-- change this to your real inbox
            $mailSubject = 'New Contact Form Message' . ($subject ? ': ' . $subject : '');
            $mailBody = "Name: $name\nEmail: $email\nPhone: $phone\n\nMessage:\n$message";
            $headers = "From: no-reply@yourdomain.com\r\nReply-To: $email";
            @mail($to, $mailSubject, $mailBody, $headers);

            $success = true;
            $name = $email = $phone = $subject = $message = ''; // clear form
        }
    } else {
        $success = true; // silently "succeed" for bots, don't reveal the honeypot
    }
}

$pageTitle = 'Contact Us';
$pageDesc = 'Get in touch with Tidhan Software Developers — we usually reply within one business day.';

// ---- EDIT THESE to your real details ----
$companyName   = 'Tidhan Software Developers';
$addressLine1  = '22, Neera Enclave, Sarvodaya Nagar, Mohba Bazar';
$addressLine2  = 'Raipur, Chhattisgarh 492099, India';
$lat           = 21.2613289;
$lng           = 81.5862027;
$phoneDisplay  = '+91 7056971967';
$phoneHref     = '+917056971967';
$emailDisplay  = 'support@tidhansolutations.com';
$mapEmbedSrc   = 'https://maps.google.com/maps?q=' . $lat . ',' . $lng . '&t=&z=16&ie=UTF8&iwloc=&output=embed';
$mapLinkHref   = 'https://www.google.com/maps?q=' . $lat . ',' . $lng;
$whatsappHref  = 'https://wa.me/917056971967';
$hours = [
    ['Monday', 'Friday', '11:00 AM', '7:00 PM'],
    ['Saturday', 'Saturday', '12:00 PM', '4:00 PM'],
    ['Sunday', 'Sunday', null, null], // closed
];
$faqs = [
    ['How soon will I get a reply?', 'We usually respond within one business day, often sooner.'],
    ['Do you take projects outside Chhattisgarh?', 'Yes — we work with clients across India and remotely worldwide.'],
    ['Can we schedule a call instead?', 'Sure, mention a good time in your message and we\'ll set one up.'],
];

// ---- Work out whether the office is open right now, from the hours above ----
function tidhan_is_open_now(array $hours): bool {
    $tz  = new DateTimeZone('Asia/Kolkata');
    $now = new DateTime('now', $tz);
    $dayIndex = (int) $now->format('N'); // 1 (Mon) .. 7 (Sun)
    $allDays  = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];
    $today = $allDays[$dayIndex];

    foreach ($hours as [$fromDay, $toDay, $open, $close]) {
        $fromIndex = array_search($fromDay, $allDays);
        $toIndex   = array_search($toDay, $allDays);
        if ($fromIndex === false || $toIndex === false) continue;
        if ($dayIndex < $fromIndex || $dayIndex > $toIndex) continue;
        if ($open === null || $close === null) return false; // closed today

        $openT  = DateTime::createFromFormat('g:i A', $open, $tz);
        $closeT = DateTime::createFromFormat('g:i A', $close, $tz);
        if (!$openT || !$closeT) return false;
        $openT->setDate((int) $now->format('Y'), (int) $now->format('m'), (int) $now->format('d'));
        $closeT->setDate((int) $now->format('Y'), (int) $now->format('m'), (int) $now->format('d'));
        return $now >= $openT && $now <= $closeT;
    }
    return false;
}
$isOpenNow = tidhan_is_open_now($hours);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<!-- PRIMARY SEO -->
<title><?= e($pageTitle) ?> | <?= e($companyName) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta name="author" content="Bhoumik Sharma - Tidhan Software Developers">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="geo.region" content="IN-CT">
<meta name="geo.placename" content="Raipur, Chhattisgarh">
<link rel="canonical" href="https://tidhansolutations.com/contact.php">

<!-- OPEN GRAPH -->
<meta property="og:title" content="<?= e($pageTitle) ?> | <?= e($companyName) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="https://tidhansolutations.com/wel_image/welcome.png">
<meta property="og:url" content="https://tidhansolutations.com/contact.php">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="<?= e($companyName) ?>">

<!-- SCHEMA: BreadcrumbList -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://tidhansolutations.com/" },
    { "@type": "ListItem", "position": 2, "name": "Contact Us", "item": "https://tidhansolutations.com/contact.php" }
  ]
}
</script>

<!-- SCHEMA: FAQ -->
<script type="application/ld+json">
<?= json_encode([
  "@context" => "https://schema.org",
  "@type" => "FAQPage",
  "mainEntity" => array_map(function ($f) {
      return [
        "@type" => "Question",
        "name" => $f[0],
        "acceptedAnswer" => ["@type" => "Answer", "text" => $f[1]]
      ];
  }, $faqs)
], JSON_UNESCAPED_SLASHES) ?>
</script>

<link rel="shortcut icon" href="Tidhanfav.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
  --blue:#1857F7; --blue-lt:#EEF3FF; --blue-md:#C7D7FF; --blue-dark:#0F40CC;
  --green:#22C55E; --red:#DC2626; --red-lt:#FEF2F2;
  --dark:#0A0F1E; --dark2:#111827; --body-c:#374151; --muted:#6B7280;
  --border:#E5E9F2; --bg:#F8FAFF; --grad:linear-gradient(135deg,#1857F7 0%,#0F40CC 100%);
}
body{font-family:'Poppins',sans-serif;color:var(--body-c);background:#fff;line-height:1.75;}
h1,h2,h3,h4{font-family:'Poppins',sans-serif;color:var(--dark);}
.navbar{background:rgba(255,255,255,.97);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);}
.nav-logo-icon{width:38px;height:38px;background:var(--grad);border-radius:10px;display:flex;align-items:center;justify-content:center;font-weight:900;color:#fff;}
.logo-name{font-weight:700;color:var(--dark);font-size:1.05rem;line-height:1;}
.logo-tag{font-size:.6rem;font-weight:600;color:var(--blue);letter-spacing:.08em;text-transform:uppercase;}
.navbar .nav-link{font-weight:600;color:var(--body-c)!important;font-size:.9rem;}
.navbar .nav-link:hover,.navbar .nav-link.active{color:var(--blue)!important;}
.nav-cta{background:var(--grad)!important;color:#fff!important;border-radius:8px;padding:.55rem 1.3rem!important;}

.page-hero{background:var(--bg);padding:150px 0 50px;position:relative;overflow:hidden;text-align:center;}
.page-hero::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(24,87,247,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(24,87,247,.04) 1px,transparent 1px);background-size:48px 48px;}
.breadcrumb-nav{font-size:.82rem;color:var(--muted);position:relative;z-index:1;}
.breadcrumb-nav a{color:var(--muted);text-decoration:none;}
.breadcrumb-nav a:hover{color:var(--blue);}
.sec-label{display:inline-block;font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue);background:var(--blue-lt);padding:5px 14px;border-radius:100px;border:1px solid var(--blue-md);margin-bottom:12px;}
.page-title{font-weight:800;font-size:clamp(2rem,4vw,3rem);letter-spacing:-.5px;position:relative;z-index:1;}
.page-desc{color:var(--muted);max-width:640px;margin:0 auto 26px;position:relative;z-index:1;}

.hero-links{display:flex;gap:14px;flex-wrap:wrap;justify-content:center;position:relative;z-index:1;}
.hero-links a{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1.5px solid var(--border);border-radius:100px;padding:.6rem 1.3rem;font-weight:600;font-size:.85rem;color:var(--dark);text-decoration:none;transition:.2s;}
.hero-links a:hover{border-color:var(--blue);color:var(--blue-dark);background:var(--blue-lt);transform:translateY(-2px);}
.hero-links a i{color:var(--blue);}
.hero-links a.wa{background:#25D366;border-color:transparent;color:#fff;}
.hero-links a.wa i{color:#fff;}
.hero-links a.wa:hover{background:#1dba58;color:#fff;}

.section{padding:60px 0;}

.alert-box{padding:16px 20px;border-radius:12px;margin-bottom:32px;font-size:.9rem;border:1px solid transparent;}
.alert-box.ok{background:#ECFDF3;color:#15803D;border-color:#BBF7D0;}
.alert-box.err{background:var(--red-lt);color:var(--red);border-color:#FECACA;}
.alert-box.err ul{margin:0;padding-left:18px;}

/* INFO CARDS (left column) */
.info-card{border:1px solid var(--border);border-radius:18px;padding:28px;margin-bottom:24px;background:#fff;}
.info-card h3{font-size:1.02rem;font-weight:700;margin-bottom:14px;display:flex;align-items:center;gap:10px;}
.info-card h3 i{color:var(--blue);font-size:.95rem;}
.status-pill{display:inline-flex;align-items:center;gap:6px;font-size:.78rem;font-weight:700;padding:4px 12px;border-radius:100px;margin-bottom:14px;}
.status-pill.open{background:#ECFDF3;color:#15803D;}
.status-pill.closed{background:var(--bg);color:var(--muted);}
.status-pill .dot{width:6px;height:6px;border-radius:50%;background:currentColor;}
.addr-line{font-size:.95rem;color:var(--dark);font-weight:600;}
.addr-sub{color:var(--muted);font-size:.85rem;margin-top:3px;}
.coords{display:inline-block;margin-top:12px;font-size:.8rem;color:var(--blue);text-decoration:none;font-weight:600;}
.coords:hover{color:var(--blue-dark);text-decoration:underline;}
.map-frame{border-radius:14px;overflow:hidden;margin-top:18px;border:1px solid var(--border);}
.map-frame iframe{width:100%;height:200px;border:0;display:block;}

.hours-list{list-style:none;margin:0;padding:0;}
.hours-list li{display:flex;justify-content:space-between;gap:16px;padding:10px 0;border-bottom:1px solid var(--border);font-size:.88rem;}
.hours-list li:last-child{border-bottom:none;}
.hours-list .d{color:var(--muted);font-weight:600;}
.hours-list .t{font-weight:700;color:var(--dark);}

.plain-row{display:flex;flex-direction:column;gap:14px;font-size:.9rem;}
.plain-row a{text-decoration:none;color:var(--dark);font-weight:600;display:flex;align-items:center;gap:10px;}
.plain-row a:hover{color:var(--blue);}
.plain-row a i{color:var(--blue);width:16px;}

.social-row{display:flex;gap:10px;margin-top:4px;}
.social-row a{width:36px;height:36px;border-radius:9px;background:var(--bg);border:1px solid var(--border);display:flex;align-items:center;justify-content:center;color:var(--muted);text-decoration:none;transition:.2s;}
.social-row a:hover{background:var(--blue);color:#fff;border-color:var(--blue);}

/* FORM CARD (right column) */
.form-card{border:1px solid var(--border);border-radius:18px;padding:34px;background:#fff;}
.form-card h3{font-size:1.3rem;font-weight:700;margin-bottom:6px;}
.form-card .lead{color:var(--muted);font-size:.9rem;margin-bottom:26px;}

label{display:block;font-size:.78rem;font-weight:700;color:var(--dark);margin-bottom:6px;text-transform:uppercase;letter-spacing:.03em;}
.field{margin-bottom:20px;}
.row-2{display:grid;grid-template-columns:1fr 1fr;gap:20px;}
@media(max-width:520px){.row-2{grid-template-columns:1fr;}}
input[type=text],input[type=email],input[type=tel],textarea{
  width:100%;padding:.7rem .9rem;border:1.5px solid var(--border);border-radius:10px;
  font-size:.92rem;font-family:inherit;background:var(--bg);color:var(--dark);
}
input:focus,textarea:focus{outline:none;border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-lt);background:#fff;}
textarea{resize:vertical;min-height:120px;}

.btn-submit{background:var(--grad);color:#fff;border:none;padding:.85rem 2rem;border-radius:9px;font-size:.9rem;font-weight:700;cursor:pointer;box-shadow:0 6px 20px rgba(24,87,247,.3);transition:.2s;}
.btn-submit:hover{transform:translateY(-2px);box-shadow:0 10px 26px rgba(24,87,247,.38);}

.hp-field{position:absolute;left:-9999px;top:-9999px;}

/* FAQ (matches About/Clients accordion) */
.accordion-item2{border:1.5px solid var(--border)!important;border-radius:12px!important;overflow:hidden;margin-bottom:10px;}
.accordion-item2 .accordion-button{font-weight:700;color:var(--dark);font-size:.92rem;background:#fff;border:none;width:100%;text-align:left;padding:16px 20px;display:flex;justify-content:space-between;align-items:center;cursor:pointer;}
.accordion-item2 .accordion-button:hover{color:var(--blue);}
.accordion-item2 .accordion-body{padding:0 20px 18px;color:var(--muted);font-size:.87rem;line-height:1.8;}

footer{background:var(--dark);padding:50px 0 24px;}
.footer-about{color:rgba(255,255,255,.4);font-size:.85rem;}
.footer-contact{color:rgba(255,255,255,.45);font-size:.85rem;}
.footer-contact a{color:rgba(255,255,255,.45);text-decoration:none;}
footer h4{font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.8);}
.footer-links a{color:rgba(255,255,255,.4);text-decoration:none;font-size:.85rem;}
.footer-links a:hover{color:#fff;}

@media(max-width:767px){ .page-hero{padding-top:110px;} }
</style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/header.php'; ?>

<!-- PAGE HERO -->
<header class="page-hero">
  <div class="container">
    <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb"><a href="index.php">Home</a> / <span class="text-dark">Contact Us</span></nav>
    <span class="sec-label">Get In Touch</span>
    <h1 class="page-title mb-3">Let's Build Your Next System</h1>
    <p class="page-desc"><?= e($pageDesc) ?></p>
    <div class="hero-links">
      <a href="mailto:<?= e($emailDisplay) ?>"><i class="fas fa-envelope"></i><?= e($emailDisplay) ?></a>
      <a href="tel:<?= e($phoneHref) ?>"><i class="fas fa-phone"></i><?= e($phoneDisplay) ?></a>
      <a class="wa" href="<?= e($whatsappHref) ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i>WhatsApp Us</a>
    </div>
  </div>
</header>

<section class="section">
  <div class="container" style="max-width:1080px;">

    <?php if ($success): ?>
      <div class="alert-box ok"><i class="fas fa-circle-check me-2"></i>Thanks! Your message has been sent — we'll get back to you shortly.</div>
    <?php elseif ($errors): ?>
      <div class="alert-box err">
        <ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul>
      </div>
    <?php endif; ?>

    <div class="row g-5">
      <div class="col-lg-5">

        <div class="info-card">
          <h3><i class="fas fa-location-dot"></i>Our Office</h3>
          <span class="status-pill <?= $isOpenNow ? 'open' : 'closed' ?>"><span class="dot"></span><?= $isOpenNow ? 'Open now' : 'Closed right now' ?></span>
          <div class="addr-line"><?= e($addressLine1) ?></div>
          <div class="addr-sub"><?= e($addressLine2) ?></div>
          <a class="coords" href="<?= e($mapLinkHref) ?>" target="_blank" rel="noopener"><?= number_format($lat, 4) ?>&deg; N, <?= number_format($lng, 4) ?>&deg; E — view on Google Maps</a>
          <div class="map-frame">
            <iframe src="<?= e($mapEmbedSrc) ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
          </div>
        </div>

        <div class="info-card">
          <h3><i class="fas fa-clock"></i>Hours</h3>
          <ul class="hours-list">
            <?php foreach ($hours as [$fromDay, $toDay, $open, $close]): ?>
              <li>
                <span class="d"><?= e($fromDay === $toDay ? $fromDay : $fromDay . ' – ' . $toDay) ?></span>
                <span class="t"><?= $open ? e($open . ' – ' . $close) : 'Closed' ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div class="info-card">
          <h3><i class="fas fa-share-nodes"></i>Elsewhere</h3>
          <div class="social-row">
            <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
            <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" aria-label="X"><i class="fab fa-x-twitter"></i></a>
          </div>
        </div>

      </div>

      <div class="col-lg-7">
        <div class="form-card">
          <h3>Send a Message</h3>
          <p class="lead">Tell us about your project — we'll reply within one business day.</p>
          <form method="POST" novalidate>
            <div class="field hp-field">
              <label for="website">Website</label>
              <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
            </div>
            <div class="row-2">
              <div class="field">
                <label for="name">Name *</label>
                <input type="text" id="name" name="name" value="<?= e($name ?? '') ?>" required>
              </div>
              <div class="field">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="<?= e($email ?? '') ?>" required>
              </div>
            </div>
            <div class="row-2">
              <div class="field">
                <label for="phone">Phone</label>
                <input type="tel" id="phone" name="phone" value="<?= e($phone ?? '') ?>">
              </div>
              <div class="field">
                <label for="subject">Subject</label>
                <input type="text" id="subject" name="subject" value="<?= e($subject ?? '') ?>">
              </div>
            </div>
            <div class="field">
              <label for="message">Message *</label>
              <textarea id="message" name="message" required><?= e($message ?? '') ?></textarea>
            </div>
            <button type="submit" class="btn-submit"><i class="fas fa-paper-plane me-2"></i>Send Message</button>
          </form>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- FAQ -->
<section class="section" style="background:var(--bg);">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width:640px;">
      <span class="sec-label">FAQ</span>
      <h2 class="mb-2" style="font-weight:700;font-size:1.8rem;">Frequently Asked</h2>
    </div>
    <div class="mx-auto" style="max-width:760px;">
      <?php foreach ($faqs as $i => $f): ?>
        <details class="accordion-item2" <?= $i === 0 ? 'open' : '' ?>>
          <summary class="accordion-button"><?= e($f[0]) ?><i class="fas fa-plus" style="color:var(--muted);font-size:.8rem;"></i></summary>
          <div class="accordion-body"><?= e($f[1]) ?></div>
        </details>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
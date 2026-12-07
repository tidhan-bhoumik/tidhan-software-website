<?php
require 'config.php';
require 'function.php';

$pageTitle = 'Custom ERP Software Company in Raipur | Accounting, CRM, HR & Inventory in One System – Tidhan';
$pageDesc  = 'Custom ERP software for Raipur & Chhattisgarh businesses — Accounting, CRM, HR, Inventory, Sales & Purchase in one connected system, built around how your departments actually work. Free demo: +91 7056971967.';
$canonicalUrl = 'https://tidhansolutations.com/erp.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="format-detection" content="telephone=yes">

<!-- PRIMARY SEO -->
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta name="keywords" content="ERP software company in Raipur, custom ERP Chhattisgarh, accounts software company in Raipur, accounting software Raipur, CRM software company in Raipur, inventory management software Raipur, sales and purchase software Raipur, business management software Chhattisgarh, ERP software Bilaspur, ERP software Durg Bhilai, ERP development company Raipur">
<meta name="author" content="Bhoumik Sharma - Tidhan Software Developers">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="geo.region" content="IN-CT">
<meta name="geo.placename" content="Raipur, Chhattisgarh">
<meta name="geo.position" content="21.2514;81.6296">
<meta name="ICBM" content="21.2514, 81.6296">
<link rel="canonical" href="<?= e($canonicalUrl) ?>">

<!-- OPEN GRAPH -->
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:image" content="https://tidhansolutations.com/wel_image/welcome.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Tidhan Software Developers">

<!-- TWITTER CARD -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDesc) ?>">
<meta name="twitter:image" content="https://tidhansolutations.com/wel_image/welcome.png">

<!-- SCHEMA: Service -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "serviceType": "ERP Software Development",
  "name": "Custom ERP Software Development in Raipur, Chhattisgarh",
  "description": "Custom ERP (Enterprise Resource Planning) development covering Accounting, CRM, HR, Inventory, Sales and Purchase in one connected system, built around each company's own departments and approval workflow rather than a fixed template.",
  "provider": {
    "@type": "LocalBusiness",
    "name": "Tidhan Software Developers",
    "telephone": "+917056971967",
    "email": "tidhanssoftwaredevelopers@gmail.com",
    "url": "https://tidhansolutations.com/erp.php",
    "address": {
      "@type": "PostalAddress",
      "streetAddress": "22, Neera Enclave, Mohba Bazar",
      "addressLocality": "Raipur",
      "addressRegion": "Chhattisgarh",
      "postalCode": "492009",
      "addressCountry": "IN"
    }
  },
  "areaServed": [
    { "@type": "City", "name": "Raipur" },
    { "@type": "City", "name": "Bilaspur" },
    { "@type": "City", "name": "Durg" },
    { "@type": "City", "name": "Bhilai" },
    { "@type": "City", "name": "Korba" },
    { "@type": "City", "name": "Raigarh" },
    { "@type": "City", "name": "Rajnandgaon" },
    { "@type": "City", "name": "Jagdalpur" },
    { "@type": "City", "name": "Ambikapur" },
    { "@type": "State", "name": "Chhattisgarh" }
  ],
  "hasOfferCatalog": {
    "@type": "OfferCatalog",
    "name": "ERP Modules",
    "itemListElement": [
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Accounting & Finance Module" } },
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "CRM & Sales Pipeline" } },
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "HR & Payroll Module" } },
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Inventory & Stock Management" } },
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Sales & Purchase Management" } },
      { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Reports & Analytics Dashboard" } }
    ]
  }
}
</script>

<!-- SCHEMA: FAQ (matches visible FAQ section below) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
    { "@type": "Question", "name": "Which is the best ERP software company in Raipur?", "acceptedAnswer": { "@type": "Answer", "text": "Tidhan Software Developers is a Raipur-based ERP company building custom Accounting, CRM, HR and Inventory systems for businesses across Chhattisgarh, connected in one platform instead of separate disconnected tools." } },
    { "@type": "Question", "name": "Is there a separate accounts software company option, or only full ERP?", "acceptedAnswer": { "@type": "Answer", "text": "We can build just the Accounting module on its own as accounts software, or as part of the full ERP alongside CRM, HR and Inventory — whichever matches your current stage and budget." } },
    { "@type": "Question", "name": "What modules can be included in the ERP?", "acceptedAnswer": { "@type": "Answer", "text": "Accounting and finance, CRM and sales pipeline, HR and payroll, inventory and stock management, sales and purchase orders, and a reporting dashboard for management. Modules can be added incrementally rather than all at once." } },
    { "@type": "Question", "name": "How much does custom ERP software cost in Raipur?", "acceptedAnswer": { "@type": "Answer", "text": "Cost depends on which modules you need and how many users will access the system. We scope it as a fixed quote after understanding your current departments and processes — contact us for a free consultation." } },
    { "@type": "Question", "name": "Can we start with one module and add more later?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Most clients start with Accounting or CRM and add HR, Inventory or Sales & Purchase modules later as the business grows, without rebuilding what's already in place." } },
    { "@type": "Question", "name": "Do you provide ERP software outside Raipur, across Chhattisgarh?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. We deploy ERP systems for businesses across Chhattisgarh, including Bilaspur, Durg, Bhilai, Korba, Raigarh, Rajnandgaon, Jagdalpur and Ambikapur, with remote onboarding and support." } }
  ]
}
</script>

<!-- SCHEMA: BreadcrumbList -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://tidhansolutations.com/" },
    { "@type": "ListItem", "position": 2, "name": "Custom ERP Software", "item": "<?= e($canonicalUrl) ?>" }
  ]
}
</script>

<link rel="shortcut icon" href="Tidhanfav.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
  --blue:#1857F7; --blue-lt:#EEF3FF; --blue-md:#C7D7FF; --blue-dark:#0F40CC;
  --green:#22C55E; --dark:#0A0F1E; --dark2:#111827; --body-c:#374151; --muted:#6B7280;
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
.page-desc{color:var(--muted);max-width:660px;margin:0 auto;position:relative;z-index:1;}
.hero-cta{margin-top:28px;position:relative;z-index:1;}
.btn-call-hero{background:var(--grad);color:#fff;border-radius:9px;padding:.85rem 1.9rem;font-weight:700;font-size:.92rem;display:inline-flex;align-items:center;}
.btn-call-hero:hover{color:#fff;opacity:.92;}
.btn-wa-hero{background:#25D366;color:#fff;border-radius:9px;padding:.85rem 1.9rem;font-weight:700;font-size:.92rem;display:inline-flex;align-items:center;margin-left:10px;}
.btn-wa-hero:hover{background:#1dba58;color:#fff;}
@media (max-width:576px){ .btn-wa-hero{margin-left:0;margin-top:10px;} }

.section{padding:60px 0;}

/* module cards */
.mod-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:26px;height:100%;transition:.2s;}
.mod-card:hover{box-shadow:0 12px 28px rgba(24,87,247,.09);transform:translateY(-3px);}
.mod-card .icon{width:48px;height:48px;border-radius:12px;background:var(--blue-lt);color:var(--blue);display:flex;align-items:center;justify-content:center;font-size:20px;margin-bottom:14px;}
.mod-card h3{font-size:17px;margin-bottom:6px;}
.mod-card p{color:var(--muted);font-size:14px;margin:0 0 10px;}
.mod-card a.mod-link{font-size:.82rem;font-weight:700;color:var(--blue-dark);}

.feature-list{list-style:none;padding:0;margin:0;}
.feature-list li{display:flex;gap:10px;align-items:flex-start;margin-bottom:14px;font-size:.92rem;color:var(--body-c);}
.feature-list i{color:var(--green);margin-top:3px;flex-shrink:0;}

/* module deep-dive rows */
.module-row{display:flex;gap:22px;align-items:flex-start;padding:26px 0;border-bottom:1px solid var(--border);}
.module-row:last-child{border-bottom:none;}
.module-row .num-badge{width:44px;height:44px;flex-shrink:0;border-radius:12px;background:var(--blue-lt);color:var(--blue-dark);display:flex;align-items:center;justify-content:center;font-weight:800;font-size:1.05rem;}
.module-row h3{font-size:1.05rem;margin-bottom:6px;}
.module-row p{color:var(--muted);font-size:.9rem;margin:0;}

/* process steps */
.process-step{position:relative;padding-left:56px;margin-bottom:26px;}
.process-step .num{position:absolute;left:0;top:0;width:38px;height:38px;border-radius:10px;background:var(--grad);color:#fff;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.9rem;}
.process-step h3{font-size:16px;margin-bottom:4px;}
.process-step p{color:var(--muted);margin:0;font-size:.88rem;}

/* comparison table */
.compare-table{width:100%;border-collapse:separate;border-spacing:0;background:#fff;border-radius:14px;overflow:hidden;border:1px solid var(--border);}
.compare-table th,.compare-table td{padding:15px 18px;font-size:.88rem;text-align:left;border-bottom:1px solid var(--border);}
.compare-table th{background:var(--bg);color:var(--blue-dark);font-weight:700;}
.compare-table td.yes{color:#12875A;font-weight:600;}
.compare-table td.no{color:#B4231F;}
.compare-table tr:last-child td{border-bottom:none;}

/* district chips */
.district-chip{display:inline-block;background:var(--blue-lt);color:var(--blue-dark);padding:7px 15px;border-radius:100px;font-size:.82rem;font-weight:600;margin:4px;}

/* related cards */
.related-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:22px;height:100%;}
.related-card a{color:var(--blue-dark);font-weight:700;font-size:.95rem;}
.related-card p{color:var(--muted);font-size:.85rem;margin:6px 0 0;}

.accordion-item2{border:1.5px solid var(--border)!important;border-radius:12px!important;overflow:hidden;margin-bottom:10px;}
.accordion-item2 .accordion-button{font-weight:700;color:var(--dark)!important;font-size:.9rem;}
.accordion-item2 .accordion-button:not(.collapsed){background:var(--bg)!important;box-shadow:none!important;color:var(--blue-dark)!important;}
.accordion-item2 .accordion-button:focus{box-shadow:none;}

.cta-box{background:var(--grad);border-radius:20px;padding:44px 36px;text-align:center;}
.btn-white{background:#fff;color:var(--blue);border-radius:9px;padding:.8rem 1.8rem;font-weight:700;font-size:.9rem;}
.btn-white:hover{background:var(--blue-lt);color:var(--blue-dark);}
.btn-wa{background:#25D366;color:#fff;border-radius:9px;padding:.8rem 1.8rem;font-weight:700;font-size:.9rem;}
.btn-wa:hover{background:#1dba58;color:#fff;}

footer{background:var(--dark);padding:50px 0 24px;}
.footer-about{color:rgba(255,255,255,.4);font-size:.85rem;}
.footer-contact{color:rgba(255,255,255,.45);font-size:.85rem;}
.footer-contact a{color:rgba(255,255,255,.45);text-decoration:none;}
footer h4{font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.8);}
.footer-links a{color:rgba(255,255,255,.4);text-decoration:none;font-size:.85rem;}
.footer-links a:hover{color:#fff;}
.social-btn{width:36px;height:36px;border-radius:9px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.4);text-decoration:none;}
.social-btn:hover{background:var(--blue);color:#fff;}

@media(max-width:767px){ .page-hero{padding-top:110px;} .module-row{flex-direction:column;} }
</style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/header.php'; ?>

<!-- PAGE HERO -->
<header class="page-hero">
  <div class="container">
    <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb"><a href="index.php">Home</a> / <span class="text-dark">Custom ERP Software</span></nav>
    <span class="sec-label">Custom ERP Software</span>
    <h1 class="page-title mb-3">Your Custom ERP in Raipur — Accounting, HR, CRM &amp; Every Department in One System</h1>
    <p class="page-desc">Stop running Accounting in Tally, leads in a notebook, HR in Excel and stock on paper. A Tidhan ERP puts every department of your business — Accounting, CRM, HR, Inventory, Sales &amp; Purchase — on one connected platform, built around how your company actually runs.</p>
    <div class="hero-cta">
      <a href="tel:+917056971967" class="btn-call-hero"><i class="fa-solid fa-phone me-2"></i>Call +91 7056971967</a>
      <a href="https://wa.me/917056971967" class="btn-wa-hero" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp me-2"></i>WhatsApp Us</a>
    </div>
  </div>
</header>

<!-- INTRO -->
<section class="section pb-0">
  <div class="container" style="max-width:820px;">
    <p style="color:var(--muted);font-size:1.02rem;">
      Search for an <strong>accounts software company in Raipur</strong>, a <strong>CRM software company in
      Raipur</strong>, or an <strong>ERP software company in Raipur</strong> and you'll usually get pointed to three
      different vendors — one for billing, one for leads, one for HR. Each one is another login, another monthly
      fee, and another system that doesn't know what the other two are doing. A custom ERP from Tidhan Software
      Developers replaces all three with one platform: the same customer record used by your CRM shows up in
      Accounting when the invoice is raised, and the same employee record used by HR feeds straight into payroll.
    </p>
    <p style="color:var(--muted);font-size:1.02rem;">
      We build it module by module around your actual departments — not a one-size-fits-all package. A trading
      business in Raipur might start with Accounting and Inventory; a services company might start with CRM and
      HR. Either way, the modules are designed to plug into each other from day one, so adding a department later
      doesn't mean rebuilding what you already have.
    </p>
  </div>
</section>

<!-- MODULE OVERVIEW CARDS -->
<section class="section">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width:640px;">
      <span class="sec-label">What's included</span>
      <h2 style="font-weight:700;font-size:1.9rem;">ERP Modules We Build</h2>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="mod-card">
          <div class="icon"><i class="fa-solid fa-calculator"></i></div>
          <h3>Accounting &amp; Finance</h3>
          <p>Invoicing, ledgers, GST-ready billing, expense tracking and financial reports — replacing Tally or manual bookkeeping for growing teams.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mod-card">
          <div class="icon"><i class="fa-solid fa-users-gear"></i></div>
          <h3>CRM &amp; Sales Pipeline</h3>
          <p>Track leads, follow-ups and deals in one pipeline your sales team actually updates, with visibility for management.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mod-card">
          <div class="icon"><i class="fa-solid fa-id-badge"></i></div>
          <h3>HR &amp; Payroll</h3>
          <p>Attendance, leave and payroll for your team.</p>
          <a href="/hrms.php" class="mod-link">See our dedicated HRMS page →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mod-card">
          <div class="icon"><i class="fa-solid fa-boxes-stacked"></i></div>
          <h3>Inventory &amp; Stock</h3>
          <p>Real-time stock levels, low-stock alerts and warehouse tracking so you're not counting shelves manually.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mod-card">
          <div class="icon"><i class="fa-solid fa-cart-shopping"></i></div>
          <h3>Sales &amp; Purchase</h3>
          <p>Purchase orders, vendor management and sales orders linked directly to inventory and accounting.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mod-card">
          <div class="icon"><i class="fa-solid fa-chart-pie"></i></div>
          <h3>Reports &amp; Dashboard</h3>
          <p>A single management dashboard pulling numbers from every module — no more waiting on five people for five reports.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- MODULE DEEP DIVE (keyword coverage) -->
<section class="section" style="background:var(--bg);">
  <div class="container" style="max-width:820px;">
    <div class="text-center mx-auto mb-4" style="max-width:640px;">
      <span class="sec-label">By department</span>
      <h2 style="font-weight:700;font-size:1.9rem;">ERP for Every Business Module in Raipur</h2>
    </div>

    <div class="module-row">
      <div class="num-badge">01</div>
      <div>
        <h3>Accounting Software Company in Raipur</h3>
        <p>As an accounts software company in Raipur, we build GST-compliant invoicing, ledger management, expense tracking and P&amp;L reporting — either as a standalone accounting system or as the Accounting module inside your full ERP.</p>
      </div>
    </div>

    <div class="module-row">
      <div class="num-badge">02</div>
      <div>
        <h3>CRM Software Company in Raipur</h3>
        <p>As a CRM software company in Raipur, we build lead tracking, follow-up reminders and a sales pipeline your team will actually use — connected to Accounting so a closed deal turns into an invoice without re-entering data.</p>
      </div>
    </div>

    <div class="module-row">
      <div class="num-badge">03</div>
      <div>
        <h3>Inventory Management Software in Raipur</h3>
        <p>Stock counts, purchase-to-sale tracking and low-stock alerts, built for traders, distributors and manufacturers across Chhattisgarh who are still tracking inventory on paper or spreadsheets.</p>
      </div>
    </div>

    <div class="module-row">
      <div class="num-badge">04</div>
      <div>
        <h3>Sales &amp; Purchase Software in Raipur</h3>
        <p>Purchase orders, vendor records and sales orders in one place, feeding straight into your accounting ledger and inventory counts automatically.</p>
      </div>
    </div>

    <div class="module-row">
      <div class="num-badge">05</div>
      <div>
        <h3>HR Software in Raipur</h3>
        <p>Attendance, leave and payroll — built as its own dedicated system. <a href="/hrms.php" style="color:var(--blue-dark);font-weight:600;">See full details on our HRMS page</a>.</p>
      </div>
    </div>
  </div>
</section>

<!-- CUSTOM VS OFF-THE-SHELF -->
<section class="section">
  <div class="container" style="max-width:900px;">
    <div class="text-center mx-auto mb-4" style="max-width:640px;">
      <span class="sec-label">The real difference</span>
      <h2 style="font-weight:700;font-size:1.9rem;">Custom ERP vs. Buying Separate Tools</h2>
    </div>
    <div class="table-responsive">
      <table class="compare-table">
        <tr>
          <th>What you need</th>
          <th>Separate tools (Tally + CRM app + Excel)</th>
          <th>Tidhan Custom ERP</th>
        </tr>
        <tr>
          <td>One customer record across departments</td>
          <td class="no">Re-entered in each tool</td>
          <td class="yes">Shared across modules</td>
        </tr>
        <tr>
          <td>Single management dashboard</td>
          <td class="no">Manually compiled from each tool</td>
          <td class="yes">One live dashboard</td>
        </tr>
        <tr>
          <td>Add a new department later</td>
          <td class="no">Means buying another tool</td>
          <td class="yes">Add a module, same platform</td>
        </tr>
        <tr>
          <td>Monthly subscription costs</td>
          <td class="no">Stack up per tool, per user</td>
          <td class="yes">One system you own</td>
        </tr>
      </table>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="section" style="background:var(--bg);">
  <div class="container" style="max-width:820px;">
    <span class="sec-label">Our process</span>
    <h2 class="mb-4" style="font-weight:700;font-size:1.9rem;">How We Build Your ERP</h2>
    <div class="process-step">
      <div class="num">1</div>
      <h3>Map your departments</h3>
      <p>We identify which departments need to be on the system first — usually Accounting or CRM — and how they currently exchange information.</p>
    </div>
    <div class="process-step">
      <div class="num">2</div>
      <h3>Build the first module</h3>
      <p>The highest-priority module goes live first, so you see value early instead of waiting for the entire ERP to finish.</p>
    </div>
    <div class="process-step">
      <div class="num">3</div>
      <h3>Connect the next department</h3>
      <p>Each new module is built to plug into the ones already live — a sale in CRM becomes an invoice in Accounting automatically.</p>
    </div>
    <div class="process-step">
      <div class="num">4</div>
      <h3>Train your team</h3>
      <p>Each department is trained on its own module as it goes live, so adoption doesn't stall the rollout.</p>
    </div>
    <div class="process-step">
      <div class="num">5</div>
      <h3>Ongoing support</h3>
      <p>Updates and support continue from our Raipur team as your business — and the ERP — keeps growing.</p>
    </div>
  </div>
</section>

<!-- WHY US + COVERAGE -->
<section class="section">
  <div class="container">
    <div class="row align-items-start g-5">
      <div class="col-lg-6">
        <span class="sec-label">Why Tidhan</span>
        <h2 class="mb-4" style="font-weight:700;font-size:1.9rem;">Why Businesses in Chhattisgarh Choose Us</h2>
        <ul class="feature-list">
          <li><i class="fas fa-check-circle"></i>Start with one module and add departments as your business grows, without a rebuild.</li>
          <li><i class="fas fa-check-circle"></i>Built and supported locally from Raipur — no outsourced call center.</li>
          <li><i class="fas fa-check-circle"></i>Modules built to share data, not sit as disconnected tools.</li>
          <li><i class="fas fa-check-circle"></i>Transparent pricing per module, no hidden per-user fees.</li>
        </ul>
      </div>
      <div class="col-lg-6">
        <span class="sec-label">Coverage</span>
        <h2 class="mb-4" style="font-weight:700;font-size:1.9rem;">ERP Support Across Chhattisgarh</h2>
        <div>
          <span class="district-chip">Raipur</span>
          <span class="district-chip">Bilaspur</span>
          <span class="district-chip">Durg</span>
          <span class="district-chip">Bhilai</span>
          <span class="district-chip">Korba</span>
          <span class="district-chip">Raigarh</span>
          <span class="district-chip">Rajnandgaon</span>
          <span class="district-chip">Jagdalpur</span>
          <span class="district-chip">Ambikapur</span>
          <span class="district-chip">+ all 33 districts</span>
        </div>
        <p class="mt-3" style="color:var(--muted);font-size:.88rem;">
          See full district-by-district coverage on our <a href="/districts.php" style="color:var(--blue-dark);font-weight:600;">Areas We Serve page</a>.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- FAQ -->
<section class="section" style="background:var(--bg);">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width:640px;">
      <span class="sec-label">FAQ</span>
      <h2 style="font-weight:700;font-size:1.9rem;">Common Questions About Our ERP Software</h2>
    </div>
    <div class="accordion mx-auto" id="erpFaq" style="max-width:760px;">
      <div class="accordion-item2">
        <h3 class="accordion-header m-0"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#efaq1">Which is the best ERP software company in Raipur?</button></h3>
        <div id="efaq1" class="accordion-collapse collapse show" data-bs-parent="#erpFaq"><div class="accordion-body">Tidhan Software Developers is a Raipur-based ERP company building custom Accounting, CRM, HR and Inventory systems for businesses across Chhattisgarh, connected in one platform instead of separate disconnected tools.</div></div>
      </div>
      <div class="accordion-item2">
        <h3 class="accordion-header m-0"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#efaq2">Is there a separate accounts software company option, or only full ERP?</button></h3>
        <div id="efaq2" class="accordion-collapse collapse" data-bs-parent="#erpFaq"><div class="accordion-body">We can build just the Accounting module on its own as accounts software, or as part of the full ERP alongside CRM, HR and Inventory — whichever matches your current stage and budget.</div></div>
      </div>
      <div class="accordion-item2">
        <h3 class="accordion-header m-0"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#efaq3">What modules can be included in the ERP?</button></h3>
        <div id="efaq3" class="accordion-collapse collapse" data-bs-parent="#erpFaq"><div class="accordion-body">Accounting and finance, CRM and sales pipeline, HR and payroll, inventory and stock management, sales and purchase orders, and a reporting dashboard for management. Modules can be added incrementally rather than all at once.</div></div>
      </div>
      <div class="accordion-item2">
        <h3 class="accordion-header m-0"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#efaq4">How much does custom ERP software cost in Raipur?</button></h3>
        <div id="efaq4" class="accordion-collapse collapse" data-bs-parent="#erpFaq"><div class="accordion-body">Cost depends on which modules you need and how many users will access the system. We scope it as a fixed quote after understanding your current departments and processes — contact us for a free consultation.</div></div>
      </div>
      <div class="accordion-item2">
        <h3 class="accordion-header m-0"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#efaq5">Can we start with one module and add more later?</button></h3>
        <div id="efaq5" class="accordion-collapse collapse" data-bs-parent="#erpFaq"><div class="accordion-body">Yes. Most clients start with Accounting or CRM and add HR, Inventory or Sales &amp; Purchase modules later as the business grows, without rebuilding what's already in place.</div></div>
      </div>
      <div class="accordion-item2">
        <h3 class="accordion-header m-0"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#efaq6">Do you provide ERP software outside Raipur, across Chhattisgarh?</button></h3>
        <div id="efaq6" class="accordion-collapse collapse" data-bs-parent="#erpFaq"><div class="accordion-body">Yes. We deploy ERP systems for businesses across Chhattisgarh, including Bilaspur, Durg, Bhilai, Korba, Raigarh, Rajnandgaon, Jagdalpur and Ambikapur, with remote onboarding and support.</div></div>
      </div>
    </div>
  </div>
</section>

<!-- RELATED LINKS (internal linking) -->
<section class="section pt-0">
  <div class="container">
    <span class="sec-label">Explore more</span>
    <h2 class="mb-4" style="font-weight:700;font-size:1.9rem;">Other Ways We Help Your Business</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="related-card">
          <a href="/hrms_software_in _raipur.php">Custom HRMS Software</a>
          <p>Attendance, payroll and leave management, built as its own dedicated HR system.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="related-card">
          <a href="/Districts.php">ERP &amp; Software Support by District</a>
          <p>See how our services cover all 33 districts of Chhattisgarh, from Raipur to Ambikapur.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="related-card">
          <a href="/contact.php">Get a Free ERP Demo</a>
          <p>Talk to us about your current departments and tools — we'll show you what a connected ERP would look like.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-box">
      <h2 class="text-white mb-2">Ready to Connect Every Department?</h2>
      <p class="text-white-50 mb-4">Get a free ERP demo built around your business's actual departments.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="tel:+917056971967" class="btn-white"><i class="fa-solid fa-phone me-2"></i>Call +91 7056971967</a>
        <a href="https://wa.me/917056971967" class="btn-wa" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp me-2"></i>WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
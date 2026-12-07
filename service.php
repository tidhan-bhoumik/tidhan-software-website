<?php
/* ============================================================
   service.php
   One page, filtered by ?s=<slug>.
   Every footer/service link points here with a different slug,
   e.g. service.php?s=app-development
   Only that one service's content is shown.
   Each service has its own location-first SEO title/description,
   and a WhatsApp button that opens with a pre-filled message.
   ============================================================ */

$whatsapp_number = '917056971967'; // 91 + 7056971967

$services = [

  'website-development' => [
    'icon'        => 'fa-laptop-code',
    'title'       => 'Website Development',
    'seo_title'   => 'Website Development Company in Raipur, Chhattisgarh',
    'short'       => 'Website Development',
    'summary'     => 'Custom, responsive, SEO-ready websites for businesses across Chhattisgarh.',
    'description' => "A responsive, fast-loading, SEO-ready website — from a simple business page to a full eCommerce store — built on clean code, not a locked-in template, for businesses across Raipur and Chhattisgarh.",
    'ideal_for'   => "Businesses in Raipur and across Chhattisgarh that don't have a website yet, or have an outdated one losing customers to competitors who show up first on Google.",
    'features'    => [
      'Custom design — no generic templates',
      'Mobile-first, responsive on every screen size',
      'SEO structure built in from day one',
      'eCommerce, booking forms, or business-card sites',
      'You own the domain, hosting and source code',
      '7–10 days for a business site, 3–6 weeks for eCommerce',
    ],
    'faqs' => [
      ['q' => 'How long does a website take to build?', 'a' => 'A standard business website takes 7–10 days. An eCommerce store with a product catalog and payments typically takes 3–6 weeks depending on scope.'],
      ['q' => 'Will I own the website after it is built?', 'a' => 'Yes. You own the domain, hosting account and full source code — there is no lock-in to us as a provider.'],
      ['q' => 'Do you build websites for businesses outside Raipur too?', 'a' => 'Yes, we build and support websites for businesses anywhere in Chhattisgarh, not just Raipur.'],
    ],
    'meta_desc' => 'Custom website development company in Raipur serving businesses across Chhattisgarh — responsive, SEO-ready business and eCommerce websites.',
  ],

  'digital-marketing' => [
    'icon'        => 'fa-bullhorn',
    'title'       => 'Digital Marketing',
    'seo_title'   => 'Digital Marketing Agency in Raipur, Chhattisgarh',
    'short'       => 'Digital Marketing',
    'summary'     => 'SEO, Google Ads and social media growth for Chhattisgarh businesses.',
    'description' => "SEO, Google Ads and social media strategies aimed at generating measurable leads for businesses in Raipur and across Chhattisgarh — not just likes and impressions.",
    'ideal_for'   => "Businesses with a website that isn't bringing in enough customers, or that want to expand from Raipur into other Chhattisgarh cities.",
    'features'    => [
      'Local and state-wide SEO across Chhattisgarh',
      'Google Ads (PPC) campaign setup & management',
      'Social media marketing & content calendars',
      'Google Business Profile optimization',
      'Monthly performance reporting',
    ],
    'faqs' => [
      ['q' => 'How soon will I see results from SEO?', 'a' => 'Local SEO improvements are often visible within 4–8 weeks, while competitive keyword rankings can take a few months to build.'],
      ['q' => 'Do you manage Google Ads budgets for me?', 'a' => 'Yes, we set up and manage the campaign, targeting and bidding — you approve and control the ad spend directly with Google.'],
      ['q' => 'Can you help me get found in cities beyond Raipur?', 'a' => 'Yes, we run state-wide SEO and ad campaigns targeting customers anywhere in Chhattisgarh, not just Raipur.'],
    ],
    'meta_desc' => 'Digital marketing agency in Raipur, Chhattisgarh — SEO, Google Ads and social media management to get local businesses found and generate leads.',
  ],

  'graphic-design' => [
    'icon'        => 'fa-pen-nib',
    'title'       => 'Graphic Design & Branding',
    'seo_title'   => 'Graphic Design & Branding Services in Raipur, Chhattisgarh',
    'short'       => 'Graphic Design',
    'summary'     => 'Logos, brand identity and social creatives for Chhattisgarh brands.',
    'description' => "A visual identity that looks consistent everywhere it appears — logo, colors, typography and templates for everything from your storefront sign to your Instagram page — for brands across Raipur and Chhattisgarh.",
    'ideal_for'   => "Businesses in Chhattisgarh launching a new brand, or ones whose current logo, colors and social posts all look like they belong to different companies.",
    'features'    => [
      'Logo design and brand identity systems',
      'Brand guideline documents (colors, type, usage rules)',
      'Brochures, flyers and print marketing material',
      'Social media post and story templates',
      'Packaging and signage design on request',
    ],
    'faqs' => [
      ['q' => 'What do I actually receive after a branding project?', 'a' => 'You get final logo files in every format you need (PNG, SVG, PDF), a brand guideline document, and source files you can hand to any future designer.'],
      ['q' => 'Can you redesign an existing logo instead of starting from scratch?', 'a' => 'Yes, we can refresh an existing identity to feel more current while keeping what customers already recognize.'],
      ['q' => 'Do you design for print as well as digital?', 'a' => 'Yes, we design brochures, flyers, signage and packaging in print-ready formats, alongside social and web assets.'],
    ],
    'meta_desc' => 'Logo design and brand identity services in Raipur for businesses across Chhattisgarh — logos, brand kits, brochures and social creatives.',
  ],

  'app-development' => [
    'icon'        => 'fa-mobile-screen-button',
    'title'       => 'App Development',
    'seo_title'   => 'App Development Company in Raipur, Chhattisgarh',
    'short'       => 'App Development',
    'summary'     => 'Android, iOS and progressive web apps for Chhattisgarh businesses.',
    'description' => "A mobile app for your customers or your own staff — built native or cross-platform depending on your budget and timeline, and published to the app stores on your behalf, for businesses across Raipur and Chhattisgarh.",
    'ideal_for'   => "Businesses in Chhattisgarh that need a dedicated app experience — for customer ordering, bookings, loyalty — or an internal tool for field staff who aren't at a desk.",
    'features'    => [
      'Android and iOS native app development',
      'Cross-platform apps (Flutter / React Native) to cover both platforms faster',
      'Progressive web apps that install like an app without a store listing',
      'Push notifications, in-app payments and backend integration',
      'App Store and Google Play submission handled for you',
    ],
    'faqs' => [
      ['q' => 'Should I build a native app or a cross-platform app?', 'a' => 'Cross-platform (Flutter/React Native) covers Android and iOS from one codebase and is faster and cheaper. Native is worth it when you need the absolute best performance or deep access to device features.'],
      ['q' => 'Do you handle publishing the app to the App Store and Play Store?', 'a' => 'Yes, we handle store listings, screenshots, and the submission and review process for both stores.'],
      ['q' => 'Can the app work without an internet connection?', 'a' => 'Depending on the use case, we can build offline-first features that sync data once a connection is available.'],
    ],
    'meta_desc' => 'Android, iOS and web app development company in Raipur, Chhattisgarh — custom mobile apps for customers and internal business teams.',
  ],

  'domain-hosting' => [
    'icon'        => 'fa-server',
    'title'       => 'Domain & Hosting',
    'seo_title'   => 'Domain & Hosting Services in Raipur, Chhattisgarh',
    'short'       => 'Domain & Hosting',
    'summary'     => 'Domains, hosting, SSL and support for Chhattisgarh businesses.',
    'description' => "The infrastructure behind your website or software, handled so you don't have to — domain registration, hosting, SSL and email, with support when something needs attention, for businesses across Raipur and Chhattisgarh.",
    'ideal_for'   => "Businesses in Chhattisgarh that want their website or software to stay online and secure without having to manage servers, renewals or certificates themselves.",
    'features'    => [
      'Domain registration and renewal management',
      'Shared, VPS or cloud hosting depending on traffic needs',
      'SSL certificate setup for secure (https) browsing',
      'Business email hosting on your own domain',
      'Uptime monitoring and technical support',
    ],
    'faqs' => [
      ['q' => 'What happens if my domain or hosting is about to expire?', 'a' => 'We track renewal dates and notify you in advance so your website or email never goes down due to an expired domain or hosting plan.'],
      ['q' => 'Do I get an SSL certificate with hosting?', 'a' => 'Yes, SSL setup is included so your website loads securely over https, which also helps with search rankings.'],
      ['q' => 'Can I get email addresses on my own domain, like info@mybusiness.com?', 'a' => 'Yes, business email hosting on your own domain is available as part of this service.'],
    ],
    'meta_desc' => 'Domain registration, web hosting, SSL and email hosting support for businesses in Raipur and across Chhattisgarh.',
  ],

  'hire-a-developer' => [
    'icon'        => 'fa-user-gear',
    'title'       => 'Hire a Developer',
    'seo_title'   => 'Hire a Developer in Raipur, Chhattisgarh',
    'short'       => 'Hire a Developer',
    'summary'     => 'A dedicated developer for your team, on demand, anywhere in Chhattisgarh.',
    'description' => "Extra development hands without the cost or delay of a full-time hire — a dedicated developer who works directly with you, on your timeline, for as long as you need them, for businesses in Raipur and across Chhattisgarh.",
    'ideal_for'   => "Startups and agencies in Chhattisgarh that need extra development bandwidth for a project or ongoing work, or businesses that want continuous development support without building an in-house team.",
    'features'    => [
      'Hourly, monthly, or fixed-project engagement models',
      'Skilled in PHP/MySQL, JavaScript, React, WordPress and mobile stacks',
      'Works as a direct extension of your team, not through layers of an agency',
      'Scale the engagement up or down as your workload changes',
      'NDA available before any project details are shared',
    ],
    'faqs' => [
      ['q' => 'How is "hire a developer" different from a regular project?', 'a' => 'A regular project is scoped and delivered as a fixed deliverable. Hiring a developer means they work on your ongoing backlog or roadmap directly, billed hourly or monthly.'],
      ['q' => 'Can I hire a developer for just a few hours a week?', 'a' => 'Yes, engagements can be scaled to part-time hours, full-time dedicated work, or a fixed short-term project — whatever fits your workload.'],
      ['q' => 'Will I work directly with the developer?', 'a' => 'Yes, communication is direct with the developer assigned to you, with no extra layers in between.'],
    ],
    'meta_desc' => 'Hire a dedicated developer in Raipur, Chhattisgarh on an hourly, monthly or project basis — extra development bandwidth without a full-time hire.',
  ],

  'hrms-raipur' => [
    'icon'        => 'fa-users-gear',
    'title'       => 'HRMS Software',
    'seo_title'   => 'HRMS Software in Raipur, Chhattisgarh',
    'short'       => 'HRMS Software',
    'summary'     => 'Employee, attendance, leave and payroll management for Chhattisgarh businesses.',
    'description' => "A Human Resource Management System built for how your business in Raipur actually runs — one place to manage employee records, attendance, leave and payroll instead of registers and spreadsheets, with support for multiple branches anywhere in Chhattisgarh.",
    'ideal_for'   => "Growing businesses in Raipur and across Chhattisgarh still tracking staff attendance, leave and payroll manually, or juggling multiple spreadsheets that don't talk to each other.",
    'features'    => [
      'Centralized employee database and document storage',
      'Biometric or app-based attendance and leave tracking',
      'Automated payroll and salary slip generation',
      'Performance review and appraisal tracking',
      'Employee self-service portal for leave requests and payslips',
      'Multi-branch support if you operate in more than one Chhattisgarh city',
    ],
    'faqs' => [
      ['q' => 'Can the HRMS handle multiple branches across Chhattisgarh?', 'a' => 'Yes, it can be built to manage employees across multiple branches or cities from one central dashboard.'],
      ['q' => 'Does it integrate with biometric attendance machines?', 'a' => 'Yes, we can integrate with biometric devices already in use, or set up app-based attendance if you don\'t have hardware yet.'],
      ['q' => 'Can it calculate payroll automatically?', 'a' => 'Yes, payroll is calculated automatically based on attendance, leave and salary structure, with payslips generated for each employee.'],
    ],
    'meta_desc' => 'HRMS software in Raipur, Chhattisgarh — employee database, attendance, leave and payroll management system for growing businesses.',
  ],

  'crm-raipur' => [
    'icon'        => 'fa-chart-line',
    'title'       => 'CRM Software',
    'seo_title'   => 'CRM Software in Raipur, Chhattisgarh',
    'short'       => 'CRM Software',
    'summary'     => 'Track leads and manage your sales pipeline across Chhattisgarh.',
    'description' => "A CRM that keeps every lead, customer and follow-up in one dashboard instead of scattered across notebooks, spreadsheets and someone's memory — built for sales teams in Raipur and businesses expanding across Chhattisgarh.",
    'ideal_for'   => "Sales-driven businesses in Raipur and Chhattisgarh that are losing leads because there's no single place tracking who to follow up with and when.",
    'features'    => [
      'Centralized lead and customer database',
      'Visual sales pipeline to track deal stages',
      'Automated follow-up reminders so leads don\'t go cold',
      'Quote and invoice generation from within the CRM',
      'Sales performance dashboards and reporting',
      'Access for your whole team, from anywhere in Chhattisgarh',
    ],
    'faqs' => [
      ['q' => 'Will my sales team be able to use this without much training?', 'a' => 'Yes, it\'s built with a simple, visual pipeline so your team can start tracking leads within a day of onboarding.'],
      ['q' => 'Can it send automatic follow-up reminders?', 'a' => 'Yes, reminders are set automatically based on the stage a lead is in, so no lead is forgotten.'],
      ['q' => 'Can I see reports on my team\'s sales performance?', 'a' => 'Yes, dashboards show pipeline value, conversion rates and individual performance in real time.'],
    ],
    'meta_desc' => 'CRM software in Raipur, Chhattisgarh — track leads, manage your sales pipeline and follow up with customers from one dashboard.',
  ],

  'custom-erp' => [
    'icon'        => 'fa-diagram-project',
    'title'       => 'Custom ERP',
    'seo_title'   => 'Custom ERP Software Development in Raipur, Chhattisgarh',
    'short'       => 'Custom ERP',
    'summary'     => 'Unify inventory, accounts, HR and sales — built for your Chhattisgarh business.',
    'description' => "Your inventory, accounts, HR and sales — currently running as separate systems or none at all — brought together into one ERP built specifically around how your business operates in Raipur and across Chhattisgarh.",
    'ideal_for'   => "Manufacturing, trading and distribution businesses in Chhattisgarh managing inventory, purchases, accounts and staff across disconnected tools or paper records.",
    'features'    => [
      'Inventory and stock management across one or multiple warehouses',
      'Purchase, vendor and supplier management',
      'Integrated accounting, billing and GST-ready invoicing',
      'Multi-branch support for businesses operating across Chhattisgarh',
      'Role-based access so each team only sees what they need',
      'Real-time reporting dashboard across every department',
    ],
    'faqs' => [
      ['q' => 'Can the ERP handle multiple warehouses or branches across Chhattisgarh?', 'a' => 'Yes, it\'s built to manage stock, sales and accounts across multiple locations from one system.'],
      ['q' => 'Is the ERP GST-compliant for billing?', 'a' => 'Yes, billing and invoicing are built to be GST-ready for Indian business compliance.'],
      ['q' => 'Can different departments have different access levels?', 'a' => 'Yes, access is role-based, so accounts, inventory and HR teams each see only what\'s relevant to them.'],
    ],
    'meta_desc' => 'Custom ERP software development in Raipur, Chhattisgarh — unify inventory, accounts, HR and sales into one system built around your business.',
  ],

];

$slug    = isset($_GET['s']) ? strtolower(trim($_GET['s'])) : '';
$current = $services[$slug] ?? null;

// Build the WhatsApp click-to-chat link with a pre-filled message specific to this service
$wa_link = '';
if ($current) {
    $wa_text = "Hi Tidhan Software Developers, I'm interested in your {$current['title']} service. Could you share more details and pricing?";
    $wa_link = "https://wa.me/{$whatsapp_number}?text=" . rawurlencode($wa_text);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<?php if ($current): ?>
<title><?= htmlspecialchars($current['seo_title']) ?> | Tidhan Software Developers</title>
<meta name="description" content="<?= htmlspecialchars($current['meta_desc']) ?>">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="geo.region" content="IN-CT">
<meta name="geo.placename" content="Raipur, Chhattisgarh">
<link rel="canonical" href="https://tidhansolutations.com/service.php?s=<?= urlencode($slug) ?>">

<meta property="og:title" content="<?= htmlspecialchars($current['seo_title']) ?>">
<meta property="og:description" content="<?= htmlspecialchars($current['meta_desc']) ?>">
<meta property="og:url" content="https://tidhansolutations.com/service.php?s=<?= urlencode($slug) ?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "BreadcrumbList",
  "itemListElement": [
    { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://tidhansolutations.com/" },
    { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://tidhansolutations.com/serve.php" },
    { "@type": "ListItem", "position": 3, "name": "<?= htmlspecialchars($current['title']) ?>", "item": "https://tidhansolutations.com/service.php?s=<?= urlencode($slug) ?>" }
  ]
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Service",
  "name": "<?= htmlspecialchars($current['seo_title']) ?>",
  "provider": { "@type": "Organization", "name": "Tidhan Software Developers" },
  "areaServed": { "@type": "State", "name": "Chhattisgarh" },
  "description": "<?= htmlspecialchars($current['description']) ?>"
}
</script>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "FAQPage",
  "mainEntity": [
<?php foreach ($current['faqs'] as $i => $f): ?>
    { "@type": "Question", "name": "<?= htmlspecialchars($f['q']) ?>", "acceptedAnswer": { "@type": "Answer", "text": "<?= htmlspecialchars($f['a']) ?>" } }<?= $i < count($current['faqs']) - 1 ? ',' : '' ?>

<?php endforeach; ?>
  ]
}
</script>
<?php else: ?>
<title>Our Services | Tidhan Software Developers</title>
<meta name="description" content="Website development, digital marketing, graphic design, app development, domain & hosting, HRMS, CRM, custom ERP and hire-a-developer services from Tidhan Software Developers, serving Raipur and all of Chhattisgarh.">
<meta name="robots" content="index, follow">
<?php endif; ?>

<link rel="shortcut icon" href="Tidhanfav.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
:root{
  --blue:#1857F7; --blue-lt:#EEF3FF; --blue-md:#C7D7FF; --blue-dark:#0F40CC;
  --accent:#FF5A1F; --green:#22C55E;
  --dark:#0A0F1E; --dark2:#111827; --body-c:#374151; --muted:#6B7280;
  --border:#E5E9F2; --bg:#F8FAFF; --grad:linear-gradient(135deg,#1857F7 0%,#0F40CC 100%);
}
body{font-family:'Poppins',sans-serif;color:var(--body-c);background:#fff;line-height:1.75;}
h1,h2,h3,h4{font-family:'Poppins',sans-serif;color:var(--dark);}

.page-hero{background:var(--bg);padding:150px 0 70px;position:relative;overflow:hidden;}
.page-hero::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(24,87,247,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(24,87,247,.04) 1px,transparent 1px);background-size:48px 48px;}
.breadcrumb-nav{font-size:.82rem;color:var(--muted);position:relative;z-index:1;}
.breadcrumb-nav a{color:var(--muted);text-decoration:none;}
.breadcrumb-nav a:hover{color:var(--blue);}
.page-title{font-weight:800;font-size:clamp(1.8rem,4vw,2.8rem);letter-spacing:-.5px;position:relative;z-index:1;}
.page-desc{color:var(--muted);max-width:620px;position:relative;z-index:1;}

.section{padding:70px 0;}
.bg-soft{background:var(--bg);}

.detail-icon{width:56px;height:56px;background:var(--grad);color:#fff;border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:1.4rem;margin-bottom:20px;box-shadow:0 8px 24px rgba(24,87,247,.28);}
.detail-title{font-weight:700;font-size:1.6rem;margin-bottom:12px;}
.feature-list{list-style:none;padding:0;margin:0;}
.feature-list li{display:flex;gap:10px;align-items:flex-start;margin-bottom:12px;font-size:.92rem;color:var(--body-c);}
.feature-list i{color:var(--green);margin-top:3px;flex-shrink:0;}
.ideal-for{background:var(--bg);border:1px solid var(--border);border-radius:14px;padding:20px 22px;}
.ideal-for h4{font-size:.78rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--blue-dark);margin-bottom:10px;}

.chip-nav{display:flex;flex-wrap:wrap;gap:10px;}
.chip{border:1px solid var(--border);border-radius:100px;padding:.5rem 1.1rem;font-size:.82rem;font-weight:600;color:var(--body-c);text-decoration:none;background:#fff;transition:.2s;}
.chip:hover{border-color:var(--blue);color:var(--blue);background:var(--blue-lt);}

.cta-box{background:var(--grad);border-radius:20px;padding:48px 36px;text-align:center;}
.btn-white{background:#fff;color:var(--blue);border-radius:9px;padding:.85rem 1.9rem;font-weight:700;font-size:.9rem;text-decoration:none;display:inline-block;}
.btn-white:hover{background:var(--blue-lt);color:var(--blue-dark);}
.btn-wa{background:#25D366;color:#fff;border-radius:9px;padding:.85rem 1.9rem;font-weight:700;font-size:.9rem;text-decoration:none;display:inline-block;}
.btn-wa:hover{background:#1dba58;color:#fff;}

.accordion-item{border:1.5px solid var(--border)!important;border-radius:12px!important;overflow:hidden;margin-bottom:10px;}
.accordion-button{font-weight:700;color:var(--dark)!important;font-size:.9rem;}
.accordion-button:not(.collapsed){background:var(--bg)!important;box-shadow:none!important;}
.accordion-button:focus{box-shadow:none;}
.accordion-body{color:var(--muted);font-size:.87rem;}

.notfound-icon{width:72px;height:72px;background:var(--blue-lt);color:var(--blue);border-radius:20px;display:flex;align-items:center;justify-content:center;font-size:1.8rem;border:1px solid var(--blue-md);margin:0 auto 20px;}

@media(max-width:767px){ .page-hero{padding-top:110px;} }
</style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/header.php'; ?>

<?php if ($current): ?>

  <header class="page-hero">
    <div class="container">
      <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb">
        <a href="index.php">Home</a> / <a href="serve.php">Services</a> / <span class="text-dark"><?= htmlspecialchars($current['title']) ?></span>
      </nav>
      <h1 class="page-title mb-3"><?= htmlspecialchars($current['seo_title']) ?></h1>
      <p class="page-desc"><?= htmlspecialchars($current['summary']) ?></p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row align-items-start g-5">
        <div class="col-lg-5">
          <div class="detail-icon"><i class="fas <?= htmlspecialchars($current['icon']) ?>"></i></div>
          <h2 class="detail-title"><?= htmlspecialchars($current['title']) ?> in Chhattisgarh</h2>
          <p class="text-muted"><?= htmlspecialchars($current['description']) ?></p>
          <div class="ideal-for mt-3">
            <h4>Ideal For</h4>
            <p class="small text-muted mb-0"><?= htmlspecialchars($current['ideal_for']) ?></p>
          </div>
        </div>
        <div class="col-lg-7">
          <ul class="feature-list">
            <?php foreach ($current['features'] as $feature): ?>
              <li><i class="fas fa-check-circle"></i><?= htmlspecialchars($feature) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="section bg-soft">
    <div class="container">
      <div class="cta-box">
        <h2 class="text-white fw-bold mb-2">Ready to talk about <?= htmlspecialchars($current['title']) ?>?</h2>
        <p class="text-white-50 mb-4">Tell us what you need and we'll get back to you with a plan and a price.</p>
        <div class="d-flex justify-content-center gap-3 flex-wrap">
          <a href="contact.php" class="btn-white">Get a Free Quote</a>
          <a href="<?= htmlspecialchars($wa_link) ?>" target="_blank" rel="noopener" class="btn-wa"><i class="fab fa-whatsapp me-1"></i> Chat on WhatsApp</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <h3 class="h5 fw-bold mb-3">Other Services</h3>
      <div class="chip-nav">
        <?php foreach ($services as $key => $s): if ($key === $slug) continue; ?>
          <a class="chip" href="service.php?s=<?= urlencode($key) ?>"><?= htmlspecialchars($s['short']) ?></a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="section bg-soft" id="faq">
    <div class="container">
      <div class="text-center mx-auto mb-4" style="max-width:640px;">
        <h2 class="h3 fw-bold mb-3">Questions About <?= htmlspecialchars($current['title']) ?></h2>
      </div>
      <div class="accordion mx-auto" id="svcFaq" style="max-width:760px;">
        <?php foreach ($current['faqs'] as $i => $f): ?>
          <div class="accordion-item">
            <h3 class="accordion-header m-0">
              <button class="accordion-button <?= $i === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#faq<?= $i ?>">
                <?= htmlspecialchars($f['q']) ?>
              </button>
            </h3>
            <div id="faq<?= $i ?>" class="accordion-collapse collapse <?= $i === 0 ? 'show' : '' ?>" data-bs-parent="#svcFaq">
              <div class="accordion-body"><?= htmlspecialchars($f['a']) ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php else: ?>

  <header class="page-hero">
    <div class="container text-center">
      <div class="notfound-icon"><i class="fas fa-magnifying-glass"></i></div>
      <h1 class="page-title mb-3">Service Not Found</h1>
      <p class="page-desc mx-auto">That service link doesn't exist. Pick one below.</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row g-4">
        <?php foreach ($services as $key => $s): ?>
          <div class="col-md-6 col-lg-4">
            <a href="service.php?s=<?= urlencode($key) ?>" class="text-decoration-none">
              <div class="ideal-for h-100">
                <div class="detail-icon" style="width:44px;height:44px;font-size:1rem;margin-bottom:12px;"><i class="fas <?= htmlspecialchars($s['icon']) ?>"></i></div>
                <h3 class="h6 fw-bold text-dark"><?= htmlspecialchars($s['title']) ?></h3>
                <p class="small text-muted mb-0"><?= htmlspecialchars($s['summary']) ?></p>
              </div>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

<?php endif; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
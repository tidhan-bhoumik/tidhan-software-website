<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/config.php';

$latestBlogs = [];
try {
    $stmt = $pdo->prepare(
        "SELECT title, slug, excerpt, featured_image, tags, published_at
         FROM blog_posts WHERE status = 'published'
         ORDER BY published_at DESC LIMIT 3"
    );
    $stmt->execute();
    $latestBlogs = $stmt->fetchAll();
} catch (Throwable $e) {
    error_log('Blog fetch failed: ' . $e->getMessage());
    $latestBlogs = [];
}
?>
<!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="format-detection" content="telephone=yes">
<meta name="theme-color" content="#1857F7">
<link rel="apple-touch-icon" href="/Tidhanfav.png">
<link rel="icon" href="/Tidhanfav.png">

<title>HRMS, Website &amp; Custom Software Development in Raipur | Tidhan</title>
<meta name="description" content="Tidhan Software Developers builds HRMS software, websites and custom software for businesses in Raipur, Chhattisgarh. Get a free quote: +91 7056971967.">
<meta name="author" content="Bhoumik Sharma, Tidhan Software Developers">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="geo.region" content="IN-CT">
<meta name="geo.placename" content="Raipur, Chhattisgarh">
<meta name="geo.position" content="21.2514;81.6296">
<meta name="ICBM" content="21.2514, 81.6296">
<link rel="canonical" href="https://tidhansolutions.com/">
<link rel="sitemap" type="application/xml" title="Sitemap" href="https://tidhansolutions.com/sitemap.xml">

<meta property="og:title" content="HRMS, Website &amp; Custom Software Development in Raipur | Tidhan">
<meta property="og:description" content="HRMS software, website development and custom software for businesses in Raipur and across Chhattisgarh. Free consultation.">
<meta property="og:image" content="https://tidhansolutions.com/wel_image/welcome.png">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta property="og:url" content="https://tidhansolutions.com/">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Tidhan Software Developers">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="HRMS, Website &amp; Custom Software Development in Raipur">
<meta name="twitter:description" content="HRMS, website development and custom software for businesses in Raipur and Chhattisgarh.">
<meta name="twitter:image" content="https://tidhansolutions.com/wel_image/welcome.png">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": ["LocalBusiness", "ProfessionalService"],
      "@id": "https://tidhansolutions.com/#business",
      "name": "Tidhan Software Developers",
      "description": "HRMS software, website development and custom software development company in Raipur, Chhattisgarh.",
      "url": "https://tidhansolutions.com/",
      "telephone": "+917056971967",
      "email": "tidhanssoftwaredevelopers@gmail.com",
      "foundingDate": "2022",
      "image": "https://tidhansolutions.com/wel_image/welcome.png",
      "logo": "https://tidhansolutions.com/Tidhan.png",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "22, Neera Enclave, Mohba Bazar",
        "addressLocality": "Raipur",
        "addressRegion": "Chhattisgarh",
        "postalCode": "492009",
        "addressCountry": "IN"
      },
      "geo": { "@type": "GeoCoordinates", "latitude": 21.2514, "longitude": 81.6296 },
      "areaServed": [
        { "@type": "City", "name": "Raipur" },
        { "@type": "State", "name": "Chhattisgarh" }
      ],
      "knowsAbout": ["HRMS software", "Website development", "Custom software development"],
      "hasOfferCatalog": {
        "@type": "OfferCatalog",
        "name": "Software services in Raipur",
        "itemListElement": [
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "HRMS Software Development in Raipur", "description": "Attendance, payroll, leave and employee management software built for your company." } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Website Development in Raipur", "description": "Business websites, eCommerce stores and portals, built, hosted and supported." } },
          { "@type": "Offer", "itemOffered": { "@type": "Service", "name": "Custom Software Development in Raipur", "description": "Bespoke web applications, CRM and workflow software." } }
        ]
      },
      "openingHoursSpecification": [
        { "@type": "OpeningHoursSpecification", "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"], "opens": "09:00", "closes": "18:00" }
      ],
      "contactPoint": { "@type": "ContactPoint", "telephone": "+917056971967", "contactType": "sales", "areaServed": "IN", "availableLanguage": ["Hindi", "English"] },
      "sameAs": [
        "https://www.facebook.com/bhoumik.jangid.5/",
        "https://www.instagram.com/tidhan_solutions/",
        "https://www.youtube.com/@TidhanSoftwareDevelopers"
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://tidhansolutions.com/#website",
      "name": "Tidhan Software Developers",
      "url": "https://tidhansolutions.com/",
      "publisher": { "@id": "https://tidhansolutions.com/#business" }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        { "@type": "Question", "name": "Which is a good HRMS software company in Raipur?", "acceptedAnswer": { "@type": "Answer", "text": "Tidhan Software Developers builds custom HRMS software in Raipur covering attendance, payroll, leave management and employee records, shaped around how your company actually works." } },
        { "@type": "Question", "name": "How much does website development cost in Raipur?", "acceptedAnswer": { "@type": "Answer", "text": "The cost depends on the type of site, from a basic business website to a full eCommerce store. We give a fixed quote after understanding your pages, features and timeline. Call +91 7056971967 for a free estimate." } },
        { "@type": "Question", "name": "What is custom software development and who needs it?", "acceptedAnswer": { "@type": "Answer", "text": "Custom software is an application built for your specific process, such as billing, dispatch, inventory or reporting. It suits businesses that have outgrown spreadsheets or find ready-made software too rigid." } },
        { "@type": "Question", "name": "How long does it take to build a website or HRMS?", "acceptedAnswer": { "@type": "Answer", "text": "A simple business website takes 7 to 10 days. HRMS systems and custom web applications usually take 3 to 6 weeks depending on scope." } },
        { "@type": "Question", "name": "Can I get a demo or discuss requirements before paying?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Call or WhatsApp us, share your requirements and we will walk you through the approach, timeline and quote before any work begins." } },
        { "@type": "Question", "name": "Do you work with clients outside Raipur?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Our office is in Raipur, and we deliver HRMS, websites and custom software to clients across Chhattisgarh and India." } }
      ]
    }
  ]
}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script>document.documentElement.className += ' js';</script>

<style>
:root{
  --blue:#1857F7; --blue-lt:#EEF3FF; --blue-md:#C7D7FF; --blue-dark:#0F40CC;
  --green:#22C55E; --dark:#0A0F1E; --dark2:#111827; --body-c:#374151; --muted:#6B7280;
  --border:#E5E9F2; --bg:#F8FAFF;
  --grad:linear-gradient(135deg,#1857F7 0%,#0F40CC 100%);
}
*{box-sizing:border-box;}
html{scroll-behavior:smooth;}
body{font-family:'Poppins',sans-serif;color:var(--body-c);background:#fff;line-height:1.7;overflow-x:hidden;}
h1,h2,h3,h4{font-family:'Poppins',sans-serif;}
::-webkit-scrollbar{width:5px;} ::-webkit-scrollbar-track{background:#f1f5f9;} ::-webkit-scrollbar-thumb{background:var(--blue);border-radius:10px;}

#progress-bar{position:fixed;top:0;left:0;height:3px;background:var(--grad);z-index:1051;width:0%;}
#back-top{position:fixed;bottom:26px;right:22px;z-index:1050;width:44px;height:44px;border-radius:10px;background:var(--blue);color:#fff;border:none;box-shadow:0 4px 20px rgba(24,87,247,.35);opacity:0;transform:translateY(12px);transition:.3s;pointer-events:none;}
#back-top.show{opacity:1;transform:translateY(0);pointer-events:auto;}
#back-top:hover{background:var(--blue-dark);}

.navbar{background:rgba(255,255,255,.97);backdrop-filter:blur(16px);border-bottom:1px solid var(--border);transition:.3s;}
.navbar.scrolled{box-shadow:0 4px 28px rgba(0,0,0,.07);}
.navbar .nav-link{font-weight:600;color:var(--body-c)!important;font-size:.9rem;}
.navbar .nav-link:hover{color:var(--blue)!important;}

.btn-brand{display:inline-block;background:var(--grad);color:#fff;border:none;border-radius:9px;padding:.8rem 1.8rem;font-weight:700;font-size:.9rem;box-shadow:0 6px 20px rgba(24,87,247,.32);transition:.2s;text-decoration:none;}
.btn-brand:hover{color:#fff;transform:translateY(-2px);box-shadow:0 10px 28px rgba(24,87,247,.4);}
.btn-brand-outline{display:inline-block;border:2px solid var(--border);color:var(--dark);border-radius:9px;padding:.75rem 1.7rem;font-weight:700;font-size:.9rem;transition:.2s;text-decoration:none;}
.btn-brand-outline:hover{border-color:var(--blue);color:var(--blue);background:var(--blue-lt);}
.btn-wa{display:inline-block;background:#25D366;color:#fff;border-radius:9px;padding:.8rem 1.8rem;font-weight:700;font-size:.9rem;box-shadow:0 4px 14px rgba(37,211,102,.3);text-decoration:none;transition:.2s;}
.btn-wa:hover{background:#1dba58;color:#fff;transform:translateY(-2px);}

.hero{padding:150px 0 90px;position:relative;background:#fff;}
.hero::before{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(24,87,247,.04) 1px,transparent 1px),linear-gradient(90deg,rgba(24,87,247,.04) 1px,transparent 1px);background-size:48px 48px;pointer-events:none;}
.hero::after{content:'';position:absolute;top:-160px;right:-160px;width:600px;height:600px;background:radial-gradient(circle,rgba(24,87,247,.08) 0%,transparent 65%);pointer-events:none;}
.hero-label{display:inline-flex;align-items:center;gap:8px;background:var(--blue-lt);color:var(--blue);font-size:.72rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;padding:6px 14px;border-radius:6px;border:1px solid var(--blue-md);}
.hero-title{font-weight:800;font-size:clamp(1.9rem,4vw,2.9rem);color:var(--dark);line-height:1.2;letter-spacing:-.5px;}
.hero-title .blue{color:var(--blue);}
.hero-desc{color:var(--muted);max-width:540px;}
.hero-stats{display:flex;gap:36px;flex-wrap:wrap;padding-top:28px;border-top:1px solid var(--border);}
.stat-n{font-weight:800;font-size:1.25rem;color:var(--dark);line-height:1.2;}
.stat-l{font-size:.72rem;color:var(--muted);font-weight:600;text-transform:uppercase;letter-spacing:.05em;margin-top:4px;}
.hero-img{border-radius:20px;box-shadow:0 24px 64px rgba(24,87,247,.12);width:100%;height:400px;object-fit:cover;}

.tech-strip{background:var(--dark);padding:18px 0;overflow:hidden;}
.tech-strip .marquee-track{display:flex;gap:50px;width:max-content;animation:marquee 30s linear infinite;}
@keyframes marquee{from{transform:translateX(0);}to{transform:translateX(-50%);}}
.marquee-item{font-size:.78rem;font-weight:700;color:rgba(255,255,255,.55);text-transform:uppercase;letter-spacing:.08em;white-space:nowrap;}
.marquee-item i{color:#6C93FF;margin-right:6px;}

.section{padding:90px 0;}
.bg-soft{background:var(--bg);}
.sec-label{display:inline-block;font-size:.7rem;font-weight:700;letter-spacing:.12em;text-transform:uppercase;color:var(--blue);background:var(--blue-lt);padding:5px 14px;border-radius:6px;border:1px solid var(--blue-md);margin-bottom:12px;}
.sec-title{font-weight:700;font-size:clamp(1.5rem,3vw,2.2rem);color:var(--dark);letter-spacing:-.4px;}
.sec-desc{color:var(--muted);max-width:620px;}

.about-img{border-radius:20px;box-shadow:0 20px 56px rgba(24,87,247,.1);width:100%;height:420px;object-fit:cover;}
.about-badge{position:absolute;bottom:-20px;right:-14px;background:var(--grad);border-radius:16px;padding:14px 20px;text-align:center;box-shadow:0 10px 30px rgba(24,87,247,.4);}
.badge-num{font-weight:800;font-size:1.6rem;color:#fff;line-height:1;}
.badge-txt{font-size:.68rem;color:rgba(255,255,255,.8);font-weight:600;text-transform:uppercase;}
.ap-icon,.svc-ico{background:var(--blue-lt);color:var(--blue);display:flex;align-items:center;justify-content:center;border:1px solid var(--blue-md);flex-shrink:0;transition:.3s;}
.ap-icon{width:42px;height:42px;border-radius:11px;font-size:1rem;}

.svc-card,.why-card,.blog-card,.feat-card{background:#fff;border:1px solid var(--border);border-radius:16px;transition:.3s;height:100%;}
.svc-card{padding:28px 24px;position:relative;overflow:hidden;}
.svc-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;background:var(--grad);transform:scaleX(0);transform-origin:left;transition:.3s;}
.svc-card:hover{box-shadow:0 12px 40px rgba(24,87,247,.1);transform:translateY(-4px);border-color:var(--blue-md);}
.svc-card:hover::before{transform:scaleX(1);}
.svc-ico{width:50px;height:50px;border-radius:13px;font-size:1.1rem;margin-bottom:16px;}
.svc-card:hover .svc-ico{background:var(--blue);color:#fff;}
.svc-lnk{color:var(--blue);font-weight:700;font-size:.82rem;text-decoration:none;}
.why-card,.feat-card{padding:24px 22px;}
.why-card:hover,.feat-card:hover{box-shadow:0 8px 30px rgba(24,87,247,.08);transform:translateY(-4px);}
.feat-card h3{font-size:.95rem;font-weight:700;color:var(--dark);}
.check-list{list-style:none;padding:0;margin:0;}
.check-list li{position:relative;padding-left:28px;margin-bottom:10px;font-size:.92rem;}
.check-list li::before{content:'\f00c';font-family:'Font Awesome 6 Free';font-weight:900;position:absolute;left:0;top:1px;color:var(--blue);font-size:.8rem;}

.proc-num{width:60px;height:60px;border-radius:50%;background:var(--grad);color:#fff;font-weight:800;font-size:1.2rem;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;box-shadow:0 6px 20px rgba(24,87,247,.3);}

.area-chip{display:inline-flex;align-items:center;gap:8px;background:#fff;border:1.5px solid var(--border);border-radius:9px;padding:10px 18px;font-weight:600;font-size:.85rem;color:var(--dark);text-decoration:none;transition:.2s;}
.area-chip i{color:var(--blue);font-size:.85rem;}
.area-chip:hover{border-color:var(--blue);background:var(--blue-lt);color:var(--blue-dark);transform:translateY(-2px);}
.area-chip.hq{background:var(--grad);border-color:transparent;color:#fff;}
.area-chip.hq i{color:#fff;}

.client-logo-card{display:flex;align-items:center;justify-content:center;height:130px;padding:20px;background:#fff;border:1px solid #e8ebf0;border-radius:14px;box-shadow:0 2px 10px rgba(0,0,0,.04);transition:transform .25s ease,box-shadow .25s ease;}
.client-logo-card:hover{transform:translateY(-4px);box-shadow:0 12px 26px rgba(0,0,0,.10);}
.client-logo-card img{max-width:100%;max-height:100%;object-fit:contain;}

.blog-card{overflow:hidden;}
.blog-card:hover{box-shadow:0 10px 36px rgba(24,87,247,.1);transform:translateY(-4px);}
.blog-img{width:100%;height:190px;object-fit:cover;transition:.4s;}
.blog-card:hover .blog-img{transform:scale(1.05);}
.blog-tag{background:var(--blue-lt);color:var(--blue);font-size:.65rem;font-weight:700;padding:3px 10px;border-radius:6px;text-transform:uppercase;}

.accordion-item{border:1.5px solid var(--border)!important;border-radius:12px!important;overflow:hidden;margin-bottom:10px;}
.accordion-button{font-weight:700;color:var(--dark)!important;font-size:.93rem;}
.accordion-button:not(.collapsed){background:var(--bg)!important;box-shadow:none!important;}
.accordion-button:focus{box-shadow:none;}
.accordion-body{color:var(--muted);font-size:.88rem;line-height:1.8;}

.cta-strip{background:var(--dark2);padding:80px 0;position:relative;overflow:hidden;}
.cta-strip::before{content:'';position:absolute;inset:0;background:radial-gradient(circle at 20% 50%,rgba(24,87,247,.14) 0%,transparent 50%);pointer-events:none;}

.js .reveal{opacity:0;transform:translateY(18px);transition:.5s ease;}
.js .reveal.in{opacity:1;transform:none;}
@media(prefers-reduced-motion:reduce){.js .reveal{opacity:1;transform:none;transition:none;}.tech-strip .marquee-track{animation:none;}html{scroll-behavior:auto;}}

.call-bar{display:none;}
@media(max-width:767px){
  .hero{padding-top:110px;}
  .hero-img-col{display:none;}
  .section{padding:64px 0;}
  .call-bar{display:flex;position:fixed;left:0;right:0;bottom:0;z-index:1049;background:#fff;border-top:1px solid var(--border);}
  .call-bar a{flex:1;text-align:center;padding:12px 8px;font-weight:700;font-size:.85rem;text-decoration:none;color:#fff;}
  .call-bar .c{background:var(--blue);} .call-bar .w{background:#25D366;}
  #back-top{bottom:70px;}
  body{padding-bottom:48px;}
}
</style>
</head>
<body>

<div id="progress-bar"></div>
<button id="back-top" aria-label="Back to top"><i class="fas fa-arrow-up"></i></button>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/header.php'; ?>

<main>
<!-- HERO -->
<header class="hero">
  <div class="container position-relative">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-label mb-3"><i class="fas fa-location-dot"></i>Software company in Raipur, Chhattisgarh</div>
        <h1 class="hero-title mb-3">
          <span class="blue">HRMS Software</span>, Website Development &amp; Custom Software Company in Raipur
        </h1>
        <p class="hero-desc mb-4">
          Tidhan Software Developers is a Raipur based team building HRMS software, business websites and custom software for companies in Raipur and across Chhattisgarh. You talk directly to the developers who build your project.
        </p>
        <div class="d-flex flex-wrap gap-3 mb-5">
          <a href="tel:+917056971967" class="btn-brand"><i class="fas fa-phone me-2"></i>Call +91 7056971967</a>
          <a href="/contact.php" class="btn-brand-outline"><i class="fas fa-envelope me-2"></i>Get Free Quote</a>
        </div>
        <div class="hero-stats">
          <div><div class="stat-n">Since 2022</div><div class="stat-l">Raipur based</div></div>
          <div><div class="stat-n">Hindi &amp; English</div><div class="stat-l">Support</div></div>
          <div><div class="stat-n">Mon to Sat</div><div class="stat-l">9 AM to 6 PM</div></div>
        </div>
      </div>
      <div class="col-lg-6 hero-img-col">
        <img src="/Web.jpg" alt="Tidhan Software Developers team working on HRMS and website projects in Raipur" class="hero-img" width="640" height="400" loading="eager" fetchpriority="high">
      </div>
    </div>
  </div>
</header>

<!-- TECH STRIP -->
<div class="tech-strip" aria-hidden="true">
  <div class="marquee-track">
    <span class="marquee-item"><i class="fab fa-html5"></i>HTML5</span>
    <span class="marquee-item"><i class="fab fa-css3-alt"></i>CSS3</span>
    <span class="marquee-item"><i class="fab fa-js"></i>JavaScript</span>
    <span class="marquee-item"><i class="fab fa-php"></i>PHP</span>
    <span class="marquee-item"><i class="fab fa-bootstrap"></i>Bootstrap</span>
    <span class="marquee-item"><i class="fas fa-database"></i>MySQL</span>
    <span class="marquee-item"><i class="fab fa-wordpress"></i>WordPress</span>
    <span class="marquee-item"><i class="fas fa-search"></i>SEO</span>
    <span class="marquee-item"><i class="fab fa-figma"></i>Figma</span>
    <span class="marquee-item"><i class="fab fa-html5"></i>HTML5</span>
    <span class="marquee-item"><i class="fab fa-css3-alt"></i>CSS3</span>
    <span class="marquee-item"><i class="fab fa-js"></i>JavaScript</span>
    <span class="marquee-item"><i class="fab fa-php"></i>PHP</span>
    <span class="marquee-item"><i class="fab fa-bootstrap"></i>Bootstrap</span>
    <span class="marquee-item"><i class="fas fa-database"></i>MySQL</span>
    <span class="marquee-item"><i class="fab fa-wordpress"></i>WordPress</span>
    <span class="marquee-item"><i class="fas fa-search"></i>SEO</span>
    <span class="marquee-item"><i class="fab fa-figma"></i>Figma</span>
  </div>
</div>

<!-- ABOUT -->
<section class="section" id="about">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-6 reveal">
        <div class="position-relative">
          <img src="/Web.jpg" alt="Software developers at Tidhan Software office in Mohba Bazar, Raipur" class="about-img" width="640" height="420" loading="lazy">
          <div class="about-badge"><div class="badge-num">2022</div><div class="badge-txt">Founded in Raipur</div></div>
        </div>
      </div>
      <div class="col-lg-6 reveal">
        <span class="sec-label">About Us</span>
        <h2 class="sec-title mb-3">A Software Development Company in Raipur, Chhattisgarh</h2>
        <p class="sec-desc mb-4">We are a software development company in Raipur focused on three things: HRMS software, website development and custom software. Our office is at Neera Enclave, Mohba Bazar, and we work with businesses, institutions and government departments across Chhattisgarh.</p>
        <div class="d-flex flex-column gap-3">
          <div class="d-flex gap-3">
            <div class="ap-icon"><i class="fas fa-users-gear"></i></div>
            <div><h3 class="h6 mb-1">HRMS Software in Raipur</h3><p class="small text-muted mb-0">Attendance, payroll, leave and employee records in one system your HR team can run without training.</p></div>
          </div>
          <div class="d-flex gap-3">
            <div class="ap-icon"><i class="fas fa-laptop-code"></i></div>
            <div><h3 class="h6 mb-1">Website Development in Raipur</h3><p class="small text-muted mb-0">Fast, mobile friendly and SEO ready websites that help local customers find and call you.</p></div>
          </div>
          <div class="d-flex gap-3">
            <div class="ap-icon"><i class="fas fa-code"></i></div>
            <div><h3 class="h6 mb-1">Custom Software Development in Raipur</h3><p class="small text-muted mb-0">Software designed around your own workflow, so your team stops adapting to tools that do not fit.</p></div>
          </div>
        </div>
        <a href="tel:+917056971967" class="btn-brand mt-4">Talk to Our Team</a>
      </div>
    </div>
  </div>
</section>

<!-- SERVICES -->
<section class="section bg-soft" id="services">
  <div class="container">
    <div class="text-center mx-auto" style="max-width:700px;">
      <span class="sec-label">What We Do</span>
      <h2 class="sec-title mb-3">HRMS, Website and Custom Software Services in Raipur</h2>
      <p class="sec-desc mx-auto">Three core services, built and supported by one Raipur team.</p>
    </div>
    <div class="row g-4 mt-4">
      <div class="col-md-6 col-lg-4 reveal"><div class="svc-card"><div class="svc-ico"><i class="fas fa-users-gear"></i></div><h3 class="h6 fw-bold">HRMS Software Development</h3><p class="small text-muted">Custom HR management software for attendance, payroll, leave and employee records.</p><a href="#hrms" class="svc-lnk">Read More <i class="fas fa-arrow-right"></i></a></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="svc-card"><div class="svc-ico"><i class="fas fa-laptop-code"></i></div><h3 class="h6 fw-bold">Website Development in Raipur</h3><p class="small text-muted">Business websites, eCommerce stores and portals built for speed, mobile and Google.</p><a href="/service.php?s=website-development" class="svc-lnk">Read More <i class="fas fa-arrow-right"></i></a></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="svc-card"><div class="svc-ico"><i class="fas fa-code"></i></div><h3 class="h6 fw-bold">Custom Software Development</h3><p class="small text-muted">Web applications and internal tools built around your billing, dispatch, stock or reporting process.</p><a href="#custom-software" class="svc-lnk">Read More <i class="fas fa-arrow-right"></i></a></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="svc-card"><div class="svc-ico"><i class="fas fa-address-book"></i></div><h3 class="h6 fw-bold">CRM Development</h3><p class="small text-muted">Track leads, follow ups and customers in a CRM that matches your sales process.</p><a href="/contact.php" class="svc-lnk">Ask About CRM <i class="fas fa-arrow-right"></i></a></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="svc-card"><div class="svc-ico"><i class="fas fa-mobile-screen-button"></i></div><h3 class="h6 fw-bold">App Development</h3><p class="small text-muted">Android, iOS and progressive web apps connected to your website or software.</p><a href="/service.php?s=app-development" class="svc-lnk">Read More <i class="fas fa-arrow-right"></i></a></div></div>
      <div class="col-md-6 col-lg-4 reveal"><div class="svc-card"><div class="svc-ico"><i class="fas fa-bullhorn"></i></div><h3 class="h6 fw-bold">SEO and Digital Marketing</h3><p class="small text-muted">Local SEO and ads that bring calls and enquiries from Raipur customers.</p><a href="/service.php?s=digital-marketing" class="svc-lnk">Read More <i class="fas fa-arrow-right"></i></a></div></div>
    </div>
  </div>
</section>

<!-- HRMS -->
<section class="section" id="hrms">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 reveal">
        <span class="sec-label">HRMS Software</span>
        <h2 class="sec-title mb-3">HRMS Software Development Company in Raipur</h2>
        <p class="sec-desc mb-3">Spreadsheets and paper registers slow HR down and cause payroll errors. We build HRMS software in Raipur that keeps attendance, leave, payroll and employee data in one place, set up for your policies and your team size.</p>
        <p class="sec-desc mb-4">Whether you run a factory, a school, a transport firm or a multi branch office in Chhattisgarh, the system follows your shifts, leave rules and salary structure instead of forcing a fixed template.</p>
        <a href="/contact.php" class="btn-brand">Request HRMS Demo</a>
      </div>
      <div class="col-lg-7">
        <div class="row g-3">
          <div class="col-sm-6 reveal"><div class="feat-card"><div class="svc-ico"><i class="fas fa-fingerprint"></i></div><h3>Attendance Management</h3><p class="small text-muted mb-0">Daily attendance, shifts, late marks and monthly summaries.</p></div></div>
          <div class="col-sm-6 reveal"><div class="feat-card"><div class="svc-ico"><i class="fas fa-indian-rupee-sign"></i></div><h3>Payroll Processing</h3><p class="small text-muted mb-0">Salary calculation, deductions and payslips from attendance data.</p></div></div>
          <div class="col-sm-6 reveal"><div class="feat-card"><div class="svc-ico"><i class="fas fa-calendar-check"></i></div><h3>Leave Management</h3><p class="small text-muted mb-0">Leave requests, approvals and balances without paperwork.</p></div></div>
          <div class="col-sm-6 reveal"><div class="feat-card"><div class="svc-ico"><i class="fas fa-id-card"></i></div><h3>Employee Records</h3><p class="small text-muted mb-0">Profiles, documents and role based access in one database.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- WEBSITE DEVELOPMENT -->
<section class="section bg-soft" id="website-development">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 order-lg-2 reveal">
        <span class="sec-label">Website Development</span>
        <h2 class="sec-title mb-3">Website Development Company in Raipur</h2>
        <p class="sec-desc mb-3">A website should bring you calls, not just exist. As a website development company in Raipur, we plan every page around what your customers search for, then build it clean, fast and easy to use on a phone.</p>
        <p class="sec-desc mb-4">Every website we deliver includes on page SEO basics, a mobile layout, contact and WhatsApp buttons, and hosting setup if you need it.</p>
        <a href="/service.php?s=website-development" class="btn-brand">See Website Services</a>
      </div>
      <div class="col-lg-6 order-lg-1 reveal">
        <ul class="check-list">
          <li><strong>Business websites</strong> for shops, clinics, schools, manufacturers and service firms</li>
          <li><strong>eCommerce websites</strong> with product catalogue, cart and payment gateway</li>
          <li><strong>Government and institutional portals</strong> with admin panels and notice management</li>
          <li><strong>Website redesign</strong> for slow, outdated or non mobile sites</li>
          <li><strong>Admin panels</strong> so you can edit pages, blogs and enquiries yourself</li>
          <li><strong>Domain, hosting and SSL</strong> handled for you</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<!-- CUSTOM SOFTWARE -->
<section class="section" id="custom-software">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-6 reveal">
        <span class="sec-label">Custom Software</span>
        <h2 class="sec-title mb-3">Custom Software Development Company in Raipur</h2>
        <p class="sec-desc mb-3">If your team works around software instead of with it, ready made tools are not the answer. We build custom software in Raipur that matches how you actually bill, dispatch, track stock, schedule staff or report to management.</p>
        <p class="sec-desc mb-4">We start by mapping your current process, then build in stages so you can test real screens early and change direction before the final delivery.</p>
        <a href="/contact.php" class="btn-brand">Discuss Your Software Idea</a>
      </div>
      <div class="col-lg-6 reveal">
        <div class="row g-3">
          <div class="col-sm-6"><div class="feat-card"><h3>Billing and Invoicing</h3><p class="small text-muted mb-0">Invoices, ledgers and outstanding reports tied to your process.</p></div></div>
          <div class="col-sm-6"><div class="feat-card"><h3>Dispatch and Logistics</h3><p class="small text-muted mb-0">Consignment entry, tracking and automatic email reports.</p></div></div>
          <div class="col-sm-6"><div class="feat-card"><h3>Admin Dashboards</h3><p class="small text-muted mb-0">Role based panels with clear reports for owners and managers.</p></div></div>
          <div class="col-sm-6"><div class="feat-card"><h3>Workflow Automation</h3><p class="small text-muted mb-0">Recurring tasks, reminders and reports that run on their own.</p></div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROCESS -->
<section class="section bg-soft" id="process">
  <div class="container">
    <div class="text-center mx-auto" style="max-width:640px;">
      <span class="sec-label">How We Work</span>
      <h2 class="sec-title mb-3">Our 4 Step Development Process</h2>
      <p class="sec-desc mx-auto">A clear process that keeps you informed from first call to launch.</p>
    </div>
    <div class="row g-4 mt-4 text-center">
      <div class="col-md-3 reveal"><div class="proc-num">01</div><h3 class="h6 fw-bold">Requirement Discussion</h3><p class="small text-muted">We learn your goals, users and process, then share a scope and quote.</p></div>
      <div class="col-md-3 reveal"><div class="proc-num">02</div><h3 class="h6 fw-bold">Design and Planning</h3><p class="small text-muted">Page layouts and screens for your approval before coding starts.</p></div>
      <div class="col-md-3 reveal"><div class="proc-num">03</div><h3 class="h6 fw-bold">Development and Testing</h3><p class="small text-muted">Clean code, tested on phones, tablets and common browsers.</p></div>
      <div class="col-md-3 reveal"><div class="proc-num">04</div><h3 class="h6 fw-bold">Launch and Support</h3><p class="small text-muted">Go live on your domain with support after delivery.</p></div>
    </div>
  </div>
</section>

<!-- WHY US -->
<section class="section" id="why">
  <div class="container">
    <div class="text-center mx-auto" style="max-width:700px;">
      <span class="sec-label">Why Tidhan</span>
      <h2 class="sec-title mb-3">Why Raipur Businesses Choose Tidhan Software</h2>
    </div>
    <div class="row g-4 mt-4">
      <div class="col-md-6 col-lg-3 reveal"><div class="why-card"><div class="svc-ico"><i class="fas fa-user-gear"></i></div><h3 class="h6 fw-bold">Direct Developer Access</h3><p class="small text-muted mb-0">No account managers in between. You speak to the person building your project.</p></div></div>
      <div class="col-md-6 col-lg-3 reveal"><div class="why-card"><div class="svc-ico"><i class="fas fa-location-dot"></i></div><h3 class="h6 fw-bold">Local Raipur Office</h3><p class="small text-muted mb-0">Meet us in person at Mohba Bazar to discuss your requirements.</p></div></div>
      <div class="col-md-6 col-lg-3 reveal"><div class="why-card"><div class="svc-ico"><i class="fas fa-language"></i></div><h3 class="h6 fw-bold">Hindi and English</h3><p class="small text-muted mb-0">Requirements, training and support in the language your team prefers.</p></div></div>
      <div class="col-md-6 col-lg-3 reveal"><div class="why-card"><div class="svc-ico"><i class="fas fa-shield-halved"></i></div><h3 class="h6 fw-bold">Secure Builds</h3><p class="small text-muted mb-0">Secure logins, role based access and tested forms on every project.</p></div></div>
    </div>
  </div>
</section>

<!-- AREAS -->
<section class="section bg-soft" id="areas">
  <div class="container">
    <div class="text-center mx-auto" style="max-width:700px;">
      <span class="sec-label">Coverage</span>
      <h2 class="sec-title mb-3">Software Company in Raipur, Serving All of Chhattisgarh</h2>
      <p class="sec-desc mx-auto">Our office is in Raipur. We deliver HRMS, websites and custom software to businesses in these cities too.</p>
    </div>
    <div class="d-flex flex-wrap justify-content-center gap-3 mt-4 reveal">
      <a href="/contact.php" class="area-chip hq"><i class="fas fa-map-marker-alt"></i>Raipur (HQ)</a>
      <a href="/Districts.php#bilaspur" class="area-chip"><i class="fas fa-location-dot"></i>Bilaspur</a>
      <a href="/Districts.php#durg" class="area-chip"><i class="fas fa-location-dot"></i>Durg</a>
      <a href="/Districts.php#bhilai" class="area-chip"><i class="fas fa-location-dot"></i>Bhilai</a>
      <a href="/Districts.php#korba" class="area-chip"><i class="fas fa-location-dot"></i>Korba</a>
      <a href="/Districts.php#raigarh" class="area-chip"><i class="fas fa-location-dot"></i>Raigarh</a>
      <a href="/Districts.php#rajnandgaon" class="area-chip"><i class="fas fa-location-dot"></i>Rajnandgaon</a>
      <a href="/Districts.php#jagdalpur" class="area-chip"><i class="fas fa-location-dot"></i>Jagdalpur</a>
      <a href="/Districts.php#ambikapur" class="area-chip"><i class="fas fa-location-dot"></i>Ambikapur</a>
      <a href="/Districts.php" class="area-chip"><i class="fas fa-map"></i>All Districts</a>
    </div>
  </div>
</section>

<!-- CLIENTS -->
<section class="section" id="clients">
  <div class="container">
    <div class="text-center mx-auto" style="max-width:640px;">
      <span class="sec-label">Our Work</span>
      <h2 class="sec-title mb-3">Websites We Have Built for Clients</h2>
      <p class="sec-desc mx-auto">Organisations in Raipur and Chhattisgarh that run on our work.</p>
    </div>
    <div class="row g-4 justify-content-center mt-4">
      <div class="col-6 col-md-4 col-lg-3">
        <a href="http://bsgcg.com" target="_blank" rel="noopener noreferrer" class="client-logo-card" aria-label="Bharat Scouts and Guides Chhattisgarh website">
          <img src="/client_logo/logo (3).png" alt="Bharat Scouts and Guides Chhattisgarh, website built by Tidhan Software" width="160" height="90" loading="lazy">
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <a href="http://patanjaliyogpariwarcg.org/" target="_blank" rel="noopener noreferrer" class="client-logo-card" aria-label="Patanjali Yog Parivar Chhattisgarh website">
          <img src="/client_logo/image.png" alt="Patanjali Yog Parivar Chhattisgarh, website built by Tidhan Software" width="160" height="90" loading="lazy">
        </a>
      </div>
      <div class="col-6 col-md-4 col-lg-3">
        <a href="https://sethsawariyamotordrivingschool.in/" target="_blank" rel="noopener noreferrer" class="client-logo-card" aria-label="Seth Sawariya Motor Driving School website">
          <img src="/client_logo/head.webp" alt="Seth Sawariya Motor Driving School, software built by Tidhan Software" width="160" height="90" loading="lazy">
        </a>
      </div>
    </div>
    <div class="text-center mt-5"><a href="/clients.php" class="btn-brand-outline">See More Clients</a></div>
  </div>
</section>

<!-- BLOGS -->
<section class="section bg-soft" id="blog">
  <div class="container">
    <div class="text-center mx-auto" style="max-width:640px;">
      <span class="sec-label">Insights</span>
      <h2 class="sec-title mb-3">Latest Blogs on HRMS, Websites and Software</h2>
    </div>
    <div class="row g-4 mt-4">
      <?php if (empty($latestBlogs)): ?>
        <div class="col-12 text-center text-muted">No blog posts published yet.</div>
      <?php else: ?>
        <?php foreach ($latestBlogs as $post):
            $tagList  = !empty($post['tags']) ? explode(',', $post['tags']) : [];
            $tag      = trim($tagList[0] ?? 'Blog');
            $imgSrc   = !empty($post['featured_image']) ? UPLOAD_URL . htmlspecialchars($post['featured_image']) : '/Tidhan-logo.png';
            $imgStyle = !empty($post['featured_image']) ? '' : 'object-fit:contain;background:#f0f4ff;padding:28px;';
            $dateStr  = !empty($post['published_at']) ? date('M d, Y', strtotime($post['published_at'])) : '';
        ?>
        <div class="col-md-4 reveal">
          <div class="blog-card">
            <img src="<?= $imgSrc ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="blog-img" width="400" height="190" loading="lazy" style="<?= $imgStyle ?>">
            <div class="p-3">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="blog-tag"><?= htmlspecialchars($tag) ?></span>
                <span class="text-muted" style="font-size:.72rem;"><?= htmlspecialchars($dateStr) ?></span>
              </div>
              <h3 class="h6 fw-bold"><?= htmlspecialchars($post['title']) ?></h3>
              <a href="/blog-post.php?slug=<?= urlencode($post['slug']) ?>" class="svc-lnk">Read More <i class="fas fa-arrow-right"></i></a>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <div class="text-center mt-4"><a href="/fetch.php" class="btn-brand-outline">View All Blogs</a></div>
  </div>
</section>

<!-- FAQ (must match FAQPage schema above) -->
<section class="section" id="faq">
  <div class="container">
    <div class="text-center mx-auto" style="max-width:640px;">
      <span class="sec-label">FAQ</span>
      <h2 class="sec-title mb-3">Frequently Asked Questions</h2>
    </div>
    <div class="accordion mt-4 mx-auto" id="faqAccordion" style="max-width:760px;">
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true">Which is a good HRMS software company in Raipur?</button></h3>
        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion"><div class="accordion-body">Tidhan Software Developers builds custom HRMS software in Raipur covering attendance, payroll, leave management and employee records, shaped around how your company actually works.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false">How much does website development cost in Raipur?</button></h3>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">The cost depends on the type of site, from a basic business website to a full eCommerce store. We give a fixed quote after understanding your pages, features and timeline. Call <a href="tel:+917056971967">+91 7056971967</a> for a free estimate.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false">What is custom software development and who needs it?</button></h3>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Custom software is an application built for your specific process, such as billing, dispatch, inventory or reporting. It suits businesses that have outgrown spreadsheets or find ready made software too rigid.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false">How long does it take to build a website or HRMS?</button></h3>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">A simple business website takes 7 to 10 days. HRMS systems and custom web applications usually take 3 to 6 weeks depending on scope.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false">Can I get a demo or discuss requirements before paying?</button></h3>
        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Call or <a href="https://wa.me/917056971967">WhatsApp us</a>, share your requirements and we will walk you through the approach, timeline and quote before any work begins.</div></div>
      </div>
      <div class="accordion-item">
        <h3 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false">Do you work with clients outside Raipur?</button></h3>
        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion"><div class="accordion-body">Yes. Our office is in Raipur, and we deliver HRMS, websites and custom software to clients across Chhattisgarh and India.</div></div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="cta-strip" id="contact">
  <div class="container text-center position-relative">
    <h2 class="text-white fw-bold mb-2" style="font-size:clamp(1.5rem,3vw,2.2rem);">Need HRMS, a Website or Custom Software in Raipur?</h2>
    <p class="text-white-50 mb-4">Call or message us with your requirement and get a free consultation.</p>
    <div class="d-flex justify-content-center gap-3 flex-wrap">
      <a href="tel:+917056971967" class="btn btn-light fw-bold px-4 py-3" style="border-radius:9px;"><i class="fas fa-phone me-2"></i>Call Now</a>
      <a href="https://wa.me/917056971967" class="btn-wa" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp me-2"></i>WhatsApp Us</a>
    </div>
  </div>
</section>
</main>

<div class="call-bar">
  <a class="c" href="tel:+917056971967"><i class="fas fa-phone me-1"></i>Call Now</a>
  <a class="w" href="https://wa.me/917056971967" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp me-1"></i>WhatsApp</a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
  var navbar = document.getElementById("navbar");
  var progressBar = document.getElementById("progress-bar");
  var backTop = document.getElementById("back-top");

  window.addEventListener("scroll", function () {
    var y = window.scrollY;
    if (navbar) navbar.classList.toggle("scrolled", y > 30);
    var h = document.documentElement.scrollHeight - window.innerHeight;
    if (progressBar && h > 0) progressBar.style.width = (y / h * 100) + "%";
    backTop.classList.toggle("show", y > 400);
  }, { passive: true });

  backTop.addEventListener("click", function () { window.scrollTo({ top: 0, behavior: "smooth" }); });

  var items = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    var obs = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add("in");
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.08 });
    items.forEach(function (el) { obs.observe(el); });
  } else {
    items.forEach(function (el) { el.classList.add("in"); });
  }
});
</script>

<script async src="https://www.googletagmanager.com/gtag/js?id=G-D2G964C0RE"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){ dataLayer.push(arguments); }
  gtag('js', new Date());
  gtag('config', 'G-D2G964C0RE');
  gtag('config', 'G-YM6SD4X7VQ');
</script>
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KC6D9BPK" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>
</body>
</html>
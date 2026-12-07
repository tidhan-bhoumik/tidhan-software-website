<?php
$base='https://tidhansolutions.com'; $url=$base.'/Districts.php'; $wa='917056971967';
$S=['web'=>'Website Development & eCommerce','hrms'=>'HRMS Software','crm'=>'CRM Software & Sales Automation','custom'=>'Custom Software Development','app'=>'Mobile App Development','seo'=>'Digital Marketing & Local SEO','ai'=>'AI Automation for Repetitive Business Tasks'];
$T=[
['Software Company & Website Development in {n}','Searching for a software company in {n}? Tidhan Software Developers builds websites, HRMS software and custom applications for businesses in {n}, part of Chhattisgarh\'s {d}, without requiring an in-person office visit for every update.','Get a Website Quote for {n}'],
['HRMS, CRM & Custom Software in {n}','{n} businesses partner with Tidhan Software Developers for HRMS software, CRM systems and custom software development. As part of the {d} of Chhattisgarh, {n} is fully covered by our remote-first support model, handled over call, WhatsApp and screen-share.','Get an HRMS Quote for {n}'],
['Website Development & HRMS Software in {n}','For website development and HRMS software in {n}, Chhattisgarh ({d}), Tidhan Software Developers offers the same service standard we provide in Raipur: clear pricing, a defined process, and support after launch.','Get a Software Quote for {n}'],
['Custom Software, Mobile App & AI Automation in {n}','Tidhan Software Developers extends its Raipur-based custom software, mobile app and AI automation services to {n}, located in the {d} of Chhattisgarh. Businesses here get the same HRMS and website development options available anywhere else in the state.','Get an App Quote for {n}'],
['Digital Marketing, SEO & Website Development in {n}','Tidhan Software Developers provides digital marketing, SEO and website development for businesses in {n}, part of Chhattisgarh\'s {d}. Our Raipur-based team also builds HRMS and CRM software, managed remotely with support over call and WhatsApp.','Get a Marketing Quote for {n}']];
$D=[
'Raipur Division'=>[
['raipur','Raipur',['web','hrms','crm','custom'],'State capital and main commercial hub, with trading, real estate, education and government-linked businesses. Our head office is here in Mohba Bazar.'],
['baloda-bazar','Baloda Bazar-Bhatapara',['hrms','crm','custom','app'],'Cement manufacturing and agriculture shape the local economy, so shift-based staff management and dealer/inventory tracking are common needs.'],
['dhamtari','Dhamtari',['web','hrms','seo','app'],'Canal-fed paddy farming and allied trade; agri-input dealers and rice mills benefit from simple billing and stock tools.'],
['gariaband','Gariaband',['app','ai','web','crm'],'Forested, tribal-majority district of small traders and forest-produce cooperatives, where mobile-first tools suit better than heavy desktop software.'],
['mahasamund','Mahasamund',['seo','web','app','ai'],'Borders Odisha with strong paddy and general trade. Most buyers search on phones, so a fast mobile site and local SEO matter.']],
'Bilaspur Division'=>[
['bilaspur','Bilaspur',['web','hrms','custom','seo'],'Home to the Chhattisgarh High Court and the SECR zonal headquarters, with steady demand for document and case-tracking style workflows.'],
['gaurela-pendra-marwahi','Gaurela-Pendra-Marwahi',['hrms','crm','web','seo'],'Compact district around the Pendra hill-station area, where lean booking and CRM tools suit small hospitality and trade businesses.'],
['janjgir-champa','Janjgir-Champa',['web','hrms','crm','custom'],'Paddy production and power projects; HRMS here often has to handle daily-wage labour and salaried staff in one system.'],
['korba','Korba',['custom','crm','app','seo'],"Chhattisgarh's power hub (coal mines, NTPC, SECL, BALCO) with many contractors and vendors needing inventory and vendor-billing software."],
['mungeli','Mungeli',['seo','web','app','ai'],'Largely agricultural; many businesses are first-time website owners, so Google visibility and WhatsApp enquiries come first.'],
['raigarh','Raigarh',['web','hrms','crm','ai'],'Coal, thermal power and sponge-iron/steel units; industrial teams need shift-based attendance and safety-compliance tracking.'],
['sakti','Sakti',['hrms','crm','custom','app'],'Newer district carved from Janjgir-Champa with small trade and agriculture; a simple website plus WhatsApp enquiry flow is the right start.'],
['sarangarh-bilaigarh','Sarangarh-Bilaigarh',['web','custom','app','seo'],'Recently formed, agrarian district where a professional first website is the most common need.']],
'Surguja Division'=>[
['ambikapur','Surguja (Ambikapur)',['custom','app','ai','hrms'],'Divisional headquarters of the northern plateau, mixing coal-belt contracting with agriculture; HRMS must cover field crews and office staff.'],
['balrampur-ramanujganj','Balrampur-Ramanujganj',['seo','web','hrms','crm'],'Forested border district adjoining Jharkhand and Uttar Pradesh; SEO should target nearby-town searches, not only the district name.'],
['jashpur','Jashpur',['web','crm','app','seo'],'Hilly district with tea and coffee cultivation and tribal-heritage tourism, where an optimised website carries real weight.'],
['koriya','Koriya',['hrms','app','seo','web'],'Part of the South Eastern Coalfields belt; mining-linked contracting needs HRMS that tracks large contract-labour headcounts.'],
['manendragarh-chirmiri-bharatpur','Manendragarh-Chirmiri-Bharatpur',['hrms','web','crm','ai'],'Carved out of Koriya around the Chirmiri coalfield; contract-labour attendance and payroll are typical HRMS requirements.'],
['surajpur','Surajpur',['custom','hrms','crm','app'],'Newer agricultural district carved from Surguja; websites and basic automation are the usual first step.']],
'Durg Division'=>[
['durg','Durg',['seo','web','crm','custom'],'Commercial twin of Bhilai with dense trading, retail and services businesses, a strong fit for CRM and local SEO.'],
['bhilai','Bhilai',['custom','hrms','web','seo'],'Built around the Bhilai Steel Plant (SAIL) and its ancillary units and vendors, who often need ERP-style inventory and vendor software. Administratively part of Durg district.'],
['balod','Balod',['web','hrms','crm','custom'],'Rice farming and allied trade; local traders and small manufacturers mostly need a proper online presence.'],
['bemetara','Bemetara',['web','seo','crm','app'],'Paddy and soybean farming; agri-input dealers and rice-mill owners can reach nearby villages through local SEO.'],
['kabirdham','Kabirdham (Kawardha)',['web','app','hrms','ai'],'Known for the Bhoramdeo temple and forest cover, with growing tourism and hospitality alongside agriculture.'],
['khairagarh-chhuikhadan-gandai','Khairagarh-Chhuikhadan-Gandai',['seo','web','app','ai'],'Home to Indira Kala Sangit University, giving the area a strong education and cultural-institution presence.'],
['mohla-manpur-ambagarh-chowki','Mohla-Manpur-Ambagarh Chowki',['web','hrms','crm','app'],'Forested, tribal-majority district with emerging business demand; an affordable website is the sensible first step.'],
['rajnandgaon','Rajnandgaon',['crm','hrms','custom','seo'],'Borders Maharashtra and was historically known for textile mills; trading and manufacturing firms suit CRM and sales automation.']],
'Bastar Division'=>[
['jagdalpur','Bastar (Jagdalpur)',['web','seo','hrms','ai'],'Bastar divisional headquarters with tourism (Chitrakote Falls), tribal handicrafts and forestry, where SEO-ready sites pay off.'],
['bijapur','Bijapur',['web','custom','app','crm'],'Heavily forested, tribal-majority south Bastar district; start with a simple, low-maintenance website.'],
['dantewada','Dantewada',['custom','crm','seo','app'],'Iron-ore mining around the Bailadila hills (NMDC); the vendor and contractor ecosystem drives custom software demand.'],
['kanker','Kanker',['web','seo','app','ai'],'Northern gateway to Bastar with agriculture and forestry; mostly small businesses that benefit from an affordable website.'],
['kondagaon','Kondagaon',['web','hrms','crm','ai'],'Known for Dhokra metal casting and wood carving, so photo-led eCommerce sites help artisans sell beyond local markets.'],
['narayanpur','Narayanpur',['web','custom','seo','app'],'Small commercial base of government-linked contractors and local traders wanting an online presence.'],
['sukma','Sukma',['seo','web','hrms','ai'],'Southernmost district bordering Andhra Pradesh and Odisha, with a small formal business base; start light and scale.']]];
$F=[
['Does Tidhan Software Developers serve all districts of Chhattisgarh?','Yes. Our office is in Raipur, and we deliver HRMS software, CRM systems, custom software, website development, mobile apps, digital marketing, SEO and AI automation to businesses in all 33 districts, remotely over call, WhatsApp and screen-share.'],
['Do you provide HRMS software outside Raipur?','Yes. HRMS is built, deployed and supported the same way in every district, with onboarding, training and after-launch support handled remotely.'],
['Is Bhilai a separate district?','No. Bhilai is part of Durg district, but as a major steel city with its own business base we list it separately beside Durg.'],
['Do I need to visit your Raipur office if I am from another district?','No. Most projects are scoped, built and delivered remotely over phone, WhatsApp and screen-share.'],
['Does pricing change based on my district?','No. Pricing depends on project scope, not location, so a business in Bastar or Surguja pays the same as one in Raipur for the same work.'],
['How long does a business website or HRMS take to launch?','It depends on scope. Share your requirements on WhatsApp and we will give a timeline and quote after a short call.']];
$e=function($s){return htmlspecialchars($s,ENT_QUOTES,'UTF-8');};
$areas=[];$items=[];$i=0;
foreach($D as $dv=>$ds)foreach($ds as $x){$i++;$areas[]=['@type'=>$x[0]==='bhilai'?'City':'AdministrativeArea','name'=>$x[1].', Chhattisgarh'];
$items[]=['@type'=>'ListItem','position'=>$i,'name'=>$x[1],'url'=>"$url#{$x[0]}"];}
$graph=['@context'=>'https://schema.org','@graph'=>[
['@type'=>'WebPage','@id'=>"$url#page",'url'=>$url,'name'=>'Software, HRMS & Website Development in Chhattisgarh | Tidhan','inLanguage'=>'en-IN','breadcrumb'=>['@id'=>"$url#crumbs"],'about'=>['@id'=>"$base/#business"]],
['@type'=>'BreadcrumbList','@id'=>"$url#crumbs",'itemListElement'=>[['@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>"$base/"],['@type'=>'ListItem','position'=>2,'name'=>'Areas We Serve','item'=>$url]]],
['@type'=>'ProfessionalService','@id'=>"$base/#business",'name'=>'Tidhan Software Developers','url'=>"$base/",'image'=>"$base/wel_image/welcome.png",'telephone'=>'+917056971967',
 'description'=>'Raipur-based software company offering HRMS, CRM, custom software, website and mobile app development, digital marketing, SEO and AI automation to businesses across Chhattisgarh.',
 'address'=>['@type'=>'PostalAddress','streetAddress'=>'22, Neera Enclave, Mohba Bazar','addressLocality'=>'Raipur','addressRegion'=>'Chhattisgarh','postalCode'=>'492009','addressCountry'=>'IN'],
 'areaServed'=>$areas],
['@type'=>'ItemList','name'=>'Chhattisgarh districts served by Tidhan Software Developers','itemListElement'=>$items],
['@type'=>'FAQPage','mainEntity'=>array_map(function($q){return ['@type'=>'Question','name'=>$q[0],'acceptedAnswer'=>['@type'=>'Answer','text'=>$q[1]]];},$F)]]];
?><!DOCTYPE html>
<html lang="en-IN">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Software, HRMS &amp; Website Development in Chhattisgarh | Tidhan</title>
<meta name="description" content="Raipur software company building HRMS, CRM, websites, mobile apps and AI automation for businesses in all 33 Chhattisgarh districts. Same pricing everywhere. Get a quote.">
<meta name="author" content="Bhoumik Sharma - Tidhan Software Developers">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
<meta name="geo.region" content="IN-CT">
<meta name="geo.placename" content="Raipur, Chhattisgarh">
<link rel="canonical" href="<?=$url?>">
<link rel="alternate" hreflang="en-in" href="<?=$url?>">

<meta property="og:title" content="Software, HRMS &amp; Website Development in Chhattisgarh | Tidhan">
<meta property="og:description" content="HRMS, CRM, website and mobile app development for businesses in every Chhattisgarh district, delivered remotely from Raipur.">
<meta property="og:image" content="<?=$base?>/wel_image/welcome.png">
<meta property="og:url" content="<?=$url?>">
<meta property="og:type" content="website">
<meta property="og:locale" content="en_IN">
<meta property="og:site_name" content="Tidhan Software Developers">

<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="Software, HRMS &amp; Website Development in Chhattisgarh | Tidhan">
<meta name="twitter:description" content="HRMS, CRM, website and mobile app development for businesses in every Chhattisgarh district.">
<meta name="twitter:image" content="<?=$base?>/wel_image/welcome.png">

<script type="application/ld+json"><?=json_encode($graph,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE)?></script>

<link rel="shortcut icon" href="Tidhanfav.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
.page-desc{color:var(--muted);max-width:640px;margin:0 auto;position:relative;z-index:1;}

.search-wrap{max-width:460px;margin:28px auto 0;position:relative;z-index:1;}
.search-wrap input{border:1.5px solid var(--border);border-radius:100px;padding:.75rem 1.3rem .75rem 2.6rem;font-size:.9rem;width:100%;}
.search-wrap input:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-lt);outline:none;}
.search-wrap i{position:absolute;left:1.1rem;top:50%;transform:translateY(-50%);color:var(--muted);}

.section{padding:60px 0;}
.division-tag{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--blue-dark);background:var(--bg);border:1px solid var(--border);padding:6px 16px;border-radius:100px;display:inline-block;margin:36px 0 14px;}
.division-tag:first-of-type{margin-top:0;}

.accordion-item{border:1px solid var(--border)!important;border-radius:12px!important;overflow:hidden;margin-bottom:10px;scroll-margin-top:110px;}
.accordion-button{font-weight:700;color:var(--dark)!important;font-size:.88rem;}
.accordion-button:not(.collapsed){background:var(--bg)!important;box-shadow:none!important;}
.accordion-button:focus{box-shadow:none;}
.accordion-body{padding-top:.5rem;}
.answer{font-weight:600;color:var(--dark);background:var(--blue-lt);padding:12px 16px;border-radius:10px;border-left:4px solid var(--blue);font-size:.87rem;margin-bottom:.8rem;}
.local-note{color:var(--muted);font-size:.82rem;margin-bottom:.9rem;}
.feature-list{list-style:none;padding:0;margin:0 0 1rem;}
.feature-list li{display:flex;gap:8px;align-items:flex-start;margin-bottom:6px;font-size:.85rem;color:var(--body-c);}
.feature-list i{color:var(--green);margin-top:3px;flex-shrink:0;}
.btn-wa-sm{background:#25D366;color:#fff;border-radius:8px;padding:.55rem 1.2rem;font-weight:700;font-size:.82rem;text-decoration:none;display:inline-flex;align-items:center;}
.btn-wa-sm:hover{background:#1dba58;color:#fff;}

.hidden-item{display:none!important;}
.no-results{display:none;text-align:center;padding:40px 0;color:var(--muted);}

.cta-box{background:var(--grad);border-radius:20px;padding:44px 36px;text-align:center;}
.btn-white{background:#fff;color:var(--blue);border-radius:9px;padding:.8rem 1.8rem;font-weight:700;font-size:.9rem;}
.btn-white:hover{background:var(--blue-lt);color:var(--blue-dark);}
.btn-wa{background:#25D366;color:#fff;border-radius:9px;padding:.8rem 1.8rem;font-weight:700;font-size:.9rem;}
.btn-wa:hover{background:#1dba58;color:#fff;}

.accordion-item2{border:1.5px solid var(--border)!important;border-radius:12px!important;overflow:hidden;margin-bottom:10px;}

footer{background:var(--dark);padding:50px 0 24px;}
.footer-about{color:rgba(255,255,255,.4);font-size:.85rem;}
.footer-contact{color:rgba(255,255,255,.45);font-size:.85rem;}
.footer-contact a{color:rgba(255,255,255,.45);text-decoration:none;}
footer h4{font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.8);}
.footer-links a{color:rgba(255,255,255,.4);text-decoration:none;font-size:.85rem;}
.footer-links a:hover{color:#fff;}
.social-btn{width:36px;height:36px;border-radius:9px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.4);text-decoration:none;}
.social-btn:hover{background:var(--blue);color:#fff;}

@media(max-width:767px){ .page-hero{padding-top:110px;} }
</style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/header.php'; ?>

<!-- PAGE HERO -->
<header class="page-hero">
  <div class="container">
    <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb"><a href="index.php">Home</a> / <span class="text-dark">Areas We Serve</span></nav>
    <span class="sec-label">Coverage</span>
    <h1 class="page-title mb-3">Software, HRMS &amp; Website Development Company in Chhattisgarh</h1>
    <p class="page-desc">Tidhan Software Developers is a Raipur-based software company serving businesses in all 33 districts of Chhattisgarh. We build HRMS software, CRM systems, custom software, websites, mobile apps and AI automation, and run SEO and digital marketing, remotely, with the same pricing and process in every district.</p>
    <div class="search-wrap">
      <i class="fas fa-magnifying-glass"></i>
      <input type="text" id="districtSearch" placeholder="Search your district or city...">
    </div>
  </div>
</header>

<!-- DISTRICTS ACCORDION -->
<section class="section">
  <div class="container" style="max-width:820px;">

    <div class="accordion" id="districtsAccordion">
<?php $i=0; foreach($D as $dv=>$ds): ?>
    <span class="division-tag"><?=$e($dv)?></span>
<?php foreach($ds as $x): [$slug,$name,$sv,$note]=$x; $t=$T[$i%5]; $i++;
  $r=function($s)use($name,$dv){return str_replace(['{n}','{d}'],[$name,$dv],$s);};
  $msg="Hi, I'm interested in your services for $name, Chhattisgarh."; ?>

      <div class="accordion-item" id="<?=$slug?>">
        <h2 class="accordion-header m-0">
          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?=$slug?>">
            <i class="fas fa-location-dot me-2" style="color:var(--blue);"></i><?=$e($r($t[0]))?><?php if($slug==='bhilai'): ?><span class="badge bg-warning text-dark ms-2" style="font-size:.62rem;">Twin City of Durg</span><?php endif; ?>

          </button>
        </h2>
        <div id="collapse-<?=$slug?>" class="accordion-collapse collapse" data-bs-parent="#districtsAccordion">
          <div class="accordion-body">
            <p class="answer"><?=$e($r($t[1]))?></p>
            <p class="local-note"><?=$e($note)?></p>
            <ul class="feature-list">
<?php foreach($sv as $k): ?>
              <li><i class="fas fa-check-circle"></i><?=$e($S[$k])?> for <?=$e($name)?></li>
<?php endforeach; ?>
            </ul>
            <a href="https://wa.me/<?=$wa?>?text=<?=rawurlencode($msg)?>" class="btn-wa-sm" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp me-2"></i><?=$e($r($t[2]))?></a>
          </div>
        </div>
      </div>
<?php endforeach; endforeach; ?>
    </div>

    <p class="no-results" id="noResults">No district matched your search. <a href="details.php" style="color:var(--blue);font-weight:600;">Contact us</a> directly — we likely still cover your area.</p>
  </div>
</section>

<!-- FAQ -->
<section class="section" style="background:var(--bg);">
  <div class="container">
    <div class="text-center mx-auto mb-4" style="max-width:640px;">
      <span class="sec-label">FAQ</span>
      <h2 class="mb-2" style="font-weight:700;font-size:1.8rem;">Questions About District Coverage</h2>
    </div>
    <div class="accordion mx-auto" id="coverageFaq" style="max-width:760px;">
<?php foreach($F as $n=>$q): $id='cfaq'.($n+1); ?>
      <div class="accordion-item2">
        <h3 class="accordion-header m-0"><button class="accordion-button<?=$n?' collapsed':''?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?=$id?>"><?=$e($q[0])?></button></h3>
        <div id="<?=$id?>" class="accordion-collapse collapse<?=$n?'':' show'?>" data-bs-parent="#coverageFaq"><div class="accordion-body"><?=$e($q[1])?></div></div>
      </div>
<?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-box">
      <h2 class="text-white mb-2">Don't See Your District Listed Clearly?</h2>
      <p class="text-white-50 mb-4">We still cover it. Reach out and tell us where you're based.</p>
      <div class="d-flex justify-content-center gap-3 flex-wrap">
        <a href="details.php" class="btn-white"><i class="fas fa-envelope me-2"></i>Contact Us</a>
        <a href="https://wa.me/<?=$wa?>" class="btn-wa" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp me-2"></i>WhatsApp Us</a>
      </div>
    </div>
  </div>
</section>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

  // Open + scroll to the matching district when arriving via #slug
  function openDistrict(hash) {
    if (!hash) return;
    const item = document.getElementById(hash);
    if (!item || !item.classList.contains("accordion-item")) return;
    const btn = item.querySelector(".accordion-button");
    const collapseEl = item.querySelector(".accordion-collapse");
    if (btn && collapseEl) {
      btn.classList.remove("collapsed");
      btn.setAttribute("aria-expanded", "true");
      collapseEl.classList.add("show");
    }
    setTimeout(() => item.scrollIntoView({ behavior: "smooth", block: "start" }), 80);
  }
  openDistrict(window.location.hash.substring(1));
  window.addEventListener("hashchange", () => openDistrict(window.location.hash.substring(1)));

  // Live search filter
  const searchInput = document.getElementById("districtSearch");
  const items = Array.from(document.querySelectorAll("#districtsAccordion .accordion-item"));
  const divisionTags = Array.from(document.querySelectorAll(".division-tag"));
  const noResults = document.getElementById("noResults");

  searchInput.addEventListener("input", function () {
    const q = this.value.trim().toLowerCase();
    let anyVisible = false;
    items.forEach(item => {
      const text = item.textContent.toLowerCase();
      const match = text.includes(q);
      item.classList.toggle("hidden-item", !match);
      if (match) anyVisible = true;
    });
    divisionTags.forEach(tag => tag.classList.toggle("hidden-item", q.length > 0));
    noResults.style.display = (!anyVisible && q.length > 0) ? "block" : "none";
  });

});
</script>
</body>
</html>
<!-- =========================================================
     TIDHAN SOFTWARE DEVELOPERS — SITE HEADER (v2, bold & colorful)
     Drop this file's contents into your header include (e.g. header.php)
     Self-contained: styles + script live in this file.
     ========================================================= -->
<?php
/* Work out which nav item should be marked active, based on the
   current file being requested. service.php (any ?s=...) counts
   as "What We Serve" since that's where every service page lives. */
$td_current_page = basename($_SERVER['PHP_SELF']);

$td_nav_items = [
  'index.php'                   => 'home',
  'tidhan_software_serve.php'   => 'serve',
  'about_tidhan.php'   =>          'about',
  'service.php'                 => 'serve',   // individual service pages fall under "What We Serve"
  'Districts.php'                => 'districts',
  'fetch.php'                   => 'updates',
  'contact.php'                 => 'contact',
];

$td_active_key = $td_nav_items[$td_current_page] ?? '';

function td_active($key, $td_active_key) {
    return $key === $td_active_key ? ' td-active' : '';
}
?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  :root{
    --td-blue-700:#1739b8;
    --td-blue-600:#2a5cf5;
    --td-blue-500:#4d7bff;
    --td-blue-50:#eef3ff;
    --td-coral-500:#ff6b4a;
    --td-violet-500:#7c5cfc;
    --td-yellow-400:#ffc94d;
    --td-ink-900:#101828;
    --td-slate-500:#667085;
    --td-white:#ffffff;
    --td-font-display:'Poppins', sans-serif;
    --td-font-body:'Inter', sans-serif;
  }

  .td-header{
    position: sticky;
    top: 0;
    z-index: 999;
    background: var(--td-white);
    font-family: var(--td-font-body);
    box-shadow: 0 1px 0 rgba(16,24,40,0.06);
    transition: box-shadow 0.3s ease;
  }
  .td-header.td-scrolled{
    box-shadow: 0 8px 24px -12px rgba(23,57,184,0.25), 0 1px 0 rgba(16,24,40,0.06);
  }

  .td-header-bar{
    height: 4px;
    width: 100%;
    background: linear-gradient(90deg, var(--td-blue-600), var(--td-violet-500) 35%, var(--td-coral-500) 68%, var(--td-yellow-400));
  }

  .td-header-inner{
    max-width: 1240px;
    margin: 0 auto;
    padding: 14px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
  }

  .td-brand{
    display: flex;
    align-items: center;
    text-decoration: none;
    flex-shrink: 0;
  }
  .td-brand img{
    height: 94px;
    width:auto;
    display: block;
  }

  .td-nav{
    display: flex;
    align-items: center;
    gap: 4px;
  }
  .td-nav a{
    font-family: var(--td-font-display);
    font-weight: 600;
    font-size: 14.5px;
    color: var(--td-ink-900);
    text-decoration: none;
    padding: 10px 16px;
    border-radius: 999px;
    position: relative;
    transition: color 0.2s ease, background 0.2s ease;
    white-space: nowrap;
  }
  .td-nav a:hover{
    color: var(--td-blue-600);
    background: var(--td-blue-50);
  }
  .td-nav a.td-active{
    color: var(--td-blue-600);
    background: var(--td-blue-50);
  }

  .td-actions{
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .td-hire-btn{
    font-family: var(--td-font-display);
    font-size: 14px;
    font-weight: 700;
    color: var(--td-white);
    background: linear-gradient(120deg, var(--td-blue-600), var(--td-violet-500));
    padding: 11px 22px;
    border-radius: 999px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    box-shadow: 0 10px 24px -10px rgba(42,92,245,0.55);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    white-space: nowrap;
  }
  .td-hire-btn:hover{
    transform: translateY(-2px);
    box-shadow: 0 14px 28px -10px rgba(124,92,252,0.6);
  }
  .td-hire-btn .td-spark{
    display: inline-block;
    font-size: 15px;
    transition: transform 0.4s ease;
  }
  .td-hire-btn:hover .td-spark{
    transform: rotate(90deg);
  }

  .td-menu-toggle{
    display: none;
    width: 42px;
    height: 42px;
    border-radius: 10px;
    border: 1.5px solid var(--td-blue-50);
    background: var(--td-white);
    cursor: pointer;
    position: relative;
    flex-shrink: 0;
  }
  .td-menu-toggle span{
    position: absolute;
    left: 10px;
    right: 10px;
    height: 2.5px;
    border-radius: 2px;
    background: var(--td-blue-600);
    transition: transform 0.25s ease, opacity 0.25s ease;
  }
  .td-menu-toggle span:nth-child(1){ top: 14px; }
  .td-menu-toggle span:nth-child(2){ top: 20px; }
  .td-menu-toggle span:nth-child(3){ top: 26px; }
  .td-menu-toggle.td-open span:nth-child(1){ transform: translateY(6px) rotate(45deg); }
  .td-menu-toggle.td-open span:nth-child(2){ opacity: 0; }
  .td-menu-toggle.td-open span:nth-child(3){ transform: translateY(-6px) rotate(-45deg); }

  .td-mobile-nav{
    display: none;
    max-height: 0;
    overflow: hidden;
    background: var(--td-white);
    border-top: 1px solid var(--td-blue-50);
    transition: max-height 0.35s ease;
  }
  .td-mobile-nav.td-open{ max-height: 440px; }
  .td-mobile-nav-inner{
    padding: 14px 28px 24px;
    display: flex;
    flex-direction: column;
  }
  .td-mobile-nav a{
    font-family: var(--td-font-display);
    font-weight: 600;
    font-size: 15.5px;
    color: var(--td-ink-900);
    text-decoration: none;
    padding: 13px 4px;
    border-bottom: 1px solid var(--td-blue-50);
  }
  .td-mobile-nav a:hover{ color: var(--td-blue-600); }
  .td-mobile-nav a.td-active{ color: var(--td-blue-600); }
  .td-mobile-nav .td-hire-btn{
    margin-top: 16px;
    justify-content: center;
  }

  @media (max-width: 900px){
    .td-nav{ display: none; }
    .td-actions .td-hire-btn{ display: none; }
    .td-menu-toggle{ display: block; }
    .td-mobile-nav{ display: block; }
  }

  @media (prefers-reduced-motion: reduce){
    .td-hire-btn .td-spark{ transition: none; }
  }
</style>

<header class="td-header" id="tdHeader">
  <div class="td-header-bar"></div>
  <div class="td-header-inner">

    <a href="/index.php" class="td-brand" aria-label="Tidhan Software Developers — Home">
      <img src="https://tidhansolutations.com/Tidhan.png" alt="Tidhan Software Developers logo">
    </a>

    <nav class="td-nav" aria-label="Primary">
      <a href="/index.php" class="<?= td_active('home', $td_active_key) ?>">Home</a>
      <a href="/tidhan_software_serve.php" class="<?= td_active('serve', $td_active_key) ?>">What We Serve</a>
      <a href="/about_tidhan.php" class="<?= td_active('about', $td_active_key) ?>">Who we are</a>
      <a href="/Districts.php" class="<?= td_active('districts', $td_active_key) ?>">Where We Serve</a>
      <a href="/fetch.php" class="<?= td_active('updates', $td_active_key) ?>">Updates From Us</a>
      <a href="/contact.php" class="<?= td_active('contact', $td_active_key) ?>">Contact Us</a>
    </nav>

    <div class="td-actions">
      <a href="/service.php?s=hire-a-developer" class="td-hire-btn">
        Hire a Developer <span class="td-spark">✦</span>
      </a>
      <button class="td-menu-toggle" id="tdMenuToggle" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>

  <div class="td-mobile-nav" id="tdMobileNav">
    <div class="td-mobile-nav-inner">
      <a href="/index.php" class="<?= td_active('home', $td_active_key) ?>">Home</a>
      <a href="/tidhan_software_serve.php" class="<?= td_active('serve', $td_active_key) ?>">What We Serve</a>
      <a href="/about_tidhan.php" class="<?= td_active('serve', $td_active_key) ?>">Who we are</a>
      <a href="/Districts.php" class="<?= td_active('districts', $td_active_key) ?>">Where We Serve</a>
      <a href="/fetch.php" class="<?= td_active('updates', $td_active_key) ?>">Updates From Us</a>
      <a href="/contact.php" class="<?= td_active('contact', $td_active_key) ?>">Contact Us</a>
      <a href="/service.php?s=hire-a-developer" class="td-hire-btn">Hire a Developer <span class="td-spark">✦</span></a>
    </div>
  </div>
</header>

<script>
  (function(){
    var header = document.getElementById('tdHeader');
    var toggle = document.getElementById('tdMenuToggle');
    var mobileNav = document.getElementById('tdMobileNav');

    function onScroll(){
      if(window.scrollY > 12){
        header.classList.add('td-scrolled');
      } else {
        header.classList.remove('td-scrolled');
      }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    toggle.addEventListener('click', function(){
      var isOpen = mobileNav.classList.toggle('td-open');
      toggle.classList.toggle('td-open', isOpen);
      toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
    });
  })();
</script>
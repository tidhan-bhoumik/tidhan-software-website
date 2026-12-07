<!-- =========================================================
     TIDHAN SOFTWARE DEVELOPERS — SITE FOOTER (v4)
     Drop this file's contents into your footer include (e.g. footer.php)
     Self-contained: styles + script live in this file.
     ========================================================= -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700;800&family=Lora:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

<style>
  :root{
    --tf-blue-700:#1739b8;
    --tf-blue-800:#122c8f;
    --tf-blue-600:#2a5cf5;
    --tf-coral-500:#ff6b4a;
    --tf-violet-500:#7c5cfc;
    --tf-yellow-400:#ffc94d;
    --tf-white:#ffffff;
    --tf-blue-100:rgba(255,255,255,0.12);
    --tf-blue-200:rgba(255,255,255,0.72);
    --tf-blue-300:rgba(255,255,255,0.52);
    --tf-font-display:'Poppins', sans-serif;
    --tf-font-serif:'Lora', serif;
    --tf-font-body:'Inter', sans-serif;
  }

  .tf-wave{
    display: block;
    width: 100%;
    line-height: 0;
    background: var(--tf-white);
  }
  .tf-wave svg{
    display: block;
    width: 100%;
    height: auto;
  }

  .tf-footer{
    position: relative;
    background: linear-gradient(160deg, var(--tf-blue-700), var(--tf-blue-800));
    color: var(--tf-blue-200);
    font-family: var(--tf-font-body);
    overflow: hidden;
  }

  .tf-blob{
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    pointer-events: none;
    opacity: 0.35;
  }
  .tf-blob-coral{
    width: 340px; height: 340px;
    background: var(--tf-coral-500);
    top: -80px; right: 6%;
  }
  .tf-blob-yellow{
    width: 240px; height: 240px;
    background: var(--tf-yellow-400);
    bottom: 40px; left: 2%;
    opacity: 0.22;
  }

  /* ---------- Grid (the only content row) ---------- */
  .tf-grid{
    position: relative;
    max-width: 1240px;
    margin: 0 auto;
    padding: 64px 28px 40px;
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 40px;
  }

  .tf-text{
    flex: 0 1 460px;
  }
  .tf-text h3{
    font-family: var(--tf-font-serif);
    font-size: 52px;
    font-weight: 600;
    line-height: 1.2;
    color: var(--tf-white);
    margin: 0 0 20px;
    max-width: 460px;
  }
  .tf-text p{
    font-size: 13.5px;
    line-height: 1.85;
    color: var(--tf-blue-300);
    max-width: 400px;
    margin: 0 0 20px;
  }
  .tf-text-links{
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .tf-text-links a{
    font-family: var(--tf-font-body);
    font-weight: 600;
    font-size: 13.5px;
    color: var(--tf-white);
    text-decoration: none;
    width: fit-content;
    padding-bottom: 3px;
    border-bottom: 1.5px solid rgba(255,255,255,0.38);
    transition: color 0.2s ease, border-color 0.2s ease;
  }
  .tf-text-links a:hover{
    color: var(--tf-yellow-400);
    border-color: var(--tf-yellow-400);
  }

  .tf-col{
    flex: 0 0 170px;
  }
  .tf-col h4{
    font-family: var(--tf-font-display);
    font-size: 13px;
    font-weight: 700;
    letter-spacing: 0.3px;
    color: var(--tf-yellow-400);
    margin: 0 0 16px;
  }
  .tf-col ul{
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 11px;
  }
  .tf-col a{
    font-size: 13.5px;
    color: var(--tf-blue-200);
    text-decoration: none;
    position: relative;
    transition: color 0.2s ease, padding-left 0.2s ease;
  }
  .tf-col a:hover{
    color: var(--tf-white);
    padding-left: 4px;
  }

  .tf-bottom{
    position: relative;
    max-width: 1240px;
    margin: 0 auto;
    padding: 20px 28px 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
    border-top: 1px solid var(--tf-blue-100);
    font-size: 12.5px;
    color: var(--tf-blue-300);
  }
  .tf-bottom-links{
    display: flex;
    gap: 18px;
    flex-wrap: wrap;
  }
  .tf-bottom-links a{
    color: var(--tf-blue-300);
    text-decoration: none;
  }
  .tf-bottom-links a:hover{ color: var(--tf-yellow-400); }

  @media (max-width: 980px){
    .tf-grid{ justify-content: flex-start; gap: 56px; }
    .tf-text{ flex: 1 1 100%; }
    .tf-text h3{ font-size: 40px; }
  }
  @media (max-width: 620px){
    .tf-text h3{ font-size: 34px; }
    .tf-col{ flex: 1 1 45%; }
  }
</style>

<div class="tf-wave">
  <svg viewBox="0 0 1440 60" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
    <path d="M0,32 C240,64 480,0 720,16 C960,32 1200,72 1440,32 L1440,60 L0,60 Z" fill="#1739b8"></path>
  </svg>
</div>

<footer class="tf-footer">
  <div class="tf-blob tf-blob-coral"></div>
  <div class="tf-blob tf-blob-yellow"></div>

  <div class="tf-grid">
    <div class="tf-text">
      <h3>Let's build your next system.</h3>
      <p>22, Neera Enclave, Sarvodaya Nagar, Mohba Bazar<br>Raipur, Chhattisgarh 492099, India</p>
      <div class="tf-text-links">
        <a href="mailto:tidhanssoftwaredevelopers@gmail.com">tidhanssoftwaredevelopers@gmail.com</a>
        <a href="tel:+917056971967">+91 7056971967</a>
        <a href="https://wa.me/7056971967" target="_blank" rel="noopener">WhatsApp us</a>
      </div>
    </div>

    <div class="tf-col">
      <h4>QUICK LINKS</h4>
      <ul>
        <li><a href="/index.php">Home</a></li>
        <li><a href="/tidhan_software_serve.php">What We Serve</a></li>
        <li><a href="/Districts.php">Where We Serve</a></li>
        <li><a href="/fetch.php">Updates From Us</a></li>
        <li><a href="service.php?s=hire-a-developer">Hire a Developer</a></li>
        <li><a href="/contact.php">Contact Us</a></li>
      </ul>
    </div>

    <div class="tf-col">
      <h4>SERVICES</h4>
      <ul>
        <li><a href="/service.php?s=website-development">Website Development</a></li>
        <li><a href="/service.php?s=digital-marketing">Digital Marketing</a></li>
        <li><a href="/service.php?s=graphic-design">Graphic Design</a></li>
        <li><a href="/service.php?s=app-development">App Development</a></li>
        <li><a href="/service.php?s=domain-hosting">Domain &amp; Hosting</a></li>
        <li><a href="/service.php?s=hrms-raipur">HRMS Software</a></li>
        <li><a href="/service.php?s=crm-raipur">CRMS Software</a></li>
        <li><a href="/service.php?s=custom-erp">Your Custom ERP</a></li>
      </ul>
    </div>
  </div>

  <div class="tf-bottom">
    <span>&copy; <span id="tfYear">2026</span> Tidhan Software Developers. All rights reserved.</span>
    <div class="tf-bottom-links">
      <a href="#">Terms &amp; Conditions</a>
      <a href="#">Privacy Policy</a>
      <a href="sitemap (1).xml">Sitemap</a>
    </div>
  </div>
</footer>

<script>
  (function(){
    var y = document.getElementById('tfYear');
    if(y){ y.textContent = new Date().getFullYear(); }
  })();
</script>
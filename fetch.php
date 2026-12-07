<?php
require 'config.php';
require 'function.php';

if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

/* =====================================================================
   BLOG SOURCE — posts are written in admin.tidhansolutions.com.
   The database connection ($blogDb) is created in config.php.
   ===================================================================== */
$SITE_URL   = 'https://tidhansolutions.com';
$PER_PAGE   = 9;
$DEFAULT_OG = 'https://tidhansolutions.com/wel_image/welcome.png';

/* ---------- helpers ---------- */
function blog_asset($path) {                 // finds where a stored image really lives
    $path = trim((string)$path);
    if ($path === '') return '';
    if (preg_match('#^https?://#i', $path)) return $path;
    $path = ltrim($path, '/');
    $file = basename($path);
    $root = rtrim($_SERVER['DOCUMENT_ROOT'], '/');
    $site = 'https://tidhansolutions.com/';
    foreach ([$path, 'uploads/' . $file, 'uploads/blog/' . $file, 'uploads/blogs/' . $file, 'uplods/' . $file] as $c) {
        if (is_file($root . '/' . $c)) return $site . $c;      // image is on this domain
    }
    $admin = defined('BLOG_ADMIN_URL') ? BLOG_ADMIN_URL : 'https://admin.tidhansolutions.com';
    return rtrim($admin, '/') . '/' . $path;                    // otherwise load it from the admin site
}
function blog_fix_content($html) {          // images inserted in the editor must load on this domain
    return preg_replace_callback('#(src=["\'])/?(uploads/[^"\']+)#i', function ($m) {
        return $m[1] . blog_asset($m[2]);
    }, (string)$html);
}
function blog_date($v, $fmt = 'd M Y') { return $v ? date($fmt, strtotime($v)) : ''; }

/* ---------- fetch ---------- */
$slug       = isset($_GET['slug']) ? trim($_GET['slug']) : '';
$pageNo     = max(1, (int)($_GET['p'] ?? 1));
$singlePost = null;
$related    = [];
$posts      = [];
$total      = 0;
$totalPages = 1;
$blogError  = false;

try {
    if (!($blogDb instanceof PDO)) {
        throw new RuntimeException('Blog database is not connected. Check the BLOG_DB_* block in config.php.');
    }
    $blog = $blogDb;

    if ($slug !== '') {
        $st = $blog->prepare("SELECT *, COALESCE(published_at, created_at) AS pub_date
                              FROM blog_posts WHERE slug = ? AND status = 'published' LIMIT 1");
        $st->execute([$slug]);
        $singlePost = $st->fetch() ?: null;

        if ($singlePost) {
            $st = $blog->prepare("SELECT title, slug, excerpt, featured_image, image_alt, COALESCE(published_at, created_at) AS pub_date
                                  FROM blog_posts WHERE status = 'published' AND id <> ?
                                  ORDER BY pub_date DESC LIMIT 3");
            $st->execute([(int)$singlePost['id']]);
            $related = $st->fetchAll();
        }
    } else {
        $total      = (int)$blog->query("SELECT COUNT(*) FROM blog_posts WHERE status = 'published'")->fetchColumn();
        $totalPages = max(1, (int)ceil($total / $PER_PAGE));
        $pageNo     = min($pageNo, $totalPages);
        $offset     = ($pageNo - 1) * $PER_PAGE;
        $posts = $blog->query("SELECT title, slug, excerpt, featured_image, image_alt, category,
                                      COALESCE(published_at, created_at) AS pub_date
                               FROM blog_posts WHERE status = 'published'
                               ORDER BY pub_date DESC LIMIT " . (int)$PER_PAGE . " OFFSET " . (int)$offset)->fetchAll();
    }
} catch (Throwable $ex) {
    $blogError = true;
    error_log('Blog DB error: ' . $ex->getMessage());
}

/* ---------- status code + SEO values ---------- */
$noindex = false;
if ($blogError)                          { http_response_code(503); $noindex = true; }
elseif ($slug !== '' && !$singlePost)    { http_response_code(404); $noindex = true; }

$brand = 'Tidhan Software Developers';
if ($singlePost) {
    $pageTitle = $singlePost['meta_title'] ?: ($singlePost['title'] . ' | ' . $brand);
    $pageDesc  = $singlePost['meta_description']
              ?: ($singlePost['excerpt'] ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($singlePost['content']))), 0, 155));
    $canonicalUrl = $SITE_URL . '/fetch.php?slug=' . rawurlencode($singlePost['slug']);
    $pageImage    = $singlePost['featured_image'] ? blog_asset($singlePost['featured_image']) : $DEFAULT_OG;
    $pageKeywords = implode(', ', array_filter([$singlePost['focus_keyword'], $singlePost['tags']]));
} elseif ($slug !== '') {
    $pageTitle    = 'Post not found | ' . $brand;
    $pageDesc     = 'This blog post does not exist or is not published yet.';
    $canonicalUrl = $SITE_URL . '/fetch.php';
    $pageImage    = $DEFAULT_OG;
    $pageKeywords = '';
} else {
    $pageTitle    = 'Blog — Tidhan Software Developers' . ($pageNo > 1 ? " (Page $pageNo)" : '');
    $pageDesc     = 'Articles on web development, HRMS, payroll, custom software and digital marketing from Tidhan Software Developers, Raipur.';
    $canonicalUrl = $SITE_URL . '/fetch.php' . ($pageNo > 1 ? '?p=' . $pageNo : '');
    $pageImage    = $DEFAULT_OG;
    $pageKeywords = '';
}
if ($pageKeywords === '') {
    $pageKeywords = 'Tidhan Software Developers, IT company Raipur, website development Raipur, HRMS software Raipur, custom software Chhattisgarh';
}

/* ---------- schema ---------- */
$crumbs = [["@type" => "ListItem", "position" => 1, "name" => "Home", "item" => $SITE_URL . "/"],
           ["@type" => "ListItem", "position" => 2, "name" => "Blog", "item" => $SITE_URL . "/fetch.php"]];
if ($singlePost) {
    $crumbs[] = ["@type" => "ListItem", "position" => 3, "name" => $singlePost['title'], "item" => $canonicalUrl];
    $author = $singlePost['author'] && $singlePost['author'] !== $brand
        ? ["@type" => "Person", "name" => $singlePost['author']]
        : ["@type" => "Organization", "name" => $brand];
    $second = [
        "@type"            => "BlogPosting",
        "headline"         => $singlePost['title'],
        "description"      => $pageDesc,
        "image"            => $pageImage,
        "datePublished"    => date('c', strtotime($singlePost['pub_date'])),
        "dateModified"     => date('c', strtotime($singlePost['updated_at'] ?: $singlePost['pub_date'])),
        "author"           => $author,
        "publisher"        => ["@type" => "Organization", "name" => $brand,
                               "logo" => ["@type" => "ImageObject", "url" => $SITE_URL . "/Tidhan.png"]],
        "mainEntityOfPage" => ["@type" => "WebPage", "@id" => $canonicalUrl],
    ];
} else {
    $second = ["@type" => "CollectionPage", "name" => $pageTitle, "description" => $pageDesc, "url" => $canonicalUrl];
}
$schema = ["@context" => "https://schema.org",
           "@graph"   => [["@type" => "BreadcrumbList", "itemListElement" => $crumbs], $second]];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

<!-- Primary SEO -->
<title><?= e($pageTitle) ?></title>
<meta name="description" content="<?= e($pageDesc) ?>">
<meta name="keywords" content="<?= e($pageKeywords) ?>">
<meta name="author" content="<?= e($singlePost && $singlePost['author'] ? $singlePost['author'] : $brand) ?>">
<meta name="robots" content="<?= $noindex ? 'noindex, follow' : 'index, follow, max-image-preview:large' ?>">
<link rel="canonical" href="<?= e($canonicalUrl) ?>">

<!-- Favicon -->
<link rel="shortcut icon" href="Tidhanfav.png">

<!-- Open Graph -->
<meta property="og:type" content="<?= $singlePost ? 'article' : 'website' ?>">
<meta property="og:site_name" content="<?= e($brand) ?>">
<meta property="og:title" content="<?= e($pageTitle) ?>">
<meta property="og:description" content="<?= e($pageDesc) ?>">
<meta property="og:url" content="<?= e($canonicalUrl) ?>">
<meta property="og:image" content="<?= e($pageImage) ?>">
<meta property="og:locale" content="en_IN">
<?php if ($singlePost): ?>
<meta property="article:published_time" content="<?= e(date('c', strtotime($singlePost['pub_date']))) ?>">
<?php endif; ?>

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= e($pageTitle) ?>">
<meta name="twitter:description" content="<?= e($pageDesc) ?>">
<meta name="twitter:image" content="<?= e($pageImage) ?>">

<!-- SCHEMA -->
<script type="application/ld+json">
<?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?>
</script>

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
.page-title{font-weight:800;font-size:clamp(1.8rem,4vw,3rem);letter-spacing:-.5px;position:relative;z-index:1;}
.page-desc{color:var(--muted);max-width:640px;margin:0 auto;position:relative;z-index:1;}

.section{padding:60px 0;}

/* ---- Blog grid ---- */
.blog-card{background:#fff;border:1px solid var(--border);border-radius:16px;overflow:hidden;height:100%;display:flex;flex-direction:column;transition:.25s;}
.blog-card:hover{box-shadow:0 12px 36px rgba(24,87,247,.1);transform:translateY(-4px);border-color:var(--blue-md);}
.thumb-frame{width:100%;aspect-ratio:16/10;background:var(--blue-lt);display:flex;align-items:center;justify-content:center;overflow:hidden;}
.thumb-frame img{width:100%;height:100%;object-fit:contain;display:block;transition:.4s;}
.blog-card:hover .thumb-frame img{transform:scale(1.04);}
.blog-card .body{padding:22px;flex:1;display:flex;flex-direction:column;}
.blog-card h2,.blog-card h3{margin:0 0 8px;font-size:1.05rem;font-weight:700;}
.blog-card h2 a,.blog-card h3 a{color:var(--dark);text-decoration:none;}
.blog-card h2 a:hover,.blog-card h3 a:hover{color:var(--blue);}
.blog-card p{color:var(--muted);font-size:.86rem;margin:0 0 14px;flex:1;}
.blog-date{font-size:.75rem;color:var(--muted);font-weight:600;display:flex;align-items:center;gap:6px;}
.blog-date i{color:var(--blue);}
.blog-readmore{color:var(--blue);font-weight:700;font-size:.82rem;text-decoration:none;margin-top:auto;}
.blog-readmore:hover{color:var(--blue-dark);}
.blog-cat{display:inline-block;align-self:flex-start;font-size:.68rem;font-weight:700;color:var(--blue);background:var(--blue-lt);border-radius:100px;padding:2px 10px;margin-bottom:8px;}

.back-link{display:inline-flex;align-items:center;gap:8px;color:var(--blue);text-decoration:none;font-weight:700;font-size:.88rem;margin-bottom:24px;}
.back-link:hover{color:var(--blue-dark);}

/* ---- Single post ---- */
.single-post .featured-frame{width:100%;max-height:460px;background:var(--blue-lt);border-radius:18px;display:flex;align-items:center;justify-content:center;overflow:hidden;margin-bottom:28px;border:1px solid var(--border);}
.single-post .featured-frame img{width:100%;height:100%;object-fit:contain;max-height:460px;}
.single-post .post-meta{display:flex;flex-wrap:wrap;align-items:center;gap:8px 18px;color:var(--muted);font-size:.85rem;font-weight:600;margin-bottom:22px;}
.single-post .post-meta i{color:var(--blue);margin-right:6px;}
.single-post .content{background:#fff;border:1px solid var(--border);border-radius:18px;padding:36px;font-size:.98rem;color:var(--body-c);}
.single-post .content img{max-width:100%;height:auto;border-radius:12px;margin:16px 0;}
.single-post .content h2,.single-post .content h3{color:var(--dark);margin-top:1.6em;}
.single-post .content table{width:100%;display:block;overflow-x:auto;border-collapse:collapse;margin:16px 0;}
.single-post .content th,.single-post .content td{border:1px solid var(--border);padding:8px 12px;}
.single-post .content a{color:var(--blue);}
.tag-chip{display:inline-block;font-size:.75rem;background:var(--bg);border:1px solid var(--border);border-radius:100px;padding:2px 12px;margin:0 6px 6px 0;color:var(--muted);}
.related-title{font-weight:800;font-size:1.4rem;margin:56px 0 20px;}

/* ---- Pagination ---- */
.pager{display:flex;justify-content:center;gap:8px;margin-top:40px;flex-wrap:wrap;}
.pager a,.pager span{min-width:40px;height:40px;display:flex;align-items:center;justify-content:center;border:1px solid var(--border);border-radius:10px;text-decoration:none;font-weight:600;font-size:.88rem;color:var(--body-c);}
.pager a:hover{border-color:var(--blue);color:var(--blue);}
.pager .current{background:var(--blue);border-color:var(--blue);color:#fff;}

.empty{text-align:center;color:var(--muted);padding:70px 20px;grid-column:1/-1;}

footer{background:var(--dark);padding:50px 0 24px;}
.footer-about{color:rgba(255,255,255,.4);font-size:.85rem;}
.footer-contact{color:rgba(255,255,255,.45);font-size:.85rem;}
.footer-contact a{color:rgba(255,255,255,.45);text-decoration:none;}
footer h4{font-size:.72rem;font-weight:800;letter-spacing:.12em;text-transform:uppercase;color:rgba(255,255,255,.8);}
.footer-links a{color:rgba(255,255,255,.4);text-decoration:none;font-size:.85rem;}
.footer-links a:hover{color:#fff;}
.social-btn{width:36px;height:36px;border-radius:9px;background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.08);display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.4);text-decoration:none;}
.social-btn:hover{background:var(--blue);color:#fff;}

@media(max-width:767px){ .page-hero{padding-top:110px;} .single-post .content{padding:22px;} }
</style>
</head>
<body>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/header.php'; ?>

<?php if ($blogError): ?>

  <header class="page-hero">
    <div class="container">
      <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb"><a href="index.php">Home</a> / <span class="text-dark">Blog</span></nav>
      <h1 class="page-title mb-2">Blog is temporarily unavailable</h1>
    </div>
  </header>
  <section class="section">
    <div class="container text-center">
      <p class="empty">We could not load the articles right now. Please try again in a few minutes.</p>
    </div>
  </section>

<?php elseif ($singlePost): ?>

  <!-- SINGLE POST -->
  <header class="page-hero">
    <div class="container" style="max-width:800px;">
      <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb"><a href="index.php">Home</a> / <a href="fetch.php">Blog</a> / <span class="text-dark"><?= e($singlePost['title']) ?></span></nav>
      <span class="sec-label"><?= e($singlePost['category'] ?: 'Insights') ?></span>
      <h1 class="page-title mb-2"><?= e($singlePost['title']) ?></h1>
    </div>
  </header>

  <section class="section pt-4">
    <div class="container single-post" style="max-width:800px;">
      <a class="back-link" href="fetch.php"><i class="fas fa-arrow-left"></i>Back to all posts</a>

      <div class="post-meta">
        <span><i class="fas fa-calendar"></i><?= e(blog_date($singlePost['pub_date'])) ?></span>
        <?php if ($singlePost['author']): ?><span><i class="fas fa-user"></i><?= e($singlePost['author']) ?></span><?php endif; ?>
      </div>

      <?php if ($singlePost['featured_image']): ?>
        <div class="featured-frame">
          <img src="<?= e(blog_asset($singlePost['featured_image'])) ?>" alt="<?= e($singlePost['image_alt'] ?: $singlePost['title']) ?>">
        </div>
      <?php endif; ?>

      <article class="content"><?= blog_fix_content($singlePost['content']) ?></article>

      <?php if (trim((string)$singlePost['tags']) !== ''): ?>
        <div class="mt-4">
          <?php foreach (array_filter(array_map('trim', explode(',', $singlePost['tags']))) as $t): ?>
            <span class="tag-chip"><?= e($t) ?></span>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($related): ?>
        <h2 class="related-title">More articles</h2>
        <div class="row g-4">
          <?php foreach ($related as $r): ?>
            <div class="col-md-4">
              <div class="blog-card">
                <?php if ($r['featured_image']): ?>
                  <div class="thumb-frame"><img src="<?= e(blog_asset($r['featured_image'])) ?>" alt="<?= e($r['image_alt'] ?: $r['title']) ?>" loading="lazy"></div>
                <?php endif; ?>
                <div class="body">
                  <h3><a href="fetch.php?slug=<?= urlencode($r['slug']) ?>"><?= e($r['title']) ?></a></h3>
                  <div class="blog-date mt-auto"><i class="fas fa-calendar"></i><?= e(blog_date($r['pub_date'])) ?></div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </section>

<?php elseif ($slug !== ''): ?>

  <header class="page-hero">
    <div class="container">
      <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb"><a href="index.php">Home</a> / <a href="fetch.php">Blog</a></nav>
      <span class="sec-label">Insights</span>
      <h1 class="page-title mb-2">Post Not Found</h1>
    </div>
  </header>
  <section class="section">
    <div class="container text-center">
      <p class="empty">This post doesn't exist or isn't published yet.</p>
      <a class="back-link justify-content-center" href="fetch.php"><i class="fas fa-arrow-left"></i>Back to all posts</a>
    </div>
  </section>

<?php else: ?>

  <!-- BLOG LISTING -->
  <header class="page-hero">
    <div class="container">
      <nav class="breadcrumb-nav mb-3" aria-label="Breadcrumb"><a href="index.php">Home</a> / <span class="text-dark">Blog</span></nav>
      <span class="sec-label">Insights</span>
      <h1 class="page-title mb-3">Latest Blogs &amp; Insights</h1>
      <p class="page-desc">Thoughts on web development, HRMS, payroll, custom software and digital marketing from Tidhan Software Developers, Raipur.</p>
    </div>
  </header>

  <section class="section">
    <div class="container">
      <div class="row g-4">
        <?php if (empty($posts)): ?>
          <div class="empty">No posts published yet. Check back soon.</div>
        <?php else: foreach ($posts as $p): ?>
          <div class="col-md-6 col-lg-4">
            <div class="blog-card">
              <?php if ($p['featured_image']): ?>
                <a class="thumb-frame" href="fetch.php?slug=<?= urlencode($p['slug']) ?>" tabindex="-1" aria-hidden="true">
                  <img src="<?= e(blog_asset($p['featured_image'])) ?>" alt="<?= e($p['image_alt'] ?: $p['title']) ?>" loading="lazy">
                </a>
              <?php endif; ?>
              <div class="body">
                <?php if ($p['category']): ?><span class="blog-cat"><?= e($p['category']) ?></span><?php endif; ?>
                <h2><a href="fetch.php?slug=<?= urlencode($p['slug']) ?>"><?= e($p['title']) ?></a></h2>
                <?php if ($p['excerpt']): ?><p><?= e($p['excerpt']) ?></p><?php endif; ?>
                <div class="d-flex align-items-center justify-content-between mt-auto">
                  <div class="blog-date"><i class="fas fa-calendar"></i><?= e(blog_date($p['pub_date'])) ?></div>
                  <a href="fetch.php?slug=<?= urlencode($p['slug']) ?>" class="blog-readmore">Read More <i class="fas fa-arrow-right"></i></a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; endif; ?>
      </div>

      <?php if ($totalPages > 1): ?>
        <nav class="pager" aria-label="Blog pages">
          <?php if ($pageNo > 1): ?><a href="fetch.php?p=<?= $pageNo - 1 ?>" aria-label="Previous page">&lsaquo;</a><?php endif; ?>
          <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i === $pageNo): ?><span class="current"><?= $i ?></span>
            <?php else: ?><a href="<?= $i === 1 ? 'fetch.php' : 'fetch.php?p=' . $i ?>"><?= $i ?></a><?php endif; ?>
          <?php endfor; ?>
          <?php if ($pageNo < $totalPages): ?><a href="fetch.php?p=<?= $pageNo + 1 ?>" aria-label="Next page">&rsaquo;</a><?php endif; ?>
        </nav>
      <?php endif; ?>
    </div>
  </section>

<?php endif; ?>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
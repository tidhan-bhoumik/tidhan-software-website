<?php
require 'config.php';
require 'function.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// ---------------------------------------------------------
// Auth guard — bounce to login if not signed in
// ---------------------------------------------------------
if (empty($_SESSION['admin_id'])) {
    $redirect = urlencode($_SERVER['REQUEST_URI'] ?? 'admin.php');
    header('Location: login.php?redirect=' . $redirect);
    exit;
}

$action = $_GET['action'] ?? 'list';
$message = '';
$errorMsg = '';

// ---------------------------------------------------------
// SAVE (create or update) — handles POST from the form
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'save') {
    $id             = (int)($_POST['id'] ?? 0);
    $title          = trim($_POST['title'] ?? '');
    $slugInput      = trim($_POST['slug'] ?? '');
    $excerpt        = trim($_POST['excerpt'] ?? '');
    $content        = $_POST['content'] ?? '';
    $meta_title     = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $focus_keyword  = trim($_POST['focus_keyword'] ?? '');
    $meta_keywords  = trim($_POST['meta_keywords'] ?? '');
    $tags           = trim($_POST['tags'] ?? '');
    $canonical_url  = trim($_POST['canonical_url'] ?? '');
    $image_alt_text = trim($_POST['image_alt_text'] ?? '');
    $status         = ($_POST['status'] ?? 'draft') === 'published' ? 'published' : 'draft';
    $remove_image   = isset($_POST['remove_image']);

    if ($title === '' || $content === '') {
        $errorMsg = 'Title and content are required.';
    } else {
        $slug = $slugInput !== '' ? slugify($slugInput) : slugify($title);
        $slug = unique_slug($conn, $slug, $id);

        try {
            $newImage = handle_image_upload('featured_image');
        } catch (Exception $ex) {
            $errorMsg = $ex->getMessage();
        }

        if ($errorMsg === '') {
            if ($id > 0) {
                // ---- UPDATE existing post ----
                $stmt = $conn->prepare("SELECT featured_image, status FROM blog_posts WHERE id = ?");
                $stmt->bind_param('i', $id);
                $stmt->execute();
                $existing = $stmt->get_result()->fetch_assoc();
                $stmt->close();

                $finalImage = $existing['featured_image'];
                if ($remove_image && $finalImage) {
                    @unlink(UPLOAD_DIR . $finalImage);
                    $finalImage = null;
                }
                if ($newImage) {
                    if ($finalImage) @unlink(UPLOAD_DIR . $finalImage);
                    $finalImage = $newImage;
                }

                $published_at_sql = '';
                if ($status === 'published' && $existing['status'] !== 'published') {
                    $published_at_sql = ', published_at = NOW()';
                }

                $sql = "UPDATE blog_posts SET title=?, slug=?, excerpt=?, content=?, featured_image=?,
                        meta_title=?, meta_description=?, focus_keyword=?, meta_keywords=?, tags=?,
                        canonical_url=?, image_alt_text=?, status=? $published_at_sql WHERE id=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sssssssssssssi', $title, $slug, $excerpt, $content, $finalImage,
                    $meta_title, $meta_description, $focus_keyword, $meta_keywords, $tags,
                    $canonical_url, $image_alt_text, $status, $id);
                $stmt->execute();
                $stmt->close();
                $message = 'Post updated successfully.';
            } else {
                // ---- INSERT new post ----
                $published_at_sql = $status === 'published' ? 'NOW()' : 'NULL';
                $sql = "INSERT INTO blog_posts
                        (title, slug, excerpt, content, featured_image, meta_title, meta_description,
                         focus_keyword, meta_keywords, tags, canonical_url, image_alt_text, status, published_at)
                        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?, $published_at_sql)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param('sssssssssssss', $title, $slug, $excerpt, $content, $newImage,
                    $meta_title, $meta_description, $focus_keyword, $meta_keywords, $tags,
                    $canonical_url, $image_alt_text, $status);
                $stmt->execute();
                $id = $stmt->insert_id;
                $stmt->close();
                $message = 'Post created successfully.';
            }
        }
    }

    if ($errorMsg === '') {
        header('Location: admin.php?action=list&msg=' . urlencode($message));
        exit;
    }
    // fall through to re-show the form with the error
    $action = 'form';
    $editId = $id;
}

// ---------------------------------------------------------
// DELETE
// ---------------------------------------------------------
if ($action === 'delete' && isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT featured_image FROM blog_posts WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($row) {
        if ($row['featured_image']) @unlink(UPLOAD_DIR . $row['featured_image']);
        $stmt = $conn->prepare("DELETE FROM blog_posts WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: admin.php?action=list&msg=' . urlencode('Post deleted.'));
    exit;
}

// ---------------------------------------------------------
// Load post for edit form
// ---------------------------------------------------------
$post = [
    'id' => 0, 'title' => '', 'slug' => '', 'excerpt' => '', 'content' => '',
    'featured_image' => null, 'meta_title' => '', 'meta_description' => '',
    'focus_keyword' => '', 'meta_keywords' => '', 'tags' => '', 'canonical_url' => '',
    'image_alt_text' => '', 'status' => 'draft'
];
if (($action === 'form' || $action === 'edit') && (isset($_GET['id']) || isset($editId))) {
    $id = isset($editId) ? $editId : (int)$_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $found = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if ($found) $post = array_merge($post, $found);
    $action = 'form';
}
if ($action === 'edit') $action = 'form'; // safety

// ---------------------------------------------------------
// List of posts (for the "list" view) — with search + status filter
// ---------------------------------------------------------
$posts = [];
$searchQ   = trim($_GET['q'] ?? '');
$statusFilter = $_GET['status'] ?? 'all';
$sortBy    = $_GET['sort'] ?? 'newest';

$totalCount = 0;
$publishedCount = 0;
$draftCount = 0;

if ($action === 'list') {
    // counts for the stat cards (unfiltered)
    $countRes = $conn->query("SELECT status, COUNT(*) AS c FROM blog_posts GROUP BY status");
    while ($row = $countRes->fetch_assoc()) {
        $totalCount += (int)$row['c'];
        if ($row['status'] === 'published') $publishedCount = (int)$row['c'];
        if ($row['status'] === 'draft')     $draftCount = (int)$row['c'];
    }

    $where = [];
    $params = [];
    $types = '';

    if ($searchQ !== '') {
        $where[] = "(title LIKE ? OR slug LIKE ? OR excerpt LIKE ?)";
        $like = '%' . $searchQ . '%';
        $params[] = $like; $params[] = $like; $params[] = $like;
        $types .= 'sss';
    }
    if ($statusFilter === 'published' || $statusFilter === 'draft') {
        $where[] = "status = ?";
        $params[] = $statusFilter;
        $types .= 's';
    }

    $orderSql = "ORDER BY created_at DESC";
    if ($sortBy === 'oldest') $orderSql = "ORDER BY created_at ASC";
    if ($sortBy === 'title_az') $orderSql = "ORDER BY title ASC";
    if ($sortBy === 'title_za') $orderSql = "ORDER BY title DESC";

    $sql = "SELECT id, title, slug, status, featured_image, created_at, published_at FROM blog_posts";
    if ($where) $sql .= " WHERE " . implode(' AND ', $where);
    $sql .= " $orderSql";

    if ($params) {
        $stmt = $conn->prepare($sql);
        $stmt->bind_param($types, ...$params);
        $stmt->execute();
        $posts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
    } else {
        $result = $conn->query($sql);
        $posts = $result->fetch_all(MYSQLI_ASSOC);
    }

    if (isset($_GET['msg'])) $message = $_GET['msg'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Blog Admin</title>
<script src="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.js"></script>
<link href="https://cdn.jsdelivr.net/npm/quill@2.0.2/dist/quill.snow.css" rel="stylesheet">
<style>
    :root {
        --blue: #1857F7;
        --blue-dark: #123fc0;
        --blue-darker: #0e2f8f;
        --sidebar-w: 240px;
    }
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6fb; margin: 0; color: #222; }

    /* ---------------- Admin shell (sits below the site header) ---------------- */
    .admin-shell { display: flex; align-items: flex-start; }

    .sidebar {
        width: var(--sidebar-w); flex-shrink: 0; min-height: 100vh;
        position: sticky; top: 0; align-self: flex-start;
        background: linear-gradient(180deg, var(--blue) 0%, var(--blue-darker) 100%);
        color: #fff; display: flex; flex-direction: column; z-index: 10;
    }
    .sidebar .brand {
        padding: 22px 20px; font-size: 18px; font-weight: 700;
        border-bottom: 1px solid rgba(255,255,255,0.15);
        display: flex; align-items: center; gap: 10px;
    }
    .sidebar .brand small {
        display: block; font-size: 12px; font-weight: 400; opacity: 0.75; margin-top: 2px;
    }
    .sidebar nav { flex: 1; padding: 16px 10px; }
    .sidebar nav a {
        display: flex; align-items: center; gap: 10px;
        color: rgba(255,255,255,0.85); text-decoration: none; font-size: 14px;
        padding: 11px 14px; border-radius: 8px; margin-bottom: 4px; transition: background .15s;
    }
    .sidebar nav a:hover { background: rgba(255,255,255,0.12); color: #fff; }
    .sidebar nav a.active { background: rgba(255,255,255,0.18); color: #fff; font-weight: 600; }
    .sidebar nav a .icon { width: 18px; text-align: center; }
    .sidebar .stats-mini { padding: 14px 20px; border-top: 1px solid rgba(255,255,255,0.15); font-size: 12px; opacity: 0.85; }
    .sidebar .user-box {
        padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.15);
        font-size: 13px; display: flex; align-items: center; gap: 10px;
    }
    .sidebar .user-box .avatar {
        width: 32px; height: 32px; border-radius: 50%; background: rgba(255,255,255,0.2);
        display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;
        flex-shrink: 0;
    }
    .sidebar .user-box a { color: rgba(255,255,255,0.7); text-decoration: none; font-size: 12px; }
    .sidebar .user-box a:hover { color: #fff; }

    /* ---------------- Main area ---------------- */
    .main { flex: 1; min-width: 0; }
    .topbar {
        background: #fff; padding: 16px 28px; display: flex; justify-content: space-between; align-items: center;
        border-bottom: 1px solid #e8ebf2; position: sticky; top: 0; z-index: 5;
    }
    .topbar h1 { font-size: 19px; margin: 0; color: #222; }
    .topbar .page-title { display: flex; flex-direction: column; }
    .topbar .page-sub { font-size: 12px; color: #888; margin-top: 2px; }
    .wrap { max-width: 1150px; margin: 24px auto; padding: 0 28px 40px; }

    .card { background: #fff; border-radius: 10px; padding: 24px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); margin-bottom: 20px; }

    /* stat cards */
    .stats-row { display: flex; gap: 16px; margin-bottom: 20px; }
    .stat-card {
        flex: 1; background: #fff; border-radius: 10px; padding: 18px 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05); border-left: 4px solid var(--blue);
    }
    .stat-card .num { font-size: 26px; font-weight: 700; color: #222; }
    .stat-card .lbl { font-size: 13px; color: #888; margin-top: 2px; }
    .stat-card.published { border-left-color: #157347; }
    .stat-card.draft { border-left-color: #997404; }

    /* filter bar */
    .filter-bar {
        display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 18px;
        background: #fff; padding: 14px 16px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .filter-bar .search-box { flex: 1; min-width: 200px; position: relative; }
    .filter-bar .search-box input {
        width: 100%; padding: 9px 12px 9px 34px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px;
    }
    .filter-bar .search-box .icon { position: absolute; left: 11px; top: 50%; transform: translateY(-50%); color: #999; font-size: 14px; }
    .filter-bar select {
        padding: 9px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; background: #fff;
    }

    .btn {
        display: inline-block; background: var(--blue); color: #fff; padding: 9px 18px;
        border-radius: 6px; text-decoration: none; font-size: 14px; border: none; cursor: pointer;
    }
    .btn:hover { background: var(--blue-dark); }
    .btn-secondary { background: #6c757d; }
    .btn-secondary:hover { background: #565e64; }
    .btn-danger { background: #dc3545; }
    .btn-danger:hover { background: #b02a37; }
    .btn-outline { background: #fff; color: var(--blue); border: 1px solid var(--blue); }
    .btn-outline:hover { background: #eef2ff; }
    .btn-sm { padding: 5px 10px; font-size: 12px; }

    table { width: 100%; border-collapse: collapse; }
    th, td { text-align: left; padding: 12px 10px; border-bottom: 1px solid #eee; font-size: 14px; }
    th { color: #666; font-weight: 600; font-size: 13px; text-transform: uppercase; }
    .thumb { width: 50px; height: 50px; object-fit: cover; border-radius: 6px; background: #eee; }
    .badge { padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
    .badge-published { background: #d1f7dd; color: #157347; }
    .badge-draft { background: #fff3cd; color: #997404; }
    .msg { background: #d1f7dd; color: #157347; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
    .error { background: #fdecea; color: #b3261e; padding: 10px 14px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
    label { display: block; font-size: 14px; margin: 16px 0 6px; font-weight: 600; color: #333; }
    label .opt { font-weight: 400; color: #999; font-size: 12px; }
    input[type=text], textarea, select {
        width: 100%; padding: 10px 12px; border: 1px solid #ddd; border-radius: 6px; font-size: 14px; font-family: inherit;
    }
    .hint { font-size: 12px; color: #888; margin-top: 4px; }
    .counter { font-size: 12px; margin-top: 4px; }
    .counter.ok { color: #157347; }
    .counter.warn { color: #b3261e; }
    .row2 { display: flex; gap: 20px; }
    .row2 > div { flex: 1; }
    .row3 { display: flex; gap: 20px; }
    .row3 > div { flex: 1; }
    #editor { height: 320px; background: #fff; }
    .current-img { max-width: 200px; border-radius: 6px; margin-top: 10px; display: block; }
    .empty { text-align: center; color: #888; padding: 40px 0; }

    /* autofill toolbar */
    .autofill-bar {
        display: flex; align-items: center; justify-content: space-between; gap: 12px;
        background: #eef2ff; border: 1px dashed var(--blue); border-radius: 8px; padding: 12px 16px; margin-bottom: 18px;
    }
    .autofill-bar .txt { font-size: 13px; color: #333; }
    .autofill-bar .txt b { color: var(--blue); }
    .autofill-bar .actions { display: flex; gap: 8px; align-items: center; white-space: nowrap; }
    .autofill-bar label.chk { display: flex; align-items: center; gap: 6px; font-weight: 400; margin: 0; font-size: 12px; color: #555; }
    .autofill-bar label.chk input { width: auto; }

    .meta-row { display: flex; gap: 16px; font-size: 12px; color: #666; margin-top: 8px; }
    .meta-row span b { color: #222; }

    /* SEO checklist */
    .seo-panel h3 { margin: 0 0 12px; font-size: 15px; }
    .seo-check { display: flex; align-items: flex-start; gap: 10px; padding: 8px 0; font-size: 13px; border-bottom: 1px solid #f2f2f2; }
    .seo-check:last-child { border-bottom: none; }
    .seo-check .dot { width: 18px; height: 18px; border-radius: 50%; flex-shrink: 0; display: flex; align-items: center; justify-content: center; font-size: 11px; color: #fff; margin-top: 1px; }
    .seo-check .dot.pass { background: #157347; }
    .seo-check .dot.fail { background: #dc3545; }
    .seo-check .label { color: #333; }
    .seo-score { font-size: 13px; color: #666; margin-bottom: 10px; }
    .seo-score b { font-size: 20px; color: var(--blue); }

    @media (max-width: 900px) {
        .sidebar { width: 64px; }
        .sidebar .brand span.txt, .sidebar nav a span.txt, .sidebar .user-box .txt, .sidebar .stats-mini { display: none; }
        .row2, .row3 { flex-direction: column; }
        .autofill-bar { flex-direction: column; align-items: flex-start; }
    }
</style>
</head>
<body>
<?php include $_SERVER['DOCUMENT_ROOT'] . '/header.php'; ?>

<div class="admin-shell">
    <div class="sidebar">
        <div class="brand">
            <span>📝</span>
            <span class="txt">Blog Admin<small>Content Manager</small></span>
        </div>
        <nav>
            <a href="admin.php?action=list" class="<?= $action === 'list' ? 'active' : '' ?>">
                <span class="icon">📋</span><span class="txt">All Posts</span>
            </a>
            <a href="admin.php?action=form" class="<?= $action === 'form' && !$post['id'] ? 'active' : '' ?>">
                <span class="icon">➕</span><span class="txt">New Post</span>
            </a>
            <a href="admin.php?action=list&status=published">
                <span class="icon">✅</span><span class="txt">Published</span>
            </a>
            <a href="admin.php?action=list&status=draft">
                <span class="icon">🕓</span><span class="txt">Drafts</span>
            </a>
        </nav>
        <?php if ($action === 'list'): ?>
        <div class="stats-mini txt">
            <?= $totalCount ?> total · <?= $publishedCount ?> published · <?= $draftCount ?> drafts
        </div>
        <?php endif; ?>
        <div class="user-box">
            <div class="avatar"><?= strtoupper(substr($_SESSION['admin_username'] ?? 'A', 0, 1)) ?></div>
            <div class="txt">
                <div><?= e($_SESSION['admin_username'] ?? 'Admin') ?></div>
                <a href="logout.php">Logout</a>
            </div>
        </div>
    </div>

    <div class="main">
        <div class="topbar">
            <div class="page-title">
                <h1><?= $action === 'form' ? ($post['id'] ? 'Edit Post' : 'Write New Post') : 'All Posts' ?></h1>
                <span class="page-sub"><?= $action === 'form' ? 'Paste your content and let auto-fill do the rest' : 'Manage your blog content' ?></span>
            </div>
            <?php if ($action === 'list'): ?>
                <a href="admin.php?action=form" class="btn">+ New Post</a>
            <?php endif; ?>
        </div>

        <div class="wrap">

        <?php if ($message): ?><div class="msg"><?= e($message) ?></div><?php endif; ?>
        <?php if ($errorMsg): ?><div class="error"><?= e($errorMsg) ?></div><?php endif; ?>

        <?php if ($action === 'list'): ?>

            <div class="stats-row">
                <div class="stat-card">
                    <div class="num"><?= $totalCount ?></div>
                    <div class="lbl">Total Posts</div>
                </div>
                <div class="stat-card published">
                    <div class="num"><?= $publishedCount ?></div>
                    <div class="lbl">Published</div>
                </div>
                <div class="stat-card draft">
                    <div class="num"><?= $draftCount ?></div>
                    <div class="lbl">Drafts</div>
                </div>
            </div>

            <form method="get" action="admin.php" class="filter-bar">
                <input type="hidden" name="action" value="list">
                <div class="search-box">
                    <span class="icon">🔍</span>
                    <input type="text" name="q" placeholder="Search by title, slug or excerpt..." value="<?= e($searchQ) ?>">
                </div>
                <select name="status" onchange="this.form.submit()">
                    <option value="all" <?= $statusFilter === 'all' ? 'selected' : '' ?>>All Status</option>
                    <option value="published" <?= $statusFilter === 'published' ? 'selected' : '' ?>>Published</option>
                    <option value="draft" <?= $statusFilter === 'draft' ? 'selected' : '' ?>>Draft</option>
                </select>
                <select name="sort" onchange="this.form.submit()">
                    <option value="newest" <?= $sortBy === 'newest' ? 'selected' : '' ?>>Newest first</option>
                    <option value="oldest" <?= $sortBy === 'oldest' ? 'selected' : '' ?>>Oldest first</option>
                    <option value="title_az" <?= $sortBy === 'title_az' ? 'selected' : '' ?>>Title A–Z</option>
                    <option value="title_za" <?= $sortBy === 'title_za' ? 'selected' : '' ?>>Title Z–A</option>
                </select>
                <button type="submit" class="btn btn-sm">Apply</button>
                <?php if ($searchQ !== '' || $statusFilter !== 'all' || $sortBy !== 'newest'): ?>
                    <a href="admin.php?action=list" class="btn btn-secondary btn-sm">Reset</a>
                <?php endif; ?>
            </form>

            <div class="card">
                <table>
                    <tr>
                        <th>Image</th><th>Title</th><th>Slug</th><th>Status</th><th>Date</th><th>Actions</th>
                    </tr>
                    <?php if (empty($posts)): ?>
                        <tr><td colspan="6" class="empty">
                            <?= $searchQ !== '' || $statusFilter !== 'all' ? 'No posts match your search/filter.' : 'No posts yet. Click "+ New Post" to write your first blog.' ?>
                        </td></tr>
                    <?php else: foreach ($posts as $p): ?>
                        <tr>
                            <td>
                                <?php if ($p['featured_image']): ?>
                                    <img class="thumb" src="<?= UPLOAD_URL . e($p['featured_image']) ?>">
                                <?php else: ?>
                                    <div class="thumb"></div>
                                <?php endif; ?>
                            </td>
                            <td><?= e($p['title']) ?></td>
                            <td><?= e($p['slug']) ?></td>
                            <td>
                                <span class="badge badge-<?= $p['status'] ?>"><?= e(ucfirst($p['status'])) ?></span>
                            </td>
                            <td><?= e(date('d M Y', strtotime($p['created_at']))) ?></td>
                            <td>
                                <a class="btn btn-sm" href="admin.php?action=form&id=<?= $p['id'] ?>">Edit</a>
                                <a class="btn btn-sm btn-danger" href="admin.php?action=delete&id=<?= $p['id'] ?>"
                                   onclick="return confirm('Delete this post permanently?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </table>
            </div>

        <?php elseif ($action === 'form'): ?>

            <div class="autofill-bar">
                <div class="txt">
                    ⚡ <b>Paste your blog</b> into the editor below, then click Auto-fill — title, slug, excerpt, meta tags and keywords get generated automatically. You can still edit any field afterwards.
                </div>
                <div class="actions">
                    <label class="chk"><input type="checkbox" id="overwriteAll"> Overwrite filled fields</label>
                    <button type="button" class="btn btn-sm" id="autofillBtn">⚡ Auto-fill fields</button>
                </div>
            </div>

            <div class="row3" style="align-items:flex-start;">
                <div style="flex:2;">

                    <div class="card">
                        <form method="post" action="admin.php?action=save" enctype="multipart/form-data" id="postForm">
                            <input type="hidden" name="id" value="<?= (int)$post['id'] ?>">

                            <label>Title *</label>
                            <input type="text" name="title" id="title" value="<?= e($post['title']) ?>" required>

                            <label>Slug (URL) <span class="opt">leave blank to auto-generate from title</span></label>
                            <input type="text" name="slug" id="slug" value="<?= e($post['slug']) ?>" placeholder="my-blog-post-url">
                            <div class="hint">Final URL: yourdomain.com/blog.php?slug=<span id="slugPreview"><?= e($post['slug'] ?: 'your-slug') ?></span></div>

                            <label>Excerpt <span class="opt">short summary shown on blog listing</span></label>
                            <textarea name="excerpt" id="excerpt" rows="2"><?= e($post['excerpt']) ?></textarea>

                            <label>Featured Image</label>
                            <input type="file" name="featured_image" accept="image/*">
                            <div class="hint">JPG, PNG, GIF or WEBP. Max 2 MB.</div>
                            <?php if ($post['featured_image']): ?>
                                <img class="current-img" src="<?= UPLOAD_URL . e($post['featured_image']) ?>">
                                <label style="display:inline-flex; align-items:center; gap:6px; font-weight:400; margin-top:8px;">
                                    <input type="checkbox" name="remove_image" style="width:auto;"> Remove current image
                                </label>
                            <?php endif; ?>

                            <label>Image Alt Text <span class="opt">helps image search ranking</span></label>
                            <input type="text" name="image_alt_text" id="image_alt_text" value="<?= e($post['image_alt_text']) ?>" placeholder="Describe the featured image">

                            <label>Content *</label>
                            <div id="editor"><?= $post['content'] ?></div>
                            <textarea name="content" id="content" style="display:none;"></textarea>
                            <div class="meta-row">
                                <span>Words: <b id="wordCount">0</b></span>
                                <span>Reading time: <b id="readingTime">0 min</b></span>
                            </div>

                            <div class="row2">
                                <div>
                                    <label>Meta Title (SEO)</label>
                                    <input type="text" name="meta_title" id="meta_title" value="<?= e($post['meta_title']) ?>">
                                    <div class="counter" id="metaTitleCounter">0 / 60</div>
                                </div>
                                <div>
                                    <label>Status</label>
                                    <select name="status">
                                        <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Draft</option>
                                        <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Published</option>
                                    </select>
                                </div>
                            </div>

                            <label>Meta Description (SEO)</label>
                            <textarea name="meta_description" id="meta_description" rows="2"><?= e($post['meta_description']) ?></textarea>
                            <div class="counter" id="metaDescCounter">0 / 155</div>

                            <div class="row2">
                                <div>
                                    <label>Focus Keyword <span class="opt">main phrase to rank for</span></label>
                                    <input type="text" name="focus_keyword" id="focus_keyword" value="<?= e($post['focus_keyword']) ?>">
                                </div>
                                <div>
                                    <label>Meta Keywords <span class="opt">comma separated</span></label>
                                    <input type="text" name="meta_keywords" id="meta_keywords" value="<?= e($post['meta_keywords']) ?>">
                                </div>
                            </div>

                            <div class="row2">
                                <div>
                                    <label>Tags / Categories <span class="opt">comma separated</span></label>
                                    <input type="text" name="tags" id="tags" value="<?= e($post['tags']) ?>">
                                </div>
                                <div>
                                    <label>Canonical URL <span class="opt">optional</span></label>
                                    <input type="text" name="canonical_url" id="canonical_url" value="<?= e($post['canonical_url']) ?>" placeholder="https://yourdomain.com/blog/...">
                                </div>
                            </div>

                            <div style="margin-top:24px;">
                                <button type="submit" class="btn">Save Post</button>
                                <a href="admin.php?action=list" class="btn btn-secondary">Cancel</a>
                            </div>
                        </form>
                    </div>

                </div>

                <div style="flex:1; min-width:260px;">
                    <div class="card seo-panel">
                        <h3>SEO Checklist</h3>
                        <div class="seo-score">Score: <b id="seoScore">0</b>/6</div>
                        <div class="seo-check"><span class="dot fail" id="chk-title-len">✕</span><span class="label">Title length is 30–60 characters</span></div>
                        <div class="seo-check"><span class="dot fail" id="chk-desc-len">✕</span><span class="label">Meta description is 120–155 characters</span></div>
                        <div class="seo-check"><span class="dot fail" id="chk-kw-title">✕</span><span class="label">Focus keyword appears in title</span></div>
                        <div class="seo-check"><span class="dot fail" id="chk-kw-content">✕</span><span class="label">Focus keyword appears in content</span></div>
                        <div class="seo-check"><span class="dot fail" id="chk-alt">✕</span><span class="label">Image alt text is filled</span></div>
                        <div class="seo-check"><span class="dot fail" id="chk-length">✕</span><span class="label">Content is at least 300 words</span></div>
                    </div>
                </div>
            </div>

            <script>
                var quill = new Quill('#editor', { theme: 'snow' });

                var STOPWORDS = ['the','is','at','which','on','a','an','and','or','but','in','with','to','for',
                    'of','as','by','that','this','it','from','be','are','was','were','has','have','had','not',
                    'no','so','if','than','then','you','your','we','our','they','their','he','she','his','her',
                    'its','i','my','me','will','would','can','could','should','do','does','did','been','being',
                    'also','more','most','such','into','about','over','after','before','up','down','out','just',
                    'only','very','when','what','who','how','there','here','all','some','any','each','other'];
                var STOPSET = {};
                STOPWORDS.forEach(function (w) { STOPSET[w] = true; });

                // ---------- live slug preview ----------
                var titleInput = document.getElementById('title');
                var slugInput = document.getElementById('slug');
                var slugPreview = document.getElementById('slugPreview');
                function slugify(text) {
                    return text.toLowerCase().trim()
                        .replace(/[^a-z0-9]+/g, '-')
                        .replace(/^-+|-+$/g, '') || 'your-slug';
                }
                titleInput.addEventListener('input', function () {
                    if (!slugInput.dataset.userEdited) {
                        slugPreview.textContent = slugify(titleInput.value);
                    }
                    runSeoChecks();
                });
                slugInput.addEventListener('input', function () {
                    slugInput.dataset.userEdited = 'true';
                    slugPreview.textContent = slugify(slugInput.value);
                });

                // ---------- counters ----------
                function setCounter(el, len, max) {
                    el.textContent = len + ' / ' + max;
                    el.className = 'counter ' + (len > 0 && len <= max ? 'ok' : 'warn');
                }
                var metaTitleEl = document.getElementById('meta_title');
                var metaDescEl = document.getElementById('meta_description');
                metaTitleEl.addEventListener('input', function () {
                    setCounter(document.getElementById('metaTitleCounter'), metaTitleEl.value.length, 60);
                    runSeoChecks();
                });
                metaDescEl.addEventListener('input', function () {
                    setCounter(document.getElementById('metaDescCounter'), metaDescEl.value.length, 155);
                    runSeoChecks();
                });
                setCounter(document.getElementById('metaTitleCounter'), metaTitleEl.value.length, 60);
                setCounter(document.getElementById('metaDescCounter'), metaDescEl.value.length, 155);

                document.getElementById('focus_keyword').addEventListener('input', runSeoChecks);
                document.getElementById('image_alt_text').addEventListener('input', runSeoChecks);

                // ---------- word count / reading time ----------
                function updateWordStats() {
                    var text = quill.getText().trim();
                    var words = text.length ? (text.match(/[a-z0-9']+/gi) || []) : [];
                    document.getElementById('wordCount').textContent = words.length;
                    document.getElementById('readingTime').textContent = Math.max(1, Math.ceil(words.length / 200)) + ' min';
                    return words;
                }
                quill.on('text-change', function () {
                    updateWordStats();
                    runSeoChecks();
                });
                updateWordStats();

                // ---------- SEO checklist ----------
                function setCheck(id, pass) {
                    var el = document.getElementById(id);
                    el.className = 'dot ' + (pass ? 'pass' : 'fail');
                    el.textContent = pass ? '✓' : '✕';
                    return pass ? 1 : 0;
                }
                function runSeoChecks() {
                    var titleLen = titleInput.value.trim().length;
                    var descLen = metaDescEl.value.trim().length;
                    var kw = document.getElementById('focus_keyword').value.trim().toLowerCase();
                    var content = quill.getText().toLowerCase();
                    var wordCount = (quill.getText().trim().match(/[a-z0-9']+/gi) || []).length;
                    var altFilled = document.getElementById('image_alt_text').value.trim().length > 0;

                    var score = 0;
                    score += setCheck('chk-title-len', titleLen >= 30 && titleLen <= 60);
                    score += setCheck('chk-desc-len', descLen >= 120 && descLen <= 155);
                    score += setCheck('chk-kw-title', kw !== '' && titleInput.value.toLowerCase().indexOf(kw) !== -1);
                    score += setCheck('chk-kw-content', kw !== '' && content.indexOf(kw) !== -1);
                    score += setCheck('chk-alt', altFilled);
                    score += setCheck('chk-length', wordCount >= 300);

                    document.getElementById('seoScore').textContent = score;
                }
                runSeoChecks();

                // ---------- auto-fill engine ----------
                function truncateAtWord(str, max) {
                    if (str.length <= max) return str;
                    var cut = str.slice(0, max);
                    var lastSpace = cut.lastIndexOf(' ');
                    if (lastSpace > 0) cut = cut.slice(0, lastSpace);
                    return cut.trim() + '…';
                }

                function setField(id, value, overwrite) {
                    var el = document.getElementById(id);
                    if (!el || !value) return;
                    if (overwrite || !el.value.trim()) {
                        el.value = value;
                        el.dispatchEvent(new Event('input'));
                    }
                }

                document.getElementById('autofillBtn').addEventListener('click', function () {
                    var overwrite = document.getElementById('overwriteAll').checked;
                    var plainText = quill.getText().trim();
                    if (!plainText) {
                        alert('Paste or write your blog content into the editor first.');
                        return;
                    }

                    var words = updateWordStats();

                    // frequency map for keyword suggestions
                    var freq = {};
                    words.forEach(function (w) {
                        w = w.toLowerCase();
                        if (w.length < 4 || STOPSET[w]) return;
                        freq[w] = (freq[w] || 0) + 1;
                    });
                    var sortedWords = Object.keys(freq).sort(function (a, b) { return freq[b] - freq[a]; });
                    var focusKeyword = sortedWords[0] || '';
                    var keywordList = sortedWords.slice(0, 5).join(', ');

                    // title guess: first line of pasted content
                    var firstLine = plainText.split('\n')[0].trim();
                    var titleGuess = (firstLine.length >= 5 && firstLine.length <= 90)
                        ? firstLine
                        : truncateAtWord(plainText, 70);

                    // excerpt: first ~30 words
                    var excerptGuess = truncateAtWord(words.slice(0, 35).join(' '), 200);

                    // meta title / description
                    var metaTitleGuess = truncateAtWord(titleGuess, 60);
                    var metaDescGuess = truncateAtWord(plainText.replace(/\s+/g, ' '), 155);

                    setField('title', titleGuess, overwrite);
                    setField('excerpt', excerptGuess, overwrite);
                    setField('meta_title', metaTitleGuess, overwrite);
                    setField('meta_description', metaDescGuess, overwrite);
                    setField('focus_keyword', focusKeyword, overwrite);
                    setField('meta_keywords', keywordList, overwrite);
                    setField('tags', keywordList, overwrite);
                    setField('image_alt_text', titleGuess, overwrite);

                    if (!slugInput.dataset.userEdited || overwrite) {
                        slugInput.value = slugify(titleGuess);
                        slugPreview.textContent = slugInput.value;
                    }

                    runSeoChecks();
                });

                // push editor HTML into the hidden textarea before submit
                document.getElementById('postForm').addEventListener('submit', function () {
                    document.getElementById('content').value = quill.root.innerHTML;
                });
            </script>

        <?php endif; ?>

        </div>
    </div>
</div>

<?php include $_SERVER['DOCUMENT_ROOT'] . '/footer.php'; ?>
</body>
</html>

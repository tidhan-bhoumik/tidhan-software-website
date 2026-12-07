<?php
// =========================================================
// Shared helper functions
// =========================================================

function require_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

// Turn "My First Blog Post!" into "my-first-blog-post"
function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    if ($text === '') {
        $text = 'post-' . time();
    }
    return $text;
}

// Make sure the slug is unique in blog_posts (ignoring $ignore_id when editing)
function unique_slug(mysqli $conn, $slug, $ignore_id = 0) {
    $base = $slug;
    $i = 1;
    while (true) {
        $stmt = $conn->prepare("SELECT id FROM blog_posts WHERE slug = ? AND id != ? LIMIT 1");
        $stmt->bind_param('si', $slug, $ignore_id);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows === 0) {
            $stmt->close();
            return $slug;
        }
        $stmt->close();
        $i++;
        $slug = $base . '-' . $i;
    }
}

// Handles the featured image upload. Returns filename on success,
// null if no file was uploaded, or throws Exception on error.
function handle_image_upload($fieldName = 'featured_image') {
    if (empty($_FILES[$fieldName]['name'])) {
        return null; // no file selected
    }

    $file = $_FILES[$fieldName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Image upload failed (error code ' . $file['error'] . ').');
    }

    if ($file['size'] > MAX_UPLOAD_SIZE) {
        throw new Exception('Image is too large. Max size is 2 MB.');
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/gif'  => 'gif',
        'image/webp' => 'webp',
    ];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!isset($allowed[$mime])) {
        throw new Exception('Only JPG, PNG, GIF, or WEBP images are allowed.');
    }

    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $ext = $allowed[$mime];
    $filename = uniqid('img_', true) . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new Exception('Could not save the uploaded image.');
    }

    return $filename;
}

function e($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}
<?php
require 'config.php';

if (session_status() === PHP_SESSION_NONE) session_start();

// already logged in? go straight to admin
if (!empty($_SESSION['admin_id'])) {
    header('Location: admin.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Please enter both username and password.';
    } else {
        $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($admin && password_verify($password, $admin['password'])) {
            // regenerate session id on login to prevent session fixation
            session_regenerate_id(true);
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_username'] = $admin['username'];

            $redirect = $_GET['redirect'] ?? 'admin.php';
            // only allow local redirects, never off-site
            if (!preg_match('/^[a-zA-Z0-9_\-\.\/\?=&]+$/', $redirect)) {
                $redirect = 'admin.php';
            }
            header('Location: ' . $redirect);
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Login — Blog Admin</title>
<style>
    :root { --blue: #1857F7; --blue-dark: #123fc0; --blue-darker: #0e2f8f; }
    * { box-sizing: border-box; }
    body {
        font-family: 'Segoe UI', Arial, sans-serif; margin: 0; min-height: 100vh;
        display: flex; align-items: center; justify-content: center;
        background: linear-gradient(135deg, var(--blue) 0%, var(--blue-darker) 100%);
    }
    .login-card {
        background: #fff; width: 100%; max-width: 380px; border-radius: 12px;
        padding: 36px 32px; box-shadow: 0 10px 40px rgba(0,0,0,0.2);
    }
    .login-card .brand {
        text-align: center; margin-bottom: 24px;
    }
    .login-card .brand .emoji { font-size: 34px; }
    .login-card .brand h1 { font-size: 19px; margin: 8px 0 2px; color: #222; }
    .login-card .brand p { font-size: 13px; color: #888; margin: 0; }
    label { display: block; font-size: 13px; font-weight: 600; color: #333; margin: 16px 0 6px; }
    input[type=text], input[type=password] {
        width: 100%; padding: 11px 12px; border: 1px solid #ddd; border-radius: 6px;
        font-size: 14px; font-family: inherit;
    }
    input[type=text]:focus, input[type=password]:focus { outline: none; border-color: var(--blue); }
    .btn {
        width: 100%; margin-top: 22px; background: var(--blue); color: #fff; border: none;
        padding: 12px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer;
    }
    .btn:hover { background: var(--blue-dark); }
    .error {
        background: #fdecea; color: #b3261e; padding: 10px 14px; border-radius: 6px;
        font-size: 13px; margin-top: 16px;
    }
</style>
</head>
<body>
    <div class="login-card">
        <div class="brand">
            <div class="emoji">📝</div>
            <h1>Blog Admin</h1>
            <p>Sign in to manage your content</p>
        </div>
        <form method="post" action="login.php<?= isset($_GET['redirect']) ? '?redirect=' . urlencode($_GET['redirect']) : '' ?>">
            <label>Username</label>
            <input type="text" name="username" required autofocus value="<?= isset($username) ? htmlspecialchars($username) : '' ?>">

            <label>Password</label>
            <input type="password" name="password" required>

            <button type="submit" class="btn">Sign In</button>

            <?php if ($error): ?>
                <div class="error"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
        </form>
    </div>
</body>
</html>

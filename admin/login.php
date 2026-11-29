<?php
require_once __DIR__ . '/../config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hash = ADMIN_PASSWORD_HASH;
    if ($hash !== '' && password_verify((string)($_POST['password'] ?? ''), $hash)) {
        session_regenerate_id(true); $_SESSION['is_admin'] = true;
        header('Location: index.php'); exit;
    }
    $error = 'Login failed. Check the password and ADMIN_PASSWORD_HASH setup.';
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Admin Login</title><link rel="stylesheet" href="../assets/style.css"></head>
<body class="upload-page"><main class="shell narrow"><nav class="topbar"><a class="brand" href="../index.php">✦ Guest Moments</a></nav>
<section class="panel"><span class="eyebrow">PRIVATE AREA</span><h1>Admin login</h1>
<?php if ($error): ?><p class="error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<form method="post"><label>Admin password</label><input type="password" name="password" required><button class="button">Sign in →</button></form>
<p class="muted small">Set ADMIN_PASSWORD_HASH in your server environment before using the admin area.</p></section></main></body></html>

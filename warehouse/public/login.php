<?php
session_start();
require_once dirname(__DIR__) . '/lib/utils.php';
require_once dirname(__DIR__) . '/lib/auth.php';

if (auth_user()) {
    redirect('/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string)($_POST['username'] ?? ''));
    $password = (string)($_POST['password'] ?? '');
    if ($username === '' || $password === '') {
        $error = 'Please enter username and password';
    } else {
        if (auth_login($username, $password)) {
            redirect('/index.php');
        } else {
            $error = 'Invalid username or password. If this is a new server, open Setup to create the default accounts.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Login - Warehouse Management System</title>
	<link rel="stylesheet" href="<?= e(base_url('/styles.css')) ?>">
</head>
<body>
<div class="container auth-page">
	<div class="auth-top-bar">
		<a class="header-manual-btn" href="<?= e(base_url('/index.php?page=manual')) ?>">User Manual</a>
	</div>
	<h2>Login</h2>
	<?php if ($error): ?>
		<div class="alert"><?= e($error) ?></div>
	<?php endif; ?>
	<form method="post" class="form">
		<label>Username
			<input type="text" name="username" required value="<?= e($_POST['username'] ?? 'admin') ?>">
		</label>
		<label>Password
			<input type="password" name="password" required value="<?= e($_POST['password'] ?? 'admin123') ?>">
		</label>
		<button type="submit">Login</button>
	</form>
	<p class="muted">Default accounts: admin/admin123, user/user123</p>
	<p class="muted"><a href="<?= e(base_url('/setup.php')) ?>">First-time Setup / Repair accounts</a></p>
</div>
<footer class="site-footer">
	<p>Copyright &copy; 2026 Eng Choon Hao. All Rights Reserved.</p>
</footer>
</body>
</html>


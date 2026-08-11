<?php
session_start();
require_once dirname(__DIR__) . '/lib/utils.php';
require_once dirname(__DIR__) . '/lib/bootstrap.php';
require_once dirname(__DIR__) . '/db/connection.php';

$done = false;
$error = '';
$notes = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = get_db();
        ensure_schema($pdo);
        $userResult = ensure_default_users($pdo, true);
        $addedItems = ensure_sample_items($pdo);

        foreach ($userResult['created'] as $name) {
            $notes[] = "Created account: {$name}";
        }
        foreach ($userResult['reset'] as $name) {
            $notes[] = "Reset password for: {$name}";
        }
        if ($addedItems > 0) {
            $notes[] = "Created {$addedItems} sample items";
        }
        if (!$notes) {
            $notes[] = 'Default accounts are ready.';
        }
        $notes[] = 'Login with admin / admin123 or user / user123.';
        $done = true;
    } catch (Throwable $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Setup - Warehouse Management System</title>
	<link rel="stylesheet" href="<?= e(base_url('/styles.css')) ?>">
</head>
<body>
<div class="container auth-page">
	<h2>First-time Setup</h2>
	<p>Use this page after uploading the project to cPanel. It creates the tables and the default login accounts.</p>

	<?php if ($error): ?>
		<div class="alert"><?= e($error) ?></div>
		<p>On cPanel, create a MySQL database first, then copy <code>config.local.php.example</code> to <code>config.local.php</code> and fill in the database name, username, and password.</p>
	<?php endif; ?>

	<?php if ($done): ?>
		<div class="alert" style="background:linear-gradient(135deg, rgba(220,252,231,0.9) 0%, rgba(187,247,208,0.9) 100%);color:#166534;border-left-color:#22c55e;">
			<?php foreach ($notes as $note): ?>
				<div><?= e($note) ?></div>
			<?php endforeach; ?>
		</div>
		<p><a class="btn ok" href="<?= e(base_url('/login.php')) ?>">Go to Login</a></p>
	<?php else: ?>
		<form method="post" class="form">
			<p class="muted">This will create missing tables and reset the default accounts:</p>
			<ul>
				<li><strong>admin</strong> / admin123</li>
				<li><strong>user</strong> / user123</li>
			</ul>
			<button type="submit">Create / Repair Default Accounts</button>
		</form>
		<p><a href="<?= e(base_url('/login.php')) ?>">Back to Login</a></p>
	<?php endif; ?>
</div>
<footer class="site-footer">
	<p>Copyright &copy; 2026 Eng Choon Hao. All Rights Reserved.</p>
</footer>
</body>
</html>

<?php
require_once dirname(__DIR__) . '/lib/auth.php';
$user = auth_user();
?>
<nav class="nav">
	<ul>
		<?php if ($user): ?>
			<li><a href="<?= e(base_url('/index.php?page=items')) ?>">Items</a></li>
			<li><a href="<?= e(base_url('/index.php?page=reports')) ?>">Reports</a></li>
			<?php if (auth_is_admin()): ?>
				<li><a href="<?= e(base_url('/index.php?page=dashboard')) ?>">Dashboard</a></li>
			<?php endif; ?>
			<li><a class="nav-manual" href="<?= e(base_url('/index.php?page=manual')) ?>">User Manual</a></li>
			<li class="right"><a href="<?= e(base_url('/logout.php')) ?>">Logout (<?= e($user['username']) ?>)</a></li>
		<?php else: ?>
			<li><a class="nav-manual" href="<?= e(base_url('/index.php?page=manual')) ?>">User Manual</a></li>
			<li class="right"><a href="<?= e(base_url('/login.php')) ?>">Login</a></li>
		<?php endif; ?>
	</ul>
</nav>


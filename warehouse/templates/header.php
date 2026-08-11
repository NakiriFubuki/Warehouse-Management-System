<?php
require_once dirname(__DIR__) . '/lib/utils.php';
$title = $title ?? 'Warehouse Management System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= e($title) ?></title>
	<link rel="stylesheet" href="<?= e(base_url('/styles.css')) ?>">
</head>
<body>
<div class="container">
	<header class="site-header">
		<h1>Warehouse Management System</h1>
		<a class="header-manual-btn" href="<?= e(base_url('/index.php?page=manual')) ?>">User Manual</a>
	</header>
	<?php include __DIR__ . '/nav.php'; ?>
	<main class="content">


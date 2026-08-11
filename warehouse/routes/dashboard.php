<?php
require_once dirname(__DIR__) . '/db/connection.php';
require_once dirname(__DIR__) . '/lib/utils.php';

$pdo = get_db();

// Total items
$total = (int)$pdo->query('SELECT COUNT(*) FROM items')->fetchColumn();

// Low stock items (quantity < 10)
$lowStockStmt = $pdo->query('SELECT id, item_code, item_name, quantity, reorder_level FROM items WHERE quantity < 10 ORDER BY quantity ASC LIMIT 50');
$lowStocks = $lowStockStmt->fetchAll();
?>
<h2>Dashboard</h2>
<div class="row">
	<div class="col">
		<div class="card">
			<h3>Total Items</h3>
			<p style="font-size:28px;margin:8px 0;"><?= e((string)$total) ?></p>
		</div>
	</div>
	<div class="col">
		<div class="card">
			<h3>Low Stock (&lt; 10)</h3>
			<?php if (!$lowStocks): ?>
				<p class="muted">No low stock items</p>
			<?php else: ?>
				<table>
					<thead><tr><th>Code</th><th>Name</th><th>Quantity</th><th>Actions</th></tr></thead>
					<tbody>
					<?php foreach ($lowStocks as $row): ?>
						<tr>
							<td><?= e($row['item_code']) ?></td>
							<td><?= e($row['item_name']) ?></td>
							<td><span class="badge low"><?= e((string)$row['quantity']) ?></span></td>
							<td>
								<a class="btn ok" href="<?= e(base_url('/index.php?page=movements&action=add&item_id=' . (int)$row['id'])) ?>">Stock In</a>
								<a class="btn secondary" href="<?= e(base_url('/index.php?page=items&action=edit&id=' . (int)$row['id'])) ?>">Edit</a>
							</td>
						</tr>
					<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		</div>
	</div>
</div>


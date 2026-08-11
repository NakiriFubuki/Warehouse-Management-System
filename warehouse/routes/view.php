<?php
require_once dirname(__DIR__) . '/db/connection.php';
require_once dirname(__DIR__) . '/lib/utils.php';
require_once dirname(__DIR__) . '/lib/auth.php';

$pdo = get_db();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT * FROM items WHERE id = ?');
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) {
    echo '<p>Item not found</p>';
    return;
}

$stmtMov = $pdo->prepare('SELECT * FROM stock_movements WHERE item_id = ? ORDER BY date DESC, id DESC LIMIT 100');
$stmtMov->execute([$id]);
$movs = $stmtMov->fetchAll();

?>
<div class="row" style="align-items:center;justify-content:space-between">
    <h2>Item Details</h2>
    <a class="btn secondary" href="<?= e(base_url('/index.php?page=items')) ?>">Back to List</a>
</div>
<div class="row">
    <div class="col">
        <table>
            <tbody>
            <tr><th>Code</th><td><?= e($item['item_code']) ?></td></tr>
            <tr><th>Name</th><td><?= e($item['item_name']) ?></td></tr>
            <tr><th>Category</th><td><?= e($item['category']) ?></td></tr>
            <tr><th>Location</th><td><?= e($item['location']) ?></td></tr>
            <tr><th>Quantity</th><td><?= e((string)$item['quantity']) ?> <?= e($item['unit']) ?></td></tr>
            <tr><th>Reorder Level</th><td><?= e((string)$item['reorder_level']) ?></td></tr>
            </tbody>
        </table>
        <?php if (auth_is_admin()): ?>
            <div class="actions" style="margin-top:10px">
                <a class="btn ok" href="<?= e(base_url('/index.php?page=movements&action=add&item_id=' . (int)$item['id'])) ?>">Stock In/Out</a>
                <a class="btn secondary" href="<?= e(base_url('/index.php?page=items&action=edit&id=' . (int)$item['id'])) ?>">Edit</a>
            </div>
        <?php endif; ?>
    </div>
</div>
<h3>Recent Movements</h3>
<table>
    <thead><tr><th>Date</th><th>Type</th><th>Quantity</th><th>Note</th></tr></thead>
    <tbody>
    <?php foreach ($movs as $m): ?>
        <tr>
            <td><?= e($m['date']) ?></td>
            <td><?= e($m['movement_type']) ?></td>
            <td><?= e((string)$m['quantity']) ?></td>
            <td><?= e($m['reference_note']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


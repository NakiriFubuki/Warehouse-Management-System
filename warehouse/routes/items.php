<?php
require_once dirname(__DIR__) . '/db/connection.php';
require_once dirname(__DIR__) . '/lib/utils.php';
require_once dirname(__DIR__) . '/lib/auth.php';

$pdo = get_db();
$action = $_GET['action'] ?? 'list';

if ($action === 'add') {
    require_admin();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $itemCode = trim((string)$_POST['item_code'] ?? '');
        $itemName = trim((string)$_POST['item_name'] ?? '');
        $category = trim((string)$_POST['category'] ?? '');
        $location = trim((string)$_POST['location'] ?? '');
        $quantity = (int)($_POST['quantity'] ?? 0);
        $unit = trim((string)$_POST['unit'] ?? '');
        $reorder = (int)($_POST['reorder_level'] ?? 10);
        $error = '';
        if ($itemCode === '' || $itemName === '' || $unit === '') {
            $error = 'Please fill in required fields (code, name, unit)';
        }
        if ($error === '') {
            try {
                $stmt = $pdo->prepare('INSERT INTO items (item_code, item_name, category, location, quantity, unit, reorder_level) VALUES (?, ?, ?, ?, ?, ?, ?)');
                $stmt->execute([$itemCode, $itemName, $category, $location, $quantity, $unit, $reorder]);
                redirect('/index.php?page=items');
            } catch (Throwable $e) {
                $error = 'Save failed: ' . $e->getMessage();
            }
        }
    }
    ?>
    <h2>Add Item</h2>
    <?php if (!empty($error)): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form">
        <div class="row">
            <label class="col">Code*<input type="text" name="item_code" required></label>
            <label class="col">Name*<input type="text" name="item_name" required></label>
        </div>
        <div class="row">
            <label class="col">Category<input type="text" name="category"></label>
            <label class="col">Location<input type="text" name="location"></label>
        </div>
        <div class="row">
            <label class="col">Quantity<input type="number" name="quantity" value="0" min="0"></label>
            <label class="col">Unit*<input type="text" name="unit" required></label>
            <label class="col">Reorder Level<input type="number" name="reorder_level" value="10" min="0"></label>
        </div>
        <div class="actions">
            <button type="submit">Save</button>
            <a class="btn secondary" href="<?= e(base_url('/index.php?page=items')) ?>">Cancel</a>
        </div>
    </form>
    <?php
    return;
}

if ($action === 'edit') {
    require_admin();
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT * FROM items WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        echo '<p>Item not found</p>';
        return;
    }
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $itemCode = trim((string)$_POST['item_code'] ?? '');
        $itemName = trim((string)$_POST['item_name'] ?? '');
        $category = trim((string)$_POST['category'] ?? '');
        $location = trim((string)$_POST['location'] ?? '');
        $quantity = (int)($_POST['quantity'] ?? 0);
        $unit = trim((string)$_POST['unit'] ?? '');
        $reorder = (int)($_POST['reorder_level'] ?? 10);
        if ($itemCode === '' || $itemName === '' || $unit === '') {
            $error = 'Please fill in required fields (code, name, unit)';
        } else {
            try {
                $stmtU = $pdo->prepare('UPDATE items SET item_code=?, item_name=?, category=?, location=?, quantity=?, unit=?, reorder_level=? WHERE id=?');
                $stmtU->execute([$itemCode, $itemName, $category, $location, $quantity, $unit, $reorder, $id]);
                redirect('/index.php?page=items');
            } catch (Throwable $e) {
                $error = 'Update failed: ' . $e->getMessage();
            }
        }
        $item = array_merge($item, [
            'item_code' => $itemCode,
            'item_name' => $itemName,
            'category' => $category,
            'location' => $location,
            'quantity' => $quantity,
            'unit' => $unit,
            'reorder_level' => $reorder,
        ]);
    }
    ?>
    <h2>Edit Item</h2>
    <?php if (!empty($error)): ?><div class="alert"><?= e($error) ?></div><?php endif; ?>
    <form method="post" class="form">
        <div class="row">
            <label class="col">Code*<input type="text" name="item_code" required value="<?= e($item['item_code']) ?>"></label>
            <label class="col">Name*<input type="text" name="item_name" required value="<?= e($item['item_name']) ?>"></label>
        </div>
        <div class="row">
            <label class="col">Category<input type="text" name="category" value="<?= e($item['category']) ?>"></label>
            <label class="col">Location<input type="text" name="location" value="<?= e($item['location']) ?>"></label>
        </div>
        <div class="row">
            <label class="col">Quantity<input type="number" name="quantity" min="0" value="<?= e((string)$item['quantity']) ?>"></label>
            <label class="col">Unit*<input type="text" name="unit" required value="<?= e($item['unit']) ?>"></label>
            <label class="col">Reorder Level<input type="number" name="reorder_level" min="0" value="<?= e((string)$item['reorder_level']) ?>"></label>
        </div>
        <div class="actions">
            <button type="submit">Save</button>
            <a class="btn secondary" href="<?= e(base_url('/index.php?page=items')) ?>">Cancel</a>
        </div>
    </form>
    <?php
    return;
}

if ($action === 'delete') {
    require_admin();
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT id, item_code, item_name FROM items WHERE id = ?');
    $stmt->execute([$id]);
    $item = $stmt->fetch();
    if (!$item) {
        echo '<p>Item not found</p>';
        return;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $pdo->prepare('DELETE FROM items WHERE id = ?')->execute([$id]);
        redirect('/index.php?page=items');
    }
    ?>
    <h2>Delete Item</h2>
    <p>Confirm delete item: <?= e($item['item_code']) ?> - <?= e($item['item_name']) ?>? This action cannot be undone.</p>
    <form method="post" class="actions">
        <button class="btn danger" type="submit">Confirm Delete</button>
        <a class="btn secondary" href="<?= e(base_url('/index.php?page=items')) ?>">Cancel</a>
    </form>
    <?php
    return;
}

// List with search
$q_name = trim((string)($_GET['name'] ?? ''));
$q_code = trim((string)($_GET['code'] ?? ''));
$q_cat  = trim((string)($_GET['category'] ?? ''));
$where = [];
$params = [];
if ($q_name !== '') { $where[] = 'item_name LIKE ?'; $params[] = '%' . $q_name . '%'; }
if ($q_code !== '') { $where[] = 'item_code LIKE ?'; $params[] = '%' . $q_code . '%'; }
if ($q_cat  !== '') { $where[] = 'category LIKE ?';  $params[] = '%' . $q_cat  . '%'; }
$sql = 'SELECT * FROM items';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY item_code ASC LIMIT 200';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll();
?>
<div class="row" style="align-items:center;justify-content:space-between">
    <h2>Item List</h2>
    <?php if (auth_is_admin()): ?>
        <a class="btn" href="<?= e(base_url('/index.php?page=items&action=add')) ?>">Add Item</a>
    <?php endif; ?>
</div>
<form class="search-bar" method="get" action="<?= e(base_url('/index.php')) ?>">
    <input type="hidden" name="page" value="items">
    <input type="text" name="name" placeholder="Name" value="<?= e($q_name) ?>">
    <input type="text" name="code" placeholder="Code" value="<?= e($q_code) ?>">
    <input type="text" name="category" placeholder="Category" value="<?= e($q_cat) ?>">
    <button type="submit" class="btn secondary">Search</button>
</form>
<table>
    <thead>
    <tr>
        <th>Code</th>
        <th>Name</th>
        <th>Category</th>
        <th>Location</th>
        <th>Quantity</th>
        <th>Unit</th>
        <th>Reorder Level</th>
        <th>Actions</th>
    </tr>
    </thead>
    <tbody>
    <?php foreach ($items as $it): ?>
        <tr>
            <td><?= e($it['item_code']) ?></td>
            <td><a href="<?= e(base_url('/index.php?page=view&id=' . (int)$it['id'])) ?>"><?= e($it['item_name']) ?></a></td>
            <td><?= e($it['category']) ?></td>
            <td><?= e($it['location']) ?></td>
            <td><?= e((string)$it['quantity']) ?><?= $it['quantity'] < 10 ? ' <span class="badge low">Low</span>':'' ?></td>
            <td><?= e($it['unit']) ?></td>
            <td><?= e((string)$it['reorder_level']) ?></td>
            <td class="actions">
                <a class="btn secondary" href="<?= e(base_url('/index.php?page=view&id=' . (int)$it['id'])) ?>">Details</a>
                <a class="btn" href="<?= e(base_url('/index.php?page=movements&action=list&item_id=' . (int)$it['id'])) ?>">History</a>
                <?php if (auth_is_admin()): ?>
                    <a class="btn ok" href="<?= e(base_url('/index.php?page=movements&action=add&item_id=' . (int)$it['id'])) ?>">Stock In/Out</a>
                    <a class="btn secondary" href="<?= e(base_url('/index.php?page=items&action=edit&id=' . (int)$it['id'])) ?>">Edit</a>
                    <a class="btn danger" href="<?= e(base_url('/index.php?page=items&action=delete&id=' . (int)$it['id'])) ?>">Delete</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>


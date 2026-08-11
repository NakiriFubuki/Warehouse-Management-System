<?php
// Seed script to create sample users and items
// Run via: http://localhost/new_warehousing/db/seed.php (remove after seeding in production)

require __DIR__ . '/connection.php';

try {
    $pdo = get_db();
    $pdo->beginTransaction();

    // Create admin and user if not exists
    $users = [
        ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
        ['username' => 'user',  'password' => 'user123',  'role' => 'user'],
    ];
    $stmtCheck = $pdo->prepare('SELECT id FROM users WHERE username = ?');
    $stmtInsert = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
    foreach ($users as $u) {
        $stmtCheck->execute([$u['username']]);
        if (!$stmtCheck->fetch()) {
            $hash = password_hash($u['password'], PASSWORD_DEFAULT);
            $stmtInsert->execute([$u['username'], $hash, $u['role']]);
        }
    }

    // Sample items
    $items = [
        ['item_code' => 'ITM-001', 'item_name' => 'Cardboard Box', 'category' => 'Packaging', 'location' => 'A1', 'quantity' => 50, 'unit' => 'box', 'reorder_level' => 10],
        ['item_code' => 'ITM-002', 'item_name' => 'Packing Tape', 'category' => 'Packaging', 'location' => 'A2', 'quantity' => 8,  'unit' => 'roll', 'reorder_level' => 10],
        ['item_code' => 'ITM-003', 'item_name' => 'Pallet', 'category' => 'Transport', 'location' => 'B1', 'quantity' => 20, 'unit' => 'pc', 'reorder_level' => 5],
    ];
    $stmtItemCheck = $pdo->prepare('SELECT id FROM items WHERE item_code = ?');
    $stmtItemInsert = $pdo->prepare('INSERT INTO items (item_code, item_name, category, location, quantity, unit, reorder_level) VALUES (?, ?, ?, ?, ?, ?, ?)');
    foreach ($items as $it) {
        $stmtItemCheck->execute([$it['item_code']]);
        if (!$stmtItemCheck->fetch()) {
            $stmtItemInsert->execute([
                $it['item_code'],
                $it['item_name'],
                $it['category'],
                $it['location'],
                $it['quantity'],
                $it['unit'],
                $it['reorder_level'],
            ]);
        }
    }

    $pdo->commit();
    echo "Seed completed";
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo "Seed failed: " . htmlspecialchars($e->getMessage());
}



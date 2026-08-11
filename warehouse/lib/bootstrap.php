<?php
// Create tables and default accounts so login works on a fresh cPanel database.

function default_accounts(): array {
    return [
        ['username' => 'admin', 'password' => 'admin123', 'role' => 'admin'],
        ['username' => 'user',  'password' => 'user123',  'role' => 'user'],
    ];
}

function ensure_schema(PDO $pdo): void {
    $pdo->exec("
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL
)");

    $pdo->exec("
CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_code VARCHAR(50) NOT NULL UNIQUE,
    item_name VARCHAR(100) NOT NULL,
    category VARCHAR(100),
    location VARCHAR(100),
    quantity INT NOT NULL DEFAULT 0,
    unit VARCHAR(20) NOT NULL,
    reorder_level INT NOT NULL DEFAULT 10,
    INDEX idx_items_name (item_name),
    INDEX idx_items_category (category)
)");

    $pdo->exec("
CREATE TABLE IF NOT EXISTS stock_movements (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id INT NOT NULL,
    movement_type ENUM('IN','OUT') NOT NULL,
    quantity INT NOT NULL,
    date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    reference_note VARCHAR(255),
    CONSTRAINT fk_mov_item FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE,
    INDEX idx_mov_item (item_id),
    INDEX idx_mov_type (movement_type),
    INDEX idx_mov_date (date)
)");
}

function ensure_default_users(PDO $pdo, bool $resetExisting = false): array {
    $created = [];
    $reset = [];

    $check = $pdo->prepare('SELECT id, password_hash FROM users WHERE username = ? LIMIT 1');
    $insert = $pdo->prepare('INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)');
    $update = $pdo->prepare('UPDATE users SET password_hash = ?, role = ? WHERE username = ?');

    foreach (default_accounts() as $account) {
        $check->execute([$account['username']]);
        $row = $check->fetch();
        $hash = password_hash($account['password'], PASSWORD_DEFAULT);

        if (!$row) {
            $insert->execute([$account['username'], $hash, $account['role']]);
            $created[] = $account['username'];
            continue;
        }

        if ($resetExisting) {
            $update->execute([$hash, $account['role'], $account['username']]);
            $reset[] = $account['username'];
        }
    }

    return ['created' => $created, 'reset' => $reset];
}

function ensure_sample_items(PDO $pdo): int {
    $exists = (int)$pdo->query('SELECT COUNT(*) FROM items')->fetchColumn();
    if ($exists > 0) {
        return 0;
    }

    $insert = $pdo->prepare('INSERT INTO items (item_code, item_name, category, location, quantity, unit, reorder_level) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $items = [
        ['ITM-001', 'Cardboard Box', 'Packaging', 'A1', 50, 'box', 10],
        ['ITM-002', 'Packing Tape', 'Packaging', 'A2', 8, 'roll', 10],
        ['ITM-003', 'Pallet', 'Transport', 'B1', 20, 'pc', 5],
    ];
    foreach ($items as $item) {
        $insert->execute($item);
    }
    return count($items);
}

function find_default_account(string $username): ?array {
    foreach (default_accounts() as $account) {
        if (strcasecmp($account['username'], $username) === 0) {
            return $account;
        }
    }
    return null;
}

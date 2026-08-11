-- Create database and tables for warehouse system

CREATE DATABASE IF NOT EXISTS warehouse_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE warehouse_db;

-- Users
CREATE TABLE IF NOT EXISTS users (
	id INT AUTO_INCREMENT PRIMARY KEY,
	username VARCHAR(50) NOT NULL UNIQUE,
	password_hash VARCHAR(255) NOT NULL,
	role ENUM('admin','user') NOT NULL
);

-- Items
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
);

-- Stock Movements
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
);



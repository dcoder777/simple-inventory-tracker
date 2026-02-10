CREATE DATABASE IF NOT EXISTS simple_inventory_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE simple_inventory_tracker;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('owner', 'staff') NOT NULL DEFAULT 'owner',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_name VARCHAR(180) NOT NULL,
    sku VARCHAR(80) NOT NULL UNIQUE,
    category VARCHAR(100) DEFAULT '',
    cost_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    selling_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    current_stock INT NOT NULL DEFAULT 0,
    low_stock_threshold INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_products_name (product_name),
    INDEX idx_products_category (category),
    INDEX idx_products_lowstock (current_stock, low_stock_threshold)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS stock_movements (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    product_id INT UNSIGNED NOT NULL,
    movement_type ENUM('in', 'out') NOT NULL,
    reason ENUM('purchase', 'return', 'sale', 'damage', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    note TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_stock_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    INDEX idx_movement_product_date (product_id, created_at),
    INDEX idx_movement_date (created_at),
    INDEX idx_movement_type (movement_type)
) ENGINE=InnoDB;

-- Default account: username admin / password admin1234 (change after first login)
INSERT INTO users (username, password_hash, role)
VALUES ('admin', '$2y$12$y.SFXB29XGSr4jXvDByKl.56UgK9n.AKfjUu1noEYdoafDSpSvT8e', 'owner')
ON DUPLICATE KEY UPDATE username = username;

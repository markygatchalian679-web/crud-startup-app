-- =========================================================
-- CRUD Startup App - Database Schema
-- Import this file via phpMyAdmin OR run:  mysql -u root -p < crud_startup_db.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS crud_startup_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE crud_startup_db;

-- ---------------------------------------------------------
-- Table: products
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    name                VARCHAR(120)   NOT NULL,
    category            VARCHAR(60)    NOT NULL,
    price               DECIMAL(10,2)  NOT NULL DEFAULT 0,
    stock               INT            NOT NULL DEFAULT 0,
    sold                INT            NOT NULL DEFAULT 0,
    description         VARCHAR(255)   DEFAULT NULL,
    low_stock_threshold INT            NOT NULL DEFAULT 5,
    created_at          TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    updated_at          TIMESTAMP      DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table: sales  (logs every "Sell Product" transaction)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS sales (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    product_id    INT           DEFAULT NULL,
    product_name  VARCHAR(120)  NOT NULL,
    quantity      INT           NOT NULL,
    price_each    DECIMAL(10,2) NOT NULL,
    total_amount  DECIMAL(10,2) NOT NULL,
    sold_at       TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Table: restocks  (logs every "Buy / Restock" transaction)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS restocks (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    product_id    INT           DEFAULT NULL,
    product_name  VARCHAR(120)  NOT NULL,
    quantity      INT           NOT NULL,
    cost_each     DECIMAL(10,2) NOT NULL DEFAULT 0,
    total_cost    DECIMAL(10,2) NOT NULL DEFAULT 0,
    restocked_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------
-- Sample data (matches the dashboard mockup)
-- ---------------------------------------------------------
INSERT INTO products (name, category, price, stock, sold, description) VALUES
('Gaming Headset',     'Electronics',  1500.00, 45, 3,  'Over-ear gaming headset'),
('Bluetooth Speaker',  'Electronics',  950.00,  12, 5,  'Portable Bluetooth speaker'),
('USB-C Cable',        'Accessories',  150.00,  50, 20, 'Durable USB-C charging cable'),
('Mechanical Keyboard','Accessories',  1250.00, 10, 7,  'RGB mechanical keyboard'),
('Wireless Mouse',     'Accessories',  450.00,  18, 12, 'Ergonomic wireless mouse');

INSERT INTO sales (product_id, product_name, quantity, price_each, total_amount, sold_at) VALUES
(1, 'Gaming Headset',      3,  1500.00, 4500.00,  NOW() - INTERVAL 5 DAY),
(2, 'Bluetooth Speaker',   5,  950.00,  4750.00,  NOW() - INTERVAL 4 DAY),
(3, 'USB-C Cable',         20, 150.00,  3000.00,  NOW() - INTERVAL 3 DAY),
(4, 'Mechanical Keyboard', 7,  1250.00, 8750.00,  NOW() - INTERVAL 2 DAY),
(5, 'Wireless Mouse',      12, 450.00,  5400.00,  NOW() - INTERVAL 1 DAY);

-- =========================================================
-- CRUD Startup App - Database Schema
-- Import this file via phpMyAdmin OR run:  mysql -u root -p < crud_startup_db.sql
-- =========================================================

CREATE DATABASE IF NOT EXISTS crud_startup_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE crud_startup_db;

-- ---------------------------------------------------------
-- Table: users
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(60)  NOT NULL UNIQUE,
    email       VARCHAR(120) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    full_name   VARCHAR(100) DEFAULT 'Admin User',
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Default Admin User (Username: admin | Password: admin123)
INSERT INTO users (username, email, password, full_name)
SELECT 'admin', 'admin@example.com', '$2y$10$yJfEg1tbAd/6VNcFWlNl9ueoKfPLuuD4WXAaJJXQhg8yanUiYuksG', 'System Admin'
WHERE NOT EXISTS (SELECT 1 FROM users WHERE username = 'admin');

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
-- Sample data for TY Computer and Laptop Shop
-- ---------------------------------------------------------
SET FOREIGN_KEY_CHECKS = 0;
TRUNCATE TABLE restocks;
TRUNCATE TABLE sales;
TRUNCATE TABLE products;
SET FOREIGN_KEY_CHECKS = 1;

INSERT INTO products (name, category, price, stock, sold, description) VALUES
('ASUS ROG Strix G16 Gaming Laptop', 'ASUS',    74990.00, 15, 4, 'Intel i7 13th Gen, 16GB DDR5, RTX 4060, 1TB SSD'),
('Acer Nitro V 15 Gaming Laptop',    'Acer',    42990.00, 22, 8, 'AMD Ryzen 5, 16GB RAM, RTX 3050, 512GB SSD'),
('Lenovo ThinkPad X1 Carbon',        'Lenovo',  89990.00,  8, 3, 'Intel Core Ultra 7, 32GB RAM, 1TB SSD, Carbon Fiber'),
('Apple MacBook Air M3 13-inch',     'Apple',   64990.00, 18, 6, 'Apple M3 Chip, 8-Core CPU, 8GB RAM, 256GB SSD'),
('Dell XPS 15 Touchscreen Laptop',   'Dell',    95490.00,  5, 2, 'Intel i9 13th Gen, 32GB RAM, RTX 4070, 3.5K OLED'),
('HP Pavilion 15 Notebook',          'HP',      38500.00, 25,10, 'Intel Core i5, 8GB RAM, 512GB NVMe SSD'),
('Samsung Odyssey G7 32" Curved',    'Samsung', 28990.00, 12, 5, '32-inch 240Hz 1ms QLED Curved Gaming Monitor'),
('Toshiba Dynabook Satellite Pro',   'Toshiba', 32000.00, 10, 4, 'Intel Core i5 11th Gen, 8GB RAM, 256GB SSD'),
('Sony VAIO High-Performance PC',    'Sony',    55000.00,  6, 2, 'Core i7 Desktop Workstation, 16GB RAM, 1TB SSD');

INSERT INTO sales (product_id, product_name, quantity, price_each, total_amount, sold_at) VALUES
(1, 'ASUS ROG Strix G16 Gaming Laptop', 4,  74990.00, 299960.00, NOW() - INTERVAL 5 DAY),
(2, 'Acer Nitro V 15 Gaming Laptop',    8,  42990.00, 343920.00, NOW() - INTERVAL 4 DAY),
(3, 'Lenovo ThinkPad X1 Carbon',        3,  89990.00, 269970.00, NOW() - INTERVAL 3 DAY),
(4, 'Apple MacBook Air M3 13-inch',     6,  64990.00, 389940.00, NOW() - INTERVAL 2 DAY),
(6, 'HP Pavilion 15 Notebook',          10, 38500.00, 385000.00, NOW() - INTERVAL 1 DAY);


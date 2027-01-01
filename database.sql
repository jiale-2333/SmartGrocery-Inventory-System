CREATE DATABASE IF NOT EXISTS grocery_inventory
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE grocery_inventory;

DROP TABLE IF EXISTS inventory;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    reset_token VARCHAR(255) NULL,
    reset_expires DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE inventory (
    item_id INT AUTO_INCREMENT PRIMARY KEY,
    item_name VARCHAR(150) NOT NULL,
    category VARCHAR(100) NOT NULL,
    description TEXT,
    quantity INT NOT NULL DEFAULT 0,
    unit_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    image_path VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO inventory
(item_name, category, description, quantity, unit_price, image_path)
VALUES
('Fresh Milk', 'Dairy', '1L fresh pasteurized milk', 12, 6.50, NULL),
('White Bread', 'Bakery', 'Soft white bread loaf', 3, 4.20, NULL),
('Eggs', 'Dairy', 'Large chicken eggs, 10 pieces', 0, 8.90, NULL),
('Rice', 'Grains', '5kg premium white rice', 8, 29.90, NULL),
('Cooking Oil', 'Cooking Essentials', '2L vegetable cooking oil', 2, 18.50, NULL),
('Bananas', 'Fruits', 'Fresh bananas per bunch', 15, 5.80, NULL),
('Instant Noodles', 'Packaged Food', 'Chicken flavour instant noodles', 20, 1.20, NULL),
('Orange Juice', 'Beverages', '1L orange juice', 4, 7.90, NULL);

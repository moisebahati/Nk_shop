-- Nk Shop — schéma MySQL (utf8mb4)
-- Import : phpMyAdmin ou mysql -u root < nkshop.sql

CREATE DATABASE IF NOT EXISTS nkshop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nkshop;

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(190) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(40) DEFAULT NULL,
    address TEXT DEFAULT NULL,
    is_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED NOT NULL,
    name VARCHAR(200) NOT NULL,
    slug VARCHAR(220) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    cost_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uq_products_slug (slug),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    total DECIMAL(12,2) NOT NULL DEFAULT 0,
    status VARCHAR(40) NOT NULL DEFAULT 'en_attente',
    shipping_address TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    price_each DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_oi_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_oi_product FOREIGN KEY (product_id) REFERENCES products(id)
) ENGINE=InnoDB;

-- Catégories
INSERT INTO categories (name, slug) VALUES
('Téléphones', 'telephones'),
('Ordinateurs', 'ordinateurs'),
('Accessoires', 'accessoires');

-- Admin : email admin@nkshop.cd — mot de passe : password (hash bcrypt vérifié ; à changer en production)
INSERT INTO users (email, password_hash, name, phone, is_admin) VALUES
('admin@nkshop.cd', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrateur', NULL, 1);

-- Produits exemple
INSERT INTO products (category_id, name, slug, description, price, cost_price, stock, image, is_active) VALUES
(1, 'Smartphone Nova X', 'smartphone-nova-x', 'Écran 6.5", 128 Go, double SIM.', 349900.00, 220000.00, 25, 'placeholder.svg', 1),
(1, 'Téléphone classique R10', 'telephone-classique-r10', 'Autonomie longue durée, idéal terrain.', 89900.00, 55000.00, 40, 'placeholder.svg', 1),
(2, 'Laptop ProBook 14"', 'laptop-probook-14', 'Ryzen 5, 16 Go RAM, SSD 512 Go.', 1299900.00, 980000.00, 12, 'placeholder.svg', 1),
(2, 'PC portable étudiant', 'pc-portable-etudiant', 'Intel i3, 8 Go, parfait bureautique.', 549900.00, 400000.00, 18, 'placeholder.svg', 1),
(3, 'Écouteurs sans fil', 'ecouteurs-sans-fil', 'Bluetooth 5, boîtier de charge.', 45900.00, 22000.00, 60, 'placeholder.svg', 1),
(3, 'Chargeur rapide USB-C', 'chargeur-rapide-usb-c', '65 W, compatible la plupart des laptops.', 27900.00, 12000.00, 100, 'placeholder.svg', 1);

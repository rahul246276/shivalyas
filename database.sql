-- Database Schema for Shivalays Spiritual E-commerce

CREATE DATABASE IF NOT EXISTS shivalays_db;
USE shivalays_db;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL,
    category_slug VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Products Table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    product_name VARCHAR(255) NOT NULL,
    product_slug VARCHAR(255) NOT NULL,
    product_description TEXT,
    original_price DECIMAL(10, 2),
    sale_price DECIMAL(10, 2),
    product_image VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    is_new_arrival BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Insert Default Admin (Password: admin123)
-- Note: In a real app, use password_hash()
INSERT INTO admin_users (username, password, email) 
VALUES ('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@shivalays.com');

-- Insert Initial Categories
INSERT INTO categories (category_name, category_slug) VALUES 
('Rudraksha Beads', 'rudraksha-beads'),
('Gemstones', 'gemstones'),
('Mala & Rasaries', 'mala-rasaries'),
('Jewellery', 'jewellery'),
('Vastu', 'vastu'),
('Collector', 'collector');

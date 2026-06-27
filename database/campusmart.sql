-- ============================================
-- Campus Mart - Database Schema & Sample Data
-- ============================================
-- Run this script in phpMyAdmin or MySQL CLI
-- Make sure MySQL server is running (via XAMPP)

CREATE DATABASE IF NOT EXISTS campusmart;
USE campusmart;

-- ============================================
-- Users Table
-- ============================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    registration_number VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(15) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- Products Table
-- ============================================
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(100) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    image VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- Cart Table
-- ============================================
CREATE TABLE cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================
-- Orders Table
-- ============================================
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_price DECIMAL(10,2) NOT NULL,
    address VARCHAR(255) NOT NULL,
    city VARCHAR(100) NOT NULL,
    state VARCHAR(100) NOT NULL,
    pincode VARCHAR(10) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    payment_method VARCHAR(50) DEFAULT 'Cash On Delivery',
    status ENUM('Processing', 'Packed', 'Shipped', 'Delivered', 'Cancelled') DEFAULT 'Processing',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ============================================
-- Order Items Table
-- ============================================
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- ============================================
-- Insert Admin User
-- Email: admin@campusmart.com | Password: admin123
-- ============================================
INSERT INTO users (name, registration_number, email, phone, password, role) VALUES
('Admin', 'ADMIN001', 'admin@campusmart.com', '9999999999', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ============================================
-- Insert Sample Products
-- ============================================
INSERT INTO products (name, description, price, category, stock, image) VALUES
('Campus Hoodie - Black', 'Premium quality black hoodie with college logo embroidery. Soft fleece interior for maximum comfort.', 1299.00, 'Hoodies', 50, 'hoodie-black.jpg'),
('Campus Hoodie - Navy', 'Classic navy blue hoodie with minimalist campus design. Perfect for winter days.', 1399.00, 'Hoodies', 35, 'hoodie-navy.jpg'),
('CS Department T-Shirt', 'Official Computer Science department t-shirt. 100% cotton with breathable fabric.', 499.00, 'T-Shirts', 100, 'tshirt-cs.jpg'),
('ECE Department T-Shirt', 'Electronics & Communication department official tee. Premium print quality.', 499.00, 'T-Shirts', 80, 'tshirt-ece.jpg'),
('Mechanical Dept T-Shirt', 'Mechanical Engineering department t-shirt with gear logo design.', 499.00, 'T-Shirts', 75, 'tshirt-mech.jpg'),
('Insulated Water Bottle 750ml', 'Double-wall insulated stainless steel bottle. Keeps drinks cold 24hrs or hot 12hrs.', 599.00, 'Water Bottles', 120, 'bottle-insulated.jpg'),
('Campus Sports Bottle 500ml', 'Lightweight BPA-free sports bottle with campus logo. Leak-proof design.', 299.00, 'Water Bottles', 200, 'bottle-sports.jpg'),
('Laptop Sleeve 15 inch', 'Shockproof neoprene laptop sleeve with soft interior lining. Fits up to 15.6 inch laptops.', 799.00, 'Laptop Sleeves', 60, 'sleeve-15.jpg'),
('Laptop Sleeve 13 inch', 'Slim protective sleeve for 13 inch laptops. Water-resistant exterior.', 699.00, 'Laptop Sleeves', 45, 'sleeve-13.jpg'),
('USB Pendrive 64GB', 'High-speed USB 3.0 pendrive. Transfer speeds up to 150MB/s.', 449.00, 'Pendrives', 150, 'pendrive-64.jpg'),
('USB Pendrive 128GB', 'Premium 128GB USB 3.1 pendrive with metal body. Durable and fast.', 749.00, 'Pendrives', 100, 'pendrive-128.jpg'),
('Casio FX-991EX Calculator', 'Advanced scientific calculator with 552 functions. Perfect for engineering students.', 1299.00, 'Calculators', 40, 'calc-991ex.jpg'),
('Casio FX-82MS Calculator', 'Standard scientific calculator for everyday calculations. 240 functions.', 699.00, 'Calculators', 60, 'calc-82ms.jpg'),
('5-Subject Notebook A4', 'Premium quality 5-subject spiral notebook. 300 pages ruled.', 199.00, 'Notebooks', 200, 'notebook-5sub.jpg'),
('Single Subject Notebook', 'High quality single subject notebook. 200 pages with margin.', 99.00, 'Notebooks', 300, 'notebook-single.jpg'),
('Stationery Kit Deluxe', 'Complete stationery set including pens, pencils, erasers, sharpener, ruler, and highlighters.', 349.00, 'Stationery', 80, 'stationery-kit.jpg'),
('Engineering Drawing Set', 'Professional engineering drawing instruments set with compass, divider, and protractor.', 599.00, 'Stationery', 50, 'drawing-set.jpg'),
('Retractable ID Card Holder', 'Durable retractable badge holder with belt clip. Strong nylon cord.', 149.00, 'ID Card Holders', 150, 'id-holder-retract.jpg'),
('Lanyard ID Card Holder', 'Premium lanyard with detachable ID card holder. Multiple color options.', 99.00, 'ID Card Holders', 200, 'id-holder-lanyard.jpg'),
('Campus Backpack 30L', 'Spacious 30L backpack with laptop compartment, multiple pockets, and padded straps.', 1499.00, 'Backpacks', 40, 'backpack-30l.jpg'),
('Slim Backpack 20L', 'Minimalist 20L backpack perfect for daily college use. Water-resistant fabric.', 999.00, 'Backpacks', 55, 'backpack-20l.jpg');

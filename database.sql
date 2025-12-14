-- Database: inventory_system
CREATE DATABASE IF NOT EXISTS inventory_system;
USE inventory_system;

-- Table: users
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    fullname VARCHAR(100) NOT NULL,
    role ENUM('admin', 'staff') DEFAULT 'staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: categories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: products
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT NOT NULL,
    stock INT DEFAULT 0,
    price DECIMAL(15,2) NOT NULL,
    status ENUM('tersedia', 'habis') DEFAULT 'tersedia',
    created_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE RESTRICT
);

-- Table: stock_history
CREATE TABLE stock_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    product_id INT NOT NULL,
    user_id INT NOT NULL,
    type ENUM('in', 'out', 'adjustment') NOT NULL,
    quantity INT NOT NULL,
    note TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE RESTRICT
);

-- Insert sample data
INSERT INTO users (username, password, fullname, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator', 'admin'),
('staff', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Staff User', 'staff');
-- Password untuk kedua user: password

INSERT INTO categories (name, description) VALUES
('Elektronik', 'Barang elektronik dan gadget'),
('Furniture', 'Perabotan kantor dan rumah'),
('Alat Tulis', 'Perlengkapan tulis menulis'),
('Komputer', 'Perangkat komputer dan aksesoris');

INSERT INTO products (sku, name, description, category_id, stock, price, status, created_by) VALUES
('ELK-001', 'Laptop Dell XPS 13', 'Laptop premium dengan layar 13 inch', 1, 15, 15000000.00, 'tersedia', 1),
('ELK-002', 'Mouse Wireless Logitech', 'Mouse wireless ergonomis', 1, 50, 250000.00, 'tersedia', 1),
('FUR-001', 'Meja Kantor Premium', 'Meja kantor kayu jati dengan laci', 2, 8, 2500000.00, 'tersedia', 1),
('FUR-002', 'Kursi Ergonomis', 'Kursi kantor dengan sandaran punggung', 2, 20, 1500000.00, 'tersedia', 1),
('ALT-001', 'Pulpen Pilot', 'Pulpen tinta hitam', 3, 200, 5000.00, 'tersedia', 1);

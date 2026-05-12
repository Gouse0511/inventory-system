-- Create database: `inventory_db`
CREATE DATABASE IF NOT EXISTS inventory_db;
USE inventory_db;

-- 1. USERS
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'manager', 'staff') DEFAULT 'staff',
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. CATEGORIES
CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  description TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. SUPPLIERS
CREATE TABLE IF NOT EXISTS suppliers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(100),
  phone VARCHAR(20),
  address TEXT,
  contact_person VARCHAR(100),
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 4. PRODUCTS
CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  sku VARCHAR(50) UNIQUE NOT NULL,
  name VARCHAR(150) NOT NULL,
  description TEXT,
  category_id INT,
  supplier_id INT,
  unit VARCHAR(30),
  cost_price DECIMAL(10,2) DEFAULT 0.00,
  selling_price DECIMAL(10,2) DEFAULT 0.00,
  current_stock INT DEFAULT 0,
  min_stock_level INT DEFAULT 5,
  max_stock_level INT DEFAULT 500,
  status ENUM('active', 'inactive') DEFAULT 'active',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL
);

-- 5. STOCK MOVEMENTS
CREATE TABLE IF NOT EXISTS stock_movements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  type ENUM('in', 'out', 'adjustment', 'return') NOT NULL,
  quantity INT NOT NULL,
  reference VARCHAR(100),
  note TEXT,
  performed_by INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
  FOREIGN KEY (performed_by) REFERENCES users(id) ON DELETE SET NULL
);

-- 6. PURCHASE ORDERS
CREATE TABLE IF NOT EXISTS purchase_orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  po_number VARCHAR(50) UNIQUE NOT NULL,
  supplier_id INT,
  status ENUM('pending','approved','received','cancelled') DEFAULT 'pending',
  total_amount DECIMAL(12,2) DEFAULT 0.00,
  ordered_by INT,
  order_date DATE,
  expected_date DATE,
  received_date DATE,
  notes TEXT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (supplier_id) REFERENCES suppliers(id) ON DELETE SET NULL,
  FOREIGN KEY (ordered_by) REFERENCES users(id) ON DELETE SET NULL
);

-- 7. PURCHASE ORDER ITEMS
CREATE TABLE IF NOT EXISTS purchase_order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  po_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity_ordered INT NOT NULL,
  quantity_received INT DEFAULT 0,
  unit_cost DECIMAL(10,2) NOT NULL,
  FOREIGN KEY (po_id) REFERENCES purchase_orders(id) ON DELETE CASCADE,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- 8. AUDIT LOG
CREATE TABLE IF NOT EXISTS audit_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT,
  action VARCHAR(100),
  table_name VARCHAR(50),
  record_id INT,
  old_value TEXT,
  new_value TEXT,
  ip_address VARCHAR(45),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);


-- SEED DATA

-- Password is Admin@123 hashed using bcrypt
INSERT INTO users (name, email, password, role) VALUES 
('Admin User', 'admin@inventory.com', '$2y$10$wL4PZtF5H/f2A7r0L9B./O/TjE2MhRpH4x5h2R3z4.v8IqR/bT8C.', 'admin');

-- Categories
INSERT INTO categories (name, description) VALUES 
('Electronics', 'Electronic items and gadgets'),
('Clothing', 'Apparel and accessories'),
('Food & Beverage', 'Consumables'),
('Office Supplies', 'Stationery and office equipments'),
('Hardware', 'Tools and building materials');

-- Suppliers
INSERT INTO suppliers (name, email, phone, address, contact_person) VALUES 
('Tech Distributor Inc.', 'sales@techdist.com', '123-456-7890', '123 Tech Lane, NY', 'John Doe'),
('Global Apparel Ltd.', 'info@globalapparel.com', '987-654-3210', '456 Fashion Ave, LA', 'Jane Smith'),
('Office Essentials Co.', 'contact@officeessentials.com', '555-123-4567', '789 Business Blvd, CH', 'Mike Johnson');

-- Products
INSERT INTO products (sku, name, category_id, supplier_id, cost_price, selling_price, current_stock, min_stock_level, max_stock_level) VALUES 
('SKU-1001', 'Wireless Mouse', 1, 1, 10.00, 25.00, 150, 20, 500),
('SKU-1002', 'Mechanical Keyboard', 1, 1, 45.00, 80.00, 75, 10, 200),
('SKU-1003', 'Cotton T-Shirt', 2, 2, 5.00, 15.00, 300, 50, 1000),
('SKU-1004', 'Denim Jeans', 2, 2, 15.00, 45.00, 120, 30, 400),
('SKU-1005', 'A4 Copy Paper', 4, 3, 3.00, 6.00, 500, 100, 2000),
('SKU-1006', 'Ballpoint Pens (Box of 50)', 4, 3, 4.00, 10.00, 250, 50, 1000),
('SKU-1007', 'Hammer', 5, 1, 8.00, 18.00, 80, 15, 300),
('SKU-1008', 'Measuring Tape 5m', 5, 1, 4.00, 9.00, 100, 20, 400),
('SKU-1009', 'Coffee Beans 1kg', 3, 2, 12.00, 28.00, 60, 10, 200),
('SKU-1010', 'Green Tea 500g', 3, 2, 8.00, 18.00, 90, 15, 300);

-- Stock Movements
INSERT INTO stock_movements (product_id, type, quantity, note, performed_by) VALUES 
(1, 'in', 150, 'Initial Stock', 1),
(2, 'in', 75, 'Initial Stock', 1),
(3, 'in', 300, 'Initial Stock', 1),
(4, 'in', 120, 'Initial Stock', 1),
(5, 'in', 500, 'Initial Stock', 1),
(6, 'in', 250, 'Initial Stock', 1),
(7, 'in', 80, 'Initial Stock', 1),
(8, 'in', 100, 'Initial Stock', 1),
(9, 'in', 60, 'Initial Stock', 1),
(10, 'in', 90, 'Initial Stock', 1);

CREATE DATABASE IF NOT EXISTS invoice_po_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE invoice_po_db;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(120) NOT NULL,
    employee_code VARCHAR(20) NOT NULL UNIQUE,
    initials VARCHAR(10) NOT NULL,
    email VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE customers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NULL,
    phone VARCHAR(30) NULL,
    address TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE vendors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(120) NULL,
    phone VARCHAR(30) NULL,
    address TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_number VARCHAR(60) NOT NULL UNIQUE,
    customer_id INT NOT NULL,
    user_id INT NOT NULL,
    invoice_date DATE NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    pdf_path VARCHAR(255) NOT NULL,
    shipping_terms VARCHAR(100),
    payment_term VARCHAR(100),
    delivery_term VARCHAR(50),
    customer_attn VARCHAR(100),
    customer_tel VARCHAR(50),
    customer_email VARCHAR(100),
    company_name VARCHAR(100),
    sales_person VARCHAR(100),
    sales_phone VARCHAR(50),
    sales_email VARCHAR(100),
    bank_beneficiary VARCHAR(100),
    bank_name VARCHAR(100),
    bank_address TEXT,
    account_no VARCHAR(50),
    swift_code VARCHAR(20),
    contact_tel VARCHAR(50),
    contact_email VARCHAR(100),
    contact_web VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_invoice_customer FOREIGN KEY (customer_id) REFERENCES customers(id),
    CONSTRAINT fk_invoice_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE invoice_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    line_total DECIMAL(12,2) NOT NULL,
    part_no VARCHAR(100),
    brand VARCHAR(100),
    dc VARCHAR(50),
    lt VARCHAR(50),
    CONSTRAINT fk_item_invoice FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
);

CREATE TABLE purchase_orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    po_number VARCHAR(60) NOT NULL UNIQUE,
    vendor_id INT,
    user_id INT NOT NULL,
    po_date DATE NOT NULL,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    pdf_path VARCHAR(255) NOT NULL,
    payment_terms VARCHAR(100),
    currency VARCHAR(10) DEFAULT 'USD',
    incoterms VARCHAR(50),
    validity_period VARCHAR(50),
    buyer_name VARCHAR(100),
    buyer_email VARCHAR(100),
    buyer_phone VARCHAR(50),
    supplier_company VARCHAR(100),
    supplier_address TEXT,
    supplier_tel VARCHAR(50),
    supplier_fax VARCHAR(50),
    supplier_email VARCHAR(100),
    supplier_attn VARCHAR(100),
    ship_to_company VARCHAR(100),
    ship_to_contact VARCHAR(100),
    ship_to_address TEXT,
    ship_to_tel VARCHAR(50),
    remarks_terms TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_po_vendor FOREIGN KEY (vendor_id) REFERENCES vendors(id),
    CONSTRAINT fk_po_user FOREIGN KEY (user_id) REFERENCES users(id)
);

CREATE TABLE purchase_order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    purchase_order_id INT NOT NULL,
    description VARCHAR(255) NOT NULL,
    quantity DECIMAL(10,2) NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    line_total DECIMAL(12,2) NOT NULL,
    part_no VARCHAR(100),
    unit VARCHAR(20) DEFAULT 'PCS',
    dc VARCHAR(50),
    delivery_date DATE,
    CONSTRAINT fk_po_item FOREIGN KEY (purchase_order_id) REFERENCES purchase_orders(id) ON DELETE CASCADE
);

-- Document counters for auto-incrementing unique numbers
CREATE TABLE IF NOT EXISTS document_counters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    document_type VARCHAR(50) NOT NULL UNIQUE,
    next_number INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO document_counters (document_type, next_number) VALUES 
('invoice', 1),
('purchase_order', 1)
ON DUPLICATE KEY UPDATE document_type=document_type;

INSERT INTO users (full_name, employee_code, initials, email, password_hash) VALUES
('Imtiaz Arefin', 'EMP01', 'IA', 'admin@kyazz.com', '$2y$10$ftbEJ0KT2WOTAPdd1luBjuBD5EXg0IQ6HylwC.QPgb7TsJ8xjDh6W');
-- Password: admin123

INSERT INTO customers (name, email, phone) VALUES
('Acme Corporation', 'accounts@acme.com', '1112223333'),
('Beta Traders', 'contact@beta.com', '1112224444');

INSERT INTO vendors (name, email, phone) VALUES
('Global Supplies Ltd', 'sales@globalsupplies.com', '1115556666'),
('Prime Industrial', 'support@primeindustrial.com', '1115557777');

INSERT INTO products (sku, name, description, stock_qty, unit_price) VALUES
('PART001', 'Electronic Component A', 'High-quality electronic component', 100, 25.50),
('PART002', 'Sensor Module B', 'Advanced sensor module', 50, 45.00),
('PART003', 'Connector C', 'Reliable connector', 200, 5.75),
('PART004', 'Microcontroller D', 'Powerful microcontroller', 30, 120.00),
('PART005', 'LED Display E', 'Bright LED display', 75, 15.25);

-- Inventory schema additions (run this on your existing DB)
USE invoice_po_db;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sku VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(150) NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock_qty DECIMAL(12,2) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Optional: link invoice items to products
ALTER TABLE invoice_items
    ADD COLUMN product_id INT NULL AFTER invoice_id,
    ADD CONSTRAINT fk_invoice_item_product FOREIGN KEY (product_id) REFERENCES products(id);

-- Optional: link PO items to products
ALTER TABLE purchase_order_items
    ADD COLUMN product_id INT NULL AFTER purchase_order_id,
    ADD CONSTRAINT fk_po_item_product FOREIGN KEY (product_id) REFERENCES products(id);

-- Seed example products
INSERT IGNORE INTO products (sku, name, unit_price, stock_qty) VALUES
('SKU-001', 'Sample Product A', 25.00, 100),
('SKU-002', 'Sample Product B', 10.00, 50);


USE invoice_po_db;

ALTER TABLE users
    ADD COLUMN IF NOT EXISTS role ENUM('admin','user') NOT NULL DEFAULT 'user' AFTER password_hash,
    ADD COLUMN IF NOT EXISTS is_active TINYINT(1) NOT NULL DEFAULT 1 AFTER role;

UPDATE users SET role='admin' WHERE email='admin@kyazz.com';

CREATE TABLE IF NOT EXISTS user_document_counters (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    document_type ENUM('invoice','purchase_order') NOT NULL,
    next_number INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uq_user_doc_type (user_id, document_type),
    CONSTRAINT fk_udc_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

ALTER TABLE invoices
    ADD COLUMN IF NOT EXISTS doc_token CHAR(36) NULL AFTER invoice_number,
    ADD COLUMN IF NOT EXISTS status ENUM('draft','pending','approved','rejected','final') NOT NULL DEFAULT 'draft' AFTER doc_token,
    ADD COLUMN IF NOT EXISTS approved_by INT NULL AFTER status,
    ADD COLUMN IF NOT EXISTS approved_at DATETIME NULL AFTER approved_by,
    ADD COLUMN IF NOT EXISTS last_edited_by INT NULL AFTER approved_at,
    ADD COLUMN IF NOT EXISTS last_edited_at DATETIME NULL AFTER last_edited_by;

ALTER TABLE purchase_orders
    ADD COLUMN IF NOT EXISTS doc_token CHAR(36) NULL AFTER po_number,
    ADD COLUMN IF NOT EXISTS status ENUM('draft','pending','approved','rejected','final') NOT NULL DEFAULT 'draft' AFTER doc_token,
    ADD COLUMN IF NOT EXISTS approved_by INT NULL AFTER status,
    ADD COLUMN IF NOT EXISTS approved_at DATETIME NULL AFTER approved_by,
    ADD COLUMN IF NOT EXISTS last_edited_by INT NULL AFTER approved_at,
    ADD COLUMN IF NOT EXISTS last_edited_at DATETIME NULL AFTER last_edited_by;

CREATE TABLE IF NOT EXISTS document_audit_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    document_type ENUM('invoice','purchase_order') NOT NULL,
    document_id INT NOT NULL,
    document_number VARCHAR(60) NOT NULL,
    doc_token CHAR(36) NULL,
    action ENUM('created','draft_saved','edited','status_changed','approved','rejected','qr_opened','viewed','printed','downloaded') NOT NULL,
    actor_user_id INT NULL,
    actor_role VARCHAR(20) NULL,
    actor_name VARCHAR(120) NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    details JSON NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_doc_type_id (document_type, document_id),
    INDEX idx_doc_number (document_number),
    INDEX idx_doc_token (doc_token),
    INDEX idx_action (action),
    INDEX idx_actor_user (actor_user_id),
    INDEX idx_created_at (created_at),
    CONSTRAINT fk_audit_actor_user FOREIGN KEY (actor_user_id) REFERENCES users(id) ON DELETE SET NULL
);

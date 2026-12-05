-- Reconstructed empty schema for the PHP application.
-- Import this into an already selected database in phpMyAdmin.
-- It creates tables only; it does not restore your friend's records.

CREATE TABLE IF NOT EXISTS users (
    user_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    username VARCHAR(254) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'Admin',
    account_status VARCHAR(20) NOT NULL DEFAULT 'Active',
    last_login DATETIME NULL,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_users_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS customers (
    client_id VARCHAR(20) NOT NULL,
    client_name VARCHAR(150) NOT NULL,
    branch_name VARCHAR(150) NOT NULL,
    address TEXT NULL,
    pincode VARCHAR(20) NULL,
    gst VARCHAR(50) NULL,
    registration_number VARCHAR(100) NULL,
    PRIMARY KEY (client_id),
    KEY idx_customers_name (client_name),
    KEY idx_customers_branch (branch_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS orders (
    order_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    client_id VARCHAR(20) NOT NULL,
    client_name VARCHAR(150) NOT NULL,
    branch VARCHAR(150) NOT NULL,
    item_code VARCHAR(100) NOT NULL,
    quantity INT UNSIGNED NOT NULL DEFAULT 1,
    order_received_date DATE NOT NULL,
    expected_delivery_date DATE NOT NULL,
    PRIMARY KEY (order_id),
    KEY idx_orders_client (client_id),
    KEY idx_orders_received (order_received_date),
    KEY idx_orders_delivery (expected_delivery_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_status (
    order_id INT UNSIGNED NOT NULL,
    status VARCHAR(40) NOT NULL DEFAULT 'On Progress',
    delivery_date DATE NULL,
    PRIMARY KEY (order_id),
    KEY idx_order_status_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_items (
    item_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id INT UNSIGNED NOT NULL,
    branch_id VARCHAR(150) NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    no_pcs INT UNSIGNED NOT NULL DEFAULT 1,
    gross_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    re_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    crystal_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    pearl_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    enamel_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    cz_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    black_beads_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    touch DECIMAL(8,3) NOT NULL DEFAULT 0,
    stone_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    net_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    pure_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    PRIMARY KEY (item_id),
    KEY idx_order_items_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS hm_charges (
    hm_charge_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id INT UNSIGNED NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    rate DECIMAL(14,2) NOT NULL DEFAULT 0,
    no_pcs INT UNSIGNED NOT NULL DEFAULT 0,
    cost DECIMAL(14,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (hm_charge_id),
    KEY idx_hm_charges_order (order_id),
    KEY idx_hm_charges_item (item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS stone_charges (
    stone_charge_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id INT UNSIGNED NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    re_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    crystal_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    pearl_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    enamel_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    cz_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    total_stone_charge DECIMAL(14,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (stone_charge_id),
    KEY idx_stone_charges_order (order_id),
    KEY idx_stone_charges_item (item_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS billing (
    billing_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id INT UNSIGNED NOT NULL,
    rate_fix DECIMAL(14,2) NOT NULL DEFAULT 0,
    rate_without_tax DECIMAL(14,2) NOT NULL DEFAULT 0,
    gwt DECIMAL(14,3) NOT NULL DEFAULT 0,
    stone_wt DECIMAL(14,3) NOT NULL DEFAULT 0,
    net_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    pure DECIMAL(14,3) NOT NULL DEFAULT 0,
    gold_value DECIMAL(16,2) NOT NULL DEFAULT 0,
    mc DECIMAL(16,2) NOT NULL DEFAULT 0,
    total_stone_charge DECIMAL(16,2) NOT NULL DEFAULT 0,
    total_hm_charge DECIMAL(16,2) NOT NULL DEFAULT 0,
    taxable_value DECIMAL(16,2) NOT NULL DEFAULT 0,
    gst DECIMAL(16,2) NOT NULL DEFAULT 0,
    net_amount DECIMAL(16,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (billing_id),
    UNIQUE KEY uq_billing_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS profit_loss (
    profit_loss_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    order_id INT UNSIGNED NOT NULL,
    item_name VARCHAR(150) NOT NULL,
    gold_weight DECIMAL(14,3) NOT NULL DEFAULT 0,
    worker_wastage DECIMAL(14,3) NOT NULL DEFAULT 0,
    hm DECIMAL(14,3) NOT NULL DEFAULT 0,
    remaining_gold DECIMAL(14,3) NOT NULL DEFAULT 0,
    estimated_profit1 DECIMAL(16,2) NOT NULL DEFAULT 0,
    estimated_profit2 DECIMAL(16,2) NOT NULL DEFAULT 0,
    additional_loss DECIMAL(16,2) NOT NULL DEFAULT 0,
    loss_occured DECIMAL(16,2) NOT NULL DEFAULT 0,
    current_profit DECIMAL(16,2) NOT NULL DEFAULT 0,
    gold_rate DECIMAL(14,2) NOT NULL DEFAULT 0,
    profit_before_tax DECIMAL(16,2) NOT NULL DEFAULT 0,
    tax DECIMAL(16,2) NOT NULL DEFAULT 0,
    profit_after_tax DECIMAL(16,2) NOT NULL DEFAULT 0,
    profit_in_gold DECIMAL(14,3) NOT NULL DEFAULT 0,
    PRIMARY KEY (profit_loss_id),
    UNIQUE KEY uq_profit_loss_order (order_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS workers (
    worker_id VARCHAR(20) NOT NULL,
    worker_name VARCHAR(150) NOT NULL,
    phone VARCHAR(40) NOT NULL,
    assigned_item VARCHAR(150) NOT NULL,
    weight_given DECIMAL(14,3) NOT NULL DEFAULT 0,
    wastage DECIMAL(14,3) NOT NULL DEFAULT 0,
    given_date DATE NOT NULL,
    return_date DATE NULL,
    PRIMARY KEY (worker_id),
    KEY idx_workers_name (worker_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS session_activity (
    session_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    user_id INT UNSIGNED NOT NULL,
    login_time DATETIME NOT NULL,
    logout_time DATETIME NULL,
    device VARCHAR(500) NULL,
    ip_address VARCHAR(45) NULL,
    session_status VARCHAR(30) NOT NULL DEFAULT 'Active',
    PRIMARY KEY (session_id),
    KEY idx_session_activity_user (user_id),
    KEY idx_session_activity_login (login_time)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS password_reset_email_codes (
    user_id INT NOT NULL,
    code_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    PRIMARY KEY (user_id),
    KEY idx_password_reset_email_expiry (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

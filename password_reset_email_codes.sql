CREATE TABLE IF NOT EXISTS password_reset_email_codes (
    user_id INT NOT NULL PRIMARY KEY,
    code_hash CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at DATETIME NOT NULL,
    INDEX idx_password_reset_email_expiry (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

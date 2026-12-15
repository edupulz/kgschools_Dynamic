CREATE TABLE IF NOT EXISTS password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token_hash CHAR(64) NOT NULL UNIQUE,
    expires_at TIMESTAMP NOT NULL,
    used_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_password_resets_user (user_id),
    INDEX idx_password_resets_expires (expires_at),
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO roles (name, slug, permissions)
VALUES ('Office Staff', 'office_staff', '["dashboard.view","enquiries.*","applications.*"]')
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    permissions = VALUES(permissions);

UPDATE roles SET permissions = '["*"]' WHERE slug = 'super_admin';
UPDATE roles SET permissions = '["dashboard.view","content.*","enquiries.*","applications.*","media.*","users.view","users.create","users.edit","users.delete","logs.view","settings.*"]' WHERE slug = 'admin';
UPDATE roles SET permissions = '["dashboard.view","content.*","media.*"]' WHERE slug = 'editor';

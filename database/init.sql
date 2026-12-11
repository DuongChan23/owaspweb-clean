CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(80) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL COMMENT 'Plaintext is retained only for the vulnerable SQLi exercise',
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'user') NOT NULL DEFAULT 'user',
    email VARCHAR(190) NOT NULL DEFAULT '',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO users (username, password, password_hash, role, email)
VALUES
    ('admin', 'admin123', '$2y$12$lXGk8C1oCaP8gcZDcb2w1.FYkypFxE1fmo831/4ID/aztzljZszMa', 'admin', 'admin@example.test'),
    ('demo', 'user123', '$2y$12$xJVezCNC37LWSrpZcmIH0O5aWeWcNqlR5QaFJWPmjKAWYYOZuGfRC', 'user', 'demo@example.test')
ON DUPLICATE KEY UPDATE username = VALUES(username);

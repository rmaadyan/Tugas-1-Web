-- Buat database
CREATE DATABASE IF NOT EXISTS aroma_cafe;

-- Gunakan database
USE aroma_cafe;

-- Buat tabel contacts
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    subject VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Query untuk melihat semua pesan
-- SELECT * FROM contacts ORDER BY created_at DESC;

-- Query untuk menghapus pesan lama (lebih dari 30 hari)
-- DELETE FROM contacts WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
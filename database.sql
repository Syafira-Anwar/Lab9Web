CREATE DATABASE IF NOT EXISTS db_latihan CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_latihan;

CREATE TABLE IF NOT EXISTS user (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO user (nama, email) VALUES
('Rina Puspita', 'rina@example.com'),
('Budi Santoso', 'budi@example.com'),
('Siti Aminah', 'siti@example.com');

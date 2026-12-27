CREATE DATABASE IF NOT EXISTS uas_web CHARACTER SET utf8mb4;
USE uas_web;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS products;

CREATE TABLE users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100) NOT NULL,
    username VARCHAR(50)  NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role     ENUM('admin', 'user') NOT NULL DEFAULT 'user'
);

CREATE TABLE products (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    code     VARCHAR(20)  NOT NULL UNIQUE,
    name     VARCHAR(100) NOT NULL,
    category VARCHAR(30)  NOT NULL,
    price    INT UNSIGNED NOT NULL,
    stock    INT UNSIGNED NOT NULL DEFAULT 0
);

-- Akun demo: admin / admin123 dan user / user123
INSERT INTO users (name, username, password, role) VALUES
('Administrator', 'admin', '$2y$10$nx8UVEw94H5q3V/toX7UbevUPlGFEeVmOKbuKCfGAFZIcGolFjWOC', 'admin'),
('Pengguna', 'user', '$2y$10$GtIgOKJICqmY6d3R5WoG/e313GnZ6/hNNdIxAkOEWvWqC5s3RcXb.', 'user');

INSERT INTO products (code, name, category, price, stock) VALUES
('KMR-001', 'Kodak PIXPRO FZ55', 'Kamera', 2100000, 8),
('KMR-002', 'Canon IXUS 185', 'Kamera', 2350000, 4),
('KMR-003', 'Sony Cyber-shot W830', 'Kamera', 2600000, 3),
('KMR-004', 'Fujifilm Instax Mini 12', 'Kamera', 1250000, 15),
('LNS-001', 'Canon EF 50mm f/1.8 STM', 'Lensa', 1900000, 6),
('LNS-002', 'Sony E 35mm f/1.8', 'Lensa', 5500000, 2),
('AKS-001', 'Tripod Mini Fleksibel', 'Aksesori', 85000, 30),
('AKS-002', 'Tas Kamera Selempang', 'Aksesori', 175000, 12),
('AKS-003', 'Strap Gantungan Pita', 'Aksesori', 35000, 40),
('AKS-004', 'Baterai Cadangan', 'Aksesori', 120000, 18),
('MEM-001', 'SanDisk SDXC 64GB', 'Memori', 130000, 25),
('MEM-002', 'Card Reader USB-C', 'Memori', 60000, 20);

-- ShopEase Online Store: database db_shopease (MySQL/MariaDB)
-- Pertemuan 12: tabel inti ShopEase, data awal, serta tabel employees untuk latihan model data karyawan.
-- Seluruh nama pengguna adalah data fiktif.

DROP DATABASE IF EXISTS db_shopease;
CREATE DATABASE db_shopease CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_shopease;

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin', 'operator') NOT NULL DEFAULT 'customer',
    phone VARCHAR(20),
    address TEXT,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

CREATE TABLE categories (
    id_category INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(120) NOT NULL UNIQUE,
    description TEXT,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
);

CREATE TABLE products (
    id_product INT AUTO_INCREMENT PRIMARY KEY,
    id_category INT NOT NULL,
    name VARCHAR(150) NOT NULL,
    slug VARCHAR(180) NOT NULL UNIQUE,
    description TEXT,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    stock INT NOT NULL DEFAULT 0,
    status ENUM('tersedia', 'tidak_tersedia') NOT NULL DEFAULT 'tersedia',
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT fk_product_category FOREIGN KEY (id_category)
        REFERENCES categories(id_category) ON UPDATE CASCADE ON DELETE RESTRICT
);

CREATE TABLE product_images (
    id_image INT AUTO_INCREMENT PRIMARY KEY,
    id_product INT NOT NULL,
    image VARCHAR(255) NOT NULL,
    is_primary TINYINT(1) DEFAULT 0,
    created_at DATETIME NULL,
    CONSTRAINT fk_image_product FOREIGN KEY (id_product)
        REFERENCES products(id_product) ON UPDATE CASCADE ON DELETE CASCADE
);

CREATE TABLE addresses (
    id_address INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    recipient_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    city VARCHAR(60) NOT NULL,
    postal_code VARCHAR(10),
    is_default TINYINT(1) DEFAULT 0,
    created_at DATETIME NULL,
    CONSTRAINT fk_address_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

CREATE TABLE carts (
    id_cart INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL UNIQUE,
    created_at DATETIME NULL,
    CONSTRAINT fk_cart_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE CASCADE
);

CREATE TABLE cart_items (
    id_cart_item INT AUTO_INCREMENT PRIMARY KEY,
    id_cart INT NOT NULL,
    id_product INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at DATETIME NULL,
    UNIQUE KEY uq_cart_product (id_cart, id_product),
    CONSTRAINT fk_item_cart FOREIGN KEY (id_cart) REFERENCES carts(id_cart) ON DELETE CASCADE,
    CONSTRAINT fk_item_product FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE CASCADE
);

CREATE TABLE orders (
    id_order INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    order_number VARCHAR(50) NOT NULL UNIQUE,
    recipient_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    shipping_address TEXT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    shipping_cost DECIMAL(12,2) NOT NULL DEFAULT 0,
    total DECIMAL(12,2) NOT NULL,
    status ENUM('menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan') NOT NULL DEFAULT 'menunggu_pembayaran',
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT fk_order_user FOREIGN KEY (id_user) REFERENCES users(id_user) ON DELETE RESTRICT
);

-- Nama dan harga produk disimpan sebagai snapshot saat transaksi.
CREATE TABLE order_items (
    id_order_item INT AUTO_INCREMENT PRIMARY KEY,
    id_order INT NOT NULL,
    id_product INT NULL,
    product_name VARCHAR(150) NOT NULL,
    price DECIMAL(12,2) NOT NULL,
    quantity INT NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_orderitem_order FOREIGN KEY (id_order) REFERENCES orders(id_order) ON DELETE CASCADE,
    CONSTRAINT fk_orderitem_product FOREIGN KEY (id_product) REFERENCES products(id_product) ON DELETE SET NULL
);

CREATE TABLE payments (
    id_payment INT AUTO_INCREMENT PRIMARY KEY,
    id_order INT NOT NULL UNIQUE,
    method VARCHAR(50) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    proof_image VARCHAR(255),
    status ENUM('menunggu', 'diterima', 'ditolak') NOT NULL DEFAULT 'menunggu',
    verified_at DATETIME NULL,
    created_at DATETIME NULL,
    CONSTRAINT fk_payment_order FOREIGN KEY (id_order) REFERENCES orders(id_order) ON DELETE CASCADE
);

CREATE TABLE shipments (
    id_shipment INT AUTO_INCREMENT PRIMARY KEY,
    id_order INT NOT NULL UNIQUE,
    courier VARCHAR(50) NOT NULL,
    tracking_number VARCHAR(60),
    status ENUM('dikemas', 'dikirim', 'diterima') NOT NULL DEFAULT 'dikemas',
    shipped_at DATETIME NULL,
    created_at DATETIME NULL,
    CONSTRAINT fk_shipment_order FOREIGN KEY (id_order) REFERENCES orders(id_order) ON DELETE CASCADE
);

-- Pesan dari halaman Contact
CREATE TABLE contact_messages (
    id_message INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    created_at DATETIME NULL
);

-- Latihan Pertemuan 12: model untuk menyimpan data karyawan
CREATE TABLE employees (
    id_employee INT AUTO_INCREMENT PRIMARY KEY,
    nip VARCHAR(20) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20),
    position ENUM('Administrator', 'Operator Gudang', 'Customer Service', 'Kurir') NOT NULL,
    hire_date DATE NOT NULL,
    salary DECIMAL(12,2) NOT NULL,
    status ENUM('aktif', 'nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL
);

-- Data awal --------------------------------------------------------------

-- Password customer contoh: customer123
INSERT INTO users (name, email, password, role, phone, address, created_at, updated_at) VALUES
('Rani Puspitasari', 'rani@mail.com', '$2y$10$3zIIY/tCkRwRJgEHwTIfsOFmVYjLIo.cQ2rldhTJJ3YpRbbvm4b0q', 'customer', '081233344455', 'Jl. Mulyosari Utara No. 5, Surabaya', NOW(), NOW()),
('Teguh Santoso', 'teguh@mail.com', '$2y$10$3zIIY/tCkRwRJgEHwTIfsOFmVYjLIo.cQ2rldhTJJ3YpRbbvm4b0q', 'customer', '081234567001', 'Jl. Keputih Tegal No. 12, Surabaya', NOW(), NOW()),
('Laila Rahmawati', 'laila@mail.com', '$2y$10$3zIIY/tCkRwRJgEHwTIfsOFmVYjLIo.cQ2rldhTJJ3YpRbbvm4b0q', 'customer', '085677788899', 'Jl. Gebang Lor No. 30, Surabaya', NOW(), NOW());

-- Akun pengelola (dibuat lewat registrasi lalu diubah role-nya, sesuai Pertemuan 11).
-- Password: admin12345 dan operator123
INSERT INTO users (name, email, password, role, created_at, updated_at) VALUES
('Admin ShopEase', 'admin@shopease.com', '$2y$10$1aLGYJn/HceQepXQrlxFM.sR5Kgdz74x3Ijc/dfZRYvNSPPXBUmSO', 'admin', NOW(), NOW()),
('Operator Gudang', 'operator@shopease.com', '$2y$10$NRSWccB7oMajj/I1ePWD4uJCMN/Ss8mPk9TKG0oTBFUdJ7wnk9IfK', 'operator', NOW(), NOW());

INSERT INTO categories (name, slug, description, created_at, updated_at) VALUES
('Fashion', 'fashion', 'Pakaian, sepatu, dan tas', NOW(), NOW()),
('Elektronik', 'elektronik', 'Gawai dan aksesoris elektronik', NOW(), NOW()),
('Olahraga', 'olahraga', 'Perlengkapan olahraga', NOW(), NOW()),
('Rumah Tangga', 'rumah-tangga', 'Peralatan rumah dan dapur', NOW(), NOW());

-- created_at dibuat berbeda agar urutan produk terbaru terlihat jelas.
INSERT INTO products (id_category, name, slug, description, price, stock, status, created_at, updated_at) VALUES
(1, 'Sepatu Sneakers Kanvas', 'sepatu-sneakers-kanvas', 'Sneakers kanvas dengan sol karet yang nyaman untuk aktivitas harian.', 299000, 15, 'tersedia', NOW() - INTERVAL 30 DAY, NOW()),
(1, 'Kemeja Flanel Kotak', 'kemeja-flanel-kotak', 'Kemeja flanel lengan panjang berbahan katun.', 179000, 20, 'tersedia', NOW() - INTERVAL 28 DAY, NOW()),
(1, 'Tas Selempang Kulit', 'tas-selempang-kulit', 'Tas selempang kulit sintetis dengan tiga kompartemen.', 225000, 8, 'tersedia', NOW() - INTERVAL 20 DAY, NOW()),
(2, 'Headphone Bluetooth', 'headphone-bluetooth', 'Headphone wireless dengan baterai hingga 30 jam.', 350000, 10, 'tersedia', NOW() - INTERVAL 26 DAY, NOW()),
(2, 'Power Bank 10.000 mAh', 'power-bank-10000-mah', 'Power bank dua port dengan pengisian cepat 18 W.', 189000, 25, 'tersedia', NOW() - INTERVAL 18 DAY, NOW()),
(2, 'Keyboard Mekanikal', 'keyboard-mekanikal', 'Keyboard mekanikal 87 tombol dengan lampu latar.', 489000, 6, 'tersedia', NOW() - INTERVAL 4 DAY, NOW()),
(2, 'Smartwatch Sport', 'smartwatch-sport', 'Jam pintar dengan pemantau detak jantung dan GPS.', 759000, 4, 'tersedia', NOW() - INTERVAL 2 DAY, NOW()),
(3, 'Matras Yoga 6 mm', 'matras-yoga-6-mm', 'Matras yoga anti selip dengan tali pembawa.', 149000, 18, 'tersedia', NOW() - INTERVAL 24 DAY, NOW()),
(3, 'Botol Minum Olahraga 1 L', 'botol-minum-olahraga-1-l', 'Botol minum bebas BPA dengan penanda waktu.', 69000, 40, 'tersedia', NOW() - INTERVAL 15 DAY, NOW()),
(3, 'Raket Badminton Carbon', 'raket-badminton-carbon', 'Raket badminton bahan carbon, ringan dan kuat.', 399000, 0, 'tidak_tersedia', NOW() - INTERVAL 10 DAY, NOW()),
(4, 'Set Wadah Makanan Kaca', 'set-wadah-makanan-kaca', 'Tiga wadah kaca tahan panas dengan tutup kedap udara.', 159000, 12, 'tersedia', NOW() - INTERVAL 6 DAY, NOW()),
(4, 'Lampu Meja LED', 'lampu-meja-led', 'Lampu meja LED dengan tiga tingkat kecerahan.', 129000, 14, 'tersedia', NOW() - INTERVAL 1 DAY, NOW());

INSERT INTO addresses (id_user, recipient_name, phone, address, city, postal_code, is_default, created_at) VALUES
(1, 'Rani Puspitasari', '081233344455', 'Jl. Mulyosari Utara No. 5', 'Surabaya', '60112', 1, NOW()),
(2, 'Teguh Santoso', '081234567001', 'Jl. Keputih Tegal No. 12', 'Surabaya', '60111', 1, NOW());

-- Pesanan contoh. Produk terlaris dihitung dari order_items pesanan yang tidak dibatalkan.
INSERT INTO orders (id_user, order_number, recipient_name, phone, shipping_address, subtotal, shipping_cost, total, status, created_at, updated_at) VALUES
(1, 'SE-2611-0001', 'Rani Puspitasari', '081233344455', 'Jl. Mulyosari Utara No. 5, Surabaya', 626000, 15000, 641000, 'selesai', NOW() - INTERVAL 12 DAY, NOW()),
(2, 'SE-2611-0002', 'Teguh Santoso', '081234567001', 'Jl. Keputih Tegal No. 12, Surabaya', 586000, 15000, 601000, 'dikirim', NOW() - INTERVAL 7 DAY, NOW()),
(3, 'SE-2611-0003', 'Laila Rahmawati', '085677788899', 'Jl. Gebang Lor No. 30, Surabaya', 368000, 15000, 383000, 'diproses', NOW() - INTERVAL 3 DAY, NOW()),
(1, 'SE-2611-0004', 'Rani Puspitasari', '081233344455', 'Jl. Mulyosari Utara No. 5, Surabaya', 1050000, 15000, 1065000, 'dibatalkan', NOW() - INTERVAL 2 DAY, NOW());

INSERT INTO order_items (id_order, id_product, product_name, price, quantity, subtotal) VALUES
(1, 1, 'Sepatu Sneakers Kanvas', 299000, 1, 299000),
(1, 9, 'Botol Minum Olahraga 1 L', 69000, 2, 138000),
(1, 5, 'Power Bank 10.000 mAh', 189000, 1, 189000),
(2, 1, 'Sepatu Sneakers Kanvas', 299000, 1, 299000),
(2, 8, 'Matras Yoga 6 mm', 149000, 1, 149000),
(2, 9, 'Botol Minum Olahraga 1 L', 69000, 2, 138000),
(3, 5, 'Power Bank 10.000 mAh', 189000, 1, 189000),
(3, 2, 'Kemeja Flanel Kotak', 179000, 1, 179000),
(4, 4, 'Headphone Bluetooth', 350000, 3, 1050000);

INSERT INTO payments (id_order, method, amount, status, verified_at, created_at) VALUES
(1, 'Transfer Bank', 641000, 'diterima', NOW() - INTERVAL 11 DAY, NOW() - INTERVAL 12 DAY),
(2, 'Transfer Bank', 601000, 'diterima', NOW() - INTERVAL 6 DAY, NOW() - INTERVAL 7 DAY),
(3, 'Transfer Bank', 383000, 'menunggu', NULL, NOW() - INTERVAL 3 DAY);

INSERT INTO shipments (id_order, courier, tracking_number, status, shipped_at, created_at) VALUES
(1, 'JNE', 'JNE0011223344', 'diterima', NOW() - INTERVAL 10 DAY, NOW() - INTERVAL 11 DAY),
(2, 'SiCepat', 'SCP5566778899', 'dikirim', NOW() - INTERVAL 5 DAY, NOW() - INTERVAL 6 DAY);

INSERT INTO employees (nip, name, email, phone, position, hire_date, salary, status, created_at, updated_at) VALUES
('EMP-2024-001', 'Hendra Kusuma', 'hendra.kusuma@shopease.com', '081211112222', 'Administrator', '2024-02-01', 7500000, 'aktif', NOW(), NOW()),
('EMP-2024-002', 'Maya Sari', 'maya.sari@shopease.com', '081233334444', 'Operator Gudang', '2024-03-15', 5200000, 'aktif', NOW(), NOW()),
('EMP-2024-003', 'Rizky Pratama', 'rizky.pratama@shopease.com', '081255556666', 'Kurir', '2024-06-10', 4300000, 'aktif', NOW(), NOW()),
('EMP-2025-004', 'Anisa Wulandari', 'anisa.wulandari@shopease.com', '081277778888', 'Customer Service', '2025-01-06', 4800000, 'aktif', NOW(), NOW()),
('EMP-2025-005', 'Yusuf Hidayat', 'yusuf.hidayat@shopease.com', '081299990000', 'Operator Gudang', '2025-04-21', 5000000, 'nonaktif', NOW(), NOW());

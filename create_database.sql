-- Buat database
CREATE DATABASE IF NOT EXISTS kantin_kampus;
USE kantin_kampus;

-- Tabel pengguna
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_telp VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel kategori menu
CREATE TABLE IF NOT EXISTS kategori (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(50) NOT NULL,
    deskripsi TEXT
);

-- Tabel menu
CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(10, 2) NOT NULL,
    gambar VARCHAR(255),
    kategori_id INT,
    tersedia BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id)
);

-- Tabel pesanan
CREATE TABLE IF NOT EXISTS pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('menunggu', 'diproses', 'selesai', 'dibatalkan') DEFAULT 'menunggu',
    total DECIMAL(10, 2) NOT NULL,
    catatan TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id)
);

-- Tabel detail pesanan
CREATE TABLE IF NOT EXISTS detail_pesanan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pesanan_id INT,
    menu_id INT,
    jumlah INT NOT NULL,
    harga DECIMAL(10, 2) NOT NULL,
    catatan TEXT,
    FOREIGN KEY (pesanan_id) REFERENCES pesanan(id),
    FOREIGN KEY (menu_id) REFERENCES menu(id)
);

-- Masukkan data kategori
INSERT INTO kategori (nama, deskripsi) VALUES 
('Makanan Utama', 'Menu makanan utama'),
('Minuman', 'Berbagai pilihan minuman'),
('Snack', 'Makanan ringan'),
('Paket Hemat', 'Paket makanan dengan harga terjangkau');

-- Masukkan data menu
INSERT INTO menu (nama, deskripsi, harga, gambar, kategori_id) VALUES 
('Nasi Ayam', 'Nasi dengan ayam goreng renyah', 15000, 'nasi_ayam.jpg', 1),
('Burger Kampus', 'Burger dengan daging sapi dan sayuran segar', 20000, 'burger.jpg', 1),
('Mie Goreng Spesial', 'Mie goreng dengan telur dan sayuran', 12000, 'mie_goreng.jpg', 1),
('Es Teh', 'Teh manis dingin', 5000, 'es_teh.jpg', 2),
('Es Jeruk', 'Jeruk segar dengan es', 6000, 'es_jeruk.jpg', 2),
('Kentang Goreng', 'Kentang goreng renyah', 10000, 'kentang.jpg', 3),
('Paket Hemat 1', 'Nasi ayam + Es teh', 18000, 'paket1.jpg', 4),
('Paket Hemat 2', 'Burger + Kentang + Es jeruk', 30000, 'paket2.jpg', 4);

-- Tambahkan kolom metode_pembayaran ke tabel pesanan
ALTER TABLE pesanan ADD COLUMN metode_pembayaran ENUM('cash', 'qris') DEFAULT 'cash';

-- Tambahkan kolom status_pembayaran ke tabel pesanan
ALTER TABLE pesanan ADD COLUMN status_pembayaran ENUM('belum_dibayar', 'sudah_dibayar') DEFAULT 'belum_dibayar';

-- Buat tabel admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    level ENUM('admin', 'super_admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tambahkan admin default
INSERT INTO admin (username, password, nama_lengkap, email, level) 
VALUES ('admin', '$2y$10$DJ5um.ImIKMFFWPq2IGGg.9L.Cn9UMezotasEk2NSKCO4Iq56cICe', 'Administrator', 'admin@kantinkampus.com', 'super_admin');
-- Password: password
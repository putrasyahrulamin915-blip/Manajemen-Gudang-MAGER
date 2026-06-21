-- MAGER - Manajemen Gudang Efektif & Rapi
-- Database Setup Script

CREATE DATABASE IF NOT EXISTS mager_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE mager_db;

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    deskripsi TEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL
) ENGINE=InnoDB;

-- Tabel Barang
CREATE TABLE IF NOT EXISTS barang (
    id INT(11) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode_barang VARCHAR(20) NOT NULL UNIQUE,
    nama_barang VARCHAR(150) NOT NULL,
    kategori_id INT(11) UNSIGNED NOT NULL,
    jumlah_stok INT(11) DEFAULT 0,
    satuan VARCHAR(30) DEFAULT 'pcs',
    harga_beli DECIMAL(15,2) DEFAULT 0,
    harga_jual DECIMAL(15,2) DEFAULT 0,
    lokasi_rak VARCHAR(50) NULL,
    minimum_stok INT(11) DEFAULT 5,
    keterangan TEXT NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB;

-- Data Kategori
INSERT INTO kategori (nama_kategori, deskripsi, created_at, updated_at) VALUES
('Elektronik', 'Perangkat elektronik dan aksesoris', NOW(), NOW()),
('Alat Tulis', 'Perlengkapan kantor dan sekolah', NOW(), NOW()),
('Makanan & Minuman', 'Produk makanan dan minuman kemasan', NOW(), NOW()),
('Peralatan Rumah', 'Peralatan dapur dan rumah tangga', NOW(), NOW()),
('Pakaian', 'Pakaian dan aksesoris fashion', NOW(), NOW());

-- Data Barang
INSERT INTO barang (kode_barang, nama_barang, kategori_id, jumlah_stok, satuan, harga_beli, harga_jual, lokasi_rak, minimum_stok, keterangan, created_at, updated_at) VALUES
('BRG-001', 'Mouse Wireless', 1, 45, 'pcs', 75000, 95000, 'A-01', 10, 'Mouse wireless 2.4GHz', NOW(), NOW()),
('BRG-002', 'Keyboard Mekanik', 1, 20, 'pcs', 350000, 450000, 'A-02', 5, 'Keyboard mekanik RGB', NOW(), NOW()),
('BRG-003', 'Pulpen Pilot', 2, 200, 'pcs', 3000, 5000, 'B-01', 50, 'Pulpen tinta hitam', NOW(), NOW()),
('BRG-004', 'Buku Tulis 58 Lembar', 2, 150, 'pcs', 4000, 6000, 'B-02', 30, 'Buku tulis spiral', NOW(), NOW()),
('BRG-005', 'Air Mineral 600ml', 3, 3, 'dus', 35000, 42000, 'C-01', 5, '1 dus isi 24 botol', NOW(), NOW()),
('BRG-006', 'Indomie Goreng', 3, 80, 'dus', 110000, 125000, 'C-02', 10, '1 dus isi 40 bungkus', NOW(), NOW()),
('BRG-007', 'Panci Stainless', 4, 15, 'pcs', 120000, 155000, 'D-01', 5, 'Panci stainless 24cm', NOW(), NOW()),
('BRG-008', 'Kaos Polos L', 5, 2, 'pcs', 45000, 65000, 'E-01', 10, 'Kaos cotton combed', NOW(), NOW()),
('BRG-009', 'USB Flashdisk 32GB', 1, 35, 'pcs', 55000, 75000, 'A-03', 10, 'Flashdisk USB 3.0', NOW(), NOW()),
('BRG-010', 'Stapler Besar', 2, 25, 'pcs', 15000, 22000, 'B-03', 5, 'Stapler kapasitas 50 lembar', NOW(), NOW());

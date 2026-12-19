
CREATE DATABASE IF NOT EXISTS catering_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE catering_db;

-- =====================================
-- 1. TABEL USERS
-- Menyimpan data admin dan pengguna
-- =====================================

CREATE TABLE users (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','user') NOT NULL DEFAULT 'user',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- 2. TABEL PAKET
-- Menyimpan paket catering
-- =====================================

CREATE TABLE paket (
    id_paket INT AUTO_INCREMENT PRIMARY KEY,
    nama_paket VARCHAR(120) NOT NULL,
    deskripsi TEXT NOT NULL,
    harga_per_porsi INT NOT NULL,
    minimal_porsi INT NOT NULL DEFAULT 10,
    isi_paket TEXT NOT NULL,
    foto VARCHAR(500) DEFAULT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- 3. TABEL PESANAN
-- Menyimpan transaksi pemesanan
-- =====================================

CREATE TABLE pesanan (
    id_pesanan INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT NOT NULL,
    id_paket INT NOT NULL,
    jumlah_porsi INT NOT NULL,
    total_harga BIGINT NOT NULL,
    tanggal_acara DATE NOT NULL,
    status ENUM(
        'Menunggu',
        'Diproses',
        'Selesai',
        'Ditolak'
    ) NOT NULL DEFAULT 'Menunggu',
    dibuat_pada TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_pesanan_user
    FOREIGN KEY (id_user)
    REFERENCES users(id_user)
    ON UPDATE CASCADE
    ON DELETE RESTRICT,

    CONSTRAINT fk_pesanan_paket
    FOREIGN KEY (id_paket)
    REFERENCES paket(id_paket)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- =====================================
-- 4. DATA AWAL PAKET CATERING
-- =====================================

INSERT INTO paket
(nama_paket, deskripsi, harga_per_porsi, minimal_porsi, isi_paket, foto)
VALUES

(
    'Paket Hemat',
    'Pilihan praktis untuk rapat kecil dan acara keluarga.',
    22000,
    20,
    'Nasi putih
Ayam goreng
Tempe orek
Sambal dan lalapan
Air mineral',
    'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=900'
),

(
    'Paket Nusantara',
    'Menu rumahan dengan pilihan lauk yang lebih lengkap.',
    30000,
    20,
    'Nasi putih
Ayam bakar
Telur balado
Tumis sayur
Sambal
Air mineral',
    'https://images.unsplash.com/photo-1547592180-85f173990554?w=900'
),

(
    'Paket Istimewa',
    'Paket lengkap untuk acara resmi dan perayaan.',
    42000,
    30,
    'Nasi putih
Ayam bumbu spesial
Daging suwir
Capcay
Kerupuk
Buah potong
Air mineral',
    'https://images.unsplash.com/photo-1512621776951-a57141f2eefd?w=900'
);

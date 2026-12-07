-- Lab10Web - Praktikum 10 (OOP & Framework Modular) + Praktikum 11 (Autentikasi)
-- Untuk instalasi BARU. Database lama dari Praktikum 10: pakai praktikum11_migrasi.sql.
-- Buat database kosong lalu impor file ini, atau jalankan seluruhnya di tab SQL phpMyAdmin.
CREATE DATABASE IF NOT EXISTS latihan_oop CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE latihan_oop;

CREATE TABLE IF NOT EXISTS users (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama          VARCHAR(100) NOT NULL,
    email         VARCHAR(120) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role          VARCHAR(20)  NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS data_barang (
    id_barang  INT AUTO_INCREMENT PRIMARY KEY,
    kategori   VARCHAR(100) NOT NULL,
    nama       VARCHAR(50)  NOT NULL,
    gambar     VARCHAR(100) NULL,
    harga_beli INT NOT NULL,
    harga_jual INT NOT NULL,
    stok       INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO data_barang (kategori, nama, gambar, harga_beli, harga_jual, stok) VALUES
('Elektronik', 'HP Samsung Android', 'hp_samsung.jpg', 2000000, 2400000, 5),
('Elektronik', 'HP Xiaomi Android',  'hp_xiaomi.jpg',  1000000, 1400000, 5),
('Elektronik', 'HP OPPO Android',    'hp_oppo.jpg',    1800000, 2300000, 5);

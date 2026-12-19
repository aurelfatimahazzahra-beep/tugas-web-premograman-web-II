-- ================================================================
-- DATABASE SISTEM KASIR TRUFFLE BELLY
-- Basis data disusun dari file Aurel_NF_TruffelBelly.xlsx (1NF-3NF)
-- Engine: MySQL 8.0+ | Charset: utf8mb4
-- Catatan: script ini menghapus tabel lama di db_truffle_belly jika ada.
-- ================================================================

CREATE DATABASE IF NOT EXISTS db_truffle_belly
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;
USE db_truffle_belly;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detail_transaksi;
DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS metode_pembayaran;
DROP TABLE IF EXISTS promo;
DROP TABLE IF EXISTS produk;
DROP TABLE IF EXISTS kategori;
DROP TABLE IF EXISTS kasir;
SET FOREIGN_KEY_CHECKS = 1;

-- 1. MASTER KASIR (Tabel Karyawan pada rancangan 3NF)
CREATE TABLE kasir (
    id_kasir BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_kasir VARCHAR(20) NOT NULL,
    nama_kasir VARCHAR(100) NOT NULL,
    no_hp VARCHAR(25) NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_kasir),
    UNIQUE KEY uq_kasir_kode (kode_kasir)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. KATEGORI PRODUK
CREATE TABLE kategori (
    id_kategori BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_kategori VARCHAR(60) NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_kategori),
    UNIQUE KEY uq_kategori_nama (nama_kategori)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. MASTER PRODUK / MENU (Tabel Produk pada rancangan 3NF)
CREATE TABLE produk (
    id_produk BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_produk VARCHAR(30) NOT NULL,
    nama_produk VARCHAR(120) NOT NULL,
    id_kategori BIGINT UNSIGNED NOT NULL,
    harga DECIMAL(12,2) NOT NULL DEFAULT 0,
    -- NULL berarti stok tidak dibatasi / belum dikelola.
    stok INT UNSIGNED NULL DEFAULT NULL,
    gambar VARCHAR(255) NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_produk),
    UNIQUE KEY uq_produk_kode (kode_produk),
    KEY idx_produk_kategori (id_kategori),
    KEY idx_produk_active (is_active),
    CONSTRAINT fk_produk_kategori FOREIGN KEY (id_kategori)
        REFERENCES kategori (id_kategori) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. MASTER PROMO (nilai diskon transaksi disimpan terpisah di transaksi.diskon)
CREATE TABLE promo (
    id_promo BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_promo VARCHAR(30) NOT NULL,
    nama_promo VARCHAR(120) NOT NULL,
    jenis_diskon ENUM('persen','nominal') NOT NULL DEFAULT 'nominal',
    nilai_diskon DECIMAL(12,2) NOT NULL,
    minimal_pembelian DECIMAL(12,2) NOT NULL DEFAULT 0,
    tanggal_mulai DATE NULL,
    tanggal_selesai DATE NULL,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_promo),
    UNIQUE KEY uq_promo_kode (kode_promo),
    KEY idx_promo_status_periode (status, tanggal_mulai, tanggal_selesai)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. METODE PEMBAYARAN (modul dari source code; tidak dirinci pada Excel)
CREATE TABLE metode_pembayaran (
    id_metode_pembayaran BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nama_metode VARCHAR(60) NOT NULL,
    bank VARCHAR(80) NULL,
    nomor VARCHAR(80) NULL,
    is_cash TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_metode_pembayaran),
    UNIQUE KEY uq_metode_nama (nama_metode)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. AKUN PENGGUNA (akun Admin dan Kasir untuk login aplikasi)
CREATE TABLE users (
    id_user BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_kasir BIGINT UNSIGNED NULL,
    nama_pengguna VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    `role` ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    last_login DATETIME NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_user),
    UNIQUE KEY uq_users_username (username),
    UNIQUE KEY uq_users_kasir (id_kasir),
    CONSTRAINT fk_users_kasir FOREIGN KEY (id_kasir)
        REFERENCES kasir (id_kasir) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. HEADER TRANSAKSI (mengikuti atribut transaksi pada Excel 3NF)
CREATE TABLE transaksi (
    id_transaksi BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    no_struk VARCHAR(30) NOT NULL,
    tanggal DATE NOT NULL,
    waktu TIME NOT NULL,
    order_no VARCHAR(20) NOT NULL,
    order_type ENUM('Dine In','Take Away') NOT NULL DEFAULT 'Dine In',
    no_antrean INT UNSIGNED NOT NULL DEFAULT 1,
    id_kasir BIGINT UNSIGNED NULL,
    nama_kasir_snapshot VARCHAR(100) NOT NULL,
    id_promo BIGINT UNSIGNED NULL,
    id_metode_pembayaran BIGINT UNSIGNED NULL,
    subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
    diskon DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_akhir DECIMAL(12,2) NOT NULL DEFAULT 0,
    jumlah_bayar DECIMAL(12,2) NULL,
    kembalian DECIMAL(12,2) NULL,
    catatan VARCHAR(255) NULL,
    status ENUM('selesai','batal') NOT NULL DEFAULT 'selesai',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id_transaksi),
    UNIQUE KEY uq_transaksi_struk (no_struk),
    UNIQUE KEY uq_transaksi_order (order_no),
    KEY idx_transaksi_tanggal (tanggal),
    KEY idx_transaksi_kasir (id_kasir),
    KEY idx_transaksi_promo (id_promo),
    CONSTRAINT fk_transaksi_kasir FOREIGN KEY (id_kasir)
        REFERENCES kasir (id_kasir) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_transaksi_promo FOREIGN KEY (id_promo)
        REFERENCES promo (id_promo) ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_transaksi_metode FOREIGN KEY (id_metode_pembayaran)
        REFERENCES metode_pembayaran (id_metode_pembayaran) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. DETAIL TRANSAKSI (snapshot nama/harga agar struk lama tidak berubah)
CREATE TABLE detail_transaksi (
    id_detail BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    id_transaksi BIGINT UNSIGNED NOT NULL,
    id_produk BIGINT UNSIGNED NOT NULL,
    nama_produk_snapshot VARCHAR(120) NOT NULL,
    kategori_snapshot VARCHAR(60) NULL,
    qty INT UNSIGNED NOT NULL DEFAULT 1,
    harga_satuan DECIMAL(12,2) NOT NULL DEFAULT 0,
    subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_detail),
    KEY idx_detail_transaksi (id_transaksi),
    KEY idx_detail_produk (id_produk),
    CONSTRAINT fk_detail_transaksi FOREIGN KEY (id_transaksi)
        REFERENCES transaksi (id_transaksi) ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_detail_produk FOREIGN KEY (id_produk)
        REFERENCES produk (id_produk) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ================================================================
-- DATA AWAL
-- Kategori, produk, kasir, promo, dan rincian contoh transaksi diambil
-- dari sheet 3NF / data contoh pada workbook yang dikirim.
-- Metode pembayaran dan akun login adalah data awal agar aplikasi dapat
-- langsung diuji; keduanya tidak tercantum pada workbook normalisasi.
-- ================================================================

INSERT INTO kasir (id_kasir, kode_kasir, nama_kasir, no_hp, status) VALUES
(1, 'C-001', 'Cashier TB Entrop', NULL, 'aktif');

INSERT INTO kategori (id_kategori, nama_kategori) VALUES
(1, 'Menu Utama'),
(2, 'Kustomisasi Karbo'),
(3, 'Kustomisasi Ukuran'),
(4, 'Kustomisasi Telur'),
(5, 'Kustomisasi Ayam'),
(6, 'Minuman');

INSERT INTO produk (id_produk, kode_produk, nama_produk, id_kategori, harga, stok, gambar, is_active) VALUES
(1, 'PRD-001', 'Truffle Chicken Mentai Sauce', 1, 39000, NULL, NULL, 1),
(2, 'PRD-002', 'Pilihan Karbo - Steamed Rice', 2, 0, NULL, NULL, 1),
(3, 'PRD-003', 'Size Mentai - Mentai Regular', 3, 11000, NULL, NULL, 1),
(4, 'PRD-004', 'Pilihan Telur - No Egg', 4, 0, NULL, NULL, 1),
(5, 'PRD-005', 'Pilihan Ayam - Hot Grill Chicken', 5, 1000, NULL, NULL, 1),
(6, 'PRD-006', 'TB Drinks - Pineapple Cloud', 6, 15000, NULL, NULL, 1),
(7, 'PRD-007', 'Chicken with White Cheese Truffle', 1, 39000, NULL, NULL, 1),
(8, 'PRD-008', 'Pilihan Karbo - Upgrade Butter Rice', 2, 7000, NULL, NULL, 1),
(9, 'PRD-009', 'Size WCT - White Cheese Truffle Reg', 3, 11000, NULL, NULL, 1),
(10, 'PRD-010', 'Pilihan Telur - No Egg', 4, 0, NULL, NULL, 1),
(11, 'PRD-011', 'Pilihan Ayam - Crispy Chicken Original', 5, 0, NULL, NULL, 1),
(12, 'PRD-012', 'TB Drinks - Manggo Tea', 6, 12000, NULL, NULL, 1);

-- Pada sheet Excel, nilai diskon promo tercatat Rp27.000.
-- Jenis dibuat nominal agar hasil transaksi contoh tetap tepat Rp108.000.
INSERT INTO promo (id_promo, kode_promo, nama_promo, jenis_diskon, nilai_diskon, minimal_pembelian, tanggal_mulai, tanggal_selesai, status) VALUES
(1, 'PRM-001', 'Promo 20% Soft Openin', 'nominal', 27000, 0, NULL, NULL, 'aktif');

-- Metode default tambahan dari rancangan aplikasi (tidak tercantum pada Excel).
INSERT INTO metode_pembayaran (id_metode_pembayaran, nama_metode, bank, nomor, is_cash, status) VALUES
(1, 'Tunai', NULL, NULL, 1, 'aktif'),
(2, 'Transfer', NULL, NULL, 0, 'aktif');

-- Password awal: admin123 (Admin) dan kasir123 (Kasir).
-- Segera ganti password ini setelah aplikasi mulai digunakan.
INSERT INTO users (id_user, id_kasir, nama_pengguna, username, password, `role`, is_active) VALUES
(1, NULL, 'Administrator Truffle Belly', 'admin', '$2y$12$UOqscta6Q7TIQkSIL3am9eced2nvqXf2KcL2fBBej9NSJLZ33y71u', 'admin', 1),
(2, 1, 'Cashier TB Entrop', 'kasir', '$2y$12$7vI/.Wi1SQHSxXLld03b7.v8ADQU6PD.ypOEeDqNiIv3sC3SCGNMi', 'kasir', 1);

-- Satu contoh transaksi pada workbook: 11/08/2026 pukul 15:36.
-- Excel tidak mencantumkan metode/nominal pembayaran, maka kolom terkait NULL.
INSERT INTO transaksi (
    id_transaksi, no_struk, tanggal, waktu, order_no, order_type, no_antrean,
    id_kasir, nama_kasir_snapshot, id_promo, id_metode_pembayaran,
    subtotal, diskon, total_akhir, jumlah_bayar, kembalian, catatan, status
) VALUES (
    1, 'RDpPRf4', '2026-08-11', '15:36:00', 'P8VQE01', 'Dine In', 43,
    1, 'Cashier TB Entrop', 1, NULL,
    135000, 27000, 108000, NULL, NULL, NULL, 'selesai'
);

INSERT INTO detail_transaksi (
    id_detail, id_transaksi, id_produk, nama_produk_snapshot, kategori_snapshot, qty, harga_satuan, subtotal
) VALUES
(1, 1, 1, 'Truffle Chicken Mentai Sauce', 'Menu Utama', 1, 39000, 39000),
(2, 1, 2, 'Pilihan Karbo - Steamed Rice', 'Kustomisasi Karbo', 1, 0, 0),
(3, 1, 3, 'Size Mentai - Mentai Regular', 'Kustomisasi Ukuran', 1, 11000, 11000),
(4, 1, 4, 'Pilihan Telur - No Egg', 'Kustomisasi Telur', 1, 0, 0),
(5, 1, 5, 'Pilihan Ayam - Hot Grill Chicken', 'Kustomisasi Ayam', 1, 1000, 1000),
(6, 1, 6, 'TB Drinks - Pineapple Cloud', 'Minuman', 1, 15000, 15000),
(7, 1, 7, 'Chicken with White Cheese Truffle', 'Menu Utama', 1, 39000, 39000),
(8, 1, 8, 'Pilihan Karbo - Upgrade Butter Rice', 'Kustomisasi Karbo', 1, 7000, 7000),
(9, 1, 9, 'Size WCT - White Cheese Truffle Reg', 'Kustomisasi Ukuran', 1, 11000, 11000),
(10, 1, 10, 'Pilihan Telur - No Egg', 'Kustomisasi Telur', 1, 0, 0),
(11, 1, 11, 'Pilihan Ayam - Crispy Chicken Original', 'Kustomisasi Ayam', 1, 0, 0),
(12, 1, 12, 'TB Drinks - Manggo Tea', 'Minuman', 1, 12000, 12000);

-- Verifikasi ringkas: subtotal item seharusnya 135000; total akhir 108000.
SELECT
    t.no_struk,
    t.tanggal,
    t.waktu,
    t.order_no,
    t.order_type,
    t.no_antrean,
    t.subtotal,
    t.diskon,
    t.total_akhir,
    COUNT(d.id_detail) AS jumlah_baris_item
FROM transaksi t
LEFT JOIN detail_transaksi d ON d.id_transaksi = t.id_transaksi
WHERE t.no_struk = 'RDpPRf4'
GROUP BY t.id_transaksi;

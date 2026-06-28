-- =====================================================================
--  APLIKASI KASIR / POINT OF SALE (POS) TOKO
--  Struktur Database  -  MySQL / MariaDB
-- =====================================================================
--  Cara pakai:
--    1. Buka phpMyAdmin (XAMPP/MAMP)  ->  tab "Import"  ->  pilih file ini.
--    ATAU lewat terminal:  mysql -u root -p < database.sql
--    2. Setelah itu buka  http://localhost/tugas/setup.php  di browser
--       untuk membuat akun admin.
-- =====================================================================

CREATE DATABASE IF NOT EXISTS pos_toko
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE pos_toko;

-- ---------------------------------------------------------------------
-- Tabel: users  (pengguna / kasir yang bisa login)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nama      VARCHAR(100) NOT NULL,
    username  VARCHAR(50)  NOT NULL UNIQUE,
    password  VARCHAR(255) NOT NULL,           -- disimpan ter-hash (bcrypt)
    role      ENUM('admin','kasir') NOT NULL DEFAULT 'kasir',
    dibuat    TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel: kategori  (kategori produk)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS kategori (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel: produk  (barang yang dijual)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS produk (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    kode        VARCHAR(30)  NOT NULL UNIQUE,
    nama        VARCHAR(120) NOT NULL,
    id_kategori INT NULL,
    harga       INT NOT NULL DEFAULT 0,
    stok        INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_produk_kategori
        FOREIGN KEY (id_kategori) REFERENCES kategori(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel: transaksi  (header / nota penjualan)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS transaksi (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    no_transaksi  VARCHAR(30) NOT NULL UNIQUE,
    tanggal       DATETIME NOT NULL,
    id_user       INT NULL,
    total         INT NOT NULL DEFAULT 0,
    bayar         INT NOT NULL DEFAULT 0,
    kembali       INT NOT NULL DEFAULT 0,
    CONSTRAINT fk_transaksi_user
        FOREIGN KEY (id_user) REFERENCES users(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ---------------------------------------------------------------------
-- Tabel: detail_transaksi  (rincian item tiap transaksi)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS detail_transaksi (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    id_transaksi INT NOT NULL,
    id_produk    INT NULL,
    nama_produk  VARCHAR(120) NOT NULL,   -- disalin agar nota tetap utuh walau produk diubah
    harga        INT NOT NULL,
    qty          INT NOT NULL,
    subtotal     INT NOT NULL,
    CONSTRAINT fk_detail_transaksi
        FOREIGN KEY (id_transaksi) REFERENCES transaksi(id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_detail_produk
        FOREIGN KEY (id_produk) REFERENCES produk(id)
        ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB;

-- =====================================================================
--  DATA CONTOH (seed)
-- =====================================================================
INSERT INTO kategori (nama_kategori) VALUES
    ('Makanan'),
    ('Minuman'),
    ('Kebutuhan Rumah'),
    ('Alat Tulis');

INSERT INTO produk (kode, nama, id_kategori, harga, stok) VALUES
    ('P001', 'Indomie Goreng',        1,  3500, 100),
    ('P002', 'Roti Tawar Sari Roti',  1, 15000,  40),
    ('P003', 'Aqua Botol 600ml',      2,  4000, 120),
    ('P004', 'Teh Botol Sosro',       2,  5000,  80),
    ('P005', 'Kopi Kapal Api Sachet', 2,  2000, 150),
    ('P006', 'Sabun Mandi Lifebuoy',  3,  4500,  60),
    ('P007', 'Pasta Gigi Pepsodent',  3, 12000,  35),
    ('P008', 'Buku Tulis Sidu',       4,  4000,  90),
    ('P009', 'Pulpen Standard',       4,  3000, 200),
    ('P010', 'Penghapus Joyko',       4,  2500, 110);

-- Catatan: data user (admin) dibuat lewat setup.php agar password ter-hash aman.

-- =====================================================
-- Database : db_barbershop_uno
-- Sistem   : Uno Barbershop (Antrean Booking)
-- Catatan  : Kolom password VARCHAR(255) menyimpan HASH bcrypt
--            (bukan plaintext). Panjang hash bcrypt = 60 karakter.
-- =====================================================

CREATE DATABASE IF NOT EXISTS db_barbershop_uno
  CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE db_barbershop_uno;

DROP TABLE IF EXISTS booking;
DROP TABLE IF EXISTS layanan;
DROP TABLE IF EXISTS users;

-- ---------------------------
-- Tabel users
-- ---------------------------
CREATE TABLE users (
  id_user   INT AUTO_INCREMENT PRIMARY KEY,
  nama      VARCHAR(100) NOT NULL,
  email     VARCHAR(100) NOT NULL UNIQUE,      -- email / no. HP
  password  VARCHAR(255) NOT NULL,             -- HASH bcrypt
  role      ENUM('pelanggan','barber','admin') NOT NULL DEFAULT 'pelanggan'
) ENGINE=InnoDB;

-- ---------------------------
-- Tabel layanan
-- ---------------------------
CREATE TABLE layanan (
  id_layanan    INT AUTO_INCREMENT PRIMARY KEY,
  nama_layanan  VARCHAR(100) NOT NULL,
  harga         INT NOT NULL
) ENGINE=InnoDB;

-- ---------------------------
-- Tabel booking
-- ---------------------------
CREATE TABLE booking (
  id_booking       INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan     INT NOT NULL,
  id_layanan       INT NOT NULL,
  id_barber        INT NOT NULL,
  tanggal_booking  DATE NOT NULL,
  waktu_booking    TIME NOT NULL,
  nomor_antrean    INT NOT NULL,
  status           ENUM('Menunggu Antrean','Sedang Dilayani','Selesai')
                   NOT NULL DEFAULT 'Menunggu Antrean',
  CONSTRAINT fk_booking_pelanggan FOREIGN KEY (id_pelanggan) REFERENCES users(id_user)      ON DELETE CASCADE,
  CONSTRAINT fk_booking_layanan   FOREIGN KEY (id_layanan)   REFERENCES layanan(id_layanan) ON DELETE CASCADE,
  CONSTRAINT fk_booking_barber    FOREIGN KEY (id_barber)    REFERENCES users(id_user)      ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------------------------
-- Data awal: layanan
-- ---------------------------
INSERT INTO layanan (nama_layanan, harga) VALUES
('Haircut Regular', 35000),
('Haircut + Keramas', 50000),
('Shaving / Cukur Jenggot', 25000),
('Hair Coloring', 120000),
('Paket Complete (Cut + Shave + Pijat)', 90000);

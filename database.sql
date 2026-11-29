-- ==========================================================
-- Database Scheme: dbcleanluxe
-- Studi Kasus: CleanLuxe - Smart Laundry & Fabric Care
-- Sesuai Modul PBWL (Pemrograman Berbasis Web Lanjutan)
-- ==========================================================

CREATE DATABASE IF NOT EXISTS `dbcleanluxe` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `dbcleanluxe`;

-- 1. Tabel Master Users (Petugas & Administrator)
CREATE TABLE IF NOT EXISTS `tb_users` (
  `user_id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_name` VARCHAR(50) NOT NULL UNIQUE,
  `user_password` VARCHAR(256) NOT NULL,
  `user_namalengkap` VARCHAR(100) NOT NULL,
  `user_aktif` TINYINT(3) NOT NULL DEFAULT 1,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Tabel Master Pelanggan
CREATE TABLE IF NOT EXISTS `tb_pelanggan` (
  `pel_id` INT(11) NOT NULL AUTO_INCREMENT,
  `pel_nama` VARCHAR(100) NOT NULL,
  `pel_alamat` TEXT NOT NULL,
  `pel_hp` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`pel_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 3. Tabel Master Layanan (Paket Cucian & Fabric Care)
CREATE TABLE IF NOT EXISTS `tb_layanan` (
  `lay_id` INT(11) NOT NULL AUTO_INCREMENT,
  `lay_jenis` VARCHAR(100) NOT NULL,
  `lay_harga` INT(11) NOT NULL,
  PRIMARY KEY (`lay_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 4. Tabel Transaksi Cucian
CREATE TABLE IF NOT EXISTS `tb_transaksi` (
  `trans_id` INT(11) NOT NULL AUTO_INCREMENT,
  `trans_id_pelanggan` INT(11) NOT NULL,
  `trans_id_layanan` INT(11) NOT NULL,
  `trans_tgl_masuk` DATE NOT NULL,
  `trans_tgl_selesai` DATE NOT NULL,
  `trans_berat` INT(11) NOT NULL,
  `trans_total` INT(11) NOT NULL,
  `trans_foto` VARCHAR(255) DEFAULT NULL,
  PRIMARY KEY (`trans_id`),
  KEY `fk_trans_pelanggan` (`trans_id_pelanggan`),
  KEY `fk_trans_layanan` (`trans_id_layanan`),
  CONSTRAINT `fk_trans_pelanggan` FOREIGN KEY (`trans_id_pelanggan`) REFERENCES `tb_pelanggan` (`pel_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_trans_layanan` FOREIGN KEY (`trans_id_layanan`) REFERENCES `tb_layanan` (`lay_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- SEED DATA AWAL (Initial Records)
-- --------------------------------------------------------

-- Insert Data Akun Petugas (Password: admin123)
INSERT INTO `tb_users` (`user_id`, `user_name`, `user_password`, `user_namalengkap`, `user_aktif`) VALUES
(1, 'admin', '$2y$10$VgheSh4wTg7x5n0qlHRx8OQTPt0gsNi/JgjffYe6JHR/I1Gj86kY.', 'Administrator CleanLuxe', 1),
(2, 'kasir', '$2y$10$VgheSh4wTg7x5n0qlHRx8OQTPt0gsNi/JgjffYe6JHR/I1Gj86kY.', 'Staff Kasir Operasional', 1)
ON DUPLICATE KEY UPDATE `user_id`=`user_id`;

-- Insert Data Master Layanan Laundry
INSERT INTO `tb_layanan` (`lay_id`, `lay_jenis`, `lay_harga`) VALUES
(1, 'Cuci Komplit Reguler (Cuci + Kering + Setrika)', 8000),
(2, 'Cuci Kering Lipat Express', 6000),
(3, 'Setrika Uap Premium Scent', 5000),
(4, 'Bed Cover King Size & Blanket Care', 25000),
(5, 'Dry Clean Jas & Gaun Mewah (Per Satuan)', 35000),
(6, 'Deep Clean Sepatu & Tas Branded', 45000)
ON DUPLICATE KEY UPDATE `lay_id`=`lay_id`;

-- Insert Data Master Pelanggan (Aan, Ghufron, Imam, Bima, Ali, Alvi, Naila, Putri)
INSERT INTO `tb_pelanggan` (`pel_id`, `pel_nama`, `pel_alamat`, `pel_hp`) VALUES
(1, 'Aan Kurniawan', 'Jl. Setia Budi No. 12, Medan Selayang', '081265438890'),
(2, 'M. Ghufron Habibie', 'Komplek Tasbi II Blok B No. 08, Medan', '082199881234'),
(3, 'Imam Arifin', 'Jl. Dr. Mansyur No. 44, Medan Baru', '081377221144'),
(4, 'Bima Satria', 'Apartemen Podomoro City Tower B-12', '085290114433'),
(5, 'Ali Zulfikar', 'Jl. Ringroad City Walk No. 25, Medan', '081988332211'),
(6, 'Alvi Syahrin', 'Jl. Willem Iskandar No. 89, Medan Tembung', '082344556677'),
(7, 'Naila Azzahra', 'Jl. Kapten Muslim No. 56, Medan Helvetia', '085711223344'),
(8, 'Putri Andini', 'Jl. Jamin Ginting No. 110, Padang Bulan', '081299001122')
ON DUPLICATE KEY UPDATE `pel_nama`=VALUES(`pel_nama`), `pel_alamat`=VALUES(`pel_alamat`), `pel_hp`=VALUES(`pel_hp`);

-- Insert Data Transaksi 7 Hari Terakhir (Dinamis Relatif CURDATE())
INSERT INTO `tb_transaksi` (`trans_id`, `trans_id_pelanggan`, `trans_id_layanan`, `trans_tgl_masuk`, `trans_tgl_selesai`, `trans_berat`, `trans_total`, `trans_foto`) VALUES
(1, 1, 1, DATE_SUB(CURDATE(), INTERVAL 6 DAY), DATE_SUB(CURDATE(), INTERVAL 4 DAY), 5, 40000, NULL),
(2, 2, 4, DATE_SUB(CURDATE(), INTERVAL 5 DAY), DATE_SUB(CURDATE(), INTERVAL 3 DAY), 3, 75000, NULL),
(3, 3, 5, DATE_SUB(CURDATE(), INTERVAL 4 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 4, 140000, NULL),
(4, 4, 1, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 7, 56000, NULL),
(5, 5, 2, DATE_SUB(CURDATE(), INTERVAL 3 DAY), DATE_SUB(CURDATE(), INTERVAL 2 DAY), 5, 30000, NULL),
(6, 6, 6, DATE_SUB(CURDATE(), INTERVAL 2 DAY), CURDATE(), 3, 135000, NULL),
(7, 7, 3, DATE_SUB(CURDATE(), INTERVAL 2 DAY), DATE_SUB(CURDATE(), INTERVAL 1 DAY), 8, 40000, NULL),
(8, 8, 1, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 1 DAY), 6, 48000, NULL),
(9, 1, 4, DATE_SUB(CURDATE(), INTERVAL 1 DAY), DATE_ADD(CURDATE(), INTERVAL 1 DAY), 2, 50000, NULL),
(10, 2, 2, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 1 DAY), 6, 36000, NULL),
(11, 7, 5, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 2, 70000, NULL),
(12, 8, 6, CURDATE(), DATE_ADD(CURDATE(), INTERVAL 2 DAY), 1, 45000, NULL)
ON DUPLICATE KEY UPDATE `trans_id`=`trans_id`;

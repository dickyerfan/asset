-- =====================================================================
-- 14_SETTING_TAHUN_DAN_ROLLOVER.sql
--
-- Menambah:
--   1. mri_setting            -> satu sumber kebenaran "tahun aktif" modul
--   2. mri_kunci.tahun        -> kunci transaksi dapat berlaku per tahun
--
-- Aman dijalankan pada database yang sudah berisi data 2027:
--   - tidak menghapus / mengubah baris data manrisk
--   - baris mri_kunci lama diberi tahun = 0 (berlaku sebagai default global)
--
-- Jalankan sekali:  mysql -uroot asset < 14_setting_tahun_dan_rollover.sql
-- =====================================================================

USE `asset`;

-- ---------------------------------------------------------------------
-- 1. Setting aplikasi (key/value)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mri_setting` (
  `kunci` varchar(50) NOT NULL,
  `nilai` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- Tahun siklus yang sedang aktif. Bisa diubah dari menu Pengaturan.
INSERT INTO `mri_setting` (`kunci`, `nilai`, `keterangan`)
VALUES ('tahun_aktif', '2027', 'Tahun siklus manajemen risiko yang sedang aktif')
ON DUPLICATE KEY UPDATE `kunci` = `kunci`;

-- ---------------------------------------------------------------------
-- 2. Kunci transaksi per tahun
-- ---------------------------------------------------------------------
ALTER TABLE `mri_kunci`
  ADD COLUMN IF NOT EXISTS `tahun` smallint(4) NOT NULL DEFAULT 0 AFTER `kode_kunci`;

-- Baris lama = kunci global (tahun 0). Tahun tertentu dapat menimpa
-- status global tanpa menghilangkan perilaku lama.
ALTER TABLE `mri_kunci` DROP INDEX IF EXISTS `uq_kode_kunci`;
ALTER TABLE `mri_kunci` ADD UNIQUE KEY IF NOT EXISTS `uq_kode_tahun` (`kode_kunci`, `tahun`);

-- ---------------------------------------------------------------------
-- 3. Verifikasi
-- ---------------------------------------------------------------------
SELECT `kunci`, `nilai`, `keterangan` FROM `mri_setting`;
SELECT `kode_kunci`, `tahun`, `status_kunci` FROM `mri_kunci` ORDER BY `id_kunci`;

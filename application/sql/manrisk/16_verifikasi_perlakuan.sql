-- =====================================================================
-- 16_VERIFIKASI_PERLAKUAN.sql
--
-- Menambahkan alur verifikasi rencana perlakuan:
--   DRAFT -> DIAJUKAN -> DISETUJUI / DITOLAK
--
-- Hanya Administrator/Tim Satgas yang memutuskan. Rencana yang sudah ada
-- sebelum migrasi dianggap DISETUJUI agar data baseline tidak tertahan.
-- Rencana baru tetap DRAFT dan harus diajukan oleh unit.
--
-- Aman dijalankan ulang: kolom memakai IF NOT EXISTS dan backfill hanya
-- mengisi jejak audit yang masih kosong.
--
-- Jalankan sekali:
--   mysql -uroot asset < 16_verifikasi_perlakuan.sql
-- =====================================================================

USE `asset`;

-- ---------------------------------------------------------------------
-- 1. Kolom status + jejak audit verifikasi
--
-- Default awal DISETUJUI khusus untuk ADD COLUMN: baris lama otomatis
-- dianggap sudah disetujui. Sesudah itu default diubah menjadi DRAFT
-- sehingga rencana baru wajib melalui verifikasi.
-- ---------------------------------------------------------------------
ALTER TABLE `mri_perlakuan`
  ADD COLUMN IF NOT EXISTS `status_verifikasi` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK')
      NOT NULL DEFAULT 'DISETUJUI' AFTER `status_laksana`,
  ADD COLUMN IF NOT EXISTS `diajukan_at` datetime DEFAULT NULL AFTER `status_verifikasi`,
  ADD COLUMN IF NOT EXISTS `diajukan_by` varchar(100) DEFAULT NULL AFTER `diajukan_at`,
  ADD COLUMN IF NOT EXISTS `verifikasi_at` datetime DEFAULT NULL AFTER `diajukan_by`,
  ADD COLUMN IF NOT EXISTS `verifikasi_by` varchar(100) DEFAULT NULL AFTER `verifikasi_at`,
  ADD COLUMN IF NOT EXISTS `catatan_verifikasi` text DEFAULT NULL AFTER `verifikasi_by`;

ALTER TABLE `mri_perlakuan`
  MODIFY COLUMN `status_verifikasi` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK')
      NOT NULL DEFAULT 'DRAFT';

-- ---------------------------------------------------------------------
-- 2. Backfill jejak audit data lama yang sudah DISETUJUI
-- ---------------------------------------------------------------------
UPDATE `mri_perlakuan`
SET
  `verifikasi_at` = COALESCE(`verifikasi_at`, `modified_at`, `created_at`),
  `verifikasi_by` = COALESCE(NULLIF(`verifikasi_by`, ''), NULLIF(`modified_by`, ''), NULLIF(`created_by`, ''), 'migrasi')
WHERE `status_verifikasi` = 'DISETUJUI'
  AND (`verifikasi_at` IS NULL OR `verifikasi_by` IS NULL OR `verifikasi_by` = '');

-- Ringkasan hasil migrasi (opsional, tampil saat dijalankan manual).
SELECT `status_verifikasi`, COUNT(*) AS jumlah
FROM `mri_perlakuan`
GROUP BY `status_verifikasi`
ORDER BY `status_verifikasi`;

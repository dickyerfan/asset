-- =====================================================================
-- 22_DIPROSES
-- Penanda risiko yang akan dilanjutkan ke analisa & proses lebih lanjut.
-- Tidak semua risiko ditangani: hanya yang ditandai "diproses" (biasanya
-- risiko tinggi) yang muncul di menu Analisa Risiko.
--
-- Idempoten: kolom hanya ditambahkan bila belum ada.
-- =====================================================================
USE `asset`;
SET NAMES utf8mb4;

ALTER TABLE `mri_register`
  ADD COLUMN IF NOT EXISTS `diproses` tinyint(1) NOT NULL DEFAULT 0 AFTER `status_risiko`;

-- ---------------------------------------------------------------------
-- Verifikasi:
--   SHOW COLUMNS FROM mri_register LIKE 'diproses';
-- =====================================================================
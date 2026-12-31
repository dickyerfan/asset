-- =====================================================================
-- 21_TUJUAN_KEGIATAN
-- Melengkapi Formulir Identifikasi Risiko (Lampiran 2 BPKP):
--   * Kegiatan            -> sudah ada (mri_register.kegiatan)
--   * Tujuan Kegiatan     -> kolom baru mri_register.tujuan_kegiatan
--
-- Tujuan Kegiatan berbeda dari Sasaran/KPI:
--   Kegiatan        = proses/aktivitas yang terkena risiko
--   Tujuan Kegiatan = hasil yang ingin dijaga/dicapai dari kegiatan itu
--
-- Kolom bersifat opsional agar data lama tetap sah. Baris lama di-backfill
-- dari sasaran_kpi supaya cetakan Lampiran 2 tidak kosong; unit dapat
-- memperbaikinya lewat form identifikasi.
--
-- Idempoten: kolom hanya ditambahkan bila belum ada.
-- =====================================================================
USE `asset`;
SET NAMES utf8mb4;

ALTER TABLE `mri_register`
  ADD COLUMN IF NOT EXISTS `tujuan_kegiatan` text DEFAULT NULL AFTER `kegiatan`;

UPDATE `mri_register`
SET `tujuan_kegiatan` = `sasaran_kpi`
WHERE (`tujuan_kegiatan` IS NULL OR TRIM(`tujuan_kegiatan`) = '')
  AND `sasaran_kpi` IS NOT NULL
  AND TRIM(`sasaran_kpi`) <> '';

-- ---------------------------------------------------------------------
-- Verifikasi:
--   SHOW COLUMNS FROM mri_register LIKE 'tujuan_kegiatan';
--   SELECT COUNT(*) FROM mri_register WHERE tujuan_kegiatan IS NOT NULL;
-- =====================================================================

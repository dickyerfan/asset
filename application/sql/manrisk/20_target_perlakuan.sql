-- =====================================================================
-- 20_TARGET_PERLAKUAN
-- Melengkapi Formulir 4 BPKP (Rencana Perlakuan Risiko):
--   * Output/Hasil yang diharapkan
--   * Target residual setelah perlakuan: L, D, Nilai (L x D), Level
--
-- Target bersifat opsional: rencana lama tetap sah tanpa target. Bila
-- L dan D diisi, nilai dan level diturunkan otomatis oleh model memakai
-- band mri_tingkat_risiko (bukan di-hardcode).
--
-- PRASYARAT: jalankan setelah 19_skala_5_level.sql.
-- Idempoten: kolom hanya ditambahkan bila belum ada.
-- =====================================================================
USE `asset`;
SET NAMES utf8mb4;

ALTER TABLE `mri_perlakuan`
  ADD COLUMN IF NOT EXISTS `output_hasil` text DEFAULT NULL AFTER `indikator_sukses`,
  ADD COLUMN IF NOT EXISTS `target_l` int(11) DEFAULT NULL AFTER `output_hasil`,
  ADD COLUMN IF NOT EXISTS `target_d` int(11) DEFAULT NULL AFTER `target_l`,
  ADD COLUMN IF NOT EXISTS `target_nilai` int(11) DEFAULT NULL AFTER `target_d`,
  ADD COLUMN IF NOT EXISTS `target_level` varchar(50) DEFAULT NULL AFTER `target_nilai`;

-- ---------------------------------------------------------------------
-- Verifikasi:
--   SHOW COLUMNS FROM mri_perlakuan LIKE 'target%';
--     -> target_l, target_d, target_nilai, target_level
--   SHOW COLUMNS FROM mri_perlakuan LIKE 'output_hasil';
--     -> output_hasil text NULL
-- =====================================================================

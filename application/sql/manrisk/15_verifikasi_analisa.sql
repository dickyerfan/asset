-- =====================================================================
-- 15_VERIFIKASI_ANALISA.sql
--
-- Menambahkan alur verifikasi berjenjang pada mri_analisa:
--   1. status_inherent  : verifikasi identifikasi risiko + skor inherent
--   2. status_residual  : verifikasi kontrol + skor residual
--
-- Status tiap tahap: DRAFT -> DIAJUKAN -> DISETUJUI / DITOLAK
-- Hanya Administrator yang memverifikasi. Data lama yang sudah memiliki
-- nilai skor dianggap DISETUJUI agar tidak memblokir proses yang berjalan.
--
-- Jalankan sekali:
--   mysql -uroot asset < 15_verifikasi_analisa.sql
-- =====================================================================

USE `asset`;

-- ---------------------------------------------------------------------
-- 1. Kolom status + jejak audit per tahap
-- ---------------------------------------------------------------------
ALTER TABLE `mri_analisa`
  ADD COLUMN IF NOT EXISTS `status_inherent` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK')
      NOT NULL DEFAULT 'DRAFT' AFTER `level_inherent`,
  ADD COLUMN IF NOT EXISTS `diajukan_inherent_at` datetime DEFAULT NULL AFTER `status_inherent`,
  ADD COLUMN IF NOT EXISTS `diajukan_inherent_by` varchar(100) DEFAULT NULL AFTER `diajukan_inherent_at`,
  ADD COLUMN IF NOT EXISTS `verifikasi_inherent_at` datetime DEFAULT NULL AFTER `diajukan_inherent_by`,
  ADD COLUMN IF NOT EXISTS `verifikasi_inherent_by` varchar(100) DEFAULT NULL AFTER `verifikasi_inherent_at`,
  ADD COLUMN IF NOT EXISTS `catatan_inherent` text DEFAULT NULL AFTER `verifikasi_inherent_by`,
  ADD COLUMN IF NOT EXISTS `status_residual` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK')
      NOT NULL DEFAULT 'DRAFT' AFTER `level_residual`,
  ADD COLUMN IF NOT EXISTS `diajukan_residual_at` datetime DEFAULT NULL AFTER `status_residual`,
  ADD COLUMN IF NOT EXISTS `diajukan_residual_by` varchar(100) DEFAULT NULL AFTER `diajukan_residual_at`,
  ADD COLUMN IF NOT EXISTS `verifikasi_residual_at` datetime DEFAULT NULL AFTER `diajukan_residual_by`,
  ADD COLUMN IF NOT EXISTS `verifikasi_residual_by` varchar(100) DEFAULT NULL AFTER `verifikasi_residual_at`,
  ADD COLUMN IF NOT EXISTS `catatan_residual` text DEFAULT NULL AFTER `verifikasi_residual_by`;

-- ---------------------------------------------------------------------
-- 2. Indeks untuk antrean verifikasi
-- ---------------------------------------------------------------------
ALTER TABLE `mri_analisa`
  ADD KEY IF NOT EXISTS `idx_status_inherent` (`status_inherent`),
  ADD KEY IF NOT EXISTS `idx_status_residual` (`status_residual`);

-- ---------------------------------------------------------------------
-- 3. Backfill data lama: nilai yang sudah ada dianggap sudah diverifikasi
-- ---------------------------------------------------------------------
UPDATE `mri_analisa`
SET
  `status_inherent`      = 'DISETUJUI',
  `verifikasi_inherent_at` = COALESCE(`modified_at`, `created_at`),
  `verifikasi_inherent_by` = COALESCE(NULLIF(`modified_by`, ''), `created_by`, 'seed')
WHERE `nilai_inherent` IS NOT NULL
  AND `status_inherent` = 'DRAFT';

UPDATE `mri_analisa`
SET
  `status_residual`      = 'DISETUJUI',
  `verifikasi_residual_at` = COALESCE(`modified_at`, `created_at`),
  `verifikasi_residual_by` = COALESCE(NULLIF(`modified_by`, ''), `created_by`, 'seed')
WHERE `nilai_residual` IS NOT NULL
  AND `status_residual` = 'DRAFT';

-- ---------------------------------------------------------------------
-- 4. Verifikasi
-- ---------------------------------------------------------------------
SELECT
  `status_inherent`,
  `status_residual`,
  COUNT(*) AS jumlah
FROM `mri_analisa`
GROUP BY `status_inherent`, `status_residual`;

-- =====================================================================
-- 12_KONTROL_EFEKTIVITAS
-- Menyesuaikan analisis risiko dengan Formulir 3.a Lampiran Pedoman MR
-- PDAM (BPKP): pengendalian yang sudah ada dicatat uraiannya, desainnya
-- (A/T), dan efektivitasnya (TE/KE/E).
--
-- Kolom `memadai` (Memadai/Belum Memadai) TETAP dipertahankan agar kode
-- lama dan data historis tidak rusak. Kolom baru ini menjadi rincian
-- efektivitas yang dipakai formulir BPKP dan tampilan aplikasi.
--
-- Pemetaan awal (dapat diubah lewat form Analisa):
--   kontrol Ada + Memadai        -> E  (Efektif)
--   kontrol Ada + Belum Memadai  -> KE (Kurang Efektif)
--   kontrol Tidak                -> NULL (tidak ada pengendalian)
--
-- Aman dijalankan berulang: hanya mengisi baris yang masih NULL.
-- =====================================================================

USE `asset`;

ALTER TABLE `mri_analisa`
  ADD COLUMN IF NOT EXISTS `kontrol_efektivitas` enum('TE','KE','E') DEFAULT NULL AFTER `memadai`;

UPDATE `mri_analisa`
SET `kontrol_efektivitas` = CASE
    WHEN `kontrol_ada` = 'Ada' AND `memadai` = 'Memadai' THEN 'E'
    WHEN `kontrol_ada` = 'Ada' THEN 'KE'
    ELSE NULL
  END
WHERE `kontrol_efektivitas` IS NULL;

SELECT 'tanpa_pengendalian' AS `kelompok`, COUNT(*) AS `jumlah`
FROM `mri_analisa`
WHERE `kontrol_ada` = 'Tidak';

SELECT `kontrol_efektivitas` AS `efektivitas`, COUNT(*) AS `jumlah`
FROM `mri_analisa`
GROUP BY `kontrol_efektivitas`
ORDER BY `efektivitas`;

-- ---------------------------------------------------------------------
-- Catatan review per indikator.
-- Dipakai reviewer/SPI untuk menandai angka (realisasi) mana yang salah
-- saat evaluasi dikembalikan (REVISION) ke UPK.
--
-- Jalankan sekali pada database yang sudah ada:
--   mysql -u root asset < application/sql/monev/02_catatan_review_indikator.sql
-- ---------------------------------------------------------------------

ALTER TABLE `mv_evaluasi_detail`
  ADD COLUMN `catatan_review` text NULL AFTER `analisis`;

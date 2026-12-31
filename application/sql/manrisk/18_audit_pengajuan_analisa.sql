-- 18 · Audit pengajuan & penarikan verifikasi analisa
--     catatan_pengajuan_* : catatan unit saat mengajukan (opsional)
--     ditarik_*_at/by     : jejak unit menarik pengajuan (DIAJUKAN -> DRAFT)
--
-- Catatan: alur verifikasi tetap dua tahap (inherent & residual):
--   DRAFT -> DIAJUKAN -> DISETUJUI/DITOLAK
-- Penarikan hanya untuk status DIAJUKAN selama Administrator belum memutuskan.
-- Pengajuan hanya oleh unit (UPK/PIC); Administrator memverifikasi.

ALTER TABLE `mri_analisa`
  ADD COLUMN IF NOT EXISTS `catatan_pengajuan_inherent` text DEFAULT NULL AFTER `catatan_inherent`,
  ADD COLUMN IF NOT EXISTS `ditarik_inherent_at` datetime DEFAULT NULL AFTER `catatan_pengajuan_inherent`,
  ADD COLUMN IF NOT EXISTS `ditarik_inherent_by` varchar(100) DEFAULT NULL AFTER `ditarik_inherent_at`,
  ADD COLUMN IF NOT EXISTS `catatan_pengajuan_residual` text DEFAULT NULL AFTER `catatan_residual`,
  ADD COLUMN IF NOT EXISTS `ditarik_residual_at` datetime DEFAULT NULL AFTER `catatan_pengajuan_residual`,
  ADD COLUMN IF NOT EXISTS `ditarik_residual_by` varchar(100) DEFAULT NULL AFTER `ditarik_residual_at`;

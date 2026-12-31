-- 17 · Audit pengajuan & penarikan verifikasi perlakuan
--     catatan_pengajuan : alasan bila Administrator mengajukan atas nama unit
--     ditarik_at/by     : jejak unit menarik pengajuan (DIAJUKAN -> DRAFT)
--
-- Catatan: verifikasi tetap dua langkah (DRAFT -> DIAJUKAN -> DISETUJUI/DITOLAK).
-- Penarikan hanya untuk status DIAJUKAN selama Administrator belum memutuskan.

ALTER TABLE `mri_perlakuan`
  ADD COLUMN `catatan_pengajuan` text DEFAULT NULL AFTER `catatan_verifikasi`,
  ADD COLUMN `ditarik_at` datetime DEFAULT NULL AFTER `catatan_pengajuan`,
  ADD COLUMN `ditarik_by` varchar(100) DEFAULT NULL AFTER `ditarik_at`;

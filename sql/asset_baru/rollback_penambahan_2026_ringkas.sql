-- =====================================================================
-- PEMBATALAN IMPORT PENAMBAHAN ASET 2026 (VERSI RINGKAS)
-- ---------------------------------------------------------------------
-- Menghapus 279 aset hasil import AST-2996 s.d. AST-3274 beserta baris
-- buku besar 2026-nya. Hanya baris dengan asal/created_by 'impor'.
--
-- Jangan jalankan bila aset tersebut sudah dipakai transaksi lain.
-- =====================================================================

SET NAMES utf8mb4;

START TRANSACTION;

-- 1. Hapus buku besar 2026 milik aset hasil import.
DELETE t
FROM asset_baru_tahun t
JOIN asset_baru_master m ON m.id_asset = t.id_asset
WHERE t.tahun = 2026
  AND m.kode_asset BETWEEN 'AST-2996' AND 'AST-3274'
  AND m.asal = 'IMPOR'
  AND m.created_by = 'impor';

-- 2. Hapus data induk aset hasil import.
DELETE FROM asset_baru_master
WHERE kode_asset BETWEEN 'AST-2996' AND 'AST-3274'
  AND asal = 'IMPOR'
  AND created_by = 'impor';

COMMIT;

-- Verifikasi: jumlah aset harus kembali ke angka sebelum import.
SELECT COUNT(*) AS total_aset FROM asset_baru_master;
SELECT COUNT(*) AS total_buku_2026 FROM asset_baru_tahun WHERE tahun = 2026;

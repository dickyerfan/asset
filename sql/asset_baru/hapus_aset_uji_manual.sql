-- =====================================================================
-- PEMBERSIH ASET UJI HASIL INPUT MANUAL
-- ---------------------------------------------------------------------
-- Dipakai SETELAH tes input manual 1-2 aset, dan SEBELUM menjalankan
-- import_penambahan_2026_ringkas.sql.
--
-- Kriterianya: asal = 'INPUT'. Hanya aset yang diinput lewat aplikasi
-- yang punya nilai ini. Seluruh 2.995 aset lama ber-asal 'IMPOR',
-- begitu juga 279 aset hasil import, sehingga tidak akan tersentuh.
--
-- PERHATIAN:
--   1. Jalankan bagian PREVIEW dulu. Pastikan yang muncul memang hanya
--      aset uji Anda (kode AST-2996, AST-2997, dst).
--   2. Lebih aman menghapus lewat tombol Hapus di aplikasi (menu Aset
--      Tetap), karena otomatis membersihkan jurnal dan amortisasi.
--   3. Jangan jalankan skrip ini setelah Tutup Buku 2026.
--   4. Setelah skrip ini, asal='INPUT' harus 0 baris sebelum import.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- PREVIEW: lihat dulu calon yang akan dihapus
-- ---------------------------------------------------------------------
SELECT id_asset, kode_asset, nama_asset, tanggal, harga_perolehan, asal, created_by
FROM asset_baru_master
WHERE asal = 'INPUT'
ORDER BY kode_asset;

-- ---------------------------------------------------------------------
-- HAPUS (jalankan hanya bila hasil PREVIEW sudah benar)
-- ---------------------------------------------------------------------

START TRANSACTION;

-- 1. Buku besar milik aset uji (kalau sudah terbentuk).
DELETE t
FROM asset_baru_tahun t
JOIN asset_baru_master m ON m.id_asset = t.id_asset
WHERE m.asal = 'INPUT';

-- 2. Data induk aset uji.
DELETE FROM asset_baru_master
WHERE asal = 'INPUT';

COMMIT;

-- ---------------------------------------------------------------------
-- VERIFIKASI
-- Sebelum import, hasilnya harus kembali seperti semula:
--   total_aset       = 2.995
--   total_buku_2026  = 2.995
--   sisa_input       = 0
-- ---------------------------------------------------------------------
SELECT COUNT(*) AS total_aset FROM asset_baru_master;
SELECT COUNT(*) AS total_buku_2026 FROM asset_baru_tahun WHERE tahun = 2026;
SELECT COUNT(*) AS sisa_input FROM asset_baru_master WHERE asal = 'INPUT';

-- Opsional: bersihkan jejak log TAMBAH/HAPUS dari tes.
-- Biarkan tetap ada kalau ingin menyimpan jejak audit.
-- DELETE FROM asset_baru_log WHERE aksi IN ('TAMBAH', 'HAPUS')
--   AND waktu >= '2026-11-24 00:00:00';

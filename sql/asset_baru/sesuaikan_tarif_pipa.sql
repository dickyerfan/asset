-- =====================================================================
-- PENYESUAIAN SARAN TARIF: PIPA TRANSMISI DAN DISTRIBUSI
-- ---------------------------------------------------------------------
-- Tujuan:
--   Default klasifikasi untuk kelompok "Pipa Transmisi dan Distribusi"
--   diubah dari:
--     Bukan Bangunan - Kelompok 2  (8 tahun, 25%)
--   menjadi:
--     Bukan Bangunan - Kelompok 3  (16 tahun, 12,5%)
--
-- Sifat perubahan:
--   HANYA mengubah tabel referensi saran (asset_baru_tarif_kelompok).
--   TIDAK menyentuh asset_baru_master, sehingga:
--     - umur/tarif aset lama tidak berubah;
--     - penyusutan tahun-tahun sebelumnya tidak berubah;
--     - perubahan hanya terasa saat menambah aset baru (saran otomatis).
--
-- Catatan:
--   Mapping ini hanya dibaca oleh form Tambah/Sunting Aset dan halaman
--   Referensi. Mesin penyusutan memakai kolom umur/tarif yang tersimpan
--   di masing-masing aset, bukan mapping ini.
--
--   id_tarif tujuan dicari dari nama klasifikasi, bukan di-hardcode,
--   supaya aman bila id_tarif di server berbeda.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- TENTUKAN ID TARIF TUJUAN
--   id_tarif_tujuan harus 6 di database ini (16 tahun / 12,5%).
--   Bila NULL, skrip tidak akan mengubah apa pun.
-- ---------------------------------------------------------------------
SET @id_tarif_tujuan = (
    SELECT id_tarif
    FROM asset_baru_tarif
    WHERE klasifikasi = 'Bukan Bangunan - Kelompok 3'
      AND UPPER(metode) = 'SM'
    LIMIT 1
);

SELECT @id_tarif_tujuan AS id_tarif_tujuan;

-- ---------------------------------------------------------------------
-- PREVIEW SEBELUM PERUBAHAN
--   mapping_lama   : harus menunjuk id_tarif 5 (8 tahun / 25%)
--   klasifikasi    : harus "Bukan Bangunan - Kelompok 3"
--   aset_pipa      : jumlah dan total aset harus sama setelah update
-- ---------------------------------------------------------------------
SELECT tk.id, tk.golongan, tk.kelompok, tk.id_tarif,
       t.klasifikasi, t.umur, t.tarif_gl, t.tarif_sm, t.metode
FROM asset_baru_tarif_kelompok tk
LEFT JOIN asset_baru_tarif t ON t.id_tarif = tk.id_tarif
WHERE tk.golongan = 'Instalasi Transmisi & Distribusi'
  AND tk.kelompok = 'Pipa Transmisi dan Distribusi';

SELECT id_tarif, klasifikasi, umur, tarif_gl, tarif_sm, metode, aktif
FROM asset_baru_tarif
WHERE id_tarif = @id_tarif_tujuan;

SELECT COUNT(*)             AS jumlah_aset_pipa,
       SUM(harga_perolehan) AS total_harga_perolehan,
       SUM(umur)            AS jumlah_umur,
       SUM(tarif)           AS jumlah_tarif
FROM asset_baru_master
WHERE golongan = 'Instalasi Transmisi & Distribusi'
  AND kelompok = 'Pipa Transmisi dan Distribusi';

START TRANSACTION;

-- 1. Ubah saran default menjadi 16 tahun / 12,5%.
--    Hanya 1 baris; varian "UPK Bondowoso" sudah memakai klasifikasi yang sama.
UPDATE asset_baru_tarif_kelompok
SET id_tarif = @id_tarif_tujuan
WHERE golongan = 'Instalasi Transmisi & Distribusi'
  AND kelompok = 'Pipa Transmisi dan Distribusi'
  AND @id_tarif_tujuan IS NOT NULL
  AND (id_tarif IS NULL OR id_tarif <> @id_tarif_tujuan);

COMMIT;

-- ---------------------------------------------------------------------
-- VERIFIKASI SESUDAH PERUBAHAN
--   mapping_baru        : id_tarif harus sama dengan id_tarif_tujuan
--   aset_pipa_sesudah   : harus sama dengan preview di atas
--   aset_pipa_per_umur  : aset lama tetap pada umur/tarif aslinya
-- ---------------------------------------------------------------------
SELECT tk.id, tk.golongan, tk.kelompok, tk.id_tarif,
       t.klasifikasi, t.umur, t.tarif_sm, t.metode
FROM asset_baru_tarif_kelompok tk
JOIN asset_baru_tarif t ON t.id_tarif = tk.id_tarif
WHERE tk.golongan = 'Instalasi Transmisi & Distribusi'
  AND tk.kelompok = 'Pipa Transmisi dan Distribusi';

SELECT COUNT(*)             AS aset_pipa_sesudah,
       SUM(harga_perolehan) AS total_harga_perolehan_sesudah,
       SUM(umur)            AS jumlah_umur_sesudah,
       SUM(tarif)           AS jumlah_tarif_sesudah
FROM asset_baru_master
WHERE golongan = 'Instalasi Transmisi & Distribusi'
  AND kelompok = 'Pipa Transmisi dan Distribusi';

SELECT umur, tarif, COUNT(*) AS jumlah
FROM asset_baru_master
WHERE golongan = 'Instalasi Transmisi & Distribusi'
  AND kelompok = 'Pipa Transmisi dan Distribusi'
GROUP BY umur, tarif
ORDER BY umur;

-- ---------------------------------------------------------------------
-- ROLLBACK (bila diperlukan):
-- UPDATE asset_baru_tarif_kelompok
-- SET id_tarif = 5
-- WHERE golongan = 'Instalasi Transmisi & Distribusi'
--   AND kelompok = 'Pipa Transmisi dan Distribusi';
-- ---------------------------------------------------------------------

-- =====================================================================
-- 19_SKALA_5_LEVEL
-- Menyesuaikan skala level risiko aplikasi dengan Pedoman MR PDAM (BPKP):
--   Sangat Rendah  1 - 5    dapat diterima
--   Rendah         6 - 11   dapat diterima
--   Sedang        12 - 15   tidak dapat diterima, monitoring
--   Tinggi        16 - 19   tidak dapat diterima, penanganan
--   Sangat Tinggi 20 - 25   penanganan prioritas
--
-- Ambang diambil dari kertas kerja BPKP "KK Profil Risiko Perusahaan oleh
-- Tim Fungsi Risiko" (sheet Matriks Risiko). Skor tetap L x D (1..25);
-- yang berubah hanya jumlah dan nama band, bukan cara menghitung skor.
--
-- PRASYARAT: jalankan setelah 06_skala_3_level.sql (skala 3 level aktif).
-- Skrip ini idempoten: aman dijalankan berulang.
-- =====================================================================
USE `asset`;
SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- 0. Backup kondisi lama (sekali; tidak menimpa backup yang sudah ada).
--    Diletakkan di luar transaksi karena DDL menyebabkan implicit commit.
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mri_tingkat_risiko_bak_5level` AS
SELECT * FROM `mri_tingkat_risiko`;

START TRANSACTION;

-- ---------------------------------------------------------------------
-- 1. Bentuk lima band.
--    Bila tabel belum berisi tepat 5 band BPKP (mis. masih skala 3 level
--    hasil migrasi 06, atau skala lama 4 level), seluruh band diganti
--    dengan lima band baku di bawah. Bila sudah tepat, langkah ini
--    dilewati sehingga skrip aman dijalankan berulang.
-- ---------------------------------------------------------------------
SET @bpkp5 := (
    SELECT COUNT(*) FROM `mri_tingkat_risiko`
    WHERE `status` = 1 AND (
           (`nama_tingkat` = 'Sangat Rendah' AND `skor_min` = 1  AND `skor_max` = 5)
        OR (`nama_tingkat` = 'Rendah'        AND `skor_min` = 6  AND `skor_max` = 11)
        OR (`nama_tingkat` = 'Sedang'        AND `skor_min` = 12 AND `skor_max` = 15)
        OR (`nama_tingkat` = 'Tinggi'        AND `skor_min` = 16 AND `skor_max` = 19)
        OR (`nama_tingkat` = 'Sangat Tinggi' AND `skor_min` = 20 AND `skor_max` = 25)
    )
);

DELETE FROM `mri_tingkat_risiko` WHERE @bpkp5 <> 5;

INSERT INTO `mri_tingkat_risiko`
  (`urut_tampil`,`nama_tingkat`,`skor_min`,`skor_max`,`warna`,`aksi`,`deskripsi`,`status`,`created_at`,`created_by`)
SELECT 1,'Sangat Rendah',1,5,'#16a34a','Accept',
       '1-Sangat Rendah (1-5): Dapat diterima, monitor rutin',1,NOW(),'migrasi_19'
WHERE @bpkp5 <> 5;

INSERT INTO `mri_tingkat_risiko`
  (`urut_tampil`,`nama_tingkat`,`skor_min`,`skor_max`,`warna`,`aksi`,`deskripsi`,`status`,`created_at`,`created_by`)
SELECT 2,'Rendah',6,11,'#22c55e','Accept',
       '2-Rendah (6-11): Dapat diterima, tetap dipantau',1,NOW(),'migrasi_19'
WHERE @bpkp5 <> 5;

INSERT INTO `mri_tingkat_risiko`
  (`urut_tampil`,`nama_tingkat`,`skor_min`,`skor_max`,`warna`,`aksi`,`deskripsi`,`status`,`created_at`,`created_by`)
SELECT 3,'Sedang',12,15,'#eab308','Monitor',
       '3-Sedang (12-15): Tidak dapat diterima, monitoring berkala',1,NOW(),'migrasi_19'
WHERE @bpkp5 <> 5;

INSERT INTO `mri_tingkat_risiko`
  (`urut_tampil`,`nama_tingkat`,`skor_min`,`skor_max`,`warna`,`aksi`,`deskripsi`,`status`,`created_at`,`created_by`)
SELECT 4,'Tinggi',16,19,'#f97316','Treat',
       '4-Tinggi (16-19): Tidak dapat diterima, penanganan selanjutnya',1,NOW(),'migrasi_19'
WHERE @bpkp5 <> 5;

INSERT INTO `mri_tingkat_risiko`
  (`urut_tampil`,`nama_tingkat`,`skor_min`,`skor_max`,`warna`,`aksi`,`deskripsi`,`status`,`created_at`,`created_by`)
SELECT 5,'Sangat Tinggi',20,25,'#dc2626','Treat',
       '5-Sangat Tinggi (20-25): Penanganan prioritas, notifikasi direksi',1,NOW(),'migrasi_19'
WHERE @bpkp5 <> 5;

-- ---------------------------------------------------------------------
-- 2. Hitung ulang level yang sudah tersimpan, memakai band di atas.
--    Hanya baris yang berubah yang disentuh.
-- ---------------------------------------------------------------------
UPDATE `mri_analisa` a
JOIN `mri_tingkat_risiko` t
  ON t.`status` = 1
 AND a.`nilai_inherent` BETWEEN t.`skor_min` AND t.`skor_max`
SET a.`level_inherent` = t.`nama_tingkat`,
    a.`modified_at`    = NOW(),
    a.`modified_by`    = 'migrasi_19'
WHERE a.`nilai_inherent` IS NOT NULL
  AND NOT (a.`level_inherent` <=> t.`nama_tingkat`);

UPDATE `mri_analisa` a
JOIN `mri_tingkat_risiko` t
  ON t.`status` = 1
 AND a.`nilai_residual` BETWEEN t.`skor_min` AND t.`skor_max`
SET a.`level_residual` = t.`nama_tingkat`,
    a.`modified_at`    = NOW(),
    a.`modified_by`    = 'migrasi_19'
WHERE a.`nilai_residual` IS NOT NULL
  AND NOT (a.`level_residual` <=> t.`nama_tingkat`);

UPDATE `mri_evaluasi` e
JOIN `mri_tingkat_risiko` t
  ON t.`status` = 1
 AND e.`nilai_evaluasi` BETWEEN t.`skor_min` AND t.`skor_max`
SET e.`level_evaluasi` = t.`nama_tingkat`,
    e.`modified_at`    = NOW(),
    e.`modified_by`    = 'migrasi_19'
WHERE e.`level_evaluasi` IS NULL
   OR NOT (e.`level_evaluasi` <=> t.`nama_tingkat`);

-- Rekomendasi band ikut aksi level baru. Keputusan yang sudah diambil
-- TIDAK diubah; yang berubah hanya tandanya bila belum pernah ditinjau.
UPDATE `mri_evaluasi` e
JOIN `mri_tingkat_risiko` t
  ON t.`status` = 1
 AND e.`nilai_evaluasi` BETWEEN t.`skor_min` AND t.`skor_max`
SET e.`keputusan_band` = t.`aksi`,
    e.`status_review`  = CASE
        WHEN e.`keputusan` <> t.`aksi` AND e.`status_review` = 'SESUAI' THEN 'PERLU_REVIEW'
        ELSE e.`status_review` END
WHERE e.`keputusan_band` IS NULL
   OR NOT (e.`keputusan_band` <=> t.`aksi`);

UPDATE `mri_riwayat_skor` r
JOIN `mri_tingkat_risiko` t
  ON t.`status` = 1
 AND r.`nilai_inherent` BETWEEN t.`skor_min` AND t.`skor_max`
SET r.`level_inherent` = t.`nama_tingkat`
WHERE r.`nilai_inherent` IS NOT NULL
  AND NOT (r.`level_inherent` <=> t.`nama_tingkat`);

UPDATE `mri_riwayat_skor` r
JOIN `mri_tingkat_risiko` t
  ON t.`status` = 1
 AND r.`nilai_residual` BETWEEN t.`skor_min` AND t.`skor_max`
SET r.`level_residual` = t.`nama_tingkat`
WHERE r.`nilai_residual` IS NOT NULL
  AND NOT (r.`level_residual` <=> t.`nama_tingkat`);

COMMIT;

-- ---------------------------------------------------------------------
-- Verifikasi (hasil yang diharapkan):
--   SELECT nama_tingkat, skor_min, skor_max FROM mri_tingkat_risiko
--    WHERE status=1 ORDER BY urut_tampil;
--     -> 5 baris: 1-5, 6-11, 12-15, 16-19, 20-25
--   SELECT SUM(skor_max - skor_min + 1) FROM mri_tingkat_risiko WHERE status=1;
--     -> 25
--   SELECT COUNT(*) FROM mri_analisa a
--    WHERE a.nilai_inherent IS NOT NULL AND a.level_inherent IS NOT NULL
--      AND a.level_inherent <> (SELECT nama_tingkat FROM mri_tingkat_risiko t
--            WHERE t.status=1 AND a.nilai_inherent BETWEEN t.skor_min AND t.skor_max);
--     -> 0
-- =====================================================================

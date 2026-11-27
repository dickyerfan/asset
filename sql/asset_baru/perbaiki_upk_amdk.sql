-- =====================================================================
-- PENYERAGAMAN NAMA UPK AMDK
-- ---------------------------------------------------------------------
-- Temuan:
--   asset_baru_master.upk  -> 86 aset memakai "UPK A M D K" (sudah seragam)
--   asset_baru_upk         -> 1 baris referensi memakai "A M D K" (tidak seragam)
--
-- Akibat sebelum diperbaiki:
--   - Pilihan filter UPK "A M D K" tidak menemukan aset apa pun.
--   - Urutan UPK AMDK jatuh ke posisi paling bawah (bukan urutan 16).
--   - Form tambah aset menawarkan "A M D K", sehingga bisa menambah
--     varian penulisan baru yang memecah laporan per UPK.
--
-- Sesudah skrip ini: referensi memakai "UPK A M D K", sama dengan data
-- master dan sama dengan konstanta di kode aplikasi.
-- =====================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------------
-- PREVIEW: harus menunjuk 1 baris referensi dan 86 aset master
-- ---------------------------------------------------------------------
SELECT 'referensi' AS sumber, id_upk AS id, nama_upk AS nilai
FROM asset_baru_upk
WHERE UPPER(REPLACE(nama_upk, ' ', '')) IN ('AMDK', 'UPKAMDK')
  AND nama_upk <> 'UPK A M D K';

SELECT 'master' AS sumber, COUNT(*) AS jumlah
FROM asset_baru_master
WHERE UPPER(REPLACE(upk, ' ', '')) IN ('AMDK', 'UPKAMDK')
  AND upk <> 'UPK A M D K';

START TRANSACTION;

-- 1. Samakan referensi UPK.
UPDATE asset_baru_upk
SET nama_upk = 'UPK A M D K'
WHERE UPPER(REPLACE(nama_upk, ' ', '')) IN ('AMDK', 'UPKAMDK')
  AND nama_upk <> 'UPK A M D K';

-- 2. Jaring pengaman: samakan juga master bila ada varian lain.
--    Saat ini 0 baris, jadi tidak ada data yang berubah.
UPDATE asset_baru_master
SET upk = 'UPK A M D K'
WHERE UPPER(REPLACE(upk, ' ', '')) IN ('AMDK', 'UPKAMDK')
  AND upk <> 'UPK A M D K';

COMMIT;

-- ---------------------------------------------------------------------
-- VERIFIKASI
--   referensi_amdk      = 1  (nama "UPK A M D K")
--   varian_tersisa      = 0
--   aset_amdk           = 86
-- ---------------------------------------------------------------------
SELECT COUNT(*) AS referensi_amdk
FROM asset_baru_upk
WHERE UPPER(REPLACE(nama_upk, ' ', '')) = 'UPKAMDK';

SELECT COUNT(*) AS varian_tersisa
FROM asset_baru_upk
WHERE UPPER(REPLACE(nama_upk, ' ', '')) IN ('AMDK', 'UPKAMDK')
  AND nama_upk <> 'UPK A M D K';

SELECT COUNT(*) AS aset_amdk
FROM asset_baru_master
WHERE UPPER(REPLACE(upk, ' ', '')) = 'UPKAMDK';

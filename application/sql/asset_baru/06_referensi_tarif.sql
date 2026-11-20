-- Referensi tarif penyusutan aset tetap (asset_baru)
-- Sumber klasifikasi: SK Direktur No. 188/35/430.12/2022 (sheet REF).
-- Jalankan setelah 01_schema.sql dan setelah data master aset terisi.
-- Aman dijalankan berulang: memakai CREATE TABLE IF NOT EXISTS dan
-- INSERT ... ON DUPLICATE KEY UPDATE.

SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `asset_baru_tarif` (
  `id_tarif` int(11) NOT NULL AUTO_INCREMENT,
  `klasifikasi` varchar(100) NOT NULL,
  `umur` tinyint(4) NOT NULL DEFAULT 0,
  `tarif_gl` decimal(6,3) NOT NULL DEFAULT 0.000,
  `tarif_sm` decimal(6,3) DEFAULT NULL,
  `metode` varchar(6) NOT NULL DEFAULT 'GL',
  `keterangan` varchar(255) DEFAULT NULL,
  `urutan` smallint(6) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_tarif`),
  UNIQUE KEY `uniq_klasifikasi` (`klasifikasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `asset_baru_tarif_kelompok` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `golongan` varchar(60) NOT NULL,
  `kelompok` varchar(100) NOT NULL,
  `id_tarif` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_golongan_kelompok` (`golongan`,`kelompok`),
  KEY `idx_id_tarif` (`id_tarif`),
  CONSTRAINT `fk_tarif_kelompok` FOREIGN KEY (`id_tarif`)
    REFERENCES `asset_baru_tarif` (`id_tarif`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `asset_baru_tarif`
  (`id_tarif`, `klasifikasi`, `umur`, `tarif_gl`, `tarif_sm`, `metode`, `keterangan`, `urutan`, `aktif`)
VALUES
  (1, 'Tanah dan Hak Atas Tanah', 0, 0.000, NULL, 'TIDAK', 'Tidak disusutkan.', 1, 1),
  (2, 'Bangunan Permanen', 20, 5.000, NULL, 'GL', 'Garis lurus 5% per tahun.', 2, 1),
  (3, 'Bangunan Non Permanen', 10, 10.000, NULL, 'GL', 'Garis lurus 10% per tahun.', 3, 1),
  (4, 'Bukan Bangunan - Kelompok 1', 4, 25.000, 50.000, 'SM', 'Saldo menurun 50% per tahun.', 4, 1),
  (5, 'Bukan Bangunan - Kelompok 2', 8, 12.500, 25.000, 'SM', 'Saldo menurun 25% per tahun.', 5, 1),
  (6, 'Bukan Bangunan - Kelompok 3', 16, 6.250, 12.500, 'SM', 'Saldo menurun 12,5% per tahun.', 6, 1),
  (7, 'Bukan Bangunan - Kelompok 4', 20, 5.000, 10.000, 'SM', 'Saldo menurun 10% per tahun.', 7, 1)
ON DUPLICATE KEY UPDATE
  `klasifikasi` = VALUES(`klasifikasi`),
  `umur`        = VALUES(`umur`),
  `tarif_gl`    = VALUES(`tarif_gl`),
  `tarif_sm`    = VALUES(`tarif_sm`),
  `metode`      = VALUES(`metode`),
  `keterangan`  = VALUES(`keterangan`),
  `urutan`      = VALUES(`urutan`),
  `aktif`       = VALUES(`aktif`);

-- Default klasifikasi per pasangan golongan + kelompok.
-- Diambil dari kombinasi yang paling banyak dipakai pada data master.
-- Nilainya hanya saran di form; dapat diubah Admin/Keuangan di halaman
-- Referensi Tarif.
INSERT INTO `asset_baru_tarif_kelompok` (`golongan`, `kelompok`, `id_tarif`) VALUES
  ('Bangunan/Gedung', 'Bangunan Bengkel', 2),
  ('Bangunan/Gedung', 'Bangunan Gedung Peralatan', 2),
  ('Bangunan/Gedung', 'Bangunan Kantor', 2),
  ('Bangunan/Gedung', 'Bangunan Laboratorium', 2),
  ('Bangunan/Gedung', 'Instalasi Umum Lainnya', 2),
  ('Instalasi Pengolahan Air', 'Alat-alat Pengolahan air', 5),
  ('Instalasi Pengolahan Air', 'Bangunan dan Perbaikannya', 2),
  ('Instalasi Pengolahan Air', 'Instalasi Pengolahan Air Lainnya', 6),
  ('Instalasi Pengolahan Air', 'Resevoir/Penampungan Air', 7),
  ('Instalasi Pompa', 'Bangunan dan Perbaikannya', 2),
  ('Instalasi Pompa', 'Instalasi Pompa Lainnya', 6),
  ('Instalasi Pompa', 'Pembangkit Tenaga Listrik', 5),
  ('Instalasi Pompa', 'Peralatan Pompa', 6),
  ('Instalasi Sumber', 'Bangunan & Perbaikan', 2),
  ('Instalasi Sumber', 'Instalasi Sumber Lainnya', 5),
  ('Instalasi Sumber', 'Reservoir Penampungan Air', 6),
  ('Instalasi Sumber', 'Sumur-sumur', 5),
  ('Instalasi Transmisi & Distribusi', 'Bangunan dan Perbaikannya', 7),
  ('Instalasi Transmisi & Distribusi', 'Inst.Trans & Dist Lainnya', 5),
  ('Instalasi Transmisi & Distribusi', 'Jembatan Pipa', 5),
  ('Instalasi Transmisi & Distribusi', 'Ledeng Umum', 5),
  ('Instalasi Transmisi & Distribusi', 'Meter Air Yang Terpasang', 6),
  ('Instalasi Transmisi & Distribusi', 'Meter Air Yang Terpasang UPK Bondowoso', 6),
  ('Instalasi Transmisi & Distribusi', 'Pipa Transmisi dan Distribusi', 5),
  ('Instalasi Transmisi & Distribusi', 'Pipa Transmisi dan Distribusi UPK Bondowoso', 6),
  ('Instalasi Transmisi & Distribusi', 'Reservoir,Tandon & MnrAir', 6),
  ('Inventaris/Perabotan Kantor', 'Mesin-mesin Kantor', 4),
  ('Inventaris/Perabotan Kantor', 'Meubelair Kantor', 4),
  ('Inventaris/Perabotan Kantor', 'Rupa2 Inventaris Kantor Lainnya', 4),
  ('Kendaraan/Alat Angkut', 'Kendaraan Angkut Barang/Material', 6),
  ('Kendaraan/Alat Angkut', 'Kendaraan Penumpang', 4),
  ('Kendaraan/Alat Angkut', 'Kendaraan Roda Dua', 5),
  ('Kendaraan/Alat Angkut', 'Kendaraan Tangki Air', 4),
  ('Peralatan/Perlengkapan', 'Alat Perlengkapan Lainnya', 4),
  ('Peralatan/Perlengkapan', 'Alat-alat Bengkel', 4),
  ('Peralatan/Perlengkapan', 'Alat-alat Laboratorium', 4),
  ('Peralatan/Perlengkapan', 'Alat-alat Pergudangan', 4),
  ('Peralatan/Perlengkapan', 'Alat-alat Telekomunikasi', 4),
  ('Tanah & Penyempurnaan Tanah', 'Tanah dan Hak Atas Tanah', 1)
ON DUPLICATE KEY UPDATE
  `id_tarif` = VALUES(`id_tarif`);

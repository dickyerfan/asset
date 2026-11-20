-- =====================================================================
-- Urutan laporan mengikuti berkas Excel "Penyusutan Asset 2026"
-- =====================================================================
-- 1. Urutan golongan: Tanah, Bangunan, Sumber, Pompa, Pengolahan Air,
--    Transmisi & Distribusi, Peralatan, Kendaraan, Inventaris.
-- 2. Tabel asset_baru_kelompok menyimpan urutan kelompok per golongan
--    sesuai susunan pada masing-masing sheet (bukan abjad).
--
-- Aman dijalankan berulang (CREATE TABLE IF NOT EXISTS + ON DUPLICATE KEY).
-- =====================================================================

CREATE TABLE IF NOT EXISTS `asset_baru_kelompok` (
  `id_kelompok` int(11) NOT NULL AUTO_INCREMENT,
  `golongan` varchar(60) NOT NULL,
  `nama_kelompok` varchar(100) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_kelompok`),
  UNIQUE KEY `uniq_kelompok` (`golongan`, `nama_kelompok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `asset_baru_kelompok` (`golongan`, `nama_kelompok`, `urutan`) VALUES
('Tanah & Penyempurnaan Tanah', 'Tanah dan Hak Atas Tanah', 1),

('Bangunan/Gedung', 'Bangunan Kantor', 1),
('Bangunan/Gedung', 'Bangunan Bengkel', 2),
('Bangunan/Gedung', 'Instalasi Umum Lainnya', 3),
('Bangunan/Gedung', 'Bangunan Gedung Peralatan', 4),
('Bangunan/Gedung', 'Bangunan Laboratorium', 5),

('Instalasi Sumber', 'Bangunan & Perbaikan', 1),
('Instalasi Sumber', 'Sumur-sumur', 2),
('Instalasi Sumber', 'Instalasi Sumber Lainnya', 3),
('Instalasi Sumber', 'Reservoir Penampungan Air', 4),

('Instalasi Pompa', 'Bangunan dan Perbaikannya', 1),
('Instalasi Pompa', 'Pembangkit Tenaga Listrik', 2),
('Instalasi Pompa', 'Peralatan Pompa', 3),
('Instalasi Pompa', 'Instalasi Pompa Lainnya', 4),

('Instalasi Pengolahan Air', 'Bangunan dan Perbaikannya', 1),
('Instalasi Pengolahan Air', 'Alat-alat Pengolahan air', 2),
('Instalasi Pengolahan Air', 'Resevoir/Penampungan Air', 3),
('Instalasi Pengolahan Air', 'Instalasi Pengolahan Air Lainnya', 4),

('Instalasi Transmisi & Distribusi', 'Pipa Transmisi dan Distribusi', 1),
('Instalasi Transmisi & Distribusi', 'Pipa Transmisi dan Distribusi UPK Bondowoso', 2),
('Instalasi Transmisi & Distribusi', 'Ledeng Umum', 3),
('Instalasi Transmisi & Distribusi', 'Jembatan Pipa', 4),
('Instalasi Transmisi & Distribusi', 'Inst.Trans & Dist Lainnya', 5),
('Instalasi Transmisi & Distribusi', 'Meter Air Yang Terpasang', 6),
('Instalasi Transmisi & Distribusi', 'Meter Air Yang Terpasang UPK Bondowoso', 7),
('Instalasi Transmisi & Distribusi', 'Bangunan dan Perbaikannya', 8),
('Instalasi Transmisi & Distribusi', 'Reservoir,Tandon & MnrAir', 9),

('Peralatan/Perlengkapan', 'Alat-alat Pergudangan', 1),
('Peralatan/Perlengkapan', 'Alat-alat Telekomunikasi', 2),
('Peralatan/Perlengkapan', 'Alat-alat Bengkel', 3),
('Peralatan/Perlengkapan', 'Alat-alat Laboratorium', 4),
('Peralatan/Perlengkapan', 'Alat Perlengkapan Lainnya', 5),

('Kendaraan/Alat Angkut', 'Kendaraan Penumpang', 1),
('Kendaraan/Alat Angkut', 'Kendaraan Angkut Barang/Material', 2),
('Kendaraan/Alat Angkut', 'Kendaraan Tangki Air', 3),
('Kendaraan/Alat Angkut', 'Kendaraan Roda Dua', 4),

('Inventaris/Perabotan Kantor', 'Meubelair Kantor', 1),
('Inventaris/Perabotan Kantor', 'Mesin-mesin Kantor', 2),
('Inventaris/Perabotan Kantor', 'Rupa2 Inventaris Kantor Lainnya', 3)
ON DUPLICATE KEY UPDATE `urutan` = VALUES(`urutan`);

UPDATE `asset_baru_golongan`
SET `urutan` = CASE `nama_golongan`
    WHEN 'Tanah & Penyempurnaan Tanah' THEN 1
    WHEN 'Bangunan/Gedung' THEN 2
    WHEN 'Instalasi Sumber' THEN 3
    WHEN 'Instalasi Pompa' THEN 4
    WHEN 'Instalasi Pengolahan Air' THEN 5
    WHEN 'Instalasi Transmisi & Distribusi' THEN 6
    WHEN 'Peralatan/Perlengkapan' THEN 7
    WHEN 'Kendaraan/Alat Angkut' THEN 8
    WHEN 'Inventaris/Perabotan Kantor' THEN 9
    ELSE `urutan`
END;

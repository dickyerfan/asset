-- =====================================================================
-- EVALUASI KINERJA UPK BERBASIS RKAP — modul `evaluasi/`
-- Prefix tabel: ev_
--
-- Menggantikan fungsi menu lama `spi/` (eu_*) yang hanya menilai
-- aspek teknis/administrasi/koordinasi tanpa target.
--
-- Konsep:
--   ev_indikator  : master indikator + bobot + polaritas
--   ev_target     : target RKAP per UPK per indikator per bulan
--   ev_realisasi  : realisasi per UPK per indikator per bulan
--   ev_periode    : status buka/kunci periode evaluasi
--
-- Skor TIDAK disimpan: selalu dihitung ulang dari target & realisasi
-- sehingga tidak ada penilaian manual yang bisa menyimpang dari data.
--
-- Target: MySQL/MariaDB · CodeIgniter 3
-- =====================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. MASTER INDIKATOR
--    bobot total = 100 (Keuangan 40, Pelanggan 26, Operasional 34)
--    polaritas : max = makin tinggi makin baik
--                min = makin rendah makin baik (beban, penutupan, pencabutan)
--    metode    : arus = nilai bulan berjalan
--                stok = posisi akhir bulan (jumlah rekening)
--    auto_sumber: kunci tarik data otomatis dari tabel ek_*
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `ev_indikator`;
CREATE TABLE `ev_indikator` (
  `id_indikator` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelompok` enum('Keuangan','Pelanggan','Operasional') NOT NULL,
  `satuan` varchar(20) NOT NULL,
  `bobot` decimal(5,2) NOT NULL DEFAULT 0.00,
  `polaritas` enum('max','min') NOT NULL DEFAULT 'max',
  `metode` enum('arus','stok') NOT NULL DEFAULT 'arus',
  `auto_sumber` varchar(30) DEFAULT NULL,
  `keterangan_sumber` varchar(150) DEFAULT NULL,
  `urut` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_indikator`),
  UNIQUE KEY `uq_kode` (`kode`),
  KEY `idx_kelompok` (`kelompok`,`urut`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- ---------------------------------------------------------------------
-- 2. TARGET RKAP BULANAN PER UPK
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `ev_target`;
CREATE TABLE `ev_target` (
  `id_target` int(11) NOT NULL AUTO_INCREMENT,
  `id_bagian` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `bulan` tinyint(2) NOT NULL,
  `id_indikator` int(11) NOT NULL,
  `nilai` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT '',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_target`),
  UNIQUE KEY `uq_target` (`id_bagian`,`tahun`,`bulan`,`id_indikator`),
  KEY `idx_target_periode` (`tahun`,`bulan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- ---------------------------------------------------------------------
-- 3. REALISASI BULANAN PER UPK
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `ev_realisasi`;
CREATE TABLE `ev_realisasi` (
  `id_realisasi` int(11) NOT NULL AUTO_INCREMENT,
  `id_bagian` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `bulan` tinyint(2) NOT NULL,
  `id_indikator` int(11) NOT NULL,
  `nilai` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `sumber` enum('MANUAL','OTOMATIS') NOT NULL DEFAULT 'MANUAL',
  `catatan` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT '',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_realisasi`),
  UNIQUE KEY `uq_realisasi` (`id_bagian`,`tahun`,`bulan`,`id_indikator`),
  KEY `idx_realisasi_periode` (`tahun`,`bulan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- ---------------------------------------------------------------------
-- 4. PERIODE EVALUASI (buka/kunci)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS `ev_periode`;
CREATE TABLE `ev_periode` (
  `id_periode` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` year(4) NOT NULL,
  `bulan` tinyint(2) NOT NULL,
  `status` enum('BUKA','KUNCI') NOT NULL DEFAULT 'BUKA',
  `catatan` varchar(255) DEFAULT NULL,
  `locked_at` datetime DEFAULT NULL,
  `locked_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_periode`),
  UNIQUE KEY `uq_periode` (`tahun`,`bulan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- ---------------------------------------------------------------------
-- 5. SEED INDIKATOR (13 indikator, bobot total 100)
-- ---------------------------------------------------------------------
INSERT INTO `ev_indikator`
 (`kode`,`nama`,`kelompok`,`satuan`,`bobot`,`polaritas`,`metode`,`auto_sumber`,`keterangan_sumber`,`urut`,`status`) VALUES
('PENDAPATAN','Pendapatan','Keuangan','Rp',18.00,'max','arus',NULL,'RKAP / bagian Keuangan',1,1),
('EFISIENSI_TAGIH','Efisiensi Penagihan','Keuangan','%',10.00,'max','arus',NULL,'RKAP / bagian Keuangan',2,1),
('BEBAN','Beban Usaha','Keuangan','Rp',7.00,'min','arus',NULL,'RKAP / bagian Keuangan',3,1),
('INVESTASI','Realisasi Investasi','Keuangan','Rp',5.00,'max','arus',NULL,'RKAP / bagian Keuangan',4,1),
('SR_BARU','Jumlah SR Baru','Pelanggan','SR',8.00,'max','arus','ek_sr','ek_tambah_sr (otomatis)',5,1),
('PEMBUKAAN','Jumlah Pembukaan','Pelanggan','pelanggan',4.00,'max','arus',NULL,'Input UPK (langganan)',6,1),
('PENUTUPAN','Jumlah Penutupan','Pelanggan','pelanggan',4.00,'min','arus',NULL,'Input UPK (langganan)',7,1),
('PENCABUTAN','Jumlah Pencabutan','Pelanggan','pelanggan',3.00,'min','arus',NULL,'Input UPK (langganan)',8,1),
('REKENING','Jumlah Rekening','Pelanggan','rekening',7.00,'max','stok','ek_rekening','ek_efek_tagih (otomatis)',9,1),
('PEMAKAIAN','Pemakaian Air','Operasional','m3',12.00,'max','arus',NULL,'RKAP / produksi & distribusi',10,1),
('POLA_KONSUMSI','Pola Konsumsi','Operasional','m3/rek',4.00,'max','arus',NULL,'Hitung: pemakaian / jumlah rekening',11,1),
('TERA','Tera Meter','Operasional','unit',10.00,'max','arus','ek_tera','ek_tera_meter (otomatis)',12,1),
('GANTI','Ganti Meter','Operasional','unit',8.00,'max','arus','ek_ganti','ek_ganti_meter (otomatis)',13,1);

SET FOREIGN_KEY_CHECKS = 1;

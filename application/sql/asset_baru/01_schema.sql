-- Modul Penyusutan Aset Baru (asset_baru)
-- Struktur 14 tabel saja, tanpa data. Dibuat 2026-11-17 dari database asset.
-- Tabel referensi tarif ikut dibuat di sini; isinya dijalankan lewat
-- 06_referensi_tarif.sql.
-- PERINGATAN: berisi DROP TABLE; jangan dijalankan di server produksi
-- kecuali memang ingin membangun ulang modul ini.

DROP TABLE IF EXISTS `asset_baru_master`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_master` (
  `id_asset` int(11) NOT NULL AUTO_INCREMENT,
  `kode_asset` varchar(20) NOT NULL,
  `golongan` varchar(60) DEFAULT NULL,
  `kelompok` varchar(100) DEFAULT NULL,
  `upk` varchar(60) DEFAULT NULL,
  `nama_asset` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `umur` int(11) DEFAULT 0,
  `tarif` decimal(6,3) DEFAULT 0.000,
  `metode` varchar(6) DEFAULT 'TIDAK',
  `harga_perolehan` decimal(20,4) DEFAULT 0.0000,
  `akm_2025` decimal(20,4) DEFAULT 0.0000,
  `tanggal_hapus` date DEFAULT NULL,
  `nilai_jual` decimal(20,4) DEFAULT 0.0000,
  `status` varchar(20) DEFAULT 'Aktif',
  `keterangan` varchar(255) DEFAULT NULL,
  `sumber` varchar(60) DEFAULT NULL,
  `asal` varchar(10) NOT NULL DEFAULT 'IMPOR',
  `id_perkiraan` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `created_by` varchar(100) DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_asset`),
  UNIQUE KEY `uniq_kode_asset` (`kode_asset`),
  KEY `idx_golongan` (`golongan`),
  KEY `idx_upk` (`upk`),
  KEY `idx_tanggal` (`tanggal`)
) ENGINE=InnoDB AUTO_INCREMENT=2997 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_tahun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_tahun` (
  `id_tahun` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_asset` int(11) NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `hp_awal` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `penambahan` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `pengurangan` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `hp_akhir` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `akm_awal` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `penyusutan` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `akm_akhir` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `nilai_buku` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `sumber_data` varchar(10) NOT NULL DEFAULT 'HITUNG',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_tahun`),
  UNIQUE KEY `uniq_asset_tahun` (`id_asset`,`tahun`),
  KEY `idx_tahun` (`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=8191 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_amortisasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_amortisasi` (
  `id_amortisasi` int(11) NOT NULL AUTO_INCREMENT,
  `upk` varchar(60) DEFAULT NULL,
  `no_per` int(11) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `grand_id` int(11) DEFAULT NULL,
  `jenis_id` int(11) DEFAULT NULL,
  `jumlah` int(11) DEFAULT NULL,
  `nama_amortisasi` varchar(255) DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `tanggal_persediaan` date DEFAULT NULL,
  `no_bukti_gd` varchar(20) DEFAULT NULL,
  `no_bukti_vch` varchar(20) DEFAULT NULL,
  `rupiah` decimal(20,4) DEFAULT 0.0000,
  `status` int(11) NOT NULL DEFAULT 1,
  `umur` int(11) DEFAULT NULL,
  `persen_susut` decimal(6,3) DEFAULT NULL,
  `input_amortisasi` varchar(50) DEFAULT NULL,
  `tanggal_input` datetime DEFAULT NULL,
  `status_update` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_amortisasi`),
  KEY `idx_upk` (`upk`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_amortisasi_tahun`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_amortisasi_tahun` (
  `id_amortisasi_tahun` bigint(20) NOT NULL AUTO_INCREMENT,
  `id_amortisasi` int(11) NOT NULL,
  `tahun` smallint(6) NOT NULL,
  `hp_awal` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `penambahan` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `pengurangan` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `hp_akhir` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `akm_awal` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `amortisasi` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `akm_akhir` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `nilai_buku` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `sumber_data` varchar(10) NOT NULL DEFAULT 'HITUNG',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_amortisasi_tahun`),
  UNIQUE KEY `uniq_amort_tahun` (`id_amortisasi`,`tahun`),
  KEY `idx_tahun` (`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_upk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_upk` (
  `id_upk` int(11) NOT NULL AUTO_INCREMENT,
  `nama_upk` varchar(60) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_upk`),
  UNIQUE KEY `uniq_upk` (`nama_upk`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_golongan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_golongan` (
  `id_golongan` int(11) NOT NULL AUTO_INCREMENT,
  `nama_golongan` varchar(60) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_golongan`),
  UNIQUE KEY `uniq_golongan` (`nama_golongan`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_kelompok`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_kelompok` (
  `id_kelompok` int(11) NOT NULL AUTO_INCREMENT,
  `golongan` varchar(60) NOT NULL,
  `nama_kelompok` varchar(100) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_kelompok`),
  UNIQUE KEY `uniq_kelompok` (`golongan`,`nama_kelompok`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_perkiraan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_perkiraan` (
  `id_perkiraan` int(11) NOT NULL AUTO_INCREMENT,
  `kategori` varchar(60) NOT NULL,
  `nama_perkiraan` varchar(100) NOT NULL,
  `golongan` varchar(60) DEFAULT NULL,
  `kelompok` varchar(100) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_perkiraan`),
  KEY `idx_golongan` (`golongan`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_parameter`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_parameter` (
  `id_parameter` int(11) NOT NULL AUTO_INCREMENT,
  `nama_parameter` varchar(60) NOT NULL,
  `nilai` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_parameter`),
  UNIQUE KEY `uniq_parameter` (`nama_parameter`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_tahun_buku`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_tahun_buku` (
  `tahun` smallint(6) NOT NULL,
  `status` varchar(10) NOT NULL DEFAULT 'BUKA',
  `dibuka_oleh` varchar(100) DEFAULT NULL,
  `dibuka_pada` datetime DEFAULT NULL,
  `ditutup_oleh` varchar(100) DEFAULT NULL,
  `ditutup_pada` datetime DEFAULT NULL,
  PRIMARY KEY (`tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_jurnal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_jurnal` (
  `id_jurnal` bigint(20) NOT NULL AUTO_INCREMENT,
  `tahun` smallint(6) NOT NULL,
  `kategori` varchar(60) NOT NULL,
  `nama_perkiraan` varchar(100) NOT NULL,
  `upk` varchar(60) DEFAULT NULL,
  `biaya_penyusutan` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `akumulasi_penyusutan` decimal(20,4) NOT NULL DEFAULT 0.0000,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_jurnal`),
  KEY `idx_jurnal_tahun` (`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=183 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_log`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_log` (
  `id_log` bigint(20) NOT NULL AUTO_INCREMENT,
  `waktu` datetime NOT NULL,
  `pengguna` varchar(100) DEFAULT NULL,
  `aksi` varchar(30) DEFAULT NULL,
  `modul` varchar(60) DEFAULT NULL,
  `id_data` varchar(30) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_log`),
  KEY `idx_log_waktu` (`waktu`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `asset_baru_tarif_kelompok`;
DROP TABLE IF EXISTS `asset_baru_tarif`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_tarif` (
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
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `asset_baru_tarif_kelompok` (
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
/*!40101 SET character_set_client = @saved_cs_client */;

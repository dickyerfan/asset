
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `mri_akibat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_akibat` (
  `id_akibat` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `urutan` int(11) NOT NULL DEFAULT 1,
  `akibat` text NOT NULL,
  `jenis` enum('Finansial','Non-Finansial') NOT NULL DEFAULT 'Non-Finansial',
  `dampak_kualitatif` text DEFAULT NULL,
  `probabilitas_terjadi` int(1) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_akibat`),
  KEY `idx_akibat_register` (`id_register`),
  CONSTRAINT `fk_akibat_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=263 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_analisa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_analisa` (
  `id_analisa` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `inherent_l` int(11) DEFAULT NULL,
  `inherent_d` int(11) DEFAULT NULL,
  `nilai_inherent` int(11) DEFAULT NULL,
  `level_inherent` varchar(50) DEFAULT NULL,
  `status_inherent` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK') NOT NULL DEFAULT 'DRAFT',
  `diajukan_inherent_at` datetime DEFAULT NULL,
  `diajukan_inherent_by` varchar(100) DEFAULT NULL,
  `verifikasi_inherent_at` datetime DEFAULT NULL,
  `verifikasi_inherent_by` varchar(100) DEFAULT NULL,
  `catatan_inherent` text DEFAULT NULL,
  `catatan_pengajuan_inherent` text DEFAULT NULL,
  `ditarik_inherent_at` datetime DEFAULT NULL,
  `ditarik_inherent_by` varchar(100) DEFAULT NULL,
  `kontrol_uraian` text DEFAULT NULL,
  `kontrol_ada` enum('Ada','Tidak') NOT NULL DEFAULT 'Tidak',
  `memadai` enum('Memadai','Belum Memadai') NOT NULL DEFAULT 'Belum Memadai',
  `kontrol_efektivitas` enum('TE','KE','E') DEFAULT NULL,
  `residual_l` int(11) DEFAULT NULL,
  `residual_d` int(11) DEFAULT NULL,
  `nilai_residual` int(11) DEFAULT NULL,
  `level_residual` varchar(50) DEFAULT NULL,
  `status_residual` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK') NOT NULL DEFAULT 'DRAFT',
  `diajukan_residual_at` datetime DEFAULT NULL,
  `diajukan_residual_by` varchar(100) DEFAULT NULL,
  `verifikasi_residual_at` datetime DEFAULT NULL,
  `verifikasi_residual_by` varchar(100) DEFAULT NULL,
  `catatan_residual` text DEFAULT NULL,
  `catatan_pengajuan_residual` text DEFAULT NULL,
  `ditarik_residual_at` datetime DEFAULT NULL,
  `ditarik_residual_by` varchar(100) DEFAULT NULL,
  `ringkasan` text DEFAULT NULL,
  `id_risk_owner` int(11) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_analisa`),
  UNIQUE KEY `uq_analisa_register` (`id_register`),
  KEY `idx_analisa_owner` (`id_risk_owner`),
  KEY `idx_status_inherent` (`status_inherent`),
  KEY `idx_status_residual` (`status_residual`),
  CONSTRAINT `fk_analisa_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=142 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_appetite`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_appetite` (
  `id_appetite` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` int(4) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `risk_appetite` text DEFAULT NULL,
  `risk_tolerance` text DEFAULT NULL,
  `risk_capacity` text DEFAULT NULL,
  `batas_eskalasi` varchar(200) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_appetite`),
  UNIQUE KEY `uq_appetite` (`tahun`,`id_kategori`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_checklist_centang`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_checklist_centang` (
  `id_centang` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` smallint(4) NOT NULL,
  `id_upk` int(11) NOT NULL,
  `kode_item` varchar(50) NOT NULL,
  `selesai` tinyint(1) NOT NULL DEFAULT 0,
  `catatan` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_centang`),
  UNIQUE KEY `uq_checklist_centang` (`tahun`,`id_upk`,`kode_item`),
  KEY `idx_checklist_centang_tahun` (`tahun`,`id_upk`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_checklist_item`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_checklist_item` (
  `id_item` int(11) NOT NULL AUTO_INCREMENT,
  `tahap_no` tinyint(3) NOT NULL DEFAULT 0,
  `kode_item` varchar(50) NOT NULL,
  `judul` varchar(200) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `rute` varchar(100) DEFAULT NULL,
  `auto_metric` varchar(50) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_item`),
  UNIQUE KEY `uq_checklist_kode` (`kode_item`),
  KEY `idx_checklist_tahap` (`tahap_no`,`urutan`)
) ENGINE=InnoDB AUTO_INCREMENT=54 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_checklist_target`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_checklist_target` (
  `id_target` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` smallint(4) NOT NULL,
  `id_upk` int(11) NOT NULL DEFAULT 0,
  `tahap_no` tinyint(3) NOT NULL DEFAULT 0,
  `kode_item` varchar(50) NOT NULL DEFAULT '',
  `target_mulai` date DEFAULT NULL,
  `target_selesai` date DEFAULT NULL,
  `pic` varchar(150) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) DEFAULT NULL,
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_target`),
  UNIQUE KEY `uq_checklist_target` (`tahun`,`id_upk`,`tahap_no`,`kode_item`),
  KEY `idx_checklist_target_tahun` (`tahun`,`id_upk`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_evaluasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_evaluasi` (
  `id_evaluasi` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `id_analisa` int(11) DEFAULT NULL,
  `nilai_evaluasi` int(11) DEFAULT NULL,
  `level_evaluasi` varchar(50) DEFAULT NULL,
  `kriteria_rujukan` varchar(200) DEFAULT NULL,
  `keputusan` enum('Accept','Monitor','Treat','Escalate') NOT NULL DEFAULT 'Monitor',
  `keputusan_band` varchar(20) DEFAULT NULL,
  `status_review` enum('SESUAI','PERLU_REVIEW','DITINJAU') NOT NULL DEFAULT 'SESUAI',
  `catatan_review` text DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `reviewed_by` varchar(100) DEFAULT NULL,
  `alasan_evaluasi` text DEFAULT NULL,
  `perlu_eskalasi` int(1) NOT NULL DEFAULT 0,
  `eskalasi_ke` varchar(100) DEFAULT NULL,
  `tanggal_evaluasi` date DEFAULT NULL,
  `triwulan` int(1) DEFAULT NULL,
  `oleh` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_evaluasi`),
  KEY `idx_eval_register` (`id_register`),
  KEY `idx_eval_analisa` (`id_analisa`),
  CONSTRAINT `fk_eval_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=34 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_kategori_risiko`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_kategori_risiko` (
  `id_kategori` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kat` varchar(10) NOT NULL,
  `nama_kat` varchar(50) NOT NULL,
  `nama_alias` varchar(50) NOT NULL,
  `kode_legacy` varchar(10) DEFAULT NULL,
  `deskripsi_kat` text DEFAULT NULL,
  `contoh_kat` varchar(200) DEFAULT NULL,
  `urut` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_kategori`),
  UNIQUE KEY `uq_kode_kat` (`kode_kat`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_komunikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_komunikasi` (
  `id_komunikasi` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` int(4) NOT NULL,
  `triwulan` int(1) NOT NULL DEFAULT 1,
  `id_upk` int(11) DEFAULT NULL,
  `id_lingkup` int(11) DEFAULT NULL,
  `id_register` int(11) DEFAULT NULL,
  `tanggal` date NOT NULL,
  `metode` enum('Rapat','FGD','Wawancara','Sosialisasi','Konsultasi Tertulis','Lainnya') NOT NULL DEFAULT 'Rapat',
  `topik` varchar(200) NOT NULL,
  `pihak_terlibat` text DEFAULT NULL,
  `pic_komunikasi` varchar(100) DEFAULT NULL,
  `catatan_dengar` text DEFAULT NULL,
  `catatan_selaras` text DEFAULT NULL,
  `catatan_konfirmasi` text DEFAULT NULL,
  `q_sasaran` text DEFAULT NULL,
  `q_risiko` text DEFAULT NULL,
  `q_kontrol` text DEFAULT NULL,
  `q_tindakan` text DEFAULT NULL,
  `hasil_pemahaman` int(1) NOT NULL DEFAULT 0,
  `hasil_prioritas` int(1) NOT NULL DEFAULT 0,
  `hasil_validasi` int(1) NOT NULL DEFAULT 0,
  `hasil_kesepakatan` int(1) NOT NULL DEFAULT 0,
  `hasil_tindak_lanjut` int(1) NOT NULL DEFAULT 0,
  `ringkasan_hasil` text DEFAULT NULL,
  `tindak_lanjut` text DEFAULT NULL,
  `pic_tindak_lanjut` varchar(100) DEFAULT NULL,
  `target_selesai` date DEFAULT NULL,
  `status_tindak_lanjut` enum('BELUM','PROSES','SELESAI') NOT NULL DEFAULT 'BELUM',
  `status` enum('DRAFT','SELESAI') NOT NULL DEFAULT 'DRAFT',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_komunikasi`),
  KEY `idx_kom_tahun` (`tahun`,`triwulan`),
  KEY `idx_kom_upk` (`id_upk`),
  KEY `idx_kom_lingkup` (`id_lingkup`),
  KEY `idx_kom_register` (`id_register`),
  KEY `idx_kom_tanggal` (`tanggal`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_komunikasi_foto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_komunikasi_foto` (
  `id_foto` int(11) NOT NULL AUTO_INCREMENT,
  `id_komunikasi` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_foto`),
  KEY `idx_komfoto_komunikasi` (`id_komunikasi`),
  CONSTRAINT `fk_komfoto_komunikasi` FOREIGN KEY (`id_komunikasi`) REFERENCES `mri_komunikasi` (`id_komunikasi`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_kunci`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_kunci` (
  `id_kunci` int(11) NOT NULL AUTO_INCREMENT,
  `kode_kunci` varchar(50) NOT NULL,
  `tahun` smallint(4) NOT NULL DEFAULT 0,
  `nama_kunci` varchar(100) NOT NULL,
  `status_kunci` int(1) NOT NULL DEFAULT 0,
  `locked_at` datetime DEFAULT NULL,
  `locked_by` varchar(100) DEFAULT NULL,
  `unlocked_at` datetime DEFAULT NULL,
  `unlocked_by` varchar(100) DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_kunci`),
  UNIQUE KEY `uq_kode_tahun` (`kode_kunci`,`tahun`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_laporan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_laporan` (
  `id_laporan` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` int(4) NOT NULL,
  `triwulan` int(1) NOT NULL,
  `jenis_laporan` enum('Operasional','Manajemen','Dewan Pengawas','Tahunan') NOT NULL DEFAULT 'Operasional',
  `id_upk` int(11) NOT NULL DEFAULT 0,
  `id_lingkup` int(11) DEFAULT NULL,
  `ringkasan_eksekutif` text DEFAULT NULL,
  `latar_belakang` text DEFAULT NULL,
  `tujuan_laporan` text DEFAULT NULL,
  `ruang_lingkup` text DEFAULT NULL,
  `rekap_inherent_residual` text DEFAULT NULL,
  `catatan_peta_risiko` text DEFAULT NULL,
  `rekap_peluang` text DEFAULT NULL,
  `evaluasi_tindak_lanjut` text DEFAULT NULL,
  `kesimpulan` text DEFAULT NULL,
  `rencana_tindak_lanjut` text DEFAULT NULL,
  `sumber_catatan` text DEFAULT NULL,
  `status` enum('DRAFT','FINAL') NOT NULL DEFAULT 'DRAFT',
  `file_laporan` varchar(255) DEFAULT NULL,
  `disahkan_oleh` varchar(100) DEFAULT NULL,
  `tanggal_sahkan` date DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_laporan`),
  UNIQUE KEY `uq_laporan` (`tahun`,`triwulan`,`jenis_laporan`,`id_upk`),
  KEY `idx_laporan_upk` (`id_upk`),
  KEY `idx_laporan_lingkup` (`id_lingkup`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_lingkup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_lingkup` (
  `id_lingkup` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` int(4) NOT NULL,
  `triwulan` int(1) NOT NULL DEFAULT 1,
  `id_upk` int(11) DEFAULT NULL,
  `nama_lingkup` varchar(200) NOT NULL,
  `objek_evaluasi` text DEFAULT NULL,
  `batas_evaluasi` text DEFAULT NULL,
  `konteks_internal` text DEFAULT NULL,
  `konteks_eksternal` text DEFAULT NULL,
  `kriteria_acuan` text DEFAULT NULL,
  `tanggal_konsultasi` date DEFAULT NULL,
  `peserta` text DEFAULT NULL,
  `q_sasaran` text DEFAULT NULL,
  `q_risiko` text DEFAULT NULL,
  `q_kontrol` text DEFAULT NULL,
  `q_tindakan` text DEFAULT NULL,
  `hasil_konsultasi` text DEFAULT NULL,
  `pic_konsultasi` varchar(100) DEFAULT NULL,
  `status` enum('DRAFT','FINAL') NOT NULL DEFAULT 'DRAFT',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_lingkup`),
  KEY `idx_lingkup_tahun` (`tahun`,`triwulan`),
  KEY `idx_lingkup_upk` (`id_upk`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_monitoring`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_monitoring` (
  `id_monitoring` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `tahun` int(4) NOT NULL,
  `triwulan` int(1) NOT NULL,
  `status_tindakan` varchar(50) DEFAULT NULL,
  `hasil_monitoring` text DEFAULT NULL,
  `kontrol_masih_efektif` enum('YA','TIDAK','SEBAGIAN') NOT NULL DEFAULT 'YA',
  `nilai_lama` int(11) DEFAULT NULL,
  `nilai_baru` int(11) DEFAULT NULL,
  `perubahan` enum('Naik','Turun','Tetap') DEFAULT NULL,
  `sebab_perubahan` text DEFAULT NULL,
  `perlu_reassess` int(1) NOT NULL DEFAULT 0,
  `tanggal_review` date DEFAULT NULL,
  `review_oleh` varchar(100) DEFAULT NULL,
  `file_document` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_monitoring`),
  UNIQUE KEY `uq_mon_register_periode` (`id_register`,`tahun`,`triwulan`),
  KEY `idx_mon_register` (`id_register`),
  CONSTRAINT `fk_mon_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_objektif`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_objektif` (
  `id_objektif` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` int(4) NOT NULL,
  `id_bagian` int(11) DEFAULT NULL,
  `id_upk` int(11) DEFAULT NULL,
  `id_proses` int(11) DEFAULT NULL,
  `id_lingkup` int(11) DEFAULT NULL,
  `indikator` varchar(300) NOT NULL,
  `nilai_rkap` decimal(18,2) DEFAULT NULL,
  `satuan` varchar(50) DEFAULT NULL,
  `baseline_2026` decimal(18,2) DEFAULT NULL,
  `sumber_nilai` varchar(255) DEFAULT NULL,
  `status_rekonsiliasi` enum('BELUM','SELESAI') NOT NULL DEFAULT 'BELUM',
  `catatan_rekonsiliasi` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_objektif`),
  KEY `idx_obj_tahun` (`tahun`),
  KEY `idx_obj_bagian` (`id_bagian`),
  KEY `idx_obj_proses` (`id_proses`),
  KEY `idx_obj_lingkup` (`id_lingkup`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_objektif_revisi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_objektif_revisi` (
  `id_revisi` int(11) NOT NULL AUTO_INCREMENT,
  `id_objektif` int(11) NOT NULL,
  `nilai_lama` decimal(18,2) DEFAULT NULL,
  `nilai_baru` decimal(18,2) DEFAULT NULL,
  `alasan` text DEFAULT NULL,
  `tanggal` datetime NOT NULL DEFAULT current_timestamp(),
  `oleh` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_revisi`),
  KEY `idx_revisi_objektif` (`id_objektif`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_perlakuan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_perlakuan` (
  `id_perlakuan` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `id_evaluasi` int(11) DEFAULT NULL,
  `strategi` enum('AVOID','REDUCE','SHARE','ACCEPT') NOT NULL DEFAULT 'REDUCE',
  `alasan_strategi` text DEFAULT NULL,
  `uraian_tindakan` text DEFAULT NULL,
  `indikator_sukses` text DEFAULT NULL,
  `output_hasil` text DEFAULT NULL,
  `target_l` int(11) DEFAULT NULL,
  `target_d` int(11) DEFAULT NULL,
  `target_nilai` int(11) DEFAULT NULL,
  `target_level` varchar(50) DEFAULT NULL,
  `anggaran_biaya` decimal(18,2) DEFAULT NULL,
  `sumber_daya` text DEFAULT NULL,
  `jadwal_mulai` date DEFAULT NULL,
  `jadwal_selesai` date DEFAULT NULL,
  `id_pic` int(11) DEFAULT NULL,
  `status_laksana` enum('BELUM','DALAM_PROSES','SELESAI') NOT NULL DEFAULT 'BELUM',
  `status_verifikasi` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK') NOT NULL DEFAULT 'DRAFT',
  `diajukan_at` datetime DEFAULT NULL,
  `diajukan_by` varchar(100) DEFAULT NULL,
  `verifikasi_at` datetime DEFAULT NULL,
  `verifikasi_by` varchar(100) DEFAULT NULL,
  `catatan_verifikasi` text DEFAULT NULL,
  `catatan_pengajuan` text DEFAULT NULL,
  `ditarik_at` datetime DEFAULT NULL,
  `ditarik_by` varchar(100) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_perlakuan`),
  KEY `idx_perl_register` (`id_register`),
  KEY `idx_perl_evaluasi` (`id_evaluasi`),
  KEY `idx_perl_pic` (`id_pic`),
  CONSTRAINT `fk_perl_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=138 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_petugas_ttd`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_petugas_ttd` (
  `id_ttd` int(11) NOT NULL AUTO_INCREMENT,
  `kode_ttd` varchar(30) NOT NULL,
  `jabatan_ttd` varchar(100) NOT NULL,
  `id_bagian` int(11) DEFAULT NULL,
  `nama_petugas` varchar(100) DEFAULT NULL,
  `nik` varchar(30) DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_ttd`),
  UNIQUE KEY `uq_kode_ttd` (`kode_ttd`),
  KEY `idx_ttd_bagian` (`id_bagian`)
) ENGINE=InnoDB AUTO_INCREMENT=27 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_pic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_pic` (
  `id_pic` int(11) NOT NULL AUTO_INCREMENT,
  `nama_pic` varchar(100) NOT NULL,
  `jabatan_pic` varchar(100) DEFAULT NULL,
  `id_bagian` int(11) DEFAULT NULL,
  `kompetensi` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_pic`),
  KEY `idx_pic_bagian` (`id_bagian`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_proses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_proses` (
  `id_proses` int(11) NOT NULL AUTO_INCREMENT,
  `kode_proses` varchar(5) NOT NULL,
  `nama_proses` varchar(100) NOT NULL,
  `grup_tema` varchar(100) DEFAULT NULL,
  `id_bagian_penanggung` int(11) DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `urut` int(11) NOT NULL DEFAULT 0,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_proses`),
  UNIQUE KEY `uq_kode_proses` (`kode_proses`),
  KEY `idx_proses_bagian` (`id_bagian_penanggung`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_register`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_register` (
  `id_register` int(11) NOT NULL AUTO_INCREMENT,
  `kode_risiko` varchar(30) NOT NULL,
  `tahun` int(4) NOT NULL,
  `triwulan_awal` int(1) DEFAULT 1,
  `id_upk` int(11) DEFAULT NULL,
  `id_lingkup` int(11) DEFAULT NULL,
  `id_kategori` int(11) DEFAULT NULL,
  `tipe_risiko` enum('Ancaman','Peluang') NOT NULL DEFAULT 'Ancaman',
  `kegiatan` text DEFAULT NULL,
  `tujuan_kegiatan` text DEFAULT NULL,
  `sasaran_kpi` varchar(300) DEFAULT NULL,
  `sumber_risiko` text DEFAULT NULL,
  `risiko` text NOT NULL,
  `penyebab` text DEFAULT NULL,
  `peristiwa_risiko` text DEFAULT NULL,
  `indikator_emerging` text DEFAULT NULL,
  `asumsi_bias` text DEFAULT NULL,
  `status_kendali` enum('C','UC') NOT NULL DEFAULT 'UC',
  `status_risiko` enum('AKTIF','SELESAI','NONAKTIF') NOT NULL DEFAULT 'AKTIF',
  `diproses` tinyint(1) NOT NULL DEFAULT 0,
  `keterangan` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_register`),
  UNIQUE KEY `uq_kode_tahun` (`kode_risiko`,`tahun`),
  KEY `idx_reg_tahun` (`tahun`),
  KEY `idx_reg_upk` (`id_upk`),
  KEY `idx_reg_kategori` (`id_kategori`),
  KEY `idx_reg_lingkup` (`id_lingkup`)
) ENGINE=InnoDB AUTO_INCREMENT=189 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_risiko_objektif`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_risiko_objektif` (
  `id_risiko_objektif` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `id_objektif` int(11) NOT NULL,
  PRIMARY KEY (`id_risiko_objektif`),
  UNIQUE KEY `uq_reg_obj` (`id_register`,`id_objektif`),
  KEY `idx_ro_objektif` (`id_objektif`),
  CONSTRAINT `fk_ro_objektif` FOREIGN KEY (`id_objektif`) REFERENCES `mri_objektif` (`id_objektif`) ON DELETE CASCADE,
  CONSTRAINT `fk_ro_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=113 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_risiko_proses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_risiko_proses` (
  `id_risiko_proses` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `id_proses` int(11) NOT NULL,
  `jenis` enum('UTAMA','SUPPORT') NOT NULL DEFAULT 'UTAMA',
  PRIMARY KEY (`id_risiko_proses`),
  UNIQUE KEY `uq_reg_proses` (`id_register`,`id_proses`),
  KEY `idx_rp_proses` (`id_proses`),
  CONSTRAINT `fk_rp_proses` FOREIGN KEY (`id_proses`) REFERENCES `mri_proses` (`id_proses`) ON DELETE CASCADE,
  CONSTRAINT `fk_rp_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=141 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_risk_owner`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_risk_owner` (
  `id_risk_owner` int(11) NOT NULL AUTO_INCREMENT,
  `nama_owner` varchar(100) NOT NULL,
  `nik` varchar(30) DEFAULT NULL,
  `jabatan_owner` varchar(100) DEFAULT NULL,
  `id_bagian` int(11) DEFAULT NULL,
  `kewenangan` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_risk_owner`),
  KEY `idx_owner_bagian` (`id_bagian`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_riwayat_skor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_riwayat_skor` (
  `id_riwayat` int(11) NOT NULL AUTO_INCREMENT,
  `id_register` int(11) NOT NULL,
  `tahun` int(4) NOT NULL,
  `triwulan` int(1) NOT NULL,
  `nilai_inherent` int(11) DEFAULT NULL,
  `nilai_residual` int(11) DEFAULT NULL,
  `level_inherent` varchar(50) DEFAULT NULL,
  `level_residual` varchar(50) DEFAULT NULL,
  `recorded_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_riwayat`),
  UNIQUE KEY `uq_riwayat_register_periode` (`id_register`,`tahun`,`triwulan`),
  KEY `idx_riwayat_register` (`id_register`),
  CONSTRAINT `fk_riwayat_register` FOREIGN KEY (`id_register`) REFERENCES `mri_register` (`id_register`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_setting`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_setting` (
  `kunci` varchar(50) NOT NULL,
  `nilai` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `mri_tingkat_risiko`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mri_tingkat_risiko` (
  `id_tingkat` int(11) NOT NULL AUTO_INCREMENT,
  `urut_tampil` int(11) NOT NULL,
  `nama_tingkat` varchar(50) NOT NULL,
  `skor_min` int(11) NOT NULL,
  `skor_max` int(11) NOT NULL,
  `warna` varchar(20) DEFAULT NULL,
  `aksi` enum('Accept','Monitor','Treat','Escalate') NOT NULL DEFAULT 'Monitor',
  `deskripsi` text DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) NOT NULL DEFAULT 'seed',
  `modified_at` datetime DEFAULT NULL,
  `modified_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_tingkat`),
  UNIQUE KEY `uq_skor_min` (`skor_min`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;


-- =====================================================================
-- Modul Monitoring & Evaluasi RKAP UPK (monev)
-- Prefix tabel: mv_  (terpisah dari modul evaluasi lama: ev_)
-- =====================================================================

CREATE TABLE IF NOT EXISTS `mv_indikator` (
  `id_indikator` int(11) NOT NULL AUTO_INCREMENT,
  `kode` varchar(30) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kategori` varchar(30) NOT NULL,
  `satuan` varchar(30) NOT NULL,
  `jenis_penilaian` enum('positif','negatif') NOT NULL DEFAULT 'positif',
  `bobot` decimal(5,2) NOT NULL DEFAULT '0.00',
  `metode_total` enum('sum','avg','last') NOT NULL DEFAULT 'sum',
  `metode_akumulasi` enum('sum','avg','last') NOT NULL DEFAULT 'sum',
  `urutan` int(11) NOT NULL DEFAULT '0',
  `aktif` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_indikator`),
  UNIQUE KEY `kode` (`kode`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_konfigurasi` (
  `kunci` varchar(50) NOT NULL,
  `nilai` varchar(100) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_periode` (
  `id_periode` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` year(4) NOT NULL,
  `bulan` tinyint(2) NOT NULL,
  `status` enum('BUKA','KUNCI') NOT NULL DEFAULT 'BUKA',
  `keterangan` varchar(255) DEFAULT NULL,
  `user_update` varchar(100) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_periode`),
  UNIQUE KEY `tahun_bulan` (`tahun`,`bulan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_import_batch` (
  `id_batch` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` year(4) NOT NULL,
  `versi` int(11) NOT NULL DEFAULT '1',
  `nama_file` varchar(255) NOT NULL,
  `path_file` varchar(255) DEFAULT NULL,
  `hash_file` varchar(64) DEFAULT NULL,
  `id_upk` int(11) DEFAULT NULL,
  `nama_upk_terdeteksi` varchar(100) DEFAULT NULL,
  `user_import` varchar(100) DEFAULT NULL,
  `status` enum('IMPORTED','GAGAL') NOT NULL DEFAULT 'IMPORTED',
  `catatan` text,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_batch`),
  KEY `tahun` (`tahun`),
  KEY `id_upk` (`id_upk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_target_versi` (
  `id_versi` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` year(4) NOT NULL,
  `versi` int(11) NOT NULL DEFAULT '1',
  `status` enum('aktif','arsip') NOT NULL DEFAULT 'aktif',
  `id_batch` int(11) DEFAULT NULL,
  `user_pembuat` varchar(100) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_versi`),
  UNIQUE KEY `tahun_versi` (`tahun`,`versi`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_target` (
  `id_target` int(11) NOT NULL AUTO_INCREMENT,
  `id_versi` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `id_upk` int(11) NOT NULL,
  `bulan` tinyint(2) NOT NULL,
  `id_indikator` int(11) NOT NULL,
  `nilai` decimal(20,4) NOT NULL DEFAULT '0.0000',
  `sumber` enum('pdf','database','manual') NOT NULL DEFAULT 'pdf',
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_target`),
  UNIQUE KEY `target_unik` (`id_versi`,`id_upk`,`bulan`,`id_indikator`),
  KEY `cari` (`tahun`,`id_upk`,`bulan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_evaluasi` (
  `id_evaluasi` int(11) NOT NULL AUTO_INCREMENT,
  `id_upk` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `bulan` tinyint(2) NOT NULL,
  `id_versi` int(11) DEFAULT NULL,
  `status` enum('DRAFT','SUBMITTED','REVISION','APPROVED') NOT NULL DEFAULT 'DRAFT',
  `catatan_upk` text,
  `user_input` varchar(100) DEFAULT NULL,
  `tgl_submit` datetime DEFAULT NULL,
  `user_review` varchar(100) DEFAULT NULL,
  `tgl_review` datetime DEFAULT NULL,
  `catatan_review` text,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_evaluasi`),
  UNIQUE KEY `upk_periode` (`id_upk`,`tahun`,`bulan`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_evaluasi_detail` (
  `id_detail` int(11) NOT NULL AUTO_INCREMENT,
  `id_evaluasi` int(11) NOT NULL,
  `id_indikator` int(11) NOT NULL,
  `target` decimal(20,4) DEFAULT NULL,
  `realisasi` decimal(20,4) DEFAULT NULL,
  `selisih` decimal(20,4) DEFAULT NULL,
  `capaian` decimal(8,2) DEFAULT NULL,
  `status_indikator` varchar(30) DEFAULT NULL,
  `analisis` text,
  `catatan_review` text,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_detail`),
  UNIQUE KEY `evaluasi_indikator` (`id_evaluasi`,`id_indikator`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_tindak_lanjut` (
  `id_tl` int(11) NOT NULL AUTO_INCREMENT,
  `id_detail` int(11) NOT NULL,
  `masalah` text,
  `tindakan` text,
  `pic` varchar(100) DEFAULT NULL,
  `deadline` date DEFAULT NULL,
  `status_tl` enum('BELUM','PROSES','SELESAI') NOT NULL DEFAULT 'BELUM',
  `hasil` text,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_tl`),
  UNIQUE KEY `detail_unik` (`id_detail`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `mv_review` (
  `id_review` int(11) NOT NULL AUTO_INCREMENT,
  `id_evaluasi` int(11) NOT NULL,
  `user_review` varchar(100) DEFAULT NULL,
  `keputusan` enum('APPROVE','REVISI') NOT NULL,
  `catatan` text,
  `created_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_review`),
  KEY `evaluasi` (`id_evaluasi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ---------------------------------------------------------------------
-- Master 11 indikator (sesuai spec section 6). Bobot total = 100.
-- metode_total  : aturan kolom Total pada PDF RKAP (validasi import)
-- metode_akumulasi : aturan hitung kumulatif Januari s.d. bulan terpilih
-- ---------------------------------------------------------------------
INSERT INTO `mv_indikator`
(`kode`,`nama`,`kategori`,`satuan`,`jenis_penilaian`,`bobot`,`metode_total`,`metode_akumulasi`,`urutan`,`aktif`,`created_at`) VALUES
('SR_BARU','SR Baru','Pelanggan','SR','positif',6.00,'sum','sum',1,1,NOW()),
('PEMBUKAAN','Pembukaan','Pelanggan','Sambungan','positif',5.00,'sum','sum',2,1,NOW()),
('PENUTUPAN','Penutupan','Pelanggan','Sambungan','negatif',5.00,'sum','sum',3,1,NOW()),
('PENCABUTAN','Pencabutan','Pelanggan','Sambungan','negatif',4.00,'sum','sum',4,1,NOW()),
('REKENING','Jumlah Rekening','Pelanggan','Rekening','positif',5.00,'sum','last',5,1,NOW()),
('TERA','Tera Meter','Meter','Unit','positif',5.00,'sum','sum',6,1,NOW()),
('GANTI','Ganti Meter','Meter','Unit','positif',5.00,'sum','sum',7,1,NOW()),
('EFISIENSI','Efisiensi Penagihan','Penagihan','%','positif',20.00,'avg','avg',8,1,NOW()),
('PENDAPATAN','Pendapatan','Keuangan','Rp','positif',30.00,'sum','sum',9,1,NOW()),
('PEMAKAIAN','Pemakaian Air','Pemakaian','m3','positif',10.00,'sum','sum',10,1,NOW()),
('POLA','Pola Konsumsi','Pemakaian','m3/rekening','positif',5.00,'avg','avg',11,1,NOW())
ON DUPLICATE KEY UPDATE `nama`=VALUES(`nama`), `kategori`=VALUES(`kategori`), `satuan`=VALUES(`satuan`),
  `jenis_penilaian`=VALUES(`jenis_penilaian`), `bobot`=VALUES(`bobot`), `metode_total`=VALUES(`metode_total`),
  `metode_akumulasi`=VALUES(`metode_akumulasi`), `urutan`=VALUES(`urutan`);

INSERT INTO `mv_konfigurasi` (`kunci`,`nilai`,`keterangan`) VALUES
('threshold_tercapai','100','Capaian minimal dianggap Tercapai (%)'),
('threshold_perhatian','90','Capaian minimal dianggap Perlu Perhatian (%)'),
('cap_capaian','100','Batas maksimum capaian yang dipakai menghitung skor (%)'),
('total_toleransi','0.05','Toleransi selisih verifikasi total PDF'),
('wajib_analisis','0','1 = analisis wajib untuk semua indikator, 0 = hanya yang tidak tercapai')
ON DUPLICATE KEY UPDATE `keterangan`=VALUES(`keterangan`);

-- Tabel data historis perkembangan UPK (2023-2026), dipakai menu Perkembangan UPK.
CREATE TABLE IF NOT EXISTS `mv_perkembangan_historis` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_upk` INT NOT NULL,
  `tahun` SMALLINT NOT NULL,
  `bulan` TINYINT NOT NULL,
  `pelanggan` INT NULL,
  `pendapatan` DECIMAL(18,2) NULL,
  `pemakaian` DECIMAL(18,2) NULL,
  `pola` DECIMAL(12,4) NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unik_upk_periode` (`id_upk`,`tahun`,`bulan`),
  KEY `idx_tahun` (`tahun`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

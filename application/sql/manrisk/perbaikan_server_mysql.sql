-- =====================================================================
-- PERBAIKAN DATABASE SERVER (MySQL) UNTUK MODUL MANRISK
--
-- Untuk server yang database-nya belum mengikuti migrasi terbaru.
-- Aman dijalankan berulang: tabel pakai IF NOT EXISTS, kolom/indeks
-- hanya ditambahkan bila belum ada.
--
-- Cara pakai: pilih database aplikasi di phpMyAdmin, buka tab SQL,
-- tempel seluruh isi file ini, lalu klik Kirim/Go.
--
-- Catatan: file ini tidak mengubah atau menghapus data yang sudah ada.
-- =====================================================================
SET NAMES utf8mb4;

DROP PROCEDURE IF EXISTS tmp_tambah_kolom;

DELIMITER $$
CREATE PROCEDURE tmp_tambah_kolom(IN p_tabel VARCHAR(64), IN p_kolom VARCHAR(64), IN p_definisi TEXT)
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = p_tabel
      AND COLUMN_NAME = p_kolom
  ) THEN
    SET @s = CONCAT('ALTER TABLE `', p_tabel, '` ADD COLUMN `', p_kolom, '` ', p_definisi);
    PREPARE st FROM @s;
    EXECUTE st;
    DEALLOCATE PREPARE st;
  END IF;
END$$
DELIMITER ;

-- ---------------------------------------------------------------------
-- 0. Samakan nama kolom urutan (server lama memakai `urut`)
-- ---------------------------------------------------------------------
SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_akibat' AND COLUMN_NAME = 'urut');
SET @ada2 := (SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_akibat' AND COLUMN_NAME = 'urutan');
SET @s := IF(@ada > 0 AND @ada2 = 0,
  'ALTER TABLE `mri_akibat` CHANGE COLUMN `urut` `urutan` int(11) NOT NULL DEFAULT 1',
  'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @ada := (SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_checklist_item' AND COLUMN_NAME = 'urut');
SET @ada2 := (SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_checklist_item' AND COLUMN_NAME = 'urutan');
SET @s := IF(@ada > 0 AND @ada2 = 0,
  'ALTER TABLE `mri_checklist_item` CHANGE COLUMN `urut` `urutan` int(11) NOT NULL DEFAULT 0',
  'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------------
-- 1. Tabel mri_setting (migrasi 14)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mri_setting` (
  `kunci` varchar(50) NOT NULL,
  `nilai` varchar(255) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`kunci`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

INSERT INTO `mri_setting` (`kunci`, `nilai`, `keterangan`)
VALUES ('tahun_aktif', '2027', 'Tahun siklus manajemen risiko yang sedang aktif')
ON DUPLICATE KEY UPDATE `kunci` = `kunci`;

-- =====================================================================
-- MIGRASI 11 · KOMUNIKASI & KONSULTASI — ISO 31000:2018 Klausa 6.2
-- Target: MySQL/MariaDB 10.4 · CodeIgniter 3.1.11
--
-- Jalankan pada database yang sudah memakai modul manrisk (mri_*).
-- Aman dijalankan berulang: tabel memakai IF NOT EXISTS, kunci memakai
-- ON DUPLICATE KEY, dan pemindahan data konsultasi lama memakai NOT EXISTS.
--
-- Isi materi QRMO slide 30-31:
--   - tiga langkah: dengarkan, selaraskan, uji & konfirmasi
--   - empat pertanyaan kunci: sasaran, risiko, kontrol, tindakan
--   - lima hasil yang diharapkan (kolom hasil_*)
-- =====================================================================
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS `mri_komunikasi` (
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
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- Foto pendukung sesi (boleh lebih dari satu per sesi).
CREATE TABLE IF NOT EXISTS `mri_komunikasi_foto` (
  `id_foto` int(11) NOT NULL AUTO_INCREMENT,
  `id_komunikasi` int(11) NOT NULL,
  `nama_file` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `created_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_foto`),
  KEY `idx_komfoto_komunikasi` (`id_komunikasi`),
  CONSTRAINT `fk_komfoto_komunikasi` FOREIGN KEY (`id_komunikasi`)
    REFERENCES `mri_komunikasi` (`id_komunikasi`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- Kunci transaksi baru (muncul otomatis di menu Pengaturan).
INSERT INTO `mri_kunci` (`kode_kunci`, `nama_kunci`, `status_kunci`)
VALUES ('komunikasi_risiko', 'Edit Komunikasi & Konsultasi', 0)
ON DUPLICATE KEY UPDATE `nama_kunci` = VALUES(`nama_kunci`);

-- Pindahkan konsultasi yang selama ini dicatat pada dokumen Lingkup agar
-- riwayat lama tetap terlihat di menu Komunikasi & Konsultasi.
-- Data di mri_lingkup tidak dihapus (tetap menjadi ringkasan dokumen).
INSERT INTO `mri_komunikasi` (
  `tahun`, `triwulan`, `id_upk`, `id_lingkup`, `tanggal`, `metode`, `topik`,
  `pihak_terlibat`, `pic_komunikasi`, `q_sasaran`, `q_risiko`, `q_kontrol`, `q_tindakan`,
  `hasil_pemahaman`, `hasil_prioritas`, `hasil_validasi`, `hasil_kesepakatan`, `hasil_tindak_lanjut`,
  `ringkasan_hasil`, `pic_tindak_lanjut`, `status`, `created_at`, `created_by`
)
SELECT
  l.tahun,
  l.triwulan,
  l.id_upk,
  l.id_lingkup,
  COALESCE(l.tanggal_konsultasi, DATE(l.created_at)) AS tanggal,
  'Rapat',
  LEFT(CONCAT('Konsultasi ', l.nama_lingkup), 200) AS topik,
  l.peserta,
  l.pic_konsultasi,
  l.q_sasaran,
  l.q_risiko,
  l.q_kontrol,
  l.q_tindakan,
  CASE WHEN COALESCE(l.q_sasaran, '') <> '' THEN 1 ELSE 0 END,
  CASE WHEN COALESCE(l.q_risiko, '') <> '' THEN 1 ELSE 0 END,
  CASE WHEN COALESCE(l.q_kontrol, '') <> '' THEN 1 ELSE 0 END,
  CASE WHEN COALESCE(l.q_tindakan, '') <> '' THEN 1 ELSE 0 END,
  CASE WHEN COALESCE(l.pic_konsultasi, '') <> '' THEN 1 ELSE 0 END,
  l.hasil_konsultasi,
  l.pic_konsultasi,
  CASE WHEN COALESCE(l.hasil_konsultasi, '') <> '' THEN 'SELESAI' ELSE 'DRAFT' END,
  l.created_at,
  COALESCE(NULLIF(l.created_by, ''), 'migrasi')
FROM `mri_lingkup` l
WHERE (
    COALESCE(l.peserta, '') <> ''
    OR COALESCE(l.hasil_konsultasi, '') <> ''
    OR COALESCE(l.q_sasaran, '') <> ''
    OR COALESCE(l.q_risiko, '') <> ''
    OR COALESCE(l.q_kontrol, '') <> ''
    OR COALESCE(l.q_tindakan, '') <> ''
  )
  AND NOT EXISTS (
    SELECT 1 FROM `mri_komunikasi` k WHERE k.id_lingkup = l.id_lingkup
  );
-- =====================================================================
-- 13_create_mri_checklist.sql
--
-- Checklist & Target Manajemen Risiko (tahun-agnostik).
--
-- Tiga tabel:
--   1. mri_checklist_item    -> template butir checklist (tetap, dipakai semua tahun)
--   2. mri_checklist_target  -> target tanggal/PIC per tahun
--                               id_upk = 0  : target global (semua unit)
--                               id_upk > 0  : override untuk unit tertentu
--   3. mri_checklist_centang -> centang manual per tahun + unit
--
-- Aman dijalankan berulang (CREATE IF NOT EXISTS + ON DUPLICATE KEY).
-- =====================================================================

SET FOREIGN_KEY_CHECKS = 0;

-- ---------------------------------------------------------------------
-- 1. Template butir checklist
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mri_checklist_item` (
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
  KEY `idx_checklist_tahap` (`tahap_no`, `urutan`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- ---------------------------------------------------------------------
-- 2. Target per tahun (global atau override per unit)
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mri_checklist_target` (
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
  UNIQUE KEY `uq_checklist_target` (`tahun`, `id_upk`, `tahap_no`, `kode_item`),
  KEY `idx_checklist_target_tahun` (`tahun`, `id_upk`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- ---------------------------------------------------------------------
-- 3. Centang manual per tahun + unit
-- ---------------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `mri_checklist_centang` (
  `id_centang` int(11) NOT NULL AUTO_INCREMENT,
  `tahun` smallint(4) NOT NULL,
  `id_upk` int(11) NOT NULL,
  `kode_item` varchar(50) NOT NULL,
  `selesai` tinyint(1) NOT NULL DEFAULT 0,
  `catatan` text DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `updated_by` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id_centang`),
  UNIQUE KEY `uq_checklist_centang` (`tahun`, `id_upk`, `kode_item`),
  KEY `idx_checklist_centang_tahun` (`tahun`, `id_upk`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci ROW_FORMAT=DYNAMIC;

-- ---------------------------------------------------------------------
-- Seed template butir checklist
--
-- tahap_no:
--   0 = Pengaturan & Sasaran (persiapan)
--   1 = Komunikasi & Konsultasi
--   2 = Lingkup & Konteks
--   3 = Identifikasi Risiko
--   4 = Analisis Risiko
--   5 = Evaluasi Risiko
--   6 = Perlakuan Risiko
--   7 = Peninjauan
--   8 = Pelaporan
--
-- auto_metric = NULL berarti butir hanya bisa dicentang manual.
-- ---------------------------------------------------------------------
INSERT INTO `mri_checklist_item`
(`tahap_no`, `kode_item`, `judul`, `keterangan`, `rute`, `auto_metric`, `urutan`) VALUES
-- Tahap 0 — Pengaturan & Sasaran
(0, 'T0-01', 'Skala level risiko sesuai kebijakan', 'Skala 3 level (Rendah/Sedang/Tinggi) dan rentangnya sudah benar.', 'manrisk/pengaturan', NULL, 1),
(0, 'T0-02', 'Risk appetite / tolerance per kategori terisi', 'Diisi bila kebijakan risiko mengharuskan appetite per kategori.', 'manrisk/pengaturan', 'appetite', 2),
(0, 'T0-03', 'Kunci periode dalam keadaan terbuka', 'Pengisian hanya bisa dilakukan bila periode tidak terkunci.', 'manrisk/pengaturan', 'kunci_terbuka', 3),
(0, 'T0-04', 'Sasaran / objektif tahun ini terdaftar', 'Minimal satu sasaran SMART sudah tercatat untuk tahun berjalan.', 'manrisk/objektif', 'objektif_ada', 4),
(0, 'T0-05', 'Seluruh sasaran sudah direkonsiliasi', 'Status rekonsiliasi semua objektif = SELESAI.', 'manrisk/objektif', 'objektif_rekon', 5),

-- Tahap 1 — Komunikasi & Konsultasi
(1, 'T1-01', 'Minimal satu sesi komunikasi tercatat', 'Sesi rapat/FGD/wawancara/sosialisasi sudah didokumentasikan.', 'manrisk/komunikasi', 'komunikasi_ada', 1),
(1, 'T1-02', 'Sesi komunikasi berstatus SELESAI', 'Sesi sudah ditutup dengan ringkasan dan tindak lanjut.', 'manrisk/komunikasi', 'komunikasi_selesai', 2),
(1, 'T1-03', 'Empat pertanyaan kunci terjawab', 'Sasaran, risiko, kontrol, dan tindakan selanjutnya sudah dijawab.', 'manrisk/komunikasi', 'komunikasi_4q', 3),
(1, 'T1-04', 'Lima hasil sesi tercentang', 'Pemahaman, prioritas, validasi, kesepakatan, dan tindak lanjut.', 'manrisk/komunikasi', 'komunikasi_5hasil', 4),
(1, 'T1-05', 'Tindak lanjut punya PIC dan target selesai', 'Setiap tindak lanjut wajib memiliki penanggung jawab dan tenggat.', 'manrisk/komunikasi', 'komunikasi_tindak', 5),

-- Tahap 2 — Lingkup & Konteks
(2, 'T2-01', 'Dokumen lingkup tahun ini dibuat', 'Minimal satu dokumen lingkup sudah tersedia.', 'manrisk/lingkup', 'lingkup_ada', 1),
(2, 'T2-02', 'Status lingkup FINAL', 'Dokumen sudah diselesaikan, bukan lagi DRAFT.', 'manrisk/lingkup', 'lingkup_final', 2),
(2, 'T2-03', 'Konteks internal dan eksternal terisi', 'Kondisi internal dan eksternal yang memengaruhi risiko sudah dicatat.', 'manrisk/lingkup', 'lingkup_konteks', 3),
(2, 'T2-04', 'Kriteria acuan terisi', 'Skala likelihood, consequence, matrix, dan appetite sudah dirujuk.', 'manrisk/lingkup', 'lingkup_kriteria', 4),
(2, 'T2-05', 'Hasil konsultasi lingkup terisi', 'Kesimpulan konsultasi dan empat pertanyaan kunci sudah ada.', 'manrisk/lingkup', 'lingkup_hasil', 5),
(2, 'T2-06', 'Dokumen lingkup dikomunikasikan ke pihak terkait', 'Pastikan unit teknis, keuangan, dan SPI menerima dokumen ini.', 'manrisk/lingkup', NULL, 6),

-- Tahap 3 — Identifikasi Risiko
(3, 'T3-01', 'Risiko tahun ini terdaftar', 'Minimal satu risiko sudah masuk risk register.', 'manrisk/register', 'register_ada', 1),
(3, 'T3-02', 'Uraian risiko, penyebab, dan peristiwa terisi', 'Rumusan memuat penyebab, peristiwa, dan dampak terhadap sasaran.', 'manrisk/register', 'register_lengkap', 2),
(3, 'T3-03', 'Setiap risiko terkait minimal satu objektif', 'Kaitan risiko ke sasaran/KPI wajib dicentang di form register.', 'manrisk/register', 'register_objektif', 3),
(3, 'T3-04', 'Setiap risiko punya sasaran/KPI', 'Kolom sasaran/KPI terisi untuk seluruh risiko.', 'manrisk/register', 'register_kpi', 4),
(3, 'T3-05', 'Setiap risiko punya minimal satu akibat', 'Daftar akibat risiko sudah diisi minimal satu baris.', 'manrisk/register', 'register_akibat', 5),
(3, 'T3-06', 'Kode risiko unik dan sesuai segmen', 'Format IJT-SEG-NN dan tidak ada kode yang bentrok.', 'manrisk/register', NULL, 6),

-- Tahap 4 — Analisis Risiko
(4, 'T4-01', 'Skor inherent terisi (L x D)', 'Likelihood dan dampak sebelum kontrol sudah dinilai.', 'manrisk/analisa', 'analisa_inherent', 1),
(4, 'T4-02', 'Skor residual terisi (L x D)', 'Likelihood dan dampak setelah kontrol yang ada sudah dinilai.', 'manrisk/analisa', 'analisa_residual', 2),
(4, 'T4-03', 'Risk Owner terisi', 'Pihak yang berwenang dan akuntabel, bukan sekadar pelaksana.', 'manrisk/analisa', 'analisa_owner', 3),
(4, 'T4-04', 'Residual tidak lebih tinggi dari inherent', 'Kontrol harus menurunkan atau menjaga skor risiko.', 'manrisk/analisa', 'analisa_logika', 4),
(4, 'T4-05', 'Ringkasan analisis terisi', 'Simpulan kondisi risiko dan kontrolnya sudah ditulis.', 'manrisk/analisa', 'analisa_ringkasan', 5),

-- Tahap 5 — Evaluasi Risiko
(5, 'T5-01', 'Seluruh risiko sudah dievaluasi', 'Setiap risiko memiliki satu catatan evaluasi.', 'manrisk/evaluasi', 'evaluasi_cakupan', 1),
(5, 'T5-02', 'Keputusan evaluasi terisi', 'Setiap evaluasi memiliki keputusan Accept/Monitor/Treat/Escalate berdasarkan perbandingan skor residual dengan kriteria/ambang.', 'manrisk/evaluasi', 'evaluasi_keputusan', 2),
(5, 'T5-03', 'Alasan keputusan terisi', 'Alasan wajib ada, terutama bila keputusan berbeda dari rekomendasi band.', 'manrisk/evaluasi', 'evaluasi_alasan', 3),
(5, 'T5-04', 'Override band sudah ditinjau Admin/Auditor', 'Evaluasi berstatus PERLU_REVIEW sudah ditandai ditinjau.', 'manrisk/evaluasi', 'evaluasi_review', 4),
(5, 'T5-05', 'Eskalasi tercatat untuk risiko yang perlu', 'Risiko dengan perlu_eskalasi = 1 sudah memiliki tujuan eskalasi.', 'manrisk/evaluasi', 'evaluasi_eskalasi', 5),
(5, 'T5-06', 'Keputusan evaluasi disepakati Risk Owner', 'Konfirmasi lisan/tertulis dari Risk Owner sudah diperoleh.', 'manrisk/evaluasi', NULL, 6),

-- Tahap 6 — Perlakuan Risiko
(6, 'T6-01', 'Risiko Treat/Escalate punya rencana perlakuan', 'Setiap risiko yang perlu ditangani sudah memiliki rencana.', 'manrisk/perlakuan', 'perlakuan_treat', 1),
(6, 'T6-02', 'Strategi dan alasan strategi terisi', 'AVOID/REDUCE/SHARE/ACCEPT beserta alasannya sudah dipilih.', 'manrisk/perlakuan', 'perlakuan_strategi', 2),
(6, 'T6-03', 'Uraian tindakan dan indikator sukses terisi', 'Aksi konkret dan ukuran keberhasilannya sudah ditulis.', 'manrisk/perlakuan', 'perlakuan_tindakan', 3),
(6, 'T6-04', 'PIC dan jadwal perlakuan terisi', 'Pelaksana, tanggal mulai, dan tanggal selesai sudah ada.', 'manrisk/perlakuan', 'perlakuan_pic', 4),
(6, 'T6-05', 'Status laksana diperbarui', 'Tidak seluruh rencana masih berstatus BELUM.', 'manrisk/perlakuan', 'perlakuan_status', 5),
(6, 'T6-06', 'Anggaran perlakuan disetujui', 'Pastikan anggaran sudah masuk RKAP atau disetujui pimpinan.', 'manrisk/perlakuan', NULL, 6),
(6, 'T6-07', 'Rencana perlakuan disetujui Administrator', 'Setiap rencana sudah melalui verifikasi: DRAFT/DIAJUKAN/DITOLAK belum final, hanya DISETUJUI yang dihitung.', 'manrisk/perlakuan', 'perlakuan_verifikasi', 7),

-- Tahap 7 — Peninjauan
(7, 'T7-01', 'Monitoring triwulan berjalan', 'Setiap risiko aktif memiliki catatan monitoring tahun ini.', 'manrisk/monitoring', 'monitoring_cakupan', 1),
(7, 'T7-02', 'Skor baru (L x D) tercatat', 'Skor hasil monitoring sudah diisi, bukan hanya skor lama.', 'manrisk/monitoring', 'monitoring_skor', 2),
(7, 'T7-03', 'Hasil monitoring terisi', 'Kondisi aktual dan efektivitas kontrol sudah dicatat.', 'manrisk/monitoring', 'monitoring_hasil', 3),
(7, 'T7-04', 'Perubahan skor dijelaskan', 'Bila skor naik/turun, sebab perubahan wajib diisi.', 'manrisk/monitoring', 'monitoring_sebab', 4),
(7, 'T7-05', 'Perlu reassess ditindaklanjuti', 'Risiko yang ditandai reassess sudah memiliki tanggal review.', 'manrisk/monitoring', 'monitoring_reassess', 5),
(7, 'T7-06', 'Evaluasi ditinjau bila skor berubah', 'Perubahan level risiko sudah dikonfirmasi ke pemilik risiko.', 'manrisk/monitoring', NULL, 6),

-- Tahap 8 — Pelaporan
(8, 'T8-01', 'Laporan Operasional tersedia', 'Laporan operasional tahun berjalan sudah disusun.', 'manrisk/laporan', 'laporan_operasional', 1),
(8, 'T8-02', 'Laporan Manajemen tersedia', 'Laporan manajemen tahun berjalan sudah disusun.', 'manrisk/laporan', 'laporan_manajemen', 2),
(8, 'T8-03', 'Laporan Dewan Pengawas tersedia', 'Laporan untuk Dewan Pengawas sudah disusun.', 'manrisk/laporan', 'laporan_pengawas', 3),
(8, 'T8-04', 'Laporan Tahunan tersedia', 'Laporan tahunan manajemen risiko sudah disusun.', 'manrisk/laporan', 'laporan_tahunan', 4),
(8, 'T8-05', 'Laporan FINAL dan disahkan', 'Status FINAL, disahkan oleh pejabat, dan tanggal pengesahan terisi.', 'manrisk/laporan', 'laporan_sah', 5),
(8, 'T8-06', 'Laporan ditinjau manajemen sebelum disahkan', 'Pastikan kesimpulan dan rencana tindak lanjut sudah ditinjau.', 'manrisk/laporan', NULL, 6)
ON DUPLICATE KEY UPDATE
  `tahap_no`   = VALUES(`tahap_no`),
  `judul`      = VALUES(`judul`),
  `keterangan` = VALUES(`keterangan`),
  `rute`       = VALUES(`rute`),
  `auto_metric`= VALUES(`auto_metric`),
  `urutan`     = VALUES(`urutan`),
  `aktif`      = 1;

SET FOREIGN_KEY_CHECKS = 1;
-- ---------------------------------------------------------------------
-- 5. Kolom tambahan per tabel (migrasi 12, 15, 16, 17, 18, 20, 21, 22)
-- ---------------------------------------------------------------------
-- Register
CALL tmp_tambah_kolom('mri_register','tujuan_kegiatan','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_register','diproses','tinyint(1) NOT NULL DEFAULT 0');

-- Analisa
CALL tmp_tambah_kolom('mri_analisa','kontrol_efektivitas','enum(''TE'',''KE'',''E'') DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','status_inherent','enum(''DRAFT'',''DIAJUKAN'',''DISETUJUI'',''DITOLAK'') NOT NULL DEFAULT ''DRAFT''');
CALL tmp_tambah_kolom('mri_analisa','diajukan_inherent_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','diajukan_inherent_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','verifikasi_inherent_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','verifikasi_inherent_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','catatan_inherent','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','status_residual','enum(''DRAFT'',''DIAJUKAN'',''DISETUJUI'',''DITOLAK'') NOT NULL DEFAULT ''DRAFT''');
CALL tmp_tambah_kolom('mri_analisa','diajukan_residual_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','diajukan_residual_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','verifikasi_residual_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','verifikasi_residual_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','catatan_residual','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','catatan_pengajuan_inherent','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','ditarik_inherent_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','ditarik_inherent_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','catatan_pengajuan_residual','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','ditarik_residual_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_analisa','ditarik_residual_by','varchar(100) DEFAULT NULL');

-- Perlakuan
CALL tmp_tambah_kolom('mri_perlakuan','status_verifikasi','enum(''DRAFT'',''DIAJUKAN'',''DISETUJUI'',''DITOLAK'') NOT NULL DEFAULT ''DISETUJUI''');
CALL tmp_tambah_kolom('mri_perlakuan','diajukan_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','diajukan_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','verifikasi_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','verifikasi_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','catatan_verifikasi','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','catatan_pengajuan','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','ditarik_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','ditarik_by','varchar(100) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','output_hasil','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','target_l','int(11) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','target_d','int(11) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','target_nilai','int(11) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_perlakuan','target_level','varchar(50) DEFAULT NULL');

-- Evaluasi
CALL tmp_tambah_kolom('mri_evaluasi','keputusan_band','varchar(20) DEFAULT NULL');
CALL tmp_tambah_kolom('mri_evaluasi','status_review','enum(''SESUAI'',''PERLU_REVIEW'',''DITINJAU'') NOT NULL DEFAULT ''SESUAI''');
CALL tmp_tambah_kolom('mri_evaluasi','catatan_review','text DEFAULT NULL');
CALL tmp_tambah_kolom('mri_evaluasi','reviewed_at','datetime DEFAULT NULL');
CALL tmp_tambah_kolom('mri_evaluasi','reviewed_by','varchar(100) DEFAULT NULL');

-- Kunci per tahun
CALL tmp_tambah_kolom('mri_kunci','tahun','smallint(4) NOT NULL DEFAULT 0');

-- Laporan per unit
CALL tmp_tambah_kolom('mri_laporan','id_upk','int(11) NOT NULL DEFAULT 0');

-- ---------------------------------------------------------------------
-- 6. Indeks
-- ---------------------------------------------------------------------
-- mri_kunci: ganti unique kode_kunci menjadi (kode_kunci, tahun)
SET @ada := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_kunci' AND INDEX_NAME = 'uq_kode_kunci');
SET @s := IF(@ada > 0, 'ALTER TABLE `mri_kunci` DROP INDEX `uq_kode_kunci`', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @ada := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_kunci' AND INDEX_NAME = 'uq_kode_tahun');
SET @s := IF(@ada = 0, 'ALTER TABLE `mri_kunci` ADD UNIQUE KEY `uq_kode_tahun` (`kode_kunci`, `tahun`)', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- mri_analisa: indeks antrean verifikasi
SET @ada := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_analisa' AND INDEX_NAME = 'idx_status_inherent');
SET @s := IF(@ada = 0, 'ALTER TABLE `mri_analisa` ADD KEY `idx_status_inherent` (`status_inherent`)', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @ada := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_analisa' AND INDEX_NAME = 'idx_status_residual');
SET @s := IF(@ada = 0, 'ALTER TABLE `mri_analisa` ADD KEY `idx_status_residual` (`status_residual`)', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- mri_laporan: unique key menyertakan id_upk
SET @ada_kolom_upk := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_laporan'
    AND INDEX_NAME = 'uq_laporan' AND COLUMN_NAME = 'id_upk');
SET @ada_idx := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_laporan' AND INDEX_NAME = 'uq_laporan');
SET @s := IF(@ada_idx > 0 AND @ada_kolom_upk = 0,
  'ALTER TABLE `mri_laporan` DROP INDEX `uq_laporan`, ADD UNIQUE KEY `uq_laporan` (`tahun`,`triwulan`,`jenis_laporan`,`id_upk`)',
  'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

SET @ada := (SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'mri_laporan' AND INDEX_NAME = 'idx_laporan_upk');
SET @s := IF(@ada = 0, 'ALTER TABLE `mri_laporan` ADD KEY `idx_laporan_upk` (`id_upk`)', 'SELECT 1');
PREPARE st FROM @s; EXECUTE st; DEALLOCATE PREPARE st;

-- ---------------------------------------------------------------------
-- 7. Isi nilai awal (backfill) agar data lama tetap dianggap sah
-- ---------------------------------------------------------------------
UPDATE `mri_analisa`
SET `status_inherent` = 'DISETUJUI',
    `verifikasi_inherent_at` = COALESCE(`modified_at`, `created_at`),
    `verifikasi_inherent_by` = COALESCE(NULLIF(`modified_by`, ''), `created_by`, 'seed')
WHERE `nilai_inherent` IS NOT NULL
  AND `status_inherent` = 'DRAFT';

UPDATE `mri_analisa`
SET `status_residual` = 'DISETUJUI',
    `verifikasi_residual_at` = COALESCE(`modified_at`, `created_at`),
    `verifikasi_residual_by` = COALESCE(NULLIF(`modified_by`, ''), `created_by`, 'seed')
WHERE `nilai_residual` IS NOT NULL
  AND `status_residual` = 'DRAFT';

UPDATE `mri_perlakuan`
SET `verifikasi_at` = COALESCE(`verifikasi_at`, `modified_at`, `created_at`),
    `verifikasi_by` = COALESCE(NULLIF(`verifikasi_by`, ''), NULLIF(`modified_by`, ''), NULLIF(`created_by`, ''), 'migrasi')
WHERE `status_verifikasi` = 'DISETUJUI'
  AND (`verifikasi_at` IS NULL OR `verifikasi_by` IS NULL OR `verifikasi_by` = '');

-- Rencana perlakuan baru wajib DRAFT -> DIAJUKAN -> DISETUJUI.
ALTER TABLE `mri_perlakuan`
  MODIFY COLUMN `status_verifikasi` enum('DRAFT','DIAJUKAN','DISETUJUI','DITOLAK') NOT NULL DEFAULT 'DRAFT';

UPDATE `mri_analisa`
SET `kontrol_efektivitas` = CASE
    WHEN `kontrol_ada` = 'Ada' AND `memadai` = 'Memadai' THEN 'E'
    WHEN `kontrol_ada` = 'Ada' THEN 'KE'
    ELSE NULL
  END
WHERE `kontrol_efektivitas` IS NULL;

UPDATE `mri_laporan` SET `id_upk` = 0 WHERE `id_upk` IS NULL;

-- ---------------------------------------------------------------------
-- 8. Bersih-bersih
-- ---------------------------------------------------------------------
DROP PROCEDURE IF EXISTS tmp_tambah_kolom;

SELECT 'SELESAI' AS status;

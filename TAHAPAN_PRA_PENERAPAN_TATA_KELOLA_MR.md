# TAHAPAN PRA-PENERAPAN PENYESUAIAN TATA KELOLA MANAJEMEN RISIKO

## Perumdam Ijen Tirta — Modul Manrisk

| Keterangan | Isi |
|---|---|
| Versi | 1.0 |
| Tanggal | 6 November 2026 |
| Status | Draf untuk persetujuan |
| Lingkup | Tahapan persiapan sebelum penerapan keputusan D1–D5 |
| Acuan | SNI ISO 31000:2018, QRMO Perpamsi Jatim 28 September 2026, Ringkasan MR Perumdam Ijen Tirta, Panduan MR Perumdam Ijen Tirta |
| Perubahan kode | Belum ada. Dokumen ini adalah gerbang persetujuan sebelum kode diubah |

---

## 1. Tujuan Dokumen

Dokumen ini menjawab satu kebutuhan: **apa yang harus disiapkan dan diselesaikan sebelum perubahan D1–D5 dikerjakan**. Tujuannya agar perubahan tidak langsung menyentuh kode tanpa baseline, desain akses, rencana migrasi, dan skenario uji yang disepakati.

Dokumen ini bukan dokumen teknis final. Dokumen ini adalah **peta jalan pra-penerapan** dengan gerbang keputusan di setiap tahap.

---

## 2. Status Pekerjaan Saat Ini

| Hal | Status |
|---|---|
| Perbaikan error 1062 pada riwayat skor | Selesai dan teruji |
| Checklist & Target serta Status per UPK | Selesai dan teruji |
| Keputusan D1–D5 | Sudah ditetapkan, belum diterapkan |
| Perubahan kode untuk D1–D5 | Belum dimulai |
| Dokumen tahapan pra-penerapan | Dokumen ini |

---

## 3. Keputusan D1–D5 yang Menjadi Dasar

| Kode | Keputusan | Arti teknis | Konsekuensi utama |
|---|---|---|---|
| D1 | Risk Owner ditambahkan ke Register, **opsional** | Tambah kolom `id_risk_owner` nullable di `mri_register`; backfill dari `mri_analisa`; tampilkan di detail dan laporan | Tidak memutus alur lama; owner tetap wajib dipilih saat Analisa |
| D2 | SPI dibuatkan **role khusus SPI** | Tambah role `SPI` pada kolom `bagian`; pemetaan sidebar; hak lihat semua unit dan review evaluasi; tanpa hak tulis data risiko | Perlu akun uji baru dan matriks akses yang tegas |
| D3 | Pengesahan laporan oleh **Administrator + role Direksi/Pengesah** | Tambah role `Direksi`; method `bolehSahkan()`; status FINAL hanya lewat aksi sahkan; form selalu DRAFT | Operator unit tidak bisa lagi membuat laporan FINAL |
| D4 | Keuangan tetap boleh **menulis lintas unit khusus Laporan** | Hak tulis berbasis modul: `aksesTulisSemuaUnit('laporan')`; modul lain hanya baca | Perlu pemisahan hak lihat dan hak ubah per modul |
| D5 | Evaluasi dibuat **dua tampilan**: satu baris per risiko dan riwayat per triwulan | Satu tabel evaluasi per periode; tampilan utama mengambil periode terbaru; tab riwayat menampilkan semua triwulan | Perlu kolom `tahun`, kunci unik periode, dan backfill data lama |

---

## 4. Prinsip dan Guardrail

1. **Tidak ada perubahan kode sebelum Tahap 0–4 selesai.** Tahap 0–4 adalah gerbang persiapan.
2. **Satu sprint satu tujuan.** Jangan mencampur perbaikan akses dengan migrasi skema.
3. **Backup sebelum migrasi.** Setiap migrasi wajib diuji pada salinan database, bukan langsung pada database kerja.
4. **Data lama tidak dihapus.** Backfill dilakukan dengan kolom nullable, bukan mengganti atau menghapus baris.
5. **Hak akses dijaga dua lapis.** Controller menolak permintaan tidak berhak; view menyembunyikan tombol yang tidak boleh dipakai.
6. **Tampilan tetap AdminLTE.** Tidak ada perubahan tema, struktur menu, atau pola tabel yang sudah ada.
7. **Checklist & Target tetap tahun-agnostik.** Target global, override unit, dan centang manual tidak diubah.
8. **CSRF tidak diaktifkan pada sprint ini.** Pengaktifan CSRF adalah pekerjaan terpisah karena menyentuh seluruh form.
9. **Tidak menyentuh perubahan lama yang tidak terkait.** Perubahan `Analisa.php` yang sudah ada di repo tidak dicampur ke commit sprint ini.

---

## 5. Peta Tahapan Pra-Penerapan

| Tahap | Nama | Output utama | Gerbang lulus |
|---|---|---|---|
| 0 | Persetujuan dan pembekuan ruang lingkup | Dokumen ini ditandatangani | Scope dan penanggung jawab disetujui |
| 1 | Baseline dan inventarisasi | Laporan baseline data, akun, role, file | Angka baseline cocok dengan database |
| 2 | Desain tata kelola target | Matriks akses, definisi role, alur persetujuan | Matriks akses disetujui |
| 3 | Desain teknis dan rencana migrasi | Peta file, rancangan migrasi, rancangan uji | Review teknis selesai |
| 4 | Persiapan lingkungan dan rollback | Backup, branch kerja, akun uji, prosedur rollback | Uji restore berhasil |
| 5 | Sprint 1 — akses, review, pengesahan | Kode Sprint 1 dan hasil uji | UAT Sprint 1 lulus |
| 6 | Sprint 2 — risk owner di Register | Migrasi 14 dan kode terkait | UAT Sprint 2 lulus |
| 7 | Sprint 3 — evaluasi per periode | Migrasi 15 dan kode terkait | UAT Sprint 3 lulus |
| 8 | Sprint 4 — jejak monitoring dan KRI | Kode Sprint 4, migrasi KRI bila disetujui | UAT Sprint 4 lulus |
| 9 | UAT menyeluruh dan rilis | Berita acara UAT, paket rilis | Go-live disetujui |
| 10 | Sosialisasi dan pemantauan pasca-rilis | Panduan pengguna, log pemantauan | Tidak ada temuan kritis |

---

## 6. Rincian Tahap 0–4 (Wajib Selesai Sebelum D1–D5)

### Tahap 0 — Persetujuan dan Pembekuan Ruang Lingkup

**Tujuan:** memastikan semua pihak memahami apa yang diubah dan apa yang tidak diubah.

**Aktivitas:**
1. Finalkan dokumen ini dan tandatangani lembar persetujuan pada Lampiran B.
2. Tetapkan penanggung jawab: pemilik proses, pelaksana teknis, penguji, dan penyetuju.
3. Bekukan ruang lingkup pada D1–D5. KRI, notifikasi, dan log aktivitas tidak masuk kecuali disetujui terpisah.
4. Tetapkan lingkungan uji dan jadwal. Jangan memakai database produksi untuk uji migrasi.
5. Tetapkan daftar akun uji: Administrator, Direksi, SPI, Auditor, Keuangan, satu akun UPK, satu akun Umum.

**Output:** dokumen bertanda tangan, daftar penanggung jawab, daftar akun uji.

**Gerbang lulus:** tidak ada perubahan kode sebelum dokumen ini disetujui.

---

### Tahap 1 — Baseline dan Inventarisasi

**Tujuan:** mencatat kondisi awal agar perubahan bisa diukur dan dikembalikan.

**Aktivitas:**
1. Catat jumlah data per tabel: register, analisa, evaluasi, monitoring, perlakuan, laporan, riwayat skor.
2. Catat daftar akun dan role saat ini, termasuk akun `spi` dan `auditor`.
3. Catat daftar file yang akan disentuh dan file yang tidak boleh disentuh.
4. Uji dan catat perilaku saat ini: siapa bisa menulis lintas unit, siapa bisa review, siapa bisa membuat laporan FINAL.
5. Simpan hasil baseline pada folder `docs/baseline/` atau lampiran dokumen ini.
6. Pastikan backup database penuh sudah dibuat dan bisa dibuka.

**Output:** laporan baseline, backup database, daftar akun dan file.

**Gerbang lulus:** angka baseline cocok dengan database; backup terverifikasi.

**Contoh query baseline:**

```sql
USE asset;

SELECT 'register' AS tabel, COUNT(*) AS jumlah FROM mri_register
UNION ALL SELECT 'analisa', COUNT(*) FROM mri_analisa
UNION ALL SELECT 'evaluasi', COUNT(*) FROM mri_evaluasi
UNION ALL SELECT 'monitoring', COUNT(*) FROM mri_monitoring
UNION ALL SELECT 'perlakuan', COUNT(*) FROM mri_perlakuan
UNION ALL SELECT 'laporan', COUNT(*) FROM mri_laporan
UNION ALL SELECT 'riwayat_skor', COUNT(*) FROM mri_riwayat_skor;

SELECT bagian, COUNT(*) AS jumlah FROM user GROUP BY bagian;

SELECT id_register, tahun, kode_risiko, id_upk FROM mri_register ORDER BY tahun, id_register;

SELECT id_register, tahun, triwulan FROM mri_monitoring ORDER BY id_register, tahun, triwulan;
```

---

### Tahap 2 — Desain Tata Kelola Target

**Tujuan:** menetapkan siapa boleh melihat, mengubah, meninjau, dan mengesahkan.

**Aktivitas:**
1. Tetapkan definisi role baru: `SPI` dan `Direksi`.
2. Tetapkan matriks akses pada Bagian 7 dokumen ini.
3. Tetapkan aturan teknis:
   - `aksesLihatSemuaUnit()` untuk membaca lintas unit.
   - `aksesTulisSemuaUnit($modul)` untuk mengubah lintas unit.
   - `bolehReview()` untuk meninjau evaluasi.
   - `bolehSahkan()` untuk mengesahkan laporan.
4. Tetapkan bahwa Keuangan hanya mendapat tulis lintas unit pada modul `laporan`.
5. Tetapkan bahwa SPI dan Auditor hanya membaca dan meninjau, tidak menulis data risiko.
6. Tetapkan bahwa Direksi hanya membaca dan mengesahkan, tidak menulis data risiko.
7. Tetapkan alur persetujuan: DRAFT → FINAL hanya melalui aksi sahkan oleh role berwenang.
8. Tetapkan aturan tampilan: tombol tambah, ubah, hapus, review, dan sahkan disembunyikan bila role tidak berhak.

**Output:** matriks akses disetujui, definisi role, alur persetujuan.

**Gerbang lulus:** matriks akses ditandatangani; tidak ada role yang memiliki hak tulis tanpa dasar tugas.

---

### Tahap 3 — Desain Teknis dan Rencana Migrasi

**Tujuan:** menerjemahkan keputusan tata kelola menjadi rancangan teknis yang aman.

**Aktivitas:**
1. Susun peta file dan fungsi yang akan diubah.
2. Susun urutan migrasi database.
3. Susun rancangan backfill data lama.
4. Susun rancangan rollback per sprint.
5. Susun skenario uji regresi dan UAT.
6. Review teknis bersama pelaksana dan penguji.

**Output:** peta file, rancangan migrasi, rancangan uji, prosedur rollback.

**Gerbang lulus:** tidak ada migrasi yang dijalankan sebelum rancangan dan rollback disetujui.

**Rancangan urutan migrasi:**

| Nomor | Nama migrasi | Sprint | Isi | Sifat |
|---|---|---|---|---|
| 14 | `14_add_risk_owner_register.sql` | Sprint 2 | Tambah `id_risk_owner` nullable di `mri_register`, backfill dari `mri_analisa` | Aditif |
| 15 | `15_evaluasi_per_periode.sql` | Sprint 3 | Tambah `tahun`, bersihkan duplikat, tambah unique `(id_register, tahun, triwulan)`, backfill | Aditif dan konsolidasi |
| 16 | `16_kri.sql` | Sprint 4 opsional | Tabel KRI dan ambang batas | Aditif |

**Catatan:** nomor 13 sudah dipakai untuk checklist. Nomor 14 dan seterusnya belum dipakai.

**Contoh kerangka migrasi 14:**

```sql
ALTER TABLE mri_register
  ADD COLUMN id_risk_owner INT NULL AFTER id_kategori;

UPDATE mri_register r
JOIN mri_analisa a ON a.id_register = r.id_register
SET r.id_risk_owner = a.id_risk_owner
WHERE r.id_risk_owner IS NULL;
```

**Contoh kerangka migrasi 15:**

```sql
ALTER TABLE mri_evaluasi
  ADD COLUMN tahun INT NULL AFTER id_register;

UPDATE mri_evaluasi e
JOIN mri_register r ON r.id_register = e.id_register
SET e.tahun = r.tahun
WHERE e.tahun IS NULL;

-- Sebelum unique, sisakan satu baris terbaru per periode.
-- Baris duplikat harus diperiksa manual sebelum dihapus.

ALTER TABLE mri_evaluasi
  ADD UNIQUE KEY uq_eval_periode (id_register, tahun, triwulan);
```

---

### Tahap 4 — Persiapan Lingkungan dan Rollback

**Tujuan:** memastikan perubahan bisa diuji dan dikembalikan tanpa kehilangan data.

**Aktivitas:**
1. Backup database penuh.
2. Buat salinan database uji dari backup.
3. Buat branch kerja atau worktree terpisah.
4. Siapkan akun uji untuk semua role.
5. Uji restore backup ke database uji.
6. Siapkan prosedur rollback per sprint.
7. Pastikan file migrasi disimpan di `application/sql/manrisk/`.

**Output:** backup, database uji, branch kerja, akun uji, prosedur rollback.

**Gerbang lulus:** restore backup berhasil; aplikasi berjalan normal di database uji.

---

## 7. Matriks Akses Target

| Role | Lihat semua unit | Ubah data risiko | Review evaluasi | Sahkan laporan | Monitoring |
|---|---|---|---|---|---|
| Administrator | Ya | Ya, semua modul | Ya | Ya | Ya |
| Direksi | Ya | Tidak | Tidak | Ya | Tidak |
| SPI | Ya | Tidak | Ya | Tidak | Tidak |
| Auditor | Ya | Tidak | Ya | Tidak | Tidak |
| Keuangan | Ya | Terbatas, hanya Laporan | Tidak | Tidak | Tidak |
| UPK | Tidak, unit sendiri | Unit sendiri | Tidak | Tidak | Unit sendiri |
| Umum | Tidak, unit sendiri | Unit sendiri | Tidak | Tidak | Unit sendiri |
| Perencanaan | Tidak, unit sendiri | Unit sendiri | Tidak | Tidak | Unit sendiri |
| Pemeliharaan | Tidak, unit sendiri | Unit sendiri | Tidak | Tidak | Unit sendiri |
| Langgan | Tidak, unit sendiri | Unit sendiri | Tidak | Tidak | Unit sendiri |

**Aturan tambahan:**
- Hak tulis tetap dibatasi kunci periode. Role berhak pun tidak bisa menulis bila periode dikunci.
- Hak lihat tidak sama dengan hak ubah. SPI, Auditor, Direksi, dan Keuangan boleh melihat lintas unit tanpa boleh mengubah.
- Pengesahan laporan tidak boleh dilakukan oleh operator unit, termasuk melalui form ubah laporan.

---

## 8. Pemetaan D1–D5 ke Sprint

| Sprint | Keputusan | Fokus | Migrasi | Alasan urutan |
|---|---|---|---|---|
| Sprint 1 | D2, D3, D4 | Akses, review SPI, pengesahan laporan | Tidak ada | Menutup risiko kewenangan tanpa menyentuh skema |
| Sprint 2 | D1 | Risk owner opsional di Register | 14 | Perubahan skema kecil dan terisolasi |
| Sprint 3 | D5 | Evaluasi per periode dan riwayat triwulan | 15 | Perlu konsolidasi data dan kunci unik |
| Sprint 4 | D5 lanjutan | Jejak monitoring dan KRI opsional | 16 opsional | Bergantung pada evaluasi per periode |

---

## 9. Rincian Sprint 1 — Akses, Review, dan Pengesahan

**Tujuan:** menutup tiga celah kritis tanpa migrasi database.

**Aktivitas teknis:**
1. `application/core/MY_Controller.php`
   - Tambah daftar role yang boleh melihat semua unit.
   - Tambah method `aksesTulisSemuaUnit($modul)`.
   - Ubah `tolakBilaBukanUnit()` agar memakai hak tulis, bukan hak lihat.
   - Pertahankan `aksesSemuaUnit()` untuk kebutuhan baca.
2. `application/controllers/manrisk/Evaluasi.php`
   - Perluas `bolehReview()` agar mencakup `SPI`.
3. `application/controllers/manrisk/Laporan.php`
   - Tambah `bolehSahkan()`.
   - `form()` selalu menyimpan DRAFT.
   - `sahkan()` menolak role yang tidak berhak.
4. `application/controllers/manrisk/*`
   - Audit pemakaian `aksesSemuaUnit()` untuk keperluan tulis.
   - Pastikan modul selain Laporan tidak memberi tulis lintas unit kepada Keuangan.
5. `application/views/manrisk/*`
   - Sembunyikan tombol tambah, ubah, hapus, review, dan sahkan berdasarkan role.
   - Jangan hanya mengandalkan kunci periode.
6. `application/core/MY_Controller.php` dan sidebar
   - Tambah pemetaan sidebar untuk role `SPI` dan `Direksi`.
7. Data akun
   - Ubah akun `spi` menjadi role `SPI`.
   - Buat atau tetapkan akun `direksi` dengan role `Direksi`.
   - Pastikan `id_bagian` akun lintas unit tidak memaksa satu unit.

**Kriteria lulus:**
- Akun UPK tidak bisa mengubah unit lain melalui URL langsung.
- Akun SPI bisa melihat semua unit dan meninjau evaluasi, tetapi tidak bisa menulis data risiko.
- Akun Auditor bisa melihat dan meninjau, tetapi tidak bisa menulis data risiko.
- Akun Keuangan bisa menulis lintas unit hanya di modul Laporan.
- Operator unit tidak bisa membuat laporan FINAL dari form.
- Administrator tetap bisa menjalankan semua fungsi.
- Tidak ada error 403 atau 500 pada halaman lama.

---

## 10. Rincian Sprint 2 — Risk Owner di Register

**Tujuan:** menampilkan pemilik risiko sejak register tanpa memutus alur yang ada.

**Aktivitas teknis:**
1. Jalankan migrasi 14 pada database uji.
2. Backfill owner dari `mri_analisa` ke `mri_register`.
3. `Register.php`
   - Simpan `id_risk_owner` bila diisi.
   - Jangan wajibkan saat tambah atau ubah.
4. `view_register_form.php`
   - Tambah pilihan risk owner, opsional.
5. `view_register.php` dan `view_register_detail.php`
   - Tampilkan owner dan badge bila belum diisi.
6. Laporan dan checklist
   - Tampilkan owner bila kolom tersedia.
7. Analisa tetap menjadi tempat wajib memilih owner.

**Kriteria lulus:**
- Register lama menampilkan owner hasil backfill.
- Register baru bisa menyimpan owner atau dibiarkan kosong.
- Risiko tanpa owner tetap bisa disimpan dan dianalisis.
- Tidak ada perubahan perilaku pada form Analisa.

---

## 11. Rincian Sprint 3 — Evaluasi Dua Tampilan

**Tujuan:** memenuhi D5: satu baris per risiko untuk tampilan kerja, dan riwayat per triwulan untuk audit.

**Aktivitas teknis:**
1. Jalankan migrasi 15 pada database uji.
2. Periksa dan selesaikan duplikat sebelum memasang kunci unik.
3. `Model_mri_evaluasi.php`
   - `simpan()` mencari baris berdasarkan register, tahun, dan triwulan.
   - `getByRegister()` mengembalikan evaluasi periode terbaru.
   - Tambah `getRiwayatPeriode()` untuk semua triwulan.
4. `Evaluasi.php`
   - Form dan review memakai periode aktif.
   - Tampilkan tab atau panel riwayat per triwulan.
5. `view_evaluasi.php`, `view_evaluasi_form.php`, `view_evaluasi_review.php`
   - Tampilan utama tetap satu baris per risiko.
   - Riwayat per triwulan tampil di panel terpisah.
6. Uji khusus: ubah TW1 tidak boleh menimpa TW2.

**Kriteria lulus:**
- Evaluasi TW1 dan TW2 untuk risiko yang sama tersimpan sebagai dua baris.
- Tampilan utama hanya menampilkan evaluasi terbaru per risiko.
- Riwayat menampilkan semua periode secara berurutan.
- Tidak ada error 1062.
- Data evaluasi lama tetap ada dan tahunnya terisi.

---

## 12. Rincian Sprint 4 — Jejak Monitoring dan KRI

**Tujuan:** memastikan perubahan residual dari monitoring tercatat dan, bila disetujui, KRI terstruktur.

**Aktivitas teknis:**
1. `Monitoring.php`
   - Setelah `perbaruiResidual()`, panggil `catatRiwayat()` dengan periode monitoring.
2. `Model_mri_evaluasi.php`
   - Pastikan `catatRiwayat()` aman bila evaluasi belum ada.
3. KRI opsional
   - Tabel `mri_kri` atau kolom tambahan.
   - Form KRI di perlakuan atau monitoring.
   - Rekap KRI di laporan.
4. Uji khusus: monitoring yang menyinkronkan residual membuat snapshot baru.

**Kriteria lulus:**
- Snapshot lama tetap ada.
- Snapshot baru tercatat pada periode yang benar.
- Tidak ada duplikat periode.
- KRI, bila disetujui, bisa diisi dan ditampilkan sesuai role.

---

## 13. Skenario UAT

| ID | Skenario | Role | Hasil yang diharapkan |
|---|---|---|---|
| UAT-01 | Buka register unit lain melalui URL langsung | UPK | Ditolak dan kembali ke daftar |
| UAT-02 | Tambah register unit sendiri | UPK | Berhasil |
| UAT-03 | Tambah register unit lain | UPK | Ditolak |
| UAT-04 | Lihat semua unit | SPI | Berhasil |
| UAT-05 | Ubah register | SPI | Ditolak |
| UAT-06 | Tinjau evaluasi | SPI | Berhasil |
| UAT-07 | Ubah data risiko | Auditor | Ditolak |
| UAT-08 | Tinjau evaluasi | Auditor | Berhasil |
| UAT-09 | Simpan laporan dengan status FINAL dari form | UPK | Ditolak atau disimpan sebagai DRAFT |
| UAT-10 | Sahkan laporan | Operator unit | Ditolak |
| UAT-11 | Sahkan laporan | Direksi | Berhasil |
| UAT-12 | Sahkan laporan | Administrator | Berhasil |
| UAT-13 | Tulis laporan lintas unit | Keuangan | Berhasil |
| UAT-14 | Tulis register lintas unit | Keuangan | Ditolak |
| UAT-15 | Simpan register tanpa owner | UPK | Berhasil |
| UAT-16 | Simpan analisa tanpa owner | UPK | Ditolak sesuai aturan lama |
| UAT-17 | Simpan evaluasi TW1 lalu TW2 | UPK | Dua baris riwayat, tampilan utama TW2 |
| UAT-18 | Ubah evaluasi TW1 setelah TW2 ada | UPK | TW2 tidak berubah |
| UAT-19 | Monitoring menyinkronkan residual | UPK | Snapshot baru tercatat |
| UAT-20 | Buka Checklist & Target | Semua role | Tetap berjalan, target dan centang tidak berubah |

---

## 14. Manajemen Risiko Perubahan

| Risiko | Dampak | Kemungkinan | Mitigasi | Pemilik |
|---|---|---|---|---|
| Role baru salah peta sidebar | Menu tidak muncul atau muncul menu terlarang | Sedang | Uji login setiap role; siapkan sidebar khusus | Teknis |
| Hak tulis lintas unit masih bocor | Data unit lain berubah | Sedang | Audit semua controller; uji URL langsung | Teknis |
| Backfill owner kosong | Register lama tanpa owner | Tinggi | Kolom nullable; tampilkan badge belum diisi | Teknis |
| Duplikat evaluasi menggagalkan unique | Migrasi 15 gagal | Tinggi | Deteksi dan konsolidasi sebelum unique | Teknis |
| Laporan FINAL lama berubah | Dokumen resmi tidak konsisten | Rendah | Jangan migrasi status; hanya ubah jalur baru | Proses |
| Data uji tercampur produksi | Data kotor | Sedang | Database uji terpisah; backup sebelum migrasi | Teknis |
| Perubahan lama ikut ter-commit | Riwayat kode kacau | Sedang | Commit per sprint; jangan `git add -A` | Teknis |
| Pengguna bingung karena tombol hilang | Operasional terganggu | Sedang | Sosialisasi dan panduan role | Proses |

---

## 15. Rencana Rollback

| Sprint | Titik rollback | Cara rollback |
|---|---|---|
| Sprint 1 | Sebelum commit | `git checkout` file yang diubah; tidak ada migrasi |
| Sprint 2 | Setelah migrasi 14 | Hapus kolom `id_risk_owner`; kembalikan kode Register |
| Sprint 3 | Setelah migrasi 15 | Kembalikan kode model dan view; kolom `tahun` dan unique dihapus hanya bila data sudah aman |
| Sprint 4 | Setelah perubahan monitoring | Kembalikan pemanggilan snapshot; KRI dihapus bila belum dipakai |

**Aturan:** rollback data hanya dilakukan setelah backup terbaru tersedia. Jangan menghapus kolom yang masih dipakai kode lama.

---

## 16. Perkiraan Waktu

| Tahap | Perkiraan | Ketergantungan |
|---|---|---|
| Tahap 0 | 1 hari | Tidak ada |
| Tahap 1 | 1–2 hari | Tahap 0 |
| Tahap 2 | 1–2 hari | Tahap 1 |
| Tahap 3 | 1–2 hari | Tahap 2 |
| Tahap 4 | 1 hari | Tahap 3 |
| Sprint 1 | 2–3 hari | Tahap 4 |
| Sprint 2 | 1–2 hari | Sprint 1 |
| Sprint 3 | 2–3 hari | Sprint 2 |
| Sprint 4 | 2–3 hari | Sprint 3 |
| UAT dan rilis | 2 hari | Semua sprint |

Total perkiraan: **14–21 hari kerja**, tergantung ketersediaan penguji dan akun.

---

## 17. Kriteria Go / No-Go

**Go** bila:
- Dokumen ini disetujui.
- Baseline dan backup tersedia.
- Matriks akses disetujui.
- Migrasi diuji pada database salinan.
- Akun uji untuk semua role tersedia.
- Rollback per sprint disepakati.

**No-Go** bila:
- Belum ada backup.
- Matriks akses masih diperdebatkan.
- Role `SPI` dan `Direksi` belum ditetapkan.
- Database uji belum tersedia.
- Penguji belum ditunjuk.

---

## 18. Lampiran A — Checklist Baseline

- [ ] Backup database penuh dibuat.
- [ ] Jumlah register, analisa, evaluasi, monitoring, perlakuan, laporan, dan riwayat dicatat.
- [ ] Daftar akun dan role dicatat.
- [ ] Akun `spi` dan `auditor` diidentifikasi.
- [ ] Perilaku tulis lintas unit saat ini diuji.
- [ ] Perilaku review evaluasi saat ini diuji.
- [ ] Perilaku pengesahan laporan saat ini diuji.
- [ ] Daftar file yang akan diubah disetujui.
- [ ] Daftar file yang tidak boleh diubah dicatat.
- [ ] Database uji dibuat dari backup.

---

## 19. Lampiran B — Lembar Persetujuan

| Peran | Nama | Jabatan | Tanda tangan | Tanggal |
|---|---|---|---|---|
| Pemilik proses |  |  |  |  |
| Pelaksana teknis |  |  |  |  |
| Penguji |  |  |  |  |
| Penyetuju |  |  |  |  |

Dengan menandatangani dokumen ini, pihak-pihak menyetujui ruang lingkup D1–D5, urutan sprint, matriks akses, dan rencana rollback.

---

## 20. Lampiran C — Daftar File yang Akan Disentuh

| Sprint | File | Perubahan |
|---|---|---|
| Sprint 1 | `application/core/MY_Controller.php` | Daftar role, hak lihat, hak tulis per modul, sidebar |
| Sprint 1 | `application/controllers/manrisk/Evaluasi.php` | `bolehReview()` mencakup SPI |
| Sprint 1 | `application/controllers/manrisk/Laporan.php` | `bolehSahkan()`, form selalu DRAFT |
| Sprint 1 | `application/controllers/manrisk/*` | Audit pemakaian hak tulis |
| Sprint 1 | `application/views/manrisk/*` | Sembunyikan tombol berdasarkan role |
| Sprint 2 | `application/sql/manrisk/14_add_risk_owner_register.sql` | Kolom owner dan backfill |
| Sprint 2 | `application/controllers/manrisk/Register.php` | Simpan owner opsional |
| Sprint 2 | `application/views/manrisk/view_register_form.php` | Pilihan owner |
| Sprint 2 | `application/views/manrisk/view_register.php` | Tampilkan owner |
| Sprint 2 | `application/views/manrisk/view_register_detail.php` | Tampilkan owner |
| Sprint 3 | `application/sql/manrisk/15_evaluasi_per_periode.sql` | Tahun, unique, backfill |
| Sprint 3 | `application/models/Model_mri_evaluasi.php` | Upsert per periode, riwayat |
| Sprint 3 | `application/controllers/manrisk/Evaluasi.php` | Periode aktif dan riwayat |
| Sprint 3 | `application/views/manrisk/view_evaluasi*.php` | Tampilan utama dan riwayat |
| Sprint 4 | `application/controllers/manrisk/Monitoring.php` | Snapshot setelah sinkronisasi |
| Sprint 4 | `application/sql/manrisk/16_kri.sql` | KRI opsional |

---

## 21. Lampiran D — Istilah

| Istilah | Arti |
|---|---|
| Baseline | Kondisi awal data, akun, dan perilaku aplikasi sebelum perubahan |
| Backfill | Mengisi data lama pada kolom baru |
| Gate | Kriteria yang harus lulus sebelum tahap berikutnya |
| RACI | Matriks pelaksana, penanggung jawab, konsultasi, dan informasi |
| Risk Owner | Pemilik risiko yang bertanggung jawab atas penilaian dan pengendalian |
| SPI | Satuan Pengawasan Intern, Lini 3 yang memberi assurance |
| UAT | User Acceptance Test, uji penerimaan oleh pengguna |
| Rollback | Mengembalikan kode atau data ke kondisi sebelum perubahan |

---

**Dokumen ini belum mengubah kode apa pun. Penerapan D1–D5 baru dimulai setelah Tahap 0–4 dan lembar persetujuan diselesaikan.**

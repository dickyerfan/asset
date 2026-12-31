# PROJECT SPECIFICATION
# Aplikasi Monitoring & Evaluasi RKAP UPK Perumdam Ijen Tirta Bondowoso

## 1. Tujuan Dokumen

Dokumen ini menjadi acuan utama (project specification) untuk pengembangan aplikasi Monitoring & Evaluasi RKAP Unit Pelayanan Kecamatan (UPK) Perumdam Ijen Tirta Bondowoso menggunakan CodeIgniter 3 (CI3).

Dokumen dapat dibaca oleh developer maupun AI coding assistant sebagai konteks proyek.

---

## 2. Latar Belakang

Perumdam Ijen Tirta Bondowoso memiliki target RKAP bulanan yang telah ditetapkan untuk masing-masing UPK. Aplikasi ini **tidak bertugas membuat atau membagi target RKAP**. Aplikasi hanya mengambil target bulanan yang sudah tersedia dari sistem/database RKAP saat ini, lalu membandingkannya dengan realisasi bulanan yang diinput oleh UPK.

Tujuan utama:
1. Memantau pencapaian target RKAP setiap UPK.
2. Membandingkan target dengan realisasi secara otomatis.
3. Mengidentifikasi indikator yang tidak tercapai atau menyimpang.
4. Meminta UPK menjelaskan penyebab penyimpangan.
5. Meminta rencana tindak lanjut yang terukur.
6. Memungkinkan Kantor Pusat melakukan review dan persetujuan.
7. Menyediakan dashboard, laporan bulanan, kumulatif, dan perbandingan antar-UPK.
8. Menyediakan data evaluasi sebagai dasar keputusan manajemen.

---

## 3. Teknologi dan Batasan Pengembangan

- Framework: CodeIgniter 3 (CI3)
- Bahasa: PHP
- Database: MySQL/MariaDB
- Front-end: HTML, CSS, JavaScript, Bootstrap (sesuaikan dengan versi yang telah digunakan aplikasi)
- Pengembangan dilakukan bertahap dan mengikuti struktur aplikasi CI3 yang sudah dikenal oleh developer.
- Jangan mengubah struktur atau data aplikasi RKAP yang sudah berjalan tanpa analisis dan persetujuan.
- Aplikasi RKAP existing saat ini diketahui menggunakan MySQL, tetapi akses database dan struktur tabel sumber belum diketahui.
- Aplikasi RKAP saat ini dapat mengekspor target dalam bentuk PDF per UPK; contoh format PDF UPK Bondowoso Tahun 2027 telah tersedia dan menjadi acuan awal parser.
- **Metode integrasi tahap awal: import PDF per UPK** (upload, ekstraksi, preview, validasi, lalu simpan ke database target aplikasi evaluasi).
- **Metode alternatif/lanjutan: koneksi database MySQL read-only** ke database RKAP jika akses, keamanan, dan struktur datanya memungkinkan.
- Arsitektur harus mendukung kedua sumber (PDF dan database) tanpa membuat user UPK mengetik target RKAP.
- Jangan mengubah struktur atau data aplikasi RKAP existing tanpa analisis dan persetujuan.
- Nama tabel, kolom, relasi, dan query sumber RKAP **belum boleh diasumsikan**. Harus diperiksa dari database/proyek yang tersedia.

---

## 4. Ruang Lingkup MVP (Versi Awal)

### 4.1 Fitur yang termasuk
- Login dan hak akses pengguna.
- Master UPK.
- Master indikator evaluasi.
- Pemilihan periode (tahun dan bulan).
- Import target RKAP bulanan per UPK dari PDF.
- Preview, validasi, dan histori proses import target.
- Menyimpan target RKAP hasil import di database aplikasi evaluasi.
- Menyediakan opsi integrasi database RKAP MySQL read-only jika kelak akses tersedia.
- Input realisasi bulanan.
- Perhitungan otomatis target, realisasi, selisih, capaian, dan status.
- Analisis penyebab indikator yang belum tercapai.
- Rencana tindak lanjut.
- Submit evaluasi oleh UPK.
- Review/revisi/persetujuan oleh Kantor Pusat.
- Dashboard.
- Laporan bulanan.
- Laporan kumulatif.
- Ranking/perbandingan UPK, dengan catatan ranking tidak menggantikan analisis indikator individual.

### 4.2 Fitur yang dapat dikembangkan kemudian
- Integrasi data otomatis dari sistem rekening, penagihan, meter, pelanggan, dan keuangan.
- Monitoring NRW.
- Monitoring pelanggan 0 m3.
- Monitoring tunggakan dan aging.
- Monitoring keluhan pelanggan.
- Monitoring kualitas air dan kontinuitas layanan.
- Monitoring realisasi investasi.
- Notifikasi/email/WhatsApp.
- Export Excel/PDF.
- Analisis tren dan rekomendasi otomatis.

---

## 5. Pengguna dan Hak Akses

### 5.1 Admin
- Mengelola pengguna.
- Mengelola master UPK.
- Mengelola master indikator.
- Mengelola periode.
- Mengatur parameter status/skor.
- Mengelola import target RKAP PDF per UPK.
- Memeriksa preview, validasi, histori import, dan versi target.
- Mengelola sumber target (PDF atau database read-only jika integrasi diaktifkan).
- Melihat seluruh data.

### 5.2 User UPK
- Hanya melihat data UPK yang menjadi tanggung jawabnya.
- Memilih periode evaluasi.
- Melihat target RKAP.
- Menginput realisasi.
- Mengisi analisis penyimpangan.
- Mengisi tindak lanjut.
- Menyimpan draft.
- Submit evaluasi.
- Memperbaiki evaluasi apabila dikembalikan untuk revisi.

### 5.3 Kantor Pusat / Reviewer
- Melihat semua UPK.
- Memeriksa evaluasi yang disubmit.
- Memberikan catatan review.
- Mengembalikan evaluasi untuk revisi.
- Menyetujui evaluasi.
- Melihat laporan dan dashboard seluruh UPK.

### 5.4 Direksi
- Akses read-only terhadap dashboard, laporan, tren, dan hasil evaluasi.
- Tidak mengubah data input evaluasi.

Hak akses wajib divalidasi di server/controller, bukan hanya menyembunyikan menu di tampilan.

---

## 6. Indikator Evaluasi Utama

Evaluasi awal menggunakan 11 komponen yang telah ditentukan:

| No | Indikator | Satuan/Format | Jenis Penilaian Awal |
|---|---|---|---|
| 1 | Jumlah SR Baru | SR | Semakin tinggi semakin baik |
| 2 | Pembukaan | Sambungan/rekening | Semakin tinggi semakin baik |
| 3 | Penutupan | Sambungan/rekening | Semakin rendah semakin baik |
| 4 | Pencabutan | Sambungan/rekening | Semakin rendah semakin baik |
| 5 | Tera Meter | Unit | Semakin tinggi semakin baik |
| 6 | Ganti Meter | Unit | Semakin tinggi semakin baik |
| 7 | Efisiensi Penagihan | Persen (%) | Semakin tinggi semakin baik |
| 8 | Jumlah Rekening | Rekening | Sesuai target; umumnya semakin tinggi semakin baik |
| 9 | Pendapatan | Rupiah | Semakin tinggi semakin baik |
| 10 | Pemakaian Air | m3 | Dibanding target; interpretasi harus memperhatikan konteks |
| 11 | Pola Konsumsi | m3/rekening atau parameter yang ditetapkan | Dibanding target; perlu definisi operasional |

### Catatan penting
- Definisi dan sumber data setiap indikator harus disepakati.
- Indikator “Pembukaan”, “Penutupan”, “Pencabutan”, dan “Jumlah SR Baru” harus dibedakan secara jelas agar tidak terjadi double counting.
- “Pemakaian Air” dan “Pola Konsumsi” perlu definisi yang konsisten. Contoh pola konsumsi dapat berupa rata-rata pemakaian per rekening aktif, distribusi pelanggan berdasarkan kelompok konsumsi, atau ukuran lain yang disepakati.
- Untuk indikator yang memiliki target nol, formula persentase capaian tidak boleh menyebabkan pembagian dengan nol.
- Penutupan dan pencabutan tidak boleh dinilai menggunakan formula indikator positif secara langsung.

---

## 7. Logika Target vs Realisasi

Setiap indikator menampilkan:
- Target RKAP.
- Realisasi.
- Selisih.
- Persentase capaian, jika formula relevan.
- Status.
- Analisis.
- Tindak lanjut.

### 7.1 Indikator positif
Untuk indikator yang semakin tinggi semakin baik:

`Capaian (%) = Realisasi / Target x 100%`

Contoh:
- Target pendapatan: Rp100.000.000
- Realisasi: Rp90.000.000
- Capaian: 90%
- Selisih: -Rp10.000.000

Penanganan target nol:
- Jika target = 0, persentase capaian ditampilkan sebagai `N/A` atau menggunakan aturan khusus.
- Jangan melakukan pembagian dengan nol.
- Aturan target nol harus disepakati sebelum implementasi.

### 7.2 Indikator negatif
Untuk indikator yang semakin rendah semakin baik, seperti penutupan/pencabutan:
- Gunakan target maksimum atau batas yang telah disepakati.
- Status ditentukan berdasarkan realisasi dibanding batas.
- Jangan menggunakan formula `realisasi / target` sebagai satu-satunya ukuran.

Contoh konsep:
- Target pencabutan maksimal 2.
- Realisasi 1: memenuhi target.
- Realisasi 2: memenuhi batas.
- Realisasi 3: melebihi target dan perlu perhatian.

Nilai batas/status di atas hanya contoh. Parameter final harus disepakati manajemen.

### 7.3 Status awal (dapat dikonfigurasi)
Untuk indikator positif, contoh:
- `>= 100%`: Tercapai
- `90% - <100%`: Perlu Perhatian
- `<90%`: Tidak Tercapai

Status harus disimpan atau dihitung konsisten. Lebih baik threshold dikelola melalui konfigurasi daripada ditanam langsung di banyak file PHP.

---

## 8. Analisis dan Tindak Lanjut

Jika indikator tidak mencapai target atau melewati batas, UPK harus mengisi:

1. Penyebab/analisis.
2. Tindakan perbaikan.
3. PIC (penanggung jawab).
4. Target waktu penyelesaian.
5. Status tindak lanjut.
6. Hasil tindak lanjut (diisi kemudian).

Contoh:
- Indikator: Pendapatan
- Target: Rp100 juta
- Realisasi: Rp85 juta
- Penyebab: Penurunan pemakaian pelanggan dan pelanggan menunggak.
- Tindak lanjut: Penagihan pelanggan menunggak dan pemeriksaan pelanggan dengan pemakaian tidak normal.
- PIC: Kepala UPK/pegawai yang ditunjuk.
- Deadline: tanggal tertentu.

Analisis tidak harus diwajibkan untuk semua indikator yang tercapai; aturan wajib isi dapat dikonfigurasi.

---

## 8A. Integrasi dan Import Target RKAP (Keputusan Desain)

### Kondisi sistem sumber
- Aplikasi RKAP existing menggunakan MySQL.
- Akses database belum dipastikan.
- Aplikasi RKAP saat ini hanya diketahui menyediakan export PDF, dengan satu PDF per UPK.
- Contoh PDF Target Kinerja UPK Bondowoso Tahun 2027 menjadi acuan awal untuk struktur dan pola pembacaan.
- Format target berbentuk tabel horizontal: indikator pada baris dan Januari–Desember serta Total pada kolom.
- Terdapat 11 indikator yang menjadi dasar evaluasi. PDF konsolidasi (jika tersedia) merupakan data pembanding, bukan UPK yang mengisi evaluasi.

### Strategi integrasi
**Tahap awal: PDF Import.** Admin mengunggah PDF target per UPK. Sistem mengekstrak tahun, nama UPK, indikator, target bulanan, dan nilai total bila ada. Data tidak langsung disimpan; harus melalui preview dan validasi.

**Tahap lanjutan/opsional: MySQL read-only.** Jika database RKAP dapat diakses secara aman, aplikasi evaluasi boleh membaca target melalui koneksi terpisah dengan akun read-only. Tidak boleh ada operasi INSERT, UPDATE, DELETE, atau perubahan struktur terhadap database RKAP.

**Fallback:** PDF import tetap tersedia meskipun koneksi database langsung kelak diaktifkan, sebagai arsip sumber, fallback, dan sarana verifikasi.

### Workflow import PDF
1. Admin memilih tahun RKAP.
2. Admin memilih UPK atau mengunggah PDF yang memuat identitas UPK.
3. Sistem menyimpan file PDF sumber sebagai arsip import.
4. Parser mengekstrak teks/tabel dari PDF.
5. Sistem mengidentifikasi tahun, UPK, 11 indikator, 12 bulan, dan nilai total.
6. Sistem menormalisasi angka (format ribuan/desimal Indonesia, persen, dan nilai rupiah) tanpa mengubah makna.
7. Sistem menampilkan preview hasil ekstraksi.
8. Sistem melakukan validasi: UPK dikenal, tahun teridentifikasi, seluruh indikator ditemukan, 12 bulan tersedia, nilai numerik valid, indikator tidak duplikat, dan total diverifikasi sesuai aturan indikator.
9. Jika valid, Admin mengonfirmasi import.
10. Data target disimpan ke database Evaluasi dengan sumber, batch import, versi, dan referensi file.
11. Jika tidak valid, import ditolak atau ditandai untuk koreksi; data tidak boleh masuk sebagai target aktif tanpa persetujuan.

### Import per UPK dan batch
- MVP mendukung upload PDF satu UPK per file.
- Sediakan status import per UPK dan tahun agar Admin dapat melihat UPK yang sudah/belum memiliki target.
- Batch upload beberapa PDF dapat dikembangkan setelah parser stabil.
- Jika ada PDF konsolidasi, simpan sebagai target konsolidasi terpisah untuk dashboard/validasi; jangan dipetakan sebagai UPK biasa.

### Versi dan revisi target
- Target RKAP memiliki versi (misalnya versi awal dan revisi).
- Import baru untuk UPK/tahun yang sudah ada harus meminta konfirmasi apakah akan membuat versi baru atau mengganti target aktif.
- Simpan histori import dan siapa yang melakukan import.
- Evaluasi yang sudah disubmit/approved harus mempertahankan snapshot target yang digunakan; revisi target tidak boleh diam-diam mengubah evaluasi historis.
- Mekanisme revisi evaluasi yang terdampak harus dilakukan secara eksplisit dan tercatat.

### Validasi dan aturan total
- Jangan menganggap semua kolom Total merupakan penjumlahan 12 bulan.
- Indikator kuantitas/pendapatan/pemakaian yang bersifat akumulasi dapat menggunakan penjumlahan, sesuai format sumber.
- Efisiensi Penagihan dan Pola Konsumsi dapat menggunakan rata-rata atau metode lain sesuai definisi sumber; parser tidak boleh memaksakan SUM.
- Aturan perhitungan total setiap indikator harus dikonfigurasi/ditetapkan dan diuji terhadap PDF sumber.
- Jika nilai total di PDF berbeda dengan hasil perhitungan, tampilkan warning dan minta verifikasi, bukan mengubah nilai secara otomatis.

### Rancangan tabel terkait import
Tabel usulan (nama dapat disesuaikan):
- `rkap_import_batch`: identitas batch, tahun, sumber, nama file, hash file, user import, waktu, status, versi, catatan validasi.
- `rkap_import_file`: file sumber per UPK, path arsip, nama file, UPK yang terdeteksi/ditetapkan, status parsing, hasil validasi.
- `target_rkap_upk`: data target terstruktur per tahun, UPK, bulan, indikator, versi, nilai target, sumber, dan batch import.
- `target_rkap_konsolidasi`: target konsolidasi per tahun, bulan, indikator, versi, sumber, jika data konsolidasi diimport.

Target harus memiliki unique key yang mempertimbangkan tahun, UPK, bulan, indikator, dan versi (atau desain versi yang setara).

### Sumber target pada halaman evaluasi
- User UPK hanya melihat target; tidak boleh mengedit target.
- Form evaluasi mengambil target aktif untuk UPK/tahun/bulan.
- Saat evaluasi dibuat, target disalin sebagai snapshot ke detail evaluasi agar historis tidak berubah ketika target direvisi.
- Jika target belum diimport atau tidak lengkap, sistem menolak pembuatan/submission evaluasi dan menampilkan informasi kepada Admin.

### Pemeriksaan akses database RKAP
Tahap discovery harus memeriksa apakah akses database read-only dapat diberikan. Informasi yang dibutuhkan: host, database, struktur tabel target, master UPK/mapping, dan akun read-only. Jangan menaruh credential dalam source code; gunakan konfigurasi environment/konfigurasi server yang aman. Akses database langsung tidak menjadi blocker untuk MVP PDF import.

---

## 9. Alur Proses Bisnis

```mermaid
flowchart TD
    A[Target RKAP Bulanan Sudah Tersedia] --> B[User UPK Login]
    B --> C[Pilih Bulan dan Tahun Evaluasi]
    C --> D[Sistem Membaca Target RKAP]
    D --> E[UPK Input Realisasi 11 Indikator]
    E --> F[Validasi Data]
    F --> G[Perhitungan Otomatis]
    G --> H[Target vs Realisasi]
    H --> I[Selisih]
    H --> J[Capaian]
    H --> K[Status]
    H --> L[Analisis Penyimpangan]
    I --> M[UPK Mengisi Penyebab]
    J --> M
    K --> M
    L --> M
    M --> N[UPK Mengisi Tindak Lanjut]
    N --> O[Simpan Draft]
    O --> P{Siap Submit?}
    P -->|Belum| E
    P -->|Ya| Q[Submit Evaluasi]
    Q --> R[Kantor Pusat Review]
    R --> S{Keputusan Review}
    S -->|Revisi| T[Kembali ke UPK]
    T --> E
    S -->|Approve| U[Evaluasi Disetujui]
    U --> V[Dashboard dan Laporan]
    V --> W[Monitoring Periode Berikutnya]
```

### Alur status
`Draft -> Submitted -> Review -> Revision -> Submitted -> Approved -> Locked`

Definisi:
- Draft: sedang diisi dan belum disubmit.
- Submitted: sudah disubmit oleh UPK.
- Review: sedang diperiksa Kantor Pusat.
- Revision: dikembalikan untuk perbaikan.
- Approved: disetujui.
- Locked: periode dikunci agar data tidak berubah tanpa proses khusus.

---

## 10. Struktur Data Usulan

Struktur berikut adalah rancangan awal, bukan final. Nama tabel harus disesuaikan setelah memeriksa database aplikasi RKAP yang sebenarnya.

### 10.0 Tabel target dan import RKAP

#### `rkap_import_batch`
- `id`
- `tahun`
- `sumber` (pdf/database)
- `versi`
- `status` (uploaded/parsed/validated/imported/failed/cancelled)
- `user_import`
- `tanggal_import`
- `catatan`

#### `rkap_import_file`
- `id`
- `batch_id`
- `nama_file_asli`
- `path_arsip`
- `hash_file` (untuk mencegah import file identik berulang tanpa sengaja)
- `id_upk` (jika terdeteksi/ditentukan)
- `tahun_terdeteksi`
- `status_parsing`
- `hasil_validasi`

#### `target_rkap_upk`
- `id`
- `tahun`
- `versi`
- `id_upk`
- `bulan` (1–12)
- `indikator_id`
- `target`
- `sumber` (pdf/database/manual correction jika disetujui)
- `batch_id`
- `created_at`

#### `target_rkap_konsolidasi` (opsional)
- `id`
- `tahun`
- `versi`
- `bulan` (1–12)
- `indikator_id`
- `target`
- `sumber`
- `batch_id`

Konsolidasi dipakai untuk dashboard, rekonsiliasi, dan kontrol total. Konsolidasi bukan UPK yang mengisi evaluasi.

#### Snapshot target
Detail evaluasi menyimpan nilai target saat evaluasi dibuat/disiapkan. Target revisi tidak boleh mengubah evaluasi historis tanpa proses revisi yang tercatat.

### 10.1 `master_indikator`
Kolom yang disarankan:
- `id`
- `kode_indikator`
- `nama_indikator`
- `kategori`
- `satuan`
- `jenis_penilaian` (positive/negative/target_based/custom)
- `aktif`
- `urutan`
- `created_at`
- `updated_at`

### 10.2 `evaluasi_upk`
Header evaluasi per UPK dan periode:
- `id`
- `id_upk`
- `tahun`
- `bulan`
- `status`
- `user_input`
- `tanggal_submit`
- `user_review`
- `tanggal_review`
- `catatan_upk`
- `catatan_review`
- `created_at`
- `updated_at`

Unique key yang disarankan:
`UNIQUE(id_upk, tahun, bulan)`

### 10.3 `evaluasi_upk_detail`
Detail per indikator:
- `id`
- `evaluasi_id`
- `indikator_id`
- `target`
- `realisasi`
- `selisih`
- `capaian`
- `status_indikator`
- `analisis`
- `created_at`
- `updated_at`

Unique key:
`UNIQUE(evaluasi_id, indikator_id)`

### 10.4 `evaluasi_tindak_lanjut`
- `id`
- `evaluasi_id`
- `indikator_id`
- `masalah`
- `penyebab`
- `tindakan`
- `pic`
- `deadline`
- `status_tindak_lanjut`
- `hasil_tindak_lanjut`
- `created_at`
- `updated_at`

### 10.5 `evaluasi_review`
Log review:
- `id`
- `evaluasi_id`
- `reviewer_id`
- `keputusan` (approve/revision)
- `catatan`
- `tanggal`
- `created_at`

### 10.6 Konfigurasi penilaian
Dapat menggunakan tabel terpisah untuk:
- Threshold status.
- Bobot skor.
- Periode berlaku.
- Aturan indikator positif/negatif.
- Aturan target nol.

Simpan histori konfigurasi jika perubahan parameter dapat memengaruhi evaluasi periode sebelumnya.

---

## 11. Rancangan Skor (Opsional)

Skor agregat/ranking bukan fitur wajib MVP dan perlu persetujuan manajemen.

Contoh kelompok bobot awal (hanya ilustrasi):
- Pelanggan: 25%
- Meter: 10%
- Penagihan: 20%
- Keuangan: 30%
- Pemakaian air: 15%

Prinsip:
1. Jangan membuat ranking hanya berdasarkan satu skor.
2. Dashboard harus tetap menunjukkan indikator individual.
3. Indikator kritis dapat memiliki flag khusus.
4. UPK dengan karakteristik berbeda perlu dipertimbangkan agar perbandingan adil.
5. Bobot dan metode skor perlu ditetapkan melalui keputusan manajemen.

---

## 12. Rancangan Dashboard

### 12.1 Dashboard UPK
Tampilkan:
- Periode evaluasi.
- Status evaluasi.
- Total pendapatan target vs realisasi.
- Efisiensi penagihan.
- Jumlah SR baru.
- Jumlah rekening.
- Pemakaian air.
- Indikator tercapai.
- Indikator perlu perhatian.
- Indikator tidak tercapai.
- Tindak lanjut belum selesai.

### 12.2 Dashboard Kantor Pusat
Tampilkan:
- Jumlah UPK.
- Evaluasi belum dimulai.
- Draft.
- Submitted.
- Review.
- Revision.
- Approved.
- Total pendapatan target vs realisasi.
- Efisiensi penagihan agregat.
- Pertumbuhan/penurunan pelanggan.
- Pencabutan dan penutupan.
- Pemakaian air.
- Perbandingan antar-UPK.
- Tren bulanan.

### 12.3 Dashboard Direksi
Ringkasan read-only:
- Capaian RKAP.
- UPK terbaik dan UPK yang perlu perhatian.
- Tren pendapatan.
- Tren pelanggan.
- Efisiensi penagihan.
- Indikator risiko/penyimpangan.
- Tindak lanjut prioritas.

---

## 13. Laporan

### 13.1 Laporan evaluasi bulanan per UPK
- Target.
- Realisasi.
- Selisih.
- Capaian.
- Status.
- Analisis.
- Tindak lanjut.

### 13.2 Laporan gabungan seluruh UPK
Perbandingan UPK pada periode tertentu.

### 13.3 Laporan kumulatif
Akumulasi target dan realisasi dari Januari sampai bulan yang dipilih.

### 13.4 Laporan tren
Perbandingan:
- Bulan berjalan vs bulan sebelumnya.
- Realisasi tahun berjalan.
- Periode tahun sebelumnya jika datanya tersedia.

---

## 14. Rancangan Struktur CI3

Struktur harus mengikuti pola proyek CI3 yang sudah ada. Usulan:

### Controllers
- `Dashboard.php`
- `Evaluasi.php`
- `Evaluasi_review.php`
- `Laporan_evaluasi.php`
- `Master_upk.php`
- `Master_indikator.php`
- `User.php`

### Models
- `Model_evaluasi.php`
- `Model_evaluasi_detail.php`
- `Model_evaluasi_review.php`
- `Model_tindak_lanjut.php`
- `Model_rkap.php`
- `Model_upk.php`
- `Model_indikator.php`
- `Model_dashboard.php`

### Views
- `dashboard/`
  - `admin.php`
  - `upk.php`
  - `kantor_pusat.php`
  - `direksi.php`
- `evaluasi/`
  - `index.php`
  - `input.php`
  - `detail.php`
  - `preview.php`
  - `review.php`
- `laporan/`
  - `bulanan.php`
  - `kumulatif.php`
  - `perbandingan_upk.php`
- `master/`
  - `upk.php`
  - `indikator.php`
  - `user.php`

### Library
- `Evaluasi_rkap.php`
  - Formula perhitungan.
  - Formula indikator positif/negatif.
  - Status.
  - Validasi periode.
  - Perhitungan agregat.

Formula perhitungan sebaiknya tidak tersebar di banyak controller atau view.

---

## 15. Rekomendasi Keamanan dan Integritas Data

1. Validasi akses UPK di server.
2. User UPK tidak dapat mengakses UPK lain dengan mengubah URL atau parameter.
3. Target RKAP bersifat read-only pada aplikasi evaluasi.
4. Evaluasi periode yang sudah Approved/Locked tidak dapat diubah langsung.
5. Perubahan status harus dicatat.
6. Gunakan transaksi database saat menyimpan header, detail, dan tindak lanjut.
7. Validasi input numerik.
8. Hindari SQL injection dengan Query Builder atau parameter binding.
9. Gunakan CSRF protection jika sesuai dengan konfigurasi aplikasi.
10. Simpan audit log untuk perubahan penting.
11. Jangan menghapus data evaluasi yang sudah disubmit/approved; gunakan mekanisme revisi atau audit.
12. Jangan mengubah database RKAP yang berjalan sebelum melakukan backup dan review.

---

## 16. Tahapan Implementasi

### Tahap 0 — Pemeriksaan Sistem RKAP Saat Ini
Wajib dilakukan sebelum coding:
- Periksa struktur database.
- Identifikasi tabel target RKAP.
- Identifikasi tabel master UPK.
- Identifikasi mapping ID UPK.
- Identifikasi cara mengambil target per tahun, bulan, dan UPK.
- Periksa login dan sistem role yang sudah ada.
- Periksa layout, Bootstrap, dan pola controller/model/view proyek.

Output tahap ini:
- Peta tabel.
- Query target RKAP.
- Mapping indikator target.
- Rencana integrasi tanpa mengubah sistem existing.

### Tahap 1 — Database dan Master
- Buat tabel evaluasi.
- Buat master indikator jika diperlukan.
- Buat mapping indikator ke sumber target RKAP.
- Buat user/role jika belum tersedia atau integrasikan dengan sistem yang ada.

### Tahap 2 — Input Evaluasi
- Pilih tahun dan bulan.
- Pilih UPK sesuai hak akses.
- Tampilkan target.
- Input realisasi.
- Simpan draft.
- Hitung selisih dan capaian.

### Tahap 3 — Analisis dan Tindak Lanjut
- Deteksi indikator tidak tercapai.
- Form analisis.
- Form tindak lanjut.
- PIC dan deadline.

### Tahap 4 — Submit dan Review
- Submit UPK.
- Review Kantor Pusat.
- Revision.
- Approve.
- Lock periode.

### Tahap 5 — Dashboard dan Laporan
- Dashboard UPK.
- Dashboard Kantor Pusat.
- Dashboard Direksi.
- Laporan bulanan.
- Laporan kumulatif.
- Perbandingan UPK.

### Tahap 6 — Pengembangan Lanjutan
- Integrasi sumber data otomatis.
- Export Excel/PDF.
- Notifikasi.
- Analisis tren.
- Monitoring indikator operasional tambahan.

---

## 17. Aturan untuk AI Coding Assistant / Developer

Saat melanjutkan pengembangan berdasarkan dokumen ini:

1. Gunakan CodeIgniter 3, bukan Laravel.
2. Jangan langsung membuat seluruh aplikasi dalam satu kali coding.
3. Kerjakan per tahap dan jelaskan file yang akan dibuat/diubah.
4. Sebelum mengubah file existing, minta atau periksa isi file tersebut.
5. Jangan mengasumsikan nama tabel, kolom, atau ID UPK.
6. Jangan mengubah sistem RKAP existing tanpa persetujuan.
7. Target RKAP harus diambil dari data yang sudah tersedia.
8. Buat formula perhitungan di satu tempat yang konsisten.
9. Gunakan Query Builder CI3 atau query yang aman.
10. Pertahankan pola coding dan layout proyek existing bila tersedia.
11. Berikan kode lengkap untuk file yang diminta, bukan potongan yang tidak jelas penempatannya.
12. Setiap tahap harus diuji sebelum melanjutkan.
13. Jelaskan cara menjalankan/test fitur.
14. Prioritaskan MVP dan hindari menambah fitur yang belum diperlukan.
15. Jika ada informasi yang belum diketahui, tanyakan atau lakukan pemeriksaan; jangan menebak.

---

## 18. Langkah Pertama yang Harus Dilakukan

MVP dapat dimulai tanpa akses database RKAP. Bahan yang tersedia saat ini:
- PDF Target Kinerja UPK Bondowoso Tahun 2027 sebagai contoh parser.
- Informasi bahwa RKAP menggunakan MySQL, tetapi akses database belum diketahui.
- Format export PDF per UPK.

Langkah awal developer:
1. Periksa PDF contoh dan uji ekstraksi teks/tabel.
2. Buat mapping nama indikator PDF ke master indikator.
3. Buat parser prototype yang mengekstrak 11 indikator dan target 12 bulan.
4. Buat preview dan validasi, lalu uji hasil terhadap PDF asli.
5. Buat tabel import dan target.
6. Periksa kemungkinan akses MySQL read-only secara paralel, tetapi jangan menjadikannya blocker.
7. Setelah import target berhasil, lanjutkan input evaluasi.

Jika akses DB RKAP tersedia, sediakan:
- Struktur tabel target.
- Struktur master UPK dan mapping ID.
- SQL `SHOW CREATE TABLE` atau dokumentasi query.
- Akun read-only yang dibuat oleh pengelola DB (credential disimpan aman, bukan di dokumen proyek/source code).

---

## 19. Keputusan yang Belum Final

Hal berikut harus ditetapkan bersama manajemen sebelum dianggap final:

- Definisi operasional masing-masing indikator.
- Sumber data realisasi.
- Formula indikator positif dan negatif.
- Aturan target nol.
- Threshold status.
- Bobot skor jika ranking digunakan.
- Apakah semua indikator harus diisi setiap bulan.
- Siapa reviewer dan approver.
- Kapan periode dikunci.
- Apakah target pemakaian air/pola konsumsi diperlakukan sebagai indikator semakin tinggi semakin baik, target-based, atau indikator khusus.

---

## 20. Ringkasan Konsep

Aplikasi ini merupakan alat pengendalian dan evaluasi kinerja bulanan UPK.

Prinsip utamanya:

**Aplikasi RKAP existing -> Export PDF per UPK -> Import/Parse -> Preview dan Validasi -> Simpan Target ke database Evaluasi -> Input Realisasi UPK -> Perhitungan Otomatis -> Analisis Penyimpangan -> Tindak Lanjut -> Review Kantor Pusat -> Persetujuan -> Dashboard dan Laporan.**

Integrasi MySQL read-only dapat menjadi jalur otomatisasi tambahan apabila akses database tersedia dan telah diverifikasi. PDF tetap dapat menjadi fallback/arsip sumber.

Aplikasi tidak menggantikan RKAP dan user UPK tidak menginput target. Aplikasi menjadi sistem monitoring untuk memastikan target RKAP dievaluasi secara rutin, terukur, terdokumentasi, dan ditindaklanjuti.

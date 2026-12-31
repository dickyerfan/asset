# Kasus Latihan End-to-End — `IJT-OPR-90`

**Tujuan:** mempraktikkan seluruh siklus Manajemen Risiko dari **Register → Analisa → Evaluasi → Perlakuan → Monitoring → Laporan**, dengan Anda berperan sebagai **UPK/PIC** sekaligus **Administrator/Tim Satgas**.

> Dokumen ini **tidak mengubah database**. Semua penginputan dilakukan manual oleh Anda.
> Gunakan akun yang sudah ada: **`tamanan`** (UPK Tamanan) dan **`dicky`** (Administrator).
> Jangan memakai/menimpa data latihan milik orang lain, terutama risiko `IJT-PEL-03` dan draf laporan Operasional TW1 Tamanan yang sudah ada.

**Prasyarat:** tahun aktif aplikasi **2027**, seluruh kunci periode **terbuka**, dan kedua akun aktif. Bila ada periode terkunci, Administrator membukanya lewat **Pengaturan**.

Latihan ini fokus pada **6 tahap inti**: Register → Analisa → Evaluasi → Perlakuan → Monitoring → Laporan. Lingkup 2027 dan objektif “Pemasangan SR Baru 22 SR” sudah tersedia, jadi tidak perlu dibuat ulang.

---

## 1. Ringkasan kasus

| Komponen | Nilai |
|---|---|
| Kode risiko | **`IJT-OPR-90`** |
| Unit / UPK | **Tamanan** (id 17) |
| Kategori | **Operational (OPE)** |
| Segmen kode | **OPR** |
| Tahun | **2027** |
| Lingkup | Penyusunan Risk Register Tahun Anggaran 2027 |
| Sasaran / KPI | **Pemasangan SR Baru sebanyak 22 SR** (target 22 unit) |
| Skor inherent | L 5 × D 4 = **20 — Tinggi** |
| Skor residual | L 4 × D 4 = **16 — Tinggi** |
| Keputusan evaluasi | **Treat** |
| Strategi perlakuan | **REDUCE** |
| PIC rencana | **Kepala UPK** |
| Anggaran | **Rp 18.500.000** |
| Monitoring | **TW1 2027**, status perlakuan menjadi **DALAM_PROSES** |
| Laporan | **Manajemen, TW1 2027, unit Tamanan** → **FINAL** |

### Cerita singkat

UPK Tamanan menargetkan **22 sambungan rumah (SR) baru** pada 2027. Kenyataannya, permohonan SR menumpuk karena tim pemasangan terbatas, stok material belum terstandar, dan koordinasi dengan Bagian Perencanaan bersifat insidental. Akibatnya, pemasangan sering melewati tenggat 14 hari kerja dan target SR baru terancam tidak tercapai.

Risiko ini **tinggi** sebelum dan sesudah kontrol yang ada, karena kontrolnya baru bersifat administratif. Karena itu keputusannya **Treat** dan rencananya **REDUCE**: memperbaiki penjadwalan, menyiapkan buffer material, dan menunjuk tim khusus.

> Kasus ini berbeda dari contoh di `PANDUAN_PRAKTIK.md` yang memakai `IJT-OPR-99`. Kode `IJT-OPR-90` dipilih agar mudah dikenali sebagai data latihan.

---

## 2. Peran dan pembagian tugas

| Peran | Akun | Tugas dalam latihan |
|---|---|---|
| **UPK/PIC Tamanan** | `tamanan` | Isi Register, ajukan verifikasi inherent, isi Analisa, ajukan residual, buat & ajukan Perlakuan, catat Monitoring |
| **Administrator/Tim Satgas** | `dicky` | Setujui inherent, setujui residual, tetapkan Evaluasi, setujui Perlakuan, susun & sahkan Laporan |
| **Auditor/SPI** (opsional) | akun Auditor | Hanya melihat antrean verifikasi; tidak dapat memutuskan |

**Aturan penting:**

- Pengajuan verifikasi adalah hak **unit**. Administrator **tidak menekan Ajukan**; tugasnya memverifikasi.
- Hanya **Administrator** yang boleh menyetujui/menolak dan menetapkan evaluasi.
- Selama status `DIAJUKAN`, data terkunci. Unit dapat **Tarik Pengajuan** selama Admin belum memutuskan.
- Evaluasi baru aktif setelah residual berstatus **`DISETUJUI`**.
- Perlakuan baru dapat disimpan setelah risiko **dievaluasi**.

---

## 3. Peta alur

| # | Siapa | Menu | Tindakan | Status akhir |
|---|---|---|---|---|
| 1 | UPK | Identifikasi Risiko | Tambah `IJT-OPR-90` | Inherent `DRAFT` |
| 2 | UPK | Detail risiko | **Ajukan Verifikasi** inherent | Inherent `DIAJUKAN` |
| 3 | Admin | Analisis Risiko → **Verifikasi** | **Setujui** inherent | Inherent `DISETUJUI` |
| 4 | UPK | Analisis Risiko | Isi kontrol + residual, **Simpan** | Residual `DRAFT` |
| 5 | UPK | Analisis Risiko | **Ajukan Verifikasi** residual | Residual `DIAJUKAN` |
| 6 | Admin | Analisis Risiko → **Verifikasi** | **Setujui** residual | Residual `DISETUJUI` |
| 7 | Admin | Evaluasi Risiko | Tetapkan **Treat** | Evaluasi tersimpan |
| 8 | UPK | Perlakuan Risiko | Isi rencana **REDUCE**, **Simpan** | Perlakuan `DRAFT` |
| 9 | UPK | Perlakuan Risiko | **Ajukan** rencana | Perlakuan `DIAJUKAN` |
| 10 | Admin | Perlakuan Risiko | **Setujui** rencana | Perlakuan `DISETUJUI` |
| 11 | UPK | Peninjauan (Monitoring) | Catat TW1 | Perlakuan `DALAM_PROSES` |
| 12 | Admin | Pelaporan | Susun otomatis → **Sahkan** | Laporan `FINAL` |

---

## 4. Lembar isian — copy/paste nilai

### 4.1 Register — Identifikasi Risiko

Menu: **Identifikasi Risiko → Tambah Risiko**  
URL: `http://localhost/asset/manrisk/register/form?tahun=2027`

| Field | Isi |
|---|---|
| Segmen Kode | `OPR` |
| Urut | `90` |
| Kode Risiko | `IJT-OPR-90` |
| Tahun | `2027` |
| TW Awal | `1` |
| Unit / Bagian | `Tamanan` |
| Kategori | `OPE — Operational` |
| Lingkup / Unit Kerja | `Penyusunan Risk Register Tahun Anggaran 2027` |
| Tipe Risiko | `Ancaman` |
| Status Kendali | `UC — belum` |
| Status Risiko | `AKTIF` |
| Likelihood Inherent | `5 — sangat sering` |
| Dampak Inherent | `4 — besar` |

**Rumusan Risiko:**

```text
Jika penjadwalan dan kesiapan material pemasangan SR baru tidak terkendali, maka penyelesaian 22 SR tahun 2027 terlambat sehingga target SR baru dan tambahan pendapatan tidak tercapai.
```

**Peristiwa Risiko:**

```text
Pemasangan SR baru melewati tenggat 14 hari kerja dan tertunda sampai akhir triwulan.
```

**Penyebab / Sumber:**

```text
Permohonan SR menumpuk; tim pemasangan terbatas; stok material belum terstandar; koordinasi dengan Bagian Perencanaan bersifat insidental.
```

**Sasaran / KPI RKAP:**

Pilih dari dropdown:

```text
Pemasangan SR Baru sebanyak 22 SR — target 22 unit · Tamanan
```

Setelah dipilih, kotak teks seharusnya otomatis berisi:

```text
Pemasangan SR Baru sebanyak 22 SR
```

Jika tidak terisi otomatis, ketik teks di atas pada kotak **Sasaran / KPI**, lalu pastikan centang **Pemasangan SR Baru sebanyak 22 SR** di bagian **Objektif RKAP Terkait** ikut tercentang.

**Sumber Risiko Tambahan:**

```text
Data permohonan SR 2026: rata-rata penyelesaian 18 hari kerja; 6 dari 22 permohonan tertunda karena material.
```

**Indikator Emerging:**

```text
Kenaikan permohonan SR pada awal 2027 dan keterlambatan pasokan pipa/meter.
```

**Asumsi & Bias:**

```text
Diasumsikan material selalu tersedia dan tim dapat bekerja lembur; ada bias optimistis pada kecepatan pemasangan.
```

**Kegiatan / Proses yang Terdampak:**

```text
Pemasangan sambungan rumah baru di wilayah UPK Tamanan.
```

**Daftar Akibat** (satu baris satu akibat):

```text
Finansial|Potensi pendapatan SR baru Rp 13.200.000 tidak terealisasi pada 2027
Non-Finansial|Target 22 SR baru tidak tercapai dan kepuasan calon pelanggan menurun
```

**Tautan:**

- **Proses Terkait:** centang `C — Pelayanan & Pelanggan`
- **Objektif RKAP Terkait:** centang `Pemasangan SR Baru sebanyak 22 SR`

**Catatan:**

```text
[LATIHAN] Kasus uji end-to-end. Nonaktifkan setelah selesai.
```

**Cek sebelum simpan:**

- Skor inherent di layar harus **20 — Tinggi — Treat**.
- Kode risiko belum dipakai risiko lain.
- Minimal satu objektif tercentang.

**Simpan** → halaman detail risiko terbuka. Badge verifikasi masih **Draft**.

---

### 4.2 Analisa — kontrol dan residual

Menu: **Analisis Risiko → Lanjutkan/Analisa** pada baris `IJT-OPR-90`  
URL: `http://localhost/asset/manrisk/analisa/isi/{id_register}`

| Field | Isi |
|---|---|
| Likelihood Residual | `4 — sering` |
| Dampak Residual | `4 — besar` |
| Kontrol Ada? | `Ada` |
| Kontrol Memadai? | `Belum Memadai` |
| Risk Owner | `MOHAMMAD ROIS — Kepala UPK` |

**Uraian Kontrol:**

```text
Papan jadwal pemasangan manual, pengecekan stok material sebelum pemasangan, dan koordinasi insidental dengan Bagian Perencanaan. Belum ada buffer stock dan jadwal mingguan tetap.
```

**Ringkasan Analisis:**

```text
Kontrol administratif menurunkan likelihood dari 5 ke 4, tetapi residual masih 16 (Tinggi) karena belum ada buffer material dan tim khusus.
```

**Catatan pengajuan** (diisi saat menekan Ajukan Verifikasi):

```text
Residual dan kontrol sudah dibahas dengan Risk Owner; mohon verifikasi.
```

**Cek sebelum simpan:**

- Skor residual di layar harus **16 — Tinggi — Treat**.
- Kontrol dianggap **Ada** tetapi **Belum Memadai**, sehingga status kendali tetap `UC`.

**Simpan Analisa** → kembali ke daftar. Status residual masih **Draft**.

---

### 4.3 Evaluasi — keputusan Administrator

Menu: **Evaluasi Risiko → + Evaluasi** pada baris `IJT-OPR-90`  
URL: `http://localhost/asset/manrisk/evaluasi/form/{id_register}`

| Field | Isi |
|---|---|
| Keputusan | `Treat` |
| Triwulan | `TW1` |
| Tanggal | `2027-01-06` |
| Perlu Eskalasi | tidak dicentang |
| Eskalasi ke | kosong |

**Alasan / Dasar Penilaian:**

```text
Residual 16 (Tinggi) berada di atas appetite dan menyangkut target 22 SR baru. Diperlukan tindakan nyata agar jadwal pemasangan terkendali.
```

**Cek sebelum simpan:**

- **Skor Residual (dasar evaluasi)** harus terbaca **16 — Tinggi** dan tidak bisa diubah.
- Rekomendasi band adalah **Treat**, jadi keputusan `Treat` tidak memicu “Perlu Review”.

**Simpan** → daftar Evaluasi menampilkan keputusan **Treat**, band **Treat**, status review **Sesuai**, TW1.

---

### 4.4 Perlakuan — rencana REDUCE

Menu: **Perlakuan Risiko → buat/ubah rencana** pada baris `IJT-OPR-90`  
URL: `http://localhost/asset/manrisk/perlakuan/form/{id_register}`

| Field | Isi |
|---|---|
| Strategi | `REDUCE` |
| Anggaran Biaya (Rp) | `18.500.000` |
| Jadwal Mulai | `2027-01-05` |
| Jadwal Selesai | `2027-12-20` |
| PIC | `Kepala UPK` |
| Status Pelaksanaan | `Belum Dilaksanakan` (`BELUM`) |

> Pilihan **ACCEPT tidak tersedia** karena keputusan evaluasi adalah `Treat`. Ini disengaja: risiko yang harus ditangani tidak boleh hanya “diterima”.

**Alasan Pemilihan Strategi:**

```text
Likelihood tinggi karena proses penjadwalan dan material belum terkendali. REDUCE paling tepat: memperbaiki proses dan menyiapkan buffer, bukan menghindari layanan.
```

**Uraian Tindakan:**

```text
1) Susun jadwal pemasangan SR per pekan bersama Perencanaan;
2) tetapkan stok minimal 10 set SR;
3) tunjuk 2 petugas pemasangan dan 1 koordinator;
4) rapat koordinasi mingguan dan pantau umur permohonan.
```

**Indikator Keberhasilan:**

```text
≥90% permohonan SR selesai ≤14 hari kerja; 22 SR baru selesai sampai TW4 2027; tidak ada permohonan tertunda >7 hari karena material.
```

**Sumber Daya yang Dibutuhkan:**

```text
2 petugas teknik, 1 koordinator, material SR, kendaraan operasional, dan akses data permohonan.
```

**Cek sebelum simpan:**

- Semua field bertanda **wajib** terisi: strategi, alasan, uraian, indikator, PIC, jadwal mulai, jadwal selesai.
- Anggaran boleh kosong, tetapi pada latihan ini diisi agar normalization angka teruji.
- Jadwal selesai tidak lebih awal dari jadwal mulai.

**Simpan** → kembali ke daftar Perlakuan. Status verifikasi **Draft**.

---

### 4.5 Monitoring — catatan TW1

Menu: **Peninjauan → Catat** pada baris `IJT-OPR-90`  
URL: `http://localhost/asset/manrisk/monitoring/form/{id_register}`

| Field | Isi |
|---|---|
| Tahun | `2027` |
| Triwulan | `TW1` |
| Tanggal Review | `2027-03-31` |
| Status Pelaksanaan Perlakuan | `DALAM_PROSES` (dropdown menampilkan nilai teknis ini) |
| Kontrol Masih Efektif | `SEBAGIAN` |
| Perlu Tinjauan Ulang | **tidak dicentang** |
| Skor Baru — L | `4` |
| Skor Baru — D | `4` |
| Perbarui Analisa juga | **tidak dicentang** |

**Status Tindakan:**

```text
Jadwal mingguan sudah berjalan; 2 dari 5 paket material sudah diterima; 4 SR selesai, 3 dalam proses.
```

**Hasil Monitoring:**

```text
Koordinasi mingguan berjalan. Buffer material belum penuh; dua permohonan tertunda 3 hari karena meter. Belum ada perubahan skor residual.
```

**Sebab Perubahan:**

```text
Belum ada perubahan skor; kontrol baru berjalan sebagian.
```

**Cek sebelum simpan:**

- Skor Baru harus **16** (4 × 4), sama dengan residual Analisa.
- Karena skornya sama, **tidak perlu** mencentang “Perbarui Analisa juga”.
- Jangan mencentang “Perlu Tinjauan Ulang” pada jalur utama ini.

**Simpan** → pesan sukses menyebut catatan monitoring tersimpan **dan** status pelaksanaan perlakuan diperbarui menjadi **DALAM_PROSES**. Status verifikasi perlakuan tetap **DISETUJUI**.

---

### 4.6 Laporan — Manajemen TW1 2027 Tamanan

Menu: **Pelaporan**  
URL: `http://localhost/asset/manrisk/laporan`

Pada panel **Susun Laporan Otomatis**, isi:

| Field | Isi |
|---|---|
| Jenis Laporan | `Manajemen` |
| Tahun | `2027` |
| Triwulan | `TW1` |
| Unit | `Tamanan` |

Klik **Susun**.

> **Penting:** jangan memilih `Operasional` + `TW1` + `Tamanan` untuk latihan ini, karena sudah ada draf laporan pada kombinasi tersebut. Sistem akan membuka dan menimpa draf itu. Gunakan **Manajemen** agar aman.

Setelah klik **Susun**, sistem membuat draf dan membuka formulir laporan. Periksa bagian-bagian berikut:

- **Ringkasan eksekutif** — memuat risiko utama unit Tamanan.
- **Rekap inherent–residual** — memuat `IJT-OPR-90` dengan skor 20 → 16.
- **Evaluasi & tindak lanjut** — memuat keputusan **Treat**.
- **Rencana tindak lanjut** — memuat strategi **REDUCE**, PIC, jadwal, dan anggaran.
- **Catatan monitoring** — memuat hasil TW1 dan status **DALAM_PROSES**.

Lalu pilih salah satu cara mengesahkan:

1. Dari daftar **Pelaporan**, klik tombol **Sahkan** pada baris laporan; atau
2. Buka formulir laporan, ubah **Status** menjadi `FINAL`, lalu **Simpan**.

**Hasil:** status laporan menjadi **FINAL**, dengan nama penyah dan tanggal sah. Tombol **Cetak / PDF** dapat dipakai untuk melihat hasil akhir.

> Laporan **FINAL tidak bisa ditimpa** oleh “Susun Laporan Otomatis”. Bila perlu menyusun ulang, ubah dulu statusnya menjadi `DRAFT`.

---

## 5. Langkah per sesi (dengan pergantian akun)

### Sesi A — UPK `tamanan`: Register dan ajukan inherent

1. Login sebagai **`tamanan`**.
2. Buka **Identifikasi Risiko → Tambah Risiko**.
3. Isi persis seperti bagian **4.1**.
4. Klik **Simpan**.
5. Di halaman detail, pastikan:
   - kode **`IJT-OPR-90`** tampil;
   - skor inherent **20 — Tinggi**;
   - badge verifikasi **Draft**;
   - tombol **Ajukan Verifikasi** tersedia.
6. Klik **Ajukan Verifikasi** → konfirmasi.
7. Pastikan badge berubah menjadi **Menunggu Verifikasi** dan muncul tombol **Tarik Pengajuan**.

**Yang harus terlihat:** data terkunci sementara; tombol Ubah hilang selama status `DIAJUKAN`.

---

### Sesi B — Admin `dicky`: Setujui inherent

1. Logout, login sebagai **`dicky`**.
2. Buka **Analisis Risiko**.
3. Klik tombol **Verifikasi** di kanan atas (atau buka **Identifikasi Risiko** lalu tombol **Verifikasi** pada baris terkait).
4. Buka detail `IJT-OPR-90`.
5. Periksa identifikasi, penyebab, akibat, dan skor inherent.
6. Klik **Setujui**.
7. Pastikan status inherent menjadi **Disetujui**.

**Catatan:** sebagai Admin, Anda **tidak** menekan Ajukan. Pengajuan sudah dilakukan unit.

---

### Sesi C — UPK `tamanan`: Analisa dan ajukan residual

1. Logout, login kembali sebagai **`tamanan`**.
2. Buka **Analisis Risiko**.
3. Pada baris `IJT-OPR-90`, klik **Lanjutkan**.
4. Isi kontrol dan residual seperti bagian **4.2**.
5. Klik **Simpan Analisa**.
6. Pastikan status residual **Draft** dan skor residual **16 — Tinggi**.
7. Buka kembali baris tersebut (**Ubah**), isi **Catatan pengajuan**, lalu klik **Ajukan Verifikasi**.
8. Pastikan status berubah menjadi **Menunggu**.

> Urutannya harus **Simpan dulu**, baru **Ajukan**. Tombol Ajukan tidak menyimpan isian residual.

---

### Sesi D — Admin `dicky`: Setujui residual dan evaluasi

1. Logout, login sebagai **`dicky`**.
2. Buka **Analisis Risiko → Verifikasi**.
3. Buka detail `IJT-OPR-90`, periksa kontrol dan residual, lalu klik **Setujui** pada bagian residual.
4. Pastikan residual menjadi **Disetujui**.
5. Buka **Evaluasi Risiko**.
6. Pada baris `IJT-OPR-90`, klik **+ Evaluasi**.
7. Isi seperti bagian **4.3**, lalu **Simpan**.
8. Pastikan daftar Evaluasi menampilkan **Treat**, band **Treat**, review **Sesuai**, TW1.

**Jika muncul “Belum siap dievaluasi”:** residual belum disetujui. Ulangi langkah 2–4.

---

### Sesi E — UPK `tamanan`: Buat dan ajukan Perlakuan

1. Logout, login sebagai **`tamanan`**.
2. Buka **Perlakuan Risiko**.
3. Pada baris `IJT-OPR-90`, buka formulir rencana.
4. Isi seperti bagian **4.4**.
5. Klik **Simpan**.
6. Pastikan status verifikasi **Draft** dan status pelaksanaan **Belum Dilaksanakan**.
7. Dari daftar, klik **Ajukan** pada baris tersebut.
8. Pastikan status berubah menjadi **Menunggu Verifikasi**.

**Jika tombol Ajukan tidak aktif:** lengkapi strategi, alasan, uraian, indikator, PIC, dan kedua tanggal.

---

### Sesi F — Admin `dicky`: Setujui Perlakuan

1. Logout, login sebagai **`dicky`**.
2. Buka **Perlakuan Risiko**.
3. Gunakan filter **Menunggu Verifikasi** atau tombol **Antrean Verifikasi**.
4. Buka rencana `IJT-OPR-90`.
5. Periksa strategi, uraian, indikator, PIC, jadwal, dan anggaran.
6. Klik **Setujui**.
7. Pastikan status verifikasi menjadi **Disetujui**.

**Catatan:** Admin juga boleh membuka/mengisi draf, tetapi unit tetap yang mengajukan. Jalur darurat “Ajukan atas Nama Unit” hanya dipakai bila unit tidak dapat mengajukan; wajib catatan dan tercatat di audit.

---

### Sesi G — UPK `tamanan`: Monitoring TW1

1. Logout, login sebagai **`tamanan`**.
2. Buka **Peninjauan**.
3. Pada baris `IJT-OPR-90`, klik **Catat**.
4. Isi seperti bagian **4.5**.
5. Klik **Simpan**.
6. Pastikan pesan sukses menyebut:
   - catatan monitoring tersimpan;
   - status pelaksanaan perlakuan diperbarui menjadi **DALAM_PROSES**.
7. Buka **Perlakuan Risiko** dan pastikan:
   - status verifikasi tetap **Disetujui**;
   - status pelaksanaan berubah menjadi **Dalam Proses**.

---

### Sesi H — Admin `dicky`: Laporan

1. Logout, login sebagai **`dicky`**.
2. Buka **Pelaporan**.
3. Susun laporan **Manajemen / 2027 / TW1 / Tamanan** seperti bagian **4.6**.
4. Tinjau isi draf.
5. Klik **Sahkan**.
6. Pastikan status menjadi **FINAL**.
7. Buka **Cetak / PDF** untuk melihat laporan akhir.

---

## 6. Cabang latihan opsional

Lakukan hanya setelah jalur utama selesai, agar Anda memahami alur normalnya lebih dulu.

### 6.1 Tolak pengajuan

1. Sebagai Admin, saat inherent/residual/perlakuan berstatus `DIAJUKAN`, klik **Tolak**.
2. Isi **catatan penolakan** (wajib).
3. Pastikan status menjadi **Ditolak** dan catatan tampil.
4. Sebagai unit, perbaiki data lalu **Ajukan** ulang.

### 6.2 Tarik pengajuan

1. Sebagai unit, saat status `DIAJUKAN`, klik **Tarik Pengajuan**.
2. Pastikan status kembali **DRAFT**.
3. Perbaiki data, lalu ajukan lagi.
4. Jejak penarikan (`ditarik_*_at/by`) tercatat dan tampil di halaman verifikasi.

### 6.3 Buka verifikasi

1. Sebagai Admin, pada data yang sudah `DISETUJUI`, klik **Buka Verifikasi**.
2. Isi alasan (wajib).
3. Status menjadi **Ditolak** dan unit dapat memperbaiki.
4. Setelah diperbaiki, unit mengajukan ulang dan Admin menyetujui lagi.

### 6.4 Override band (memicu “Perlu Review”)

1. Saat evaluasi, ubah keputusan dari `Treat` menjadi `Monitor`.
2. Simpan. Karena berbeda dari band, status review menjadi **Perlu Review**.
3. Dari daftar Evaluasi, klik **Review**, isi catatan peninjauan, lalu simpan.
4. Status review menjadi **Ditinjau**.
5. Untuk melanjutkan jalur utama, kembalikan keputusan ke `Treat` atau gunakan data latihan terpisah.

### 6.5 Monitoring yang mengubah residual

1. Buat catatan monitoring baru dengan skor berbeda, misalnya L 3 × D 4 = 12.
2. Centang **Perbarui Analisa juga**.
3. Setelah simpan, residual di Analisa berubah dan statusnya kembali **DRAFT**.
4. Unit harus mengajukan residual ulang; Admin menyetujui; evaluasi perlu ditinjau karena level berubah.
5. Status verifikasi perlakuan **tidak** ikut batal.

### 6.6 Perlakuan disiapkan Admin

1. Sebagai Admin, buat/ubah draf rencana unit.
2. Daftar menampilkan penanda **disiapkan Admin**.
3. Unit meninjau, lalu menekan **Ajukan**.
4. Admin memverifikasi seperti biasa.

### 6.7 Jalur darurat “Ajukan atas Nama Unit”

1. Sebagai Admin, buka formulir perlakuan unit yang masih `DRAFT`.
2. Buka panel **Ajukan atas Nama Unit**.
3. Isi catatan wajib yang menjelaskan alasan (mis. unit tidak dapat mengakses aplikasi).
4. Setelah diajukan, catatan tersimpan sebagai jejak audit.
5. Tetap lakukan verifikasi seperti biasa.

---

## 7. Checklist hasil latihan

Centang bila sudah terlihat di aplikasi:

- [ ] `IJT-OPR-90` muncul di Register unit Tamanan.
- [ ] Skor inherent **20 — Tinggi**.
- [ ] Inherent berstatus **Disetujui** setelah verifikasi Admin.
- [ ] Skor residual **16 — Tinggi**.
- [ ] Residual berstatus **Disetujui** setelah verifikasi Admin.
- [ ] Evaluasi menampilkan keputusan **Treat**, band **Treat**, review **Sesuai**.
- [ ] Rencana perlakuan memakai strategi **REDUCE**.
- [ ] Rencana berstatus **Disetujui** setelah verifikasi Admin.
- [ ] Monitoring TW1 tersimpan.
- [ ] Status pelaksanaan perlakuan berubah menjadi **DALAM_PROSES**.
- [ ] Status verifikasi perlakuan tetap **DISETUJUI** setelah monitoring.
- [ ] Laporan **Manajemen TW1 2027 Tamanan** berstatus **FINAL**.
- [ ] Laporan FINAL dapat dicetak/diunduh PDF.
- [ ] Tidak ada data lama yang tertimpa.

---

## 8. Jika macet

| Gejala | Penyebab umum | Solusi |
|---|---|---|
| Tombol **Ajukan** tidak muncul | Data belum disimpan, atau status sudah `DIAJUKAN`/`DISETUJUI` | Simpan dulu; cek badge status |
| “Belum siap dievaluasi” | Residual belum `DISETUJUI` | Minta Admin menyetujui residual |
| Perlakuan tidak bisa disimpan | Evaluasi belum ada | Selesaikan evaluasi lebih dulu |
| **ACCEPT** tidak bisa dipilih | Keputusan evaluasi `Treat`/`Escalate` | Pilih `REDUCE`/`SHARE`/`AVOID`; ini aturan yang benar |
| Kode risiko ditolak | `IJT-OPR-90` sudah dipakai | Gunakan kode lain, mis. `IJT-OPR-91` |
| Data tidak bisa diubah | Status `DIAJUKAN` atau `DISETUJUI` | Tarik pengajuan (unit) atau Buka Verifikasi (Admin) |
| Menu Pengaturan terkunci | Periode sedang dikunci | Admin membuka kunci di **Pengaturan** |
| Laporan menimpa draf lama | Kombinasi tahun+TW+jenis+unit sudah ada | Gunakan **Manajemen** atau edit draf yang memang milik Anda |
| Monitoring TW1 ditolak | TW1 sudah punya catatan | Edit catatan TW1 atau pilih TW lain |
| Unit dropdown tidak menampilkan Tamanan | Akun tidak terpetakan ke unit | Pastikan `nama_lengkap` akun sama dengan nama unit, atau hubungi Admin |

---

## 9. Setelah latihan

- **Jangan menghapus** risiko atau data lain yang bukan milik latihan ini.
- Untuk membersihkan `IJT-OPR-90`, gunakan tombol **Nonaktifkan** di daftar Register. Data tidak hilang, hanya berstatus `NONAKTIF`.
- Laporan latihan boleh dibiarkan sebagai bukti; jika ingin dihapus, pastikan itu memang laporan latihan, bukan laporan resmi.
- Semua perubahan kode dan database pada sesi ini **belum di-commit**. Commit dilakukan manual oleh Anda.

---

## 10. Ringkasan nilai untuk ditempel cepat

```text
Kode            : IJT-OPR-90
Unit            : Tamanan
Kategori        : OPE — Operational
Segmen          : OPR
Tahun / TW awal : 2027 / 1
Objektif        : Pemasangan SR Baru sebanyak 22 SR (target 22 unit)
Inherent        : L5 × D4 = 20 (Tinggi)
Kontrol         : Ada, Belum Memadai
Residual        : L4 × D4 = 16 (Tinggi)
Keputusan       : Treat
Strategi        : REDUCE
PIC             : Kepala UPK
Anggaran        : Rp 18.500.000
Jadwal          : 2027-01-05 s.d. 2027-12-20
Monitoring      : TW1 2027, kontrol SEBAGIAN, status DALAM_PROSES
Laporan         : Manajemen, TW1 2027, Tamanan, FINAL
```

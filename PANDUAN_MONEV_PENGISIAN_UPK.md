# PANDUAN PENGISIAN EVALUASI KINERJA UNTUK UPK

**Aplikasi:** Monitoring & Evaluasi RKAP UPK — Perumdam Ijen Tirta Bondowoso
**Untuk:** Kepala UPK dan petugas UPK yang ditunjuk mengisi evaluasi

---

## 1. Apa yang dimaksud aplikasi ini?

Aplikasi ini dipakai untuk **melaporkan realisasi bulanan UPK** dan membandingkannya dengan **target RKAP** yang sudah ditetapkan. Dari data yang Anda isi, aplikasi otomatis menghitung:

- selisih target dan realisasi,
- persentase capaian,
- status tiap indikator (Tercapai / Perlu Perhatian / Tidak Tercapai),
- skor kinerja UPK.

Angka target mengikuti dokumen RKAP yang berlaku. Tugas utama UPK adalah **mengisi target RKAP** lewat menu **Target RKAP** dan mengisi realisasi dengan benar, lalu menjelaskan bila ada yang tidak tercapai. Target wajib diisi oleh UPK selama periode masih BUKA dan evaluasi masih Draft/Revisi.

> **Penting:** data yang sudah **disubmit** dan **disetujui** tidak bisa diubah sendiri oleh UPK. Isi dengan teliti sebelum submit.

---

## 2. Sebelum mulai, siapkan data ini

1. **Bulan yang akan dievaluasi.** Aplikasi secara default membuka **bulan sebelumnya** (contoh: pada Februari 2027 yang dibuka adalah Januari 2027).
2. **Angka realisasi 11 indikator** untuk bulan tersebut, sesuai sumber data resmi (rekening, penagihan, meter, keuangan).
3. **Penjelasan penyebab** untuk indikator yang tidak mencapai target.
4. **Daftar permasalahan** yang dihadapi di lapangan.

Siapkan dalam satu lembar kerja sebelum membuka aplikasi, agar pengisian tidak terputus.

---

## 3. Alur singkat pengisian

```
Login  →  Dashboard Kinerja  →  Target RKAP  →  Input Evaluasi  →  Isi realisasi + analisis
      →  Simpan Draft  →  Periksa ulang  →  Submit  →  Tunggu review SPI
      →  (Jika dikembalikan) perbaiki  →  Submit ulang  →  Disetujui
```

Status evaluasi yang akan Anda lihat:

| Status | Arti | Bisa diubah UPK? |
|---|---|---|
| **Draft** | Masih diisi, belum disubmit | Ya |
| **Menunggu Review** | Sudah disubmit, menunggu SPI | Tidak |
| **Revisi** | Dikembalikan SPI untuk diperbaiki | Ya |
| **Disetujui** | Sudah disetujui dan dikunci | Tidak |

---

## 4. Langkah 1 — Login

1. Buka aplikasi dengan link 192.168.55.6 (jika menggunakan jaringan WIFI Kantor) atau link 36.67.227.246 (jika menggunakan jaringan di luar kantor), lalu login memakai **username dan password UPK Anda**.
2. Setelah masuk, pilih menu **Evaluasi Kinerja** di sidebar.
3. Klik **Dashboard Kinerja**.

Menu yang tersedia untuk UPK: **Dashboard Kinerja**, **Perkembangan UPK**, **Target RKAP**, **Input Evaluasi**, **Laporan Bulanan**, dan **Perbandingan Bulanan**.

Di dashboard UPK Anda akan terlihat ringkasan periode, status evaluasi, skor, dan jumlah tindak lanjut yang belum selesai.

> UPK hanya bisa melihat dan mengubah **data unitnya sendiri**. UPK lain tidak akan muncul di pilihan Anda.

---

## 5. Langkah 2 — Isi Target RKAP

Menu: **Target RKAP**

1. Pilih **Bulan** dan **Tahun** yang akan dievaluasi, lalu klik **Tampilkan**.
2. Isi atau periksa 11 baris indikator. Kolom **Target RKAP** berisi target bulan tersebut.
3. Cocokkan dengan dokumen RKAP resmi UPK Anda.
4. **Target wajib diisi oleh UPK.** Jika ada target yang **kosong atau salah**, perbaiki sendiri lewat menu ini sesuai angka resmi, lalu simpan. Jika belum yakin dengan angka resmi, konfirmasikan ke Administrator sebelum mengisi.

**Catatan penting:**

- Target dan realisasi **hanya bisa diubah** selama periode **BUKA** dan evaluasi masih **Draft/Revisi**.
- Setelah evaluasi **disubmit**, target ikut terkunci supaya angka yang diperiksa SPI tidak berubah.
- Realisasi hanya bisa diisi untuk **periode evaluasi berjalan** (bulan sebelumnya). Bulan yang lebih lama bersifat riwayat.

---

## 6. Langkah 3 — Isi realisasi di menu Input Evaluasi

Menu: **Input Evaluasi** → klik **Input Evaluasi** pada baris UPK dan periode Anda.

Halaman ini menampilkan:

- **Target RKAP** (tidak bisa diedit di sini),
- kolom **Realisasi** yang harus Anda isi,
- **Capaian** dan **Status** yang dihitung otomatis,
- tombol **Analisis** untuk setiap indikator.

### 6.1 Cara mengisi angka

- Gunakan angka biasa. Pemisah ribuan boleh memakai titik.
  - Contoh: `36.000.000` untuk Rp36 juta.
- Desimal boleh memakai koma.
  - Contoh: `93,5` untuk 93,5%.
- Jangan menulis satuan di dalam kotak angka (`Rp`, `%`, `m3` tidak perlu).
- Jangan mengosongkan realisasi jika indikator tersebut memang ada datanya.

### 6.2 Arti 11 indikator dan cara mengisinya

| No | Indikator | Satuan | Yang diisi | Perhatikan |
|---|---|---|---|---|
| 1 | SR Baru | SR | Jumlah SR baru bulan ini | Harus berbeda dari Pembukaan agar tidak dobel hitung |
| 2 | Pembukaan | Sambungan | Jumlah sambungan dibuka | Biasanya termasuk SR baru; ikuti definisi resmi |
| 3 | Penutupan | Sambungan | Jumlah sambungan ditutup | **Semakin kecil semakin baik** |
| 4 | Pencabutan | Sambungan | Jumlah sambungan dicabut | **Semakin kecil semakin baik** |
| 5 | Jumlah Rekening | Rekening | Jumlah rekening aktif akhir bulan | Angka stok, bukan jumlah baru |
| 6 | Tera Meter | Unit | Jumlah meter yang ditera | — |
| 7 | Ganti Meter | Unit | Jumlah meter diganti | — |
| 8 | Efisiensi Penagihan | % | Persentase efisiensi penagihan | Isi angka persen, contoh `93,5` |
| 9 | Pendapatan | Rp | Jumlah pendapatan bulan ini | Tanpa tulisan "Rp", tanpa "juta" |
| 10 | Pemakaian Air | m3 | Volume air terjual/terpakai | Sesuai sumber meter |
| 11 | Pola Konsumsi | m3/rekening | Pemakaian per rekening | Ikuti definisi resmi yang disepakati |

> **Indikator negatif (Penutupan dan Pencabutan):** target adalah **batas maksimum**. Realisasi di bawah atau sama dengan target dianggap tercapai. Realisasi di atas batas tidak pernah dianggap "Tercapai".

---

## 7. Langkah 4 — Tulis analisis dan permasalahan

Klik tombol **Analisis** pada baris indikator. Akan muncul dua kotak:

1. **Analisis penyebab** — jelaskan *mengapa* hasilnya naik, turun, tercapai, atau tidak tercapai.
2. **Permasalahan** — tulis kendala nyata yang dihadapi.

**Yang perlu diisi UPK hanya dua kotak itu.** Kolom **tindak lanjut** diisi oleh SPI/reviewer, bukan UPK.

### Contoh analisis yang baik

> "Realisasi pendapatan 92% dari target karena pemakaian pelanggan rumah tangga turun dan penagihan mundur akibat cuti bersama. Piutang yang belum tertagih Rp18 juta."

### Contoh analisis yang kurang berguna

> "Kurang target." / "Tidak tercapai." / "-"

### Kapan analisis wajib diisi?

- **Wajib** saat submit untuk setiap indikator yang statusnya **Tidak Tercapai**, **Perlu Perhatian**, atau **N/A** (misalnya target nol).
- Bila Administrator mengaktifkan "Wajib analisis = semua indikator" di menu Master, maka **semua 11 indikator** harus diberi analisis sebelum bisa submit.

---

## 8. Langkah 5 — Simpan Draft, lalu Submit

Di bagian bawah halaman ada dua tombol:

### Simpan Draft

- Menyimpan pekerjaan tanpa mengirim ke SPI.
- Aman ditinggal dan dilanjutkan nanti.
- Status tetap **Draft**.

### Submit untuk Review

- Mengirim evaluasi ke SPI.
- Status berubah menjadi **Menunggu Review**.
- Target dan realisasi **terkunci** sampai ada keputusan reviewer.

### Syarat agar bisa submit

Aplikasi akan menolak submit bila:

1. Masih ada realisasi indikator yang **kosong**.
2. Masih ada indikator **Tidak Tercapai / Perlu Perhatian** yang **belum diberi analisis**.

Jika muncul pesan penolakan, baca nama indikator yang disebut, lengkapi, lalu submit lagi.

Sebelum menekan submit, centang daftar berikut:

- [ ] Bulan dan tahun sudah benar.
- [ ] Semua 11 realisasi terisi.
- [ ] Angka tidak tertukar satuan (Rp, %, m3, unit).
- [ ] Analisis sudah diisi untuk indikator yang tidak tercapai/N/A (atau semua indikator bila diatur di menu Master).
- [ ] Permasalahan sudah ditulis dengan jelas.
- [ ] Catatan UPK (opsional) sudah diisi bila ada hal penting.

---

## 9. Langkah 6 — Jika evaluasi dikembalikan untuk revisi

Bila SPI menemukan angka yang perlu diperbaiki, status berubah menjadi **Revisi**.

1. Buka kembali **Input Evaluasi** → klik **Input Evaluasi** pada baris UPK dan periode Anda.
2. Baca **Catatan revisi dari reviewer** di bagian atas.
3. Periksa juga **Koreksi reviewer** berwarna merah di bawah kolom realisasi indikator tertentu.
4. Perbaiki angka dan/atau analisis yang diminta.
5. Klik **Submit untuk Review** kembali.

Catatan koreksi otomatis dianggap selesai setelah Anda submit ulang.

---

## 10. Aturan yang perlu diingat

1. **Satu UPK, satu periode, satu evaluasi.** Tidak ada input ganda untuk bulan yang sama.
2. **Target tidak boleh diubah sepihak** setelah evaluasi disubmit.
3. **Periode yang sudah dikunci Administrator tidak bisa diubah** meskipun status masih Draft.
4. **Realisasi hanya untuk bulan evaluasi berjalan.** Bulan lalu yang sudah ditutup hanya bisa dilihat.
5. **Jangan mengisi angka perkiraan** tanpa dasar. Semua angka bisa diperiksa SPI dan dicetak ke PDF.
6. **UPK tidak mengisi tindak lanjut.** Tindak lanjut adalah kewenangan SPI/reviewer.
7. **Jangan memakai akun UPK lain.** Setiap aktivitas tercatat di jejak aktivitas.

---

## 11. Pertanyaan yang sering muncul

**Target saya kosong, apa yang harus dilakukan?**
Isi sendiri lewat menu **Target RKAP** sesuai dokumen RKAP resmi. Evaluasi tidak bisa dibuat sebelum target 11 indikator lengkap. Bila angkanya meragukan, konfirmasikan dulu ke Administrator.

**Kenapa kolom realisasi tidak bisa diketik?**
Kemungkinan: periode dikunci, evaluasi sudah disubmit, sudah disetujui, atau Anda membuka bulan yang bukan periode evaluasi berjalan.

**Kenapa tombol Submit tidak berhasil?**
Baca pesan di atas tabel. Biasanya ada realisasi kosong atau analisis yang belum diisi pada indikator tidak tercapai.

**Saya salah mengisi angka dan sudah submit. Bisa diperbaiki?**
Tidak bisa sendiri. Hubungi SPI/Administrator agar evaluasi dikembalikan untuk revisi.

**Apakah saya bisa melihat UPK lain?**
Tidak. UPK hanya melihat unitnya sendiri, termasuk di menu **Perbandingan Bulanan**. Menu itu hanya menampilkan data UPK Anda sendiri tanpa baris TOTAL. Perbandingan antar-UPK hanya untuk Administrator, SPI, Langgan, Keuangan, dan Auditor.

**Apakah data bisa dicetak?**
Ya. Setelah disubmit, detail evaluasi bisa dicetak ke PDF melalui halaman detail evaluasi atau menu Laporan Bulanan.

---

## 11a. Penilaian dan Perbandingan Bulanan

Di menu **Perbandingan Bulanan**, UPK hanya melihat data unitnya sendiri, tanpa baris TOTAL dan tanpa peringkat antar UPK.

- Kartu **Penilaian** menampilkan narasi perubahan tiap komponen (pelanggan, pendapatan, pemakaian, pola konsumsi) dibanding bulan sebelumnya (MoM) dan bulan yang sama tahun lalu (YoY).
- Tombol **Petunjuk** membuka kotak cara membaca penilaian.
- **Narasi Penilaian per UPK** tampil sebagai accordion; klik nama UPK untuk membuka narasinya.
- Tombol **Cetak PDF Perbandingan** mencetak tabel perbandingan 2–3 periode ke PDF folio portrait.

---

## 12. Ringkasan satu halaman

1. Login → **Dashboard Kinerja**.
2. Buka **Target RKAP**, pilih bulan, isi/cocokkan target dengan dokumen RKAP (target wajib diisi UPK).
3. Buka **Input Evaluasi**.
4. Isi **realisasi** 11 indikator.
5. Klik **Analisis**, tulis penyebab dan permasalahan pada indikator yang bermasalah.
6. Klik **Simpan Draft** bila belum yakin.
7. Periksa ulang, lalu **Submit untuk Review**.
8. Bila status **Revisi**, baca catatan reviewer, perbaiki, submit ulang.
9. Setelah **Disetujui**, data terkunci dan menjadi bagian laporan kinerja UPK.

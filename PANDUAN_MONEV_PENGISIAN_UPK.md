# PANDUAN PENGISIAN EVALUASI RKAP UNTUK UPK

**Aplikasi:** Monitoring & Evaluasi RKAP UPK — Perumdam Ijen Tirta Bondowoso
**Modul:** `monev` (menu Monitoring & Evaluasi)
**Untuk:** Kepala UPK dan petugas UPK yang ditunjuk mengisi evaluasi

---

## 1. Apa yang dimaksud aplikasi ini?

Aplikasi ini dipakai untuk **melaporkan realisasi bulanan UPK** dan membandingkannya dengan **target RKAP** yang sudah ditetapkan. Dari data yang Anda isi, aplikasi otomatis menghitung:

- selisih target dan realisasi,
- persentase capaian,
- status tiap indikator (Tercapai / Perlu Perhatian / Tidak Tercapai),
- skor kinerja UPK.

Aplikasi **bukan tempat membuat target baru**. Angka target mengikuti dokumen RKAP yang berlaku. Tugas UPK adalah mengisi realisasi dengan benar, lalu menjelaskan bila ada yang tidak tercapai.

> **Penting:** data yang sudah **disubmit** dan **disetujui** tidak bisa diubah sendiri oleh UPK. Isi dengan teliti sebelum submit.

---

## 2. Sebelum mulai, siapkan data ini

1. **Bulan yang akan dievaluasi.** Aplikasi secara default membuka **bulan sebelumnya** (contoh: pada Desember 2026 yang dibuka adalah November 2026).
2. **Angka realisasi 11 indikator** untuk bulan tersebut, sesuai sumber data resmi (rekening, penagihan, meter, keuangan).
3. **Penjelasan penyebab** untuk indikator yang tidak mencapai target.
4. **Daftar permasalahan** yang dihadapi di lapangan.

Siapkan dalam satu lembar kerja sebelum membuka aplikasi, agar pengisian tidak terputus.

---

## 3. Alur singkat pengisian

```
Login  →  Dashboard  →  Target RKAP  →  Evaluasi UPK  →  Isi realisasi + analisis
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

1. Buka aplikasi, lalu login memakai **username dan password UPK Anda**.
2. Setelah masuk, pilih menu **Monitoring & Evaluasi** di sidebar.
3. Klik **Dashboard Kinerja**.

Di dashboard UPK Anda akan terlihat ringkasan periode, status evaluasi, skor, dan jumlah tindak lanjut yang belum selesai.

> UPK hanya bisa melihat dan mengubah **data unitnya sendiri**. UPK lain tidak akan muncul di pilihan Anda.

---

## 5. Langkah 2 — Periksa Target RKAP

Menu: **Target RKAP**

1. Pilih **Bulan** dan **Tahun** yang akan dievaluasi, lalu klik **Tampilkan**.
2. Periksa 11 baris indikator. Kolom **Target RKAP** berisi target bulan tersebut.
3. Cocokkan dengan dokumen RKAP resmi UPK Anda.
4. Jika ada target yang **kosong atau salah**, jangan diamkan:
   - laporkan ke Administrator, atau
   - isi/perbaiki sesuai angka resmi bila form masih terbuka (status masih Draft/Revisi dan periode BUKA).

**Catatan penting:**

- Target dan realisasi **hanya bisa diubah** selama periode **BUKA** dan evaluasi masih **Draft/Revisi**.
- Setelah evaluasi **disubmit**, target ikut terkunci supaya angka yang diperiksa SPI tidak berubah.
- Realisasi hanya bisa diisi untuk **periode evaluasi berjalan** (bulan sebelumnya). Bulan yang lebih lama bersifat riwayat.

---

## 6. Langkah 3 — Isi realisasi di menu Evaluasi UPK

Menu: **Evaluasi UPK** → klik **Input** pada baris UPK dan periode Anda.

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

> "Realisasi pendapatan 92% dari target karena pemakaian pelanggan industri turun dan penagihan mundur akibat cuti bersama. Piutang yang belum tertagih Rp18 juta."

### Contoh analisis yang kurang berguna

> "Kurang target." / "Tidak tercapai." / "-"

### Kapan analisis wajib diisi?

- **Wajib** untuk setiap indikator yang statusnya **Tidak Tercapai** atau **Perlu Perhatian** saat submit.
- Bila Administrator mengaktifkan "Wajib analisis untuk semua indikator", maka **semua** indikator harus diberi analisis.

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
- [ ] Analisis sudah diisi untuk indikator yang tidak tercapai.
- [ ] Permasalahan sudah ditulis dengan jelas.
- [ ] Catatan UPK (opsional) sudah diisi bila ada hal penting.

---

## 9. Langkah 6 — Jika evaluasi dikembalikan untuk revisi

Bila SPI menemukan angka yang perlu diperbaiki, status berubah menjadi **Revisi**.

1. Buka kembali **Evaluasi UPK → Input**.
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
Laporkan ke Administrator. Evaluasi tidak bisa dibuat sebelum target 11 indikator lengkap.

**Kenapa kolom realisasi tidak bisa diketik?**
Kemungkinan: periode dikunci, evaluasi sudah disubmit, sudah disetujui, atau Anda membuka bulan yang bukan periode evaluasi berjalan.

**Kenapa tombol Submit tidak berhasil?**
Baca pesan di atas tabel. Biasanya ada realisasi kosong atau analisis yang belum diisi pada indikator tidak tercapai.

**Saya salah mengisi angka dan sudah submit. Bisa diperbaiki?**
Tidak bisa sendiri. Hubungi SPI/Administrator agar evaluasi dikembalikan untuk revisi.

**Apakah saya bisa melihat UPK lain?**
Tidak. UPK hanya melihat unitnya sendiri. Perbandingan antar-UPK hanya untuk Administrator, SPI, dan Langgan.

**Apakah data bisa dicetak?**
Ya. Setelah disubmit, detail evaluasi bisa dicetak ke PDF melalui halaman detail evaluasi atau menu Laporan Bulanan.

---

## 12. Ringkasan satu halaman

1. Login → **Dashboard Kinerja**.
2. Buka **Target RKAP**, pilih bulan, cocokkan target dengan dokumen RKAP.
3. Buka **Evaluasi UPK → Input**.
4. Isi **realisasi** 11 indikator.
5. Klik **Analisis**, tulis penyebab dan permasalahan pada indikator yang bermasalah.
6. Klik **Simpan Draft** bila belum yakin.
7. Periksa ulang, lalu **Submit untuk Review**.
8. Bila status **Revisi**, baca catatan reviewer, perbaiki, submit ulang.
9. Setelah **Disetujui**, data terkunci dan menjadi bagian laporan kinerja UPK.

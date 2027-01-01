# PANDUAN ADMINISTRATOR MODUL MONEV (EVALUASI RKAP UPK)

**Aplikasi:** Monitoring & Evaluasi RKAP UPK — Perumdam Ijen Tirta Bondowoso
**Modul:** `monev`
**Untuk:** Administrator sistem / pengelola evaluasi kinerja UPK

---

## 1. Peran Administrator

Administrator adalah pemegang kendali operasional modul evaluasi:

- menyiapkan **target RKAP** dan **parameter penilaian**,
- mengatur **bobot indikator** dan **ambang status**,
- membuka dan **mengunci periode**,
- memantau **kepatuhan pengisian** seluruh UPK,
- dapat melakukan **review/persetujuan** seperti SPI,
- memantau **jejak aktivitas** pengguna,
- menyediakan **laporan** bagi manajemen.

Administrator **bukan pengganti SPI**. Fungsi utama Administrator adalah menjaga data, konfigurasi, dan periode tetap benar; fungsi penilaian tetap dijalankan SPI.

---

## 2. Hak akses dalam modul

| Fitur | Administrator | SPI (Publik) | UPK | Langgan |
|---|---|---|---|---|
| Dashboard Kinerja | Ya | Ya | Unit sendiri | Ya |
| Perkembangan UPK | Ya | Ya | Unit sendiri | Ya |
| Perbandingan Bulanan | Ya | Ya | Ya (unit sendiri) | Ya |
| Target RKAP | Ya (semua UPK) | Tidak | Unit sendiri | Tidak |
| Evaluasi UPK | Ya (semua) | Lihat semua | Unit sendiri | Lihat semua |
| Input/ubah realisasi | Ya | Tidak | Unit sendiri | Tidak |
| Review & Persetujuan | Ya | Ya | Tidak | Lihat |
| Laporan | Ya | Ya | Laporan Bulanan (unit sendiri) | Ya |
| Master & Periode | Ya | Tidak | Tidak | Tidak |
| Raport Pengisian UPK | Ya | Ya | Tidak | Ya |
| Jejak Aktivitas Terakhir | Ya | Tidak | Tidak | Tidak |

> Akun **SPI** memakai role **Publik**. Akun **Langgan** bersifat baca-saja.

---

## 3. Peta menu

| Menu | Fungsi utama |
|---|---|
| **Dashboard Kinerja** | Rekap status, ranking, tren skor, ringkasan target vs realisasi |
| **Perkembangan UPK** | Tren historis pelanggan, pendapatan, pemakaian, pola konsumsi |
| **Perbandingan Bulanan** | Bandingkan 2–3 periode data bulanan |
| **Target RKAP** | Input/perbaikan target per UPK dan bulan |
| **Evaluasi UPK** | Daftar evaluasi, input realisasi, detail |
| **Review & Persetujuan** | Daftar evaluasi yang menunggu keputusan |
| **Laporan Bulanan** | Laporan satu UPK per bulan (PDF) |
| **Perbandingan UPK** | Matriks capaian seluruh UPK (PDF) |
| **Laporan Kumulatif** | Akumulasi Januari s.d. bulan terpilih (PDF) |
| **Master & Periode** | Bobot, konfigurasi penilaian, kunci periode, log aktivitas |
| **Raport Pengisian UPK** | Status pengisian tiap UPK |

---

## 4. Penyiapan awal (sekali di awal tahun)

Urutan yang disarankan:

1. **Pastikan master UPK aktif.** Daftar UPK diambil dari data bagian UPK yang ditandai aktif untuk evaluasi kinerja.
2. **Periksa target RKAP tahun berjalan.** Buka **Target RKAP**, pilih bulan dan UPK. Pastikan 11 indikator untuk bulan yang akan dievaluasi sudah terisi. Mengisi seluruh 12 bulan dianjurkan, tetapi aplikasi hanya mewajibkan target pada bulan yang dievaluasi.
3. **Tetapkan bobot indikator.** Total harus tepat **100%**.
4. **Periksa konfigurasi penilaian.** Sesuaikan ambang batas dengan kebijakan manajemen.
5. **Pastikan periode berjalan berstatus BUKA.**
6. **Umumkan jadwal** pengisian dan batas submit ke seluruh UPK.

---

## 5. Master & Periode

Menu: **Master & Periode** (hanya Administrator).

Halaman ini memiliki empat bagian penting.

### 5.1 Bobot Indikator

Bobot menentukan pengaruh tiap indikator terhadap skor akhir.

- Isi angka bobot dalam persen.
- **Total seluruh bobot wajib tepat 100%.** Aplikasi menolak simpan bila total ≠ 100%.
- Bobot awal yang terpasang:

| Indikator | Bobot |
|---|---|
| SR Baru | 6% |
| Pembukaan | 5% |
| Penutupan | 5% |
| Pencabutan | 4% |
| Jumlah Rekening | 5% |
| Tera Meter | 5% |
| Ganti Meter | 5% |
| Efisiensi Penagihan | 20% |
| Pendapatan | 30% |
| Pemakaian Air | 10% |
| Pola Konsumsi | 5% |
| **Total** | **100%** |

Klik **Simpan Bobot**. Perubahan bobot langsung memengaruhi skor dan ranking yang ditampilkan.

> Ubah bobot hanya dengan persetujuan manajemen, dan sebaiknya **sebelum** periode berjalan dinilai. Mengubah bobot di tengah tahun membuat skor antar bulan tidak lagi sebanding.

### 5.2 Konfigurasi Penilaian

| Pengaturan | Arti | Default |
|---|---|---|
| **Capaian minimal Tercapai (%)** | Capaian mulai dianggap Tercapai | 100 |
| **Capaian minimal Perlu Perhatian (%)** | Batas bawah kategori Perlu Perhatian | 90 |
| **Batas maksimum capaian untuk skor (%)** | Capaian di atas angka ini dipotong saat menghitung skor | 100 |
| **Toleransi selisih total PDF** | Toleransi pembulatan saat memverifikasi total | 0,05 |
| **Wajib analisis** | Hanya indikator tidak tercapai, atau semua indikator | Hanya tidak tercapai |

Klik **Simpan Konfigurasi**.

Dampak yang perlu dipahami:

- Menurunkan ambang "Tercapai" membuat lebih banyak indikator berstatus Tercapai.
- `cap_capaian = 100` mencegah satu indikator berlebih menutupi indikator lain yang jeblok.
- Bila "Wajib analisis = semua indikator", UPK harus mengisi analisis untuk 11 indikator sebelum bisa submit. Ini menambah beban UPK; gunakan hanya bila memang diperlukan.

### 5.3 Kunci Periode

Tabel **Kunci Periode** menampilkan 12 bulan untuk tahun terpilih.

- **BUKA** = target dan realisasi masih bisa diubah (sesuai status evaluasi).
- **KUNCI** = seluruh perubahan target/realisasi ditolak, termasuk oleh Administrator.
- Tombol **Kunci** atau **Buka** langsung mengubah status.
- Isi **Keterangan** sebelum mengunci, misalnya: "Ditutup setelah rapat evaluasi 5 Desember 2026".

**Kapan mengunci?**

Kunci setelah:
1. seluruh UPK submit,
2. seluruh review selesai (disetujui atau final revisi),
3. laporan bulanan sudah dicetak/diarsipkan.

Membuka kembali periode yang sudah dikunci sebaiknya hanya untuk koreksi darurat, dan wajib dicatat.

### 5.4 Jejak Aktivitas Terakhir

Panel di kanan bawah menampilkan **15 aktivitas terbaru** di modul monev.

| Aksi | Arti |
|---|---|
| **BOBOT** | Bobot indikator diubah |
| **KONFIGURASI** | Konfigurasi penilaian diubah |
| **PERIODE** | Periode dikunci atau dibuka |
| **TARGET** | Target RKAP disimpan |
| **REALISASI** | Realisasi disimpan |
| **EVALUASI** | Draft evaluasi disimpan |
| **SUBMIT** | Evaluasi disubmit ke reviewer |
| **APPROVE** | Evaluasi disetujui |
| **REVISI** | Evaluasi dikembalikan untuk revisi |
| **TINDAK LANJUT** | Tindak lanjut disimpan reviewer |

Kolom waktu memakai **WIB**. Panel ini membantu menelusuri siapa melakukan apa dan kapan.

---

## 6. Mengelola Target RKAP

Menu: **Target RKAP**.

1. Pilih **UPK**, **Bulan**, dan **Tahun**, lalu **Tampilkan**.
2. Isi kolom **Target RKAP** untuk 11 indikator.
3. Kolom realisasi hanya dapat diedit bila periode BUKA dan evaluasi masih Draft/Revisi.
4. Klik **Simpan**.

Aturan yang dijaga aplikasi:

- Target hanya bisa diubah selama evaluasi **Draft/Revisi** dan periode **BUKA**.
- Setelah evaluasi **disubmit**, target ikut terkunci.
- Setelah **disetujui**, target final.
- Perubahan target pada evaluasi yang masih Draft akan **disinkronkan** ke snapshot evaluasi, sehingga dashboard dan perhitungan memakai angka terbaru.
- Evaluasi historis yang sudah disubmit tidak berubah saat target direvisi.

**Praktik yang disarankan:**

- Masukkan target seluruh 12 bulan di awal tahun agar UPK tidak terhambat.
- Bila target resmi berubah di tengah tahun, catat dasar perubahannya dan koordinasikan dengan SPI.
- Jangan mengubah target untuk menyesuaikan dengan realisasi. Itu merusak makna evaluasi.

> **Target RKAP wajib diisi oleh UPK.** UPK mengisi dan memperbaiki target unitnya sendiri lewat menu **Target RKAP** selama periode BUKA dan evaluasi masih Draft/Revisi. Jika target 11 indikator belum lengkap, UPK tidak bisa membuat evaluasi dan akan melihat pesan bahwa target belum lengkap.

---

## 7. Memantau pengisian UPK

Menu: **Raport Pengisian UPK** (juga bisa dibuka dari tombol di halaman Master).

Filter yang tersedia: **Tahun**, **Bulan**, **Status**.

| Status | Arti | Tindakan Administrator |
|---|---|---|
| **Belum Mengisi** | Belum ada target dan evaluasi | Koordinasi dengan UPK, cek apakah target sudah diisi |
| **Target Saja** | Target ada, realisasi belum | Ingatkan batas waktu input |
| **Draft** | Sedang diisi | Pantau, ingatkan submit |
| **Revisi** | Dikembalikan SPI | Ingatkan UPK memperbaiki |
| **Menunggu Review** | Menunggu SPI | Pastikan SPI segera mereview |
| **Disetujui** | Selesai | Tidak ada aksi |

Tabel juga menunjukkan jumlah target terisi, jumlah realisasi terisi, waktu submit, dan waktu review.

---

## 8. Review dan persetujuan oleh Administrator

Administrator dapat menjalankan fungsi review yang sama dengan SPI:

1. Buka **Review & Persetujuan**.
2. Filter bulan/tahun/status, klik **Periksa**.
3. Periksa target, realisasi, satuan, capaian, analisis, dan permasalahan.
4. Tulis catatan koreksi per indikator bila perlu.
5. Pilih **Setujui** atau **Kembalikan untuk Revisi** (catatan keseluruhan wajib untuk revisi).
6. Isi **Tindak Lanjut** pada indikator bermasalah.

Hal yang tidak bisa dilakukan Administrator:

- Mengubah realisasi, analisis, atau target UPK setelah evaluasi **disubmit** atau **disetujui**, atau saat periode **KUNCI**. Sebelum submit, Administrator masih bisa mengeditnya lewat menu **Input Evaluasi** atau **Target RKAP** (selama evaluasi masih Draft/Revisi dan periode BUKA).
- Mereview evaluasi yang belum **Menunggu Review**.
- Membuka kembali evaluasi yang sudah **Disetujui**. Aplikasi tidak menyediakan tombol untuk itu; koreksi hanya darurat lewat database setelah backup.

Bila UPK benar-benar salah input dan sudah disubmit, gunakan **Kembalikan untuk Revisi**, bukan mengubah data di database.

---

## 9. Laporan dan pemanfaatannya

| Menu | Keluaran | Dipakai untuk |
|---|---|---|
| **Laporan Bulanan** | PDF satu UPK per bulan | Rapat evaluasi UPK |
| **Perbandingan UPK** | PDF matriks capaian semua UPK | Rapat kinerja, bahan Direksi |
| **Laporan Kumulatif** | PDF akumulasi Januari–bulan terpilih | Evaluasi tahun berjalan |
| **Perkembangan UPK** | Grafik tren pelanggan/pendapatan/pemakaian/pola | Analisis tren |
| **Perbandingan Bulanan** | Tabel & grafik 2–3 periode | Melihat perubahan antar bulan |

Sebelum mencetak:

1. Pastikan periode sudah final/disetujui.
2. Cek bahwa tidak ada UPK berstatus Draft/Revisi yang ikut terlapor.
3. Simpan PDF ke arsip resmi.

> Laporan perbandingan dan kumulatif hanya menghitung evaluasi berstatus **Submitted/Approved**, sehingga data draft tidak mengotori laporan.

### Penilaian dan Peringkat UPK (menu Perbandingan Bulanan)

Menu **Perbandingan Bulanan** juga memuat kartu **Penilaian dan Peringkat UPK**. Bagian ini menilai tiap UPK pada satu bulan pilihan (isi kolom **Bulan yang dinilai**, lalu klik **Tampilkan penilaian**).

Ada dua peringkat terpisah:

- **YoY**: bulan yang dinilai dibanding bulan yang sama tahun lalu.
- **MoM**: bulan yang dinilai dibanding bulan sebelumnya.

Cara peringkat dihitung:

- Tiap komponen (Pelanggan, Pendapatan, Pemakaian, Pola Konsumsi) diberi peringkat sendiri menurut **selisih naik/turun**, bukan persen. Peringkat 1 = selisih paling positif.
- Nilai selisih yang sama mendapat peringkat yang sama.
- Peringkat akhir = rata-rata keempat peringkat komponen dengan bobot sama. Peringkat 1 = rata-rata paling kecil.
- Jika data pembanding suatu komponen tidak ada, komponen itu tidak ikut dirata-rata.
- Tiga peringkat teratas ditandai **Performa terbaik**; tiga terbawah ditandai **Perlu perhatian**.

Tampilan dan tombol:

- Tombol **Petunjuk** membuka kotak cara membaca penilaian.
- **Narasi Penilaian per UPK** tampil sebagai accordion. Klik nama UPK untuk membuka atau menutup narasinya; hanya satu UPK terbuka pada satu waktu.
- Tombol **Cetak PDF Perbandingan** mencetak tabel perbandingan 2–3 periode ke PDF folio portrait (satu lembar).
- Tombol **Cetak PDF Penilaian** mencetak tabel Peringkat YoY dan Peringkat MoM ke PDF folio portrait (satu lembar).

> Catatan: YoY menunjukkan kinerja tahunan; MoM peka musim sehingga hanya pembanding jangka pendek. Selisih dihitung dalam satuan komponennya (orang, rupiah, m3).

---

## 10. Hal teknis yang perlu diketahui

- Modul memakai tabel berprefix **`mv_`**, terpisah dari modul evaluasi lama (`ev_`).
- Tabel utama: `mv_indikator`, `mv_konfigurasi`, `mv_periode`, `mv_target`, `mv_target_versi`, `mv_evaluasi`, `mv_evaluasi_detail`, `mv_tindak_lanjut`, `mv_review`, `mv_log`.
- Skema awal tersedia di `application/sql/monev/`.
- Tabel `mv_log` (jejak aktivitas) dibuat otomatis saat pertama kali dipakai.
- Perhitungan capaian, status, dan skor dipusatkan di library `Monev_rkap`, bukan tersebar di tampilan.
- Aplikasi memakai framework **CodeIgniter 3** dan database **MySQL/MariaDB**.

### Rumus penilaian

- Positif: `realisasi / target × 100%`
- Negatif: `realisasi ≤ target` = 100%; jika melebihi, `target / realisasi × 100%`
- Status: `≥ threshold_tercapai` Tercapai; `≥ threshold_perhatian` Perlu Perhatian; selain itu Tidak Tercapai
- Skor: `Σ (bobot × min(capaian, cap)) / Σ bobot` untuk indikator yang punya capaian
- Kategori: ≥100 Sangat Baik, ≥90 Baik, ≥80 Cukup, <80 Perlu Perhatian

---

## 11. Penanganan masalah umum

| Gejala | Kemungkinan penyebab | Solusi |
|---|---|---|
| UPK tidak bisa input realisasi | Periode bukan bulan evaluasi berjalan, atau periode KUNCI | Periksa bulan, buka periode bila perlu |
| Evaluasi tidak bisa dibuat | Target 11 indikator belum lengkap | Minta UPK melengkapi target lewat menu Target RKAP, atau Administrator melengkapinya |
| Tombol simpan target tidak muncul | Evaluasi sudah Submitted/Approved atau periode KUNCI | Buka kembali hanya bila diizinkan kebijakan |
| Total bobot ditolak | Jumlah bobot ≠ 100% | Perbaiki angka bobot |
| Tombol Setujui tidak muncul | Status bukan Menunggu Review | Tunggu submit UPK |
| Review revisi ditolak | Catatan keseluruhan kosong | Isi alasan pengembalian |
| UPK tidak bisa submit | Ada realisasi kosong / analisis belum diisi | Lihat pesan, minta UPK melengkapi |
| Angka tampak 100× terlalu besar | Salah satuan (Rp vs ribu) | Kembalikan untuk revisi, jangan edit manual |
| Laporan tidak memuat UPK | Evaluasi masih Draft/Revisi | Selesaikan review |
| Jam log tidak sesuai | Zona waktu server | Log baru memakai WIB; laporkan bila masih selisih |

---

## 12. Tata kelola dan keamanan data

1. **Jangan mengubah data langsung di database** kecuali darurat dan setelah backup.
2. **Gunakan mekanisme revisi** agar jejak perubahan tercatat.
3. **Kunci periode** setelah laporan final agar angka tidak berubah.
4. **Simpan arsip PDF** setiap bulan.
5. **Batasi akun Administrator** dan gunakan akun pribadi, bukan akun bersama.
6. **Periksa jejak aktivitas** secara berkala untuk mendeteksi perubahan tidak wajar.
7. **Backup database** sebelum perubahan konfigurasi besar atau pergantian tahun.
8. **Catat dasar perubahan** bobot, ambang batas, dan target di notulen/berita acara.

---

## 13. Ringkasan satu halaman

1. Awal tahun: lengkapi target, tetapkan bobot 100%, periksa konfigurasi, pastikan periode BUKA.
2. Setiap awal bulan: pastikan periode bulan sebelumnya BUKA, umumkan ke UPK.
3. Pantau **Raport Pengisian UPK** dan ingatkan UPK yang belum submit.
4. Setelah UPK submit, SPI/Administrator mereview dan memutuskan.
5. Isi tindak lanjut untuk indikator bermasalah.
6. Cetak laporan bulanan/perbandingan/kumulatif.
7. Kunci periode setelah semua final.
8. Periksa **Jejak Aktivitas Terakhir** dan backup data secara berkala.

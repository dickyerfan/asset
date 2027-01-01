# PANDUAN PENILAIAN & REVIEW OLEH SPI

**Aplikasi:** Monitoring & Evaluasi RKAP UPK — Perumdam Ijen Tirta Bondowoso
**Modul:** `monev`
**Untuk:** Satuan Pengawas Intern (SPI) / reviewer Kantor Pusat

---

## 1. Tugas SPI di aplikasi ini

SPI bertugas **memeriksa, menilai, memberi catatan, dan memutuskan** evaluasi yang dikirim UPK. SPI **tidak mengisi realisasi** dan **tidak mengubah angka** milik UPK.

Tiga hal yang menjadi tanggung jawab SPI:

1. **Memantau** UPK yang belum mengirim evaluasi.
2. **Memeriksa** kebenaran target, realisasi, analisis, dan permasalahan.
3. **Memutuskan**: menyetujui, atau mengembalikan untuk revisi, serta menuliskan **tindak lanjut**.

> Akun SPI di aplikasi ini memakai role **Publik** (nama akun biasanya "Satuan Pengawas Intern"). Role ini bisa melihat seluruh UPK dan melakukan review, tetapi tidak bisa menginput realisasi.

---

## 2. Menu yang dipakai SPI

| Menu | Kegunaan |
|---|---|
| **Dashboard Kinerja** | Melihat rekap status, ranking, tren skor, dan indikator agregat seluruh UPK |
| **Raport Pengisian UPK** | Melihat UPK mana yang belum mengisi target/evaluasi |
| **Hasil Evaluasi UPK** | Melihat daftar evaluasi seluruh UPK dan membuka detail |
| **Review & Persetujuan** | Daftar evaluasi yang menunggu keputusan |
| **Target RKAP** | Tidak dapat dibuka SPI; angka target terlihat di detail evaluasi |
| **Laporan Bulanan / Perbandingan UPK / Laporan Kumulatif** | Melihat dan mencetak laporan |
| **Perkembangan UPK / Perbandingan Bulanan** | Melihat tren historis pelanggan, pendapatan, pemakaian, pola konsumsi |

---

## 3. Alur kerja review

```
UPK submit  →  Status "Menunggu Review"  →  SPI periksa detail
           →  Setujui (APPROVED, terkunci)
           atau  Kembalikan untuk Revisi (REVISION)
           →  UPK perbaiki & submit ulang  →  SPI periksa lagi
           →  Setelah disetujui, SPI isi tindak lanjut
           →  Masuk laporan & bahan evaluasi manajemen
```

Status yang perlu dipahami:

| Status | Arti | Bisa direview? |
|---|---|---|
| Draft | Masih diisi UPK | Belum |
| **Menunggu Review** | Sudah dikirim UPK | **Ya, ini tugas SPI** |
| Revisi | Sudah dikembalikan, menunggu UPK | Belum |
| Disetujui | Final dan terkunci | Tidak |

---

## 4. Tahap 1 — Pantau kepatuhan pengisian UPK

### 4.1 Dashboard Kinerja

1. Pilih **Tahun** dan **Bulan**.
2. Perhatikan kotak rekap: **Menunggu Review, Revisi, Disetujui, Draft**.
3. Lihat **ranking** sementara dan **indikator agregat**.
4. Gunakan **tren skor** untuk melihat bulan yang capaiannya turun.

### 4.2 Raport Pengisian UPK

Menu ini memperlihatkan satu baris per UPK dengan status:

| Status | Arti | Tindakan SPI |
|---|---|---|
| **Belum** | Belum isi target dan belum ada evaluasi | Ingatkan UPK |
| **Target Saja** | Target sudah ada, realisasi belum | Ingatkan untuk input realisasi |
| **Draft** | Sedang diisi | Beri waktu, ingatkan deadline |
| **Revisi** | Dikembalikan, belum diperbaiki | Ingatkan UPK |
| **Menunggu Review** | Siap diperiksa | **Segera review** |
| **Disetujui** | Selesai | Tidak ada aksi |

Gunakan filter status untuk menemukan UPK yang perlu ditindak.

---

## 5. Tahap 2 — Periksa satu evaluasi

Buka **Review & Persetujuan** → pilih bulan/tahun → pada baris UPK klik **Periksa**.

Halaman detail menampilkan:

- identitas UPK, periode, status, dan versi target,
- **skor** dan kategori,
- jumlah indikator terisi,
- waktu dan nama pengirim,
- catatan UPK,
- grafik capaian per indikator,
- tabel target, realisasi, selisih, capaian, status, analisis, permasalahan, dan tindak lanjut,
- riwayat review sebelumnya.

### 5.1 Daftar periksa (checklist) sebelum memutuskan

**A. Kelengkapan**
- [ ] Semua 11 indikator memiliki realisasi.
- [ ] Tidak ada indikator yang statusnya N/A karena target nol tanpa penjelasan.

**B. Kebenaran angka**
- [ ] Target sesuai dokumen RKAP UPK dan bulan yang benar.
- [ ] Satuan sesuai: Rp untuk Pendapatan, % untuk Efisiensi, m3 untuk Pemakaian, unit/rekening untuk lainnya.
- [ ] Angka realisasi wajar dibanding bulan sebelumnya (buka **Perkembangan UPK**).
- [ ] Tidak ada angka yang tampak salah satuan, misalnya Pendapatan diisi "36" padahal seharusnya "36.000.000".
- [ ] Capaian ekstrem di atas 200% sudah diperiksa penyebabnya (aplikasi memberi peringatan otomatis).

**C. Indikator khusus**
- [ ] **Penutupan** dan **Pencabutan** dinilai sebagai batas maksimum. Realisasi di atas target tidak boleh dianggap tercapai.
- [ ] **Jumlah Rekening** adalah stok akhir bulan, bukan jumlah baru.
- [ ] **SR Baru** dan **Pembukaan** tidak dobel hitung.
- [ ] **Efisiensi Penagihan** masuk akal (umumnya 80–100%).

**D. Kualitas analisis**
- [ ] Indikator tidak tercapai punya penyebab yang jelas, bukan sekadar "kurang target".
- [ ] Permasalahan yang ditulis UPK konsisten dengan angka.
- [ ] Analisis menyebut faktor yang bisa diverifikasi (penagihan, pemakaian, gangguan, keterlambatan proyek, dan sebagainya).

**E. Konsistensi**
- [ ] Catatan UPK tidak bertentangan dengan isi tabel.
- [ ] Tidak ada indikasi data bulan lalu yang dipakai ulang tanpa perubahan.

---

## 6. Tahap 3 — Beri catatan koreksi per indikator

Pada bagian **Keputusan Review**, setiap indikator memiliki kotak **Keterangan / koreksi**.

Tulis catatan **hanya pada indikator yang perlu diperbaiki**, dengan kalimat yang jelas dan bisa langsung ditindaklanjuti.

**Contoh catatan yang baik:**

> "Realisasi Pendapatan tertulis 36.000.000. Mohon cocokkan dengan laporan penagihan; seharusnya 35.957.500."

> "Realisasi Penutupan 7 sambungan melebihi batas 5. Mohon lampirkan/isi penjelasan pada analisis."

**Contoh catatan yang kurang membantu:**

> "Salah." / "Cek lagi." / "Tidak sesuai."

Catatan per indikator akan muncul berwarna merah di halaman input UPK, sehingga UPK tahu persis bagian yang harus diperbaiki.

---

## 7. Tahap 4 — Ambil keputusan

Setelah pemeriksaan selesai, pilih salah satu:

### 7.1 Setujui

Klik **Setujui** (ada konfirmasi).

Akibatnya:
- status berubah menjadi **Disetujui**,
- evaluasi **dikunci**, UPK tidak bisa mengubah lagi,
- nilai masuk ke dashboard, ranking, dan laporan,
- catatan koreksi per indikator dibersihkan.

Setujui hanya jika angka, satuan, analisis, dan permasalahan sudah benar.

### 7.2 Kembalikan untuk Revisi

Klik **Kembalikan untuk Revisi**.

- **Catatan review keseluruhan wajib diisi** (aplikasi menolak jika kosong).
- Status berubah menjadi **Revisi** dan UPK bisa memperbaiki.
- Setelah UPK submit ulang, status kembali **Menunggu Review**.

Tulis catatan keseluruhan yang menjelaskan alasan utama pengembalian dan apa yang harus diperbaiki. Contoh:

> "Realisasi Pendapatan dan Pemakaian Air belum sesuai laporan resmi. Perbaiki dua indikator tersebut, lengkapi analisis Penutupan, lalu submit ulang."

---

## 8. Tahap 5 — Isi tindak lanjut

Setelah UPK menyimpan/mensubmit (status bukan Draft), SPI dapat mengisi **Tindak Lanjut** pada indikator yang tidak tercapai atau memiliki tindakan. Form ini tetap bisa dilengkapi setelah evaluasi disetujui.

- **UPK** mengisi: analisis penyebab dan permasalahan.
- **SPI** mengisi: **tindakan/tindak lanjut** yang akan dilakukan.

Contoh:

> "Penagihan intensif pelanggan menunggak di atas 2 bulan, koordinasi dengan bagian pelanggan, dan evaluasi rute baca meter. PIC: Kasi Penagihan. Selesai: akhir bulan berikutnya."

Klik **Simpan Tindak Lanjut**. Tindak lanjut bisa dilengkapi setelah evaluasi disubmit, termasuk setelah disetujui, dan akan muncul di detail evaluasi serta laporan PDF.

> Catatan: form tindak lanjut meminta **tindakan**. Kolom PIC, deadline, status, dan hasil sudah tersedia di struktur data, tetapi belum semuanya ditampilkan pada form ini. Jika diperlukan, gunakan kolom tindakan untuk menuliskan PIC dan tenggat agar tetap terdokumentasi.

---

## 9. Tahap 6 — Manfaatkan laporan

| Laporan | Isi | Kegunaan review |
|---|---|---|
| **Laporan Bulanan** | Satu UPK: target, realisasi, selisih, capaian, status, analisis, tindak lanjut | Bahan rapat evaluasi bulanan |
| **Perbandingan UPK** | Matriks capaian semua UPK pada satu bulan | Melihat UPK yang perlu perhatian |
| **Laporan Kumulatif** | Target dan realisasi Januari s.d. bulan terpilih | Menilai kinerja tahun berjalan |
| **Perkembangan UPK** | Tren pelanggan, pendapatan, pemakaian, pola konsumsi | Memverifikasi kewajaran angka |
| **Perbandingan Bulanan** | Perbandingan 2–3 periode | Melihat lonjakan/penurunan |

Semua laporan utama punya tombol **Cetak PDF** dan dapat dilampirkan pada laporan pengawasan.

### Penilaian dan Peringkat UPK (menu Perbandingan Bulanan)

Menu **Perbandingan Bulanan** memuat kartu **Penilaian dan Peringkat UPK** untuk bulan yang dipilih. Bagian ini membantu SPI melihat UPK yang naik dan yang perlu perhatian.

- Dua peringkat terpisah: **YoY** (bulan yang dinilai dibanding bulan yang sama tahun lalu) dan **MoM** (dibanding bulan sebelumnya).
- Tiap komponen (Pelanggan, Pendapatan, Pemakaian, Pola Konsumsi) diberi peringkat sendiri menurut **selisih naik/turun**, bukan persen. Peringkat 1 = selisih paling positif.
- Peringkat akhir = rata-rata keempat peringkat komponen dengan bobot sama. Peringkat 1 = rata-rata paling kecil.
- Komponen tanpa data pembanding tidak ikut dirata-rata. Tiga teratas ditandai **Performa terbaik**, tiga terbawah **Perlu perhatian**.
- Tombol **Petunjuk** membuka kotak cara membaca penilaian.
- **Narasi Penilaian per UPK** tampil sebagai accordion; klik nama UPK untuk membuka narasinya.
- Tombol **Cetak PDF Perbandingan** dan **Cetak PDF Penilaian** menghasilkan PDF folio portrait satu lembar.

> Catatan: YoY menunjukkan kinerja tahunan; MoM peka musim sehingga hanya pembanding jangka pendek. Peringkat bersifat pendukung; keputusan review tetap berdasarkan angka dan penjelasan tiap indikator.

---

## 10. Cara menilai yang adil

1. **Bandingkan dengan sumber resmi**, bukan hanya dengan angka bulan lalu.
2. **Jangan menyamakan semua indikator.** Penutupan dan Pencabutan dinilai terbalik (semakin kecil semakin baik).
3. **Cek anomali lebih dulu.** Capaian sangat tinggi sering berarti salah satuan, bukan prestasi luar biasa.
4. **Nilai kualitas penjelasan.** Analisis yang baik menunjukkan UPK memahami masalahnya.
5. **Jangan mengubah angka UPK.** Gunakan mekanisme revisi agar jejak perbaikan tercatat.
6. **Tindak lanjut harus terukur.** Sebutkan tindakan, penanggung jawab, dan waktu penyelesaian.
7. **Skor bukan segalanya.** Ranking bersifat pendukung; keputusan tetap berdasarkan indikator individual.

### Rumus yang dipakai aplikasi (agar tidak salah tafsir)

- **Indikator positif:** `Capaian = Realisasi / Target × 100%`
- **Indikator negatif:** target adalah batas maksimum; `realisasi ≤ target` = 100%. Jika melebihi, `capaian = target / realisasi × 100%`, dan status tidak pernah "Tercapai".
- **Status default:** `≥100%` Tercapai, `90%–<100%` Perlu Perhatian, `<90%` Tidak Tercapai.
- **Skor:** rata-rata capaian tertimbang bobot, capaian dibatasi maksimal 100%, indikator N/A tidak dihitung.
- **Kategori skor:** ≥100 Sangat Baik, ≥90 Baik, ≥80 Cukup, <80 Perlu Perhatian.

Ambang batas dapat diubah Administrator, jadi bila ada perbedaan dengan panduan lama, ikuti konfigurasi terbaru di menu **Master & Periode**.

---

## 11. Pertanyaan yang sering muncul

**Kenapa tombol Setujui/Revisi tidak muncul?**
Evaluasi belum berstatus **Menunggu Review**, atau akun Anda tidak memiliki hak review (mis. akun **Langgan** hanya bisa melihat).

**Bisakah SPI mengubah angka realisasi?**
Tidak. SPI hanya bisa menyetujui atau mengembalikan disertai catatan. UPK yang memperbaiki.

**Bisakah evaluasi yang sudah disetujui dibuka lagi?**
Tidak lewat aplikasi. Tidak ada tombol untuk membuka kembali evaluasi yang sudah disetujui; koreksi langsung ke database hanya untuk kondisi darurat setelah backup.

**UPK tidak kunjung memperbaiki?**
Catat di raport pengisian dan laporkan ke Administrator/manajemen. Status akan tetap **Revisi**.

**Apakah catatan review bisa dilihat UPK?**
Ya. Catatan keseluruhan tampil di atas halaman input, catatan per indikator tampil di bawah kolom realisasi indikator terkait.

**Apakah review tercatat?**
Ya. Setiap keputusan masuk ke **Riwayat Review** dan **Jejak Aktivitas Terakhir** di halaman master.

---

## 12. Ringkasan satu halaman

1. Buka **Raport Pengisian UPK** → temukan status **Menunggu Review**.
2. Buka **Review & Persetujuan → Periksa**.
3. Periksa target, realisasi, satuan, capaian, analisis, dan permasalahan.
4. Tulis catatan koreksi pada indikator yang salah.
5. Pilih **Setujui** atau **Kembalikan untuk Revisi** (catatan keseluruhan wajib untuk revisi).
6. Isi **Tindak Lanjut** untuk indikator bermasalah.
7. Pantau sampai UPK submit ulang, lalu review kembali.
8. Gunakan laporan bulanan/perbandingan/kumulatif sebagai bahan pengawasan.

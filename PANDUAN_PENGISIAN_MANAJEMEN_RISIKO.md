# PANDUAN PENGISIAN MODUL MANAJEMEN RISIKO 2027
### Dari Sasaran hingga Laporan — langkah demi langkah

**Dasar:** SNI ISO 31000:2018 & materi QRMO (Qualified Risk Management Officer)
**Aplikasi:** menu **Man. Risiko 2027** (`manrisk`) — modul terpisah dari data legacy 2025–2026
**Berlaku lintas tahun:** contoh di panduan ini memakai 2027. Untuk tahun berikutnya,
bacalah “2027” sebagai tahun siklus yang sedang aktif.
**Prinsip QRMO slide 7:** *"Kuncinya: selalu mulai dari SASARAN."*
Risiko = **efek ketidakpastian terhadap sasaran**, jadi sasaran wajib ditetapkan dulu sebelum risiko diidentifikasi.

---

## RINGKASAN URUTAN

| # | Tahap | Menu | Output |
|---|-------|------|--------|
| 0 | Pengaturan | **Pengaturan** | Skala 5 level BPKP, Tahun Aktif & kunci periode benar |
| 0B | **Tahun Siklus & Salin Tahun** | **Salin Tahun** | Kerangka tahun baru siap; tahun lama tetap utuh |
| 1 | **Sasaran / Objektif** | **Objektif & RKAP** | Daftar sasaran 2027 + status rekonsiliasi |
| 1B | **Komunikasi & Konsultasi** | **Komunikasi** | Sesi 3 langkah, 4 pertanyaan, 5 hasil, tindak lanjut |
| 2 | Lingkup, Konteks, Kriteria | **Lingkup** | Dokumen lingkup berstatus **FINAL** |
| 3 | Identifikasi Risiko | **Risk Register** | Risiko terdaftar, terhubung ke sasaran, + **skor inherent** |
| 4 | Analisis Risiko | **Analisis** | Kontrol + **skor residual** + Risk Owner |
| 5 | Evaluasi Risiko | **Evaluasi** | Nilai evaluasi (Admin/Tim Satgas) + Keputusan: Accept/Monitor/Treat/Escalate |
| 6 | Perlakuan Risiko | **Perlakuan** | Rencana tindakan, PIC, jadwal, anggaran |
| 7 | Pemantauan & Peninjauan | **Monitoring** | Catatan triwulan + skor baru (L × D) |
| 8 | Pencatatan & Pelaporan | **Laporan** | Laporan FINAL + PDF |

> Semua angka level, warna, dan aksi otomatis dihitung dari tabel `mri_tingkat_risiko`
> (skala aktif 5 level BPKP: **Sangat Rendah 1–5, Rendah 6–11, Sedang 12–15,
> Tinggi 16–19, Sangat Tinggi 20–25**) — ubah lewat menu Pengaturan.

> **Verifikasi bukan tahap baru.** Sesuai materi CRMO, alur tetap 8 tahap. Verifikasi
> hanyalah gerbang persetujuan di dalam Tahap 3 dan Tahap 4: unit mengajukan lewat
> tombol **Ajukan Verifikasi**, lalu Administrator memeriksa lewat tombol **Verifikasi**
> pada halaman Register/Analisis. Karena itu tidak ada menu tersendiri di sidebar.

---

## TAHAP 0 — PENGATURAN (cek awal)

**Menu: Pengaturan**

- [ ] Skala level = 5 level BPKP (Sangat Rendah/Rendah/Sedang/Tinggi/Sangat Tinggi) dengan rentang sesuai kebijakan
- [ ] Risk appetite/tolerance per kategori sudah diisi (bila dipakai)
- [ ] **Tahun Aktif** sudah sesuai siklus yang sedang dikerjakan
- [ ] Kunci periode **terbuka** selama pengisian (kunci lagi setelah final)

---

## TAHAP 0B — TAHUN SIKLUS, TAHUN AKTIF & SALIN TAHUN

**Menu: Pengaturan dan Salin Tahun**

> **Tahun Aktif adalah tahun siklus, bukan tahun kalender.**
> Contoh: pada Desember 2026, Tahun Aktif = **2027**. Seluruh isian tahun 2027
> tetap tampil sepanjang 2027 meskipun kalender sudah berganti.

### Alur tahunan

| Waktu kalender | Tahun Aktif | Yang dikerjakan |
|---|---|---|
| Akhir 2026 | **2027** | Menyusun objektif/RKAP, lingkup, register risiko, analisa awal, dan komunikasi untuk 2027 |
| Sepanjang 2027 | **2027** | Evaluasi, perlakuan, monitoring, komunikasi, dan laporan TW1–TW4 |
| Akhir 2027 | 2027 → 2028 | Finalkan 2027, lalu **Salin Tahun 2027 → 2028** dan jadikan 2028 Tahun Aktif |
| 2028 | **2028** | Siklus 2028 berjalan; data 2027 tetap bisa dibuka lewat dropdown tahun |

### Apakah data tahun lama hilang?

**Tidak.** Data disimpan per tahun siklus. Mengubah Tahun Aktif hanya memindahkan
halaman yang dibuka default. Data tahun lain tetap tersimpan dan dapat dibuka
lewat dropdown **Tahun** di setiap halaman atau URL `?tahun=2027`.

### Cara menyiapkan tahun berikutnya

1. Pastikan kerangka tahun berjalan sudah final (lingkup, objektif, register, relasi).
2. Buka **Salin Tahun**, pilih tahun sumber dan tahun tujuan.
3. Tahun tujuan **harus kosong**; sistem menolak menimpa data yang sudah ada.
4. Tentukan opsi:
   - kosongkan target RKAP tahun baru (target lama menjadi baseline),
   - jadikan tahun tujuan sebagai Tahun Aktif,
   - kunci transaksi tahun sumber (opsional).
5. Klik **Salin**, lalu perbarui target RKAP tahun baru.

> **Tidak perlu “menutup tahun” lebih dulu.**
> Membuat data tahun baru cukup dengan **Salin Tahun** lalu mengubah **Tahun Aktif**.
> **Kunci Transaksi** hanya membuat tahun lama menjadi read-only; data tetap bisa
> dilihat, dicetak, dan dilaporkan.

### Yang disalin

- Lingkup penerapan
- Objektif/RKAP
- Risk register
- Relasi risiko → objektif dan risiko → proses
- Risk appetite
- Target checklist (tanggal digeser sesuai selisih tahun)

### Yang tidak disalin (tetap menjadi histori)

- Analisa risiko
- Evaluasi risiko
- Perlakuan risiko
- Monitoring
- Riwayat skor
- Komunikasi dan laporan

Semua itu harus diisi baru untuk tahun berikutnya. Data tahun lama tidak berubah.

### Kesalahan umum

| Gejala | Penyebab | Solusi |
|---|---|---|
| Data tahun lama seolah hilang | Tahun Aktif diarahkan ke tahun baru | Pilih tahun lama di dropdown **Tahun** atau buka `?tahun=2027` |
| Tahun baru kosong | Data tahun baru belum dibuat | Jalankan **Salin Tahun** dari tahun sebelumnya |
| Data tahun lama tidak bisa diubah | Kunci transaksi tahun tersebut aktif | Buka kunci di Pengaturan; kunci tidak menghapus data |
| Harus tutup tahun dulu? | Belum ada tombol “tutup tahun”; penutupan = finalisasi + kunci | Tidak perlu; Salin Tahun + ubah Tahun Aktif sudah cukup |
| Analisa/evaluasi ikut ke tahun baru? | Salin Tahun hanya menyalin kerangka siklus | Tidak; tahun baru harus dianalisa dan dievaluasi ulang |

---

## TAHAP 1 — SASARAN / OBJEKTIF (MULAI DARI SINI)

**Menu: Proses Man. Risiko → Obyektif/Sasaran**

Sasaran harus **SMART**: Specific, Measurable, Attainable, Relevant, Time-bound.

> **Kunci pengisian:** bila **Edit Objektif / Target RKAP** di menu
> **Pengaturan** berstatus terkunci, UPK hanya bisa membaca. Buka kuncinya
> agar UPK dapat menambah/mengubah objektif unitnya sendiri. Admin selalu
> dapat mengubah.
>
> **Filter unit:** akun UPK hanya melihat objektif milik unitnya sendiri.
> Pilihan **Unit / Bagian** pada form juga dibatasi ke unit tersebut, sehingga
> UPK tidak dapat membuat objektif untuk unit lain. Bila tabel masih kosong,
> artinya unit tersebut belum punya objektif — silakan tambah.

### 1a. Tambah sasaran
Klik **Tambah Objektif**, isi:

| Field | Contoh | Keterangan |
|---|---|---|
| Indikator | Penurunan NRW per zona sumur bor | Nama sasaran (wajib) |
| Baseline 2026 | 18,5 | Angka awal/realisasi tahun lalu |
| Nilai RKAP | 15 | **Target 2027** |
| Satuan | persen | Rp, %, m3, jam, dll |
| Sumber Nilai | Usulan User / RKAP 2027 | Asal angka |
| Unit / Bagian | UPK Bondowoso | Pemilik sasaran |
| Proses / Lingkup | Distribusi | Hubungkan ke konteks |

Klik **Simpan**.

### 1b. Rekonsiliasi sasaran
Rekonsiliasi = konfirmasi bahwa angka RKAP dan keterkaitan sasaran ↔ risiko sudah benar.
Di daftar objektif, Administrator membuka **Rekonsiliasi**, mengisi **Nilai Realisasi**,
lalu menetapkan status **BELUM → SELESAI**.

- **Hanya Administrator** yang melihat tombol **Rekonsiliasi**. UPK/PIC tidak.
- Selama **BELUM**, UPK/PIC masih dapat mengubah objektif unitnya (bila kunci periode terbuka).
- Setelah **SELESAI**, tombol **Ubah** hilang dan objektif terkunci bagi UPK/PIC.
  Koreksi hanya dapat dilakukan Administrator.

- [ ] Seluruh sasaran penting sudah terdaftar
- [ ] Status rekonsiliasi semua sasaran = **SELESAI**

> **Catatan data saat ini:** 28 sasaran terdaftar, **4 masih BELUM**
> (Laba Kotor, Penurunan NRW per zona sumur bor, Testing, Arus Kas).

---

## TAHAP 1B — KOMUNIKASI & KONSULTASI

**Menu: Komunikasi & Konsultasi** (Proses Man. Risiko)

Tahap 1 SNI ISO 31000:2018 (Klausa 6.2). Komunikasi & konsultasi bukan sekadar
rapat: tujuannya memperoleh informasi terbaik, menyamakan persepsi, dan
menghasilkan keputusan risiko yang jelas bersama pihak relevan. Satu dokumen
Lingkup dapat memiliki beberapa sesi (rapat, FGD, wawancara, sosialisasi).

### 1b.1 Catat identitas sesi

Klik **+ Tambah Sesi**, lalu isi:

| Field | Contoh |
|---|---|
| Tahun / Triwulan | `2027` / `TW1` |
| Tanggal | tanggal rapat / konsultasi |
| Metode | Rapat, FGD, Wawancara, Sosialisasi, Konsultasi Tertulis |
| Unit / Bagian | unit yang mengadakan sesi (boleh seluruh organisasi) |
| **Topik / Agenda** ★ | `Konsultasi sasaran penurunan NRW TW1 2027` |
| PIC / Fasilitator | nama pemimpin atau pencatat sesi |
| Dokumen Lingkup | tautkan bila sesi membahas lingkup tertentu (opsional) |
| Risiko yang Dibahas | tautkan bila sesi membahas satu risiko (opsional) |
| Foto Pendukung | dokumentasi rapat/kegiatan, boleh beberapa foto (JPG/PNG, maks. 4 MB per foto) |

Foto yang diunggah tersimpan di `assets/uploads/manrisk/komunikasi/` dan
tampil sebagai galeri pada halaman detail sesi. Hapus foto dengan mencentang
**Hapus foto** saat mengubah sesi. Tabel `mri_komunikasi_foto` dibuat oleh
migrasi `12_create_mri_komunikasi_foto.sql` (sudah termasuk di migrasi 11).

### 1b.2 Isi tiga langkah

1. **Dengarkan** — informasi, data, keluhan, atau pengalaman peserta.
2. **Selaraskan** — bagian yang disepakati dan yang masih berbeda persepsi.
3. **Uji & konfirmasi** — asumsi yang diklarifikasi, bukti, dan konfirmasi peserta.

### 1b.3 Jawab empat pertanyaan kunci

- Apa sasarannya?
- Apa risikonya?
- Kontrol apa yang sudah ada?
- Apa tindakan selanjutnya?

### 1b.4 Centang lima hasil yang benar-benar diperoleh

1. Pemahaman sasaran yang sama
2. Risiko dan prioritas teridentifikasi
3. Penyebab & dampak tervalidasi
4. Mitigasi dan kontrol disepakati
5. PIC & tindak lanjut jelas

### 1b.5 Tutup dengan tindak lanjut

Isi **Ringkasan Hasil Sesi**, **Tindak Lanjut**, **PIC**, **Target Selesai**, dan
**Status Tindak Lanjut**. Setelah catatan tuntas, ubah **Status Sesi** dari
`DRAFT` menjadi **`SELESAI`**.

- [ ] Setiap pihak relevan tercatat (Direksi, Risk Owner, unit teknis, Keuangan, SPI bila perlu)
- [ ] Tiga langkah, empat pertanyaan, dan lima hasil terisi
- [ ] Tindak lanjut punya PIC + target waktu

> **Dashboard:** tahap 1 menghitung sesi berstatus **SELESAI**. Data konsultasi
yang sebelumnya diisi di form Lingkup dipindahkan otomatis oleh migrasi
`11_create_mri_komunikasi.sql`; kolom konsultasi di Lingkup tetap ada sebagai
ringkasan dokumen.

---

## TAHAP 2 — LINGKUP, KONTEKS & KRITERIA

**Menu: Lingkup**

Dokumen ini merangkum **Klausa 6.3** ISO 31000 (apa yang dinilai, kondisinya, ukurannya).

Isian utama:

| Field | Isi |
|---|---|
| Nama Lingkup | Evaluasi Manajemen Risiko 2027 |
| Objek Evaluasi | proses/bisnis yang dinilai, mis. pengadaan → kontrak → distribusi |
| Batas Evaluasi | wilayah, unit, periode |
| Konteks Internal | SOP, SDM, gudang, anggaran, sistem |
| Konteks Eksternal | harga pasar, pemasok, regulasi, logistik |
| Kriteria Acuan | skala likelihood 1–5, consequence 1–5, L×C, appetite organisasi |
| Tanggal Konsultasi | tanggal rapat awal |
| Peserta | nama & jabatan yang terlibat |
| 4 Pertanyaan Kunci | **q_sasaran** (apa sasarannya?), **q_risiko** (apa risikonya?), **q_kontrol** (kontrol apa yang sudah ada?), **q_tindakan** (aksi selanjutnya?) |
| Hasil Konsultasi | kesimpulan bersama setelah 4 pertanyaan terjawab |

Terakhir: ubah **Status DRAFT → FINAL**.

> **Akses:** tombol **Tambah Lingkup** dan **Ubah** hanya tersedia untuk
> **Administrator**. UPK/PIC dapat membaca dokumen lingkup, tetapi tidak dapat
> menambah atau mengubahnya.

> **Catatan:** bagian Konsultasi pada form ini adalah **ringkasan dokumen**.
> Detail tiap sesi (tiga langkah, empat pertanyaan, lima hasil, tindak lanjut)
> dicatat di menu **Komunikasi & Konsultasi** agar tidak tercampur dengan
> konteks dan kriteria lingkup.

- [ ] Semua field terisi, hasil konsultasi ada
- [ ] Status = **FINAL**

> **Catatan data saat ini:** 1 dokumen lingkup, masih **DRAFT** dan hasil konsultasi masih kosong.

---

## TAHAP 3 — IDENTIFIKASI RISIKO (RISK REGISTER)

**Menu: Risk Register → Tambah**

Rumusan risiko harus menghubungkan: **SASARAN → PENYEBAB → PERISTIWA → AKIBAT**.

### 3a. Arti kode risiko — `IJT-SEG-NN`

| Bagian | Arti |
|---|---|
| `IJT` | **Ijen Tirta** — penanda organisasi, selalu tetap |
| `SEG` | Segmen/tema risiko (3–4 huruf) |
| `NN` | Nomor urut 2 digit di dalam segmen tersebut |

Contoh: `IJT-OPR-01` = risiko operasional nomor 1.
Nomor urut dihitung **per segmen**, jadi `IJT-OPR-02` dan `IJT-KEU-01` bisa berdampingan.

> **Segmen bukan turunan Kategori.** Pilih segmen sesuai tema isi risiko, bukan berdasarkan dropdown Kategori. Satu segmen bisa memuat beberapa kategori — misalnya `IJT-GOV-*` memuat kategori Strategic sekaligus Fraud, dan `IJT-KEU-*` memuat Credit sekaligus Finance.

| Segmen | Arti | Contoh isi risiko |
|---|---|---|
| `OPR` | Operasional | gangguan produksi/distribusi, NRW, kontinuitas layanan |
| `KEU` | Keuangan | piutang tak tertagih, likuiditas, penyalahgunaan anggaran |
| `GOV` | Governance / tata kelola | konflik kepentingan, fraud, kelemahan pengawasan |
| `HR` | SDM / Human Resources | kekurangan tenaga ahli, turnover, kompetensi |
| `IT` | Teknologi Informasi | gangguan sistem billing, keamanan data, server down |
| `K3` | Keselamatan & Kesehatan Kerja | kecelakaan kerja, paparan bahan kimia, APD |
| `EXT` | Eksternal | cuaca ekstrem, pemasok, kebijakan pemerintah |
| `PEL` | Pelanggan | keluhan, pengaduan, kepuasan layanan |
| `REG` | Regulasi / kepatuhan | perubahan aturan, sanksi, izin usaha |
| `AMDK` | Unit usaha AMDK | risiko khusus lini Air Minum Dalam Kemasan |

**Pengaruh kode ke proses selanjutnya:**

- Kode adalah **ID risiko** yang dipakai di analisis, evaluasi, perlakuan, monitoring, dan laporan/PDF.
- Kode **wajib unik** dan **tidak memengaruhi perhitungan skor/level** risiko.
- Daftar segmen di dropdown diambil dari kode yang sudah ada; mengetik segmen baru akan menambah pilihan baru secara permanen.

| Field | Contoh (UPK Bondowoso) |
|---|---|
| Kode Risiko | `IJT-UPB-01` (otomatis dari segmen + urut) |
| Tahun / TW Awal | 2027 / TW1 |
| Unit (UPK) | Bondowoso |
| Kategori | `OPE — Operational` (kode + nama; penjelasan & contoh muncul otomatis di bawah dropdown) |
| Tipe Risiko | Ancaman / Peluang |
| Status Kendali | C (Controlled) / UC (Uncontrolled) |
| Risiko (wajib) | "Gangguan perpipaan distribusi menyebabkan tekanan air turun sehingga kontinuitas layanan terganggu" |
| Peristiwa (wajib) | "Pipa bocor/pecah di jalur distribusi utama" |
| Penyebab (wajib) | "Pipa tua, tekanan tidak terkendali, inspeksi belum rutin" |
| Sasaran/KPI (wajib) | Pilih dari **dropdown Objektif RKAP** (mis. *Volume Air*) — teks terisi otomatis & masih bisa disunting; pilih *"tulis sendiri"* bila KPI belum ada di daftar |
| Sumber Risiko Tambahan | "Pemadaman listrik 3× dalam sebulan terakhir" (bukti/rujukan) |
| Indikator Emerging | Sinyal awal yang **belum** jadi risiko: "Rencana perubahan tarif", "Kemarau diprediksi lebih panjang" — kosongkan bila belum ada |
| Asumsi & Bias | "Genset diasumsikan selalu siap pakai" (asumsi) · "proyeksi pendapatan terlalu optimistis" (bias) |
| Kegiatan / Proses | "Produksi & distribusi air dari 25 sumur bor" (kosong = otomatis dari Sasaran/KPI) |
| Daftar Akibat | `Finansial\|Kerugian sampai Rp 500 juta` — satu akibat per baris |
| Proses | ☑ proses terkait |
| **Objektif** | ☑ **sasaran yang terpengaruh** (WAJIB dicentang — inilah kaitan risiko ↔ sasaran) |
| **Skor Inherent (wajib)** | Likelihood 1–5 × Dampak 1–5 → nilai & level terisi otomatis. Ini skor **sebelum kontrol**. |

Klik **Simpan**.

- [ ] Setiap risiko **menyentuh minimal 1 objektif** (centang di bagian Objektif)
- [ ] Rumusan memuat event + dampak terhadap sasaran (bukan sekadar "pompa rusak")
- [ ] **Skor inherent terisi** (Likelihood dan Dampak) — wajib saat menambah risiko

> **Residual tidak diisi di sini.** Skor residual baru ditetapkan pada **Tahap 4 — Analisis** setelah kontrol dievaluasi. Register hanya menampilkan skor **inherent**.

### Verifikasi identifikasi + inherent

Identifikasi risiko dan skor inherent harus **diajukan lalu diverifikasi Administrator**:

1. UPK/PIC unit mengisi identifikasi + inherent, menyimpan, lalu menekan
   **Ajukan Verifikasi** di halaman detail risiko (menu Register).
2. Status berubah menjadi **DIAJUKAN** dan data **terkunci** — unit tidak dapat
   mengubah identifikasi/inherent selama menunggu.
3. Administrator membuka **Verifikasi Analisa** → **Periksa**, lalu memilih
   **Setujui** atau **Tolak**.
   - **DISETUJUI**: identifikasi + inherent terkunci permanen untuk unit.
   - **DITOLAK**: wajib disertai catatan; unit memperbaiki lalu mengajukan ulang.
4. Bila nilai yang sudah disetujui perlu dikoreksi, Administrator memakai
   **Buka Verifikasi** (wajib alasan). Status menjadi **DITOLAK** dan unit dapat
   memperbaiki.
5. **Tarik Pengajuan:** unit dapat mengembalikan status `DIAJUKAN` → `DRAFT`
   selama Administrator belum memutuskan; jejak `ditarik_inherent_at/by` dicatat.

> Hanya **Administrator** yang boleh menyetujui/menolak. **Auditor/SPI** dapat
> membuka antrean dan memeriksa materi, tetapi tidak dapat memutuskan.
> Pengajuan verifikasi adalah hak unit; **Administrator tidak menekan Ajukan**,
> perannya memverifikasi.

- [ ] Identifikasi + inherent sudah **diajukan** dan **disetujui** Administrator
- [ ] Bila ditolak, catatan sudah diperbaiki dan diajukan ulang

---

## TAHAP 4 — ANALISIS RISIKO

**Menu: Analisis** → buka risiko → **Isi Skor**

| Bagian | Isi |
|---|---|
| **Inherent** (sebelum kontrol) | **Hanya baca** — berasal dari Risk Register dan sudah diverifikasi Administrator; koreksi dilakukan lewat menu Register setelah verifikasi dibuka |
| **Residual** (sesudah kontrol) | Likelihood × Consequence sesudah kontrol — **baru diisi di tahap ini** |
| Kontrol uraian | kontrol yang sudah berjalan |
| Desain pengendalian | **A** (ada) / **T** (tidak ada) |
| Efektivitas pengendalian | **TE** tidak efektif / **KE** kurang efektif / **E** efektif |
| **Risk Owner** | pihak yang **berwenang & akuntabel** atas risiko (Kepala UPK/Pimpinan unit), bukan sekadar pelaksana |
| Ringkasan | simpulan analisis |

- [ ] Skor **residual ≤ inherent** (kontrol menurunkan risiko)
- [ ] Risk Owner terisi (bukan kosong)

> **Catatan:** Risk Owner diisi di **Analisis**, ditampilkan di **Risk Register**.

### Verifikasi kontrol + residual

Setelah residual disimpan, ajukan verifikasinya:

1. UPK/PIC unit menekan **Ajukan Verifikasi** pada form/halaman Analisa.
2. Status menjadi **DIAJUKAN**; kontrol dan residual **terkunci** sementara.
3. Administrator memeriksa di **Verifikasi Analisa** → **Periksa** → **Setujui**
   atau **Tolak** (penolakan wajib catatan).
4. Residual baru dianggap final saat **DISETUJUI**. Evaluasi risiko
   (**Tahap 5**) hanya dapat dilakukan setelah status ini tercapai.
5. Bila residual diubah dari menu **Monitoring** (sinkronisasi skor baru),
   status residual otomatis kembali **DRAFT** dan harus diajukan/disetujui ulang.
6. **Tarik Pengajuan:** selama Administrator belum memutuskan, unit dapat
   mengembalikan `DIAJUKAN` → `DRAFT` untuk memperbaiki residual; jejak
   `ditarik_residual_at/by` dan `catatan_pengajuan_residual` dicatat.
   Administrator tidak menekan **Ajukan** — pengajuan tetap milik unit.

- [ ] Kontrol + residual sudah **diajukan** dan **disetujui** Administrator
- [ ] Status verifikasi residual = **DISETUJUI** sebelum mengisi Evaluasi

---

## TAHAP 5 — EVALUASI RISIKO

**Menu: Evaluasi** → klik **Evaluasi / Ubah** pada baris risiko

Evaluasi adalah membandingkan **residual** dengan **kriteria risiko** (level risiko dan
risk appetite/tolerance), lalu menetapkan keputusan: **Accept, Monitor, Treat, atau
Escalate** (materi CRMO/ISO 31000 Klausa 6.6).

**Evaluasi tidak membuat skor baru.** Skor yang dievaluasi adalah **skor residual** yang
sudah disetujui pada Tahap Analisa. Angka residual dibandingkan dengan ambang/band
(mis. `≤10` dapat diterima, `11–15` perlu monitoring/treatment, `>15` treatment prioritas).
**Administrator/Tim Satgas menetapkan keputusan**; **UPK/PIC hanya melihat**.

Di bagian atas form ditampilkan **ringkasan risiko** (kode, uraian risiko, unit, kategori,
tipe, tahun/TW awal, status kendali, status risiko, peristiwa, penyebab, dan sasaran/KPI)
supaya jelas risiko mana yang sedang dievaluasi — judul halaman hanya memuat kodenya.

**Prasyarat (gerbang Tahap 4):**

- Evaluasi baru **aktif setelah residual berstatus DISETUJUI** oleh Administrator.
- Bila residual masih **DRAFT/DIAJUKAN/DITOLAK**, tombol berubah menjadi
  **Menunggu verifikasi** (atau **Analisa** bila residual belum diisi).
- Bila kunci periode **Analisa Risiko** sedang ditutup, tombol berubah menjadi **Terkunci**.
- **UPK/PIC hanya melihat unitnya sendiri** dan tidak dapat mengubah nilai/keputusan;
  Administrator/role lintas unit melihat semua unit. Auditor/Keuangan/Publik dapat
  membuka form dalam **mode baca** (tanpa tombol Simpan).

Pengisian otomatis/guardrail:

1. **Skor residual** — ditampilkan **read-only** sebagai dasar evaluasi (bukan isian);
   angkanya berasal dari Analisa yang sudah disetujui
2. **Level & rekomendasi aksi (band)** dihitung dari **skor residual** pada skala aktif:
   - Rendah (1–10) → **Accept**
   - Sedang (11–15) → **Monitor**
   - Tinggi (16–25) → **Treat**
3. **Keputusan**: pilih sesuai rekomendasi, atau pilih lain → **wajib tulis Alasan**
   - Jika beda dari rekomendasi → otomatis ditandai **PERLU_REVIEW**
4. **Escalate wajib**: centang **Perlu Eskalasi** dan isi **Eskalasi ke** — tanpa itu
   evaluasi **tidak dapat disimpan** (divalidasi server)
5. TW & tanggal evaluasi → **Simpan**

### Arti keputusan

| Keputusan | Artinya | Kapan dipilih | Akibatnya di aplikasi |
|---|---|---|---|
| **Accept** | Risiko diterima apa adanya; sisa risiko masih dalam batas appetite. | Skor residual ≤ appetite kategori, dampak kecil, kontrol memadai. *Contoh: skor 6, appetite 10.* | Tidak wajib rencana perlakuan; cukup pemantauan rutin. |
| **Monitor** | Belum perlu ditangani sekarang, tetapi harus diawasi. | Masih dalam appetite namun mendekati batas, atau level menengah dengan kontrol berjalan. *Contoh: skor 12, appetite 15.* | Dicatat di Monitoring tiap triwulan; bila tren naik, ubah ke `Treat`. |
| **Treat** | Risiko wajib diturunkan dengan tindakan nyata (mitigasi). | Skor melebihi appetite kategori atau level Tinggi dan berdampak pada sasaran/KPI. *Contoh: skor 18, appetite 15.* | Wajib disusun di menu **Perlakuan** (strategi, PIC, jadwal, anggaran); terhitung "perlu ditindaklanjuti" di Laporan. |
| **Escalate** | Di luar kewenangan unit — keputusan diserahkan ke atasan. | Skor melewati batas eskalasi kategori, berdampak lintas unit/strategis, atau butuh keputusan Direksi/Komite. *Contoh: skor 22, batas 15.* | Wajib centang **Perlu Eskalasi** + isi **Eskalasi ke** agar tersimpan dan muncul di kartu "Risiko Perlu Eskalasi" dashboard; rencana perlakuan tetap disusun. |

**Band hanya saran otomatis** dari skor residual; keputusan boleh berbeda asalkan alasannya
jelas. **Alasan wajib diisi** — mis. *"Skor 18 melebihi appetite 15 dan menyangkut 25 sumur
bor."* Tidak ada kolom nilai evaluasi baru: yang ditetapkan hanyalah **keputusan**.

**Review override (Administrator/Auditor):**
Daftar evaluasi → filter **Status Review = Perlu Review** → klik **Review** → beri catatan →
**Tandai Ditinjau**. Hanya status **PERLU_REVIEW** yang dapat ditinjau; evaluasi yang sudah
**SESUAI** atau **DITINJAU** tidak dapat ditinjau ulang. Evaluasi yang sudah ditinjau
menampilkan catatan secara baca-saja.

- [ ] Keputusan evaluasi ditetapkan Administrator/Tim Satgas dari skor residual
- [ ] Band sudah sesuai skor residual
- [ ] Keputusan yang menyimpang dari band sudah ditinjau Admin/Auditor

> **Catatan data saat ini:** 22 evaluasi sudah terisi. Keputusan ditetapkan dari skor
> residual; **20 berstatus PERLU_REVIEW** menunggu tinjauan, 2 sudah SESUAI.

---

## TAHAP 6 — PERLAKUAN RISIKO

**Menu: Perlakuan → Tambah** (rute `manrisk/perlakuan/form/{id_register}`)

Rencana perlakuan hanya dapat disimpan setelah risiko **dievaluasi** (Tahap 5).
Form tidak lagi otomatis memilih `REDUCE`; pilih strategi yang sesuai dengan
sifat risiko dan keputusan evaluasi.

**Siapa yang mengisi?** Sesuai ISO 31000:2018 Klausa 6.7 dan materi CRMO,
**risk owner** (UPK/PIC unit) menyusun usulan perlakuan karena paling memahami
konteks risikonya, sedangkan **Administrator/Tim Satgas MR** memverifikasi agar
rencana selaras dengan appetite, kebijakan MR, dan RKAP. Verifikasi **bukan
tahap baru** — tetap bagian dari Tahap 6, bukan tahap ke-9.

| Field | Isi | Wajib |
|---|---|---|
| Strategi | **Avoid / Reduce / Share / Accept** | Ya |
| Alasan Strategi | kenapa strategi itu dipilih — jangan satu alasan untuk semua risiko | Ya |
| Uraian Tindakan | aksi konkret, mis. "preventive maintenance pipa + pemasangan pressure sensor" | Ya |
| Indikator Sukses | ukuran keberhasilan | Ya |
| Output / Hasil | hasil nyata setelah tindakan dijalankan (Formulir 4 BPKP) | Tidak |
| Target Residual | L × D setelah perlakuan; nilai dan level dihitung otomatis dari `mri_tingkat_risiko` | Tidak |
| Sumber Daya | SDM, alat, anggaran | Tidak |
| Anggaran Biaya | Rp. `25.000.000`, `25000000`, `25,000,000`, dan `1.234,56` diterima | Tidak |
| Jadwal | Mulai – Selesai; selesai tidak boleh mendahului mulai | Ya |
| PIC | pelaksana | Ya |
| **Status Laksana** | **BELUM → DALAM_PROSES → SELESAI**; dapat diperbarui dari Monitoring | Ya |

**Alur verifikasi rencana:**

`DRAFT` → diajukan unit → `DIAJUKAN` → Administrator memutuskan → `DISETUJUI` / `DITOLAK`.

- Hanya **Administrator/Tim Satgas** yang menyetujui atau menolak.
- Penolakan wajib disertai catatan; catatan tampil di form unit.
- Perubahan atas rencana yang sudah diajukan/disetujui mengembalikan status ke **DRAFT** dan harus diverifikasi ulang.
- Rencana `DIAJUKAN` tidak dapat diubah sampai Administrator memutuskan atau unit menarik pengajuan.
- **Tarik Pengajuan:** unit dapat mengembalikan `DIAJUKAN` → `DRAFT` selama Administrator belum memutuskan; jejak `ditarik_at/ditarik_by` dicatat.
- **ACCEPT tidak tersedia** bila keputusan evaluasi `Treat`/`Escalate`; pilih AVOID, REDUCE, atau SHARE.
- UPK/PIC hanya mengubah unitnya sendiri; Auditor/SPI, Keuangan, dan Publik hanya membaca.
- Saat periode **Penanganan Risiko** dikunci, form tampil baca-saja (bukan dialihkan).

**Pengajuan oleh unit dan bantuan Administrator:**

- Langkah normal: **unit menyimpan DRAFT → unit menekan Ajukan Verifikasi** (dari form atau daftar) → Administrator memutuskan. Dua langkah ini sengaja dipertahankan sebagai pengakuan *risk owner*.
- Administrator **boleh membantu mengisi/menyimpan DRAFT** bila UPK/PIC kesulitan; DRAFT tersebut ditandai **“Disiapkan Administrator”** agar unit meninjau sebelum mengajukan.
- **Jalur darurat:** Administrator dapat **mengajukan atas nama unit**, tetapi **wajib menulis catatan alasan**; kolom `diajukan_by` dan `catatan_pengajuan` mencatatnya untuk audit.
- Tombol **Ajukan** tidak ditampilkan untuk Administrator pada alur normal; Administrator bertindak sebagai pemutus.

**Tampilan daftar:**

- Risiko yang sudah dievaluasi tetapi belum punya rencana tetap muncul sebagai
  baris **“Belum ada rencana”** di dalam tabel — bukan lagi panel terpisah di
  luar tabel, agar tetap ringkas walau jumlahnya banyak.
- Gunakan filter **Verifikasi → Belum ada rencana** untuk menampilkan hanya
  baris tersebut. Baris `Treat`/`Escalate` diberi tanda **wajib dibuat**.
- Administrator membuka antrean lewat tombol **Antrean Verifikasi** di halaman
  Perlakuan (bukan menu sidebar). Saat filter aktif, tersedia tombol
  **Kembali ke Perlakuan** untuk kembali ke daftar penuh.
- Di daftar, aksi Administrator mengikuti status: **DRAFT → “Menunggu pengajuan unit”**,
  **DIAJUKAN → tombol Verifikasi + Setujui**, **DISETUJUI → Buka**. Rencana `DRAFT`
  tidak dapat disetujui sebelum unit mengajukan.

- [ ] Setiap risiko berkeputusan Treat/Escalate punya rencana perlakuan
- [ ] Strategi dipilih sesuai sifat risiko, bukan otomatis REDUCE
- [ ] Rencana lengkap: alasan, uraian, indikator, PIC, dan jadwal
- [ ] Rencana sudah **DISETUJUI** Administrator
- [ ] Status laksana diperbarui berkala (bukan selamanya BELUM)

> **Catatan data saat ini (2027):** 21 rencana perlakuan, seluruhnya **DISETUJUI**.
> Strategi: 18 REDUCE, 2 SHARE (`IJT-OPR-05`, `IJT-K3-01`), 1 ACCEPT (`IJT-PEL-02`).
> Status pelaksanaan masih **BELUM** dan diperbarui lewat Monitoring.

---

## TAHAP 6B — RISK ASSESSMENT (REKAP HALAMAN 37 CRMO)

**Menu: Proses Man. Risiko → Risk Assessment**

Halaman **hanya-baca** yang menggabungkan empat tahap dalam satu tabel,
mengikuti contoh *Risk Assessment (Identifikasi, Analisis, dan Evaluasi Risiko)*
CRMO Perpamsi halaman 37. Tidak ada input baru di sini.

Kolom yang ditampilkan: No, No. ID Risiko, Sasaran/KPI, Risiko, Sumber,
Penyebab, Dampak, Rencana Pengendalian & Penanganan, Deskripsi Biaya Mitigasi,
PIC, K, D, Nilai, Tingkat Risiko, dan Keputusan.

- Filter: **Unit** (untuk Admin/role lintas unit), **Tingkat**, **Tahun**, dan **Cari**.
- Tombol: **Cetak / PDF** (berkas PDF Dompdf, A4 landscape) dan **Ekspor Excel (CSV)**.
- Akun UPK hanya melihat risiko unitnya sendiri.
- Bila ada kolom kosong, lengkapi di menu tahapannya (Register/Analisis/
  Evaluasi/Perlakuan), bukan di halaman ini.

> **Catatan:** contoh tabel lengkap dari materi CRMO juga ditampilkan di
> **Panduan Pengisian → Contoh Risk Assessment (hal. 37)**.

---

## TAHAP 7 — PEMANTAUAN & PENINJAUAN

### 7a. Monitoring (tiap triwulan)
**Menu: Monitoring → Tambah**

| Field | Isi |
|---|---|
| Tahun / TW | 2027 / TW1–TW4 |
| Tanggal Review | akhir triwulan |
| Status Tindakan | status pelaksanaan perlakuan |
| Hasil Monitoring | apa yang terjadi & apakah kontrol berjalan |
| Kontrol Masih Efektif | YA / TIDAK / SEBAGIAN |
| Skor Lama | **otomatis & terkunci**: skor catatan monitoring terakhir (tidak bisa diubah) |
| Skor Baru | diisi **L × D** (1–5) di form Monitoring; hasilnya otomatis (mis. `2 × 3 = 6`) |
| Arah Perubahan | **otomatis** dihitung: Naik / Turun / Tetap |
| Sebab Perubahan | alasan skor berubah (bila ada) |
| ☑ Perbarui Analisa | centang agar residual Analisa ikut menjadi Skor Baru (otomatis aktif bila skor berbeda) |
| ☑ Perlu Reassess | centang bila perlu penilaian ulang |

> Skor Baru boleh diubah langsung di Monitoring lewat **L × D**. Centang
> **Perbarui Analisa juga** (otomatis aktif bila skor berbeda) agar residual
> resmi di Analisa ikut berubah — tidak perlu input dua kali. Keputusan
> **Evaluasi** tidak diubah otomatis; bila level berubah, tinjau Evaluasi.

> KRI (Key Risk Indicator) **tidak dipakai** pada alur ini. Sesuai materi CRMO
> Perpamsi, setelah **Monitoring (tahap 7)** langsung **Pelaporan (tahap 8)**.
> Indikator pemantauan cukup dicatat pada kolom catatan/skor Monitoring.

- [ ] Monitoring TW berjalan untuk semua risiko AKTIF
- [ ] Skor Baru diisi **L × D**; centang **Perbarui Analisa** bila residual berubah

> **Catatan data saat ini:** monitoring TW1 21/21 sudah terisi.

---

## TAHAP 8 — PENCATATAN & PELAPORAN

**Menu: Laporan** — 4 jenis: Operasional, Manajemen, Dewan Pengawas, Tahunan.

### Langkah cetak laporan:

1. Di halaman **Laporan**, pilih Tahun, Triwulan, Jenis, dan Unit (atau *seluruh organisasi*)
2. Klik **Susun Laporan Otomatis** — seluruh bagian langsung terisi dari data
   Register, Analisis, Evaluasi, Perlakuan, dan Monitoring:
   ringkasan eksekutif, latar belakang, tujuan, ruang lingkup,
   rekap inherent/residual, peta risiko prioritas, rekap peluang,
   evaluasi & tindak lanjut, kesimpulan, rencana tindak lanjut, sumber catatan
3. Tinjau dan ubah bagian yang butuh penilaian manusia
   (mis. **Kesimpulan**, **Rencana Tindak Lanjut**)
4. **Simpan** — klik berulang pada *Susun Laporan Otomatis* memperbarui draf yang sama
5. **Sahkan** (status DRAFT → FINAL, tercatat siapa & kapan)
6. Klik **PDF** untuk cetak/unduh

> Laporan **FINAL** tidak ditimpa oleh *Susun Laporan Otomatis*. Ubah statusnya
> menjadi DRAFT terlebih dahulu bila ingin menyusun ulang.
> Tombol **Isi dari Data** hanya mengisi bagian yang masih kosong, sehingga
> teks yang sudah Anda tulis tidak hilang.

> Laporan unit (pilih UPK) dan konsolidasi (seluruh organisasi) bisa berdampingan.

---

## CHECKLIST AKHIR (sebelum laporan dianggap sah)

- [ ] **Objektif**: semua sasaran rekonsiliasi **SELESAI**
- [ ] **Komunikasi**: minimal satu sesi **SELESAI**, 4 pertanyaan terjawab, tindak lanjut punya PIC
- [ ] **Lingkup**: status **FINAL**, hasil konsultasi terisi
- [ ] **Register**: setiap risiko terhubung ke minimal 1 objektif
- [ ] **Analisis**: skor residual terisi, Risk Owner ada (inherent sudah diisi di Register)
- [ ] **Evaluasi**: nilai ditetapkan Admin/Tim Satgas (default residual); override sudah ditinjau Admin/Auditor
- [ ] **Perlakuan**: status tidak masih semua BELUM
- [ ] **Monitoring**: catatan triwulan terisi, skor baru (L × D) tercatat
- [ ] **Laporan**: Susun Laporan Otomatis → tinjau → Sahkan → PDF

Progres 8 tahap dapat dipantau real-time di **Dashboard** (kartu `x/y` + persen per tahap).

---

## MASALAH UMUM

| Gejala | Penyebab | Solusi |
|---|---|---|
| Tahap 1 di dashboard "Belum" | Belum ada sesi komunikasi berstatus SELESAI | Catat sesi di menu **Komunikasi & Konsultasi** |
| Tahap 2 di dashboard "Belum" | Lingkup masih DRAFT | Lengkapi & FINALkan Lingkup |
| Level risiko berubah sendiri | Level dihitung ulang dari skala | Cek skala di Pengaturan |
| Evaluasi masuk "Perlu Review" | Keputusan beda dari band (skor residual) | Ditinjau Admin/Auditor lewat menu Evaluasi |
| "Isi dari Data" tidak mengubah teks | Field sudah terisi | Hapus dulu teks lama, baru klik lagi |
| Laporan unit bentrok | unique key lama | Sudah diperbaiki (`id_upk` ikut kunci) |
| Data tahun lama seolah hilang | Tahun Aktif diarahkan ke tahun baru | Pilih tahun lama di dropdown **Tahun** atau buka `?tahun=2027` |
| Tahun baru kosong | Data tahun baru belum dibuat | Jalankan **Salin Tahun** dari tahun sebelumnya |
| Data tahun lama tidak bisa diubah | Kunci transaksi tahun tersebut aktif | Buka kunci di Pengaturan; kunci tidak menghapus data |
| Apakah harus menutup tahun dulu? | Penutupan = finalisasi + kunci, bukan syarat | Tidak perlu; Salin Tahun + ubah Tahun Aktif sudah cukup |
| Analisa/evaluasi ikut ke tahun baru? | Salin Tahun hanya menyalin kerangka | Tidak; tahun baru harus diisi ulang |
| Data 2025–2026 tidak ada di sini | Modul legacy terpisah | Buka menu **Risiko** (legacy) |

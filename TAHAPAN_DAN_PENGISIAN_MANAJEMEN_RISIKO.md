# TAHAPAN DAN PENGISIAN MANAJEMEN RISIKO

## Perumdam Ijen Tirta — Berbasis SNI ISO 31000:2018

| Keterangan | Isi |
|---|---|
| Versi | 1.0 |
| Tanggal | 6 November 2026 |
| Jenis dokumen | Materi penjelasan tahapan dan pengisian manajemen risiko |
| Acuan | SNI ISO 31000:2018, QRMO Perpamsi Jatim 28 September 2026, Ringkasan MR Perumdam Ijen Tirta, Panduan MR Perumdam Ijen Tirta |
| Catatan | Dokumen ini bukan rencana perubahan kode. Isinya menjelaskan urutan, peran, dan cara pengisian |

---

## Ringkasan Inti

Ada dua hal yang sering tercampur:

1. **Siklus tahunan**: kapan RKAP dibuat, kapan risiko dinilai, kapan monitoring, kapan laporan.
2. **Pembagian peran**: siapa yang memiliki risiko, siapa yang memfasilitasi, siapa yang mengawasi.

Kunci pertama: **risiko selalu diukur terhadap sasaran**. Karena itu bukan “MR dulu” atau “RKAP dulu”, tetapi:

> **Sasaran/RKAP draft → penilaian risiko → hasil perlakuan masuk RKAP → RKAP final → pelaksanaan dan monitoring → laporan → siklus berikutnya.**

RKAP tanpa MR membuat target tidak mempertimbangkan penghambat. MR setelah RKAP final membuat rencana mitigasi tidak punya anggaran. Yang benar: keduanya dikerjakan **berdampingan**, dengan RKAP draft sebagai titik awal.

---

## 1. Urutan dan Tahapan: RKAP vs Manajemen Risiko

### 1.1 Empat hal yang harus selesai sebelum risiko dinilai

| Urutan | Yang disiapkan | Hasil |
|---|---|---|
| 1 | **Sasaran perusahaan dan RKAP draft** | Target laba, pendapatan, SR baru, NRW, investasi, KPI unit |
| 2 | **Konteks dan kriteria risiko** | Skala L 1–5, D 1–5, matriks, appetite/tolerance, kategori risiko |
| 3 | **Risk owner dan tim** | Siapa pemilik risiko per area, siapa fasilitator, siapa pengawas |
| 4 | **Komunikasi dan konsultasi** | Pemahaman yang sama antara Direksi, unit, dan SPI |

Tanpa nomor 1, risiko tidak punya arah. Tanpa nomor 2, penilaian tidak konsisten. Tanpa nomor 3, tidak ada yang bertanggung jawab.

### 1.2 Delapan tahap proses ISO 31000 yang dipakai aplikasi

| Tahap | Nama | Isi pokok | Menu aplikasi |
|---|---|---|---|
| 1 | Komunikasi dan konsultasi | Dengarkan, selaraskan, uji dan konfirmasi; empat pertanyaan kunci; lima hasil | `manrisk/komunikasi` |
| 2 | Lingkup, konteks, dan kriteria | Objek, batas, konteks internal/eksternal, kriteria acuan | `manrisk/lingkup` |
| 3 | Identifikasi risiko | Penyebab → peristiwa risiko → akibat → sasaran terdampak | `manrisk/register` |
| 4 | Analisis risiko | Inherent L×D → kontrol yang ada → residual L×D | `manrisk/analisa` |
| 5 | Evaluasi risiko | Bandingkan residual dengan appetite; nilai ditetapkan Admin/Tim Satgas; Accept/Monitor/Treat/Escalate | `manrisk/evaluasi` |
| 6 | Perlakuan risiko | AVOID/REDUCE/SHARE/ACCEPT, PIC, jadwal, biaya, indikator | `manrisk/perlakuan` |
| 7 | Pemantauan dan peninjauan | Perubahan skor, efektivitas kontrol, reassess, KRI | `manrisk/monitoring` |
| 8 | Pencatatan dan pelaporan | Laporan operasional, manajemen, Dewan Pengawas, tahunan | `manrisk/laporan` |

Aplikasi menambahkan **Tahap 0 — Pengaturan dan Sasaran**: skala, appetite, kunci periode, dan objektif/RKAP. Ini bukan tahap ISO, tetapi prasyarat agar delapan tahap berjalan.

### 1.3 Kalender praktis untuk menyiapkan tahun depan

Contoh untuk menyiapkan **2028** yang dikerjakan pada 2027:

| Waktu | Aktivitas | Penanggung jawab |
|---|---|---|
| Jan–Feb 2027 | Laporan tahunan 2026, evaluasi efektivitas MR, update kebijakan/appetite | SPI + Unit MR + Direksi |
| Mar–Jun 2027 | Monitoring TW1–TW2, update register bila kondisi berubah | Risk Owner + Satgas |
| Jul–Agu 2027 | Evaluasi target 2028, penyusunan RKAP/RLB draft, petakan risk owner | Perencanaan + Direksi |
| Sep 2027 | Komunikasi dan konsultasi, lingkup/konteks, workshop identifikasi risiko 2028 | Satgas + seluruh Risk Owner |
| Okt 2027 | Analisis inherent–kontrol–residual, evaluasi, opsi perlakuan dan biaya | Risk Owner + Satgas |
| Nov 2027 | Perlakuan dan kebutuhan anggaran masuk RKAP 2028; review Direksi/Komite | Satgas + Direksi |
| Des 2027 | RKAP dan risk register 2028 disahkan, sosialisasi, kunci input dibuka | Direksi |
| Jan–Des 2028 | Pelaksanaan, monitoring triwulanan, review, pelaporan | Risk Owner + Satgas + SPI |
| Jan–Feb 2029 | Laporan tahunan 2028 dan assurance SPI | SPI + Direksi |

Jadi jawabannya: **RKAP draft lebih dulu sebagai sumber sasaran, tetapi proses MR berjalan paralel dan hasilnya kembali menjadi input RKAP sebelum RKAP disahkan.** Register 2027 yang sekarang sudah ada di aplikasi (22 risiko) adalah contoh praktik yang benar: disiapkan pada 2026 untuk tahun 2027.

---

## 2. Siapa yang Mencatat atau Input Risk Register?

### 2.1 Jawaban governance

Berdasarkan **Model 3 Lini**:

| Lini | Peran | Tugas utama |
|---|---|---|
| **Lini 1** | **Risk Owner / unit kerja** | Identifikasi, menilai, mengendalikan, memantau risiko |
| **Lini 2** | **Unit MR / Komite Risiko / Satgas** | Metodologi, fasilitasi, konsolidasi, monitoring, pelaporan |
| **Lini 3** | **SPI / Audit Internal** | Assurance independen, uji efektivitas, evaluasi tahunan |

**Yang mencatat risk register adalah Lini 1 (Risk Owner/unit), difasilitasi Lini 2.** SPI **tidak** menjadi pencatat, karena akan kehilangan independensi saat mengaudit.

### 2.2 Apa yang terjadi di aplikasi

| Akun/role | Bisa input register? | Cakupan |
|---|---|---|
| **UPK** (15 akun UPK) | Ya | Hanya unitnya sendiri |
| **Umum, Langgan, Perencanaan, Pemeliharaan** | Ya | Hanya unitnya sendiri |
| **Administrator, Keuangan, Publik, Auditor** | Ya | Semua unit |
| **SPI** (akun `spi`, role `Publik`) | Ya, secara teknis | Semua unit, tetapi **tidak bisa** melakukan review evaluasi |

Catatan penting:

- Di aplikasi, **risk owner belum dipilih di form Register**. Form Register berisi kode, tahun, unit, kategori, tipe Ancaman/Peluang, rumusan risiko, peristiwa, penyebab, sasaran/KPI, akibat, proses, objektif, status kendali, dan status risiko.
- **Risk Owner dipilih di form Analisa** (`id_risk_owner`), saat risiko sudah dianalisis. Ini logis karena yang menilai dan memiliki risiko sering baru jelas setelah kontrolnya dipetakan.
- Penulisan register dikunci oleh kunci periode **“Input Risiko”** di menu Pengaturan. Jika dikunci, UPK hanya bisa membaca.
- Praktik yang disarankan: **operator unit/UPK yang menginput**, **Satgas/Unit MR yang mendampingi dan memeriksa konsistensi**, **Risk Owner yang menandatangani atau menyetujui isi**, **SPI hanya mengaudit sampel**.

---

## 3. Inherent dan Residual: Bersamaan atau Terpisah?

### 3.1 Secara metode: terpisah secara logika

Urutannya wajib:

1. **Inherent** = L × D **sebelum** memperhitungkan kontrol.
2. **Evaluasi kontrol** = kontrol apa yang sudah ada, apakah benar-benar berjalan dan efektif.
3. **Residual** = L × D **setelah** kontrol dinilai.
4. Bandingkan residual dengan appetite/tolerance.

Jangan mengisi residual lebih dulu, karena angka residual harus punya dasar: kontrol apa yang menurunkannya.

### 3.2 Di aplikasi: satu layar, dua pasang angka

Form **Analisa** menampilkan sekaligus:

- Likelihood dan dampak **inherent**.
- Uraian kontrol dan status kontrol (Ada/Tidak).
- Likelihood dan dampak **residual**.
- Risk Owner.
- Ringkasan analisis.

Tetapi maknanya tetap berurutan: **inherent dulu → kontrol → residual**. Aplikasi mewajibkan keempat angka L/D terisi dalam satu kali simpan. Aplikasi **tidak memblokir** residual yang lebih tinggi dari inherent, tetapi halaman **Checklist dan Target** akan menandai butir “Residual tidak lebih tinggi dari inherent” sebagai belum terpenuhi. Jadi ada kontrol kualitas, bukan pemblokiran.

### 3.3 Siapa yang mengisi residual?

| Pihak | Peran ideal |
|---|---|
| **Risk Owner / unit kerja** | Mengisi inherent, mengusulkan kontrol, mengisi residual berdasarkan bukti |
| **Satgas / Unit MR (Lini 2)** | Memfasilitasi metodologi, menantang asumsi, memeriksa konsistensi antarunit; boleh membantu input, tetapi **bukan pemilik angka** |
| **SPI (Lini 3)** | Menguji apakah proses penilaian wajar dan bukti kontrol memadai; **tidak menetapkan residual** |
| **Direksi** | Menyetujui risiko tinggi/eskalasi dan alokasi sumber daya |

Jadi jawabannya: **residual diisi oleh Risk Owner/unit, difasilitasi Satgas. SPI tidak mengisi residual; SPI menguji.** Kalau Satgas yang menginput di aplikasi, Risk Owner tetap harus memverifikasi dan menyetujui hasilnya.

---

## 4. Monitoring dan Nilai Akhir Tinjauan: Satgas atau SPI?

### 4.1 Monitoring triwulanan

Yang dilakukan:

- Mencatat kondisi aktual, hasil monitoring, efektivitas kontrol.
- Menilai L × D baru.
- Menjelaskan sebab perubahan (naik/turun/tetap).
- Menandai apakah perlu **reassess** dan tanggal review.

| Pihak | Tugas |
|---|---|
| **Risk Owner/unit** | Mengisi monitoring triwulanan, memberi bukti kondisi aktual |
| **Satgas/Unit MR** | Mengonsolidasi, memeriksa kelengkapan, menyusun rekap triwulan |
| **SPI** | Menguji sampel, menilai apakah monitoring benar-benar berjalan, memberi assurance |
| **Direksi** | Membahas hasil monitoring dan mengambil keputusan |

Di aplikasi, form **Monitoring** dapat menyinkronkan skor baru menjadi **residual resmi** di menu Analisa, tetapi hanya jika kunci “Analisa Risiko” sedang terbuka. Jadi nilai akhir setelah monitoring tetap tercatat sebagai residual baru, dengan jejak perubahan.

### 4.2 “Nilai akhir tinjauan” dan review evaluasi

Di aplikasi ada dua hal berbeda:

1. **Review evaluasi/override band** — tombol “Ditinjau” pada menu Evaluasi. Ini **hanya bisa dilakukan Administrator dan Auditor** (`bolehReview()`).
2. **Pengesahan laporan FINAL** — dilakukan di menu Laporan. Aplikasi membatasi lewat kunci “Laporan Manajemen Risiko”, tetapi **tidak membatasi role tertentu**; secara governance harus dibatasi ke pejabat berwenang.

Konsekuensi untuk SPI:

- Akun `spi` saat ini berrole **Publik**. Ia bisa melihat dan menginput semua unit, tetapi **tidak bisa** menekan “Ditinjau” karena syaratnya Administrator/Auditor.
- Jika SPI ditugaskan sebagai peninjau akhir, **ubah role akun SPI menjadi Auditor** atau tambahkan aturan khusus. Tanpa itu, SPI hanya bisa melihat, tidak bisa memberi status review.
- Yang menandatangani laporan akhir tetap **Direksi/pejabat berwenang**, bukan SPI. SPI memberi **opini/assurance**, bukan pengesahan.

Jadi ringkasnya:

| Aktivitas | Pelaksana | Penanggung jawab akhir |
|---|---|---|
| Input monitoring triwulan | Risk Owner/unit | Risk Owner |
| Konsolidasi dan challenge | Satgas/Unit MR | Kepala Unit MR |
| Review override/evaluasi | Administrator/Auditor (di aplikasi) | Direksi |
| Assurance dan evaluasi efektivitas MR | SPI | Direksi/Dewan Pengawas |
| Pengesahan laporan | Pejabat berwenang | Direksi |

---

## 5. Tahapan Lengkap agar MR Berjalan di Perumdam

Berikut versi operasional, bukan hanya teoritis.

### Tahap 0 — Fondasi tata kelola

Dilakukan sekali di awal, ditinjau setiap tahun.

- Direksi menetapkan kebijakan MR, risk appetite, dan struktur 3 lini.
- Tetapkan Unit MR/Satgas, Komite Risiko, dan Risk Owner per area.
- Tetapkan skala L 1–5, D 1–5, matriks, kategori risiko, dan mekanisme eskalasi.
- Tetapkan periode pengisian dan kunci periode.
- Sosialisasi ke seluruh unit.

**Output:** kebijakan MR, SK tim, kriteria risiko, daftar risk owner.

### Tahap 1 — Sasaran dan RKAP draft

- Susun target perusahaan dan KPI unit: laba, pendapatan, SR, NRW, investasi, layanan.
- Petakan program kerja dan anggaran.
- Tentukan area risiko yang melekat pada setiap sasaran.

**Output:** RKAP draft dan daftar sasaran/KPI per unit.

### Tahap 2 — Komunikasi dan konsultasi

- Workshop atau tanya jawab dengan Risk Owner dan pihak terkait.
- Empat pertanyaan kunci: sasaran apa, risikonya apa, kontrol apa yang ada, tindakan selanjutnya apa.
- Catat hasil dan tindak lanjut dengan PIC serta tenggat.

**Output:** catatan komunikasi, kesepakatan awal risiko.

### Tahap 3 — Lingkup, konteks, dan kriteria

- Tentukan objek penilaian: per unit, proses, atau proyek.
- Petakan konteks internal (SOP, SDM, anggaran, sistem) dan eksternal (pemasok, regulasi, cuaca, pasar).
- Tegaskan kriteria acuan yang dipakai.

**Output:** dokumen lingkup berstatus FINAL.

### Tahap 4 — Identifikasi risiko

- Setiap unit mengisi risk register: penyebab → peristiwa → akibat → sasaran terdampak.
- Gunakan kategori yang tepat: Strategic, Operational, Finance, Liquidity, Credit, Market, Legal, Regulatory, Reputation, Technology, Fraud, Personnel, Event.
- Hindari menulis “masalah”, misalnya “pompa rusak”. Tulis risiko, misalnya “kegagalan pompa dapat menurunkan kontinuitas pelayanan”.

**Output:** risk register draft per unit.

### Tahap 5 — Analisis risiko

- Isi inherent L × D.
- Uraikan kontrol yang sudah ada dan uji efektivitasnya.
- Isi residual L × D.
- Tetapkan Risk Owner.
- Verifikasi: unit **mengajukan** inherent lalu residual; Administrator menyetujui/menolak. Unit dapat **menarik pengajuan** selama belum diputuskan.

**Output:** nilai inherent, kontrol, residual, risk owner.

### Tahap 6 — Evaluasi risiko

- **Skor yang dievaluasi adalah residual** yang sudah disetujui; evaluasi tidak membuat
  skor baru. Administrator/Tim Satgas menetapkan keputusan; UPK/PIC hanya melihat.
- Bandingkan skor residual dengan appetite/tolerance.
- Tetapkan keputusan: **Accept, Monitor, Treat, Escalate**.
- Level dan rekomendasi band (Accept/Monitor/Treat) dihitung dari **skor residual**.
- Evaluasi baru aktif setelah residual **DISETUJUI** Administrator (gerbang Tahap 5).
- Jika keputusan berbeda dari rekomendasi band, beri alasan dan tandai **Perlu Review**;
  peninjauan override dilakukan **Administrator/Auditor**.
- Keputusan **Escalate wajib** mencentang **Perlu Eskalasi** dan mengisi **Eskalasi ke**
  (tidak dapat disimpan bila kosong).

**Output:** keputusan evaluasi per risiko (dibandingkan dari skor residual).

### Tahap 7 - Perlakuan risiko

- Pilih AVOID, REDUCE, SHARE, atau ACCEPT sesuai sifat risiko; **form tidak otomatis memilih REDUCE**.
- ACCEPT tidak tersedia bila keputusan evaluasi **Treat/Escalate**.
- Tetapkan alasan strategi, uraian tindakan, indikator keberhasilan, PIC, jadwal, dan biaya (anggaran opsional).
- Rencana hanya dapat disimpan setelah risiko **dievaluasi**; data wajib lengkap sebelum diajukan.
- Alur verifikasi: **DRAFT -> DIAJUKAN -> DISETUJUI/DITOLAK**. Hanya **Administrator/Tim Satgas** yang memutuskan; penolakan wajib catatan.
- Pengajuan verifikasi adalah hak unit (risk owner). Administrator boleh membantu mengisi DRAFT dan, dalam kondisi darurat, mengajukan **atas nama unit** dengan catatan alasan wajib.
- UPK/PIC dapat **menarik pengajuan** (DIAJUKAN -> DRAFT) selama Administrator belum memutuskan.
- UPK/PIC hanya mengubah unitnya sendiri; Auditor/SPI, Keuangan, dan Publik hanya membaca.
- Perubahan atas rencana yang sudah diajukan/disetujui kembali ke DRAFT dan harus diverifikasi ulang.
- Masukkan kebutuhan anggaran ke RKAP.
- Risiko tinggi menjadi prioritas Direksi.

**Output:** rencana perlakuan yang lengkap dan sudah disetujui, serta kebutuhan anggaran.

### Tahap 8 — Pengesahan RKAP dan register

- Direksi membahas hasil MR dan RKAP bersama.
- RKAP disahkan; risk register tahun berjalan ditetapkan.
- Sosialisasi ke unit; kunci input dibuka sesuai jadwal.

**Output:** RKAP sah dan risk register sah.

### Tahap 9 — Pelaksanaan dan monitoring triwulanan

- Unit melaksanakan perlakuan dan mengisi monitoring TW1–TW4.
- Catat skor baru, efektivitas kontrol, sebab perubahan, dan kebutuhan reassess.
- Satgas mengonsolidasi; SPI menguji sampel.
- Jika skor berubah signifikan, evaluasi dan perlakuan diperbarui.

**Output:** catatan monitoring, update register, rekap triwulan.

### Tahap 10 — Review dan reassessment

- Review dilakukan saat ada perubahan signifikan: skor naik, insiden, perubahan regulasi, perubahan anggaran, atau hasil monitoring menunjukkan kontrol tidak efektif.
- Tentukan apakah risiko tetap, turun, atau perlu eskalasi.

**Output:** register dan rencana perlakuan yang diperbarui.

### Tahap 11 — Pelaporan

| Laporan | Frekuensi | Penerima |
|---|---|---|
| Operasional | Bulanan/triwulan | Unit dan Satgas |
| Manajemen | Triwulan | Direksi |
| Dewan Pengawas | Triwulan | Dewan Pengawas |
| Tahunan | Tahunan | Direksi dan Dewan Pengawas |

Laporan memuat: profil risiko, perubahan inherent ke residual, status kontrol, progres perlakuan, KRI, dan risiko yang perlu eskalasi.

### Tahap 12 — Evaluasi efektivitas dan perbaikan

- SPI mengevaluasi apakah proses MR berjalan efektif, bukan hanya menilai risikonya.
- Hasil evaluasi menjadi dasar perbaikan kebijakan, skala, template, dan jadwal.
- Siklus berulang untuk tahun berikutnya.

**Output:** laporan assurance dan rekomendasi perbaikan.

---

## 6. RACI Ringkas

| Aktivitas | Risk Owner (L1) | Satgas/Unit MR (L2) | SPI (L3) | Direksi |
|---|---|---|---|---|
| Menyusun sasaran/RKAP | C | C | I | **A** |
| Identifikasi risiko | **R** | C/fasilitator | I | I |
| Analisis inherent–residual | **R** | C/challenge | I | I |
| Evaluasi dan keputusan | **R** | C | I | **A** untuk risiko tinggi |
| Perlakuan dan anggaran | **R** | C | I | **A** |
| Monitoring triwulan | **R** | C/konsolidasi | I/assurance | I |
| Review override | C | R | C | **A** |
| Laporan | C | **R** | I | **A** |
| Evaluasi efektivitas MR | C | C | **R** | **A** |

Keterangan: R = pelaksana, A = penanggung jawab akhir, C = dikonsultasikan, I = diberi informasi.

---

## 7. Pemetaan ke Aplikasi (Urutan Operasional)

1. **Pengaturan** — skala, appetite, kategori, risk owner, buka kunci periode.
2. **Objektif** — sasaran/RKAP per unit.
3. **Lingkup** — konteks dan kriteria.
4. **Komunikasi** — catat sesi dan hasil.
5. **Register** — input risiko per unit.
6. **Analisa** — inherent, kontrol, residual, risk owner.
7. **Evaluasi** — nilai & keputusan ditetapkan Admin/Tim Satgas; override masuk antrean review.
8. **Perlakuan** - rencana, strategi, PIC, jadwal, biaya, lalu ajukan verifikasi Administrator.
9. **Monitoring** — triwulanan; bisa sinkron ke residual.
10. **Laporan** — susun, finalkan, sahkan.
11. **Checklist dan Target** — pantau kelengkapan dan target tanggal.
12. **Status per UPK** — lihat matriks tahap 0–8 per unit.

---

## 8. Tiga Catatan Penting untuk Aplikasi

1. **Risk Owner belum ada di form Register.** Ditentukan di form **Analisa**. Kalau ingin risk owner terlihat sejak register, bisa ditambahkan nanti, tetapi secara metode tidak salah karena analisis yang menetapkan pemilik.
2. **Akun SPI saat ini bukan reviewer.** Role `spi` adalah `Publik`: bisa lihat dan input semua unit, tetapi tidak bisa menekan “Ditinjau”. Jika SPI harus menjadi peninjau, ubah role akun SPI menjadi **Auditor** atau tambahkan aturan review khusus.
3. **Pengesahan laporan belum dibatasi role.** Aplikasi hanya memeriksa kunci periode. Secara governance, batasi akun yang boleh mengesahkan laporan FINAL hanya pejabat berwenang; jangan diberikan ke semua operator unit.

---

## 9. Sumber Acuan

- **QRMO Perpamsi Jatim 28 September 2026** — proses delapan tahap, tiga lini, risk register, monitoring, pelaporan.
- **Ringkasan MR Perumdam Ijen Tirta** — bagian 5 sampai 11: proses, risk owner, register, monitoring, RKAP.
- **Panduan MR Perumdam Ijen Tirta** — panduan aplikasi dan action plan.
- **SNI ISO 31000:2018** — definisi, prinsip, kerangka kerja, dan proses manajemen risiko.

---

**Dokumen ini adalah materi penjelasan tahapan dan pengisian. Keputusan penyesuaian aplikasi dibahas terpisah agar tidak mencampur penjelasan proses dengan rencana perubahan kode.**

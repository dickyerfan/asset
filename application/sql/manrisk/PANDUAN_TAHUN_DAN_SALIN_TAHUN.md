# Panduan Tahun & Salin Tahun (Modul Manrisk)

Dokumen ini menjelaskan cara modul manrisk bekerja lintas tahun: tahun aktif,
filter tahun, kunci per tahun, dan menyalin kerangka siklus ke tahun baru.

## Ringkasan singkat

- **Tahun Aktif adalah tahun siklus, bukan tahun kalender.** Pada Desember 2026,
  Tahun Aktif dapat bernilai 2027.
- Data disimpan per tahun siklus. Mengganti Tahun Aktif **tidak menghapus**
  data tahun lain; tahun lama tetap dapat dibuka lewat dropdown atau
  `?tahun=YYYY`.
- Untuk membuat data tahun baru, gunakan **Salin Tahun**, lalu jadikan tahun
  baru sebagai Tahun Aktif.
- **Tidak perlu “menutup tahun” lebih dulu.** Kunci transaksi hanya membuat
  tahun lama menjadi read-only; data tetap dapat dilihat dan dicetak.
- Salin Tahun hanya menyalin **kerangka siklus**. Analisa, evaluasi, perlakuan,
  monitoring, komunikasi, dan laporan tahun lama tetap menjadi histori dan
  tidak ikut disalin.

## 1. Prinsip dasar

- **Satu sumber kebenaran tahun aktif**: tabel `mri_setting`, baris
  `tahun_aktif`. Nilainya diatur dari menu **Pengaturan**.
- **Urutan penentuan tahun** di setiap halaman:
  1. parameter URL `?tahun=YYYY`
  2. setting `tahun_aktif`
  3. default aman: tahun berjalan, minimal **2027**
- Semua halaman manrisk memakai dropdown tahun. Tahun yang muncul adalah
  gabungan tahun yang punya data, tahun aktif, tahun berjalan, tahun
  berikutnya, dan tahun yang sedang dipilih. Minimal 2027.
- Menambah data baru selalu membawa `?tahun=` dari halaman yang sedang
  dibuka, sehingga data tidak "meloncat" ke tahun aktif.

## 2. Instalasi / pembaruan basis data

Jalankan sekali pada database `asset`:

```sql
SOURCE application/sql/manrisk/14_setting_tahun_dan_rollover.sql;
```

atau dari terminal:

```bash
mysql -uroot asset < application/sql/manrisk/14_setting_tahun_dan_rollover.sql
```

Skrip ini:

- membuat tabel `mri_setting` dan mengisi `tahun_aktif = 2027`;
- menambah kolom `mri_kunci.tahun` (0 = kunci global, > 0 = kunci tahun itu);
- **tidak** mengubah atau menghapus data manrisk yang sudah ada.

## 3. Mengatur tahun aktif

1. Buka **Manrisk → Pengaturan**.
2. Pada kartu **Tahun Aktif Manajemen Risiko**, pilih tahun lalu klik
   **Simpan**.
3. Bila tahun aktif berbeda dari tahun kalender, akan muncul peringatan
   informasi (normal pada masa perencanaan).

Efeknya: semua halaman yang dibuka tanpa `?tahun=` akan memakai tahun aktif.
Halaman tahun lama tetap dapat dibuka lewat dropdown atau URL `?tahun=`.

Contoh masa perencanaan:

| Waktu kalender | Tahun Aktif | Keterangan |
|---|---|---|
| Desember 2026 | 2027 | Menyusun objektif, lingkup, register, analisa, dan komunikasi 2027 |
| Sepanjang 2027 | 2027 | Menjalankan evaluasi, monitoring, komunikasi, dan laporan TW1–TW4 |
| Akhir 2027 | 2027 → 2028 | Salin Tahun 2027 ke 2028, lalu jadikan 2028 Tahun Aktif |

Peringatan bahwa tahun aktif berbeda dari tahun kalender adalah **normal**
pada masa perencanaan.

## 4. Menyiapkan tahun baru (Salin Tahun)

Gunakan menu **Manrisk → Salin Tahun**.

1. Pilih **Dari tahun** (sumber) dan **Ke tahun** (tujuan).
2. Periksa pratinjau: jumlah data sumber dan kondisi tahun tujuan.
3. Tahun tujuan **harus kosong**. Bila sudah berisi data, penyalinan ditolak
   agar histori tidak tertimpa.
4. Tentukan opsi:
   - **Kosongkan target RKAP tahun baru** (disarankan): nilai target tahun
     sumber dipindahkan menjadi `baseline` tahun baru.
   - **Jadikan tahun tujuan sebagai tahun aktif**.
   - **Kunci transaksi tahun sumber** setelah disalin (opsional).
5. Klik **Salin**.

> **Tidak perlu menutup tahun lama lebih dulu.** Salin Tahun dan perubahan
> Tahun Aktif adalah dua hal yang cukup untuk memulai tahun baru. Kunci
> transaksi tahun lama bersifat opsional dan hanya membuatnya read-only.

> **Jalankan setelah kerangka tahun sumber final.** Salin Tahun tidak
> memperbarui tahun tujuan secara otomatis. Bila register/objektif tahun
> sumber diubah setelah penyalinan, perubahan itu harus disunting manual di
> tahun tujuan.

### Yang disalin

- `mri_lingkup` (dokumen lingkup)
- `mri_objektif` (objektif RKAP)
- `mri_register` (risk register)
- relasi risiko → objektif dan risiko → proses (dipetakan ke ID baru)
- `mri_appetite` (risk appetite per kategori)
- `mri_checklist_target` (tanggal target digeser sesuai selisih tahun)

### Yang tidak disalin (tetap menjadi histori)

- `mri_analisa`, `mri_evaluasi`, `mri_perlakuan`, `mri_monitoring`
- `mri_riwayat_skor`, `mri_komunikasi`, `mri_laporan`

Setiap tahun baru memakai baris `mri_register` baru karena analisa unik per
`id_register`.

## 5. Kunci transaksi per tahun

- Baris `mri_kunci` dengan `tahun = 0` adalah kunci **global** (default).
- Baris dengan `tahun = YYYY` hanya berlaku untuk tahun tersebut dan
  menimpa kunci global.
- Halaman Pengaturan menampilkan kunci **untuk tahun yang sedang dibuka**.
- Pemeriksaan kunci pada form/detail memakai tahun **data yang diedit**,
  bukan tahun aktif, sehingga mengunci tahun berjalan tidak mengunci arsip
  tahun lama.

## 6. Alur ringkas setiap tahun

1. Pastikan data tahun lalu sudah final.
2. **Pengaturan → Salin Tahun**: salin tahun lalu ke tahun baru.
3. Perbarui target RKAP dan baseline tahun baru.
4. Set tahun baru sebagai **tahun aktif**.
5. (Opsional) Kunci transaksi tahun lalu.
6. Lanjutkan pengisian: Analisa → Evaluasi → Perlakuan → Monitoring →
   Komunikasi → Laporan.

## 7. Catatan teknis

- Baseline objektif ditampilkan dinamis sebagai `Baseline (tahun - 1)`.
  Nama kolom basis data tetap `baseline_2026` demi kompatibilitas.
- Label/URL tidak lagi memakai `date('Y') + 1` atau tahun 2027 yang
  di-hardcode sebagai default halaman.
- Tahun minimum modul adalah 2027; data legacy 2025–2026 tetap berada di
  modul `risiko`.

## 8. Pertanyaan yang sering muncul

| Pertanyaan | Jawaban |
|---|---|
| Apakah data 2027 hilang saat kalender masuk 2027? | Tidak. Tahun siklus tetap 2027 dan seluruh isian tetap tampil. |
| Apakah harus menutup 2027 agar 2028 bisa diisi? | Tidak. Jalankan **Salin Tahun 2027 → 2028**, lalu jadikan 2028 Tahun Aktif. |
| Kenapa halaman tahun baru kosong? | Karena data tahun baru belum dibuat atau Tahun Aktif baru diubah tanpa Salin Tahun. |
| Apakah analisa/evaluasi 2027 ikut ke 2028? | Tidak. Itu histori 2027. Tahun 2028 harus dianalisa dan dievaluasi ulang. |
| Bisakah melihat 2027 saat Tahun Aktif 2028? | Bisa, lewat dropdown tahun atau `?tahun=2027`. |
| Apakah 2027 masih bisa diedit setelah 2028 aktif? | Bisa, kecuali transaksi 2027 dikunci. |
| Apakah Salin Tahun bisa diulang ke tahun yang sama? | Tidak. Tahun tujuan harus kosong; penyalinan ditolak bila sudah berisi data. |
| Kenapa muncul peringatan tahun aktif berbeda dari tahun berjalan? | Normal pada masa perencanaan, misalnya Desember 2026 dengan Tahun Aktif 2027. |

## 9. Contoh lengkap 2026 → 2027 → 2028

1. **Akhir 2026**: Tahun Aktif = 2027. Isi objektif/RKAP 2027, lingkup,
   register risiko, analisa awal, dan komunikasi.
2. **Awal 2027**: tidak perlu mengubah apa pun. Data 2027 tetap tampil karena
   Tahun Aktif masih 2027.
3. **Sepanjang 2027**: catat evaluasi, perlakuan, monitoring, komunikasi, dan
   laporan TW1–TW4.
4. **Akhir 2027**:
   - pastikan kerangka 2027 sudah final;
   - jalankan **Salin Tahun 2027 → 2028**;
   - perbarui target RKAP 2028;
   - jadikan 2028 Tahun Aktif;
   - kunci 2027 bila sudah final (opsional).
5. **2028**: halaman default membuka 2028. Data 2027 tetap tersedia lewat
   dropdown tahun, tetapi tidak dapat diubah bila dikunci.

# PROSEDUR PENGISIAN PENAMBAHAN DAN PENGURANGAN ASET TETAP
## DI APLIKASI PENYUSUTAN ASET 2026

**PERUSAHAAN UMUM DAERAH AIR MINUM KABUPATEN BONDOWOSO**

Panduan langkah demi langkah untuk operator aset, bagian aset, dan bagian keuangan.

Disusun: 20 November 2026  
Versi 1.1 (khusus aplikasi)  
Status: draft untuk pembahasan internal

> Dokumen ini hanya membahas pengisian di aplikasi. Latihan di file Excel DINAMIS dijelaskan di dokumen terpisah.

## Daftar Isi

1. 1. Tujuan, ruang lingkup, dan dasar
2. 2. Istilah penting
3. 3. Aturan pokok yang wajib dipatuhi
4. 4. Peta menu aplikasi
5. 5. Penambahan aset
6. 6. Pengurangan aset
7. 7. Pemeriksaan laporan setelah input
8. 8. Penutup dan tindak lanjut
9. Lampiran A. Checklist penambahan aset
10. Lampiran B. Checklist pengurangan aset
11. Lampiran C. Contoh keterangan
12. Lampiran D. Menjalankan SQL import
13. Lampiran E. Daftar istilah tambahan
14. Pengesahan

---


## 1. Tujuan, ruang lingkup, dan dasar


### 1.1 Tujuan

Prosedur ini disusun agar pengisian penambahan dan pengurangan aset tetap di aplikasi Penyusutan Aset 2026 dilakukan dengan cara yang sama, dapat ditelusuri, dan tidak menimbulkan selisih antara daftar aset, laporan penyusutan, dan laporan keuangan.

Secara khusus, prosedur ini bertujuan:

- mencegah kesalahan identitas aset (kode, nama, nomor seri, dan UPK);
- memastikan penambahan aset dicatat pada tahun dan nilai yang benar;
- memastikan pengurangan aset dicatat lewat Tanggal Hapus, bukan dihapus permanen;
- menjaga agar harga perolehan tidak pernah negatif dan nilai buku tidak menjadi negatif;
- menyamakan angka aplikasi dengan file DINAMIS 2026 dan laporan keuangan.


### 1.2 Ruang lingkup

Prosedur ini berlaku untuk seluruh aset tetap yang tercatat di aplikasi Penyusutan Aset 2026, meliputi:

- penambahan aset baru, termasuk aset yang dipasang kembali dari persediaan;
- pengurangan penuh (dijual, rusak berat, hilang, terbakar, atau dihapus);
- pengurangan sebagian (penggantian komponen atau pelepasan bagian tertentu) — dibahas pada Bagian 6.4 karena aplikasi belum menyediakan fitur pecah aset;
- input massal penambahan 2026 dari file DINAMIS ke database aplikasi (Bagian 5.5).

Latihan manual di file Excel DINAMIS tidak dibahas lagi di sini. Latihan tersebut sudah memiliki prosedur tersendiri, yaitu “Prosedur Pengisian Penambahan dan Pengurangan Aset 2026”.


### 1.3 Dasar yang dipakai

Dasar utama adalah SK Direktur Perusahaan Daerah Air Minum Kabupaten Bondowoso Nomor 188/35/430.12/2022 tentang Pengakuan Kapitalisasi Perolehan Aset Tetap dan Penentuan Jenis-jenis Harta dalam Masing-masing Golongan Harta untuk Keperluan Penyusutan dan Amortisasi.

SK tersebut belum mengatur secara rinci prosedur pelepasan aset. Pasal 4 menyatakan bahwa hal-hal yang belum diatur ditetapkan lebih lanjut oleh Direktur Utama. Karena itu, prosedur ini disusun sebagai draft operasional turunan Pasal 4 dan perlu disahkan secara formal.


### 1.4 Kedudukan aplikasi dan file DINAMIS

| Alat | Peran | Catatan |
|---|---|---|
| Aplikasi Penyusutan Aset 2026 | Catatan resmi aset dan penyusutan | Semua penambahan dan pengurangan dicatat di sini. |
| File DINAMIS 2026 | Rekonsiliasi dan latihan | Dipakai untuk mencocokkan total; bukan pengganti aplikasi. |
| SQL import | Pemindahan data awal dari Excel ke aplikasi | Sekali jalan untuk penambahan 2026; lihat Bagian 5.5. |


## 2. Istilah penting

| Istilah | Arti dalam prosedur ini |
|---|---|
| HP | Harga perolehan aset. |
| AKM | Akumulasi penyusutan. |
| NBV / Nilai buku | Harga perolehan dikurangi akumulasi penyusutan. |
| Penyusutan (S) | Beban penyusutan satu tahun. |
| GL | Metode garis lurus (straight line). |
| SM | Metode saldo menurun (saldo menurun ganda). |
| Tanggal Hapus / Lepas | Tanggal resmi aset berhenti dipakai atau dilepas. Menghentikan penyusutan pada tahun tersebut. |
| Hapus permanen | Menghapus aset dan seluruh riwayatnya dari aplikasi. Hanya untuk salah input, bukan pelepasan. |
| UPK | Unit Pengelola Keuangan / unit pemilik aset di lapangan. |
| AMDK | Unit usaha air minum dalam kemasan; di aplikasi memakai UPK “UPK A M D K”. |
| Klasifikasi | Referensi umur, tarif, dan metode penyusutan pada menu Referensi. |
| Buku besar | Tabel angka per aset per tahun: HP awal, penambahan, pengurangan, penyusutan, nilai buku. |
| Tutup buku | Membekukan angka satu tahun dan membuka tahun berikutnya. |


## 3. Aturan pokok yang wajib dipatuhi

1. Batas kapitalisasi. Pengeluaran Rp1.000.000 atau lebih yang memberi manfaat lebih dari satu tahun dicatat sebagai aset tetap. Di bawah nilai itu dicatat sebagai biaya atau persediaan, kecuali ada kebijakan lain yang disetujui.
2. Harga perolehan tidak boleh negatif. Aplikasi menolak nilai minus. Pengurangan aset tidak dicatat dengan mengubah harga perolehan menjadi negatif.
3. Gunakan identitas aset. Cocokkan kode aset, nama, nomor seri, nomor PO, dan UPK. Jangan memakai aset lain yang namanya mirip dalam satu UPK.
4. Pengurangan penuh memakai Tanggal Hapus / Lepas. Jangan memakai tombol Hapus (ikon tong sampah).
5. Pengurangan sebagian belum bisa dilakukan langsung di aplikasi. Jangan menurunkan harga perolehan aset induk tanpa memecah komponen; lihat Bagian 6.4.
6. Tanggal hapus tidak boleh sebelum tanggal perolehan. Aplikasi menolak tanggal yang tidak sah.
7. Aset yang diperoleh pada tahun berjalan belum disusutkan pada tahun itu. Aset yang dibeli 2026 mulai disusutkan 2027.
8. Nama UPK ditulis sesuai daftar referensi (title case). Unit AMDK memakai “UPK A M D K”, bukan variasi lain.
9. Setiap penambahan dan pengurangan harus punya dokumen: PO/nota, berita acara, foto, dan persetujuan sesuai kewenangan.
10. Rekonsiliasi setelah input. Setelah menambah atau mengurangi aset, cocokkan total harga perolehan, akumulasi, penyusutan, dan nilai buku di menu Rekap Aset dan Penyusutan.


## 4. Peta menu aplikasi

Setelah login, buka menu samping Asset & Penyusutan. Menu yang dipakai dalam prosedur ini:

| Menu | Isi dan kegunaan |
|---|---|
| Daftar Aset | Daftar seluruh aset. Dipakai untuk mencari, menambah, menyunting, melihat rincian, dan mencetak. |
| Penambahan Tahun ini | Daftar aset yang tanggal perolehannya jatuh pada tahun terpilih. Total di bawah tabel = total penambahan tahun itu. |
| Pengurangan Tahun ini | Daftar aset yang Tanggal Hapus / Lepas-nya jatuh pada tahun terpilih. Total di bawah tabel = total pengurangan tahun itu. |
| Rekap Aset | Ringkasan per golongan atau per UPK, dengan pilihan Semua, Perumdam, dan AMDK. |
| Penyusutan | Rincian penyusutan per aset, ekspor CSV, dan cetak. |
| Amortisasi | Pencatatan amortisasi aset yang diperlakukan sebagai aset tak berwujud. |
| Jurnal | Jurnal umum penyusutan. Tombol Rekam Jurnal membekukan jurnal tahun berjalan. |
| Tutup Buku | Status tahun buku. Hanya Administrator yang boleh menutup atau membatalkan tutup buku. |
| Referensi | Golongan, kelompok, klasifikasi (umur/tarif/metode), UPK, dan perkiraan. |
| Panduan | Ringkasan cara pakai aplikasi. |

> **Catatan.** Tombol “Penambahan Tahun ini” dan “Pengurangan Tahun ini” ada di kanan atas halaman Daftar Aset, sebaris dengan tombol Tambah Aset dan Cetak Daftar Aset.


## 5. Penambahan aset


### 5.1 Dokumen yang disiapkan

- [ ] Dokumen perolehan: PO, nota, invoice, kuitansi, atau berita acara serah terima.
- [ ] Spesifikasi barang: jenis, merek, tipe, nomor seri, kapasitas, dan lokasi pemasangan.
- [ ] Tanggal perolehan atau tanggal pemasangan yang sebenarnya.
- [ ] Nilai kapitalisasi: harga barang ditambah biaya yang sah sampai aset siap dipakai.
- [ ] Foto aset dan label nomor seri untuk aset bernilai besar.
- [ ] Klasifikasi yang disepakati: golongan, kelompok, umur, tarif, dan metode.


### 5.2 Langkah input di aplikasi

Untuk penambahan satu aset:

1. Buka Asset & Penyusutan → Daftar Aset.
2. Klik tombol Tambah Aset di kanan atas.
3. Periksa Kode Aset. Aplikasi sudah mengisi kode berikutnya (setelah import 2026: AST-3275). Biarkan bila sesuai; ubah hanya bila ada kebijakan penomoran lain dan pastikan belum dipakai.
4. Isi Nama Aset. Tulis jenis, merek, tipe, nomor seri, dan lokasi. Contoh: “Pompa Grundfos SP 14-18 A, SN ..., SB Prajekan 2”. Jangan hanya menulis “Pompa” atau “Penggantian pompa”.
5. Pilih Golongan, lalu Kelompok. Pilihan kelompok mengikuti golongan.
6. Pilih Klasifikasi. Aplikasi menampilkan saran umur, tarif, dan metode. Klik Pakai saran bila sesuai.
7. Pilih UPK sesuai daftar. Jangan membuat variasi penulisan; unit AMDK memakai UPK A M D K.
8. Isi Tanggal Perolehan sesuai dokumen atau tanggal pemasangan. Aset 2026 diisi tanggal tahun 2026.
9. Periksa Umur, Tarif, dan Metode. Metode terisi otomatis dari klasifikasi (GL, SM, atau TIDAK). Jangan diubah tanpa dasar.
10. Isi Harga Perolehan. Nilai harus positif; boleh memakai titik ribuan, misalnya 1.250.000. Jangan memasukkan minus.
11. Biarkan Nilai Jual kosong dan Tanggal Hapus / Lepas kosong. Keduanya hanya diisi saat aset dilepas.
12. Isi Keterangan, misalnya “PO 26/STN/04/2026/0016; BA pemasangan 30-04-2026”.
13. Klik Simpan. Periksa pesan “Aset ... berhasil disimpan”, lalu cari aset di daftar.


### 5.3 Arti setiap field

| Field | Wajib | Isi | Catatan |
|---|---|---|---|
| Kode Aset | Ya | Kode unik, mis. AST-3275 | Sudah terisi otomatis. Jangan menduplikasi kode. |
| Nama Aset | Ya | Jenis, merek, tipe, nomor seri, lokasi | Cukup jelas untuk membedakan dari aset lain. |
| Golongan | Ya | Golongan aset tetap | Menentukan pilihan kelompok dan klasifikasi. |
| Kelompok | Tidak | Subkelompok sesuai golongan | Pilihan mengikuti golongan. |
| Klasifikasi | Ya untuk aset baru | Referensi umur/tarif/metode | Mengisi saran umur, tarif, dan metode. |
| UPK | Ya | Unit pengelola aset | Gunakan nama resmi, title case. |
| Tanggal Perolehan | Ya | Tanggal dokumen/pemasangan | Tidak boleh kosong; tidak boleh setelah tanggal hapus. |
| Umur | Ya | Umur manfaat dalam tahun | Dari referensi; jangan diubah tanpa dasar. |
| Tarif | Ya | Tarif penyusutan per tahun | Dari referensi; 0–100. |
| Metode | Ya | GL, SM, atau TIDAK | Terisi otomatis dari klasifikasi. |
| Harga Perolehan | Ya | Nilai kapitalisasi | Harus positif; tidak boleh minus. |
| Nilai Jual | Tidak | Harga jual bila dilepas | Kosongkan untuk aset baru. |
| Tanggal Hapus / Lepas | Tidak | Tanggal pelepasan | Kosongkan untuk aset baru. |
| Keterangan | Tidak | Nomor PO/BA, alasan, catatan | Membantu audit dan penelusuran. |


### 5.4 Pemeriksaan setelah menyimpan

- [ ] Aset muncul di Daftar Aset dan tidak berbadge “dihapus”.
- [ ] Kode aset unik dan nama aset cukup jelas.
- [ ] Klik ikon Rincian (warna biru). Baris tahun 2026 menunjukkan penambahan sebesar harga perolehan.
- [ ] Untuk aset yang diperoleh 2026: penyusutan 2026 = 0 dan status “Baru”.
- [ ] Nilai buku 2026 sama dengan harga perolehan karena belum disusutkan.
- [ ] Buka Penambahan Tahun ini. Jumlah baris dan total rupiah bertambah sesuai aset baru.


### 5.5 Input massal penambahan 2026 dari file DINAMIS

Penambahan 2026 terdiri atas 279 aset baru, kode AST-2996 sampai AST-3274, dengan total harga perolehan Rp1.674.074.543,50. Seluruhnya diperoleh pada 2026 sehingga penyusutan 2026 = 0. Data dipindahkan ke aplikasi memakai dua berkas SQL.

| Berkas | Isi |
|---|---|
| sql/asset_baru/import_penambahan_2026.sql | Mengisi asset_baru_master (279 aset) dan asset_baru_tahun 2026 (penambahan = HP, penyusutan 0). |
| sql/asset_baru/rollback_penambahan_2026.sql | Membatalkan import: menghapus 279 aset dan baris buku besar 2026-nya. |

> **Catatan.** Backup database sebelum import: D:\PENYUSUTAN\BACKUP\asset_db_20261120_sebelum_import_penambahan.sql. Backup ini sudah diuji dapat dipulihkan. Jangan menjalankan SQL tanpa backup.

Langkah menjalankan lewat phpMyAdmin:

1. Buka http://localhost/phpmyadmin, lalu pilih database asset di panel kiri.
2. Klik tab Import.
3. Klik Choose File, pilih C:\xampp\htdocs\asset\sql\asset_baru\import_penambahan_2026.sql.
4. Format tetap SQL. Karakter set utf8. Jangan mencentang “Partial import”.
5. Klik Go dan tunggu sampai selesai.
6. Periksa hasil query verifikasi yang tampil: jumlah_aset_baru = 279, baris_buku_baru_2026 = 279, dan ringkasan 2026 menunjukkan 3.274 baris.
7. Buka aplikasi → Asset & Penyusutan → Daftar Aset → Penambahan Tahun ini. Pastikan 279 baris dan total Rp1.674.074.543,50.

Alternatif lewat Command Prompt:

C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 asset < "C:\xampp\htdocs\asset\sql\asset_baru\import_penambahan_2026.sql"

Skrip aman dijalankan dua kali. Aset yang sudah ada tidak diduplikasi dan baris buku besar tidak menjadi dobel. Bila ingin membatalkan, jalankan rollback_penambahan_2026.sql dengan cara yang sama.

Catatan teknis:

- Nama UPK dirapikan ke bentuk resmi: “UPK MAESAN” dan “UPK Mesan” menjadi “UPK Maesan”; “UPK Wriongin” menjadi “UPK Wringin”; huruf kapital lain menjadi title case.
- Nilai AMDK tetap “UPK A M D K” agar terbaca sebagai unit AMDK pada Rekap Aset.
- Setelah import, kode aset berikutnya untuk input manual adalah AST-3275.
- Aset baru diberi asal IMPOR dan sumber “ATVA 2026!…” agar mudah ditelusuri ke baris Excel.


### 5.6 Kesalahan umum dan tindakan

| Gejala | Penyebab | Tindakan |
|---|---|---|
| “Harga Perolehan tidak boleh negatif” | Nilai diisi minus | Hapus tanda minus; isi nilai positif. |
| “Kode aset ... sudah dipakai” | Kode duplikat | Pakai kode yang disarankan aplikasi. |
| Aset tidak muncul di Penambahan Tahun ini | Tanggal perolehan bukan tahun terpilih | Perbaiki tanggal lewat Sunting. |
| Aset baru sudah disusutkan 2026 | Tanggal perolehan tertulis 2025 atau lebih awal | Perbaiki tanggal perolehan. |
| Nilai buku negatif | Harga perolehan lebih kecil dari akumulasi | Periksa nilai dan akumulasi; jangan simpan bila tidak yakin. |
| Umur/tarif tidak sesuai | Klasifikasi salah | Sunting klasifikasi, lalu simpan. |
| Total di Rekap berbeda dengan Excel | Ada baris yang belum diinput atau tanggalnya salah | Bandingkan lewat Penambahan Tahun ini dan Rincian per aset. |


## 6. Pengurangan aset


### 6.1 Dua tombol yang berbeda

| Tindakan | Tombol | Akibat | Dipakai untuk |
|---|---|---|---|
| Sunting | Ikon pensil | Membuka form edit. Aset dan riwayatnya tetap ada. | Mengisi Tanggal Hapus / Lepas, memperbaiki data, mengisi nilai jual. |
| Hapus | Ikon tong sampah | Menghapus aset dan seluruh riwayat penyusutannya secara permanen. | Hanya untuk salah input yang benar-benar harus dibatalkan. |

> **Catatan.** Ingat: pengurangan aset bukan penghapusan data. Aset yang dijual atau dilepas harus tetap terlihat di riwayat dengan Tanggal Hapus, bukan dihapus dari aplikasi.


### 6.2 Pengurangan penuh: langkah di aplikasi

1. Buka Asset & Penyusutan → Daftar Aset.
2. Cari aset memakai kolom Cari kode/nama, atau saring golongan dan UPK. Pastikan kode aset benar.
3. Klik ikon pensil (Sunting). Jangan klik ikon tong sampah.
4. Periksa identitas aset: kode, nama, nomor seri, UPK, tanggal perolehan, dan harga perolehan.
5. Isi Tanggal Hapus / Lepas dengan tanggal sebenarnya aset dilepas, bukan tanggal input. Contoh: 13-04-2026.
6. Isi Nilai Jual bila ada. Untuk aset rusak atau dihapus tanpa hasil, biarkan kosong atau isi 0.
7. Isi Keterangan, misalnya “Dijual; BA pelepasan No. 12/BA/XI/2026; pembeli CV ...; harga jual Rp ...”.
8. Klik Simpan dan periksa pesan “Perubahan aset ... disimpan”.
9. Periksa daftar: aset menampilkan badge “dihapus [tanggal]”.
10. Buka Rincian. Pada tahun berjalan: pengurangan = harga perolehan, penyusutan = 0, akumulasi akhir = 0, nilai buku = 0.
11. Buka Pengurangan Tahun ini. Aset harus muncul dengan Tgl Hapus yang benar, dan total bertambah sebesar harga perolehannya.

> **Catatan.** Yang dilakukan mesin penyusutan: pada tahun Tanggal Hapus, pengurangan = harga perolehan, penyusutan tahun itu = 0, akumulasi akhir = 0, dan nilai buku = 0. Bila tanggal salah, perbaiki lewat Sunting; jangan hapus aset.


### 6.3 Halaman Pengurangan Tahun ini

Halaman ini menjawab pertanyaan: aset mana yang dilepas pada tahun tertentu?

- Saringan bulan memakai bulan Tanggal Hapus, bukan bulan perolehan.
- Saringan tahun memakai tahun Tanggal Hapus.
- Kolom Tgl Hapus menampilkan tanggal pelepasan; total di bawah tabel adalah total pengurangan tahun itu.
- Bila belum ada pelepasan, halaman menampilkan “Tidak ada data asset pengurangan” dan total Rp0.


### 6.4 Pengurangan sebagian: keterbatasan aplikasi

Aplikasi belum memiliki fitur pecah aset. Satu baris dianggap satu aset utuh. Karena itu, pengurangan sebagian belum dapat dilakukan langsung di aplikasi tanpa memecah data.

Jangan melakukan cara berikut:

- menurunkan harga perolehan aset induk tanpa memecah komponen;
- mengisi harga perolehan minus;
- memakai aset lain yang namanya mirip;
- menghapus aset induk padahal sebagian masih dipakai.

Untuk sementara, pengurangan sebagian dicatat di luar aplikasi melalui jurnal penyesuaian yang disetujui, atau ditunda sampai fitur pecah aset tersedia. Bila satu aset terdiri atas beberapa komponen, alokasi harus proporsional:

| Uraian | Rumus |
|---|---|
| HP komponen | HP total × (nilai komponen ÷ total nilai komponen) |
| AKM komponen | AKM total × (HP komponen ÷ HP total) |
| Penyusutan komponen | Penyusutan total × (HP komponen ÷ HP total) |
| Nilai buku komponen | HP komponen − AKM komponen |

Usulan pengembangan: tambahkan fitur Pecah Aset yang mengalokasikan HP, AKM, dan penyusutan secara proporsional, lalu memberi Tanggal Hapus hanya pada komponen yang dilepas.


### 6.5 Jurnal dan persediaan

> **Catatan.** Aplikasi mencatat jurnal penyusutan, tetapi belum mencatat jurnal pelepasan dan persediaan. Untuk 2026, jurnal laba/rugi pelepasan dan kartu persediaan dicatat di luar aplikasi (jurnal umum atau Excel) sampai ada fitur resmi.

| Kejadian | Tanggal Hapus | Nilai Jual | Perlakuan | Catatan |
|---|---|---|---|---|
| Dijual | Tanggal jual | Harga jual | Keluarkan HP dan AKM; selisih dengan nilai buku = laba/rugi. | Jurnal di luar aplikasi. |
| Rusak berat / dihapus | Tanggal penghapusan | Kosong/0 | Keluarkan HP dan AKM; selisih = kerugian. | Lampirkan BA dan foto. |
| Terbakar / hilang | Tanggal kejadian | Klaim asuransi bila ada | Kerugian = nilai buku − klaim. | Klaim dicatat terpisah. |
| Dipindah ke gudang | Tanggal pemindahan | Kosong/0 | Catat persediaan sebesar nilai buku atau NRV, mana yang lebih rendah. | Tidak boleh menaikkan nilai. |


### 6.6 Dokumen dan otorisasi

| Tahap | Dokumen minimal | Penanggung jawab |
|---|---|---|
| Usulan | Memo/permohonan pelepasan, daftar aset, alasan, foto, nilai buku | UPK/unit pemilik aset |
| Verifikasi | Pemeriksaan fisik, register aset, bukti perolehan, perhitungan nilai buku | Bagian Aset |
| Persetujuan | Berita acara pelepasan/penghapusan, tanda tangan sesuai kewenangan | Direktur Utama / pejabat yang ditunjuk |
| Pencatatan | Input Tanggal Hapus di aplikasi, jurnal, kartu persediaan | Operator aset dan keuangan |
| Arsip | BA, foto, dokumen jual, kartu persediaan, bukti jurnal | Bagian Aset/Keuangan |


### 6.7 Kesalahan umum dan tindakan

| Gejala | Penyebab | Tindakan |
|---|---|---|
| Aset hilang dari daftar | Tombol Hapus terklik | Pulihkan dari backup database; tombol Hapus bersifat permanen. |
| “Tanggal hapus tidak boleh sebelum tanggal perolehan” | Tanggal hapus lebih awal | Perbaiki tanggal hapus. |
| Aset tidak muncul di Pengurangan Tahun ini | Tanggal hapus bukan tahun terpilih | Periksa tahun dan bulan pada saringan. |
| Penyusutan tahun berjalan masih muncul | Tanggal hapus salah atau belum disimpan | Sunting ulang, lalu periksa Rincian. |
| Nilai buku negatif | HP diturunkan tanpa mengalokasikan AKM | Kembalikan nilai, hitung ulang alokasi, jangan ulangi cara itu. |


## 7. Pemeriksaan laporan setelah input

Setelah penambahan atau pengurangan, lakukan pemeriksaan berikut. Angka di bawah adalah kondisi setelah import penambahan 2026 dan sebelum pengurangan (pengurangan masih Rp0).

| Uraian | Nilai |
|---|---|
| Jumlah aset | 3.274 baris |
| Harga perolehan awal 2025 | Rp94.944.424.854,00 |
| Penambahan 2026 | Rp1.674.074.543,50 |
| Pengurangan 2026 | Rp0,00 |
| Harga perolehan akhir 2026 | Rp96.618.499.397,50 |
| Akumulasi awal 2025 | Rp58.284.727.667,00 |
| Penyusutan 2026 | Rp3.933.689.353,88 |
| Akumulasi akhir 2026 | Rp62.218.417.020,88 |
| Nilai buku akhir 2026 | Rp34.400.082.376,63 |

Aplikasi menampilkan rupiah tanpa desimal. Karena itu, di layar angka di atas dapat terlihat dibulatkan ke satuan terdekat, misalnya harga perolehan akhir menjadi Rp96.618.499.398 dan nilai buku menjadi Rp34.400.082.377. Gunakan hasil query verifikasi SQL untuk melihat nilai dua desimal.

- [ ] Daftar Aset: jumlah 3.274 dan total harga perolehan sesuai tabel.
- [ ] Penambahan Tahun ini: 279 baris, total Rp1.674.074.543,50.
- [ ] Pengurangan Tahun ini: kosong dan total Rp0.
- [ ] Rekap Aset: total Semua = Perumdam + AMDK; tidak ada aset tanpa UPK.
- [ ] Penyusutan: total penyusutan Rp3.933.689.353,88 dan tidak ada nilai buku negatif.
- [ ] Rincian aset baru: penambahan = HP, penyusutan 0, nilai buku = HP.
- [ ] Jurnal: setelah Rekam Jurnal, total debit = total kredit.
- [ ] Tutup Buku 2026: menampilkan 3.274 baris buku besar. Lakukan hanya setelah seluruh input selesai.


## 8. Penutup dan tindak lanjut

Prosedur ini memberi dua jalur yang jelas: penambahan lewat menu Tambah Aset atau import SQL, dan pengurangan lewat Tanggal Hapus / Lepas. Untuk pengurangan sebagian, aplikasi belum menyediakan fitur pecah aset, sehingga pencatatannya dilakukan di luar aplikasi sampai fitur tersedia.

Langkah tindak lanjut:

1. Membahas draft ini dengan Bagian Aset dan Bagian Keuangan.
2. Mengesahkan menjadi SOP/Keputusan Direktur Utama sebagai turunan Pasal 4 SK 188/35/430.12/2022.
3. Menetapkan kebijakan penilaian persediaan (nilai buku atau NRV, mana yang lebih rendah).
4. Mengusulkan fitur aplikasi: pecah aset, transfer ke persediaan, dan jurnal pelepasan.
5. Menutup buku 2026 hanya setelah seluruh penambahan dan pengurangan selesai direkonsiliasi.


## Lampiran A. Checklist penambahan aset

- [ ] Dokumen perolehan lengkap dan nilainya sudah diverifikasi.
- [ ] Kode aset unik dan nama aset menjelaskan jenis, merek, tipe, dan lokasi.
- [ ] Golongan, kelompok, klasifikasi, umur, tarif, dan metode sudah benar.
- [ ] UPK memakai nama resmi; AMDK memakai UPK A M D K.
- [ ] Tanggal perolehan adalah tanggal dokumen atau pemasangan.
- [ ] Harga perolehan positif dan sesuai nilai kapitalisasi.
- [ ] Nilai jual dan Tanggal Hapus kosong.
- [ ] Keterangan memuat nomor PO/BA.
- [ ] Aset muncul di Penambahan Tahun ini dengan nilai yang benar.
- [ ] Rincian 2026: penambahan = HP dan penyusutan = 0.


## Lampiran B. Checklist pengurangan aset

- [ ] Kode aset, nama, nomor seri, dan UPK sudah dicocokkan.
- [ ] Dokumen perolehan dan dokumen pelepasan tersedia.
- [ ] Alasan pelepasan jelas: dijual, rusak, hilang, terbakar, diganti, atau dipindah.
- [ ] Tanggal pelepasan sebenarnya sudah diketahui.
- [ ] Nilai jual atau klaim asuransi sudah diketahui (bila ada).
- [ ] Nilai buku dan akumulasi penyusutan sudah dihitung.
- [ ] Persetujuan sesuai kewenangan sudah diperoleh.
- [ ] Database sudah dibackup.
- [ ] Input memakai tombol Sunting, bukan Hapus.
- [ ] Tanggal Hapus terisi dan tidak mendahului tanggal perolehan.
- [ ] Harga perolehan tidak diubah menjadi negatif.
- [ ] Aset muncul di Pengurangan Tahun ini dengan total yang benar.
- [ ] Rincian tahun berjalan: pengurangan = HP, penyusutan = 0, nilai buku = 0.
- [ ] Dokumen sudah diarsipkan.


## Lampiran C. Contoh keterangan

- Dijual; BA pelepasan No. 12/BA/XI/2026; pembeli CV ...; harga jual Rp ...
- Rusak berat; BA penghapusan No. 05/BA/XI/2026; tidak ada hasil jual.
- Terbakar; BA kejadian No. ...; klaim asuransi Rp ...
- Dipindah ke gudang; BA pemindahan No. ...; dicatat sebagai persediaan.
- PO 26/STN/04/2026/0016; BA pemasangan 30-04-2026; SR 42 unit di BNA.


## Lampiran D. Menjalankan SQL import

A. Lewat phpMyAdmin

1. Pastikan XAMPP (Apache dan MySQL) berjalan.
2. Buka http://localhost/phpmyadmin.
3. Pilih database asset.
4. Klik tab Import, pilih berkas import_penambahan_2026.sql, lalu Go.
5. Tunggu sampai muncul pesan sukses dan hasil query verifikasi.
6. Cocokkan: jumlah_aset_baru 279, baris_buku_baru_2026 279, ringkasan 2026 = 3.274 baris.

B. Lewat Command Prompt

C:\xampp\mysql\bin\mysql.exe -u root --default-character-set=utf8mb4 asset < "C:\xampp\htdocs\asset\sql\asset_baru\import_penambahan_2026.sql"

C. Pembatalan

Jalankan rollback_penambahan_2026.sql dengan cara yang sama. Verifikasi: sisa_aset = 0 dan baris_buku_2026_tersisa = 2.995.

D. Bila terjadi kesalahan

- Jangan mengulang import berkali-kali tanpa memeriksa hasil verifikasi.
- Bila muncul pesan kode aset duplikat, berarti sebagian data sudah ada; skrip tetap aman karena melewati baris yang sudah ada.
- Bila total tidak sesuai, pulihkan backup: mysql -u root asset < backup.sql, lalu ulangi dengan hati-hati.
- Simpan berkas SQL di folder sql/asset_baru agar dapat diaudit.


## Lampiran E. Daftar istilah tambahan

| Istilah | Penjelasan |
|---|---|
| NRV | Nilai realisasi neto: perkiraan harga jual dikurangi biaya penjualan. |
| BA | Berita acara. |
| Import SQL | Memasukkan data dari berkas .sql ke database. |
| Rollback | Membatalkan hasil import dan mengembalikan keadaan sebelumnya. |
| Pecah aset | Memisahkan satu baris aset menjadi beberapa komponen yang dapat dilepas atau dipertahankan. |


## Pengesahan

Dokumen ini disusun sebagai draft operasional. Setelah dibahas dan disetujui, dokumen dapat disahkan sebagai prosedur resmi.

| Disusun oleh | Diperiksa oleh | Disetujui oleh |
|---|---|---|
| <br><br>________________________<br>Nama:<br>Jabatan:<br>Tanggal: | <br><br>________________________<br>Nama:<br>Jabatan:<br>Tanggal: | <br><br>________________________<br>Nama:<br>Jabatan:<br>Tanggal: |

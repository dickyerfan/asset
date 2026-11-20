MODUL PENYUSUTAN ASET BARU
==========================

Database     : asset  (satu database dengan aplikasi lama)
Awalan tabel : asset_baru_
Jumlah tabel : 14  (11 tabel inti + 2 tabel referensi tarif + 1 tabel urutan kelompok)

Daftar tabel
------------
asset_baru_master              master aset (padanan sheet MASTER)
asset_baru_tahun               buku besar per aset per tahun (padanan HISTORI)
asset_baru_amortisasi          register aset tak berwujud (28 baris)
asset_baru_amortisasi_tahun    buku besar amortisasi per tahun (rekaman tutup buku)
asset_baru_upk                 daftar UPK (16 baris)
asset_baru_golongan            daftar golongan (9 baris)
asset_baru_kelompok            urutan kelompok per golongan (39 baris, mengikuti sheet Excel)
asset_baru_perkiraan           pemetaan golongan ke akun Jurnal Umum (8 baris)
asset_baru_parameter           parameter laporan (tahun berjalan, dll.)
asset_baru_tahun_buku          status tutup buku per tahun
asset_baru_jurnal              rekaman jurnal umum saat tutup buku
asset_baru_log                 jejak audit
asset_baru_tarif               referensi klasifikasi tarif penyusutan (7 baris)
asset_baru_tarif_kelompok      klasifikasi default per golongan + kelompok


File di folder ini
------------------
01_schema.sql           struktur 14 tabel saja (tanpa data)
asset_baru_full.sql     struktur + seluruh data (untuk pindah server)
05_perkiraan_jurnal.sql  isi ulang pemetaan jurnal (8 golongan) bila perlu
06_referensi_tarif.sql  tabel + isi referensi tarif penyusutan dan default kelompok
07_urutan_laporan.sql   urutan golongan + kelompok sesuai sheet Excel (aman diulang)

Isi asset_baru_full.sql
-----------------------
- 2.995 aset pada asset_baru_master (harga perolehan 94.944.424.854)
- 5.990 baris buku besar: tahun 2025 dan 2026 (sumber_data = IMPOR)
- 28 baris amortisasi beserta umur dan persen susut
- 16 UPK, 9 golongan, 39 kelompok, 8 pemetaan akun jurnal
- status tahun buku: 2025 TUTUP, 2026 BUKA
- parameter Tahun = 2026

Rekaman jurnal dan buku besar amortisasi sengaja kosong; keduanya dibuat
otomatis saat tutup buku.


PASANG DI SERVER BARU
---------------------
1. Buat database asset (kalau belum ada).
2. Impor asset_baru_full.sql ke database asset.
   - phpMyAdmin: pilih database asset > tab Import > pilih file > Go
   - command line: mysql -u root asset < asset_baru_full.sql
3. Salin folder aplikasi seperti biasa; tidak ada index.php atau .htaccess
   tambahan karena modul ini menumpang aplikasi yang sudah ada.
4. Pastikan kode modul ikut tersalin:
   - application/controllers/asset_baru/
   - application/core/Asset_baru_Controller.php
   - application/helpers/asset_baru_helper.php
   - application/libraries/Penyusutan_engine.php
   - application/models/Model_asset_baru.php
   - application/models/Model_referensi_baru.php
   - application/models/Model_asset_rekap_baru.php
   - application/models/Model_penyusutan_baru.php
   - application/models/Model_jurnal_baru.php
   - application/models/Model_amortisasi_baru.php
   - application/models/Model_tahun_buku_baru.php
   - application/views/asset_baru/
   - application/views/cetak_asset_baru/


MEMBANGUN ULANG DARI NOL
------------------------
Jalankan 01_schema.sql, lalu isi datanya dari Excel / aplikasi lama.
Setelah itu jalankan 05_perkiraan_jurnal.sql untuk pemetaan akun,
06_referensi_tarif.sql untuk referensi tarif penyusutan, dan
07_urutan_laporan.sql untuk urutan golongan + kelompok sesuai sheet Excel.

Bila memakai asset_baru_full.sql yang dibuat sebelum fitur referensi,
jalankan juga 06_referensi_tarif.sql agar menu Referensi Tarif terisi.
Jalankan 07_urutan_laporan.sql pada database lama agar urutan laporan
mengikuti susunan sheet Excel (Tanah, Bangunan, Sumber, dan seterusnya).

PERINGATAN
----------
01_schema.sql dan asset_baru_full.sql memakai DROP TABLE.
Menjalankannya pada database yang sudah berisi data akan MENGHAPUS
data lama modul ini. Jangan dijalankan di server produksi kecuali
memang ingin membangun ulang.


BACKUP SEBELUM PENGGABUNGAN
---------------------------
D:\PENYUSUTAN\backup\asset_sebelum_gabung_20261117.sql
D:\PENYUSUTAN\backup\asset_baru_sebelum_gabung_20261117.sql

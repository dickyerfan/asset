<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">Panduan Pengisian Aset</h5>
                        <small class="text-muted">Modul Penyusutan Aset &mdash; tahun laporan <?= (int) $tahun_lap ?></small>
                    </div>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="window.print()">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                </div>
            </div>

            <div class="card-body">

                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i>
                    Data 2025 dan 2026 sudah diimpor dari <strong>Penyusutan Asset 2026 - DINAMIS.xlsm</strong>.
                    Gunakan menu <strong>Asset</strong> hanya untuk menambah aset baru, mengubah data yang salah,
                    atau mencatat aset yang dilepas mulai tahun berjalan.
                </div>

                <h6 class="font-weight-bold text-primary">1. Alur kerja</h6>
                <ol class="mb-4">
                    <li><strong>Asset</strong> &rarr; tambah / sunting data aset.</li>
                    <li><strong>Penyusutan</strong> &rarr; periksa hasil perhitungan per aset (bisa disaring per golongan, kelompok, atau UPK).</li>
                    <li><strong>Penyusutan Laporan</strong> &rarr; laporan resmi bertingkat: golongan &rarr; kelompok &rarr; UPK,
                    dengan sub total per UPK, sub total per kelompok, dan total per golongan. Susunannya sama dengan
                    format aplikasi lama dan lembar Excel per golongan, dan setiap kelompok bisa dilihat serta langsung dicetak.</li>
                    <li><strong>Rekap Aset</strong> &rarr; rekap per golongan / UPK, termasuk <em>Rekap Detail</em> dan <em>Rekap UPK</em> yang susunannya sama dengan lembar Excel DINAMIS.</li>
                    <li><strong>Amortisasi</strong> &rarr; periksa daftar aset yang diamortisasi.</li>
                    <li><strong>Jurnal Umum</strong> &rarr; periksa jurnal otomatis; dapat direkam manual bila perlu.</li>
                    <li><strong>Tutup Buku</strong> &rarr; kunci tahun berjalan (khusus Administrator), lalu lanjut ke tahun berikutnya.</li>
                </ol>

                <div class="alert alert-light border mb-4">
                    <h6 class="font-weight-bold text-primary mb-2">Penyusutan Laporan &mdash; format cetak resmi</h6>
                    <p class="mb-2">
                        Menu <strong>Penyusutan Laporan</strong> (tombol di halaman Penyusutan atau menu samping)
                        menyusun daftar penyusutan menurut <strong>golongan &rarr; kelompok &rarr; UPK</strong>.
                        Susunan kolom, sub total per UPK, sub total per kelompok, dan total per golongan
                        mengikuti <strong>format aplikasi lama</strong> serta <strong>lembar Excel per golongan</strong>
                        (Penyusutan Asset 2026). Karena itu laporan ini dipakai sebagai format resmi untuk
                        dicetak, baik sebagai lampiran <strong>laporan ke auditor</strong> maupun
                        <strong>laporan Perumdam</strong>.
                    </p>
                    <ul class="mb-3 pl-3">
                        <li>Judul cetak berbentuk <em>Perhitungan Penyusutan Fiskal</em> per golongan, sehingga nama golongan tidak perlu diulang sebagai kolom.</li>
                        <li>Tombol <strong>Cetak</strong> pada setiap kelompok menghasilkan PDF siap ditandatangani; tombol <strong>Lihat Semua Aset</strong> menampilkan seluruh golongan sekaligus.</li>
                        <li>Angkanya sama dengan menu <strong>Penyusutan</strong> dan <strong>Rekap Aset</strong>, karena semuanya memakai perhitungan yang sama.</li>
                    </ul>

                    <div class="alert alert-warning mb-0 py-2">
                        <strong>Penting:</strong> untuk mencetak laporan resmi, gunakan menu
                        <strong>Penyusutan Laporan</strong> &mdash; <u>bukan</u> tombol <strong>Cetak</strong>
                        di menu <strong>Penyusutan</strong>. Menu Penyusutan hanya menampilkan daftar per aset
                        untuk pemeriksaan internal dan Ekspor CSV; hasil cetaknya bukan format laporan
                        yang dipakai auditor atau Perumdam.
                    </div>

                    <div class="table-responsive mt-3">
                        <table class="table table-bordered table-sm ab-tabel mb-0">
                            <thead>
                                <tr>
                                    <th>Kebutuhan</th>
                                    <th>Menu yang dipakai</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Memeriksa angka per aset, menyaring, dan mengekspor CSV</td>
                                    <td><strong>Penyusutan</strong></td>
                                </tr>
                                <tr>
                                    <td>Mencetak laporan resmi untuk auditor atau laporan Perumdam</td>
                                    <td><strong>Penyusutan Laporan</strong></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <h6 class="font-weight-bold text-primary">2. Hak akses</h6>
                <table class="table table-bordered table-sm ab-tabel mb-4" style="width:100%">
                    <thead>
                        <tr class="text-center">
                            <th>Bagian / Level</th>
                            <th>Melihat</th>
                            <th>Menambah / Mengubah</th>
                            <th>Tutup / Batal Tutup Buku</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Administrator (level Admin)</td>
                            <td class="text-center">Ya</td>
                            <td class="text-center">Ya</td>
                            <td class="text-center">Ya</td>
                        </tr>
                        <tr>
                            <td>Keuangan</td>
                            <td class="text-center">Ya</td>
                            <td class="text-center">Ya</td>
                            <td class="text-center">Tidak</td>
                        </tr>
                        <tr>
                            <td>Auditor</td>
                            <td class="text-center">Ya</td>
                            <td class="text-center">Tidak</td>
                            <td class="text-center">Tidak</td>
                        </tr>
                    </tbody>
                </table>

                <h6 class="font-weight-bold text-primary">3. Arti setiap isian</h6>
                <table class="table table-bordered table-sm ab-tabel mb-4" style="width:100%">
                    <thead>
                        <tr>
                            <th style="width:170px">Isian</th>
                            <th>Keterangan dan aturan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Kode Aset</strong></td>
                            <td>
                                Identitas aset, harus unik. Bila dikosongkan, sistem memberi nomor berikutnya
                                (mis. <em>AST-2996</em>). Jangan mengubah kode aset lama tanpa persetujuan,
                                karena dipakai pada lampiran dan pemeriksaan.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Nama Aset</strong></td>
                            <td>
                                Nama jelas dan spesifik, boleh memuat jumlah unit, mis.
                                <em>Pompa submersible SB Pancoran 7,5 kW</em>.
                                Maksimal 255 karakter.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Golongan</strong></td>
                            <td>
                                Wajib dipilih dari daftar (Tanah, Bangunan/Gedung, Instalasi Sumber,
                                Instalasi Pompa, Instalasi Pengolahan Air, Instalasi Transmisi &amp; Distribusi,
                                Peralatan/Perlengkapan, Kendaraan, Inventaris/Perabotan Kantor).
                                Golongan menentukan susunan rekap dan jurnal.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Kelompok</strong></td>
                            <td>
                                Sub-kelompok di dalam golongan, mis. <em>Bangunan Kantor</em>,
                                <em>Alat-alat Laboratorium</em>. Pilih dari daftar yang tersedia;
                                daftar disaring menurut golongan yang dipilih. Kosongkan bila tidak
                                yakin; tidak memengaruhi perhitungan.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Klasifikasi</strong></td>
                            <td>
                                Pilihan klasifikasi tarif sesuai
                                <strong>SK Direktur No. 188/35/430.12/2022</strong>, mis.
                                <em>Bangunan Permanen</em> atau
                                <em>Bukan Bangunan &mdash; Kelompok 2</em>.
                                Klasifikasi menentukan <strong>umur, tarif, dan metode</strong>
                                yang terisi otomatis pada form. Umur dan tarif masih dapat
                                diganti melalui dropdown yang berisi nilai dari referensi;
                                metode mengikuti klasifikasi.
                                Saat menyunting aset lama, nilai tersimpan dipertahankan;
                                gunakan tombol <strong>Pakai saran</strong> untuk menyamakan
                                dengan referensi. Klasifikasi hanya alat bantu pengisian dan
                                tidak disimpan pada aset. Daftar klasifikasi serta default per
                                kelompok diatur di menu <strong>Referensi Tarif</strong> oleh
                                Admin atau bagian Keuangan.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>UPK</strong></td>
                            <td>
                                Unit pengelola. Wajib dipilih. Untuk aset usaha air minum dalam kemasan
                                pilih <strong>UPK A M D K</strong>; pilihan ini yang memisahkan rekap
                                <em>Perumdam</em> dan <em>AMDK</em>.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Perolehan</strong></td>
                            <td>
                                Tanggal aset mulai dimiliki/dipakai (format tanggal pada kolom).
                                Tahun tanggal inilah yang menentukan kapan penyusutan dimulai.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Umur (tahun)</strong></td>
                            <td>
                                Masa manfaat fiskal dalam tahun penuh, mis. 4, 8, 10, atau 20.
                                Berupa <strong>dropdown</strong> yang isinya diambil dari
                                Referensi Tarif dan terisi otomatis mengikuti klasifikasi.
                                Nilai masih boleh diganti ke pilihan lain yang tersedia.
                                Nilai <strong>0</strong> berarti aset tidak disusutkan (mis. tanah).
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Tarif (% per tahun)</strong></td>
                            <td>
                                Tarif penyusutan, angka 0 sampai 100. Berupa <strong>dropdown</strong>
                                berisi tarif GL dan SM dari Referensi Tarif, terisi otomatis
                                mengikuti klasifikasi. Nilai masih boleh diganti ke pilihan lain
                                yang tersedia.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Metode</strong></td>
                            <td>
                                Diisi otomatis dari klasifikasi dan tidak dapat diubah manual.
                                <ul class="mb-0 pl-3">
                                    <li><strong>Garis Lurus (GL)</strong> &mdash; dasar penyusutan = harga perolehan.</li>
                                    <li><strong>Saldo Menurun (SM)</strong> &mdash; dasar penyusutan = nilai buku awal tahun.</li>
                                    <li><strong>Tidak disusutkan</strong> &mdash; penyusutan selalu 0 (tanah, aset yang belum dipakai).</li>
                                </ul>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Harga Perolehan</strong></td>
                            <td>
                                Nilai perolehan dalam rupiah. Boleh memakai titik ribuan
                                (mis. <em>1.250.000</em>) atau koma desimal (mis. <em>1.250.000,50</em>).
                                Tidak boleh negatif.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Hapus / Lepas</strong></td>
                            <td>
                                Isi bila aset dijual, dihibahkan, atau dihapus. Tidak boleh sebelum
                                tanggal perolehan. Pada tahun penghapusan nilai buku langsung menjadi
                                <strong>0</strong> tanpa penyusutan setengah tahun.
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Nilai Jual</strong></td>
                            <td>Harga jual bila aset dilepas. Boleh dikosongkan. Tidak memengaruhi penyusutan.</td>
                        </tr>
                        <tr>
                            <td><strong>Keterangan</strong></td>
                            <td>Catatan tambahan, mis. nomor bukti, lokasi, atau alasan penghapusan.</td>
                        </tr>
                    </tbody>
                </table>

                <h6 class="font-weight-bold text-primary">4. Aturan perhitungan yang dipakai sistem</h6>
                <ul class="mb-4">
                    <li>
                        Penyusutan dihitung per aset, per tahun, dengan pembulatan ke bawah
                        (seperti fungsi <em>ROUNDDOWN</em> di Excel).
                    </li>
                    <li>
                        Nilai buku tidak pernah turun di bawah <strong>Rp 1</strong> per aset
                        (nilai residu), kecuali aset dihapus.
                    </li>
                    <li>
                        <strong>Aset baru:</strong> bila tanggal perolehan berada pada tahun laporan,
                        penyusutan tahun itu = <strong>0</strong>; penyusutan dimulai tahun berikutnya.
                    </li>
                    <li>
                        <strong>Aset dilepas:</strong> bila tanggal hapus berada pada tahun laporan,
                        penyusutan tahun itu = <strong>0</strong> dan nilai buku = <strong>0</strong>.
                    </li>
                    <li>
                        Tahun terakhir umur: sisa nilai buku di atas Rp 1 disusutkan sekaligus
                        sehingga nilai buku menjadi Rp 1.
                    </li>
                    <li>
                        Aset yang sudah lewat umur tetapi masih bernilai buku hanya disusutkan
                        bila parameter <em>KoreksiResidual</em> bernilai <strong>YA</strong>.
                        Pada data impor 2025/2026 parameter ini <strong>TIDAK</strong>,
                        sehingga sisa nilai lewat umur tidak dihapusbukukan otomatis
                        (mengikuti file Excel DINAMIS).
                    </li>
                    <li>
                        Angka 2025 dan 2026 untuk data impor memakai nilai dari file Excel
                        (<em>MASTER</em> kolom <em>Peny 2026 (sumber)</em>), bukan dihitung ulang,
                        supaya sama persis dengan laporan yang sudah ada. Baris yang Anda
                        masukkan sendiri dihitung dengan aturan di atas.
                    </li>
                    <li>
                        Semua nilai rupiah pada layar dan hasil cetak dibulatkan ke satuan penuh
                        (tanpa angka di belakang koma), mengikuti format <em>#,##0</em> pada Excel.
                        Tarif tetap memakai desimal. Ekspor CSV tetap memuat nilai aslinya.
                    </li>
                </ul>

                <h6 class="font-weight-bold text-primary">5. Contoh pengisian</h6>
                <div class="row">
                    <div class="col-md-6">
                        <div class="card card-outline card-success">
                            <div class="card-header">
                                <strong>Contoh A &mdash; aset baru tahun 2026</strong>
                            </div>
                            <div class="card-body ab-kecil">
                                <table class="table table-sm mb-0">
                                    <tr><td>Kode Aset</td><td>AST-2996 (otomatis)</td></tr>
                                    <tr><td>Nama Aset</td><td>Pompa Submersible SB Karanganyar</td></tr>
                                    <tr><td>Golongan</td><td>Instalasi Pompa</td></tr>
                                    <tr><td>Kelompok</td><td>Pompa Air</td></tr>
                                    <tr><td>UPK</td><td>UPK Karanganyar</td></tr>
                                    <tr><td>Tanggal Perolehan</td><td>15-06-2026</td></tr>
                                    <tr><td>Umur</td><td>8</td></tr>
                                    <tr><td>Tarif</td><td>25</td></tr>
                                    <tr><td>Metode</td><td>Saldo Menurun (SM)</td></tr>
                                    <tr><td>Harga Perolehan</td><td>125.000.000</td></tr>
                                    <tr><td>Tanggal Hapus</td><td>(kosong)</td></tr>
                                </table>
                                <hr class="my-2">
                                <div class="text-muted">
                                    Hasil 2026: penyusutan 0, nilai buku 125.000.000.
                                    Penyusutan dimulai pada 2027.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card card-outline card-warning">
                            <div class="card-header">
                                <strong>Contoh B &mdash; aset dilepas tahun 2026</strong>
                            </div>
                            <div class="card-body ab-kecil">
                                <p class="mb-2">
                                    Buka aset yang akan dilepas melalui menu <strong>Asset</strong>,
                                    klik ikon pensil, lalu isi:
                                </p>
                                <table class="table table-sm mb-0">
                                    <tr><td>Tanggal Hapus</td><td>20-09-2026</td></tr>
                                    <tr><td>Nilai Jual</td><td>5.000.000 (bila ada)</td></tr>
                                    <tr><td>Keterangan</td><td>Dijual, bukti nomor ...</td></tr>
                                </table>
                                <hr class="my-2">
                                <div class="text-muted">
                                    Hasil 2026: penyusutan 0, akumulasi 0, nilai buku 0.
                                    Baris tetap tampil pada laporan sebagai aset dihapus.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <h6 class="font-weight-bold text-primary mt-2">6. Setelah data disimpan</h6>
                <ul class="mb-4">
                    <li>
                        Bila harga, tanggal, umur, tarif, metode, atau tanggal hapus diubah,
                        sistem menghapus hasil hitung dan jurnal mulai tahun berjalan,
                        lalu menghitung ulang. Tahun yang sudah ditutup tidak berubah.
                    </li>
                    <li>
                        Perubahan nama, golongan, atau UPK tidak mengubah nilai, tetapi susunan
                        jurnal akan disusun ulang.
                    </li>
                    <li>
                        Periksa hasilnya di menu <strong>Penyusutan</strong> dengan pencarian kode
                        atau nama aset, lalu di <strong>Jurnal Umum</strong>.
                    </li>
                    <li>
                        Bila ada kesalahan setelah tutup buku, minta Administrator melakukan
                        <strong>Batal Tutup Buku</strong> terlebih dahulu, baru perbaiki datanya.
                    </li>
                </ul>

                <h6 class="font-weight-bold text-primary">7. Hal yang sering ditanyakan</h6>
                <div class="mb-4">
                    <p class="mb-1"><strong>Mengapa ada aset yang tidak muncul di aplikasi lama?</strong></p>
                    <p class="text-muted">
                        Aplikasi baru memuat seluruh baris file sumber DINAMIS, termasuk aset yang
                        sudah habis disusutkan (nilai buku Rp 1). Aplikasi lama menyimpan hasil
                        perhitungan per tahun dan tidak selalu memuat aset yang sudah habis umur.
                        Nilai pada aplikasi baru tetap sama dengan file Excel.
                    </p>

                    <p class="mb-1"><strong>Mengapa penyusutan aset baru 0?</strong></p>
                    <p class="text-muted">
                        Sesuai kesepakatan, aset yang diperoleh pada tahun berjalan belum disusutkan
                        pada tahun itu. Mulai disusutkan penuh pada tahun berikutnya.
                    </p>

                    <p class="mb-1"><strong>Bolehkah mengubah data impor 2025/2026?</strong></p>
                    <p class="text-muted">
                        Boleh bila memang ada kesalahan, tetapi angka tahun berjalan akan dihitung
                        ulang dan jurnal berubah. Catat alasannya di kolom Keterangan agar jejaknya jelas.
                    </p>

                    <p class="mb-1"><strong>Mengapa pilihan Kelompok kosong di Daftar Aset?</strong></p>
                    <p class="text-muted">
                        Pilih <em>Golongan</em> terlebih dahulu. Daftar Kelompok hanya menampilkan
                        kelompok milik golongan tersebut supaya pilihannya tidak terlalu panjang.
                        Mengganti golongan akan mengosongkan pilihan kelompok dan memuat ulang daftar.
                    </p>

                    <p class="mb-1"><strong>Di mana melihat rekap Perumdam dan AMDK?</strong></p>
                    <p class="text-muted">
                        Menu <strong>Rekap Aset</strong> memiliki tombol <em>Perumdam</em> dan
                        <em>AMDK</em>. AMDK adalah aset dengan UPK <em>UPK A M D K</em>;
                        Perumdam adalah seluruh UPK lainnya.
                    </p>

                    <p class="mb-1"><strong>Di mana Rekap Detail dan Rekap UPK?</strong></p>
                    <p class="text-muted">
                        Buka menu <strong>Rekap Aset</strong>, lalu pilih tombol <em>Rekap Detail</em>
                        atau <em>Rekap UPK</em>. Susunannya mengikuti lembar <em>REKAP DETAIL</em> dan
                        <em>REKAP UPK</em> pada file Excel DINAMIS: judul golongan, rincian per UPK,
                        sub total, baris <em>Lainnya</em>, dan total. Keduanya bisa disaring per unit
                        (Semua / Perumdam / AMDK) dan dicetak.
                    </p>

                    <p class="mb-1"><strong>Bagaimana cara mencetak laporan penyusutan untuk auditor atau Perumdam?</strong></p>
                    <p class="text-muted">
                        Gunakan menu <strong>Penyusutan Laporan</strong> (tombol di halaman Penyusutan atau
                        menu samping), <u>bukan</u> menu <strong>Penyusutan</strong>. Pilih
                        <em>Lihat Semua Aset</em> untuk seluruh golongan, atau buka golongan &rarr; kelompok
                        lalu tekan <strong>Cetak</strong> pada kelompok yang diinginkan. Hasil PDF-nya
                        berjudul <em>Perhitungan Penyusutan Fiskal</em> dan susunannya mengikuti format
                        aplikasi lama serta lembar Excel per golongan, sehingga siap dilampirkan ke auditor
                        maupun laporan Perumdam. Menu <strong>Penyusutan</strong> tetap dipakai untuk
                        memeriksa angka per aset dan Ekspor CSV, bukan untuk cetak laporan resmi.
                    </p>

                    <p class="mb-1"><strong>Mengapa tombol Cetak tidak aktif?</strong></p>
                    <p class="text-muted">
                        Cetak PDF dibatasi 900 baris per berkas. Tombol Cetak baru aktif setelah
                        salah satu saringan dipilih (golongan, kelompok, UPK, metode, atau kata kunci)
                        dan jumlah barisnya tidak lebih dari 900. Untuk data yang lebih besar,
                        gunakan <strong>Ekspor CSV</strong> atau persempit saringan.
                    </p>
                </div>

                <h6 class="font-weight-bold text-primary">8. Referensi tarif</h6>
                <p class="ab-kecil text-muted mb-2">
                    Menu <strong>Referensi Tarif</strong> memuat tujuh klasifikasi dari
                    SK Direktur No. 188/35/430.12/2022. Nilai di halaman itu menjadi sumber
                    pengisian otomatis <em>umur, tarif, dan metode</em> pada form Tambah/Sunting
                    Aset; data aset lama dan laporan tidak berubah bila referensi disunting.
                    Admin dan bagian Keuangan boleh mengubah, Auditor hanya dapat melihat.
                </p>
                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm ab-tabel mb-2">
                        <thead>
                            <tr>
                                <th style="width:300px">Klasifikasi</th>
                                <th class="text-right">Masa manfaat</th>
                                <th class="text-right">Tarif GL</th>
                                <th class="text-right">Tarif SM</th>
                                <th>Metode</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td>Tanah dan Hak Atas Tanah</td><td class="text-right">0</td><td class="text-right">0%</td><td class="text-right">&mdash;</td><td>Tidak disusutkan</td></tr>
                            <tr><td>Bangunan Permanen</td><td class="text-right">20</td><td class="text-right">5%</td><td class="text-right">&mdash;</td><td>Garis lurus</td></tr>
                            <tr><td>Bangunan Non Permanen</td><td class="text-right">10</td><td class="text-right">10%</td><td class="text-right">&mdash;</td><td>Garis lurus</td></tr>
                            <tr><td>Bukan Bangunan &mdash; Kelompok 1</td><td class="text-right">4</td><td class="text-right">25%</td><td class="text-right">50%</td><td>Saldo menurun</td></tr>
                            <tr><td>Bukan Bangunan &mdash; Kelompok 2</td><td class="text-right">8</td><td class="text-right">12,5%</td><td class="text-right">25%</td><td>Saldo menurun</td></tr>
                            <tr><td>Bukan Bangunan &mdash; Kelompok 3</td><td class="text-right">16</td><td class="text-right">6,25%</td><td class="text-right">12,5%</td><td>Saldo menurun</td></tr>
                            <tr><td>Bukan Bangunan &mdash; Kelompok 4</td><td class="text-right">20</td><td class="text-right">5%</td><td class="text-right">10%</td><td>Saldo menurun</td></tr>
                        </tbody>
                    </table>
                </div>
                <ul class="ab-kecil text-muted mb-4">
                    <li>Ambang kapitalisasi <strong>Rp1.000.000</strong>.</li>
                    <li>Metode <strong>SM</strong> memakai kolom <em>Tarif SM</em>; metode <strong>GL</strong> memakai kolom <em>Tarif GL</em>.</li>
                    <li>Bagian <em>Klasifikasi default per kelompok</em> menentukan pilihan awal saat Golongan + Kelompok dipilih di form aset.</li>
                </ul>

            </div>
        </div>
    </div>
</section>
</div>

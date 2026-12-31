<aside class="main-sidebar sidebar-light-primary elevation-4">

    <a href="#" class="brand-link" style="text-decoration: none;">
        <img src="<?= base_url('assets') ?>/img/logo_ijen_tirta.png" alt="ijen Logo" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-bold text-primary">IJEN TIRTA</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <!-- <div class="image">
                <img src="<?= base_url('assets') ?>/dist/img/avatar5.png" class="img-circle elevation-2" alt="User Image">
            </div> -->
            <div class="info">
                <a class="d-block" data-toggle="collapse" href="#user" style="text-decoration: none;"><?= $this->session->userdata('nama_lengkap'); ?></a>
            </div>
        </div>
        <div class="collapse" id="user">
            <ul class="nav nav-pills nav-sidebar flex-column">
                <li class="nav-item">
                    <a href="<?= base_url('setting/password') ?>" class="nav-link">
                        <i class="nav-icon fas fa-key"></i>
                        <p>Ganti Password</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="" class="nav-link">
                        <i class="nav-icon fas fa-bookmark"></i>
                        <p>Profil</p>
                    </a>
                </li>
            </ul>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <?php if ($this->session->userdata('bagian') != 'Auditor') : ?>
                    <!-- Menu Aset dan Penyusutan (lama) - dinonaktifkan sementara; hapus pembuka dan penutup komentar ini untuk mengaktifkan kembali.
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-warehouse"></i>
                            <p>
                                Aset dan Penyusutan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <?php /* Menu Rekap Penyusutan */ ?>
                            <li class="nav-item">
                                <a href="<?= base_url('dashboard_asset') ?>" class="nav-link">
                                    <i class="fas fa-tachometer-alt nav-icon"></i>
                                    <p>Rekap Penyusutan</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="<?= base_url('penyusutan') ?>" class="nav-link">
                                    <i class="fas fa-table nav-icon"></i>
                                    <p>Total Penyusutan</p>
                                </a>
                            </li>
                            <?php /* Submenu Detail Penyusutan */ ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-box nav-icon"></i>
                                    <p>Detail Penyusutan <i class="right fas fa-angle-left"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/tanah') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Tanah</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/bangunan') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Bangunan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/sumber') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Sumber</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/pompa') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Pompa</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/olah_air') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Pengolahan Air</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/trans_dist') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Trans & Dist</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/peralatan') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Peralatan & Perlk</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/kendaraan') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Kendaraan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('penyusutan/inventaris') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Inventaris</p>
                                        </a></li>
                                </ul>
                            </li>
                            <?php /* Menu Jurnal dan Amortisasi */ ?>
                            <li class="nav-item">
                                <a href="<?= base_url('jurnal') ?>" class="nav-link">
                                    <i class="fas fa-paper-plane nav-icon"></i>
                                    <p>Jurnal Umum</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('amortisasi') ?>" class="nav-link">
                                    <i class="fas fa-dollar-sign nav-icon"></i>
                                    <p>Amortisasi</p>
                                </a>
                            </li>
                            <?php /* Menu Daftar dan Detail Asset */ ?>
                            <li class="nav-item">
                                <a href="<?= base_url('asset/asset_semua') ?>" class="nav-link">
                                    <i class="fas fa-chart-pie nav-icon"></i>
                                    <p>Daftar Semua Asset</p>
                                </a>
                            </li>
                            <?php /* Submenu Detail Asset */ ?>
                            <li class="nav-item has-treeview">
                                <a href="#" class="nav-link">
                                    <i class="fas fa-copy nav-icon"></i>
                                    <p>Detail Asset <i class="right fas fa-angle-left"></i></p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Tanah</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/sumber') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Sumber</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/pompa') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Pompa</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/olah_air') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Pengolahan Air</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/trans_dist') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Ins Trans & Dist</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/bangunan') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Bangunan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/peralatan') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Peralatan & Perlk</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/kendaraan') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Kendaraan</p>
                                        </a></li>
                                    <li class="nav-item"><a href="<?= base_url('asset_rekap/inventaris') ?>" class="nav-link"><i class="far fa-circle nav-icon"></i>
                                            <p>Inventaris</p>
                                        </a></li>
                                </ul>
                            </li>

                        </ul>
                    </li>
                    -->

                    <!-- Menu Penyusutan -->
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-calculator"></i>
                            <p>
                                Asset & Penyusutan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/asset') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Daftar Aset</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/asset_rekap') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rekap Aset</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/penyusutan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penyusutan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/amortisasi') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Amortisasi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/jurnal') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Jurnal</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/tutup_buku') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Tutup Buku</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/referensi') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Referensi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('asset_baru/panduan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Panduan</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-receipt"></i>
                            <p>
                                Laporan Keuangan
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/neraca'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Neraca</p>
                                </a>
                            </li>
                            <!-- <li class="nav-item">
                            <a href="<?= base_url('lap_keuangan/lr_saketap'); ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>LR SAK ETAP</p>
                            </a>
                        </li> -->
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/lr_sak_ep'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>LR SAK EP</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/perubahan_ekuitas'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>PERUBAHAN EKUITAS</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/arus_kas'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Arus Kas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>LK Arus Kas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/penjelasan'); ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penjelasan</p>
                                </a>
                            </li>
                            <!-- <li class="nav-item">
                            <a href="<?= base_url('lap_keuangan/asset_tetap') ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Asset Tetap</p>
                            </a>
                        </li> -->
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/asset_tetap_baru') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Asset Tetap</p>
                                </a>
                            </li>
                            <!-- <li class="nav-item">
                            <a href="<?= base_url('lap_keuangan/peny_piutang') ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Perhitungan Piutang</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= base_url('lap_keuangan/peny_piutang/hitung_piutang') ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Penyisihan Piutang</p>
                            </a>
                        </li> -->
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/peny_piutang_baru') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Peny. Piutang</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/persediaan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Persediaan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/hutang') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Hutang</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/ekuitas') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Ekuitas</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/pendapatan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pendapatan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/beban') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Beban</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/beban_pajak') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Beban Pajak</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/penghasilan_komp_lain') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Penghasilan Komp. Lain</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('lap_keuangan/keuntungan_kerugian_luar_biasa') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Keunt. (Kerugian) Luar Biasa</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-globe"></i>
                            <p>
                                Evaluasi SPAM
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('dashboard_publik') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Rekap Penilaian</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('evkin_pupr') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>KemenPUPR</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('evkin_permendagri') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Permendagri 47 th 99</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-coins"></i>
                                    <p>
                                        Keuangan
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('keuangan/modal_pemda') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Penyertaan Modal</p>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('keuangan/hibah') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Modal Hibah</p>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('keuangan/modal_ybds') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Modal YBDS</p>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('keuangan/kejadian_penting') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Kejadian Penting</p>
                                        </a>
                                    </li>
                                </ul>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('keuangan/aspek_ops') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Aspek Ops & Adm</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-file"></i>
                                    <p>
                                        Umum
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('umum/pelatihan') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Pelatihan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('umum/kerjasama') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Kerjasama</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('umum/pegawai') ?>" class="nav-link">
                                            <i class="nav-icon fas fa-user"></i>
                                            <p>
                                                Data Pegawai
                                            </p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-bullhorn"></i>
                                    <p>
                                        Langganan
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('langganan/cak_layanan') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Cakupan Layanan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('langganan/data_pengaduan') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Data Pengaduan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('langganan/tambah_sr') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Penambahan SR</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('langganan/rincian_pendapatan') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Rincian Pend. Kec</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('langganan/efek_tagih') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Efektifitas Penagihan</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('langganan/pendapatan') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Pendapatan & Tarif</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-tools"></i>
                                    <p>
                                        Pemeliharaan
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="<?= base_url('pelihara/water_meter'); ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Water Meter</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('pelihara/tekanan_air'); ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Data Tekanan Air</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('pelihara/jam_ops'); ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Jam Operasional</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('pelihara/sb_mag') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Sumur & Sumber</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('pelihara/kualitas_air') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Data Uji Kualitas</p>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a href="<?= base_url('pelihara/kapasitas_produksi') ?>" class="nav-link">
                                            <i class="far fa-circle nav-icon"></i>
                                            <p>Kapasitas Produksi</p>
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
                <?php if ($this->session->userdata('bagian') == 'Administrator') : ?>
                    <!-- <li class="nav-item has-treeview">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-chart-line"></i>
                            <p>
                                Evaluasi Kinerja UPK
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('evaluasi/dashboard') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Dashboard Kinerja</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('evaluasi/target_rkap') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Target RKAP</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('evaluasi/realisasi') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Realisasi Bulanan</p>
                                </a>
                            </li>
                        </ul>
                    </li> -->
                    <!-- Menu Evaluasi UPK lama (modul spi) dinonaktifkan dari sidebar.
                         File dan data lama tetap disimpan, tidak dihapus. -->
                    <!--
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-exclamation-triangle"></i>
                            <p>
                                Evaluasi UPK
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('spi/hasil_evaluasi') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Hasil Evaluasi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('spi/aspek_teknik') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Aspek Teknik</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('spi/aspek_admin') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Aspek Administrasi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('spi/aspek_koordinasi') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Aspek Koordinasi</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('spi/tindak_lanjut') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>
                                        Tindak Lanjut
                                    </p>
                                </a>
                            </li>
                            <li class="nav-item">
                            <a href="<?= base_url('spi/pengaturan') ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>
                                    Pengaturan
                                </p>
                            </a>
                        </li>
                        </ul>
                    </li>
                    -->
                    <li class="nav-item has-treeview">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-chart-bar"></i>
                            <p>
                                Evaluasi UPK
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('monev/dashboard') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Dashboard Kinerja</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/perkembangan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Perkembangan UPK</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/perbandingan_bulanan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Perbandingan Bulanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/target') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Target RKAP</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/evaluasi') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Evaluasi UPK</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/review') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Review &amp; Persetujuan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/laporan/bulanan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Bulanan</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/laporan/perbandingan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Perbandingan UPK</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/laporan/kumulatif') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Laporan Kumulatif</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/master') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Master &amp; Periode</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="<?= base_url('monev/master/raport') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Raport Pengisian UPK</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                <?php endif; ?>
                <?php if (in_array($this->session->userdata('bagian'), ['Keuangan', 'Auditor'], true)) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url('monev/perbandingan_bulanan') ?>" class="nav-link">
                            <i class="nav-icon fas fa-exchange-alt"></i>
                            <p>Perbandingan Bulanan</p>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-shield-alt"></i>
                        <p>
                            Man. Risiko
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('manrisk/dashboard') ?>" class="nav-link">
                                <i class="fas fa-tachometer-alt nav-icon"></i>
                                <p>Dashboard MR</p>
                            </a>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-project-diagram"></i>
                                <p>
                                    Proses Man. Risiko
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/objektif') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Obyektif/Sasaran</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/komunikasi') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Komunikasi</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/lingkup') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Lingkup &amp; Konteks </p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/register') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Identifikasi Risiko</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/analisa') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Analisis Risiko</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/evaluasi') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Evaluasi Risiko</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/perlakuan') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Perlakuan Risiko</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/assessment') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Risk Assessment</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/monitoring') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Peninjauan</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/laporan') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Pelaporan</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/matrik') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Matriks Risiko</p>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item has-treeview">
                            <a href="#" class="nav-link">
                                <i class="fas fa-book nav-icon"></i>
                                <p>
                                    Panduan
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/panduan/pengisian') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Panduan Pengisian</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/checklist') ?>" class="nav-link">
                                        <i class="fas fa-clipboard-list nav-icon"></i>
                                        <p>Checklist &amp; Target</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/status') ?>" class="nav-link">
                                        <i class="fas fa-users nav-icon"></i>
                                        <p>Status per UPK</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/panduan') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Petunjuk Penggunaan</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/import') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Impor Risk Register</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/salin_tahun') ?>" class="nav-link">
                                        <i class="fas fa-copy nav-icon"></i>
                                        <p>Salin Tahun</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/pengaturan') ?>" class="nav-link">
                                        <i class="fas fa-cog nav-icon"></i>
                                        <p>Pengaturan</p>
                                    </a>
                                </li>
                                <!-- <li class="nav-item">
                                    <a href="<?= base_url('manrisk/pengaturan/pic') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>PIC</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/pengaturan/ttd') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Petugas TTD</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/pengaturan/owner') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Risk Owner</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/pengaturan/proses') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Proses</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/pengaturan/kategori') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Kategori</p>
                                    </a>
                                </li>
                                <li class="nav-item">
                                    <a href="<?= base_url('manrisk/pengaturan/tingkat') ?>" class="nav-link">
                                        <i class="far fa-circle nav-icon"></i>
                                        <p>Skala Level</p>
                                    </a>
                                </li> -->
                            </ul>
                        </li>
                    </ul>
                </li>
                <!-- <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-medkit"></i>
                        <p>
                            Man. Risiko Lama
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('risiko/dashboard') ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Dashboard</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('risiko/profil_risiko') ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Profil Risiko</p>
                            </a>
                        </li>
                    </ul>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= base_url('risiko/matrik_risiko') ?>" class="nav-link">
                                <i class="far fa-circle nav-icon"></i>
                                <p>Matrik Risiko</p>
                            </a>
                        </li>
                    </ul>
                    <?php if ($this->session->userdata('bagian') != 'Auditor') : ?>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('risiko/pengaturan') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Pengaturan</p>
                                </a>
                            </li>
                        </ul>
                    <?php endif; ?>
                </li> -->
                <li class="nav-item">
                    <a href="<?= base_url('arsip') ?>" class="nav-link">
                        <i class="nav-icon fas fa-archive"></i>
                        <p>
                            Ruang Arsip
                        </p>
                    </a>
                </li>
                <?php if ($this->session->userdata('bagian') == 'Administrator') : ?>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon fas fa-tools"></i>
                            <p>
                                Setting
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="<?= base_url('setting/daftar_user') ?>" class="nav-link">
                                    <i class="far fa-circle nav-icon"></i>
                                    <p>Daftar User</p>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a href="<?= base_url('backup') ?>" class="nav-link">
                            <i class="nav-icon fas fa-database"></i>
                            <p>Backup & Restore</p>
                        </a>
                    </li>
                <?php endif; ?>
                <li class="nav-item" data-toggle="modal" data-target="#logoutModal">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>
                            Logout
                            <!-- <span class="right badge badge-danger">New</span> -->
                        </p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
<div class="content-wrapper">
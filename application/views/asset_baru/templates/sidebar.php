<?php
$aktif = $this->uri->segment(2);
$menu = array(
    'asset'       => array('Asset', 'Daftar Aset Tetap', 'fas fa-boxes', 'asset_baru/asset'),
    'asset_rekap' => array('Asset Rekap', 'Rekap Aset', 'fas fa-chart-pie', 'asset_baru/asset_rekap'),
    'penyusutan'  => array('Penyusutan', 'Penyusutan', 'fas fa-table', 'asset_baru/penyusutan'),
    'penyusutan_detail' => array('Penyusutan Laporan', 'Laporan', 'fas fa-sitemap', 'asset_baru/penyusutan_detail'),
    'amortisasi'  => array('Amortisasi', 'Amortisasi', 'fas fa-dollar-sign', 'asset_baru/amortisasi'),
    'jurnal'      => array('Jurnal Umum', 'Jurnal Umum', 'fas fa-paper-plane', 'asset_baru/jurnal'),
    'tutup_buku'  => array('Tutup Buku', 'Tutup Buku', 'fas fa-lock', 'asset_baru/tutup_buku'),
    'referensi'   => array('Referensi Tarif', 'Referensi Tarif', 'fas fa-tags', 'asset_baru/referensi'),
    'panduan'     => array('Panduan Pengisian', 'Petunjuk', 'fas fa-book', 'asset_baru/panduan'),
);
?>
<aside class="main-sidebar sidebar-light-primary elevation-4">

    <a href="<?= base_url('asset_baru/asset') ?>" class="brand-link" style="text-decoration: none;">
        <img src="<?= base_url('assets') ?>/img/logo_ijen_tirta.png" alt="Ijen Tirta" class="brand-image img-circle elevation-3">
        <span class="brand-text font-weight-bold text-primary">IJEN TIRTA</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <span class="d-block"><?= html_escape($this->session->userdata('nama_lengkap')) ?></span>
                <small class="text-muted"><?= html_escape($this->session->userdata('bagian')) ?></small>
            </div>
        </div>

        <div class="px-3 pb-2">
            <label class="mb-1 ab-kecil text-muted">Tahun Laporan</label>
            <form action="<?= current_url() ?>" method="get">
                <?php foreach ($_GET as $k => $v) : ?>
                    <?php if ($k !== 'tahun' && is_scalar($v)) : ?>
                        <input type="hidden" name="<?= html_escape($k) ?>" value="<?= html_escape($v) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <select name="tahun" class="form-control form-control-sm" onchange="this.form.submit()">
                    <?php foreach ($daftar_tahun as $t) : ?>
                        <option value="<?= (int) $t ?>" <?= ((int) $t === (int) $tahun_lap) ? 'selected' : '' ?>>
                            <?= (int) $t ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </div>

        <nav class="mt-1">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">

                <li class="nav-header ab-kecil">PENYUSUTAN ASET</li>

                <?php foreach ($menu as $kunci => $m) : ?>
                    <li class="nav-item">
                        <a href="<?= base_url($m[3]) ?>" class="nav-link <?= $aktif === $kunci ? 'active' : '' ?>">
                            <i class="nav-icon <?= $m[2] ?>"></i>
                            <p><?= $m[0] ?></p>
                        </a>
                    </li>
                <?php endforeach; ?>

                <li class="nav-header ab-kecil mt-2">APLIKASI LAMA</li>
                <li class="nav-item">
                    <a href="<?= base_url('dashboard_asset') ?>" class="nav-link">
                        <i class="nav-icon fas fa-undo"></i>
                        <p>Kembali ke Menu Lama</p>
                    </a>
                </li>

            </ul>
        </nav>
    </div>
</aside>

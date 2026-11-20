<nav class="main-header navbar navbar-expand navbar-white navbar-light">

    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <span class="nav-link font-weight-bold">Penyusutan Aset <?= (int) $tahun_lap ?></span>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item mr-2">
            <form class="form-inline" action="<?= current_url() ?>" method="get">
                <?php foreach ($_GET as $k => $v) : ?>
                    <?php if ($k !== 'tahun' && is_scalar($v)) : ?>
                        <input type="hidden" name="<?= html_escape($k) ?>" value="<?= html_escape($v) ?>">
                    <?php endif; ?>
                <?php endforeach; ?>
                <label class="mr-2 mb-0 ab-kecil text-muted" for="pilih_tahun">Tahun Laporan</label>
                <select id="pilih_tahun" name="tahun" class="form-control form-control-sm" onchange="this.form.submit()">
                    <?php foreach ($daftar_tahun as $t) : ?>
                        <option value="<?= (int) $t ?>" <?= ((int) $t === (int) $tahun_lap) ? 'selected' : '' ?>>
                            <?= (int) $t ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </li>
        <li class="nav-item d-none d-md-block">
            <a class="nav-link" href="<?= base_url('asset_baru/asset_rekap') ?>" title="Kembali ke aplikasi lama">
                <i class="fas fa-undo"></i>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal" title="Keluar">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </li>
    </ul>

</nav>
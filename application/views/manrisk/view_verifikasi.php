<?php
/**
 * Antrean verifikasi analisa risiko (Administrator & Auditor).
 *
 * Auditor bersifat baca-saja: tombol keputusan hanya muncul untuk
 * Administrator pada halaman detail.
 */
$badgeStatus = function ($status) {
    $peta = [
        'DRAFT'     => ['secondary', 'Draft'],
        'DIAJUKAN'  => ['warning', 'Menunggu'],
        'DISETUJUI' => ['success', 'Disetujui'],
        'DITOLAK'   => ['danger', 'Ditolak'],
    ];
    if ($status === null || $status === '') {
        return '<span class="badge badge-light">Belum ada</span>';
    }
    $p = isset($peta[$status]) ? $peta[$status] : ['secondary', $status];
    return '<span class="badge badge-' . $p[0] . '">' . html_escape($p[1]) . '</span>';
};
$labelStatus = [
    'menunggu' => 'Menunggu Verifikasi',
    'inherent' => 'Menunggu Inherent',
    'residual' => 'Menunggu Residual',
    'ditolak'  => 'Ditolak / Perlu Perbaikan',
    'semua'    => 'Semua',
];
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner"><h3><?= (int) $hitung['menunggu'] ?></h3><p>Menunggu Verifikasi</p></div>
                    <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner"><h3><?= (int) $hitung['inherent'] ?></h3><p>Inherent Menunggu</p></div>
                    <div class="icon"><i class="fas fa-fire"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner"><h3><?= (int) $hitung['residual'] ?></h3><p>Residual Menunggu</p></div>
                    <div class="icon"><i class="fas fa-shield-alt"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner"><h3><?= (int) $hitung['disetujui'] ?></h3><p>Lengkap Disetujui</p></div>
                    <div class="icon"><i class="fas fa-check-double"></i></div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <form method="get" action="<?= base_url('manrisk/verifikasi') ?>" class="form-inline">
                    <div class="form-group mr-2 mb-2">
                        <label for="f_thn" class="mr-2">Tahun</label>
                        <select name="tahun" id="f_thn" class="form-control" onchange="this.form.submit()">
                            <?php $this->load->view('manrisk/_tahun_options', ['daftar_tahun' => $daftar_tahun, 'tahun' => $tahun]); ?>
                        </select>
                    </div>
                    <?php if ($akses_semua) : ?>
                        <div class="form-group mr-2 mb-2">
                            <label for="f_upk" class="mr-2">Unit</label>
                            <select name="id_upk" id="f_upk" class="form-control">
                                <option value="">Semua</option>
                                <?php foreach ($unit_list as $u) : ?>
                                    <option value="<?= $u->id_bagian ?>" <?= isset($filter['id_upk']) && (string) $filter['id_upk'] === (string) $u->id_bagian ? 'selected' : '' ?>>
                                        <?= html_escape($u->nama_bagian) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="form-group mr-2 mb-2">
                        <label for="f_status" class="mr-2">Tampilkan</label>
                        <select name="status" id="f_status" class="form-control">
                            <?php foreach ($labelStatus as $k => $label) : ?>
                                <option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= html_escape($label) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="neumorphic-button mb-2"><i class="fas fa-filter"></i> Tampilkan</button>
                    <a href="<?= base_url('manrisk/verifikasi') ?>" class="neumorphic-button mb-2 ml-2"><i class="fas fa-undo"></i> Reset</a>
                </form>
            </div>
        </div>

        <div class="row align-items-center mb-2">
            <div class="col-md-8">
                <h4 class="mb-0"><?= strtoupper($title) ?> <?= $tahun ?></h4>
                <small class="text-muted">
                    <?= count($daftar) ?> risiko &middot; <?= html_escape(isset($labelStatus[$status]) ? $labelStatus[$status] : $status) ?>
                    &middot; hanya Administrator yang dapat menyetujui/menolak.
                </small>
            </div>
            <div class="col-md-4 text-md-right">
                <a href="<?= base_url('manrisk/register?tahun=' . (int) $tahun) ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-list"></i> Risk Register
                </a>
            </div>
        </div>

        <div class="card card-outline card-primary">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover" id="tabel_verifikasi" style="width:100%">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode</th>
                            <th>Risiko</th>
                            <th>Unit</th>
                            <th class="text-center">Inherent</th>
                            <th class="text-center">Status Inherent</th>
                            <th class="text-center">Residual</th>
                            <th class="text-center">Status Residual</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$daftar) : ?>
                            <tr><td colspan="8" class="text-center text-muted py-4">Belum ada risiko yang ditandai diproses (atau tidak sesuai filter). <a href="<?= base_url('manrisk/register') ?>">Tandai di Register</a>.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($daftar as $r) : ?>
                            <tr>
                                <td><strong><?= html_escape($r->kode_risiko) ?></strong></td>
                                <td><?= html_escape($r->risiko) ?></td>
                                <td><small><?= html_escape($r->nama_bagian ?: '-') ?></small></td>
                                <td class="text-center">
                                    <?= $r->nilai_inherent !== null
                                        ? (int) $r->inherent_l . ' &times; ' . (int) $r->inherent_d . ' = <strong>' . (int) $r->nilai_inherent . '</strong>'
                                        : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td class="text-center"><?= $badgeStatus($r->status_inherent) ?></td>
                                <td class="text-center">
                                    <?= $r->nilai_residual !== null
                                        ? (int) $r->residual_l . ' &times; ' . (int) $r->residual_d . ' = <strong>' . (int) $r->nilai_residual . '</strong>'
                                        : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td class="text-center"><?= $badgeStatus($r->status_residual) ?></td>
                                <td class="text-center text-nowrap">
                                    <a href="<?= base_url('manrisk/verifikasi/detail/' . $r->id_register) ?>"
                                       class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-search"></i> Periksa
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#tabel_verifikasi').DataTable({
        responsive: true,
        pageLength: 25,
        order: [[0, 'asc']],
        language: {
            search: "Cari:", lengthMenu: "Tampilkan _MENU_",
            info: "Menampilkan _START_ - _END_ dari _TOTAL_",
            infoEmpty: "Belum ada data", infoFiltered: "(disaring dari _MAX_)",
            zeroRecords: "Tidak ada data yang cocok",
            paginate: {first: "Awal", last: "Akhir", next: "&raquo;", previous: "&laquo;"}
        }
    });
});
</script>

<?php

/**
 * Daftar status analisis L x D seluruh risiko pada tahun berjalan.
 */
$warna = [];
foreach ($tingkat as $t) {
    $warna[$t->nama_tingkat] = $t->warna;
}
$skalaTeks = [];
foreach ($tingkat as $t) {
    $skalaTeks[] = $t->nama_tingkat . ' ' . $t->skor_min . '-' . $t->skor_max;
}
$skalaTeks = implode(', ', $skalaTeks);
$badge = function ($level) use ($warna) {
    if ($level === null || $level === '') {
        return '<span class="badge badge-secondary">belum</span>';
    }
    $w = isset($warna[$level]) ? $warna[$level] : '#6c757d';
    return '<span class="badge" style="background-color:' . $w . ';color:#fff">' . html_escape($level) . '</span>';
};
$bolehIsi = !empty($boleh_isi);
$bolehVerif = !empty($boleh_verifikasi);
$tampilSkorLevel = function ($nilai, $level) use ($badge) {
    if ($nilai === null || $nilai === '') {
        return '<span class="text-muted">—</span>';
    }
    return '<strong>' . (int) $nilai . '</strong> ' . $badge($level);
};
$tampilEfektivitas = function ($ef) {
    $ef = trim((string) $ef);
    if (!in_array($ef, ['TE', 'KE', 'E'], true)) {
        return '<span class="text-muted">—</span>';
    }
    $kelas = $ef === 'E' ? 'badge-success' : ($ef === 'KE' ? 'badge-warning' : 'badge-danger');
    // Cukup singkatan TE/KE/E — kepanjangannya sudah ada di kepala kolom
    // dan tooltip, supaya kolom tetap ringkas mengikuti Formulir BPKP.
    return '<span class="badge ' . $kelas . '" title="' . ($ef === 'E' ? 'Efektif' : ($ef === 'KE' ? 'Kurang Efektif' : 'Tidak Efektif')) . '">' . $ef . '</span>';
};
$total = count($daftar);
$belum = $total - $teranalisa;
$persen = $total ? round($teranalisa * 100 / $total) : 0;
$cetakUrl = base_url('manrisk/analisa/cetak_pdf') . '?'
    . http_build_query(array_filter((array) $filter, function ($v) {
        return $v !== '' && $v !== null;
    }));
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <!-- ============== RINGKASAN ============== -->
        <div class="row">
            <div class="col-lg-3 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $total ?></h3>
                        <p>Total Risiko</p>
                    </div>
                    <div class="icon"><i class="fas fa-clipboard-list"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= $teranalisa ?></h3>
                        <p>Sudah Dianalisis</p>
                        <small><?= (int) $terverifikasi ?> terverifikasi</small>
                    </div>
                    <div class="icon"><i class="fas fa-check-double"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= $belum ?></h3>
                        <p>Belum Dianalisis</p>
                    </div>
                    <div class="icon"><i class="fas fa-hourglass-half"></i></div>
                </div>
            </div>
            <div class="col-lg-3 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= $persen ?>%</h3>
                        <p>Kelengkapan Analisa</p>
                    </div>
                    <div class="icon"><i class="fas fa-chart-line"></i></div>
                </div>
            </div>
        </div>

        <!-- ============== FILTER ============== -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <form method="get" action="<?= base_url('manrisk/analisa') ?>" class="form-inline">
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
                        <label for="f_kat" class="mr-2">Kategori</label>
                        <select name="id_kategori" id="f_kat" class="form-control">
                            <option value="">Semua</option>
                            <?php foreach ($kategori_list as $k) : ?>
                                <option value="<?= $k->id_kategori ?>" <?= isset($filter['id_kategori']) && (string) $filter['id_kategori'] === (string) $k->id_kategori ? 'selected' : '' ?>>
                                    <?= html_escape($k->nama_kat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_sts" class="mr-2">Status</label>
                        <select name="status_risiko" id="f_sts" class="form-control">
                            <option value="">Semua</option>
                            <?php foreach (['AKTIF', 'SELESAI', 'NONAKTIF'] as $s) : ?>
                                <option value="<?= $s ?>" <?= isset($filter['status_risiko']) && $filter['status_risiko'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <input type="text" name="q" class="form-control" placeholder="cari kode / risiko" value="<?= html_escape(isset($filter['q']) ? $filter['q'] : '') ?>">
                    </div>

                    <button type="submit" class="neumorphic-button mb-2"><i class="fas fa-filter"></i> Tampilkan</button>
                    <a href="<?= base_url('manrisk/analisa') ?>" class="neumorphic-button mb-2 ml-2"><i class="fas fa-undo"></i> Reset</a>

                    <?php if ($akses_semua && $boleh_tulis) : ?>
                        <a href="<?= base_url('manrisk/analisa/periksa') ?>" class="neumorphic-button mb-2 ml-2" onclick="return confirm('Jalankan pemeriksaan invarian L×D pada seluruh analisa?');">
                            <i class="fas fa-clipboard-check"></i> Periksa Invarian
                        </a>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- ============== JUDUL ============== -->
        <div class="row align-items-center mb-2">
            <div class="col-md-8">
                <h4 class="mb-0"><?= strtoupper($title) ?> <?= $tahun ?></h4>
                <small class="text-muted">
                    Skor <strong>L &times; D</strong> (1&ndash;5) &rarr; 1&ndash;25 &middot;
                    <?= count($tingkat) ?> level: <?= html_escape($skalaTeks) ?>.
                </small>
            </div>
            <div class="col-md-4 text-md-right">
                <a href="<?= $cetakUrl ?>" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm" title="Buka PDF A4 landscape (Dompdf), sesuai filter saat ini">
                    <i class="fas fa-file-pdf"></i> Cetak / PDF
                </a>
                <a href="<?= base_url('manrisk/register') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-list"></i> Risk Register
                </a>
                <?php if (!empty($boleh_verifikasi)) : ?>
                    <a href="<?= base_url('manrisk/verifikasi?tahun=' . (int) $tahun . '&status=menunggu') ?>" class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-clipboard-check"></i> Verifikasi
                    </a>
                <?php endif; ?>
            </div>
        </div>

        <!-- ============== TABEL ============== -->
        <div class="card card-outline card-primary">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover" id="tabel_analisa" style="width:100%">
                    <!-- Kepala tabel mengikuti Formulir Profil Risiko BPKP:
                         Pengendalian yang Ada (Uraian | Desain A/T | Efektivitas
                         TE/KE/E), lalu Inherent dan Residual masing-masing
                         satu kolom berisi Skor (Level). Status verifikasi
                         residual tidak ditampilkan di daftar ini. -->
                    <thead class="thead-light">
                        <tr>
                            <th rowspan="2" class="align-middle">Kode</th>
                            <th rowspan="2" class="align-middle">Risiko</th>
                            <th rowspan="2" class="align-middle">Unit</th>
                            <th colspan="3" class="text-center">Pengendalian yang Ada</th>
                            <th rowspan="2" class="text-center align-middle">Inherent<br><small class="font-weight-normal">(Skor — Level)</small></th>
                            <th rowspan="2" class="text-center align-middle">Residual<br><small class="font-weight-normal">(Skor — Level)</small></th>
                            <th rowspan="2" class="text-center align-middle">C/UC</th>
                            <th rowspan="2" class="text-center align-middle">Aksi</th>
                        </tr>
                        <tr>
                            <th class="text-center">Uraian</th>
                            <th class="text-center">Desain<br><small class="font-weight-normal">A / T</small></th>
                            <th class="text-center">Efektivitas<br><small class="font-weight-normal">TE / KE / E</small></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$daftar) : ?>
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">Belum ada risiko yang ditandai diproses (atau tidak sesuai filter). <a href="<?= base_url('manrisk/register') ?>">Tandai di Register</a>.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($daftar as $r) : ?>
                            <tr>
                                <td><a href="<?= base_url('manrisk/register/detail/' . $r->id_register) ?>" style="text-decoration: none;"><strong><?= html_escape($r->kode_risiko) ?></strong></a></td>
                                <td><?= html_escape($r->risiko) ?></td>
                                <td><small><?= html_escape($r->nama_bagian ?: '-') ?></small></td>
                                <?php
                                $adaInherent  = $r->nilai_inherent !== null;
                                $adaResidual  = $r->nilai_residual !== null;
                                $kontrolAda   = trim((string) (isset($r->kontrol_ada) ? $r->kontrol_ada : '')) === 'Ada';
                                $kontrolUraian = trim((string) (isset($r->kontrol_uraian) ? $r->kontrol_uraian : ''));
                                ?>
                                <td>
                                    <?php if (!$adaResidual) : ?>
                                        <small class="text-muted"><em>Belum dinilai</em></small>
                                    <?php elseif ($kontrolAda) : ?>
                                        <small><?= nl2br(html_escape($kontrolUraian !== '' ? $kontrolUraian : '-')) ?></small>
                                    <?php else : ?>
                                        <small class="text-muted">Tidak ada pengendalian</small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?= $adaResidual
                                        ? '<strong>' . ($kontrolAda ? 'A' : 'T') . '</strong>'
                                        : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td class="text-center">
                                    <?= ($adaResidual && $kontrolAda)
                                        ? $tampilEfektivitas($r->kontrol_efektivitas)
                                        : '<span class="text-muted">—</span>' ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?= $adaInherent
                                        ? '<small class="text-muted">' . (int) $r->inherent_l . ' &times; ' . (int) $r->inherent_d . '</small><br>'
                                        : '' ?>
                                    <?= $tampilSkorLevel($r->nilai_inherent, $r->level_inherent) ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if ($adaResidual) : ?>
                                        <small class="text-muted"><?= (int) $r->residual_l ?> &times; <?= (int) $r->residual_d ?></small><br>
                                    <?php endif; ?>
                                    <?= $tampilSkorLevel($r->nilai_residual, $r->level_residual) ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge <?= $r->status_kendali === 'C' ? 'badge-success' : 'badge-warning' ?>">
                                        <?= html_escape($r->status_kendali ?: 'UC') ?>
                                    </span>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php
                                    $lengkap = $r->nilai_residual !== null;
                                    $adaInherent = $r->nilai_inherent !== null;
                                    $terkunci = in_array($r->status_residual, ['DIAJUKAN', 'DISETUJUI'], true);
                                    $bolehEdit = $bolehIsi && !$terkunci;
                                    ?>
                                    <a href="<?= base_url('manrisk/analisa/isi/' . $r->id_register) ?>" class="btn btn-sm btn-<?= $bolehEdit ? ($lengkap ? 'outline-secondary' : 'primary') : 'outline-secondary' ?>">
                                        <i class="fas fa-<?= $bolehEdit ? ($lengkap ? 'edit' : ($adaInherent ? 'arrow-right' : 'plus')) : 'eye' ?>"></i>
                                        <?= $bolehEdit ? ($lengkap ? 'Ubah' : ($adaInherent ? 'Lanjutkan' : 'Analisa')) : 'Lihat' ?>
                                    </a>
                                    <?php if ($bolehIsi && !$bolehVerif && $r->status_residual === 'DIAJUKAN') : ?>
                                        <form method="post" action="<?= base_url('manrisk/analisa/tarikResidual/' . $r->id_register) ?>" class="d-inline">
                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Tarik pengajuan (kembali ke DRAFT)"
                                                    onclick="return confirm('Tarik pengajuan residual <?= html_escape($r->kode_risiko) ?> dan kembalikan ke DRAFT?');">
                                                <i class="fas fa-undo"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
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
    document.addEventListener('DOMContentLoaded', function() {
        $('#tabel_analisa').DataTable({
            responsive: true,
            pageLength: 25,
            order: [
                [0, 'asc']
            ],
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_",
                infoEmpty: "Belum ada data",
                infoFiltered: "(disaring dari _MAX_)",
                zeroRecords: "Tidak ada data yang cocok",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "&raquo;",
                    previous: "&laquo;"
                }
            }
        });
    });
</script>
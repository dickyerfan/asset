<?php
/**
 * Detail verifikasi satu risiko: identifikasi + inherent, lalu kontrol + residual.
 * Hanya Administrator yang melihat tombol keputusan.
 */
$warnaLevel = [];
foreach ($tingkat as $t) {
    $warnaLevel[$t->nama_tingkat] = $t->warna;
}
$badgeLevel = function ($level) use ($warnaLevel) {
    if ($level === null || $level === '') {
        return '<span class="badge badge-secondary">belum</span>';
    }
    $w = isset($warnaLevel[$level]) ? $warnaLevel[$level] : '#6c757d';
    return '<span class="badge" style="background-color:' . $w . ';color:#fff">' . html_escape($level) . '</span>';
};
$badgeStatus = function ($status) {
    $peta = [
        'DRAFT'     => ['secondary', 'Draft'],
        'DIAJUKAN'  => ['warning', 'Menunggu Verifikasi'],
        'DISETUJUI' => ['success', 'Disetujui'],
        'DITOLAK'   => ['danger', 'Ditolak'],
    ];
    $p = isset($peta[$status]) ? $peta[$status] : ['secondary', (string) $status];
    return '<span class="badge badge-' . $p[0] . ' p-2">' . html_escape($p[1]) . '</span>';
};
$a = $analisa;
$owner = null;
foreach ($owner_list as $o) {
    if ($o->id_risk_owner == $a->id_risk_owner) {
        $owner = $o;
        break;
    }
}
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <strong><?= html_escape($risiko->kode_risiko) ?></strong>
                    &mdash; <?= strtoupper($title) ?>
                </h5>
                <div>
                    <a href="<?= base_url('manrisk/verifikasi') ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Antrean
                    </a>
                    <a href="<?= base_url('manrisk/register/detail/' . $risiko->id_register) ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i> Detail Risiko
                    </a>
                </div>
            </div>

            <div class="card-body">

                <?php if (!$boleh_putuskan) : ?>
                    <div class="callout callout-info py-2">
                        <small><i class="fas fa-info-circle"></i> Anda membuka halaman ini sebagai <strong>Auditor</strong>.
                            Materi dapat diperiksa, tetapi keputusan verifikasi hanya dapat dilakukan Administrator.</small>
                    </div>
                <?php endif; ?>

                <!-- ================= IDENTIFIKASI ================= -->
                <h5 class="text-primary border-bottom pb-1 mb-3">1. Identifikasi Risiko</h5>
                <div class="row mb-3">
                    <div class="col-md-8">
                        <p class="lead mb-2"><?= html_escape($risiko->risiko) ?></p>
                        <div class="row">
                            <div class="col-sm-6">
                                <p class="mb-1"><strong>Peristiwa Risiko</strong><br><?= html_escape($risiko->peristiwa_risiko) ?></p>
                                <p class="mb-1"><strong>Penyebab / Sumber</strong><br><?= html_escape($risiko->penyebab) ?></p>
                            </div>
                            <div class="col-sm-6">
                                <p class="mb-1"><strong>Sasaran / KPI RKAP</strong><br><?= html_escape($risiko->sasaran_kpi) ?></p>
                                <?php if ($risiko->keterangan) : ?>
                                    <p class="mb-1"><strong>Catatan</strong><br><small><?= html_escape($risiko->keterangan) ?></small></p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <table class="table table-sm table-bordered mb-0">
                            <tbody>
                                <tr><th>Unit</th><td><?= html_escape($risiko->nama_bagian ?: '-') ?></td></tr>
                                <tr><th>Kategori</th><td><?= html_escape($risiko->nama_kat ?: '-') ?></td></tr>
                                <tr><th>Tipe</th><td><?= html_escape($risiko->tipe_risiko) ?></td></tr>
                                <tr><th>Tahun / TW</th><td><?= (int) $risiko->tahun ?> / TW<?= (int) $risiko->triwulan_awal ?></td></tr>
                                <tr><th>Status Risiko</th><td><?= html_escape($risiko->status_risiko) ?></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <?php if ($akibat) : ?>
                    <table class="table table-sm table-bordered mb-4">
                        <thead class="thead-light"><tr><th style="width:40px">#</th><th>Akibat</th><th style="width:130px">Jenis</th></tr></thead>
                        <tbody>
                            <?php foreach ($akibat as $ak) : ?>
                                <tr>
                                    <td class="text-center"><?= (int) $ak->urutan ?></td>
                                    <td><?= html_escape($ak->akibat) ?></td>
                                    <td><span class="badge <?= $ak->jenis === 'Finansial' ? 'badge-danger' : 'badge-info' ?>"><?= html_escape($ak->jenis) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>

                <!-- ================= TAHAP 1: INHERENT ================= -->
                <div class="card card-outline card-danger mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong><i class="fas fa-fire"></i> Tahap 1 &mdash; Identifikasi + Inherent</strong>
                        <?= $badgeStatus($a->status_inherent) ?>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center">
                                    <div class="text-muted small">Skor Inherent (L &times; D)</div>
                                    <div class="display-4">
                                        <?= $a->nilai_inherent !== null
                                            ? (int) $a->inherent_l . ' &times; ' . (int) $a->inherent_d . ' = <strong>' . (int) $a->nilai_inherent . '</strong>'
                                            : '—' ?>
                                    </div>
                                    <?= $badgeLevel($a->level_inherent) ?>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-sm table-bordered mb-0">
                                    <tbody>
                                        <tr><th style="width:190px">Diajukan</th><td>
                                            <?= $a->diajukan_inherent_at
                                                ? html_escape($a->diajukan_inherent_at) . ' oleh ' . html_escape($a->diajukan_inherent_by ?: '-')
                                                : '<span class="text-muted">belum diajukan</span>' ?>
                                        </td></tr>
                                        <tr><th>Diverifikasi</th><td>
                                            <?= $a->verifikasi_inherent_at
                                                ? html_escape($a->verifikasi_inherent_at) . ' oleh ' . html_escape($a->verifikasi_inherent_by ?: '-')
                                                : '<span class="text-muted">belum</span>' ?>
                                        </td></tr>
                                        <tr><th>Catatan</th><td><?= $a->catatan_inherent ? nl2br(html_escape($a->catatan_inherent)) : '<span class="text-muted">—</span>' ?></td></tr>
                                        <?php if (!empty($a->catatan_pengajuan_inherent)) : ?>
                                            <tr><th>Catatan pengajuan</th><td><?= nl2br(html_escape($a->catatan_pengajuan_inherent)) ?></td></tr>
                                        <?php endif; ?>
                                        <?php if (!empty($a->ditarik_inherent_at)) : ?>
                                            <tr><th>Pengajuan ditarik</th><td><?= html_escape($a->ditarik_inherent_at) ?> oleh <?= html_escape($a->ditarik_inherent_by ?: '-') ?></td></tr>
                                        <?php endif; ?>
                                        <tr><th>Terakhir diubah</th><td><small><?= html_escape($a->modified_at ?: $a->created_at) ?> oleh <?= html_escape($a->modified_by ?: $a->created_by) ?></small></td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <?php if ($boleh_putuskan && $a->status_inherent === 'DIAJUKAN') : ?>
                            <hr>
                            <form method="post" action="<?= base_url('manrisk/verifikasi/putuskan/' . $risiko->id_register . '/inherent') ?>">
                                <div class="form-group mb-2">
                                    <label for="catatan_in">Catatan verifikasi <small class="text-muted">(wajib bila menolak)</small></label>
                                    <textarea name="catatan" id="catatan_in" rows="2" class="form-control" placeholder="Alasan penolakan atau catatan persetujuan"></textarea>
                                </div>
                                <button type="submit" name="aksi" value="setuju" class="btn btn-success"
                                        onclick="return confirm('Setujui identifikasi + inherent risiko ini? Setelah disetujui, unit tidak dapat mengubahnya.');">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                                <button type="submit" name="aksi" value="tolak" class="btn btn-danger"
                                        onclick="return confirm('Tolak pengajuan ini? Catatan wajib diisi.');">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </form>
                        <?php elseif ($boleh_putuskan && $a->status_inherent === 'DISETUJUI') : ?>
                            <hr>
                            <form method="post" action="<?= base_url('manrisk/verifikasi/buka/' . $risiko->id_register . '/inherent') ?>">
                                <div class="form-group mb-2">
                                    <label for="buka_in">Buka kembali verifikasi <small class="text-muted">(wajib beri alasan)</small></label>
                                    <textarea name="catatan" id="buka_in" rows="2" class="form-control" required
                                              placeholder="Contoh: skor inherent perlu dikoreksi berdasarkan temuan audit."></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning"
                                        onclick="return confirm('Buka kembali verifikasi inherent? Status menjadi DITOLAK dan unit dapat memperbaiki.');">
                                    <i class="fas fa-lock-open"></i> Buka Verifikasi
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- ================= TAHAP 2: RESIDUAL ================= -->
                <div class="card card-outline card-primary mb-3">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <strong><i class="fas fa-shield-alt"></i> Tahap 2 &mdash; Kontrol + Residual</strong>
                        <?= $badgeStatus($a->status_residual) ?>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="border rounded p-3 text-center">
                                    <div class="text-muted small">Skor Residual (L &times; D)</div>
                                    <div class="display-4">
                                        <?= $a->nilai_residual !== null
                                            ? (int) $a->residual_l . ' &times; ' . (int) $a->residual_d . ' = <strong>' . (int) $a->nilai_residual . '</strong>'
                                            : '—' ?>
                                    </div>
                                    <?= $badgeLevel($a->level_residual) ?>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <table class="table table-sm table-bordered mb-0">
                                    <tbody>
                                        <tr><th style="width:190px">Kontrol</th><td>
                                            <?= html_escape($a->kontrol_uraian ?: '-') ?><br>
                                            <span class="badge <?= $a->kontrol_ada === 'Ada' ? 'badge-success' : 'badge-secondary' ?>">Kontrol: <?= html_escape($a->kontrol_ada) ?></span>
                                            <?php
                                            $ef = isset($a->kontrol_efektivitas) ? $a->kontrol_efektivitas : '';
                                            $efLabel = $ef === 'TE' ? 'Tidak Efektif (TE)'
                                                : ($ef === 'KE' ? 'Kurang Efektif (KE)'
                                                : ($ef === 'E' ? 'Efektif (E)' : $a->memadai));
                                            $efBadge = $ef === 'E' ? 'badge-success' : ($ef === 'KE' ? 'badge-warning' : ($ef === 'TE' ? 'badge-danger' : 'badge-secondary'));
                                            ?>
                                            <span class="badge <?= $efBadge ?>" title="Efektivitas pengendalian"><?= html_escape($efLabel) ?></span>
                                        </td></tr>
                                        <tr><th>Ringkasan</th><td><?= html_escape($a->ringkasan ?: '-') ?></td></tr>
                                        <tr><th>Risk Owner</th><td><?= $owner ? html_escape($owner->nama_owner . ' — ' . $owner->jabatan_owner) : '<span class="text-muted">belum ditetapkan</span>' ?></td></tr>
                                        <tr><th>Diajukan</th><td>
                                            <?= $a->diajukan_residual_at
                                                ? html_escape($a->diajukan_residual_at) . ' oleh ' . html_escape($a->diajukan_residual_by ?: '-')
                                                : '<span class="text-muted">belum diajukan</span>' ?>
                                        </td></tr>
                                        <tr><th>Diverifikasi</th><td>
                                            <?= $a->verifikasi_residual_at
                                                ? html_escape($a->verifikasi_residual_at) . ' oleh ' . html_escape($a->verifikasi_residual_by ?: '-')
                                                : '<span class="text-muted">belum</span>' ?>
                                        </td></tr>
                                        <tr><th>Catatan</th><td><?= $a->catatan_residual ? nl2br(html_escape($a->catatan_residual)) : '<span class="text-muted">—</span>' ?></td></tr>
                                        <?php if (!empty($a->catatan_pengajuan_residual)) : ?>
                                            <tr><th>Catatan pengajuan</th><td><?= nl2br(html_escape($a->catatan_pengajuan_residual)) ?></td></tr>
                                        <?php endif; ?>
                                        <?php if (!empty($a->ditarik_residual_at)) : ?>
                                            <tr><th>Pengajuan ditarik</th><td><?= html_escape($a->ditarik_residual_at) ?> oleh <?= html_escape($a->ditarik_residual_by ?: '-') ?></td></tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <?php if ($boleh_putuskan && $a->status_residual === 'DIAJUKAN') : ?>
                            <hr>
                            <form method="post" action="<?= base_url('manrisk/verifikasi/putuskan/' . $risiko->id_register . '/residual') ?>">
                                <div class="form-group mb-2">
                                    <label for="catatan_res">Catatan verifikasi <small class="text-muted">(wajib bila menolak)</small></label>
                                    <textarea name="catatan" id="catatan_res" rows="2" class="form-control" placeholder="Alasan penolakan atau catatan persetujuan"></textarea>
                                </div>
                                <button type="submit" name="aksi" value="setuju" class="btn btn-success"
                                        onclick="return confirm('Setujui kontrol + residual risiko ini? Setelah disetujui, residual terkunci dan evaluasi dapat dilakukan.');">
                                    <i class="fas fa-check"></i> Setujui
                                </button>
                                <button type="submit" name="aksi" value="tolak" class="btn btn-danger"
                                        onclick="return confirm('Tolak pengajuan ini? Catatan wajib diisi.');">
                                    <i class="fas fa-times"></i> Tolak
                                </button>
                            </form>
                        <?php elseif ($boleh_putuskan && $a->status_residual === 'DISETUJUI') : ?>
                            <hr>
                            <form method="post" action="<?= base_url('manrisk/verifikasi/buka/' . $risiko->id_register . '/residual') ?>">
                                <div class="form-group mb-2">
                                    <label for="buka_res">Buka kembali verifikasi <small class="text-muted">(wajib beri alasan)</small></label>
                                    <textarea name="catatan" id="buka_res" rows="2" class="form-control" required
                                              placeholder="Contoh: kontrol atau skor residual perlu diperbarui."></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning"
                                        onclick="return confirm('Buka kembali verifikasi residual? Status menjadi DITOLAK dan unit dapat memperbaiki.');">
                                    <i class="fas fa-lock-open"></i> Buka Verifikasi
                                </button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="callout callout-secondary py-2 mb-0">
                    <small>
                        Alur: unit mengisi lalu <strong>mengajukan</strong>; Administrator menyetujui/menolak.
                        Penolakan wajib disertai catatan. Setelah disetujui, data terkunci sampai Administrator
                        membuka kembali verifikasi.
                    </small>
                </div>

            </div>
        </div>

    </div>
</section>
</div>

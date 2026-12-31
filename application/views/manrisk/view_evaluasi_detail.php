<?php

/**
 * Detail evaluasi risiko (baca-saja) — terpisah dari form Ubah.
 * Menampilkan konteks risiko, pengendalian yang ada, skor residual,
 * keputusan beserta Band, Status Review, TW, dan Eskalasi.
 *
 * Data dari Evaluasi::detail(): $risiko, $analisa, $evaluasi, $riwayat,
 * $tingkat, $band, $level_residual, $nama_pemilik, $boleh_edit.
 */
$e      = $evaluasi;
$an     = $analisa;
$adaRes = $an && $an->nilai_residual !== null;

$warna = [];
foreach ($tingkat as $t) {
    $warna[$t->nama_tingkat] = $t->warna;
}
$warnaKeputusan = [
    'Accept'   => 'secondary',
    'Monitor'  => 'info',
    'Treat'    => 'warning',
    'Escalate' => 'danger',
];
$badgeLevel = function ($level) use ($warna) {
    if ($level === null || trim((string) $level) === '') {
        return '<span class="badge badge-secondary">—</span>';
    }
    $w = isset($warna[$level]) ? $warna[$level] : '#6c757d';
    return '<span class="badge" style="background-color:' . $w . ';color:#fff">' . html_escape($level) . '</span>';
};
$dash = function ($v, $default = '—') {
    $v = trim((string) $v);
    return $v === '' ? $default : nl2br(html_escape($v));
};

$pernyataan = (isset($risiko->peristiwa_risiko) && trim((string) $risiko->peristiwa_risiko) !== '')
    ? $risiko->peristiwa_risiko
    : $risiko->risiko;

$kontrolAda    = $an && trim((string) ($an->kontrol_ada ?? '')) === 'Ada';
$kontrolUraian = $an ? trim((string) ($an->kontrol_uraian ?? '')) : '';
$efektif = $an ? trim((string) ($an->kontrol_efektivitas ?? '')) : '';
$efLabel = [
    'TE' => 'Tidak Efektif',
    'KE' => 'Kurang Efektif',
    'E'  => 'Efektif',
];
$efKelas = [
    'TE' => 'danger',
    'KE' => 'warning',
    'E'  => 'success',
];

$statusResLabel = [
    'DRAFT'     => 'Belum diajukan',
    'DIAJUKAN'  => 'Menunggu verifikasi',
    'DISETUJUI' => 'Disetujui',
    'DITOLAK'   => 'Ditolak',
];
$statusResKelas = [
    'DRAFT'     => 'secondary',
    'DIAJUKAN'  => 'warning',
    'DISETUJUI' => 'success',
    'DITOLAK'   => 'danger',
];

$statusReviewLabel = [
    'SESUAI'       => 'Sesuai band',
    'PERLU_REVIEW' => 'Perlu review',
    'DITINJAU'     => 'Sudah ditinjau',
];
$statusReviewKelas = [
    'SESUAI'       => 'secondary',
    'PERLU_REVIEW' => 'warning',
    'DITINJAU'     => 'success',
];

$bandTampil = $band ?: ($e && !empty($e->keputusan_band) ? $e->keputusan_band : '');
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info') ?>
        <?= $this->session->unset_userdata('info') ?>

        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="mb-0">
                        <i class="fas fa-eye"></i> <?= strtoupper(html_escape($title)) ?>
                        <span class="badge badge-light border ml-1" title="Halaman baca-saja — berbeda dari form Ubah">
                            <i class="fas fa-lock"></i> Mode baca
                        </span>
                    </h5>
                    <small class="text-muted">
                        <?= html_escape($pernyataan) ?>
                        &middot; <?= html_escape($risiko->nama_bagian ?: 'tanpa unit') ?>
                        &middot; <?= (int) $risiko->tahun ?>
                    </small>
                </div>
                <div>
                    <?php if (!empty($boleh_edit)) : ?>
                        <a href="<?= base_url('manrisk/evaluasi/form/' . $risiko->id_register) ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Ubah Evaluasi
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('manrisk/evaluasi') ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="card-body">

                <!-- ============ KONTEKS RISIKO ============ -->
                <div class="border rounded bg-light p-3 mb-3">
                    <div class="row">
                        <div class="col-md-3"><strong>Kode Risiko</strong><br><?= html_escape($risiko->kode_risiko) ?></div>
                        <div class="col-md-6"><strong>Pernyataan Risiko</strong><br><small><?= html_escape($pernyataan) ?></small></div>
                        <div class="col-md-3"><strong>Unit / Pemilik Risiko</strong><br><small><?= html_escape($risiko->nama_bagian ?: '-') ?><?= $nama_pemilik ? ' &middot; ' . html_escape($nama_pemilik) : '' ?></small></div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4"><strong>Peristiwa</strong><br><small><?= $dash($risiko->peristiwa_risiko ?? '') ?></small></div>
                        <div class="col-md-4"><strong>Penyebab</strong><br><small><?= $dash($risiko->penyebab ?? '') ?></small></div>
                        <div class="col-md-4"><strong>Sasaran / KPI</strong><br><small><?= $dash($risiko->sasaran_kpi ?? '') ?></small></div>
                    </div>
                </div>

                <!-- ============ PENGENDALIAN & SKOR ============ -->
                <div class="row">
                    <div class="col-md-5">
                        <div class="border rounded p-3 h-100">
                            <h6 class="text-muted"><i class="fas fa-shield-alt"></i> Pengendalian yang Ada</h6>
                            <?php if (!$adaRes) : ?>
                                <small class="text-muted"><em>Belum dinilai di Analisa.</em></small>
                            <?php else : ?>
                                <div class="small">
                                    <strong>Desain:</strong>
                                    <?= $kontrolAda ? '<span class="badge badge-success">A — Ada</span>' : '<span class="badge badge-secondary">T — Tidak ada</span>' ?>
                                </div>
                                <div class="small mt-2">
                                    <strong>Uraian:</strong><br>
                                    <?= $kontrolAda ? $dash($kontrolUraian !== '' ? $kontrolUraian : '-') : '<span class="text-muted">Tidak ada pengendalian</span>' ?>
                                </div>
                                <?php if ($kontrolAda) : ?>
                                    <div class="small mt-2">
                                        <strong>Efektivitas:</strong>
                                        <?php if (isset($efLabel[$efektif])) : ?>
                                            <span class="badge badge-<?= $efKelas[$efektif] ?>"><?= $efektif ?> — <?= $efLabel[$efektif] ?></span>
                                        <?php else : ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-md-7">
                        <div class="border rounded p-3 h-100">
                            <h6 class="text-muted"><i class="fas fa-calculator"></i> Skor (dari Analisa)</h6>
                            <?php if (!$adaRes) : ?>
                                <small class="text-muted"><em>Residual belum ada — lengkapi di menu Analisa.</em></small>
                            <?php else : ?>
                                <div class="row small">
                                    <div class="col-6">
                                        <strong>Inherent</strong><br>
                                        <?= (int) $an->inherent_l ?> &times; <?= (int) $an->inherent_d ?>
                                        = <strong><?= (int) $an->nilai_inherent ?></strong>
                                        <?= $badgeLevel($an->level_inherent ?? '') ?>
                                    </div>
                                    <div class="col-6">
                                        <strong>Residual (dasar evaluasi)</strong><br>
                                        <?= (int) $an->residual_l ?> &times; <?= (int) $an->residual_d ?>
                                        = <strong><?= (int) $an->nilai_residual ?></strong>
                                        <?= $badgeLevel($level_residual ?: ($an->level_residual ?? '')) ?>
                                    </div>
                                </div>
                                <div class="small mt-2">
                                    <strong>Status residual:</strong>
                                    <?php if (isset($statusResLabel[$an->status_residual])) : ?>
                                        <span class="badge badge-<?= $statusResKelas[$an->status_residual] ?>"><?= $statusResLabel[$an->status_residual] ?></span>
                                    <?php else : ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- ============ KEPUTUSAN EVALUASI ============ -->
                <h6 class="text-primary border-bottom pb-1 mb-3 mt-4">
                    <i class="fas fa-gavel"></i> Keputusan Evaluasi
                </h6>

                <?php if (!$e) : ?>
                    <div class="border rounded bg-light p-3 small text-muted">
                        <i class="fas fa-hourglass-start"></i>
                        Risiko ini <strong>belum dievaluasi</strong>. Keputusan ditetapkan oleh Administrator/Tim Satgas
                        setelah residual disetujui.
                        <?php if ($adaRes && $an->status_residual !== 'DISETUJUI') : ?>
                            Status residual saat ini: <strong><?= html_escape(isset($statusResLabel[$an->status_residual]) ? $statusResLabel[$an->status_residual] : ($an->status_residual ?: '—')) ?></strong>.
                        <?php endif; ?>
                    </div>
                <?php else : ?>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Keputusan</div>
                                <span class="badge badge-<?= isset($warnaKeputusan[$e->keputusan]) ? $warnaKeputusan[$e->keputusan] : 'secondary' ?> px-3 py-2">
                                    <?= html_escape($e->keputusan) ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Band (rekomendasi dari skor residual)</div>
                                <?php if ($bandTampil) : ?>
                                    <span class="badge badge-<?= isset($warnaKeputusan[$bandTampil]) ? $warnaKeputusan[$bandTampil] : 'secondary' ?> px-3 py-2">
                                        <?= html_escape($bandTampil) ?>
                                    </span>
                                <?php else : ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Status Review</div>
                                <?php if (!empty($e->status_review) && isset($statusReviewLabel[$e->status_review])) : ?>
                                    <span class="badge badge-<?= $statusReviewKelas[$e->status_review] ?> px-3 py-2">
                                        <?= $statusReviewLabel[$e->status_review] ?>
                                    </span>
                                <?php else : ?>
                                    <span class="text-muted">—</span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Triwulan / Tanggal</div>
                                <strong>TW<?= $e->triwulan ? (int) $e->triwulan : '—' ?></strong>
                                <div class="small text-muted"><?= $dash($e->tanggal_evaluasi ?? '') ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded p-3 mt-3">
                        <div class="row small">
                            <div class="col-md-4">
                                <strong>Perlu Eskalasi</strong><br>
                                <?php if (!empty($e->perlu_eskalasi)) : ?>
                                    <span class="badge badge-danger"><i class="fas fa-arrow-up"></i> Ya</span>
                                <?php else : ?>
                                    <span class="text-muted">Tidak</span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8">
                                <strong>Eskalasi ke</strong><br>
                                <?= $dash($e->eskalasi_ke ?? '') ?>
                            </div>
                        </div>
                        <div class="row small mt-3">
                            <div class="col-md-6">
                                <strong>Alasan / Dasar Penilaian</strong><br>
                                <?= $dash($e->alasan_evaluasi ?? '') ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Kriteria Rujukan</strong><br>
                                <?= $dash($e->kriteria_rujukan ?? '') ?>
                            </div>
                        </div>
                        <?php if (!empty($e->catatan_review) || !empty($e->status_review)) : ?>
                            <div class="row small mt-3">
                                <div class="col-md-6">
                                    <strong>Catatan Review</strong><br>
                                    <?= $dash($e->catatan_review ?? '') ?>
                                    <?php if (!empty($e->reviewed_by)) : ?>
                                        <div class="text-muted mt-1">Ditinjau oleh <?= html_escape($e->reviewed_by) ?> pada <?= html_escape($e->reviewed_at ?: '') ?>.</div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Ditetapkan oleh</strong><br>
                                    <?= $dash($e->oleh ?? '') ?>
                                    <div class="text-muted mt-1">Terakhir diubah: <?= $dash($e->modified_at ?? '') ?></div>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($riwayat) : ?>
                    <h6 class="text-primary border-bottom pb-1 mb-2 mt-4">
                        <i class="fas fa-history"></i> Riwayat Evaluasi
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>TW</th>
                                    <th>Tanggal</th>
                                    <th>Nilai Evaluasi</th>
                                    <th>Keputusan</th>
                                    <th>Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($riwayat as $h) : ?>
                                    <tr>
                                        <td>TW<?= (int) $h->triwulan ?></td>
                                        <td><?= html_escape($h->tanggal_evaluasi ?: '-') ?></td>
                                        <td><?= (int) $h->nilai_evaluasi ?></td>
                                        <td>
                                            <span class="badge badge-<?= isset($warnaKeputusan[$h->keputusan]) ? $warnaKeputusan[$h->keputusan] : 'secondary' ?>">
                                                <?= html_escape($h->keputusan) ?>
                                            </span>
                                        </td>
                                        <td><?= html_escape($h->oleh ?: '-') ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            </div>

            <div class="card-footer">
                <a href="<?= base_url('manrisk/evaluasi/form/' . $risiko->id_register) ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Ke form Evaluasi
                </a>
                <a href="<?= base_url('manrisk/evaluasi') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke daftar
                </a>
                <a href="<?= base_url('manrisk/register/detail/' . $risiko->id_register) ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-eye"></i> Detail Risiko
                </a>
            </div>
        </div>

    </div>
</section>
</div>

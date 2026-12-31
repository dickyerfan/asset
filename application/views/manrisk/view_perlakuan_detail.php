<?php

/**
 * Detail rencana perlakuan risiko (baca-saja) — terpisah dari form Ubah.
 * Menampilkan semua data rencana, termasuk yang disembunyikan dari tabel
 * daftar BPKP: Anggaran Biaya, Indikator Keberhasilan, Sumber Daya,
 * Status Pelaksanaan, Status Verifikasi (+ jejak pengajuan/keputusan,
 * catatan), Keputusan Evaluasi, dan Monitoring terkait.
 * Anggaran tidak ada kolomnya di Formulir Perlakuan Risiko BPKP (Lampiran 4),
 * sehingga tempatnya di Detail/form, bukan di daftar/PDF.
 *
 * Data dari Perlakuan::detail(): $risiko, $perlakuan, $evaluasi,
 * $monitoring, $strategi, $status_laksana, $label_verifikasi,
 * $status_verifikasi, $nama_pic, $boleh_edit, $boleh_isi, $terbuka, $tingkat.
 */
$p = $perlakuan;
$e = $evaluasi;
$statusVerif = isset($status_verifikasi) ? $status_verifikasi : 'DRAFT';
$labelVerif = isset($label_verifikasi) ? $label_verifikasi : [
    'DRAFT' => 'Draft', 'DIAJUKAN' => 'Menunggu Verifikasi',
    'DISETUJUI' => 'Disetujui', 'DITOLAK' => 'Ditolak',
];
$warnaVerif = [
    'DRAFT' => 'secondary', 'DIAJUKAN' => 'warning',
    'DISETUJUI' => 'success', 'DITOLAK' => 'danger',
];
$warnaKeputusan = [
    'Accept' => 'secondary', 'Monitor' => 'info',
    'Treat' => 'warning', 'Escalate' => 'danger',
];
$labelLaksana = ['BELUM' => 'Belum Dilaksanakan', 'DALAM_PROSES' => 'Dalam Proses', 'SELESAI' => 'Selesai'];
$warnaLaksana = ['BELUM' => 'secondary', 'DALAM_PROSES' => 'warning', 'SELESAI' => 'success'];

$warnaLevel = [];
foreach (isset($tingkat) ? $tingkat : [] as $t) {
    $warnaLevel[$t->nama_tingkat] = $t->warna;
}
$badgeLevel = function ($level) use ($warnaLevel) {
    if ($level === null || trim((string) $level) === '') {
        return '<span class="badge badge-secondary">&mdash;</span>';
    }
    $w = isset($warnaLevel[$level]) ? $warnaLevel[$level] : '#6c757d';
    return '<span class="badge" style="background-color:' . $w . ';color:#fff">' . html_escape($level) . '</span>';
};
$dash = function ($v, $default = '&mdash;') {
    $v = trim((string) $v);
    return $v === '' ? $default : nl2br(html_escape($v));
};
$pernyataan = (isset($risiko->peristiwa_risiko) && trim((string) $risiko->peristiwa_risiko) !== '')
    ? $risiko->peristiwa_risiko
    : $risiko->risiko;
$bolehEdit = !empty($boleh_edit);
$bolehBuat = !empty($boleh_isi) && !empty($terbuka) && $e !== null;
$wajibRencana = $e && in_array($e->keputusan, ['Treat', 'Escalate'], true);
$anggaran = null;
if ($p && isset($p->anggaran_biaya) && $p->anggaran_biaya !== null && trim((string) $p->anggaran_biaya) !== '') {
    $anggaran = (float) $p->anggaran_biaya;
}
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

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
                        &middot; <?= html_escape(isset($risiko->nama_bagian) && $risiko->nama_bagian ? $risiko->nama_bagian : 'tanpa unit') ?>
                        &middot; <?= (int) $risiko->tahun ?>
                    </small>
                </div>
                <div>
                    <?php if ($bolehEdit) : ?>
                        <a href="<?= base_url('manrisk/perlakuan/form/' . $risiko->id_register) ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-edit"></i> Ubah Perlakuan
                        </a>
                    <?php endif; ?>
                    <a href="<?= base_url('manrisk/perlakuan') ?>" class="btn btn-sm btn-outline-secondary">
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
                        <div class="col-md-3">
                            <strong>Keputusan Evaluasi</strong><br>
                            <?php if ($e) : ?>
                                <span class="badge badge-<?= isset($warnaKeputusan[$e->keputusan]) ? $warnaKeputusan[$e->keputusan] : 'secondary' ?>"><?= html_escape($e->keputusan) ?></span>
                                <?php if (isset($e->nilai_evaluasi) && $e->nilai_evaluasi !== null) : ?>
                                    &middot; <small>residual <?= (int) $e->nilai_evaluasi ?></small>
                                <?php endif; ?>
                            <?php else : ?>
                                <span class="text-muted">belum dievaluasi</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-4"><strong>Peristiwa</strong><br><small><?= $dash(isset($risiko->peristiwa_risiko) ? $risiko->peristiwa_risiko : '') ?></small></div>
                        <div class="col-md-4"><strong>Penyebab</strong><br><small><?= $dash(isset($risiko->penyebab) ? $risiko->penyebab : '') ?></small></div>
                        <div class="col-md-4"><strong>Sasaran / KPI</strong><br><small><?= $dash(isset($risiko->sasaran_kpi) ? $risiko->sasaran_kpi : '') ?></small></div>
                    </div>
                </div>

                <?php if (!$p) : ?>
                    <!-- ============ BELUM ADA RENCANA ============ -->
                    <div class="border rounded bg-light p-3 small">
                        <i class="fas fa-hourglass-start"></i>
                        Risiko ini <strong>belum ada rencana perlakuan</strong>.
                        <?php if ($wajibRencana) : ?>
                            Keputusan <strong><?= html_escape($e->keputusan) ?></strong> mewajibkan rencana dibuat.
                        <?php endif; ?>
                        <?php if ($bolehBuat) : ?>
                            <a href="<?= base_url('manrisk/perlakuan/form/' . $risiko->id_register) ?>" class="btn btn-sm btn-primary ml-2">
                                <i class="fas fa-plus"></i> Buat Rencana
                            </a>
                        <?php elseif (!$e) : ?>
                            <span class="d-block text-muted mt-1">Tetapkan keputusan evaluasi terlebih dahulu sebelum rencana dapat dibuat.</span>
                        <?php else : ?>
                            <span class="d-block text-muted mt-1">Periode penanganan risiko sedang dikunci atau role Anda hanya dapat melihat.</span>
                        <?php endif; ?>
                    </div>
                <?php else : ?>
                    <!-- ============ STATUS ============ -->
                    <div class="row">
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Opsi Perlakuan (Strategi)</div>
                                <span class="badge badge-dark px-3 py-2"><?= html_escape($p->strategi ?: '&mdash;') ?></span>
                                <?php if (!empty($strategi[$p->strategi])) : ?>
                                    <div class="small text-muted mt-1"><?= html_escape($strategi[$p->strategi]) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Status Verifikasi</div>
                                <span class="badge badge-<?= isset($warnaVerif[$statusVerif]) ? $warnaVerif[$statusVerif] : 'secondary' ?> px-3 py-2">
                                    <?= html_escape(isset($labelVerif[$statusVerif]) ? $labelVerif[$statusVerif] : $statusVerif) ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Status Pelaksanaan</div>
                                <span class="badge badge-<?= isset($warnaLaksana[$p->status_laksana]) ? $warnaLaksana[$p->status_laksana] : 'secondary' ?> px-3 py-2">
                                    <?= html_escape(isset($labelLaksana[$p->status_laksana]) ? $labelLaksana[$p->status_laksana] : ($p->status_laksana ?: '&mdash;')) ?>
                                </span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="border rounded p-3 h-100 text-center">
                                <div class="text-muted small mb-1">Anggaran Biaya</div>
                                <?php if ($anggaran !== null && $anggaran > 0) : ?>
                                    <strong>Rp <?= number_format($anggaran, 0, ',', '.') ?></strong>
                                <?php else : ?>
                                    <span class="text-muted">&mdash;</span>
                                    <div class="small text-muted mt-1">Belum diisi (opsional; tidak ada di Formulir BPKP)</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- ============ LEVEL RISIKO ============ -->
                    <h6 class="text-primary border-bottom pb-1 mb-3 mt-4">
                        <i class="fas fa-chart-bar"></i> Level Risiko
                    </h6>
                    <div class="row small">
                        <div class="col-md-6">
                            <strong>Current</strong> <span class="text-muted">(residual dari Analisa / nilai evaluasi)</span><br>
                            <?php if ($e && isset($e->nilai_evaluasi) && $e->nilai_evaluasi !== null && (int) $e->nilai_evaluasi > 0) : ?>
                                Skor <strong><?= (int) $e->nilai_evaluasi ?></strong> <?= $badgeLevel(isset($e->level_evaluasi) ? $e->level_evaluasi : '') ?>
                            <?php else : ?>
                                <span class="text-muted">&mdash; skor residual belum ada</span>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <strong>Controlled</strong> <span class="text-muted">(target residual setelah perlakuan, opsional)</span><br>
                            <?php if (isset($p->target_nilai) && $p->target_nilai !== null && (int) $p->target_nilai > 0) : ?>
                                <strong><?= (int) $p->target_l ?> &times; <?= (int) $p->target_d ?> = <?= (int) $p->target_nilai ?></strong>
                                <?= $badgeLevel(isset($p->target_level) ? $p->target_level : '') ?>
                            <?php else : ?>
                                <span class="text-muted">&mdash; target belum ditetapkan</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- ============ RENCANA ============ -->
                    <h6 class="text-primary border-bottom pb-1 mb-3 mt-4">
                        <i class="fas fa-tasks"></i> Rencana Perlakuan
                    </h6>
                    <div class="border rounded p-3">
                        <div class="row small">
                            <div class="col-md-6">
                                <strong>Alasan Pemilihan Strategi</strong><br>
                                <?= $dash(isset($p->alasan_strategi) ? $p->alasan_strategi : '') ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Penanggung Jawab (PIC)</strong><br>
                                <?= $dash(isset($nama_pic) ? $nama_pic : (isset($p->id_pic) ? $p->id_pic : '')) ?>
                            </div>
                        </div>
                        <div class="row small mt-3">
                            <div class="col-md-12">
                                <strong>Rencana Aksi / Uraian Tindakan</strong><br>
                                <?= $dash(isset($p->uraian_tindakan) ? $p->uraian_tindakan : '') ?>
                            </div>
                        </div>
                        <div class="row small mt-3">
                            <div class="col-md-6">
                                <strong>Indikator Keberhasilan</strong><br>
                                <?= $dash(isset($p->indikator_sukses) ? $p->indikator_sukses : '') ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Sumber Daya yang Dibutuhkan</strong><br>
                                <?= $dash(isset($p->sumber_daya) ? $p->sumber_daya : '') ?>
                            </div>
                        </div>
                        <div class="row small mt-3">
                            <div class="col-md-6">
                                <strong>Output / Hasil</strong> <span class="text-muted">(opsional)</span><br>
                                <?= $dash(isset($p->output_hasil) ? $p->output_hasil : '') ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Jadwal Implementasi</strong><br>
                                <?= $dash(isset($p->jadwal_mulai) ? $p->jadwal_mulai : '') ?>
                                s/d <?= $dash(isset($p->jadwal_selesai) ? $p->jadwal_selesai : '') ?>
                            </div>
                        </div>
                        <div class="row small mt-3">
                            <div class="col-md-6">
                                <strong>Anggaran Biaya</strong> <span class="text-muted">(opsional)</span><br>
                                <?php if ($anggaran !== null && $anggaran > 0) : ?>
                                    Rp <?= number_format($anggaran, 0, ',', '.') ?>
                                <?php else : ?>
                                    <span class="text-muted">&mdash;</span>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Jejak</strong><br>
                                <span class="text-muted">
                                    Dibuat: <?= $dash(isset($p->created_at) ? $p->created_at : '') ?>
                                    <?php if (!empty($p->created_by)) : ?> oleh <?= html_escape($p->created_by) ?><?php endif; ?>
                                    <br>Terakhir diubah: <?= $dash(isset($p->modified_at) ? $p->modified_at : '') ?>
                                    <?php if (!empty($p->modified_by)) : ?> oleh <?= html_escape($p->modified_by) ?><?php endif; ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- ============ JEJAK VERIFIKASI ============ -->
                    <h6 class="text-primary border-bottom pb-1 mb-3 mt-4">
                        <i class="fas fa-clipboard-check"></i> Jejak Verifikasi
                    </h6>
                    <div class="border rounded p-3 small">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Diajukan</strong><br>
                                <?= $dash(isset($p->diajukan_at) ? $p->diajukan_at : '') ?>
                                <?php if (!empty($p->diajukan_by)) : ?>
                                    <span class="text-muted">oleh <?= html_escape($p->diajukan_by) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($p->catatan_pengajuan)) : ?>
                                    <div class="mt-1"><strong>Catatan pengajuan:</strong><br><?= nl2br(html_escape($p->catatan_pengajuan)) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-6">
                                <strong>Keputusan Verifikasi</strong><br>
                                <?php if (in_array($statusVerif, ['DISETUJUI', 'DITOLAK'], true)) : ?>
                                    <?= $dash(isset($p->verifikasi_at) ? $p->verifikasi_at : '') ?>
                                    <span class="text-muted">oleh <?= html_escape(!empty($p->verifikasi_by) ? $p->verifikasi_by : 'Administrator') ?></span>
                                <?php elseif (!empty($p->ditarik_at)) : ?>
                                    Pengajuan ditarik <?= html_escape($p->ditarik_at) ?>
                                    <span class="text-muted">oleh <?= html_escape(!empty($p->ditarik_by) ? $p->ditarik_by : '-') ?></span>
                                <?php else : ?>
                                    <span class="text-muted">Belum diputuskan</span>
                                <?php endif; ?>
                                <?php if (!empty($p->catatan_verifikasi)) : ?>
                                    <div class="mt-1"><strong>Catatan verifikasi:</strong><br><?= nl2br(html_escape($p->catatan_verifikasi)) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <?php if ($e) : ?>
                        <!-- ============ EVALUASI ============ -->
                        <h6 class="text-primary border-bottom pb-1 mb-2 mt-4">
                            <i class="fas fa-gavel"></i> Keputusan Evaluasi (dasar perlakuan)
                        </h6>
                        <div class="border rounded p-3 small">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Keputusan</strong><br>
                                    <span class="badge badge-<?= isset($warnaKeputusan[$e->keputusan]) ? $warnaKeputusan[$e->keputusan] : 'secondary' ?>"><?= html_escape($e->keputusan) ?></span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Nilai / Level Evaluasi</strong><br>
                                    <?php if (isset($e->nilai_evaluasi) && $e->nilai_evaluasi !== null) : ?>
                                        <?= (int) $e->nilai_evaluasi ?> <?= $badgeLevel(isset($e->level_evaluasi) ? $e->level_evaluasi : '') ?>
                                    <?php else : ?>
                                        <span class="text-muted">&mdash;</span>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-4">
                                    <strong>Triwulan / Tanggal</strong><br>
                                    <?= !empty($e->triwulan) ? 'TW' . (int) $e->triwulan : '&mdash;' ?>
                                    <span class="text-muted"><?= $dash(isset($e->tanggal_evaluasi) ? $e->tanggal_evaluasi : '') ?></span>
                                </div>
                            </div>
                            <div class="row mt-2">
                                <div class="col-md-6">
                                    <strong>Alasan Evaluasi</strong><br>
                                    <?= $dash(isset($e->alasan_evaluasi) ? $e->alasan_evaluasi : '') ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Kriteria Rujukan</strong><br>
                                    <?= $dash(isset($e->kriteria_rujukan) ? $e->kriteria_rujukan : '') ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>

                <?php if (!empty($monitoring)) : ?>
                    <!-- ============ MONITORING TERKAIT ============ -->
                    <h6 class="text-primary border-bottom pb-1 mb-2 mt-4">
                        <i class="fas fa-eye"></i> Monitoring Terkait
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>TW</th>
                                    <th>Hasil</th>
                                    <th class="text-center">Kontrol Efektif</th>
                                    <th class="text-center">Perlu Reassess</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($monitoring as $m) : ?>
                                    <tr>
                                        <td><?= html_escape(isset($m->tanggal_review) && $m->tanggal_review ? $m->tanggal_review : '-') ?></td>
                                        <td><?= !empty($m->triwulan) ? (int) $m->triwulan : '-' ?></td>
                                        <td><small><?= html_escape(isset($m->hasil_monitoring) ? $m->hasil_monitoring : '') ?></small></td>
                                        <td class="text-center">
                                            <span class="badge <?= (isset($m->kontrol_masih_efektif) && $m->kontrol_masih_efektif === 'YA') ? 'badge-success' : ((isset($m->kontrol_masih_efektif) && $m->kontrol_masih_efektif === 'TIDAK') ? 'badge-danger' : 'badge-warning') ?>">
                                                <?= html_escape(isset($m->kontrol_masih_efektif) ? $m->kontrol_masih_efektif : '-') ?>
                                            </span>
                                        </td>
                                        <td class="text-center"><?= !empty($m->perlu_reassess) ? 'YA' : 'TIDAK' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            </div>

            <div class="card-footer">
                <a href="<?= base_url('manrisk/perlakuan/form/' . $risiko->id_register) ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Ke form Perlakuan
                </a>
                <a href="<?= base_url('manrisk/perlakuan') ?>" class="btn btn-outline-secondary">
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

<?php

/**
 * Formulir rencana perlakuan risiko (ISO 31000 Klausa 6.7).
 *
 * Empat strategi sesuai ISO: AVOID, REDUCE, SHARE, ACCEPT.
 * Form menjadi baca-saja bila periode terkunci, risiko belum dievaluasi,
 * atau rencana sedang/sudah diverifikasi.
 */
$p = $perlakuan;
$isEdit = $p !== null;
$statusVerif = isset($status_verifikasi) ? $status_verifikasi : 'DRAFT';
$labelVerif = isset($label_verifikasi) ? $label_verifikasi : [
    'DRAFT' => 'Draft', 'DIAJUKAN' => 'Menunggu Verifikasi',
    'DISETUJUI' => 'Disetujui', 'DITOLAK' => 'Ditolak',
];
$warnaVerif = [
    'DRAFT' => 'secondary', 'DIAJUKAN' => 'warning',
    'DISETUJUI' => 'success', 'DITOLAK' => 'danger',
];
$bolehIsi = !empty($boleh_isi);
$bolehVerif = !empty($boleh_verifikasi);
$bolehTarik = !empty($boleh_tarik);
$disiapkanAdmin = !empty($disiapkan_admin);
$terbuka = !empty($terbuka);
$bolehEdit = !empty($boleh_edit);

$lengkap = $p && $p->strategi && $p->alasan_strategi && $p->uraian_tindakan
    && $p->indikator_sukses && $p->id_pic && $p->jadwal_mulai && $p->jadwal_selesai;

$labelStatus = ['BELUM' => 'Belum', 'DALAM_PROSES' => 'Dalam Proses', 'SELESAI' => 'Selesai'];

$val = function ($k, $default = '') use ($p) {
    if ($p && isset($p->{$k}) && $p->{$k} !== null) {
        return set_value($k, $p->{$k});
    }
    return set_value($k, $default);
};

$penjelasan = [
    'AVOID'  => 'Menghilangkan sumber risiko: menghentikan kegiatan, mengubah proses, atau tidak melanjutkan rencana.',
    'REDUCE' => 'Menurunkan likelihood atau dampak melalui kontrol, mitigasi, atau perbaikan proses.',
    'SHARE'  => 'Memindahkan sebagian risiko ke pihak lain: asuransi, kontrak, kemitraan, atau penanggung jawab bersama.',
    'ACCEPT' => 'Risiko diterima asalkan dalam batas appetite; disiapkan cadangan dan dipantau.',
];

$keputusanEval = $evaluasi ? $evaluasi->keputusan : null;
$acceptTerlarang = in_array($keputusanEval, ['Treat', 'Escalate'], true);
$saranStrategi = [
    'Accept'   => 'ACCEPT — risiko diterima; siapkan cadangan dan pantau.',
    'Monitor'  => 'REDUCE atau ACCEPT — kontrol dipantau; pilih sesuai hasil monitoring.',
    'Treat'    => 'AVOID, REDUCE, atau SHARE — sesuaikan dengan penyebab dan kemampuan unit.',
    'Escalate' => 'AVOID/SHARE/REDUCE sementara; ikuti arahan pihak penerima eskalasi.',
];
$strategiTerpilih = $val('strategi', '');

/** Peta level untuk pratinjau target residual (5 level BPKP). */
$petaLevel = [];
$warnaLevel = [];
foreach (isset($tingkat) ? $tingkat : [] as $t) {
    $petaLevel[] = [
        'nama' => $t->nama_tingkat,
        'min'  => (int) $t->skor_min,
        'max'  => (int) $t->skor_max,
        'warna' => $t->warna,
    ];
    $warnaLevel[$t->nama_tingkat] = $t->warna;
}
$residualSekarang = $evaluasi ? (int) $evaluasi->nilai_evaluasi : null;
$levelSekarang = $evaluasi && $evaluasi->level_evaluasi !== null ? $evaluasi->level_evaluasi : null;
$warnaSekarang = $levelSekarang !== null && isset($warnaLevel[$levelSekarang])
    ? $warnaLevel[$levelSekarang] : '#6c757d';

$alasanBaca = '';
if (!$bolehEdit) {
    if (!$bolehIsi) {
        $alasanBaca = 'Role Anda hanya dapat melihat rencana perlakuan.';
    } elseif (!$terbuka) {
        $alasanBaca = 'Periode penanganan risiko sedang dikunci. Buka kunci pada Pengaturan untuk mengubah rencana.';
    } elseif (!$evaluasi) {
        $alasanBaca = 'Risiko ini belum dievaluasi, sehingga rencana perlakuan belum dapat diisi.';
    } elseif ($statusVerif === 'DIAJUKAN') {
        $alasanBaca = 'Rencana sedang menunggu verifikasi Administrator dan tidak dapat diubah sementara.';
    } elseif ($statusVerif === 'DISETUJUI') {
        $alasanBaca = 'Rencana sudah disetujui Administrator. Minta Administrator membuka verifikasi bila perlu diperbaiki.';
    }
}
?>
<section class="content">
    <div class="container-fluid">

        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-tools"></i> <?= strtoupper(html_escape($title)) ?></h5>
                <div>
                    <a href="<?= base_url('manrisk/perlakuan') ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Perlakuan
                    </a>
                    <a href="<?= base_url('manrisk/register/detail/' . $risiko->id_register) ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-list"></i> Detail Risiko
                    </a>
                </div>
            </div>

            <?= form_open('manrisk/perlakuan/form/' . $risiko->id_register) ?>

            <?php if (validation_errors()) : ?>
                <div class="card-body pb-0">
                    <!-- Tanpa kelas .alert: templates/footer.php menghapus .alert otomatis. -->
                    <div class="border border-danger rounded text-danger bg-white p-2"><?= validation_errors() ?></div>
                </div>
            <?php endif; ?>

            <div class="card-body">

                <!-- ============ STATUS ============ -->
                <div class="border rounded bg-light p-3 mb-3">
                    <div class="d-flex justify-content-between align-items-start flex-wrap">
                        <div>
                            <strong>Status verifikasi:</strong>
                            <span class="badge badge-<?= isset($warnaVerif[$statusVerif]) ? $warnaVerif[$statusVerif] : 'secondary' ?> p-2">
                                <?= html_escape(isset($labelVerif[$statusVerif]) ? $labelVerif[$statusVerif] : $statusVerif) ?>
                            </span>
                            <?php if ($p && $statusVerif === 'DIAJUKAN') : ?>
                                <small class="d-block text-muted mt-1">
                                    Diajukan <?= html_escape($p->diajukan_at ?: '-') ?> oleh <?= html_escape($p->diajukan_by ?: '-') ?>.
                                </small>
                                <?php if (!empty($p->catatan_pengajuan)) : ?>
                                    <small class="d-block text-muted">
                                        <strong>Catatan pengajuan:</strong> <?= nl2br(html_escape($p->catatan_pengajuan)) ?>
                                    </small>
                                <?php endif; ?>
                            <?php elseif ($p && in_array($statusVerif, ['DISETUJUI', 'DITOLAK'], true)) : ?>
                                <small class="d-block text-muted mt-1">
                                    Diputuskan <?= html_escape($p->verifikasi_at ?: '-') ?> oleh <?= html_escape($p->verifikasi_by ?: 'Administrator') ?>.
                                </small>
                            <?php elseif ($p && $statusVerif === 'DRAFT' && !empty($p->ditarik_at)) : ?>
                                <small class="d-block text-muted mt-1">
                                    Pengajuan terakhir ditarik <?= html_escape($p->ditarik_at) ?>
                                    oleh <?= html_escape($p->ditarik_by ?: '-') ?>.
                                </small>
                            <?php endif; ?>
                        </div>
                        <?php if (!$bolehEdit) : ?>
                            <span class="badge badge-light border"><i class="fas fa-eye"></i> Mode baca</span>
                        <?php endif; ?>
                    </div>

                    <?php if ($disiapkanAdmin && $statusVerif === 'DRAFT') : ?>
                        <div class="border border-info rounded bg-white p-2 mt-2 small">
                            <strong class="text-info"><i class="fas fa-user-shield"></i> Disiapkan Administrator:</strong>
                            rencana ini dibuat/diubah oleh Administrator. Periksa kelengkapannya, lalu
                            ajukan verifikasi bila sudah sesuai.
                        </div>
                    <?php endif; ?>

                    <?php if ($p && $statusVerif === 'DITOLAK' && !empty($p->catatan_verifikasi)) : ?>
                        <div class="border border-danger rounded bg-white p-2 mt-2 small">
                            <strong class="text-danger"><i class="fas fa-times-circle"></i> Catatan penolakan:</strong>
                            <?= nl2br(html_escape($p->catatan_verifikasi)) ?>
                        </div>
                    <?php elseif ($p && $statusVerif === 'DIAJUKAN' && !empty($p->catatan_verifikasi)) : ?>
                        <div class="border border-warning rounded bg-white p-2 mt-2 small">
                            <strong>Catatan verifikasi sebelumnya:</strong>
                            <?= nl2br(html_escape($p->catatan_verifikasi)) ?>
                        </div>
                    <?php elseif ($p && $statusVerif === 'DRAFT' && !empty($p->catatan_verifikasi)) : ?>
                        <div class="border border-warning rounded bg-white p-2 mt-2 small">
                            <strong>Catatan verifikasi terakhir:</strong>
                            <?= nl2br(html_escape($p->catatan_verifikasi)) ?>
                            <span class="d-block text-muted mt-1">
                                Perbaiki rencana sesuai catatan ini, lalu ajukan verifikasi ulang.
                            </span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($bolehVerif && $statusVerif === 'DIAJUKAN') : ?>
                    <div class="border border-warning rounded bg-white p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div>
                                <strong><i class="fas fa-clipboard-check text-warning"></i> Rencana menunggu keputusan verifikasi.</strong>
                                <span class="d-block small text-muted">Periksa kelengkapan dan konsistensi strategi, lalu putuskan.</span>
                            </div>
                            <div class="mt-2">
                                <form method="post" action="<?= base_url('manrisk/perlakuan/putuskan/' . $risiko->id_register) ?>" class="d-inline">
                                    <button type="submit" name="aksi" value="setuju" class="btn btn-success btn-sm"
                                            onclick="return confirm('Setujui rencana ini?');">
                                        <i class="fas fa-check"></i> Setujui
                                    </button>
                                </form>
                                <a href="#verifikasi" class="btn btn-danger btn-sm">
                                    <i class="fas fa-times"></i> Tolak / Catatan
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- ============ KONTEKS ============ -->
                <div class="border rounded bg-light p-3 mb-3">
                    <div class="row">
                        <div class="col-md-3"><strong>Kode</strong><br><?= html_escape($risiko->kode_risiko) ?></div>
                        <div class="col-md-6"><strong>Risiko</strong><br><?= html_escape($risiko->risiko) ?></div>
                        <div class="col-md-3">
                            <strong>Keputusan Evaluasi</strong><br>
                            <?php if ($evaluasi) : ?>
                                <span class="badge badge-info"><?= html_escape($evaluasi->keputusan) ?></span>
                                &middot; residual <?= (int) $evaluasi->nilai_evaluasi ?>
                            <?php else : ?>
                                <span class="text-muted">belum dievaluasi</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if (!$evaluasi) : ?>
                    <!-- Tanpa kelas .alert: templates/footer.php menghapus .alert otomatis,
                         sehingga peringatan urutan kerja ini bisa hilang sebelum dibaca. -->
                    <div class="border border-warning rounded bg-light p-3 mb-3">
                        <i class="fas fa-exclamation-triangle text-warning"></i>
                        Risiko ini belum dievaluasi. Rencana perlakuan hanya dapat disimpan setelah
                        keputusan evaluasi ditetapkan.
                        <?php if ($bolehIsi) : ?>
                            <a href="<?= base_url('manrisk/evaluasi/form/' . $risiko->id_register) ?>" class="btn btn-sm btn-primary ml-2">
                                <i class="fas fa-balance-scale"></i> Evaluasi Sekarang
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php if ($alasanBaca !== '') : ?>
                    <div class="border border-secondary rounded bg-white p-2 mb-3 small">
                        <i class="fas fa-lock text-secondary"></i> <?= html_escape($alasanBaca) ?>
                    </div>
                <?php endif; ?>

                <fieldset <?= !$bolehEdit ? 'disabled' : '' ?>>

                    <!-- ============ SARAN STRATEGI ============ -->
                    <?php if ($keputusanEval && isset($saranStrategi[$keputusanEval])) : ?>
                        <div class="border border-info rounded bg-light p-2 mb-3 small">
                            <i class="fas fa-lightbulb text-info"></i>
                            <strong>Saran berdasarkan keputusan <?= html_escape($keputusanEval) ?>:</strong>
                            <?= html_escape($saranStrategi[$keputusanEval]) ?>
                            <span class="d-block text-muted mt-1">
                                Saran bukan pilihan otomatis. Sesuaikan strategi dengan penyebab dan sifat risiko;
                                jangan memakai satu strategi untuk semua risiko.
                            </span>
                        </div>
                    <?php endif; ?>

                    <!-- ============ STRATEGI ============ -->
                    <h6 class="text-primary border-bottom pb-1 mb-3">
                        <i class="fas fa-random"></i> Strategi Perlakuan <span class="text-danger">*</span>
                    </h6>

                    <div class="row mb-3">
                        <?php foreach ($strategi as $k => $nama) :
                            $terlarang = $k === 'ACCEPT' && $acceptTerlarang;
                            $dipilih = $strategiTerpilih === $k && !$terlarang;
                        ?>
                            <div class="col-md-3">
                                <div class="card h-100 border<?= $dipilih ? ' border-primary' : ($terlarang ? ' border-danger' : '') ?>">
                                    <div class="card-body p-2">
                                        <div class="custom-control custom-radio">
                                            <input type="radio" id="st_<?= $k ?>" name="strategi" value="<?= $k ?>"
                                                   class="custom-control-input"
                                                   <?= $dipilih ? 'checked' : '' ?>
                                                   <?= $terlarang ? 'disabled' : '' ?>>
                                            <label class="custom-control-label" for="st_<?= $k ?>">
                                                <strong><?= html_escape($k) ?></strong> — <?= html_escape($nama) ?>
                                            </label>
                                        </div>
                                        <small class="text-muted d-block mt-1"><?= html_escape($penjelasan[$k]) ?></small>
                                        <?php if ($terlarang) : ?>
                                            <small class="text-danger d-block mt-1">
                                                Tidak tersedia untuk keputusan <?= html_escape($keputusanEval) ?>.
                                            </small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="form-group">
                        <label for="alasan_strategi">Alasan Pemilihan Strategi <span class="text-danger">*</span></label>
                        <textarea name="alasan_strategi" id="alasan_strategi" rows="2" class="form-control"
                                  placeholder="Mengapa strategi ini dipilih untuk risiko ini"><?= html_escape($val('alasan_strategi')) ?></textarea>
                    </div>

                    <!-- ============ RENCANA ============ -->
                    <h6 class="text-primary border-bottom pb-1 mb-3 mt-4">
                        <i class="fas fa-tasks"></i> Rencana Tindakan
                    </h6>

                    <div class="form-group">
                        <label for="uraian_tindakan">Uraian Tindakan <span class="text-danger">*</span></label>
                        <textarea name="uraian_tindakan" id="uraian_tindakan" rows="3" class="form-control"
                                  placeholder="Langkah konkret yang akan dilakukan"><?= html_escape($val('uraian_tindakan')) ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="indikator_sukses">Indikator Keberhasilan <span class="text-danger">*</span></label>
                            <textarea name="indikator_sukses" id="indikator_sukses" rows="2" class="form-control"
                                      placeholder="Bagaimana keberhasilan diukur"><?= html_escape($val('indikator_sukses')) ?></textarea>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="sumber_daya">Sumber Daya yang Dibutuhkan</label>
                            <textarea name="sumber_daya" id="sumber_daya" rows="2" class="form-control"
                                      placeholder="SDM, peralatan, sistem, dsb."><?= html_escape($val('sumber_daya')) ?></textarea>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="output_hasil">Output / Hasil yang Diharapkan</label>
                            <textarea name="output_hasil" id="output_hasil" rows="2" class="form-control"
                                      placeholder="Hasil nyata setelah tindakan dijalankan, mis. penurunan kehilangan air menjadi 18%"><?= html_escape($val('output_hasil')) ?></textarea>
                            <small class="text-muted">Formulir 4 BPKP: output/hasil konkret, bukan sekadar kegiatan.</small>
                        </div>
                        <div class="form-group col-md-6">
                            <label>Target Residual setelah Perlakuan <small class="text-muted">opsional</small></label>
                            <div class="form-row">
                                <div class="col-6">
                                    <select name="target_l" id="target_l" class="form-control">
                                        <option value="">— Kemungkinan —</option>
                                        <?php
                                        $labelL = [1 => '1 · Sangat Jarang', 2 => '2 · Jarang', 3 => '3 · Kadang', 4 => '4 · Sering', 5 => '5 · Hampir Pasti'];
                                        foreach ($labelL as $i => $tx) : ?>
                                            <option value="<?= $i ?>" <?= (string) $val('target_l') === (string) $i ? 'selected' : '' ?>><?= $tx ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <select name="target_d" id="target_d" class="form-control">
                                        <option value="">— Dampak —</option>
                                        <?php
                                        $labelD = [1 => '1 · Tidak Signifikan', 2 => '2 · Minor', 3 => '3 · Moderat', 4 => '4 · Signifikan', 5 => '5 · Sangat Signifikan'];
                                        foreach ($labelD as $i => $tx) : ?>
                                            <option value="<?= $i ?>" <?= (string) $val('target_d') === (string) $i ? 'selected' : '' ?>><?= $tx ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                            <div class="mt-2 small" id="target_info">
                                <?php if ($residualSekarang !== null) : ?>
                                    Residual sekarang:
                                    <span class="badge" style="background-color:<?= $warnaSekarang ?>;color:#fff">
                                        <?= (int) $residualSekarang ?><?= $levelSekarang ? ' · ' . html_escape($levelSekarang) : '' ?>
                                    </span>
                                <?php endif; ?>
                                <span id="target_preview" class="ml-1"></span>
                            </div>
                            <small class="text-muted">Kosongkan bila target belum ditetapkan. Nilai = L &times; D dihitung otomatis.</small>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group col-md-3">
                            <label for="anggaran_biaya">Anggaran Biaya (Rp) <small class="text-muted">opsional</small></label>
                            <input type="text" inputmode="numeric" name="anggaran_biaya" id="anggaran_biaya" class="form-control"
                                   placeholder="mis. 25.000.000" value="<?= html_escape($val('anggaran_biaya')) ?>">
                            <small class="text-muted">Boleh memakai titik ribuan; kosongkan bila tidak ada anggaran.</small>
                        </div>
                        <div class="form-group col-md-3">
                            <label for="jadwal_mulai">Jadwal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="jadwal_mulai" id="jadwal_mulai" class="form-control" value="<?= html_escape($val('jadwal_mulai')) ?>">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="jadwal_selesai">Jadwal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="jadwal_selesai" id="jadwal_selesai" class="form-control" value="<?= html_escape($val('jadwal_selesai')) ?>">
                        </div>
                        <div class="form-group col-md-3">
                            <label for="id_pic">PIC (Penanggung Jawab) <span class="text-danger">*</span></label>
                            <select name="id_pic" id="id_pic" class="form-control">
                                <option value="">— pilih PIC —</option>
                                <?php foreach ($pic_list as $pc) : ?>
                                    <option value="<?= $pc->id_pic ?>" <?= (string) $val('id_pic') === (string) $pc->id_pic ? 'selected' : '' ?>>
                                        <?= html_escape($pc->nama_pic) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="status_laksana">Status Pelaksanaan <span class="text-danger">*</span></label>
                        <select name="status_laksana" id="status_laksana" class="form-control" style="max-width:260px">
                            <?php foreach ($status_laksana as $s) : ?>
                                <option value="<?= $s ?>" <?= $val('status_laksana', 'BELUM') === $s ? 'selected' : '' ?>>
                                    <?= html_escape($labelStatus[$s]) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted d-block">Status ini juga dapat diperbarui dari catatan Monitoring.</small>
                    </div>

                </fieldset>

                <!-- ============ MONITORING TERKAIT ============ -->
                <?php if ($monitoring) : ?>
                    <h6 class="text-primary border-bottom pb-1 mb-3 mt-4">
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
                                        <td><?= html_escape($m->tanggal_review) ?></td>
                                        <td><?= (int) $m->triwulan ?></td>
                                        <td><small><?= html_escape($m->hasil_monitoring) ?></small></td>
                                        <td class="text-center">
                                            <span class="badge <?= $m->kontrol_masih_efektif === 'YA' ? 'badge-success' : ($m->kontrol_masih_efektif === 'TIDAK' ? 'badge-danger' : 'badge-warning') ?>">
                                                <?= html_escape($m->kontrol_masih_efektif) ?>
                                            </span>
                                        </td>
                                        <td class="text-center"><?= $m->perlu_reassess ? 'YA' : 'TIDAK' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>

            </div>

            <div class="card-footer">
                <?php if ($bolehEdit) : ?>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perlakuan</button>
                <?php else : ?>
                    <span class="text-muted small"><i class="fas fa-lock"></i> Form dalam mode baca.</span>
                <?php endif; ?>
                <a href="<?= base_url('manrisk/perlakuan') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Perlakuan
                </a>
            </div>

            <?= form_close() ?>
        </div>

        <!-- ============ PENGAJUAN VERIFIKASI (UNIT) ============ -->
        <?php if ($bolehIsi && !$bolehVerif) : ?>
            <div class="card card-outline card-info">
                <div class="card-header">
                    <strong><i class="fas fa-paper-plane"></i> Pengajuan Verifikasi</strong>
                </div>
                <div class="card-body">
                    <?php if ($statusVerif === 'DIAJUKAN') : ?>
                        <p class="mb-2">
                            Rencana sedang menunggu keputusan Administrator/Tim Satgas.
                            Selama menunggu, rencana tidak dapat diubah.
                        </p>
                        <?php if ($bolehTarik) : ?>
                            <form method="post" action="<?= base_url('manrisk/perlakuan/tarik/' . $risiko->id_register) ?>">
                                <button type="submit" class="btn btn-outline-danger"
                                        onclick="return confirm('Tarik pengajuan <?= html_escape($risiko->kode_risiko) ?> dan kembalikan ke DRAFT?');">
                                    <i class="fas fa-undo"></i> Tarik Pengajuan
                                </button>
                            </form>
                            <small class="d-block text-muted mt-1">
                                Gunakan bila ada perbaikan sebelum Administrator memutuskan.
                            </small>
                        <?php endif; ?>
                    <?php elseif (in_array($statusVerif, ['DRAFT', 'DITOLAK'], true)) : ?>
                        <?php if (!$terbuka) : ?>
                            <p class="mb-0 text-muted">Periode penanganan risiko sedang dikunci.</p>
                        <?php elseif ($lengkap) : ?>
                            <p class="mb-2">
                                Rencana sudah lengkap. Ajukan untuk diverifikasi Administrator/Tim Satgas.
                            </p>
                            <form method="post" action="<?= base_url('manrisk/perlakuan/ajukan/' . $risiko->id_register) ?>">
                                <div class="form-group">
                                    <label for="catatan_pengajuan">Catatan untuk Administrator (opsional)</label>
                                    <textarea name="catatan_pengajuan" id="catatan_pengajuan" rows="2"
                                              class="form-control" placeholder="Mis. rencana sudah dibahas dengan Kepala UPK."></textarea>
                                </div>
                                <button type="submit" class="btn btn-success"
                                        onclick="return confirm('Ajukan rencana <?= html_escape($risiko->kode_risiko) ?> untuk verifikasi? Selama menunggu, rencana tidak dapat diubah.');">
                                    <i class="fas fa-paper-plane"></i> Ajukan Verifikasi
                                </button>
                            </form>
                        <?php else : ?>
                            <p class="mb-0 text-muted">
                                Lengkapi strategi, alasan, uraian, indikator, PIC, dan jadwal terlebih dahulu
                                sebelum mengajukan.
                            </p>
                        <?php endif; ?>
                    <?php elseif ($statusVerif === 'DISETUJUI') : ?>
                        <p class="mb-0 text-success">
                            <i class="fas fa-check-circle"></i>
                            Rencana sudah disetujui Administrator. Hubungi Administrator bila perlu perbaikan.
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- ============ PANEL VERIFIKASI ADMINISTRATOR ============ -->
        <?php if ($bolehVerif) : ?>
            <div class="card card-outline card-warning" id="verifikasi">
                <div class="card-header">
                    <strong><i class="fas fa-clipboard-check"></i> Verifikasi Administrator</strong>
                </div>
                <div class="card-body">
                    <?php if ($statusVerif === 'DIAJUKAN') : ?>
                        <p class="mb-2">
                            Rencana ini sedang diajukan. Periksa kelengkapan dan konsistensi strategi dengan
                            keputusan evaluasi sebelum memutuskan.
                        </p>
                        <?= form_open('manrisk/perlakuan/putuskan/' . $risiko->id_register) ?>
                            <div class="form-group">
                                <label for="catatan_verifikasi">Catatan Verifikasi</label>
                                <textarea name="catatan_verifikasi" id="catatan_verifikasi" rows="2" class="form-control"
                                          placeholder="Wajib diisi bila menolak; opsional bila menyetujui."></textarea>
                            </div>
                            <button type="submit" name="aksi" value="setuju" class="btn btn-success"
                                    onclick="return confirm('Setujui rencana perlakuan ini?');">
                                <i class="fas fa-check"></i> Setujui
                            </button>
                            <button type="submit" name="aksi" value="tolak" class="btn btn-danger"
                                    onclick="return confirm('Tolak rencana perlakuan ini? Catatan alasan wajib diisi.');">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        <?= form_close() ?>
                    <?php elseif (in_array($statusVerif, ['DISETUJUI', 'DITOLAK'], true)) : ?>
                        <p class="mb-2">
                            Rencana sudah diputuskan. Buka verifikasi bila unit perlu memperbaiki data;
                            status akan kembali <strong>DRAFT</strong>.
                        </p>
                        <?= form_open('manrisk/perlakuan/putuskan/' . $risiko->id_register) ?>
                            <div class="form-group">
                                <label for="catatan_verifikasi">Catatan Alasan Membuka <span class="text-danger">*</span></label>
                                <textarea name="catatan_verifikasi" id="catatan_verifikasi" rows="2" class="form-control"
                                          placeholder="Jelaskan alasan verifikasi dibuka kembali." required></textarea>
                            </div>
                            <button type="submit" name="aksi" value="buka" class="btn btn-warning"
                                    onclick="return confirm('Buka verifikasi dan kembalikan status ke DRAFT?');">
                                <i class="fas fa-unlock"></i> Buka Verifikasi
                            </button>
                        <?= form_close() ?>
                    <?php else : ?>
                        <p class="mb-2 text-muted">
                            Rencana masih <strong>DRAFT</strong>. Unit harus mengajukan verifikasi terlebih dahulu.
                            Administrator dapat membantu melengkapi data unit.
                        </p>
                        <?php if ($terbuka && $p && $lengkap) : ?>
                            <hr>
                            <p class="mb-2">
                                <strong>Jalur darurat:</strong> ajukan atas nama unit bila UPK/PIC tidak dapat
                                mengakses aplikasi. Catatan alasan wajib diisi dan tercatat di audit.
                            </p>
                            <form method="post" action="<?= base_url('manrisk/perlakuan/ajukan/' . $risiko->id_register) ?>">
                                <div class="form-group">
                                    <label for="catatan_pengajuan_admin">Catatan Alasan <span class="text-danger">*</span></label>
                                    <textarea name="catatan_pengajuan" id="catatan_pengajuan_admin" rows="2"
                                              class="form-control" required
                                              placeholder="Mis. UPK tidak dapat mengakses aplikasi; data telah diverifikasi lewat telepon."></textarea>
                                </div>
                                <button type="submit" class="btn btn-warning"
                                        onclick="return confirm('Ajukan rencana ini atas nama unit?');">
                                    <i class="fas fa-paper-plane"></i> Ajukan atas Nama Unit
                                </button>
                            </form>
                        <?php elseif ($p && !$lengkap) : ?>
                            <small class="text-muted d-block">
                                Rencana belum lengkap; lengkapi dulu sebelum dapat diajukan.
                            </small>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($statusVerif === 'DIAJUKAN') : ?>
            <div class="border border-warning rounded bg-white p-3 small">
                <i class="fas fa-clock text-warning"></i>
                Rencana sedang menunggu keputusan Administrator/Tim Satgas.
            </div>
        <?php endif; ?>

    </div>
</section>
</div>

<script>
(function () {
    var peta = <?= json_encode($petaLevel) ?>;
    var l = document.getElementById('target_l');
    var d = document.getElementById('target_d');
    var out = document.getElementById('target_preview');
    if (!l || !d || !out) {
        return;
    }

    function level(skor) {
        for (var i = 0; i < peta.length; i++) {
            if (skor >= peta[i].min && skor <= peta[i].max) {
                return peta[i];
            }
        }
        return null;
    }

    function gambar() {
        if (l.value === '' || d.value === '') {
            out.innerHTML = '<span class="text-muted">Target belum diisi.</span>';
            return;
        }
        var skor = parseInt(l.value, 10) * parseInt(d.value, 10);
        var t = level(skor);
        out.innerHTML = '&rarr; Target <strong>' + l.value + ' &times; ' + d.value + ' = ' + skor + '</strong>'
            + (t ? ' <span class="badge" style="background-color:' + t.warna + ';color:#fff">' + t.nama + '</span>' : '');
    }

    l.addEventListener('change', gambar);
    d.addEventListener('change', gambar);
    gambar();
})();
</script>

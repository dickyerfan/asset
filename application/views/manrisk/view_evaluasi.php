<?php

/**
 * Daftar evaluasi risiko + rekap keputusan (ISO 31000 Klausa 6.6).
 */
$warna = [];
foreach ($tingkat as $t) {
    $warna[$t->nama_tingkat] = $t->warna;
}
$badge = function ($level) use ($warna) {
    if ($level === null || $level === '') {
        return '<span class="badge badge-secondary">—</span>';
    }
    $w = isset($warna[$level]) ? $warna[$level] : '#6c757d';
    return '<span class="badge" style="background-color:' . $w . ';color:#fff">' . html_escape($level) . '</span>';
};
$warnaKeputusan = [
    'Accept'  => 'secondary',
    'Monitor' => 'info',
    'Treat'   => 'warning',
    'Escalate' => 'danger',
];
$tampilEfektivitas = function ($ef) {
    $ef = trim((string) $ef);
    if (!in_array($ef, ['TE', 'KE', 'E'], true)) {
        return '<span class="text-muted">—</span>';
    }
    $kelas = $ef === 'E' ? 'badge-success' : ($ef === 'KE' ? 'badge-warning' : 'badge-danger');
    // Cukup singkatan TE/KE/E — kepanjangannya ada di kepala kolom.
    return '<span class="badge ' . $kelas . '" title="' . ($ef === 'E' ? 'Efektif' : ($ef === 'KE' ? 'Kurang Efektif' : 'Tidak Efektif')) . '">' . $ef . '</span>';
};
$tampilSkorLevel = function ($nilai, $level) use ($badge) {
    if ($nilai === null || $nilai === '') {
        return '<span class="text-muted">—</span>';
    }
    return '<strong>' . (int) $nilai . '</strong> ' . $badge($level);
};
$bolehEvaluasi = !empty($boleh_evaluasi);
$bolehTulis = !empty($boleh_tulis);
$bolehIsi = !empty($boleh_isi);
$total = count($daftar);
$terevaluasi = 0;
foreach ($daftar as $r) {
    if (!empty($evals[$r->id_register])) {
        $terevaluasi++;
    }
}
// PR (prioritas risiko) diturunkan dari urutan TR residual: skor tertinggi
// mendapat prioritas tertinggi (1). Skor yang sama mendapat PR yang sama.
$skorUnik = [];
foreach ($daftar as $r) {
    if (isset($r->nilai_residual) && $r->nilai_residual !== null) {
        $skorUnik[] = (int) $r->nilai_residual;
    }
}
$skorUnik = array_values(array_unique($skorUnik));
rsort($skorUnik, SORT_NUMERIC);
$prioritasDariSkor = [];
foreach ($skorUnik as $i => $s) {
    $prioritasDariSkor[$s] = $i + 1;
}
$no = 0;
$cetakParams = array_filter((array) $filter, function ($v) {
    return $v !== '' && $v !== null && $v !== -1;
});
if (!empty($filter_review)) {
    $cetakParams['review'] = $filter_review;
}
$cetakUrl = base_url('manrisk/evaluasi/cetak_pdf') . '?' . http_build_query($cetakParams);
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <!-- ============== REKAP ============== -->
        <div class="row">
            <div class="col-md-4 col-6">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3><?= $terevaluasi ?>/<?= $total ?></h3>
                        <p>Sudah Dievaluasi</p>
                    </div>
                    <div class="icon"><i class="fas fa-balance-scale"></i></div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <a href="<?= base_url('manrisk/evaluasi?review=PERLU_REVIEW') ?>" class="d-block text-decoration-none">
                    <div class="small-box" style="background:#6f42c1;color:#fff;">
                        <div class="inner">
                            <h3><?= isset($rekap_review['PERLU_REVIEW']) ? $rekap_review['PERLU_REVIEW'] : 0 ?></h3>
                            <p>Perlu Review (override band)</p>
                        </div>
                        <div class="icon"><i class="fas fa-flag"></i></div>
                    </div>
                </a>
            </div>
            <div class="col-md-4 col-6">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3><?= (int) $eskalasi ?></h3>
                        <p>Risiko Perlu Eskalasi</p>
                    </div>
                    <div class="icon"><i class="fas fa-arrow-up"></i></div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3><?= isset($rekap['Treat']) ? $rekap['Treat'] : 0 ?></h3>
                        <p>Perlu Ditangani</p>
                    </div>
                    <div class="icon"><i class="fas fa-tools"></i></div>
                </div>
            </div>
            <div class="col-md-4 col-6">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3><?= (isset($rekap['Accept']) ? $rekap['Accept'] : 0) + (isset($rekap['Monitor']) ? $rekap['Monitor'] : 0) ?></h3>
                        <p>Diterima / Dipantau</p>
                    </div>
                    <div class="icon"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>

        <!-- ============== FILTER ============== -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <form method="get" action="<?= base_url('manrisk/evaluasi') ?>" class="form-inline">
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
                        <label for="f_kep" class="mr-2">Keputusan</label>
                        <select name="keputusan" id="f_kep" class="form-control">
                            <option value="">Semua</option>
                            <?php foreach ($keputusan as $k) : ?>
                                <option value="<?= $k ?>" <?= isset($filter['keputusan']) && $filter['keputusan'] === $k ? 'selected' : '' ?>><?= $k ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_rev" class="mr-2">Status Review</label>
                        <select name="review" id="f_rev" class="form-control">
                            <option value="">Semua</option>
                            <option value="PERLU_REVIEW" <?= isset($filter_review) && $filter_review === 'PERLU_REVIEW' ? 'selected' : '' ?>>Perlu Review</option>
                            <option value="SESUAI" <?= isset($filter_review) && $filter_review === 'SESUAI' ? 'selected' : '' ?>>Sesuai Band</option>
                            <option value="DITINJAU" <?= isset($filter_review) && $filter_review === 'DITINJAU' ? 'selected' : '' ?>>Sudah Ditinjau</option>
                        </select>
                    </div>

                    <button type="submit" class="neumorphic-button mb-2"><i class="fas fa-filter"></i> Tampilkan</button>
                    <a href="<?= base_url('manrisk/evaluasi') ?>" class="neumorphic-button mb-2 ml-2"><i class="fas fa-undo"></i> Reset</a>
                </form>
            </div>
        </div>

        <div class="row align-items-center mb-2">
            <div class="col-md-8">
                <h4 class="mb-0">
                    <?= strtoupper($title) ?> <?= $tahun ?>
                    <?php if (empty($akses_semua)) : ?>
                        <span class="badge badge-light border ml-1" title="Daftar & rekap dibatasi ke unit Anda">
                            <i class="fas fa-user-tag"></i> Unit Anda
                        </span>
                    <?php endif; ?>
                </h4>
                <small class="text-muted">
                    Perbandingan hasil analisis terhadap <strong>kriteria risiko</strong>
                    (tingkat risiko &amp; risk appetite) &rarr; keputusan Accept / Monitor / Treat / Escalate.
                </small>
                <div class="small text-muted mt-1">
                    <i class="fas fa-user-shield"></i>
                    Skor yang dievaluasi adalah <strong>residual</strong> hasil Analisa; Administrator/Tim Satgas
                    menetapkan <strong>keputusan</strong> (bukan skor baru). UPK/PIC hanya melihat.
                    Evaluasi baru aktif setelah <strong>residual disetujui</strong> Administrator (Tahap 4).
                    Keputusan yang berbeda dari rekomendasi band masuk antrean review.
                </div>
            </div>
            <div class="col-md-4 text-md-right">
                <a href="<?= $cetakUrl ?>" target="_blank" rel="noopener" class="btn btn-outline-danger btn-sm" title="Buka PDF A4 landscape (Dompdf), sesuai filter saat ini">
                    <i class="fas fa-file-pdf"></i> Cetak / PDF
                </a>
                <a href="<?= base_url('manrisk/analisa') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-calculator"></i> Analisa
                </a>
                <a href="<?= base_url('manrisk/register') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-list"></i> Register
                </a>
            </div>
        </div>

        <!-- ============== TABEL ============== -->
        <div class="card card-outline card-primary">
            <div class="card-body table-responsive">

                <!-- Kolom Band & Status Review TIDAK diisi di form: keduanya
                     dihitung otomatis oleh server saat evaluasi disimpan. -->
                <details class="mb-2">
                    <summary class="small text-primary" style="cursor:pointer">
                        <i class="fas fa-info-circle"></i>
                        Dari mana nilai <strong>Band</strong> dan <strong>Status Review</strong>?
                    </summary>
                    <div class="small text-muted mt-2">
                        <p class="mb-1">
                            <strong>Skor yang dievaluasi</strong> adalah <strong>skor residual</strong> yang
                            sudah disetujui Administrator pada Tahap Analisa. Evaluasi tidak membuat nilai baru.
                        </p>
                        <p class="mb-1">
                            <strong>Band</strong> = rekomendasi otomatis dari skala risiko aktif.
                            Server mengambil <code>aksi</code> pada level yang sesuai dengan
                            <strong>skor residual</strong> (<code>mri_tingkat_risiko.aksi</code>),
                            jadi nilainya selalu <em>Accept / Monitor / Treat / Escalate</em>
                            mengikuti residual — tidak diketik manual.
                        </p>
                        <p class="mb-1">
                            <strong>Status Review</strong> juga otomatis, hasil perbandingan
                            keputusan dengan band:
                        </p>
                        <ul class="mb-1 pl-3">
                            <li><span class="badge badge-secondary">Sesuai</span> — keputusan sama dengan band.</li>
                            <li><span class="badge badge-warning">Perlu Review</span> — keputusan berbeda dari band, menunggu ditinjau.</li>
                            <li><span class="badge badge-success">Ditinjau</span> — override sudah ditinjau dan dicatat.</li>
                        </ul>
                        <p class="mb-0">
                            Karena itu form tidak menyediakan isian skor evaluasi.
                            Yang diisi hanya <strong>Keputusan</strong> (Admin/Tim Satgas),
                            <strong>Alasan</strong>, <strong>Triwulan</strong>, dan bila perlu
                            <strong>Eskalasi</strong>; Band &amp; Status Review hanya tampil
                            di menu detail/form Evaluasi (tidak ditampilkan di tabel daftar ini),
                            begitu juga TW dan Eskalasi.
                        </p>
                    </div>
                </details>

                <!-- Tabel daftar mengikuti Formulir Evaluasi Risiko BPKP
                     (Lampiran 3.b): Pengendalian yang Ada (Uraian | Desain A/T |
                     Efektivitas TE/KE/E), P, D, TR (Skor — Level), PR (prioritas
                     dari urutan TR), Pemilik Risiko, Keputusan.
                     Band, Status Review, TW, dan Eskalasi TIDAK dihapus —
                     hanya tidak ditampilkan di daftar ini; semuanya tetap
                     ada di data alur serta tampil di menu detail/form. -->
                <table class="table table-bordered table-hover" id="tabel_evaluasi" style="width:100%">
                    <thead class="thead-light">
                        <tr>
                            <th rowspan="2" class="text-center align-middle">No</th>
                            <th rowspan="2" class="align-middle">Kode Risiko</th>
                            <th rowspan="2" class="align-middle">Pernyataan Risiko</th>
                            <th colspan="3" class="text-center">Pengendalian yang Ada</th>
                            <th rowspan="2" class="text-center align-middle">P</th>
                            <th rowspan="2" class="text-center align-middle">D</th>
                            <th rowspan="2" class="text-center align-middle">TR<br><small class="font-weight-normal">(Skor — Level)</small></th>
                            <th rowspan="2" class="text-center align-middle" title="Prioritas risiko: urutan TR residual, skor tertinggi = prioritas tertinggi">PR</th>
                            <th rowspan="2" class="align-middle">Pemilik Risiko</th>
                            <th rowspan="2" class="text-center align-middle">Keputusan</th>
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
                                <td colspan="13" class="text-center text-muted py-4">Belum ada risiko yang ditandai diproses (atau tidak sesuai filter). <a href="<?= base_url('manrisk/register') ?>">Tandai di Register</a>.</td>
                            </tr>
                        <?php endif; ?>
                        <?php foreach ($daftar as $r) :
                            $no++;
                            $e = isset($evals[$r->id_register]) ? $evals[$r->id_register] : null;
                            $adaResidual = isset($r->nilai_residual) && $r->nilai_residual !== null;
                            $kontrolAda = trim((string) (isset($r->kontrol_ada) ? $r->kontrol_ada : '')) === 'Ada';
                            $kontrolUraian = trim((string) (isset($r->kontrol_uraian) ? $r->kontrol_uraian : ''));
                            $pernyataan = isset($r->peristiwa_risiko) && trim((string) $r->peristiwa_risiko) !== ''
                                ? $r->peristiwa_risiko
                                : $r->risiko;
                            $pr = ($adaResidual && isset($prioritasDariSkor[(int) $r->nilai_residual]))
                                ? $prioritasDariSkor[(int) $r->nilai_residual]
                                : null;
                        ?>
                            <tr>
                                <td class="text-center"><?= $no ?></td>
                                <td><a href="<?= base_url('manrisk/register/detail/' . $r->id_register) ?>" style="text-decoration: none;"><strong><?= html_escape($r->kode_risiko) ?></strong></a></td>
                                <td>
                                    <?= html_escape($pernyataan) ?>
                                    <?php if (!empty($r->nama_bagian)) : ?>
                                        <div><small class="text-muted"><?= html_escape($r->nama_bagian) ?></small></div>
                                    <?php endif; ?>
                                </td>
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
                                <td class="text-center"><?= ($adaResidual && isset($r->residual_l) && $r->residual_l !== null) ? (int) $r->residual_l : '<span class="text-muted">—</span>' ?></td>
                                <td class="text-center"><?= ($adaResidual && isset($r->residual_d) && $r->residual_d !== null) ? (int) $r->residual_d : '<span class="text-muted">—</span>' ?></td>
                                <td class="text-center text-nowrap"><?= $tampilSkorLevel($r->nilai_residual, $r->level_residual) ?></td>
                                <td class="text-center"><?= $pr !== null ? '<strong>' . (int) $pr . '</strong>' : '<span class="text-muted">—</span>' ?></td>
                                <td><small><?= html_escape(isset($r->nama_pemilik) && trim((string) $r->nama_pemilik) !== '' ? $r->nama_pemilik : '-') ?></small></td>
                                <td class="text-center">
                                    <?php if ($e) : ?>
                                        <span class="badge badge-<?= isset($warnaKeputusan[$e->keputusan]) ? $warnaKeputusan[$e->keputusan] : 'secondary' ?>">
                                            <?= html_escape($e->keputusan) ?>
                                        </span>
                                        <?php if (!empty($e->status_review) && $e->status_review !== 'SESUAI') : ?>
                                            <div class="mt-1"><small title="Status review — detail di menu form Evaluasi"><i class="fa fa-<?= $e->status_review === 'PERLU_REVIEW' ? 'flag text-warning' : 'check-circle text-success' ?>"></i></small></div>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php
                                    $residualOk = $r->status_residual === 'DISETUJUI';
                                    $residualAda = $r->nilai_residual !== null;
                                    // Tombol Detail selalu ada dan membuka halaman
                                    // detail Evaluasi (baca-saja: Band, Status Review,
                                    // TW, Eskalasi) — TERPISAH dari form Ubah.
                                    // Tombol-tombol di kolom ini disusun vertikal ke
                                    // bawah (btn-block bertumpuk) agar kolom Aksi
                                    // tidak melebar ke kanan.
                                    ?>
                                    <div class="d-flex flex-column" style="gap:4px;min-width:110px">
                                    <a href="<?= base_url('manrisk/evaluasi/detail/' . $r->id_register) ?>" class="btn btn-sm btn-block btn-outline-primary" title="Detail evaluasi (baca-saja: Band, Status Review, TW, Eskalasi)">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <?php if ($e && $e->status_review === 'PERLU_REVIEW' && !empty($boleh_review)) : ?>
                                        <a href="<?= base_url('manrisk/evaluasi/review/' . (int) $e->id_evaluasi) ?>" class="btn btn-sm btn-block btn-warning" title="Tinjau override band">
                                            <i class="fas fa-flag"></i> Review
                                        </a>
                                    <?php elseif ($e && $e->status_review === 'DITINJAU' && !empty($boleh_review)) : ?>
                                        <a href="<?= base_url('manrisk/evaluasi/review/' . (int) $e->id_evaluasi) ?>" class="btn btn-sm btn-block btn-outline-success" title="Lihat catatan review">
                                            <i class="fas fa-clipboard-check"></i> Review
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($bolehEvaluasi) : ?>
                                        <?php if (!$residualAda) : ?>
                                            <span class="badge badge-secondary" title="Residual belum ada; isi di menu Analisa">
                                                <i class="fas fa-hourglass-start"></i> Belum dianalisis
                                            </span>
                                            <?php if ($bolehIsi) : ?>
                                                <a href="<?= base_url('manrisk/analisa/isi/' . $r->id_register) ?>" class="btn btn-sm btn-block btn-link px-1" title="Buka menu Analisa">Buka Analisa</a>
                                            <?php endif; ?>
                                        <?php elseif ($r->status_residual === 'DRAFT') : ?>
                                            <span class="badge badge-secondary" title="Residual sudah diisi tetapi belum diajukan">
                                                <i class="fas fa-pen"></i> Belum diajukan
                                            </span>
                                            <?php if ($bolehIsi) : ?>
                                                <a href="<?= base_url('manrisk/analisa/isi/' . $r->id_register) ?>" class="btn btn-sm btn-block btn-link px-1" title="Buka menu Analisa">Buka Analisa</a>
                                            <?php endif; ?>
                                        <?php elseif ($r->status_residual === 'DIAJUKAN') : ?>
                                            <span class="badge badge-warning" title="Menunggu verifikasi Administrator">
                                                <i class="fas fa-hourglass-half"></i> Menunggu verifikasi
                                            </span>
                                        <?php elseif ($r->status_residual === 'DITOLAK') : ?>
                                            <span class="badge badge-danger" title="Residual ditolak; perbaiki di menu Analisa">
                                                <i class="fas fa-times-circle"></i> Residual ditolak
                                            </span>
                                            <?php if ($bolehIsi) : ?>
                                                <a href="<?= base_url('manrisk/analisa/isi/' . $r->id_register) ?>" class="btn btn-sm btn-block btn-link px-1" title="Buka menu Analisa">Buka Analisa</a>
                                            <?php endif; ?>
                                        <?php elseif (!$residualOk) : ?>
                                            <span class="badge badge-secondary" title="Residual belum siap dievaluasi">
                                                Belum siap dievaluasi
                                            </span>
                                        <?php elseif (!$bolehTulis) : ?>
                                            <span class="badge badge-secondary" title="Periode evaluasi sedang dikunci">
                                                <i class="fas fa-lock"></i> Terkunci
                                            </span>
                                        <?php else : ?>
                                            <a href="<?= base_url('manrisk/evaluasi/form/' . $r->id_register) ?>" class="btn btn-sm btn-block btn-<?= $e ? 'outline-secondary' : 'primary' ?>">
                                                <i class="fas fa-<?= $e ? 'edit' : 'plus' ?>"></i>
                                                <?= $e ? 'Ubah' : 'Evaluasi' ?>
                                            </a>
                                        <?php endif; ?>
                                    <?php else : ?>
                                        <?php if (!$e) : ?>
                                            <span class="badge badge-dark border" title="Belum ada evaluasi dari Administrator/Tim Satgas">
                                                Belum dievaluasi
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ============== ARTI KEPUTUSAN ============== -->
        <div class="card card-outline card-info">
            <div class="card-header">
                <strong>Arti Keputusan</strong>
                <small class="text-muted ml-2">acuan singkat saat mengisi form Evaluasi</small>
            </div>
            <div class="card-body py-2">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered mb-2">
                        <thead class="thead-light">
                            <tr>
                                <th style="width:100px">Keputusan</th>
                                <th style="width:24%">Artinya</th>
                                <th style="width:32%">Kapan dipilih</th>
                                <th>Akibatnya</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><span class="badge badge-secondary">Accept</span></td>
                                <td><small>Risiko diterima apa adanya &mdash; sisa risiko masih dalam batas appetite.</small></td>
                                <td><small>Skor residual &le; appetite kategori, dampak kecil, kontrol memadai.
                                        <em>Contoh: skor 6, appetite 10.</em></small></td>
                                <td><small>Tidak wajib rencana perlakuan; cukup pemantauan rutin.</small></td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-info">Monitor</span></td>
                                <td><small>Risiko belum perlu ditangani sekarang, tetapi harus diawasi.</small></td>
                                <td><small>Masih dalam appetite namun mendekati batas, atau level menengah dengan kontrol berjalan.
                                        <em>Contoh: skor 12, appetite 15.</em></small></td>
                                <td><small>Dicatat di Monitoring tiap triwulan; bila tren naik, ubah ke <code>Treat</code>.</small></td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-warning">Treat</span></td>
                                <td><small>Risiko wajib diturunkan dengan tindakan nyata (mitigasi).</small></td>
                                <td><small>Skor melebihi appetite kategori atau level Tinggi dan berdampak pada sasaran/KPI.
                                        <em>Contoh: skor 18, appetite 15.</em></small></td>
                                <td><small>Wajib disusun di menu <strong>Perlakuan</strong> (strategi, PIC, jadwal, anggaran); terhitung &ldquo;perlu ditindaklanjuti&rdquo; di Laporan.</small></td>
                            </tr>
                            <tr>
                                <td><span class="badge badge-danger">Escalate</span></td>
                                <td><small>Risiko di luar kewenangan unit &mdash; keputusan diserahkan ke atasan.</small></td>
                                <td><small>Skor melewati batas eskalasi kategori, berdampak lintas unit/strategis, atau butuh keputusan Direksi/Komite.
                                        <em>Contoh: skor 22, batas eskalasi 15.</em></small></td>
                                <td><small>Centang <strong>Perlu Eskalasi</strong> + isi <strong>Eskalasi ke</strong> agar muncul di kartu &ldquo;Risiko Perlu Eskalasi&rdquo; dashboard.</small></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <p class="small text-muted mb-0">
                    <i class="fas fa-info-circle"></i>
                    Keputusan boleh berbeda dari <strong>Band</strong>, tetapi akan berstatus
                    <span class="badge badge-warning">Perlu Review</span> sampai ditinjau.
                    Sesuai materi CRMO, peninjauan override dilakukan oleh
                    <strong>Administrator &amp; Auditor</strong>; keputusan evaluasi
                    ditetapkan <strong>Administrator/Tim Satgas</strong> dari skor residual.
                    Panduan lengkap juga tersedia di dalam form (bagian
                    &ldquo;Panduan memilih Keputusan&rdquo;).
                </p>
            </div>
        </div>

    </div>
</section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#tabel_evaluasi').DataTable({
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
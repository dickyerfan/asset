<?php

/**
 * Daftar rencana perlakuan risiko (ISO 31000 Klausa 6.7).
 *
 * Menampilkan status pelaksanaan dan status verifikasi rencana. Rencana baru
 * harus diajukan unit lalu disetujui Administrator sebelum dianggap final.
 */
$labelStatus = ['BELUM' => 'secondary', 'DALAM_PROSES' => 'warning', 'SELESAI' => 'success'];
$warnaKeputusan = ['Accept' => 'secondary', 'Monitor' => 'info', 'Treat' => 'warning', 'Escalate' => 'danger'];
$warnaVerif = [
    'DRAFT'     => 'secondary',
    'DIAJUKAN'  => 'warning',
    'DISETUJUI' => 'success',
    'DITOLAK'   => 'danger',
];
$labelVerif = isset($label_verifikasi) ? $label_verifikasi : [
    'DRAFT' => 'Draft', 'DIAJUKAN' => 'Menunggu Verifikasi',
    'DISETUJUI' => 'Disetujui', 'DITOLAK' => 'Ditolak',
];
$rekapVerifikasi = isset($rekap_verifikasi) ? $rekap_verifikasi : [];
$tanpaRencana = isset($tanpa_rencana) ? $tanpa_rencana : [];
$hanyaTanpaRencana = isset($filter['status_verifikasi']) && $filter['status_verifikasi'] === 'TANPA_RENCANA';
$bolehIsi = !empty($boleh_isi);
$bolehVerif = !empty($boleh_verifikasi);
$terbuka = !empty($boleh_tulis);
$badgeVerif = function ($status) use ($warnaVerif, $labelVerif) {
    $status = $status ?: 'DRAFT';
    $warna = isset($warnaVerif[$status]) ? $warnaVerif[$status] : 'secondary';
    $teks = isset($labelVerif[$status]) ? $labelVerif[$status] : $status;
    return '<span class="badge badge-' . $warna . '">' . html_escape($teks) . '</span>';
};

$warnaLevel = [];
foreach (isset($tingkat) ? $tingkat : [] as $t) {
    $warnaLevel[$t->nama_tingkat] = $t->warna;
}
$badgeLevel = function ($level) use ($warnaLevel) {
    if ($level === null || $level === '') {
        return '<span class="text-muted">&mdash;</span>';
    }
    $w = isset($warnaLevel[$level]) ? $warnaLevel[$level] : '#6c757d';
    return '<span class="badge" style="background-color:' . $w . ';color:#fff">' . html_escape($level) . '</span>';
};
// Deskripsi Risiko mengikuti materi BPKP: peristiwa_risiko, fallback risiko lama.
$deskripsiRisiko = function ($row) {
    $p = isset($row->peristiwa_risiko) ? trim((string) $row->peristiwa_risiko) : '';
    return $p !== '' ? $p : (isset($row->risiko) ? $row->risiko : '');
};
// Level Current = residual dari Analisa (P x D = skor + level). Opsional di daftar.
$tampilCurrent = function ($row) use ($badgeLevel) {
    if (!isset($row->nilai_residual) || $row->nilai_residual === null || (int) $row->nilai_residual <= 0) {
        return '<span class="text-muted">&mdash;</span>';
    }
    $l = isset($row->residual_l) && $row->residual_l !== null ? (int) $row->residual_l : '?';
    $d = isset($row->residual_d) && $row->residual_d !== null ? (int) $row->residual_d : '?';
    return '<strong>' . $l . ' &times; ' . $d . ' = ' . (int) $row->nilai_residual . '</strong><br>'
        . $badgeLevel(isset($row->level_residual) ? $row->level_residual : '');
};
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <!-- ============== REKAP PELAKSANAAN ============== -->
        <div class="row">
            <?php foreach (['BELUM', 'DALAM_PROSES', 'SELESAI'] as $s) : ?>
                <div class="col-lg-4 col-md-6 col-6">
                    <div class="small-box bg-<?= $s === 'SELESAI' ? 'success' : ($s === 'DALAM_PROSES' ? 'warning' : 'secondary') ?>">
                        <div class="inner">
                            <h3><?= isset($rekap[$s]) ? $rekap[$s] : 0 ?></h3>
                            <p><?= $s === 'BELUM' ? 'Belum Dilaksanakan' : ($s === 'DALAM_PROSES' ? 'Dalam Proses' : 'Selesai') ?></p>
                        </div>
                        <div class="icon"><i class="fas fa-<?= $s === 'SELESAI' ? 'check-double' : ($s === 'DALAM_PROSES' ? 'spinner' : 'hourglass') ?>"></i></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- ============== REKAP VERIFIKASI ============== -->
        <div class="row">
            <?php
            $kartuVerif = [
                'DRAFT'     => ['secondary', 'Draft'],
                'DIAJUKAN'  => ['warning', 'Menunggu Verifikasi'],
                'DISETUJUI' => ['success', 'Disetujui'],
                'DITOLAK'   => ['danger', 'Ditolak'],
            ];
            foreach ($kartuVerif as $kode => $info) :
                $jml = isset($rekapVerifikasi[$kode]) ? (int) $rekapVerifikasi[$kode] : 0;
            ?>
                <div class="col-lg-3 col-md-6 col-6">
                    <div class="info-box mb-2">
                        <span class="info-box-icon bg-<?= $info[0] ?>"><i class="fas fa-clipboard-check"></i></span>
                        <div class="info-box-content">
                            <span class="info-box-text"><?= html_escape($info[1]) ?></span>
                            <span class="info-box-number"><?= $jml ?></span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- ============== FILTER ============== -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <form method="get" action="<?= base_url('manrisk/perlakuan') ?>" class="form-inline">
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
                        <label for="f_sts" class="mr-2">Pelaksanaan</label>
                        <select name="status_laksana" id="f_sts" class="form-control">
                            <option value="">Semua</option>
                            <?php foreach (['BELUM', 'DALAM_PROSES', 'SELESAI'] as $s) : ?>
                                <option value="<?= $s ?>" <?= isset($filter['status_laksana']) && $filter['status_laksana'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_verif" class="mr-2">Verifikasi</label>
                        <select name="status_verifikasi" id="f_verif" class="form-control">
                            <option value="">Semua</option>
                            <?php foreach ($labelVerif as $k => $v) : ?>
                                <option value="<?= $k ?>" <?= isset($filter['status_verifikasi']) && $filter['status_verifikasi'] === $k ? 'selected' : '' ?>>
                                    <?= html_escape($v) ?>
                                </option>
                            <?php endforeach; ?>
                            <option value="TANPA_RENCANA" <?= $hanyaTanpaRencana ? 'selected' : '' ?>>
                                Belum ada rencana
                            </option>
                        </select>
                    </div>

                    <button type="submit" class="neumorphic-button mb-2"><i class="fas fa-filter"></i> Tampilkan</button>
                    <a href="<?= base_url('manrisk/perlakuan') ?>" class="neumorphic-button mb-2 ml-2"><i class="fas fa-undo"></i> Reset</a>
                </form>
            </div>
        </div>

        <div class="row align-items-center mb-2">
            <div class="col-md-8">
                <h4 class="mb-0"><?= strtoupper($title) ?> <?= $tahun ?></h4>
                <small class="text-muted">
                    Strategi: <?php foreach ($strategi as $k => $v) : ?>
                        <span class="badge badge-dark mr-1"><?= html_escape($k) ?> = <?= html_escape($v) ?></span>
                    <?php endforeach; ?>
                </small>
                <small class="d-block text-muted">
                    Alur verifikasi: <strong>Draft &rarr; Diajukan &rarr; Disetujui/Ditolak</strong>.
                    Hanya Administrator/Tim Satgas yang menyetujui; Auditor/SPI dan role lain melihat.
                </small>
                <?php if (!$terbuka) : ?>
                    <small class="d-block text-danger">
                        <i class="fas fa-lock"></i> Periode penanganan risiko sedang dikunci — data hanya dapat dilihat.
                    </small>
                <?php endif; ?>
            </div>
            <div class="col-md-4 text-md-right">
                <?php if (!empty($filter['status_verifikasi']) || !empty($filter['status_laksana'])) : ?>
                    <a href="<?= base_url('manrisk/perlakuan?tahun=' . (int) $tahun) ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali ke Perlakuan
                    </a>
                <?php endif; ?>
                <?php if ($bolehVerif) : ?>
                    <?php $antreVerif = isset($rekapVerifikasi['DIAJUKAN']) ? (int) $rekapVerifikasi['DIAJUKAN'] : 0; ?>
                    <a href="<?= base_url('manrisk/perlakuan?tahun=' . (int) $tahun . '&status_verifikasi=DIAJUKAN') ?>" class="btn btn-warning btn-sm">
                        <i class="fas fa-clipboard-check"></i> Antrean Verifikasi
                        <?php if ($antreVerif > 0) : ?>
                            <span class="badge badge-light"><?= $antreVerif ?></span>
                        <?php endif; ?>
                    </a>
                <?php endif; ?>
                <?php $cetakQuery = array_filter([
                    'tahun'             => (int) $tahun,
                    'id_upk'            => isset($filter['id_upk']) ? $filter['id_upk'] : '',
                    'status_laksana'    => isset($filter['status_laksana']) ? $filter['status_laksana'] : '',
                    'status_verifikasi' => isset($filter['status_verifikasi']) ? $filter['status_verifikasi'] : '',
                ]); ?>
                <a href="<?= base_url('manrisk/perlakuan/cetak_pdf?' . http_build_query($cetakQuery)) ?>" target="_blank" class="btn btn-danger btn-sm" title="Cetak PDF Perlakuan Risiko">
                    <i class="fas fa-print"></i> Cetak
                </a>
                <a href="<?= base_url('manrisk/evaluasi') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-balance-scale"></i> Evaluasi
                </a>
                <a href="<?= base_url('manrisk/monitoring') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-eye"></i> Monitoring
                </a>
            </div>
        </div>

        <!-- ============== RINGKASAN RISIKO BELUM ADA RENCANA ==============
             Baris risiko tanpa rencana digabung ke dalam tabel (bukan panel
             terpisah) agar daftar tetap ringkas walau jumlahnya banyak. -->
        <?php if ($tanpaRencana && !$hanyaTanpaRencana) : ?>
            <?php
            $tautanTanpa = ['tahun' => $tahun, 'status_verifikasi' => 'TANPA_RENCANA'];
            if (!empty($filter['id_upk'])) {
                $tautanTanpa['id_upk'] = $filter['id_upk'];
            }
            ?>
            <div class="alert alert-light border d-flex flex-wrap align-items-center justify-content-between mb-2 py-2">
                <div class="small">
                    <i class="fas fa-info-circle text-primary"></i>
                    <strong><?= count($tanpaRencana) ?></strong> risiko sudah dievaluasi tetapi belum punya rencana
                    perlakuan &mdash; ditampilkan sebagai baris <em>Belum ada rencana</em> di tabel.
                    <span class="text-muted">Treat/Escalate wajib punya rencana; Accept/Monitor tidak wajib.</span>
                </div>
                <a href="<?= base_url('manrisk/perlakuan?' . http_build_query($tautanTanpa)) ?>" class="btn btn-sm btn-outline-primary mt-1">
                    <i class="fas fa-filter"></i> Tampilkan hanya yang belum ada rencana
                </a>
            </div>
        <?php endif; ?>

        <!-- ============== KETERANGAN KOLOM ==============
             Daftar mengikuti Formulir Perlakuan Risiko BPKP. Kolom di luar
             materi (Anggaran, Status Pelaksanaan, Status Verifikasi,
             Keputusan Evaluasi) hanya disembunyikan dari tabel daftar;
             tetap ada di form/filter/rekap. Target Residual (Controlled)
             dan Output/Hasil tetap opsional. -->
        <details class="mb-2">
            <summary class="text-muted small" style="cursor:pointer">Keterangan kolom daftar Perlakuan</summary>
            <div class="small text-muted">
                Urutan kolom mengikuti Formulir Perlakuan Risiko BPKP: ID Risiko, Deskripsi Risiko
                (<em>Peristiwa Risiko</em>), Level Current (residual dari Analisa) / Level Controlled
                (Target Residual), Opsi Perlakuan (strategi), Rencana Aksi, Output/Hasil, Jadwal Implementasi,
                Penanggung Jawab. Anggaran, Status Pelaksanaan, Status Verifikasi, dan Keputusan Evaluasi
                tidak ditampilkan di tabel daftar maupun PDF, tetapi tetap tersedia di form rencana,
                filter, rekap atas, dan halaman <strong>Detail</strong> (tombol mata di kolom Aksi).
                Anggaran memang tidak ada kolomnya di Formulir Perlakuan Risiko BPKP (Lampiran 4),
                sehingga tempatnya di Detail/form, bukan di daftar.
                Target Residual dan Output/Hasil bersifat opsional.
            </div>
        </details>

        <!-- ============== TABEL ============== -->
        <div class="card card-outline card-primary">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover" id="tabel_perlakuan" style="width:100%">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center" style="width:35px">No</th>
                            <th style="width:85px">ID Risiko</th>
                            <th>Deskripsi Risiko</th>
                            <th class="text-center" style="width:105px">Level Risiko<br><small>Current (P &times; D &mdash; Level)</small></th>
                            <th class="text-center" style="width:105px">Level Risiko<br><small>Controlled (Target)</small></th>
                            <th class="text-center" style="width:105px">Opsi Perlakuan Risiko</th>
                            <th>Rencana Aksi Perlakuan Risiko</th>
                            <th style="width:150px">Output / Hasil</th>
                            <th class="text-center" style="width:110px">Jadwal Implementasi</th>
                            <th style="width:110px">Penanggung Jawab</th>
                            <th class="text-center" style="width:110px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$daftar && !$tanpaRencana) : ?>
                            <tr>
                                <td colspan="11" class="text-center text-muted py-4">
                                    <?= $hanyaTanpaRencana ? 'Tidak ada risiko yang ditandai diproses / belum dibuatkan rencana sesuai filter.' : 'Belum ada risiko yang ditandai diproses / rencana perlakuan sesuai filter. <a href="' . base_url('manrisk/register') . '">Tandai di Register</a>.' ?>
                                </td>
                            </tr>
                        <?php endif; ?>
                        <?php $nomor = 0; ?>
                        <?php foreach ($daftar as $p) :
                            $statusVerif = $p->status_verifikasi ?: 'DRAFT';
                            $bisaEdit = $bolehIsi && $terbuka && in_array($statusVerif, ['DRAFT', 'DITOLAK'], true);
                            $lengkap = $p->strategi && $p->alasan_strategi && $p->uraian_tindakan
                                && $p->indikator_sukses && $p->id_pic && $p->jadwal_mulai && $p->jadwal_selesai;
                            // Pengajuan hanya oleh unit; Administrator memverifikasi, bukan mengajukan.
                            $bisaAjukan = !$bolehVerif && $bisaEdit && $lengkap && in_array($statusVerif, ['DRAFT', 'DITOLAK'], true);
                            $bisaTarik = !$bolehVerif && $bolehIsi && $terbuka && $statusVerif === 'DIAJUKAN';
                        ?>
                            <tr>
                                <td class="text-center"><?= ++$nomor ?></td>
                                <td><a href="<?= base_url('manrisk/register/detail/' . $p->id_register) ?>" style="text-decoration: none;"><strong><?= html_escape($p->kode_risiko) ?></strong></a></td>
                                <td>
                                    <?= html_escape($deskripsiRisiko($p)) ?>
                                    <?php if (!empty($p->nama_bagian)) : ?>
                                        <br><small class="text-muted"><em><?= html_escape($p->nama_bagian) ?></em></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?= $tampilCurrent($p) ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if ((int) $p->target_nilai > 0) : ?>
                                        <strong><?= (int) $p->target_l ?> &times; <?= (int) $p->target_d ?> = <?= (int) $p->target_nilai ?></strong>
                                        <br><?= $badgeLevel($p->target_level) ?>
                                    <?php else : ?>
                                        <span class="text-muted">&mdash;</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-dark" title="<?= html_escape($p->strategi) ?>">
                                        <?= html_escape($p->strategi ?: '—') ?>
                                    </span>
                                    <br><small class="text-muted"><?= html_escape(isset($strategi[$p->strategi]) ? $strategi[$p->strategi] : '') ?></small>
                                </td>
                                <td><small><?= html_escape($p->uraian_tindakan ?: '-') ?></small></td>
                                <td><small><?= html_escape($p->output_hasil ?: '-') ?></small></td>
                                <td class="text-center text-nowrap"><small>
                                        <?= html_escape($p->jadwal_mulai ?: '-') ?><br>s/d<br><?= html_escape($p->jadwal_selesai ?: '-') ?>
                                    </small></td>
                                <td><small><?= html_escape($p->nama_pic ?: ($p->id_pic ?: '-')) ?></small>
                                <?php if ($statusVerif === 'DITOLAK' && !empty($p->catatan_verifikasi)) : ?>
                                    <br><small class="text-danger" title="<?= html_escape($p->catatan_verifikasi) ?>">
                                        <i class="fas fa-comment-alt"></i> ada catatan verifikasi<br>(lihat form)
                                    </small>
                                <?php elseif ($statusVerif === 'DRAFT' && isset($p->aktor_bagian) && $p->aktor_bagian === 'Administrator') : ?>
                                    <br><small class="text-info" title="Disiapkan/diubah Administrator; unit perlu meninjau dan mengajukan.">
                                        <i class="fas fa-user-shield"></i> disiapkan Admin
                                    </small>
                                <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex flex-column" style="gap:4px;min-width:110px">
                                    <a href="<?= base_url('manrisk/perlakuan/detail/' . $p->id_register) ?>" class="btn btn-sm btn-block btn-outline-primary" title="Detail rencana perlakuan">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <?php if ($bisaEdit) : ?>
                                        <a href="<?= base_url('manrisk/perlakuan/form/' . $p->id_register) ?>" class="btn btn-sm btn-block btn-outline-secondary" title="Ubah rencana">
                                            <i class="fas fa-edit"></i> Ubah
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($bisaAjukan) : ?>
                                        <form method="post" action="<?= base_url('manrisk/perlakuan/ajukan/' . $p->id_register) ?>" class="d-inline">
                                            <button type="submit" class="btn btn-sm btn-block btn-success" title="Ajukan verifikasi" onclick="return confirm('Ajukan rencana <?= html_escape($p->kode_risiko) ?> untuk verifikasi Administrator? Selama menunggu, rencana tidak dapat diubah.');">
                                                <i class="fas fa-paper-plane"></i> Ajukan
                                            </button>
                                        </form>
                                    <?php elseif ($bisaEdit && !$lengkap) : ?>
                                        <button type="button" class="btn btn-sm btn-block btn-outline-warning" disabled title="Lengkapi strategi, alasan, uraian, indikator, PIC, dan jadwal terlebih dahulu.">
                                            <i class="fas fa-exclamation-circle"></i> Lengkapi rencana
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($bisaTarik) : ?>
                                        <form method="post" action="<?= base_url('manrisk/perlakuan/tarik/' . $p->id_register) ?>" class="d-inline">
                                            <button type="submit" class="btn btn-sm btn-block btn-outline-danger" title="Tarik pengajuan (kembali ke DRAFT)" onclick="return confirm('Tarik pengajuan <?= html_escape($p->kode_risiko) ?> dan kembalikan ke DRAFT?');">
                                                <i class="fas fa-undo"></i> Tarik
                                            </button>
                                        </form>
                                    <?php endif; ?>

                                    <?php if ($bolehVerif && $terbuka) : ?>
                                        <?php if ($statusVerif === 'DIAJUKAN') : ?>
                                            <a href="<?= base_url('manrisk/perlakuan/form/' . $p->id_register) ?>" class="btn btn-sm btn-block btn-warning" title="Tinjau rencana lalu putuskan verifikasi">
                                                <i class="fas fa-clipboard-check"></i> Verifikasi
                                            </a>
                                            <form method="post" action="<?= base_url('manrisk/perlakuan/putuskan/' . $p->id_register) ?>" class="d-inline">
                                                <button type="submit" name="aksi" value="setuju" class="btn btn-sm btn-block btn-success" title="Setujui rencana" onclick="return confirm('Setujui rencana <?= html_escape($p->kode_risiko) ?>? Pastikan Anda sudah meninjau isinya.');">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                            </form>
                                        <?php elseif ($statusVerif === 'DISETUJUI') : ?>
                                            <a href="<?= base_url('manrisk/perlakuan/form/' . $p->id_register) ?>" class="btn btn-sm btn-block btn-outline-warning" title="Buka verifikasi untuk perbaikan">
                                                <i class="fas fa-unlock"></i> Buka
                                            </a>
                                        <?php elseif ($statusVerif === 'DITOLAK') : ?>
                                            <span class="badge badge-light border text-muted">Menunggu perbaikan unit</span>
                                        <?php elseif ($statusVerif === 'DRAFT' && $bolehVerif && $terbuka) : ?>
                                            <span class="badge badge-light border text-muted">Menunggu pengajuan unit</span>
                                        <?php else : ?>
                                            <span class="badge badge-light border text-muted">Menunggu pengajuan unit</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php foreach ($tanpaRencana as $t) :
                            $wajib = in_array($t->keputusan, ['Treat', 'Escalate'], true);
                        ?>
                            <tr class="table-light">
                                <td class="text-center"><?= ++$nomor ?></td>
                                <td>
                                    <a href="<?= base_url('manrisk/register/detail/' . $t->id_register) ?>" style="text-decoration:none" title="Detail risiko <?= html_escape($t->kode_risiko) ?>">
                                        <strong><?= html_escape($t->kode_risiko) ?></strong>
                                    </a>
                                </td>
                                <td>
                                    <?= html_escape($deskripsiRisiko($t)) ?>
                                    <?php if (!empty($t->nama_bagian)) : ?>
                                        <br><small class="text-muted"><em><?= html_escape($t->nama_bagian) ?></em></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap"><?= $tampilCurrent($t) ?></td>
                                <td class="text-center text-muted">&mdash;</td>
                                <td class="text-center text-muted">&mdash;</td>
                                <td class="text-muted"><em>Belum ada rencana</em><?php if ($wajib) : ?> <span class="text-danger font-weight-bold">(wajib dibuat)</span><?php endif; ?></td>
                                <td class="text-muted">&mdash;</td>
                                <td class="text-center text-muted">&mdash;</td>
                                <td class="text-muted">&mdash;</td>
                                <td class="text-center text-nowrap">
                                    <?php if ($bolehIsi && $terbuka) : ?>
                                        <a href="<?= base_url('manrisk/perlakuan/form/' . $t->id_register) ?>" class="btn btn-sm btn-primary" title="Buat rencana perlakuan">
                                            <i class="fas fa-plus"></i> Buat
                                        </a>
                                    <?php else : ?>
                                        <a href="<?= base_url('manrisk/register/detail/' . $t->id_register) ?>" class="btn btn-sm btn-outline-secondary" title="Lihat risiko">
                                            <i class="fas fa-eye"></i>
                                        </a>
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
        $('#tabel_perlakuan').DataTable({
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
<?php
/**
 * Daftar monitoring risiko per unit (ISO 31000 Klausa 6.7).
 */
$ada = 0;
foreach ($baris as $b) {
    if ($b->terakhir) {
        $ada++;
    }
}
$bolehIsi = !empty($boleh_isi);
$bolehTulis = !empty($boleh_tulis) && $bolehIsi;
$warnaLaksana = ['BELUM' => 'secondary', 'DALAM_PROSES' => 'warning', 'SELESAI' => 'success'];
// Deskripsi mengikuti materi BPKP: peristiwa_risiko, fallback risiko lama.
$deskripsiRisiko = function ($row) {
    $p = isset($row->peristiwa_risiko) ? trim((string) $row->peristiwa_risiko) : '';
    return $p !== '' ? $p : (isset($row->risiko) ? $row->risiko : '');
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
$levelDariSkor = function ($skor) use ($tingkat) {
    if ($skor === null || (int) $skor <= 0) {
        return '';
    }
    foreach (isset($tingkat) ? $tingkat : [] as $t) {
        if ((int) $skor >= (int) $t->skor_min && (int) $skor <= (int) $t->skor_max) {
            return $t->nama_tingkat;
        }
    }
    return '';
};
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <?php // Pesan simpan/sinkronisasi Monitoring (tanpa .alert agar tidak hilang otomatis). ?>
        <?= $this->session->flashdata('info_monitoring'); ?>
        <?= $this->session->unset_userdata('info_monitoring'); ?>

        <div class="card card-outline card-primary">
            <div class="card-body py-2">
                <form method="get" action="<?= base_url('manrisk/monitoring') ?>" class="form-inline">
                    <div class="form-group mr-2 mb-0">
                        <label for="f_thn" class="mr-2 mb-0">Tahun</label>
                        <select name="tahun" id="f_thn" class="form-control" onchange="this.form.submit()">
                            <?php $this->load->view('manrisk/_tahun_options', ['daftar_tahun' => $daftar_tahun, 'tahun' => $tahun]); ?>
                        </select>
                    </div>
                    <?php if ($akses_semua) : ?>
                        <div class="form-group mr-2 mb-0">
                            <label for="f_upk" class="mr-2 mb-0">Unit</label>
                            <select name="id_upk" id="f_upk" class="form-control" onchange="this.form.submit()">
                                <option value="">Semua</option>
                                <?php foreach ($unit_list as $u) : ?>
                                    <option value="<?= (int) $u->id_bagian ?>" <?= isset($filter['id_upk']) && (string) $filter['id_upk'] === (string) $u->id_bagian ? 'selected' : '' ?>>
                                        <?= html_escape($u->nama_bagian) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <noscript><button type="submit" class="btn btn-sm btn-outline-secondary">Tampilkan</button></noscript>
                </form>
            </div>
        </div>

        <div class="row align-items-center mb-2">
            <div class="col-md-8">
                <h4 class="mb-0"><?= strtoupper($title) ?> <?= $tahun ?></h4>
                <small class="text-muted">
                    <?= count($baris) ?> risiko terpantau &middot;
                    <?= $ada ?> sudah memiliki catatan monitoring.
                </small>
                <small class="text-muted d-block">
                    <i class="fas fa-edit"></i> <strong>Ubah</strong> = koreksi catatan terakhir &middot;
                    <i class="fas fa-history"></i> <strong>angka</strong> = riwayat semua catatan (bisa diubah/dihapus)
                </small>
                <small class="text-muted d-block">
                    <i class="fas fa-calculator"></i> Skor Lama terkunci; Skor Baru diisi <strong>L &times; D</strong>
                    langsung di form Monitoring &mdash; centang <strong>Perbarui Analisa</strong> agar residual ikut berubah.
                </small>
            </div>
            <div class="col-md-4 text-md-right">
                <?php $cetakQuery = array_filter([
                    'tahun'  => (int) $tahun,
                    'id_upk' => ($akses_semua && isset($filter['id_upk'])) ? $filter['id_upk'] : '',
                ]); ?>
                <a href="<?= base_url('manrisk/monitoring/cetak_pdf?' . http_build_query($cetakQuery)) ?>" target="_blank" class="btn btn-danger btn-sm" title="Cetak PDF Monitoring Triwulan (Lampiran 5.a)">
                    <i class="fas fa-print"></i> Cetak Triwulan
                </a>
                <?php $cetakTahunanQuery = $cetakQuery + ['jenis' => 'tahunan']; ?>
                <a href="<?= base_url('manrisk/monitoring/cetak_pdf?' . http_build_query($cetakTahunanQuery)) ?>" target="_blank" class="btn btn-danger btn-sm" title="Cetak PDF Monitoring Tahunan (Lampiran 5.b)">
                    <i class="fas fa-print"></i> Cetak Tahunan
                </a>
                <a href="<?= base_url('manrisk/perlakuan') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-tools"></i> Perlakuan
                </a>
                <a href="<?= base_url('manrisk/register') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-list"></i> Register
                </a>
            </div>
        </div>

        <!-- ============== KETERANGAN KOLOM ==============
             Daftar diperluas mengikuti Formulir Monitoring BPKP (Lampiran
             5.a) semampunya dengan data yang ada: PR dari urutan skor
             monitoring/residual tertinggi, Tren dari perubahan catatan
             terakhir, Level dari tingkat risiko, PJ & Jadwal dari rencana
             Perlakuan. Output Realisasi belum field khusus — mengikuti
             narasi catatan monitoring terakhir (Opsi B ditahan). -->
        <details class="mb-2">
            <summary class="text-muted small" style="cursor:pointer">Keterangan kolom daftar Monitoring</summary>
            <div class="small text-muted">
                Deskripsi memakai <em>Peristiwa Risiko</em>. <strong>PR</strong> adalah urutan prioritas dari skor
                monitoring tertinggi (nilai baru catatan terakhir, fallback residual Analisa; tanpa skor di akhir).
                <strong>Tren + Level</strong>: arah perubahan catatan terakhir dan level dari skor monitoring.
                <strong>Penanggung Jawab</strong> dan <strong>Jadwal Implementasi</strong> diambil dari rencana Perlakuan.
                Output Realisasi belum berupa field khusus, jadi di PDF mengikuti narasi catatan monitoring terakhir.
            </div>
        </details>

        <div class="card card-outline card-primary">
            <div class="card-body table-responsive">
                <table class="table table-bordered table-hover" id="tabel_monitoring" style="width:100%">
                    <thead class="thead-light">
                        <tr>
                            <th>Kode</th>
                            <th class="text-center">PR</th>
                            <th>Peristiwa Risiko</th>
                            <th>Unit</th>
                            <th class="text-center">Residual</th>
                            <th class="text-center">Tren + Level</th>
                            <th class="text-center">TW Terakhir</th>
                            <th>Hasil Monitoring Terakhir</th>
                            <th class="text-center">Kontrol Efektif</th>
                            <th class="text-center">Reassess</th>
                            <th class="text-center">Pelaksanaan</th>
                            <th>Penanggung Jawab</th>
                            <th class="text-center">Jadwal Implementasi</th>
                            <th class="text-center">Jumlah Catatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$baris) : ?>
                            <tr><td colspan="15" class="text-center text-muted py-4">Belum ada risiko yang ditandai diproses (atau tidak sesuai filter). <a href="<?= base_url('manrisk/register') ?>">Tandai di Register</a>.</td></tr>
                        <?php endif; ?>
                        <?php foreach ($baris as $b) :
                            $r = $b->risiko;
                            $m = $b->terakhir;
                        ?>
                            <tr>
                                <td><a href="<?= base_url('manrisk/register/detail/' . $r->id_register) ?>"><strong><?= html_escape($r->kode_risiko) ?></strong></a></td>
                                <td class="text-center"><strong><?= $b->pr !== null ? (int) $b->pr : '&mdash;' ?></strong></td>
                                <td><?= html_escape($deskripsiRisiko($r)) ?></td>
                                <td><small><?= html_escape($r->nama_bagian ?: '-') ?></small></td>
                                <td class="text-center">
                                    <?= $r->nilai_residual !== null ? '<strong>' . (int) $r->nilai_residual . '</strong>' : '<span class="text-muted">—</span>' ?>
                                    <?php if ($r->level_residual) : ?>
                                        <br><small><?= html_escape($r->level_residual) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($m && !empty($m->perubahan)) : ?>
                                        <strong><?= html_escape($m->perubahan) ?></strong><br>
                                    <?php endif; ?>
                                    <?php if (isset($b->skor_monitoring) && $b->skor_monitoring !== null) : ?>
                                        <strong><?= (int) $b->skor_monitoring ?></strong><br>
                                    <?php endif; ?>
                                    <?= $badgeLevel($levelDariSkor(isset($b->skor_monitoring) ? $b->skor_monitoring : null)) ?>
                                </td>
                                <td class="text-center"><?= $m ? 'TW' . (int) $m->triwulan : '—' ?></td>
                                <td><small><?= $m ? html_escape($m->hasil_monitoring ?: '-') : '<span class="text-muted">belum ada catatan</span>' ?></small></td>
                                <td class="text-center">
                                    <?php if ($m) : ?>
                                        <span class="badge <?= $m->kontrol_masih_efektif === 'YA' ? 'badge-success' : ($m->kontrol_masih_efektif === 'TIDAK' ? 'badge-danger' : 'badge-warning') ?>">
                                            <?= html_escape($m->kontrol_masih_efektif) ?>
                                        </span>
                                    <?php else : ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($m) : ?>
                                        <?= $m->perlu_reassess ? '<span class="badge badge-warning">YA</span>' : 'TIDAK' ?>
                                    <?php else : ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <?php if ($b->perlakuan) : ?>
                                        <span class="badge badge-<?= isset($warnaLaksana[$b->perlakuan->status_laksana]) ? $warnaLaksana[$b->perlakuan->status_laksana] : 'secondary' ?>">
                                            <?= html_escape($b->perlakuan->status_laksana) ?>
                                        </span>
                                    <?php else : ?>
                                        <span class="text-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td><small><?= html_escape(!empty($b->nama_pic) ? $b->nama_pic : ($b->perlakuan && !empty($b->perlakuan->id_pic) ? $b->perlakuan->id_pic : '-')) ?></small></td>
                                <td class="text-center text-nowrap"><small>
                                    <?php if ($b->perlakuan && (!empty($b->perlakuan->jadwal_mulai) || !empty($b->perlakuan->jadwal_selesai))) : ?>
                                        <?= html_escape($b->perlakuan->jadwal_mulai ?: '-') ?><br>s/d<br><?= html_escape($b->perlakuan->jadwal_selesai ?: '-') ?>
                                    <?php else : ?>—<?php endif; ?>
                                </small></td>
                                <td class="text-center">
                                    <?php if (count($b->riwayat)) : ?>
                                        <a href="<?= base_url('manrisk/monitoring/form/' . $r->id_register) ?>#riwayat"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Lihat dan ubah semua catatan monitoring risiko ini">
                                            <i class="fas fa-history"></i> <?= count($b->riwayat) ?>
                                        </a>
                                    <?php else : ?>
                                        <span class="text-muted">0</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <?php if ($bolehTulis) : ?>
                                        <?php if ($m) : ?>
                                            <!-- Ubah catatan TERAKHIR langsung dari daftar.
                                                 Catatan lama bisa diubah lewat tombol riwayat (kolom Jumlah Catatan). -->
                                            <a href="<?= base_url('manrisk/monitoring/form/' . $r->id_register . '?id_monitoring=' . $m->id_monitoring) ?>"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Ubah catatan terakhir (TW<?= (int) $m->triwulan ?>)">
                                                <i class="fas fa-edit"></i> Ubah
                                            </a>
                                        <?php endif; ?>
                                        <a href="<?= base_url('manrisk/monitoring/form/' . $r->id_register) ?>"
                                           class="btn btn-sm btn-<?= $m ? 'outline-primary' : 'primary' ?>"
                                           title="<?= $m ? 'Tambah catatan monitoring baru' : 'Buat catatan monitoring pertama' ?>">
                                            <i class="fas fa-<?= $m ? 'plus' : 'edit' ?>"></i>
                                            <?= $m ? 'Tambah' : 'Catat' ?>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ============== ARTI STATUS ============== -->
        <div class="card card-outline card-info">
            <div class="card-header"><strong>Makna Status Monitoring</strong></div>
            <div class="card-body py-2">
                <table class="table table-sm table-bordered mb-0">
                    <thead class="thead-light">
                        <tr><th style="width:140px">Kontrol Efektif</th><th>Tindak Lanjut</th></tr>
                    </thead>
                    <tbody>
                        <tr><td><span class="badge badge-success">YA</span></td>
                            <td><small>Kontrol berjalan sesuai rancangan; pertahankan dan pantau berkala.</small></td></tr>
                        <tr><td><span class="badge badge-warning">SEBAGIAN</span></td>
                            <td><small>Kontrol berjalan namun belum menyeluruh — perkuat atau perluas cakupan.</small></td></tr>
                        <tr><td><span class="badge badge-danger">TIDAK</span></td>
                            <td><small>Kontrol tidak efektif — wajib ditinjau ulang, skor dinaikkan, dan risiko dievaluasi lagi.</small></td></tr>
                    </tbody>
                </table>
                <p class="small text-muted mb-0 mt-2">
                    <strong>Reassess (Perlu Tinjauan Ulang)</strong> adalah tanda <em>manual</em> dari catatan
                    monitoring bahwa risiko perlu dinilai ulang. Nilainya berasal dari centang
                    &ldquo;Perlu Tinjauan Ulang&rdquo; di form Monitoring — <strong>tidak dihitung otomatis</strong>
                    dan tidak memicu apa pun sendiri. Bila <span class="badge badge-warning">YA</span>,
                    tindak lanjutnya: perbarui <strong>Analisis</strong> (skor residual) lalu
                    <strong>Evaluasi</strong> (keputusan baru).
                </p>
            </div>
        </div>

    </div>
</section>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#tabel_monitoring').DataTable({
        responsive: true, pageLength: 25, order: [[0, 'asc']],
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

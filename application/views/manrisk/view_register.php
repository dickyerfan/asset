<?php

/**
 * Daftar Risk Register modul manrisk.
 *
 * Inisialisasi DataTable dilakukan di berkas ini sendiri, bukan di
 * templates/footer.php — footer adalah berkas legacy dan tidak diubah.
 */
$warnaLevel = [];
$aksiLevel = [];
foreach ($tingkat as $t) {
    $warnaLevel[$t->nama_tingkat] = $t->warna;
    $aksiLevel[$t->nama_tingkat] = $t->aksi;
}
$skalaTeks = [];
foreach ($tingkat as $t) {
    $skalaTeks[] = $t->nama_tingkat . ' ' . $t->skor_min . '-' . $t->skor_max;
}
$skalaTeks = implode(', ', $skalaTeks);
$badge = function ($level) use ($warnaLevel) {
    if ($level === null || $level === '') {
        return '<span class="badge badge-secondary">belum</span>';
    }
    $w = isset($warnaLevel[$level]) ? $warnaLevel[$level] : '#6c757d';
    return '<span class="badge" style="background-color:' . $w . ';color:#fff">' . html_escape($level) . '</span>';
};
$badgeVerif = function ($status) {
    $peta = [
        'DRAFT'     => ['secondary', 'Draft'],
        'DIAJUKAN'  => ['warning', 'Menunggu'],
        'DISETUJUI' => ['success', 'Terverifikasi'],
        'DITOLAK'   => ['danger', 'Ditolak'],
    ];
    if ($status === null || $status === '') {
        return '';
    }
    $p = isset($peta[$status]) ? $peta[$status] : ['secondary', $status];
    return '<span class="badge badge-' . $p[0] . '">' . html_escape($p[1]) . '</span>';
};
$bolehIsi = !empty($boleh_isi);
$profil_mode = !empty($profil_mode);
$jumlahKolom = 11 + (!empty($akses_semua) ? 1 : 0);
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <!-- ============== FILTER ============== -->
        <div class="card card-outline card-primary">
            <div class="card-header">
                <form method="get" action="<?= base_url($profil_mode ? 'manrisk/register/profil' : 'manrisk/register') ?>" class="form-inline">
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
                        <label for="f_tipe" class="mr-2">Tipe</label>
                        <select name="tipe_risiko" id="f_tipe" class="form-control">
                            <option value="">Semua</option>
                            <option value="Ancaman" <?= isset($filter['tipe_risiko']) && $filter['tipe_risiko'] === 'Ancaman' ? 'selected' : '' ?>>Ancaman</option>
                            <option value="Peluang" <?= isset($filter['tipe_risiko']) && $filter['tipe_risiko'] === 'Peluang' ? 'selected' : '' ?>>Peluang</option>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_kendali" class="mr-2">Kendali</label>
                        <select name="status_kendali" id="f_kendali" class="form-control">
                            <option value="">Semua</option>
                            <option value="C" <?= isset($filter['status_kendali']) && $filter['status_kendali'] === 'C' ? 'selected' : '' ?>>C (terkendali)</option>
                            <option value="UC" <?= isset($filter['status_kendali']) && $filter['status_kendali'] === 'UC' ? 'selected' : '' ?>>UC (belum terkendali)</option>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_status" class="mr-2">Status</label>
                        <select name="status_risiko" id="f_status" class="form-control">
                            <option value="">Semua</option>
                            <?php foreach (['AKTIF', 'SELESAI', 'NONAKTIF'] as $s) : ?>
                                <option value="<?= $s ?>" <?= isset($filter['status_risiko']) && $filter['status_risiko'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_proses" class="mr-2">Proses</label>
                        <select name="id_proses" id="f_proses" class="form-control">
                            <option value="">Semua</option>
                            <?php foreach ($proses_list as $p) : ?>
                                <option value="<?= $p->id_proses ?>" <?= isset($filter['id_proses']) && (string) $filter['id_proses'] === (string) $p->id_proses ? 'selected' : '' ?>>
                                    <?= html_escape($p->kode_proses . ' — ' . $p->nama_proses) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_q" class="mr-2">Cari</label>
                        <input type="text" name="q" id="f_q" class="form-control" placeholder="kode / risiko / KPI" value="<?= html_escape(isset($filter['q']) ? $filter['q'] : '') ?>">
                    </div>

                    <div class="form-group mr-2 mb-2">
                        <label for="f_thn" class="mr-2">Tahun</label>
                        <select name="tahun" id="f_thn" class="form-control" onchange="this.form.submit()">
                            <?php $this->load->view('manrisk/_tahun_options', ['daftar_tahun' => $daftar_tahun, 'tahun' => $tahun]); ?>
                        </select>
                    </div>

                    <button type="submit" class="neumorphic-button mb-2"><i class="fas fa-filter"></i> Tampilkan</button>
                    <a href="<?= base_url($profil_mode ? 'manrisk/register/profil' : 'manrisk/register') ?>" class="neumorphic-button mb-2 ml-2"><i class="fas fa-undo"></i> Reset</a>
                </form>
            </div>
        </div>

        <!-- ============== JUDUL + AKSI ============== -->
        <div class="row align-items-center mb-2">
            <div class="col-md-7">
                <h4 class="mb-0"><?= strtoupper($title); ?> <?= $tahun; ?></h4>
                <small class="text-muted">
                    <?= count($daftar) ?> risiko sesuai filter
                    &middot; skala <?= count($tingkat) ?> level (<?= html_escape($skalaTeks) ?>)
                </small>
            </div>
            <div class="col-md-5 text-md-right">
                <?php if ($boleh_tulis && !empty($boleh_isi)) : ?>
                    <a href="<?= base_url('manrisk/register/form?tahun=' . (int) $tahun) ?>" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Tambah Risiko
                    </a>
                <?php elseif (!$boleh_tulis) : ?>
                    <span class="badge badge-warning p-2">
                        <i class="fas fa-lock"></i> Register dikunci — tidak dapat diubah
                    </span>
                <?php else : ?>
                    <span class="badge badge-secondary p-2">
                        <i class="fas fa-eye"></i> Hanya baca — pengisian oleh UPK/PIC unit
                    </span>
                <?php endif; ?>
                <a href="<?= base_url('manrisk/matrik') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-th"></i> Matriks
                </a>
                <?php if ($profil_mode) : ?>
                    <a href="<?= base_url('manrisk/register') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Register
                    </a>
                <?php else : ?>
                    <a href="<?= base_url('manrisk/register/profil') ?>" class="btn btn-outline-info">
                        <i class="fas fa-id-card"></i> Profil Risiko
                    </a>
                <?php endif; ?>
                <a href="<?= base_url('manrisk/register/cetak_pdf?' . http_build_query($filter)) ?>" target="_blank" class="btn btn-outline-danger">
                    <i class="fas fa-file-pdf"></i> Cetak
                </a>
                <?php if (!empty($boleh_verifikasi)) : ?>
                    <a href="<?= base_url('manrisk/verifikasi?tahun=' . (int) $tahun . '&status=menunggu') ?>" class="btn btn-outline-warning">
                        <i class="fas fa-clipboard-check"></i> Verifikasi
                    </a>
                <?php endif; ?>
                <!-- <a href="<?= base_url('manrisk/import') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-file-csv"></i> Impor CSV
                </a> -->
            </div>
        </div>

        <!-- ============== TABEL ============== -->
        <?php if (!empty($boleh_toggle)) : ?><form method="post" action="<?= base_url('manrisk/register/toggleDiproses') ?>" id="formDiproses"><?php endif; ?>
            <div class="card card-outline card-primary">
                <?php if (!empty($boleh_toggle)) : ?>
                    <div class="card-header">
                        <div class="form-inline">
                            <?php if (!$profil_mode) : ?>
                                <button type="submit" name="aksi" value="tandai" class="btn btn-sm btn-success mr-2">
                                    <i class="fas fa-check"></i> Tandai Diproses
                                </button>
                            <?php endif; ?>
                            <button type="submit" name="aksi" value="batalkan" class="btn btn-sm btn-outline-secondary mr-2">
                                <i class="fas fa-times"></i> Batalkan
                            </button>
                            <small class="text-muted">
                                <?= $profil_mode ? 'Centang risiko pada tabel, lalu batalkan penandaan jika ada perubahan.' : 'Centang risiko pada tabel, lalu pilih aksi. Hanya risiko yang ditandai diproses yang muncul di menu Analisa.' ?>
                            </small>
                        </div>
                    </div>
                <?php endif; ?>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover" id="tabel_register" style="width:100%">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width:40px">
                                    <?php if (!empty($boleh_toggle)) : ?>
                                        <input type="checkbox" id="pilih_semua" title="Pilih semua">
                                    <?php else : ?>
                                        Diproses
                                    <?php endif; ?>
                                </th>
                                <th>Kegiatan</th>
                                <th>Tujuan Kegiatan</th>
                                <th>Kode</th>
                                <th>Risiko</th>
                                <th>Sebab</th>
                                <th class="text-center">UC/C</th>
                                <th>Dampak</th>
                                <?php if (!empty($akses_semua)) : ?>
                                    <th>Unit</th>
                                <?php endif; ?>
                                <th class="text-center">Tipe</th>
                                <th class="text-center">Inherent</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$daftar) : ?>
                                <tr>
                                    <td colspan="<?= (int) $jumlahKolom ?>" class="text-center text-muted py-4">
                                        <?= $profil_mode ? 'Belum ada risiko yang ditandai diproses.' : 'Tidak ada risiko yang cocok dengan filter.' ?>
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($daftar as $r) : ?>
                                <tr>
                                    <td class="text-center">
                                        <?php if (!empty($boleh_toggle)) : ?>
                                            <input type="checkbox" name="id_register[]" value="<?= (int) $r->id_register ?>" class="cb-diproses">
                                        <?php else : ?>
                                            <?= !empty($r->diproses) ? '<span class="badge badge-success">Ya</span>' : '<span class="badge badge-secondary">Tidak</span>' ?>
                                        <?php endif; ?>
                                    </td>
                                    <td><small><?= html_escape($r->kegiatan) ?></small></td>
                                    <td><small><?= html_escape($r->tujuan_kegiatan) ?></small></td>
                                    <td>
                                        <a href="<?= base_url('manrisk/register/detail/' . $r->id_register) ?>" style="text-decoration:none" title="Detail risiko <?= html_escape($r->kode_risiko) ?>">
                                            <strong><?= html_escape($r->kode_risiko) ?></strong>
                                        </a>
                                    </td>
                                    <td><?= html_escape($r->peristiwa_risiko) ?></td>
                                    <td><small><?= html_escape($r->penyebab) ?></small></td>
                                    <td class="text-center"><?= html_escape($r->status_kendali) ?></td>
                                    <td><small><?= html_escape($r->dampak) ?></small></td>
                                    <?php if (!empty($akses_semua)) : ?>
                                        <td><?= html_escape($r->nama_bagian ?: '-') ?></td>
                                    <?php endif; ?>
                                    <td class="text-center">
                                        <span class="badge <?= $r->tipe_risiko === 'Peluang' ? 'badge-success' : 'badge-danger' ?>">
                                            <?= html_escape($r->tipe_risiko) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($r->nilai_inherent !== null) : ?>
                                            <?= $badge($r->level_inherent) ?><br>
                                            <small><?= (int) $r->inherent_l ?>&times;<?= (int) $r->inherent_d ?> = <strong><?= (int) $r->nilai_inherent ?></strong></small>
                                            <?php if ($r->status_inherent) : ?>
                                                <br><?= $badgeVerif($r->status_inherent) ?>
                                            <?php endif; ?>
                                        <?php else : ?>
                                            <span class="text-muted">—</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <a href="<?= base_url('manrisk/register/detail/' . $r->id_register) ?>" class="btn btn-sm btn-outline-primary" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($bolehIsi && empty($boleh_verifikasi)) : ?>
                                            <?php if ($r->nilai_inherent !== null && in_array($r->status_inherent, [null, 'DRAFT', 'DITOLAK'], true)) : ?>
                                                <form method="post" action="<?= base_url('manrisk/register/ajukanInherent/' . $r->id_register) ?>" class="d-inline">
                                                    <button type="submit" class="btn btn-sm btn-success" title="Ajukan Verifikasi"
                                                            onclick="return confirm('Ajukan identifikasi + inherent risiko <?= html_escape($r->kode_risiko) ?> untuk verifikasi Administrator?');">
                                                        <i class="fas fa-paper-plane"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                            <?php if ($r->status_inherent === 'DIAJUKAN') : ?>
                                                <form method="post" action="<?= base_url('manrisk/register/tarikInherent/' . $r->id_register) ?>" class="d-inline">
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Tarik Pengajuan"
                                                            onclick="return confirm('Tarik pengajuan identifikasi <?= html_escape($r->kode_risiko) ?> dan kembalikan ke DRAFT?');">
                                                        <i class="fas fa-undo"></i>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <?php if ($boleh_tulis && $bolehIsi && !in_array($r->status_inherent, ['DIAJUKAN', 'DISETUJUI'], true)) : ?>
                                            <a href="<?= base_url('manrisk/register/form/' . $r->id_register) ?>" class="btn btn-sm btn-outline-secondary" title="Ubah">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <?php if (!empty($boleh_nonaktif)) : ?>
                                                <a href="<?= base_url('manrisk/register/hapus/' . $r->id_register) ?>" class="btn btn-sm btn-outline-danger" title="Nonaktifkan" onclick="return confirm('Nonaktifkan risiko <?= html_escape($r->kode_risiko) ?>?\nData tidak dihapus, hanya ditandai NONAKTIF.');">
                                                    <i class="fas fa-ban"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php elseif (!$bolehIsi) : ?>
                                            <span class="text-muted" title="Hanya UPK/PIC unit yang dapat mengubah"><i class="fas fa-lock"></i></span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <?php if (!empty($boleh_toggle)) : ?>
            </form><?php endif; ?>

        <!-- ============== LEGENDA ============== -->
        <div class="card card-outline card-info">
            <div class="card-header"><strong>Legenda</strong></div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Level</th>
                                    <th>Skor L&times;D</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tingkat as $t) : ?>
                                    <tr>
                                        <td><span class="badge" style="background-color:<?= $t->warna ?>;color:#fff"><?= html_escape($t->nama_tingkat) ?></span></td>
                                        <td><?= (int) $t->skor_min ?>&ndash;<?= (int) $t->skor_max ?></td>
                                        <td><small><?= html_escape($t->aksi) ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <p class="mb-1"><strong>C = Controlled</strong> — risiko sudah memiliki kontrol yang berjalan.</p>
                        <p class="mb-1"><strong>UC = Uncontrolled</strong> — kontrol belum ada atau belum efektif.</p>
                        <p class="mb-1">
                            <span class="badge badge-danger">Ancaman</span>
                            peristiwa yang merugikan<br>
                            <span class="badge badge-success">Peluang</span>
                            peristiwa yang menguntungkan (ISO 6.4.2).
                        </p>
                        <p class="mb-0 text-muted">
                            <small>
                                <strong>Inherent</strong> = skor sebelum kontrol, diisi saat risiko didaftarkan.
                                <strong>Residual</strong> = skor setelah kontrol, diisi di menu
                                <a href="<?= base_url('manrisk/analisa') ?>">Analisa Risiko</a>.
                            </small>
                        </p>
                        <!-- <p class="text-muted mb-0">
                            <small>
                                Data 2025&ndash;2026 tersimpan pada modul legacy
                                <a href="<?= base_url('risiko/profil_risiko') ?>">Profil Risiko</a>
                                dan bersifat hanya-baca.
                            </small>
                        </p> -->
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        $('#tabel_register').DataTable({
            responsive: true,
            pageLength: 25,
            order: [
                [1, 'asc']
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

    // Pilih semua checkbox
    var pilihSemua = document.getElementById('pilih_semua');
    if (pilihSemua) {
        pilihSemua.addEventListener('change', function() {
            document.querySelectorAll('.cb-diproses').forEach(function(cb) {
                cb.checked = pilihSemua.checked;
            });
        });
    }
</script>
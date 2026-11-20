<?php
$label_unit = array(
    'semua'    => 'Semua Unit',
    'perumdam' => 'Perumdam',
    'amdk'     => 'AMDK',
);
$nama_unit = isset($label_unit[$unit]) ? $label_unit[$unit] : 'Semua Unit';

$saring = $upk !== '' ? '&upk=' . rawurlencode($upk) : '';
$q_cetak = array_filter(array(
    'tahun' => (int) $tahun_lap,
    'unit'  => $unit,
    'upk'   => $upk,
), function ($v) {
    return $v !== '' && $v !== null;
});
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">Rekap Penyusutan per UPK <?= (int) $tahun_lap ?></h5>
                        <small class="text-muted"><?= html_escape($subjudul) ?></small>
                    </div>
                    <div class="text-right">
                        <div class="mb-1">
                            <a href="<?= base_url('asset_baru/asset_rekap?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm btn-light">Rekap Golongan</a>
                            <a href="<?= base_url('asset_baru/asset_rekap/upk?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm btn-light">Per UPK</a>
                            <a href="<?= base_url('asset_baru/asset_rekap/rekap_detail?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm btn-light">Rekap Detail</a>
                            <a href="<?= base_url('asset_baru/asset_rekap/rekap_upk?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm btn-primary">Rekap UPK</a>
                        </div>
                        <div>
                            <a href="<?= base_url('asset_baru/asset_rekap/rekap_upk?unit=semua&tahun=' . (int) $tahun_lap . $saring) ?>" class="btn btn-sm <?= $unit === 'semua' ? 'btn-outline-primary' : 'btn-light' ?>">Semua</a>
                            <a href="<?= base_url('asset_baru/asset_rekap/rekap_upk?unit=perumdam&tahun=' . (int) $tahun_lap . $saring) ?>" class="btn btn-sm <?= $unit === 'perumdam' ? 'btn-outline-primary' : 'btn-light' ?>">Perumdam</a>
                            <a href="<?= base_url('asset_baru/asset_rekap/rekap_upk?unit=amdk&tahun=' . (int) $tahun_lap . $saring) ?>" class="btn btn-sm <?= $unit === 'amdk' ? 'btn-outline-primary' : 'btn-light' ?>">AMDK</a>
                            <a href="<?= base_url('asset_baru/asset_rekap/cetak_upk?' . http_build_query($q_cetak)) ?>" target="_blank" class="btn btn-secondary btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <form action="<?= base_url('asset_baru/asset_rekap/rekap_upk') ?>" method="get" class="mb-3">
                    <input type="hidden" name="tahun" value="<?= (int) $tahun_lap ?>">
                    <input type="hidden" name="unit" value="<?= html_escape($unit) ?>">
                    <div class="row align-items-end">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">UPK</label>
                                <select name="upk" class="form-control form-control-sm select2">
                                    <option value="">Semua</option>
                                    <?php foreach ($pilihan as $u) : ?>
                                        <option value="<?= html_escape($u->nama_upk) ?>" <?= $upk === $u->nama_upk ? 'selected' : '' ?>>
                                            <?= html_escape($u->nama_upk) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Tampilkan</button>
                                <a href="<?= base_url('asset_baru/asset_rekap/rekap_upk?unit=' . $unit . '&tahun=' . (int) $tahun_lap) ?>" class="btn btn-light btn-sm">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-sm ab-tabel" style="width:100%; font-size:12px">
                        <thead>
                            <tr class="text-center">
                                <th rowspan="2" style="min-width:200px">Nama Asset</th>
                                <th colspan="4">Harga Perolehan</th>
                                <th rowspan="2">Akm Thn Lalu</th>
                                <th rowspan="2">Nilai Buku<br>Tahun Lalu</th>
                                <th rowspan="2">Penyusutan</th>
                                <th rowspan="2">Akm Thn Ini</th>
                                <th rowspan="2">Nilai Buku<br>Tahun Ini</th>
                                <th colspan="3">By. Penyusutan</th>
                            </tr>
                            <tr class="text-center">
                                <th>Tahun Lalu</th>
                                <th>Penambahan</th>
                                <th>Pengurangan</th>
                                <th>Tahun Ini</th>
                                <th>Per Bulan</th>
                                <th>Januari</th>
                                <th>Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($baris as $b) : ?>
                                <?php $n = $b['nilai']; ?>
                                <?php if ($b['tipe'] === 'golongan') : ?>
                                    <tr class="table-secondary font-weight-bold">
                                        <td colspan="13"><?= html_escape($b['label']) ?></td>
                                    </tr>
                                <?php elseif ($b['tipe'] === 'lainnya') : ?>
                                    <tr class="text-muted font-italic">
                                        <td style="padding-left:18px"><?= html_escape($b['label']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['hp_awal']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['penambahan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['pengurangan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['hp_akhir']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['akm_awal']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['nilai_buku_awal']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['penyusutan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['akm_akhir']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['nilai_buku']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['by_bulan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['by_januari']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['selisih']) ?></td>
                                    </tr>
                                <?php else : ?>
                                    <?php
                                    $kelas = '';
                                    if ($b['tipe'] === 'total_golongan') {
                                        $kelas = 'font-weight-bold table-warning';
                                    } elseif ($b['tipe'] === 'akhir') {
                                        $kelas = 'font-weight-bold table-dark text-white';
                                    }
                                    ?>
                                    <tr class="<?= $kelas ?>">
                                        <td style="<?= $b['tipe'] === 'rinci' ? 'padding-left:18px' : '' ?>"><?= html_escape($b['label']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['hp_awal']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['penambahan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['pengurangan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['hp_akhir']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['akm_awal']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['nilai_buku_awal']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['penyusutan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['akm_akhir']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['nilai_buku']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['by_bulan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['by_januari']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($n['selisih']) ?></td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <p class="ab-kecil text-muted mt-2 mb-0">
                    By. Penyusutan per bulan = pembulatan penyusutan setahun dibagi 12;
                    kolom Januari = per bulan + selisih. Seluruh angka rupiah dibulatkan ke satuan penuh.
                </p>
            </div>
        </div>
    </div>
</section>
</div>

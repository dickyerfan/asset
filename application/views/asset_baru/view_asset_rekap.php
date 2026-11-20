<?php
$judul_kolom = $jenis === 'upk' ? 'UPK' : 'Golongan';
$label_unit  = array(
    'semua'    => 'Semua Unit',
    'perumdam' => 'Perumdam',
    'amdk'     => 'AMDK',
);
$nama_unit = isset($label_unit[$unit]) ? $label_unit[$unit] : 'Semua Unit';
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">Rekap Aset dan Penyusutan <?= (int) $tahun_lap ?></h5>
                        <small class="text-muted"><?= html_escape($nama_unit) ?> &bull; Nilai per 31 Desember <?= (int) $tahun_lap ?></small>
                    </div>
                    <div>
                        <a href="<?= base_url('asset_baru/asset_rekap?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm <?= ($jenis === 'golongan' && $unit === 'semua') ? 'btn-primary' : 'btn-light' ?>">Semua</a>
                        <a href="<?= base_url('asset_baru/asset_rekap/perumdam?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm <?= $unit === 'perumdam' ? 'btn-primary' : 'btn-light' ?>">Perumdam</a>
                        <a href="<?= base_url('asset_baru/asset_rekap/amdk?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm <?= $unit === 'amdk' ? 'btn-primary' : 'btn-light' ?>">AMDK</a>
                        <a href="<?= base_url('asset_baru/asset_rekap/upk?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm <?= $jenis === 'upk' ? 'btn-primary' : 'btn-light' ?>">Per UPK</a>
                        <a href="<?= base_url('asset_baru/asset_rekap/rekap_detail?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm btn-light">Rekap Detail</a>
                        <a href="<?= base_url('asset_baru/asset_rekap/rekap_upk?tahun=' . (int) $tahun_lap) ?>" class="btn btn-sm btn-light">Rekap UPK</a>
                        <a href="<?= base_url('asset_baru/asset_rekap/cetak?jenis=' . $jenis . '&unit=' . $unit . '&tahun=' . (int) $tahun_lap) ?>" target="_blank" class="btn btn-secondary btn-sm">
                            <i class="fas fa-print"></i> Cetak
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ab-tabel" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th><?= $judul_kolom ?></th>
                                <th>Jumlah Aset</th>
                                <th>Harga Perolehan</th>
                                <th>Penambahan</th>
                                <th>Pengurangan</th>
                                <th>Akm Awal</th>
                                <th>Penyusutan</th>
                                <th>Akm Akhir</th>
                                <th>Nilai Buku</th>
                                <th>Rincian</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($rekap as $kunci => $r) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= html_escape($kunci) ?></td>
                                    <td class="text-center"><?= number_format($r['n'], 0, ',', '.') ?></td>
                                    <td class="ab-angka"><?= ab_angka($r['hp']) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r['penambahan']) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r['pengurangan']) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r['akm_awal']) ?></td>
                                    <td class="ab-angka font-weight-bold"><?= ab_angka($r['penyusutan']) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r['akm_akhir']) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r['nilai_buku']) ?></td>
                                    <td class="text-center">
                                        <a class="btn btn-info btn-xs" target="_blank" href="<?= base_url('asset_baru/asset_rekap/detail?jenis=' . $jenis . '&unit=' . $unit . '&kunci=' . rawurlencode($kunci) . '&tahun=' . (int) $tahun_lap) ?>">
                                            <i class="fas fa-list"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light font-weight-bold">
                                <th colspan="2" class="text-right">Total</th>
                                <th class="text-center"><?= number_format($total['n'], 0, ',', '.') ?></th>
                                <th class="ab-angka"><?= ab_angka($total['hp']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['penambahan']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['pengurangan']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['akm_awal']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['penyusutan']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['akm_akhir']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['nilai_buku']) ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <?php if (!empty($per_upk)) : ?>
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h6 class="mb-0 font-weight-bold">Ringkasan per UPK &mdash; <?= html_escape($nama_unit) ?></h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm table-striped ab-tabel" style="width:100%">
                            <thead>
                                <tr class="text-center">
                                    <th>UPK</th>
                                    <th>Jumlah</th>
                                    <th>Harga Perolehan</th>
                                    <th>Penyusutan</th>
                                    <th>Akm Akhir</th>
                                    <th>Nilai Buku</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($per_upk as $kunci => $r) : ?>
                                    <tr>
                                        <td><?= html_escape($kunci) ?></td>
                                        <td class="text-center"><?= number_format($r['n'], 0, ',', '.') ?></td>
                                        <td class="ab-angka"><?= ab_angka($r['hp']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($r['penyusutan']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($r['akm_akhir']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($r['nilai_buku']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
</div>

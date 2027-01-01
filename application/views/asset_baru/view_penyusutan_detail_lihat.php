<?php
$kembali = base_url('asset_baru/penyusutan_detail?tahun=' . (int) $tahun_lap);
$param   = array('tahun' => (int) $tahun_lap);
foreach (array('golongan', 'kelompok', 'upk') as $kunci) {
    if (!empty($filter[$kunci])) {
        $param[$kunci] = $filter[$kunci];
    }
}
$cetak = base_url('asset_baru/penyusutan_detail/cetak?' . http_build_query($param));

$bertingkat     = isset($bertingkat) ? $bertingkat : array();
$banyak_golongan = count($bertingkat) > 1;
$jumlah_dash    = function ($nilai) {
    return abs((float) $nilai) < 0.005 ? '-' : ab_angka($nilai);
};
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">
                            Penyusutan Laporan
                            <?php if ($filter['golongan'] !== '') : ?>
                                &mdash; <?= html_escape($filter['golongan']) ?>
                            <?php endif; ?>
                            <?php if ($filter['kelompok'] !== '') : ?>
                                &rsaquo; <?= html_escape($filter['kelompok']) ?>
                            <?php endif; ?>
                        </h5>
                        <small class="text-muted">
                            Tahun <?= (int) $tahun_lap ?> &bull;
                            <?= number_format(count($daftar), 0, ',', '.') ?> aset &bull;
                            penyusutan Rp <?= ab_angka($total['penyusutan']) ?>
                        </small>
                    </div>
                    <div>
                        <!-- <a href="<?= $cetak ?>" target="_blank" class="btn btn-secondary btn-sm">
                            <i class="fas fa-print"></i> Cetak PDF
                        </a> -->
                        <?php
                        $param_xls = $param;
                        $ekspor_xls = base_url('asset_baru/penyusutan_detail/ekspor_excel?' . http_build_query($param_xls));
                        ?>
                        <a href="<?= $ekspor_xls ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Ekspor Excel
                        </a>
                        <a href="<?= $kembali ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered ab-tabel" style="min-width:1500px; width:100%">
                        <thead>
                            <tr class="text-center">
                                <th rowspan="2" style="width:38px">No</th>
                                <th rowspan="2">Nama Asset</th>
                                <th rowspan="2" style="width:82px">Tgl Perolehan</th>
                                <th rowspan="2" style="width:52px">Umur</th>
                                <th rowspan="2" style="width:56px">Persen</th>
                                <th>Harga Perolehan</th>
                                <th rowspan="2" style="width:96px">Penambahan</th>
                                <th rowspan="2" style="width:96px">Pengurangan</th>
                                <th>Harga Perolehan</th>
                                <th rowspan="2" style="width:104px">Akm Thn Lalu</th>
                                <th>Nilai Buku</th>
                                <th rowspan="2" style="width:96px">Penyusutan</th>
                                <th rowspan="2" style="width:104px">Akm Thn Ini</th>
                                <th>Nilai Buku</th>
                            </tr>
                            <tr class="text-center">
                                <th>Tahun Lalu</th>
                                <th>Tahun Ini</th>
                                <th>Tahun Lalu</th>
                                <th>Tahun Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($bertingkat as $golongan => $gol) : ?>
                                <?php if ($banyak_golongan) : ?>
                                    <tr class="table-primary font-weight-bold">
                                        <td colspan="14"><?= html_escape($golongan) ?></td>
                                    </tr>
                                <?php endif; ?>

                                <?php foreach ($gol['kelompok'] as $kelompok) : ?>
                                    <tr class="table-light font-weight-bold">
                                        <td colspan="14"><?= html_escape($kelompok['nama']) ?></td>
                                    </tr>

                                    <?php foreach ($kelompok['upk'] as $upk) : ?>
                                        <?php $judul_upk = $kelompok['nama'] . ' ' . $upk['label']; ?>
                                        <tr class="font-weight-bold">
                                            <td colspan="14" class="pl-4"><?= html_escape($judul_upk) ?></td>
                                        </tr>

                                        <?php foreach ($upk['baris'] as $r) : ?>
                                            <tr>
                                                <td class="text-center"><?= $no++ ?></td>
                                                <td><?= html_escape($r->nama_asset) ?></td>
                                                <td class="text-center text-nowrap"><?= ab_tanggal($r->tanggal, 'j/n/Y') ?></td>
                                                <td class="text-center"><?= (int) $r->umur ?></td>
                                                <td class="text-center"><?= ab_angka_penuh($r->tarif, 3) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka($r->hp_awal) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka($r->penambahan) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka($r->pengurangan) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka($r->hp_akhir) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka($r->akm_awal) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka((float) $r->hp_awal - (float) $r->akm_awal) ?></td>
                                                <td class="text-right ab-angka"><?= $jumlah_dash($r->penyusutan) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka($r->akm_akhir) ?></td>
                                                <td class="text-right ab-angka"><?= ab_angka($r->nilai_buku) ?></td>
                                            </tr>
                                        <?php endforeach; ?>

                                        <tr class="bg-light font-weight-bold">
                                            <td colspan="5" class="text-right">Sub Total <?= html_escape($judul_upk) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['hp_awal']) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['penambahan']) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['pengurangan']) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['hp_akhir']) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['akm_awal']) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['nbv_awal']) ?></td>
                                            <td class="text-right ab-angka"><?= $jumlah_dash($upk['total']['penyusutan']) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['akm_akhir']) ?></td>
                                            <td class="text-right ab-angka"><?= ab_angka($upk['total']['nilai_buku']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>

                                    <tr class="bg-light font-weight-bold">
                                        <td colspan="5" class="text-right">Sub Total <?= html_escape($kelompok['nama']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['hp_awal']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['penambahan']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['pengurangan']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['hp_akhir']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['akm_awal']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['nbv_awal']) ?></td>
                                        <td class="text-right ab-angka"><?= $jumlah_dash($kelompok['total']['penyusutan']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['akm_akhir']) ?></td>
                                        <td class="text-right ab-angka"><?= ab_angka($kelompok['total']['nilai_buku']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <?php foreach ($bertingkat as $golongan => $gol) : ?>
                                <tr class="table-secondary font-weight-bold">
                                    <td colspan="5" class="text-right">Total <?= html_escape(ab_nama_golongan($golongan)) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['hp_awal']) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['penambahan']) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['pengurangan']) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['hp_akhir']) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['akm_awal']) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['nbv_awal']) ?></td>
                                    <td class="text-right ab-angka"><?= $jumlah_dash($gol['total']['penyusutan']) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['akm_akhir']) ?></td>
                                    <td class="text-right ab-angka"><?= ab_angka($gol['total']['nilai_buku']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php
                            $nbv_total = (float) $total['hp_awal'] - (float) $total['akm_awal'];
                            ?>
                            <tr class="table-dark font-weight-bold">
                                <td colspan="5" class="text-right">Total Keseluruhan</td>
                                <td class="text-right ab-angka"><?= ab_angka($total['hp_awal']) ?></td>
                                <td class="text-right ab-angka"><?= ab_angka($total['penambahan']) ?></td>
                                <td class="text-right ab-angka"><?= ab_angka($total['pengurangan']) ?></td>
                                <td class="text-right ab-angka"><?= ab_angka($total['hp_akhir']) ?></td>
                                <td class="text-right ab-angka"><?= ab_angka($total['akm_awal']) ?></td>
                                <td class="text-right ab-angka"><?= ab_angka($nbv_total) ?></td>
                                <td class="text-right ab-angka"><?= $jumlah_dash($total['penyusutan']) ?></td>
                                <td class="text-right ab-angka"><?= ab_angka($total['akm_akhir']) ?></td>
                                <td class="text-right ab-angka"><?= ab_angka($total['nilai_buku']) ?></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
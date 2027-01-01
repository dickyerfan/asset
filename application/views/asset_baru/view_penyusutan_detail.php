<?php
$tautan = function ($jalan, $golongan, $kelompok = '') use ($tahun_lap) {
    $param = array('tahun' => (int) $tahun_lap, 'golongan' => $golongan);
    if ($kelompok !== '') {
        $param['kelompok'] = $kelompok;
    }

    return base_url('asset_baru/penyusutan_detail/' . $jalan . '?' . http_build_query($param));
};
$tautan_xls = function ($golongan, $kelompok = '') use ($tahun_lap) {
    $param = array('tahun' => (int) $tahun_lap, 'golongan' => $golongan);
    if ($kelompok !== '') {
        $param['kelompok'] = $kelompok;
    }

    return base_url('asset_baru/penyusutan_detail/ekspor_excel?' . http_build_query($param));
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
                        <h5 class="mb-0 font-weight-bold">Penyusutan Laporan <?= (int) $tahun_lap ?></h5>
                        <small class="text-muted">
                            <?= number_format($total['n'], 0, ',', '.') ?> aset &bull;
                            penyusutan Rp <?= ab_angka($total['penyusutan']) ?> &bull;
                            nilai buku Rp <?= ab_angka($total['nilai_buku']) ?>
                        </small>
                    </div>
                    <div>
                        <a href="<?= base_url('asset_baru/penyusutan_detail/lihat?tahun=' . (int) $tahun_lap) ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-print"></i> Cetak Laporan Lengkap
                        </a>
                        <a href="<?= base_url('asset_baru/penyusutan') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali ke Penyusutan Utama
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <p class="ab-kecil text-muted mb-2">
                    Laporan resmi per golongan &rarr; kelompok &rarr; UPK, mengikuti format aplikasi lama
                    dan lembar Excel per golongan. Klik nama golongan untuk membuka daftar kelompoknya;
                    setiap kelompok dapat dilihat rinciannya atau langsung dicetak untuk keperluan
                    auditor dan laporan Perumdam.
                </p>

                <div class="accordion" id="abKelas">
                    <?php $i = 0; ?>
                    <?php foreach ($rekap as $golongan => $daftar_kelompok) : ?>
                        <?php
                        $i++;
                        $n_aset   = 0;
                        $hp       = 0;
                        $akm_awal = 0;
                        $susut    = 0;
                        $akm_akhir = 0;
                        $nilai_buku = 0;

                        foreach ($daftar_kelompok as $k) {
                            $n_aset     += $k['n'];
                            $hp         += $k['hp'];
                            $akm_awal   += $k['akm_awal'];
                            $susut      += $k['penyusutan'];
                            $akm_akhir  += $k['akm_akhir'];
                            $nilai_buku += $k['nilai_buku'];
                        }
                        ?>
                        <div class="card card-outline card-secondary mb-2">
                            <div class="card-header p-2" id="kepala<?= $i ?>">
                                <div class="d-flex flex-wrap justify-content-between align-items-center">
                                    <button class="btn btn-link btn-sm text-left text-dark p-0" type="button" data-toggle="collapse" data-target="#isi<?= $i ?>" aria-expanded="<?= $i === 1 ? 'true' : 'false' ?>">
                                        <i class="fas fa-angle-down mr-1"></i>
                                        <strong><?= $i ?>. <?= html_escape($golongan) ?></strong>
                                        <span class="badge badge-light border ml-1"><?= count($daftar_kelompok) ?> kelompok</span>
                                        <span class="badge badge-light border"><?= number_format($n_aset, 0, ',', '.') ?> aset</span>
                                    </button>
                                    <div class="ab-kecil">
                                        Penyusutan <strong>Rp <?= ab_angka($susut) ?></strong>
                                        <a href="<?= $tautan('lihat', $golongan) ?>" class="btn btn-info btn-sm ml-2" title="Lihat golongan">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="<?= $tautan('cetak', $golongan) ?>" target="_blank" class="btn btn-secondary btn-sm" title="Cetak golongan">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <a href="<?= $tautan_xls($golongan) ?>" class="btn btn-success btn-sm" title="Ekspor Excel golongan">
                                            <i class="fas fa-file-excel"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                            <div id="isi<?= $i ?>" class="collapse <?= $i === 1 ? 'show' : '' ?>" data-parent="#abKelas">
                                <div class="card-body p-0">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-striped ab-tabel mb-0" style="width:100%">
                                            <thead>
                                                <tr class="text-center">
                                                    <th>Kelompok</th>
                                                    <th>Jumlah</th>
                                                    <th>Harga Perolehan</th>
                                                    <th>Akm Awal</th>
                                                    <th>Penyusutan</th>
                                                    <th>Akm Akhir</th>
                                                    <th>Nilai Buku</th>
                                                    <th>Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($daftar_kelompok as $kelompok => $k) : ?>
                                                    <tr>
                                                        <td><?= html_escape($kelompok) ?></td>
                                                        <td class="text-center"><?= number_format($k['n'], 0, ',', '.') ?></td>
                                                        <td class="ab-angka"><?= ab_angka($k['hp']) ?></td>
                                                        <td class="ab-angka"><?= ab_angka($k['akm_awal']) ?></td>
                                                        <td class="ab-angka font-weight-bold"><?= ab_angka($k['penyusutan']) ?></td>
                                                        <td class="ab-angka"><?= ab_angka($k['akm_akhir']) ?></td>
                                                        <td class="ab-angka"><?= ab_angka($k['nilai_buku']) ?></td>
                                                        <td class="text-center text-nowrap">
                                                            <a href="<?= $tautan('lihat', $golongan, $kelompok) ?>" class="btn btn-info btn-sm" title="Lihat rincian">
                                                                <i class="fas fa-eye"></i>
                                                            </a>
                                                            <a href="<?= $tautan('cetak', $golongan, $kelompok) ?>" target="_blank" class="btn btn-secondary btn-sm" title="Cetak">
                                                                <i class="fas fa-print"></i>
                                                            </a>
                                                            <a href="<?= $tautan_xls($golongan, $kelompok) ?>" class="btn btn-success btn-sm" title="Ekspor Excel">
                                                                <i class="fas fa-file-excel"></i>
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                            <tfoot>
                                                <tr class="bg-light font-weight-bold">
                                                    <td class="text-right">Subtotal <?= html_escape($golongan) ?></td>
                                                    <td class="text-center"><?= number_format($n_aset, 0, ',', '.') ?></td>
                                                    <td class="ab-angka"><?= ab_angka($hp) ?></td>
                                                    <td class="ab-angka"><?= ab_angka($akm_awal) ?></td>
                                                    <td class="ab-angka"><?= ab_angka($susut) ?></td>
                                                    <td class="ab-angka"><?= ab_angka($akm_akhir) ?></td>
                                                    <td class="ab-angka"><?= ab_angka($nilai_buku) ?></td>
                                                    <td></td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
<?php
$param_cetak = array_filter(array(
    'tahun'    => (int) $tahun_lap,
    'cari'     => $filter['cari'],
    'golongan' => $filter['golongan'],
    'kelompok' => $filter['kelompok'],
    'upk'      => $filter['upk'],
    'metode'   => $filter['metode'],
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
                        <h5 class="mb-0 font-weight-bold">Penyusutan Aset <?= (int) $tahun_lap ?></h5>
                        <small class="text-muted">
                            <?= number_format($total['n'], 0, ',', '.') ?> aset &bull;
                            penyusutan Rp <?= ab_angka($total['penyusutan']) ?>
                        </small>
                    </div>
                    <div>
                        <a href="<?= base_url('asset_baru/penyusutan_detail') ?>" class="btn btn-primary btn-sm">
                            <i class="fas fa-sitemap"></i> Penyusutan Laporan
                        </a>
                        <!-- <a href="<?= base_url('asset_baru/penyusutan/ekspor?' . http_build_query($param_cetak)) ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-file-csv"></i> Ekspor CSV
                        </a> -->
                        <a href="<?= base_url('asset_baru/penyusutan/ekspor_excel?' . http_build_query($param_cetak)) ?>" class="btn btn-success btn-sm">
                            <i class="fas fa-file-excel"></i> Ekspor Excel
                        </a>
                        <?php if ($boleh_cetak) : ?>
                            <a href="<?= base_url('asset_baru/penyusutan/cetak?' . http_build_query($param_cetak)) ?>" target="_blank" class="btn btn-secondary btn-sm">
                                <i class="fas fa-print"></i> Cetak
                            </a>
                        <?php else : ?>
                            <button type="button" class="btn btn-secondary btn-sm" disabled title="Pilih saringan lebih dulu; cetak dibatasi <?= (int) $batas_cetak ?> baris.">
                                <i class="fas fa-print"></i> Cetak
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (!$boleh_cetak) : ?>
                    <div class="ab-kecil text-muted mt-2">
                        Tombol cetak aktif setelah salah satu filter dipilih dan hasilnya tidak lebih dari
                        <?= (int) $batas_cetak ?> baris (sekarang <?= number_format(count($daftar), 0, ',', '.') ?> baris).
                    </div>
                <?php endif; ?>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h5 class="mb-0"><?= ab_angka($total['penyusutan']) ?></h5>
                                <p class="mb-0">Penyusutan <?= (int) $tahun_lap ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="small-box bg-warning">
                            <div class="inner">
                                <h5 class="mb-0"><?= ab_angka($total['akm_akhir']) ?></h5>
                                <p class="mb-0">Akumulasi Akhir</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h5 class="mb-0"><?= ab_angka($total['nilai_buku']) ?></h5>
                                <p class="mb-0">Nilai Buku</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="small-box bg-secondary">
                            <div class="inner">
                                <h5 class="mb-0"><?= ab_angka($total['hp_akhir']) ?></h5>
                                <p class="mb-0">Harga Perolehan Akhir</p>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="<?= base_url('asset_baru/penyusutan') ?>" method="get" class="mb-3">
                    <input type="hidden" name="tahun" value="<?= (int) $tahun_lap ?>">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">Cari kode / nama / kelompok</label>
                                <input type="text" name="cari" value="<?= html_escape($filter['cari']) ?>" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">Golongan</label>
                                <select name="golongan" class="form-control form-control-sm select2 ab-golongan">
                                    <option value="">Semua</option>
                                    <?php foreach ($golongan as $g) : ?>
                                        <option value="<?= html_escape($g->nama_golongan) ?>" <?= $filter['golongan'] === $g->nama_golongan ? 'selected' : '' ?>>
                                            <?= html_escape($g->nama_golongan) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">Kelompok</label>
                                <select name="kelompok" class="form-control form-control-sm select2 ab-kelompok" <?= $filter['golongan'] === '' ? 'disabled' : '' ?>>
                                    <option value="">
                                        <?= $filter['golongan'] === '' ? 'Pilih golongan dulu' : 'Semua' ?>
                                    </option>
                                    <?php foreach ($kelompok as $k) : ?>
                                        <option value="<?= html_escape($k) ?>" <?= $filter['kelompok'] === $k ? 'selected' : '' ?>>
                                            <?= html_escape($k) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">UPK</label>
                                <select name="upk" class="form-control form-control-sm select2">
                                    <option value="">Semua</option>
                                    <?php foreach ($upk as $u) : ?>
                                        <option value="<?= html_escape($u->nama_upk) ?>" <?= $filter['upk'] === $u->nama_upk ? 'selected' : '' ?>>
                                            <?= html_escape($u->nama_upk) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <div class="form-group mb-2">
                                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Tampilkan</button>
                                <a href="<?= base_url('asset_baru/penyusutan?tahun=' . (int) $tahun_lap) ?>" class="btn btn-light btn-sm">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ab-tabel tabel-ab" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Aset</th>
                                <th>Golongan</th>
                                <th>UPK</th>
                                <th>Tanggal</th>
                                <th>Umur</th>
                                <th>Tarif</th>
                                <th>Metode</th>
                                <th>HP Awal</th>
                                <th>Penambahan</th>
                                <th>Pengurangan</th>
                                <th>HP Akhir</th>
                                <th>Akm Awal</th>
                                <th>Penyusutan</th>
                                <th>Akm Akhir</th>
                                <th>Nilai Buku</th>
                                <th>Tahun ke-</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($daftar as $r) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-nowrap">
                                        <a href="<?= base_url('asset_baru/asset/detail/' . (int) $r->id_asset) ?>"><?= html_escape($r->kode_asset) ?></a>
                                    </td>
                                    <td><?= html_escape($r->nama_asset) ?></td>
                                    <td><?= html_escape($r->golongan) ?></td>
                                    <td><?= html_escape($r->upk) ?></td>
                                    <td class="text-center text-nowrap"><?= ab_tanggal($r->tanggal) ?></td>
                                    <td class="text-center"><?= (int) $r->umur ?></td>
                                    <td class="text-right"><?= ab_angka($r->tarif, 3) ?></td>
                                    <td class="text-center"><?= html_escape($r->metode) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->hp_awal) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->penambahan) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->pengurangan) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->hp_akhir) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->akm_awal) ?></td>
                                    <td class="ab-angka font-weight-bold"><?= ab_angka($r->penyusutan) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->akm_akhir) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->nilai_buku) ?></td>
                                    <td class="text-center"><?= (int) $r->tahun_ke ?></td>
                                    <td class="text-center"><?= ab_badge($r->status_tahun) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light font-weight-bold">
                                <th colspan="9" class="text-right">Total</th>
                                <th class="ab-angka"><?= ab_angka($total['hp_awal']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['penambahan']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['pengurangan']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['hp_akhir']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['akm_awal']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['penyusutan']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['akm_akhir']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['nilai_buku']) ?></th>
                                <th colspan="2"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <?php if (!empty($status_ringkas)) : ?>
                    <div class="mt-3 ab-kecil">
                        <strong>Status tahun <?= (int) $tahun_lap ?>:</strong>
                        <?php foreach ($status_ringkas as $s => $n) : ?>
                            <span class="badge badge-light border"><?= html_escape($s) ?>: <?= number_format($n, 0, ',', '.') ?></span>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>
<?php
$param_cetak = array_filter(array(
    'tahun'  => (int) $tahun_lap,
    'cari'   => $filter['cari'],
    'upk'    => $filter['upk'],
    'status' => $filter['status'],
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
                        <h5 class="mb-0 font-weight-bold">Amortisasi <?= (int) $tahun_lap ?></h5>
                        <small class="text-muted">
                            <?= number_format($total['n'], 0, ',', '.') ?> data &bull;
                            amortisasi Rp <?= ab_angka($total['amortisasi']) ?>
                        </small>
                    </div>
                    <div>
                        <?php if ($boleh_ubah) : ?>
                            <a href="<?= base_url('asset_baru/amortisasi/tambah') ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('asset_baru/amortisasi/cetak?' . http_build_query($param_cetak)) ?>" target="_blank" class="btn btn-secondary btn-sm">
                            <i class="fas fa-print"></i> Cetak
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 col-6">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h5 class="mb-0"><?= ab_angka($total['rupiah']) ?></h5>
                                <p class="mb-0">Harga Perolehan</p>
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
                                <h5 class="mb-0"><?= ab_angka($total['amortisasi']) ?></h5>
                                <p class="mb-0">Amortisasi <?= (int) $tahun_lap ?></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="small-box bg-secondary">
                            <div class="inner">
                                <h5 class="mb-0"><?= ab_angka($total['nilai_buku']) ?></h5>
                                <p class="mb-0">Nilai Buku</p>
                            </div>
                        </div>
                    </div>
                </div>

                <form action="<?= base_url('asset_baru/amortisasi') ?>" method="get" class="mb-3">
                    <input type="hidden" name="tahun" value="<?= (int) $tahun_lap ?>">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">Cari nama</label>
                                <input type="text" name="cari" value="<?= html_escape($filter['cari']) ?>" class="form-control form-control-sm">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">UPK</label>
                                <select name="upk" class="form-control form-control-sm select2">
                                    <option value="">Semua</option>
                                    <?php foreach ($upk as $u) : ?>
                                        <option value="<?= html_escape($u) ?>" <?= $filter['upk'] === $u ? 'selected' : '' ?>><?= html_escape($u) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">Status</label>
                                <select name="status" class="form-control form-control-sm">
                                    <option value="">Semua</option>
                                    <option value="1" <?= $filter['status'] === '1' ? 'selected' : '' ?>>Aktif</option>
                                    <option value="2" <?= $filter['status'] === '2' ? 'selected' : '' ?>>Dilepas</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 d-flex align-items-end">
                            <div class="form-group mb-2">
                                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Tampilkan</button>
                                <a href="<?= base_url('asset_baru/amortisasi?tahun=' . (int) $tahun_lap) ?>" class="btn btn-light btn-sm">Reset</a>
                            </div>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ab-tabel tabel-ab" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Nama Amortisasi</th>
                                <th>UPK</th>
                                <th>Tanggal</th>
                                <th>Umur</th>
                                <th>%</th>
                                <th>Harga Perolehan</th>
                                <th>Akm Awal</th>
                                <th>Nilai Buku Lalu</th>
                                <th>Amortisasi</th>
                                <th>Akm Akhir</th>
                                <th>Nilai Buku</th>
                                <th>Tahun ke-</th>
                                <th>Status</th>
                                <?php if ($boleh_ubah) : ?><th>Aksi</th><?php endif; ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($daftar as $r) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td><?= html_escape($r->nama_amortisasi) ?></td>
                                    <td><?= html_escape($r->upk) ?></td>
                                    <td class="text-center text-nowrap"><?= ab_tanggal($r->tanggal) ?></td>
                                    <td class="text-center"><?= (int) $r->umur ?></td>
                                    <td class="text-right"><?= ab_angka($r->persen_susut, 3) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->rupiah) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->akm_awal) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->nilai_buku_lalu) ?></td>
                                    <td class="ab-angka font-weight-bold"><?= ab_angka($r->amortisasi) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->akm_akhir) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->nilai_buku) ?></td>
                                    <td class="text-center"><?= (int) $r->tahun_ke ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= (int) $r->status === 1 ? 'success' : 'secondary' ?>"><?= html_escape($r->status_label) ?></span>
                                    </td>
                                    <?php if ($boleh_ubah) : ?>
                                        <td class="text-center text-nowrap">
                                            <a href="<?= base_url('asset_baru/amortisasi/edit/' . (int) $r->id_amortisasi) ?>" class="btn btn-warning btn-xs" title="Sunting">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                            <?php if ($boleh_hapus) : ?>
                                                <a href="<?= base_url('asset_baru/amortisasi/hapus/' . (int) $r->id_amortisasi) ?>" class="btn btn-danger btn-xs ab-hapus" data-pesan="Amortisasi <?= html_escape($r->nama_amortisasi) ?> akan dihapus.">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light font-weight-bold">
                                <th colspan="6" class="text-right">Total</th>
                                <th class="ab-angka"><?= ab_angka($total['rupiah']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['akm_awal']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['nilai_buku_lalu']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['amortisasi']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['akm_akhir']) ?></th>
                                <th class="ab-angka"><?= ab_angka($total['nilai_buku']) ?></th>
                                <th colspan="<?= $boleh_ubah ? 3 : 2 ?>"></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

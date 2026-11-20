<?php
$q_cetak = array_filter(array(
    'cari'     => $filter['cari'],
    'golongan' => $filter['golongan'],
    'kelompok' => $filter['kelompok'],
    'upk'      => $filter['upk'],
    'metode'   => $filter['metode'],
    'status'   => $filter['status'],
), function ($v) {
    return $v !== '' && $v !== null;
});

// Tautan untuk melepas saringan metode tanpa menghapus saringan lain.
$q_tanpa_metode = array('tahun' => (int) $tahun_lap) + $q_cetak;
unset($q_tanpa_metode['metode']);
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div>
                    <h5 class="mb-0 font-weight-bold">Daftar Aset Tetap</h5>
                    <small class="text-muted">
                        <?= number_format($ringkasan_tampil['jumlah'], 0, ',', '.') ?> aset &bull;
                        harga perolehan Rp <?= ab_angka($ringkasan_tampil['hp']) ?>
                    </small>
                </div>
                <div class="d-flex flex-wrap justify-content-between align-items-center mt-2">
                    <div class="mb-1">
                        <a href="<?= base_url('asset_baru/asset/asset_tambah_tahun') ?>" class="btn btn-primary btn-sm" title="Penambahan TAHUN"><i class="fas fa-plus"></i> Penambahan Tahun ini</a>
                        <a href="<?= base_url('asset_baru/asset/asset_kurang_tahun') ?>" class="btn btn-danger btn-sm" title="Pengurangan TAHUN"><i class="fas fa-minus"></i> Pengurangan Tahun ini</a>
                    </div>
                    <div class="mb-1">
                        <?php if ($boleh_ubah) : ?>
                            <a href="<?= base_url('asset_baru/asset/tambah') ?>" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus"></i> Tambah Aset
                            </a>
                        <?php endif; ?>
                        <?php if ($boleh_cetak) : ?>
                            <a href="<?= base_url('asset_baru/asset/cetak?' . http_build_query($q_cetak)) ?>" target="_blank" class="btn btn-secondary btn-sm">
                                <i class="fas fa-print"></i> Cetak Daftar Aset
                            </a>
                        <?php else : ?>
                            <button type="button" class="btn btn-secondary btn-sm" disabled title="Pilih saringan lebih dulu; cetak dibatasi <?= (int) $batas_cetak ?> baris.">
                                <i class="fas fa-print"></i> Cetak Daftar Aset
                            </button>
                        <?php endif; ?>

                    </div>
                </div>
                <div class="ab-kecil text-muted text-right mt-1">
                    Cetak aktif bila filter dipilih dan hasil tidak lebih dari <?= (int) $batas_cetak ?> baris
                    (sekarang <?= number_format(count($daftar), 0, ',', '.') ?> baris).
                </div>
            </div>
            <div class="card-body">
                <form action="<?= base_url('asset_baru/asset') ?>" method="get" class="mb-3">
                    <input type="hidden" name="tahun" value="<?= (int) $tahun_lap ?>">
                    <?php if ($filter['metode'] !== '') : ?>
                        <input type="hidden" name="metode" value="<?= html_escape($filter['metode']) ?>">
                    <?php endif; ?>
                    <?php if ($filter['status'] !== '') : ?>
                        <input type="hidden" name="status" value="<?= html_escape($filter['status']) ?>">
                    <?php endif; ?>

                    <div class="form-row align-items-end">
                        <div class="col-md-6 col-xl-3">
                            <div class="form-group mb-2">
                                <label class="ab-kecil mb-1">Cari kode / nama</label>
                                <input type="text" name="cari" value="<?= html_escape($filter['cari']) ?>" class="form-control form-control-sm" placeholder="mis. AST-1640">
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-2">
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
                        <div class="col-md-6 col-xl-3">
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
                        <div class="col-md-6 col-xl-2">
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
                        <div class="col-md-6 col-xl-2">
                            <div class="form-group mb-2">
                                <button type="submit" class="btn btn-primary btn-sm mr-2"><i class="fas fa-search"></i> Tampilkan</button>
                                <a href="<?= base_url('asset_baru/asset?tahun=' . (int) $tahun_lap) ?>" class="btn btn-light btn-sm">Reset</a>
                            </div>
                        </div>
                    </div>

                    <?php if ($filter['metode'] !== '') : ?>
                        <div class="ab-kecil mt-2">
                            Saringan aktif:
                            <span class="badge badge-light border">
                                Metode:
                                <?= html_escape(isset($metode[$filter['metode']]) ? $metode[$filter['metode']] : $filter['metode']) ?>
                                <a href="<?= base_url('asset_baru/asset?' . http_build_query($q_tanpa_metode)) ?>" class="text-danger ml-1" title="Hapus saringan metode">&times;</a>
                            </span>
                        </div>
                    <?php endif; ?>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ab-tabel tabel-ab" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>Kode</th>
                                <th>Nama Aset</th>
                                <th>Golongan</th>
                                <th>Kelompok</th>
                                <th>UPK</th>
                                <th>Tanggal</th>
                                <th>Umur</th>
                                <th>Tarif</th>
                                <th>Metode</th>
                                <th>Harga Perolehan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($daftar as $a) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-nowrap"><?= html_escape($a->kode_asset) ?></td>
                                    <td>
                                        <?= html_escape($a->nama_asset) ?>
                                        <?php if ($a->tanggal_hapus) : ?>
                                            <span class="badge badge-danger">dihapus <?= ab_tanggal($a->tanggal_hapus) ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= html_escape($a->golongan) ?></td>
                                    <td><?= html_escape($a->kelompok) ?></td>
                                    <td><?= html_escape($a->upk) ?></td>
                                    <td class="text-center text-nowrap"><?= ab_tanggal($a->tanggal) ?></td>
                                    <td class="text-center"><?= (int) $a->umur ?></td>
                                    <td class="text-right"><?= ab_angka($a->tarif, 3) ?></td>
                                    <td class="text-center"><?= html_escape($a->metode) ?></td>
                                    <td class="ab-angka"><?= ab_angka($a->harga_perolehan) ?></td>
                                    <td class="text-center text-nowrap">
                                        <a href="<?= base_url('asset_baru/asset/detail/' . (int) $a->id_asset) ?>" class="btn btn-info btn-xs" title="Rincian">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <?php if ($boleh_ubah) : ?>
                                            <a href="<?= base_url('asset_baru/asset/edit/' . (int) $a->id_asset) ?>" class="btn btn-warning btn-xs" title="Sunting">
                                                <i class="fas fa-pen"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if ($boleh_hapus) : ?>
                                            <a href="<?= base_url('asset_baru/asset/hapus/' . (int) $a->id_asset) ?>" class="btn btn-danger btn-xs ab-hapus" data-pesan="Aset <?= html_escape($a->kode_asset) ?> - <?= html_escape($a->nama_asset) ?> akan dihapus beserta seluruh riwayat penyusutannya.">
                                                <i class="fas fa-trash"></i>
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
    </div>
</section>
</div>
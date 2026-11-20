<?php
$bulan_nama = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
$bulan_terpilih = (string) $filter['bulan'];
$tahun_terpilih = (int) $filter['tahun'];
$no_per_terpilih = (string) $filter['golongan'];
$id_bagian_terpilih = (string) $filter['kelompok'];
$label_bulan = ($bulan_terpilih !== '' && isset($bulan_nama[$bulan_terpilih]))
    ? $bulan_nama[$bulan_terpilih]
    : 'Semua Bulan';

// Tautan cetak mengikuti saringan yang sedang tampil.
$print_q = array_filter(array(
    'tahun'    => $tahun_terpilih,
    'bulan'    => $bulan_terpilih,
    'golongan' => $no_per_terpilih,
    'kelompok' => $id_bagian_terpilih,
), function ($v) {
    return $v !== '' && $v !== null;
});
$print_url = base_url('asset_baru/asset/asset_kurang_cetak?' . http_build_query($print_q));
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-danger">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">Pengurangan Asset TAHUN <?= $tahun_terpilih ?></h5>
                        <small class="text-muted">Tampil untuk bulan: <?= $label_bulan ?></small>
                    </div>
                    <div class="btn-group btn-group-sm">
                        <a href="<?= base_url('asset_baru/asset') ?>" class="btn btn-light">Kembali</a>
                        <a href="<?= base_url('asset_baru/asset/asset_kurang_tahun') ?>" class="btn btn-outline-light">Semua</a>
                        <a href="<?= $print_url ?>" class="btn btn-secondary"><i class="fas fa-print"></i> Cetak</a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <form method="get" action="" style="margin-bottom: 15px; background: #f8f9fa; padding: 10px; border-radius: 4;">
                    <div class="row">
                        <div class="col-md-3">
                            <select name="bulan" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="" <?= $bulan_terpilih == '' ? 'selected' : '' ?>>Semua Bulan</option>
                                <?php foreach ($bulan_nama as $k => $v) : ?>
                                    <option value="<?= $k ?>" <?= $bulan_terpilih == $k ? 'selected' : '' ?>><?= $v ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="tahun" class="form-control form-control-sm" onchange="this.form.submit()">
                                <?php
                                $opsi_tahun = range(min(2025, $tahun_terpilih), max((int) date('Y'), $tahun_terpilih));
                                rsort($opsi_tahun);
                                foreach ($opsi_tahun as $th) : ?>
                                    <option value="<?= (int) $th ?>" <?= $tahun_terpilih === (int) $th ? 'selected' : '' ?>>Tahun <?= (int) $th ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="golongan" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="">Semua Golongan</option>
                                <?php foreach ($golongan as $g) : ?>
                                    <option value="<?= html_escape($g->nama_golongan) ?>" <?= $no_per_terpilih == $g->nama_golongan ? 'selected' : '' ?>><?= html_escape($g->nama_golongan) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select name="kelompok" class="form-control form-control-sm" onchange="this.form.submit()">
                                <option value="">Semua Unit/UPK</option>
                                <?php foreach ($kelompok as $k) : ?>
                                    <option value="<?= html_escape($k) ?>" <?= $id_bagian_terpilih == $k ? 'selected' : '' ?>><?= html_escape($k) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table id="contoh" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr class="text-center">
                                <th>No</th>
                                <th>No Per</th>
                                <th>Nama Per</th>
                                <th>Nama Asset</th>
                                <th>Lokasi</th>
                                <th>Tgl Hapus</th>
                                <th>Rupiah</th>
                                <th>Ket</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftar)) : ?>
                                <tr>
                                    <td colspan="8" class="text-center">Tidak ada data asset pengurangan untuk filters yang dipilih</td>
                                </tr>
                            <?php else : ?>
                                <?php $no = 1; ?>
                                <?php foreach ($daftar as $row) : ?>
                                    <tr>
                                        <td class="text-center"><?= $no++; ?></td>
                                        <td><?= $row->kode_asset; ?></td>
                                        <td>
                                            <?php
                                            $nama_perkiraan = $row->nama_asset;
                                            if (strlen($nama_perkiraan) > 35) {
                                                $nama_perkiraan = substr($nama_perkiraan, 0, 35) . '...';
                                            }
                                            ?>
                                            <?= $nama_perkiraan; ?>
                                        </td>
                                        <td><?= $row->nama_asset; ?></td>
                                        <td>
                                            <?php if ($row->kelompok == 2) : ?>
                                                <span>Kantor Pusat</span>
                                            <?php else : ?>
                                                <?= $row->kelompok; ?>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-center"><?= $row->tanggal_hapus ? date('d-m-Y', strtotime($row->tanggal_hapus)) : '-'; ?></td>
                                        <td class="text-right"><?= number_format($row->harga_perolehan, 0, ',', '.'); ?></td>
                                        <td class="text-center"><?= (isset($row->keterangan) && $row->keterangan != '') ? $row->keterangan : '-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="text-center bg-light">
                                <th colspan="6" class="text-right">Total</th>
                                <th class="text-right"><?= number_format($ringkasan_tampil['hp'], 0, ',', '.') ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
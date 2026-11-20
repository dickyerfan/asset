<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">
                            Rincian <?= $jenis === 'upk' ? 'UPK' : 'Golongan' ?>: <?= html_escape($kunci) ?>
                        </h5>
                        <small class="text-muted">
                            <?= $unit === 'amdk' ? 'AMDK' : ($unit === 'perumdam' ? 'Perumdam' : 'Semua Unit') ?>
                            &bull; Tahun <?= (int) $tahun_lap ?> &bull; <?= number_format(count($daftar), 0, ',', '.') ?> aset
                        </small>
                    </div>
                    <div>
                        <a href="<?= base_url('asset_baru/asset_rekap' . ($jenis === 'upk' ? '/upk' : '') . '?unit=' . $unit . '&tahun=' . (int) $tahun_lap) ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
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
                                <th>Kode</th>
                                <th>Nama Aset</th>
                                <th>Kelompok</th>
                                <th>UPK</th>
                                <th>Tanggal</th>
                                <th>Harga Perolehan</th>
                                <th>Penambahan</th>
                                <th>Pengurangan</th>
                                <th>Akm Awal</th>
                                <th>Penyusutan</th>
                                <th>Akm Akhir</th>
                                <th>Nilai Buku</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($daftar as $r) : ?>
                                <tr>
                                    <td class="text-center"><?= $no++ ?></td>
                                    <td class="text-nowrap"><?= html_escape($r->kode_asset) ?></td>
                                    <td><?= html_escape($r->nama_asset) ?></td>
                                    <td><?= html_escape($r->kelompok) ?></td>
                                    <td><?= html_escape($r->upk) ?></td>
                                    <td class="text-center text-nowrap"><?= ab_tanggal($r->tanggal) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->harga_perolehan) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->penambahan) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->pengurangan) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->akm_awal) ?></td>
                                    <td class="ab-angka font-weight-bold"><?= ab_angka($r->penyusutan) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->akm_akhir) ?></td>
                                    <td class="ab-angka"><?= ab_angka($r->nilai_buku) ?></td>
                                    <td class="text-center"><?= ab_badge($r->status_tahun) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-light font-weight-bold">
                                <th colspan="6" class="text-right">Total</th>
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
    </div>
</section>
</div>
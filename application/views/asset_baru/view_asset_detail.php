<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold"><?= html_escape($aset->kode_asset) ?></h5>
                        <small class="text-muted"><?= html_escape($aset->nama_asset) ?></small>
                    </div>
                    <div>
                        <?php if ($this->session->userdata('bagian') !== 'Auditor') : ?>
                            <a href="<?= base_url('asset_baru/asset/edit/' . (int) $aset->id_asset) ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-pen"></i> Sunting
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('asset_baru/asset') ?>" class="btn btn-light btn-sm">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <div class="row ab-kecil">
                    <div class="col-md-4">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th class="text-muted" style="width:40%">Golongan</th>
                                <td><?= html_escape($aset->golongan) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Kelompok</th>
                                <td><?= html_escape($aset->kelompok) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">UPK</th>
                                <td><?= html_escape($aset->upk) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Tanggal Perolehan</th>
                                <td><?= ab_tanggal($aset->tanggal) ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-4">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th class="text-muted" style="width:45%">Umur</th>
                                <td><?= (int) $aset->umur ?> tahun</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Tarif</th>
                                <td><?= ab_angka($aset->tarif, 3) ?> %</td>
                            </tr>
                            <tr>
                                <th class="text-muted">Metode</th>
                                <td><?= html_escape($aset->metode) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Harga Perolehan</th>
                                <td>Rp <?= ab_angka($aset->harga_perolehan) ?></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-4">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th class="text-muted" style="width:45%">Tanggal Hapus</th>
                                <td><?= $aset->tanggal_hapus ? ab_tanggal($aset->tanggal_hapus) : '-' ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Nilai Jual</th>
                                <td>Rp <?= ab_angka($aset->nilai_jual) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Asal Data</th>
                                <td><?= html_escape($aset->asal) ?></td>
                            </tr>
                            <tr>
                                <th class="text-muted">Keterangan</th>
                                <td><?= html_escape($aset->keterangan) ?: '-' ?></td>
                            </tr>
                        </table>
                    </div>
                </div>

                <hr>

                <h6 class="font-weight-bold">Riwayat Penyusutan</h6>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ab-tabel" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th>Tahun</th>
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
                                <th>Sumber</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($riwayat as $tahun => $r) : ?>
                                <tr>
                                    <td class="text-center font-weight-bold"><?= (int) $tahun ?></td>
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
                                    <td class="text-center ab-kecil"><?= html_escape($r->sumber_data) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php if (empty($riwayat)) : ?>
                    <div class="alert alert-warning mb-0">Belum ada baris penyusutan untuk aset ini.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>
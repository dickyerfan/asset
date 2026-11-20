<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">Jurnal Umum Penyusutan</h5>
                        <small class="text-muted">Per 31 Desember <?= (int) $tahun_lap ?></small>
                    </div>
                    <div>
                        <?php if ($boleh_ubah) : ?>
                            <form action="<?= base_url('asset_baru/jurnal/simpan') ?>" method="post" class="d-inline" onsubmit="return confirm('Rekam jurnal tahun <?= (int) $tahun_lap ?>? Rekaman sebelumnya akan diganti.');">
                                <input type="hidden" name="tahun" value="<?= (int) $tahun_lap ?>">
                                <button type="submit" class="btn btn-success btn-sm"><i class="fas fa-save"></i> Rekam Jurnal</button>
                            </form>
                        <?php endif; ?>
                        <a href="<?= base_url('asset_baru/jurnal/cetak?tahun=' . (int) $tahun_lap) ?>" target="_blank" class="btn btn-secondary btn-sm">
                            <i class="fas fa-print"></i> Cetak Jurnal
                        </a>
                    </div>
                </div>
            </div>

            <div class="card-body">

                <?php if (!empty($tersimpan)) : ?>
                    <div class="alert alert-light border ab-kecil">
                        <i class="fas fa-check-circle text-success"></i>
                        Jurnal tahun <?= (int) $tahun_lap ?> sudah direkam sebanyak
                        <strong><?= number_format(count($tersimpan), 0, ',', '.') ?></strong> baris.
                    </div>
                <?php else : ?>
                    <div class="alert alert-warning ab-kecil">
                        <i class="fas fa-info-circle"></i>
                        Jurnal tahun <?= (int) $tahun_lap ?> belum direkam. Angka di bawah tetap dihitung
                        langsung dari buku besar; perekaman dilakukan otomatis saat tutup buku.
                    </div>
                <?php endif; ?>

                <div class="ab-judul-laporan">
                    JURNAL UMUM PENYUSUTAN<br>
                    PER 31 DESEMBER <?= (int) $tahun_lap ?>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ab-tabel" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th style="width:50px">No</th>
                                <th>Nama Perkiraan</th>
                                <th>Biaya Penyusutan</th>
                                <th>Akumulasi Penyusutan</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($susun as $blok) : ?>
                                <tr class="ab-blok text-center">
                                    <th colspan="2" class="text-left">Total <?= html_escape($blok['label']) ?></th>
                                    <th class="text-right"><?= ab_angka($blok['biaya']) ?></th>
                                    <th class="text-right"><?= ab_angka($blok['akumulasi']) ?></th>
                                    <th></th>
                                </tr>
                                <?php $no = 1; ?>
                                <?php foreach ($blok['baris'] as $b) : ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td><?= html_escape($blok['label']) ?> - <?= html_escape($b['upk']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($b['biaya']) ?></td>
                                        <td class="ab-angka"><?= ab_angka($b['akumulasi']) ?></td>
                                        <td></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endforeach; ?>

                            <?php if (empty($susun)) : ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">Belum ada data penyusutan pada tahun ini.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                        <tfoot>
                            <tr class="bg-success text-white font-weight-bold">
                                <th colspan="2" class="text-left">Total Keseluruhan</th>
                                <th class="text-right"><?= ab_angka($total['biaya']) ?></th>
                                <th class="text-right"><?= ab_angka($total['akumulasi']) ?></th>
                                <th></th>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <p class="ab-kecil text-muted mt-2 mb-0">
                    Kolom <em>Akumulasi Penyusutan</em> adalah saldo akumulasi sampai akhir tahun,
                    bukan penambahan tahun ini.
                </p>
            </div>
        </div>
    </div>
</section>
</div>

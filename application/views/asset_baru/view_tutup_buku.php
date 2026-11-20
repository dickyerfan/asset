<?php
$terakhir_tutup = 0;
foreach ($tahun_buku as $b) {
    if ($b->status === 'TUTUP' && (int) $b->tahun > $terakhir_tutup) {
        $terakhir_tutup = (int) $b->tahun;
    }
}
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <?php if (!$admin) : ?>
            <div class="alert alert-warning">
                <i class="fas fa-lock"></i>
                Hanya <strong>Administrator</strong> yang dapat menutup atau membatalkan tutup buku.
                Anda tetap dapat melihat status dan angka tahun berjalan.
            </div>
        <?php endif; ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <h5 class="mb-0 font-weight-bold">Status Tahun Buku</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover ab-tabel" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th>Tahun</th>
                                <th>Status</th>
                                <th>Baris Buku Besar</th>
                                <th>Dibuka</th>
                                <th>Ditutup</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tahun_buku as $b) : ?>
                                <tr>
                                    <td class="text-center font-weight-bold"><?= (int) $b->tahun ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= $b->status === 'BUKA' ? 'success' : 'secondary' ?>">
                                            <?= html_escape($b->status) ?>
                                        </span>
                                    </td>
                                    <td class="text-center"><?= number_format(isset($jumlah[(int) $b->tahun]) ? $jumlah[(int) $b->tahun] : 0, 0, ',', '.') ?></td>
                                    <td class="ab-kecil">
                                        <?= $b->dibuka_pada ? ab_tanggal($b->dibuka_pada, 'd-m-Y H:i') : '-' ?>
                                        <br><span class="text-muted"><?= html_escape($b->dibuka_oleh) ?></span>
                                    </td>
                                    <td class="ab-kecil">
                                        <?= $b->ditutup_pada ? ab_tanggal($b->ditutup_pada, 'd-m-Y H:i') : '-' ?>
                                        <br><span class="text-muted"><?= html_escape($b->ditutup_oleh) ?></span>
                                    </td>
                                    <td class="text-center text-nowrap">
                                        <?php if ($admin && $b->status === 'BUKA') : ?>
                                            <form action="<?= base_url('asset_baru/tutup_buku/tutup') ?>" method="post" class="d-inline" onsubmit="return confirm('Tutup buku tahun <?= (int) $b->tahun ?>? Angka tahun ini akan dibekukan dan tahun <?= (int) $b->tahun + 1 ?> dibuka.');">
                                                <input type="hidden" name="tahun" value="<?= (int) $b->tahun ?>">
                                                <button type="submit" class="btn btn-primary btn-xs"><i class="fas fa-lock"></i> Tutup Buku</button>
                                            </form>
                                        <?php elseif ($admin && $b->status === 'TUTUP' && (int) $b->tahun === $terakhir_tutup) : ?>
                                            <form action="<?= base_url('asset_baru/tutup_buku/batal') ?>" method="post" class="d-inline" onsubmit="return confirm('Batalkan tutup buku tahun <?= (int) $b->tahun ?>? Tahun ini akan kembali terbuka.');">
                                                <input type="hidden" name="tahun" value="<?= (int) $b->tahun ?>">
                                                <button type="submit" class="btn btn-danger btn-xs"><i class="fas fa-unlock"></i> Batal Tutup</button>
                                            </form>
                                        <?php else : ?>
                                            <span class="text-muted ab-kecil">-</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <p class="ab-kecil text-muted mb-0">
                    Tutup buku harus berurutan. Pembatalan hanya untuk tahun tertutup terakhir.
                    Baris impor tahun 2026 tidak dihapus saat pembatalan.
                </p>
            </div>
        </div>

        <?php if ($tahun_buka > 0 && $total !== null) : ?>
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h6 class="mb-0 font-weight-bold">Angka Tahun Berjalan <?= (int) $tahun_buka ?></h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text">Jumlah Aset</span>
                                    <span class="info-box-number"><?= number_format($total['n'], 0, ',', '.') ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text">Penyusutan</span>
                                    <span class="info-box-number ab-kecil"><?= ab_angka($total['penyusutan']) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text">Akumulasi Akhir</span>
                                    <span class="info-box-number ab-kecil"><?= ab_angka($total['akm_akhir']) ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-6">
                            <div class="info-box bg-light">
                                <div class="info-box-content">
                                    <span class="info-box-text">Nilai Buku</span>
                                    <span class="info-box-number ab-kecil"><?= ab_angka($total['nilai_buku']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php elseif ($tahun_buka === 0) : ?>
            <div class="alert alert-danger">
                Tidak ada tahun berstatus BUKA. Buka tahun terlebih dahulu melalui menu ini.
            </div>
        <?php endif; ?>

        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h6 class="mb-0 font-weight-bold">Jejak Aktivitas Terakhir</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped ab-tabel" style="width:100%">
                        <thead>
                            <tr class="text-center">
                                <th>Waktu</th>
                                <th>Pengguna</th>
                                <th>Aksi</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($log as $l) : ?>
                                <tr>
                                    <td class="text-nowrap"><?= ab_tanggal($l->waktu, 'd-m-Y H:i:s') ?></td>
                                    <td><?= html_escape($l->pengguna) ?></td>
                                    <td class="text-center"><?= html_escape($l->aksi) ?></td>
                                    <td><?= html_escape($l->keterangan) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($log)) : ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted">Belum ada aktivitas.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

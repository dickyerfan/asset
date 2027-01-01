<?php
$h = isset($evaluasi) ? $evaluasi['header'] : null;
$status_badge = [
    'DRAFT'     => ['Draft', 'secondary'],
    'SUBMITTED' => ['Menunggu Review', 'info'],
    'REVISION'  => ['Revisi', 'warning'],
    'APPROVED'  => ['Disetujui', 'success'],
];
$fmt = function ($v, $satuan = '') {
    if ($v === null || $v === '') {
        return '-';
    }
    if ($satuan === 'Rp') {
        return 'Rp ' . number_format((float) $v, 0, ',', '.');
    }
    if ($satuan === '%' || strpos($satuan, 'm3') === 0) {
        return number_format((float) $v, 2, ',', '.');
    }
    return number_format((float) $v, 0, ',', '.');
};
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <a href="<?= base_url('monev/evaluasi?tahun=' . $tahun . '&bulan=' . $bulan . '&id_upk=' . $id_upk); ?>" class="btn btn-sm btn-light">
                            <i class="fas fa-arrow-left"></i> Daftar Evaluasi
                        </a>
                    </div>
                    <?php if ($h) : ?>
                        <div>
                            <span class="badge badge-<?= $status_badge[$h->status][1]; ?>"><?= $status_badge[$h->status][0]; ?></span>
                            <?php if ($kunci) : ?>
                                <span class="badge badge-dark"><i class="fas fa-lock"></i> Periode dikunci</span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5 class="mb-0">EVALUASI KINERJA <?= strtoupper(html_escape($upk->nama_bagian)); ?></h5>
                    <div><?= $nama_bulan[$bulan]; ?> <?= $tahun; ?></div>
                </div>

                <?php if ($pesan_target) : ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i> <?= html_escape($pesan_target); ?>
                    </div>
                <?php elseif (!$h) : ?>
                    <div class="alert alert-info">Evaluasi belum tersedia.</div>
                <?php else : ?>
                    <?php if ($h->status === 'APPROVED') : ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i> Evaluasi sudah disetujui dan dikunci. Perubahan tidak dapat dilakukan.
                        </div>
                    <?php elseif ($h->status === 'SUBMITTED') : ?>
                        <div class="alert alert-info">
                            <i class="fas fa-hourglass-half"></i> Evaluasi sedang menunggu review dan persetujuan.
                        </div>
                    <?php elseif (!$dapat_ubah) : ?>
                        <div class="alert alert-warning">
                            <i class="fas fa-lock"></i> Periode ini dikunci sehingga evaluasi tidak dapat diubah.
                        </div>
                    <?php endif; ?>

                    <?php if ($h->status === 'REVISION' && $h->catatan_review) : ?>
                        <div class="alert alert-warning">
                            <strong>Catatan revisi dari <?= html_escape($h->user_review ?: 'reviewer'); ?>:</strong><br><?= nl2br(html_escape($h->catatan_review)); ?>
                            <div class="small mt-1">Periksa juga keterangan koreksi pada indikator yang ditandai di bawah, perbaiki nilainya, lalu submit ulang.</div>
                        </div>
                    <?php endif; ?>

                    <?php if ($dapat_ubah) : ?>
                        <form method="post" action="<?= base_url('monev/evaluasi/simpan'); ?>" id="form-evaluasi">
                            <input type="hidden" name="id_evaluasi" value="<?= (int) $h->id_evaluasi; ?>">
                    <?php endif; ?>

                    <?php if ($dapat_ubah) : ?>
                        <div class="alert alert-light border py-2 px-3 small">
                            Klik tombol <strong>Analisis</strong> pada baris indikator untuk menuliskan penyebab nilai naik/turun atau tercapai/tidak, beserta permasalahannya. Tindak lanjut diisi reviewer/SPI saat review. Analisis wajib diisi saat submit untuk indikator yang tidak tercapai. Bila menu Master mengatur <strong>Wajib analisis = semua indikator</strong>, semua indikator wajib diberi analisis.
                        </div>
                    <?php endif; ?>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle">
                            <thead>
                                <tr class="text-center">
                                    <th style="min-width:160px;">Indikator</th>
                                    <th>Target RKAP</th>
                                    <th style="min-width:120px;">Realisasi</th>
                                    <th>Capaian</th>
                                    <th>Status</th>
                                    <th>Analisis &amp; Permasalahan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($evaluasi['detail'] as $i => $d) : ?>
                                    <tr>
                                        <td>
                                            <?= html_escape($d->nama); ?><br>
                                            <small class="text-muted"><?= html_escape($d->satuan); ?> &middot; bobot <?= (float) $d->bobot; ?>%</small>
                                        </td>
                                        <td class="text-right"><?= $fmt($d->target, $d->satuan); ?></td>
                                        <td>
                                            <?php if ($dapat_ubah) : ?>
                                                <input type="text" inputmode="decimal" class="form-control form-control-sm text-right"
                                                    name="nilai[<?= (int) $d->id_indikator; ?>]"
                                                    value="<?= $d->realisasi === null ? '' : (float) $d->realisasi; ?>">
                                            <?php else : ?>
                                                <div class="text-right"><?= $fmt($d->realisasi, $d->satuan); ?></div>
                                            <?php endif; ?>
                                            <?php if (!empty($d->catatan_review)) : ?>
                                                <div class="small text-danger mt-1">
                                                    <strong>Koreksi reviewer:</strong> <?= nl2br(html_escape($d->catatan_review)); ?>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-right"><?= $d->capaian === null ? '-' : number_format((float) $d->capaian, 2, ',', '.') . '%'; ?></td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= $this->monev_rkap->warna_status($d->status_indikator); ?>"><?= $d->status_indikator; ?></span>
                                        </td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-primary" data-toggle="row" data-target="#detail-<?= $i; ?>">
                                                <i class="fas fa-edit"></i> Analisis
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="d-none" id="detail-<?= $i; ?>">
                                        <td colspan="6" class="bg-light">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2">
                                                        <label class="mb-0"><small>Analisis penyebab</small></label>
                                                        <?php if ($dapat_ubah) : ?>
                                                            <textarea name="analisis[<?= (int) $d->id_indikator; ?>]" class="form-control form-control-sm" rows="3" placeholder="Contoh: sambungan baru terkendala antrean pemasangan dan keterbatasan pipa distribusi."><?= html_escape($d->analisis); ?></textarea>
                                                        <?php else : ?>
                                                            <div class="small"><?= $d->analisis ? nl2br(html_escape($d->analisis)) : '-'; ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group mb-2">
                                                        <label class="mb-0"><small>Permasalahan</small></label>
                                                        <?php if ($dapat_ubah) : ?>
                                                            <textarea name="tl[<?= (int) $d->id_indikator; ?>][masalah]" class="form-control form-control-sm" rows="3" placeholder="Contoh: antrean pemasangan menumpuk, stok pipa terbatas, dan koordinasi lapangan lambat."><?= html_escape($d->masalah); ?></textarea>
                                                        <?php else : ?>
                                                            <div class="small"><?= $d->masalah ? nl2br(html_escape($d->masalah)) : '-'; ?></div>
                                                        <?php endif; ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($dapat_ubah) : ?>
                        <div class="form-group">
                            <label>Catatan UPK (opsional)</label>
                            <textarea name="catatan_upk" class="form-control" rows="2"><?= html_escape($h->catatan_upk); ?></textarea>
                        </div>
                        <div class="mt-2">
                            <button type="submit" name="aksi" value="draft" class="neumorphic-button">
                                <i class="fas fa-save"></i> Simpan Draft
                            </button>
                            <button type="submit" name="aksi" value="submit" class="neumorphic-button" onclick="return confirm('Submit evaluasi? Setelah disubmit, UPK tidak dapat mengubah sampai ada keputusan review.')">
                                <i class="fas fa-paper-plane"></i> Submit untuk Review
                            </button>
                            <small class="text-muted ml-2">Semua 11 indikator harus terisi sebelum submit.</small>
                        </div>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<script>
    document.querySelectorAll('button[data-toggle="row"]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            var row = document.querySelector(btn.getAttribute('data-target'));
            if (row) {
                row.classList.toggle('d-none');
            }
        });
    });
</script>
</div>

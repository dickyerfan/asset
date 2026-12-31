<?php

/** @var array $evaluasi ['header','detail','skor','lengkap'] */
$h = $evaluasi['header'];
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
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <a href="<?= base_url('monev/dashboard?tahun=' . $h->tahun . '&bulan=' . $h->bulan); ?>" class="btn btn-sm btn-light">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                    <div>
                        <a href="<?= base_url('monev/dashboard/pdf/' . $h->id_evaluasi); ?>" target="_blank" style="text-decoration: none;" class="neumorphic-button">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </a>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5 class="mb-0">EVALUASI KINERJA UPK <?= strtoupper(html_escape($h->nama_bagian)); ?></h5>
                    <div><?= $nama_bulan[(int) $h->bulan]; ?> <?= (int) $h->tahun; ?></div>
                    <span class="badge badge-<?= $status_badge[$h->status][1]; ?>"><?= $status_badge[$h->status][0]; ?></span>
                    <?php if ($h->versi) : ?>
                        <span class="badge badge-light">Target versi <?= (int) $h->versi; ?></span>
                    <?php endif; ?>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-<?= $kategori['warna']; ?>"><i class="fas fa-star"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Skor</span>
                                <span class="info-box-number"><?= $evaluasi['skor'] === null ? '-' : number_format($evaluasi['skor'], 2, ',', '.'); ?></span>
                                <span class="badge badge-<?= $kategori['warna']; ?>"><?= $kategori['label']; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-list-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Indikator Terisi</span>
                                <span class="info-box-number"><?= html_escape($evaluasi['lengkap']); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-box">
                            <span class="info-box-icon bg-secondary"><i class="fas fa-user"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Disubmit</span>
                                <span class="info-box-number" style="font-size:15px;">
                                    <?= $h->tgl_submit ? date('d/m/Y H:i', strtotime($h->tgl_submit)) : '-'; ?>
                                </span>
                                <small>oleh <?= html_escape($h->user_input ?: '-'); ?></small>
                            </div>
                        </div>
                    </div>
                </div>

                <?php if ($h->catatan_upk) : ?>
                    <div class="alert alert-light border">
                        <strong>Catatan UPK:</strong><br><?= nl2br(html_escape($h->catatan_upk)); ?>
                    </div>
                <?php endif; ?>

                <?php if ($h->catatan_review) : ?>
                    <div class="alert alert-<?= $h->status === 'REVISION' ? 'warning' : 'success'; ?>">
                        <strong>Catatan Reviewer (<?= html_escape($h->user_review ?: '-'); ?>):</strong><br>
                        <?= nl2br(html_escape($h->catatan_review)); ?>
                    </div>
                <?php endif; ?>

                <div class="card card-outline card-info">
                    <div class="card-header py-2"><strong>Grafik Capaian per Indikator</strong></div>
                    <div class="card-body">
                        <div style="height:360px;">
                            <canvas id="chartDetailCapaian"></canvas>
                        </div>
                        <div id="catatanCapaian" class="small text-muted mt-2"></div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered align-middle">
                        <thead>
                            <tr class="text-center">
                                <th style="min-width:150px;">Indikator</th>
                                <th>Target</th>
                                <th>Realisasi</th>
                                <th>Selisih</th>
                                <th>Capaian</th>
                                <th>Status</th>
                                <th style="min-width:160px;">Analisis Penyebab</th>
                                <th style="min-width:200px;">Permasalahan &amp; Tindak Lanjut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($evaluasi['detail'] as $d) : ?>
                                <tr>
                                    <td>
                                        <?= html_escape($d->nama); ?><br>
                                        <small class="text-muted"><?= html_escape($d->satuan); ?> &middot; bobot <?= (float) $d->bobot; ?>%</small>
                                    </td>
                                    <td class="text-right"><?= $fmt($d->target, $d->satuan); ?></td>
                                    <td class="text-right"><?= $fmt($d->realisasi, $d->satuan); ?></td>
                                    <td class="text-right"><?= $fmt($d->selisih, $d->satuan); ?></td>
                                    <td class="text-right"><?= $d->capaian === null ? 'N/A' : number_format((float) $d->capaian, 2, ',', '.') . '%'; ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= $this->monev_rkap->warna_status($d->status_indikator); ?>"><?= $d->status_indikator; ?></span>
                                    </td>
                                    <td><small><?= $d->analisis ? nl2br(html_escape($d->analisis)) : '<span class="text-muted">-</span>'; ?></small></td>
                                    <td>
                                        <small>
                                            <?php if (!empty($d->masalah)) : ?>
                                                <strong>Permasalahan:</strong> <?= nl2br(html_escape($d->masalah)); ?><br>
                                            <?php endif; ?>
                                            <?php if (!empty($d->tindakan)) : ?>
                                                <strong>Tindak lanjut:</strong> <?= nl2br(html_escape($d->tindakan)); ?>
                                            <?php endif; ?>
                                            <?php if (empty($d->masalah) && empty($d->tindakan)) : ?>
                                                <span class="text-muted">-</span>
                                            <?php endif; ?>
                                            <?php if (!empty($d->catatan_review)) : ?>
                                                <div class="mt-1 text-danger">
                                                    <strong>Catatan reviewer:</strong><br><?= nl2br(html_escape($d->catatan_review)); ?>
                                                </div>
                                            <?php endif; ?>
                                        </small>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <?php
                $baris_tl = array_filter($evaluasi['detail'], function ($d) {
                    return $d->status_indikator !== 'Tercapai' || !empty($d->tindakan);
                });
                ?>
                <?php if ($boleh_review && $h->status !== 'DRAFT' && $baris_tl) : ?>
                    <hr>
                    <h6>Tindak Lanjut <small class="text-muted">(diisi reviewer/SPI)</small></h6>
                    <p class="small text-muted mb-2">UPK mengisi analisis penyebab dan permasalahan. Reviewer/SPI cukup menuliskan tindak lanjut yang akan dilakukan.</p>
                    <form method="post" action="<?= base_url('monev/review/tindak_lanjut'); ?>">
                        <input type="hidden" name="id_evaluasi" value="<?= (int) $h->id_evaluasi; ?>">
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead>
                                    <tr class="text-center">
                                        <th style="min-width:180px;">Indikator</th>
                                        <th>Tindak lanjut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($baris_tl as $d) : ?>
                                        <tr>
                                            <td>
                                                <?= html_escape($d->nama); ?><br>
                                                <small class="text-muted"><?= html_escape($d->status_indikator); ?></small>
                                            </td>
                                            <td>
                                                <textarea name="tl[<?= (int) $d->id_indikator; ?>][tindakan]" class="form-control form-control-sm" rows="3" placeholder="Tuliskan tindak lanjut yang akan dilakukan..."><?= html_escape($d->tindakan); ?></textarea>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <button type="submit" class="neumorphic-button">
                            <i class="fas fa-save"></i> Simpan Tindak Lanjut
                        </button>
                    </form>
                <?php endif; ?>

                <?php if ($boleh_review && $h->status === 'SUBMITTED') : ?>
                    <hr>
                    <h6>Keputusan Review</h6>
                    <form method="post" action="<?= base_url('monev/review/aksi'); ?>" id="form-review">
                        <input type="hidden" name="id_evaluasi" value="<?= (int) $h->id_evaluasi; ?>">
                        <p class="small text-muted mb-2">
                            Tuliskan keterangan pada indikator yang angkanya salah, lalu klik
                            <strong>Kembalikan untuk Revisi</strong> agar UPK memperbaiki. Jika semua sudah benar, klik <strong>Setujui</strong>.
                        </p>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead>
                                    <tr class="text-center">
                                        <th style="min-width:150px;">Indikator</th>
                                        <th>Target</th>
                                        <th>Realisasi</th>
                                        <th>Capaian</th>
                                        <th style="min-width:220px;">Keterangan / koreksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($evaluasi['detail'] as $d) : ?>
                                        <tr>
                                            <td>
                                                <?= html_escape($d->nama); ?><br>
                                                <small class="text-muted"><?= html_escape($d->satuan); ?></small>
                                            </td>
                                            <td class="text-right"><?= $fmt($d->target, $d->satuan); ?></td>
                                            <td class="text-right"><?= $fmt($d->realisasi, $d->satuan); ?></td>
                                            <td class="text-right"><?= $d->capaian === null ? 'N/A' : number_format((float) $d->capaian, 2, ',', '.') . '%'; ?></td>
                                            <td>
                                                <textarea name="catatan_detail[<?= (int) $d->id_indikator; ?>]" class="form-control form-control-sm" rows="2" placeholder="Contoh: realisasi Pendapatan seharusnya 35.957.500 (dalam Rp), bukan 36.000.000."><?= html_escape($d->catatan_review); ?></textarea>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="form-group">
                            <label>Catatan review keseluruhan (wajib untuk revisi)</label>
                            <textarea name="catatan" class="form-control" rows="3"></textarea>
                        </div>
                        <button type="submit" name="keputusan" value="APPROVE" class="neumorphic-button" onclick="return confirm('Setujui dan kunci evaluasi ini? Setelah disetujui UPK tidak dapat mengubah data.')">
                            <i class="fas fa-check"></i> Setujui
                        </button>
                        <button type="submit" name="keputusan" value="REVISI" class="neumorphic-button">
                            <i class="fas fa-undo"></i> Kembalikan untuk Revisi
                        </button>
                    </form>
                <?php endif; ?>

                <?php if (!empty($riwayat)) : ?>
                    <hr>
                    <h6>Riwayat Review</h6>
                    <ul class="list-group">
                        <?php foreach ($riwayat as $r) : ?>
                            <li class="list-group-item">
                                <span class="badge badge-<?= $r->keputusan === 'APPROVE' ? 'success' : 'warning'; ?>">
                                    <?= $r->keputusan === 'APPROVE' ? 'Disetujui' : 'Revisi'; ?>
                                </span>
                                <strong><?= html_escape($r->user_review); ?></strong>
                                <small class="text-muted"><?= date('d/m/Y H:i', strtotime($r->created_at)); ?></small>
                                <div><?= nl2br(html_escape($r->catatan)); ?></div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var labels = <?= json_encode(array_map(function ($d) {
                            return $d->nama;
                        }, $evaluasi['detail'])); ?>;
        var data = <?= json_encode(array_map(function ($d) {
                        return $d->capaian === null ? null : (float) $d->capaian;
                    }, $evaluasi['detail'])); ?>;
        var colors = <?= json_encode(array_map(function ($d) {
                            if ($d->capaian === null) return '#ced4da';
                            $c = (float) $d->capaian;
                            return $c >= 100 ? '#28a745' : ($c >= 90 ? '#ffc107' : '#dc3545');
                        }, $evaluasi['detail'])); ?>;

        // Batasi panjang batang agar sumbu tetap terbaca ketika ada nilai ekstrem
        // (mis. satuan target dan realisasi tidak sama). Nilai asli tampil di tooltip.
        var batasCapaian = 110;
        var dataBatang = data.map(function (v) {
            return v === null ? null : Math.min(v, batasCapaian);
        });

        new Chart(document.getElementById('chartDetailCapaian'), {
            type: 'horizontalBar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Capaian (%)',
                    data: dataBatang,
                    backgroundColor: colors
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    display: false
                },
                tooltips: {
                    callbacks: {
                        label: function(item) {
                            var asli = data[item.index];
                            if (asli === null || typeof asli === 'undefined') return 'Capaian: N/A';
                            var teks = 'Capaian: ' + asli.toLocaleString('id-ID', {
                                maximumFractionDigits: 2
                            }) + '%';
                            if (asli > batasCapaian) teks += ' (batang dipotong di ' + batasCapaian + '%)';
                            return teks;
                        }
                    }
                },
                scales: {
                    xAxes: [{
                        ticks: {
                            beginAtZero: true,
                            max: batasCapaian,
                            callback: function(v) {
                                return v + '%';
                            }
                        }
                    }],
                    yAxes: [{
                        gridLines: {
                            display: false
                        }
                    }]
                }
            }
        });

        var anomali = [];
        labels.forEach(function(label, i) {
            var v = data[i];
            if (v !== null && typeof v !== 'undefined' && v > 200) {
                anomali.push(label + ' (' + v.toLocaleString('id-ID', {
                    maximumFractionDigits: 2
                }) + '%)');
            }
        });
        if (anomali.length) {
            document.getElementById('catatanCapaian').innerHTML =
                '<i class="fas fa-exclamation-triangle text-warning"></i> Capaian sangat tinggi pada: ' +
                anomali.join(', ') + '. Periksa kesesuaian satuan target dan realisasi.';
        }
    });
</script>
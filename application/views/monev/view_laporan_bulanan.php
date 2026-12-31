<?php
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
$status_badge = [
    'DRAFT'     => ['Draft', 'secondary'],
    'SUBMITTED' => ['Menunggu Review', 'info'],
    'REVISION'  => ['Revisi', 'warning'],
    'APPROVED'  => ['Disetujui', 'success'],
];
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <form method="get" action="<?= base_url('monev/laporan/bulanan'); ?>" class="form-inline">
                        <?php if ($semua_unit) : ?>
                            <div class="form-group mr-2">
                                <label>UPK</label>
                                <select name="id_upk" class="form-control ml-1">
                                    <option value="">-- pilih UPK --</option>
                                    <?php foreach ($upk_list as $u) : ?>
                                        <option value="<?= (int) $u->id_bagian; ?>" <?= (int) $id_upk === (int) $u->id_bagian ? 'selected' : ''; ?>>
                                            <?= html_escape($u->nama_bagian); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="form-group mr-2">
                            <label>Bulan</label>
                            <select name="bulan" class="form-control ml-1">
                                <?php foreach ($nama_bulan as $no => $label) : ?>
                                    <option value="<?= $no; ?>" <?= (int) $bulan === (int) $no ? 'selected' : ''; ?>><?= $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mr-2">
                            <label>Tahun</label>
                            <input type="number" name="tahun" value="<?= (int) $tahun; ?>" class="form-control ml-1" style="width:110px;">
                        </div>
                        <button type="submit" class="neumorphic-button">Tampilkan</button>
                    </form>
                    <div class="mt-2 mt-md-0">
                        <?php if ($upk && $evaluasi) : ?>
                            <a href="<?= base_url('monev/laporan/bulanan_pdf?tahun=' . $tahun . '&bulan=' . $bulan . '&id_upk=' . $id_upk); ?>" target="_blank" style="text-decoration: none;" class="neumorphic-button">
                                <i class="fas fa-file-pdf"></i> Cetak PDF
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <?php if (!$upk) : ?>
                    <div class="alert alert-info">Pilih UPK untuk menampilkan laporan bulanan.</div>
                <?php elseif (!$evaluasi) : ?>
                    <div class="alert alert-warning">Belum ada evaluasi untuk <?= html_escape($upk->nama_bagian); ?> pada <?= $nama_bulan[$bulan]; ?> <?= $tahun; ?>.</div>
                <?php else : ?>
                    <?php $h = $evaluasi['header']; ?>
                    <div class="text-center mb-3">
                        <h5 class="mb-0">LAPORAN EVALUASI KINERJA UPK</h5>
                        <div><strong><?= strtoupper(html_escape($upk->nama_bagian)); ?></strong> &middot; <?= $nama_bulan[$bulan]; ?> <?= $tahun; ?></div>
                        <span class="badge badge-<?= $status_badge[$h->status][1]; ?>"><?= $status_badge[$h->status][0]; ?></span>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-4">
                            <div class="info-box">
                                <span class="info-box-icon bg-<?= $kategori['warna']; ?>"><i class="fas fa-star"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Skor Kinerja</span>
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
                                <span class="info-box-icon bg-secondary"><i class="fas fa-calendar"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Disubmit</span>
                                    <span class="info-box-number" style="font-size:15px;"><?= $h->tgl_submit ? date('d/m/Y H:i', strtotime($h->tgl_submit)) : '-'; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card card-outline card-info">
                        <div class="card-header py-2"><strong>Grafik Capaian per Indikator</strong></div>
                        <div class="card-body">
                            <div style="height:360px;">
                                <canvas id="chartLaporanCapaian"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>Indikator</th>
                                    <th>Target</th>
                                    <th>Realisasi</th>
                                    <th>Selisih</th>
                                    <th>Capaian</th>
                                    <th>Status</th>
                                    <th>Analisis Penyebab</th>
                                    <th>Permasalahan</th>
                                    <th>Tindak Lanjut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($evaluasi['detail'] as $d) : ?>
                                    <tr>
                                        <td><?= html_escape($d->nama); ?><br><small class="text-muted"><?= html_escape($d->satuan); ?> - bobot <?= (float) $d->bobot; ?>%</small></td>
                                        <td class="text-right"><?= $fmt($d->target, $d->satuan); ?></td>
                                        <td class="text-right"><?= $fmt($d->realisasi, $d->satuan); ?></td>
                                        <td class="text-right"><?= $fmt($d->selisih, $d->satuan); ?></td>
                                        <td class="text-right"><?= $d->capaian === null ? 'N/A' : number_format((float) $d->capaian, 2, ',', '.') . '%'; ?></td>
                                        <td class="text-center"><span class="badge badge-<?= $this->monev_rkap->warna_status($d->status_indikator); ?>"><?= $d->status_indikator; ?></span></td>
                                        <td><small><?= $d->analisis ? nl2br(html_escape($d->analisis)) : '-'; ?></small></td>
                                        <td><small><?= $d->masalah ? nl2br(html_escape($d->masalah)) : '-'; ?></small></td>
                                        <td><small><?= $d->tindakan ? nl2br(html_escape($d->tindakan)) : '-'; ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($h->catatan_upk) : ?>
                        <div class="alert alert-light border">
                            <strong>Catatan UPK:</strong><br><?= nl2br(html_escape($h->catatan_upk)); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($h->catatan_review) : ?>
                        <div class="alert alert-light border">
                            <strong>Catatan reviewer:</strong><br><?= nl2br(html_escape($h->catatan_review)); ?>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($riwayat)) : ?>
                        <h6>Riwayat Review</h6>
                        <ul class="list-group">
                            <?php foreach ($riwayat as $r) : ?>
                                <li class="list-group-item">
                                    <span class="badge badge-<?= $r->keputusan === 'APPROVE' ? 'success' : 'warning'; ?>"><?= $r->keputusan; ?></span>
                                    <?= html_escape($r->user_review); ?> &middot;
                                    <small><?= date('d/m/Y H:i', strtotime($r->created_at)); ?></small>
                                    <div><small><?= nl2br(html_escape($r->catatan)); ?></small></div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>

<?php if ($evaluasi) : ?>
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

            new Chart(document.getElementById('chartLaporanCapaian'), {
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
        });
    </script>
<?php endif; ?>
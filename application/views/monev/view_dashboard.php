<?php

/**
 * Dashboard Monitoring & Evaluasi RKAP.
 * $role, $semua_unit, $tahun, $bulan, $nama_bulan, $versi, $tren
 * Administrator/Publik: $rekap, $ranking, $ringkasan, $jumlah_upk, $tl_belum, $upk_target
 * UPK: $evaluasi, $kategori, $pesan_target, $upk, $id_upk
 */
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
                    <form method="get" action="<?= base_url('monev/dashboard'); ?>" class="form-inline">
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
                        <button class="neumorphic-button" type="submit">Tampilkan</button>
                    </form>
                    <div class="mt-2 mt-md-0">
                        <?php if (in_array($role, ['Administrator', 'UPK'], true)) : ?>
                            <a href="<?= base_url('monev/target?tahun=' . $tahun); ?>" style="text-decoration:none ;" class="neumorphic-button">
                                <i class="fas fa-bullseye"></i> Target RKAP
                            </a>
                        <?php endif; ?>
                        <?php if (in_array($role, ['Administrator', 'Publik'], true)) : ?>
                            <a href="<?= base_url('monev/review?tahun=' . $tahun . '&bulan=' . $bulan); ?>" style="text-decoration:none ;" class="neumorphic-button">
                                <i class="fas fa-clipboard-check"></i> Review &amp; Persetujuan
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5 class="mb-0">MONITORING &amp; EVALUASI UPK</h5>
                    <div class="text-muted"><?= $nama_bulan[$bulan]; ?> <?= $tahun; ?></div>
                    <!-- <small class="text-muted">
                        <?php if ($versi) : ?>
                            Target RKAP versi <?= (int) $versi->versi; ?> (diimpor <?= date('d/m/Y H:i', strtotime($versi->created_at)); ?>)
                        <?php else : ?>
                            Belum ada target RKAP yang diimpor untuk tahun <?= $tahun; ?>.
                        <?php endif; ?>
                    </small> -->
                </div>

                <?php if (!$versi) : ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle"></i>
                        Target RKAP tahun <?= $tahun; ?> belum tersedia. UPK dapat mengisi target RKAP melalui menu <a href="<?= base_url('monev/target?tahun=' . $tahun); ?>">Target RKAP</a> sebelum mengisi evaluasi.
                    </div>
                <?php endif; ?>

                <?php if ($semua_unit) : ?>
                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-primary"><i class="fas fa-building"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">UPK Aktif</span>
                                    <span class="info-box-number"><?= (int) $jumlah_upk; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-secondary"><i class="fas fa-pen"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Draft / Revisi</span>
                                    <span class="info-box-number"><?= (int) $rekap['DRAFT'] + (int) $rekap['REVISION']; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-info"><i class="fas fa-hourglass-half"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Menunggu Review</span>
                                    <span class="info-box-number"><?= (int) $rekap['SUBMITTED']; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Disetujui</span>
                                    <span class="info-box-number"><?= (int) $rekap['APPROVED']; ?> / <?= (int) $jumlah_upk; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-danger"><i class="fas fa-list"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Belum Mulai</span>
                                    <span class="info-box-number"><?= (int) $rekap['BELUM']; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3 col-sm-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-warning"><i class="fas fa-tasks"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Tindak Lanjut Belum Diisi</span>
                                    <span class="info-box-number"><?= (int) $tl_belum; ?></span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <span class="info-box-icon bg-success"><i class="fas fa-money-bill-wave"></i></span>
                                <div class="info-box-content">
                                    <span class="info-box-text">Pendapatan (target / realisasi)</span>
                                    <span class="info-box-number" style="font-size:16px;">
                                        <?= $fmt(isset($ringkasan['PENDAPATAN']) ? $ringkasan['PENDAPATAN']['target'] : null, 'Rp'); ?>
                                        <span class="text-muted">/</span>
                                        <?= $fmt(isset($ringkasan['PENDAPATAN']) ? $ringkasan['PENDAPATAN']['realisasi'] : null, 'Rp'); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-lg-7">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Peringkat Kinerja UPK (status Submitted/Approved)</h6>
                                </div>
                                <div class="card-body table-responsive">
                                    <div style="height:260px; min-width:460px; margin-bottom:12px;">
                                        <canvas id="chartRanking"></canvas>
                                    </div>
                                    <table class="table table-sm table-bordered" id="contoh2">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Rank</th>
                                                <th>UPK</th>
                                                <th>Skor</th>
                                                <th>Kategori</th>
                                                <th>Terisi</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (empty($ranking)) : ?>
                                                <tr>
                                                    <td colspan="6" class="text-center text-muted">Belum ada evaluasi yang disubmit pada periode ini.</td>
                                                </tr>
                                            <?php endif; ?>
                                            <?php foreach ($ranking as $row) : ?>
                                                <tr>
                                                    <td class="text-center"><?= $row['rank'] ?: '-'; ?></td>
                                                    <td>
                                                        <a href="<?= base_url('monev/dashboard/detail/' . $row['evaluasi']->id_evaluasi); ?>" style="text-decoration: none;">
                                                            <?= html_escape($row['evaluasi']->nama_bagian); ?>
                                                        </a>
                                                    </td>
                                                    <td class="text-right"><?= $row['skor'] === null ? '-' : number_format($row['skor'], 2, ',', '.'); ?></td>
                                                    <td class="text-center"><span class="badge badge-<?= $row['kategori']['warna']; ?>"><?= $row['kategori']['label']; ?></span></td>
                                                    <td class="text-center"><?= (int) $row['terisi']; ?>/<?= (int) $row['total']; ?></td>
                                                    <td class="text-center">
                                                        <span class="badge badge-<?= $status_badge[$row['evaluasi']->status][1]; ?>">
                                                            <?= $status_badge[$row['evaluasi']->status][0]; ?>
                                                        </span>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-5">
                            <div class="card">
                                <div class="card-header">
                                    <h6 class="mb-0">Tren Rata-rata Skor <?= $tahun; ?></h6>
                                </div>
                                <div class="card-body table-responsive">
                                    <div style="height:220px; min-width:320px; margin-bottom:12px;">
                                        <canvas id="chartTren"></canvas>
                                    </div>
                                    <table class="table table-sm table-bordered">
                                        <thead>
                                            <tr class="text-center">
                                                <th>Bulan</th>
                                                <th>Rata-rata Skor</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($tren as $no => $nilai) : ?>
                                                <tr>
                                                    <td><?= $nama_bulan[$no]; ?></td>
                                                    <td class="text-right"><?= $nilai === null ? '-' : number_format($nilai, 2, ',', '.'); ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php else : ?>
                    <?php if ($pesan_target) : ?>
                        <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> <?= html_escape($pesan_target); ?></div>
                    <?php endif; ?>

                    <?php if ($evaluasi) : ?>
                        <?php $h = $evaluasi['header']; ?>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="info-box">
                                    <span class="info-box-icon bg-<?= $status_badge[$h->status][1]; ?>"><i class="fas fa-clipboard"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Status Evaluasi</span>
                                        <span class="info-box-number" style="font-size:18px;"><?= $status_badge[$h->status][0]; ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box">
                                    <span class="info-box-icon bg-<?= $kategori['warna']; ?>"><i class="fas fa-star"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Skor Kinerja</span>
                                        <span class="info-box-number"><?= $evaluasi['skor'] === null ? '-' : number_format($evaluasi['skor'], 2, ',', '.'); ?></span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="info-box">
                                    <span class="info-box-icon bg-warning"><i class="fas fa-tasks"></i></span>
                                    <div class="info-box-content">
                                        <span class="info-box-text">Tindak Lanjut Belum Diisi</span>
                                        <span class="info-box-number"><?= (int) $tl_belum; ?></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php if ($h->status === 'REVISION' && $h->catatan_review) : ?>
                            <div class="alert alert-warning">
                                <strong>Catatan revisi dari reviewer:</strong><br>
                                <?= nl2br(html_escape($h->catatan_review)); ?>
                            </div>
                        <?php endif; ?>

                        <div class="card card-outline card-info mt-2">
                            <div class="card-header py-2"><strong>Grafik Capaian per Indikator</strong></div>
                            <div class="card-body">
                                <div style="height:340px;">
                                    <canvas id="chartCapaianUpk"></canvas>
                                </div>
                                <div id="catatanCapaianUpk" class="small text-muted mt-2"></div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>Indikator</th>
                                        <th>Target</th>
                                        <th>Realisasi</th>
                                        <th>Capaian</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($evaluasi['detail'] as $d) : ?>
                                        <tr>
                                            <td><?= html_escape($d->nama); ?> <small class="text-muted">(<?= html_escape($d->satuan); ?>)</small></td>
                                            <td class="text-right"><?= $fmt($d->target, $d->satuan); ?></td>
                                            <td class="text-right"><?= $fmt($d->realisasi, $d->satuan); ?></td>
                                            <td class="text-right"><?= $d->capaian === null ? 'N/A' : number_format((float) $d->capaian, 2, ',', '.') . '%'; ?></td>
                                            <td class="text-center">
                                                <span class="badge badge-<?= $this->monev_rkap->warna_status($d->status_indikator); ?>"><?= $d->status_indikator; ?></span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-2">
                            <?php if (in_array($h->status, ['DRAFT', 'REVISION'], true) && $boleh_input) : ?>
                                <a href="<?= base_url('monev/evaluasi/input?tahun=' . $tahun . '&bulan=' . $bulan . '&id_upk=' . $id_upk); ?>" class="neumorphic-button">
                                    <i class="fas fa-edit"></i> Lanjutkan Input
                                </a>
                            <?php else : ?>
                                <a href="<?= base_url('monev/dashboard/detail/' . $h->id_evaluasi); ?>" style="text-decoration: none;" class="neumorphic-button">
                                    <i class="fas fa-eye"></i> Lihat Detail Evaluasi
                                </a>
                            <?php endif; ?>
                            <a href="<?= base_url('monev/laporan/bulanan?tahun=' . $tahun . '&bulan=' . $bulan . '&id_upk=' . $id_upk); ?>" style="text-decoration: none;" class="neumorphic-button">
                                <i class="fas fa-print"></i> Laporan Bulanan
                            </a>
                        </div>
                    <?php else : ?>
                        <div class="alert alert-info mb-2">
                            Belum ada evaluasi untuk periode ini. Input realisasi UPK hanya dibuka untuk bulan sebelumnya
                            (<strong><?= $nama_bulan[$periode_input['bulan']]; ?> <?= $periode_input['tahun']; ?></strong>).
                        </div>
                        <?php if ($boleh_input && $versi) : ?>
                            <a href="<?= base_url('monev/evaluasi/input?tahun=' . $tahun . '&bulan=' . $bulan . '&id_upk=' . (int) $id_upk); ?>" class="neumorphic-button">
                                <i class="fas fa-edit"></i> Mulai Input Evaluasi
                            </a>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>

<?php if ($semua_unit) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var rankingLabels = <?= json_encode(array_map(function ($r) {
                                    return $r['evaluasi']->nama_bagian;
                                }, $ranking)); ?>;
            var rankingData = <?= json_encode(array_map(function ($r) {
                                    return $r['skor'];
                                }, $ranking)); ?>;
            var rankingColors = <?= json_encode(array_map(function ($r) {
                                    return $r['skor'] === null ? '#ced4da' : ($r['kategori']['warna'] === 'success' ? '#28a745' : ($r['kategori']['warna'] === 'warning' ? '#ffc107' : '#dc3545'));
                                }, $ranking)); ?>;

            if (rankingLabels.length) {
                new Chart(document.getElementById('chartRanking'), {
                    type: 'horizontalBar',
                    data: {
                        labels: rankingLabels,
                        datasets: [{
                            label: 'Skor kinerja',
                            data: rankingData,
                            backgroundColor: rankingColors
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            display: false
                        },
                        scales: {
                            xAxes: [{
                                ticks: {
                                    beginAtZero: true,
                                    suggestedMax: 110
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
            }

            new Chart(document.getElementById('chartTren'), {
                type: 'line',
                data: {
                    labels: <?= json_encode(array_values($nama_bulan)); ?>,
                    datasets: [{
                        label: 'Rata-rata skor',
                        data: <?= json_encode(array_values($tren)); ?>,
                        borderColor: '#3c8dbc',
                        backgroundColor: 'rgba(60,141,188,.15)',
                        fill: false,
                        spanGaps: true,
                        pointBackgroundColor: '#3c8dbc'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    legend: {
                        display: false
                    },
                    scales: {
                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                suggestedMax: 110
                            }
                        }],
                        xAxes: [{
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

<?php if (!$semua_unit && !empty($evaluasi)) : ?>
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

            new Chart(document.getElementById('chartCapaianUpk'), {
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
                document.getElementById('catatanCapaianUpk').innerHTML =
                    '<i class="fas fa-exclamation-triangle text-warning"></i> Capaian sangat tinggi pada: ' +
                    anomali.join(', ') + '. Periksa kesesuaian satuan target dan realisasi.';
            }
        });
    </script>
<?php endif; ?>
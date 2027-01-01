<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php
/* Menu Perkembangan UPK - State Awal */
$rupiah = function ($v) {
    return $v === null ? '-' : 'Rp ' . number_format((float) $v, 0, ',', '.');
};
$angka = function ($v, $d = 0) {
    return $v === null ? '-' : number_format((float) $v, $d, ',', '.');
};
$nama_bulan = [1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'];
?>

<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <?php if (!empty($konsolidasi)) : ?>
            <!-- Nilai konsolidasi seluruh UPK per tahun -->
            <div class="card card-outline card-success shadow">
                <div class="card-header py-2">
                    <h6 class="mb-0"><i class="fas fa-chart-bar mr-1"></i> Nilai Konsolidasi Seluruh UPK per Tahun</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-striped mb-3">
                            <thead class="thead-light">
                                <tr>
                                    <th>Tahun</th>
                                    <th class="text-right">Total Pendapatan</th>
                                    <th class="text-right">Total Pemakaian Air</th>
                                    <th class="text-right">Total Pelanggan</th>
                                    <th class="text-right">Pelanggan (rata-rata)</th>
                                    <th class="text-right">Pola Konsolidasi</th>
                                    <th class="text-right">Bulan / UPK</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_keys($konsolidasi) as $t) : ?>
                                    <?php $k = isset($konsolidasi[$t]) ? $konsolidasi[$t] : null; ?>
                                    <?php $ada = $k && $k['bulan'] > 0; ?>
                                    <tr>
                                        <td>
                                            <strong><?= (int) $t; ?></strong>
                                            <?php if ($ada && $k['bulan'] < 12) : ?>
                                                <span class="badge badge-warning ml-1" title="Data belum lengkap 12 bulan"><?= (int) $k['bulan']; ?>/12 bulan</span>
                                            <?php endif; ?>

                                        </td>
                                        <td class="text-right"><?= $ada ? $rupiah($k['pendapatan']) : '-'; ?></td>
                                        <td class="text-right"><?= $ada ? $angka($k['pemakaian']) . ' m&sup3;' : '-'; ?></td>
                                        <td class="text-right"><?= $ada ? $angka($k['pelanggan_total']) : '-'; ?></td>
                                        <td class="text-right"><?= $ada ? $angka($k['pelanggan']) : '-'; ?></td>
                                        <td class="text-right"><?= $ada ? $angka($k['pola'], 2) : '-'; ?></td>
                                        <td class="text-right"><?= $ada ? (int) $k['bulan'] . ' / ' . (int) $k['upk'] : '0'; ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="row">
                        <?php foreach ($kons_chart as $kk => $kc) : ?>
                            <div class="col-lg-6 mb-3">
                                <div class="card card-outline card-secondary h-100 mb-0">
                                    <div class="card-header py-2">
                                        <h6 class="mb-0"><?= $kk === 'pelanggan' ? 'Pelanggan rata2 pertahun' : html_escape($kc['label']) . ' per Tahun'; ?></h6>
                                    </div>
                                    <div class="card-body py-2">
                                        <div style="position:relative;height:230px;">
                                            <canvas id="chart_kons_<?= $kk; ?>"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <p class="text-muted small mb-0">
                        <i class="fas fa-info-circle mr-1"></i>
                        Total seluruh UPK; bulan yang belum lengkap membuat nilai tahun tersebut lebih kecil.
                        Pola konsolidasi = total pemakaian dibagi total pelanggan.
                    </p>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($tampilkan_konsolidasi_bulanan) : ?>
            <div class="card card-outline card-info shadow">
                <div class="card-header py-2">
                    <h6 class="mb-0">
                        <i class="fas fa-chart-line mr-1"></i>
                        <?php if ($id_upk > 0 && $upk) : ?>
                            Konsolidasi Bulanan UPK <?= html_escape($upk->nama_bagian); ?>
                        <?php else : ?>
                            Konsolidasi Bulanan Seluruh UPK
                        <?php endif; ?>
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted small">
                        <?php if ($id_upk > 0 && $upk) : ?>
                            Data bulanan hanya memakai UPK yang dipilih.
                        <?php else : ?>
                            Nilai per bulan dijumlahkan dari seluruh UPK.
                        <?php endif; ?>
                        Pola konsolidasi dihitung dari total pemakaian dibagi total pelanggan.
                        Setiap garis pada grafik mewakili satu tahun.
                    </p>
                    <div class="row">
                        <?php foreach ([
                            'pelanggan' => 'Total Pelanggan',
                            'pendapatan' => 'Total Pendapatan',
                            'pemakaian' => 'Total Pemakaian Air',
                            'pola' => 'Pola Konsolidasi',
                        ] as $metric => $label) : ?>
                            <div class="col-lg-6 mb-3">
                                <div class="card card-outline card-secondary h-100 mb-0">
                                    <div class="card-header py-2">
                                        <h6 class="mb-0"><?= html_escape($label); ?> per Bulan</h6>
                                    </div>
                                    <div class="card-body py-2">
                                        <div style="position:relative;height:250px;">
                                            <canvas id="chart_kons_bulanan_<?= $metric; ?>"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <h6 class="mt-2 mb-2"><i class="fas fa-table mr-1"></i> Data Konsolidasi per Bulan</h6>
                    <?php $tahun_terbaru = (int) max($tahun_konsolidasi); ?>
                    <?php foreach (array_reverse($tahun_konsolidasi) as $tahun) : ?>
                        <?php $buka = (int) $tahun === $tahun_terbaru; ?>
                        <?php $bulan_terdata = isset($konsolidasi_bulanan[$tahun]) ? count($konsolidasi_bulanan[$tahun]) : 0; ?>
                        <div class="card card-outline card-secondary mb-2">
                            <div class="card-header py-2" id="headingKonsolidasi<?= (int) $tahun; ?>">
                                <h6 class="mb-0">
                                    <button class="btn btn-link btn-block text-left p-0 font-weight-bold text-dark" type="button" data-toggle="collapse" data-target="#panelKonsolidasi<?= (int) $tahun; ?>" aria-expanded="<?= $buka ? 'true' : 'false'; ?>" aria-controls="panelKonsolidasi<?= (int) $tahun; ?>">
                                        Tahun <?= (int) $tahun; ?>
                                        <span class="badge badge-secondary ml-1"><?= (int) $bulan_terdata; ?> bulan terdata</span>
                                        <i class="fas fa-chevron-down float-right mt-1"></i>
                                    </button>
                                </h6>
                            </div>
                            <div id="panelKonsolidasi<?= (int) $tahun; ?>" class="collapse <?= $buka ? 'show' : ''; ?>" aria-labelledby="headingKonsolidasi<?= (int) $tahun; ?>">
                                <div class="card-body p-2">
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered table-striped mb-0">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Bulan</th>
                                                    <th class="text-right">Total Pelanggan</th>
                                                    <th class="text-right">Total Pendapatan</th>
                                                    <th class="text-right">Total Pemakaian Air</th>
                                                    <th class="text-right">Pola Konsolidasi</th>
                                                    <th class="text-right">UPK Terdata</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php for ($bulan = 1; $bulan <= 12; $bulan++) : ?>
                                                    <?php $m = isset($konsolidasi_bulanan[$tahun][$bulan]) ? $konsolidasi_bulanan[$tahun][$bulan] : null; ?>
                                                    <tr class="<?= $m ? '' : 'text-muted'; ?>">
                                                        <td><?= html_escape($nama_bulan[$bulan]); ?></td>
                                                        <td class="text-right"><?= $m ? $angka($m['pelanggan']) : '-'; ?></td>
                                                        <td class="text-right"><?= $m ? $rupiah($m['pendapatan']) : '-'; ?></td>
                                                        <td class="text-right"><?= $m ? $angka($m['pemakaian']) . ' m&sup3;' : '-'; ?></td>
                                                        <td class="text-right"><?= $m ? $angka($m['pola'], 2) : '-'; ?></td>
                                                        <td class="text-right"><?= $m ? (int) $m['upk'] : 0; ?></td>
                                                    </tr>
                                                <?php endfor; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <form method="get" action="<?= base_url('monev/perkembangan'); ?>" class="form-inline">
                    <?php if ($semua_unit) : ?>
                        <div class="form-group mr-2">
                            <label>UPK</label>
                            <select name="id_upk" class="form-control ml-1" onchange="this.form.submit()">
                                <option value="">-- pilih UPK --</option>
                                <?php foreach ($upk_list as $u) : ?>
                                    <option value="<?= (int) $u->id_bagian; ?>" <?= (int) $id_upk === (int) $u->id_bagian ? 'selected' : ''; ?>>
                                        <?= html_escape($u->nama_bagian); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php else : ?>
                        <div class="form-group mr-2">
                            <label>UPK</label>
                            <input type="text" class="form-control ml-1" value="<?= $upk ? html_escape($upk->nama_bagian) : '-' ?>" readonly style="min-width:220px;">
                        </div>
                    <?php endif; ?>
                    <div class="form-group mr-2">
                        <label>Tahun</label>
                        <select name="tahun" class="form-control ml-1" onchange="this.form.submit()">
                            <?php foreach ($tahun_list as $t) : ?>
                                <option value="<?= (int) $t; ?>" <?= (int) $t === (int) $tahun_aktif ? 'selected' : ''; ?>>
                                    <?= (int) $t; ?><?= empty($bulanan[$t]) ? ' (kosong)' : ''; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="neumorphic-button">Tampilkan</button>
                </form>
            </div>

            <div class="card-body">
                <?php if (!$upk) : ?>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle mr-1"></i> Silakan pilih UPK terlebih dahulu untuk melihat perkembangan data.
                    </div>
                <?php else : ?>
                    <?php if (empty($bulanan)) : ?>
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-exclamation-triangle mr-1"></i> Belum ada data perkembangan untuk UPK ini.
                        </div>
                    <?php else : ?>
                        <!-- Ringkasan tahun aktif (hanya bila tahun terpilih punya data) -->
                        <?php if (!empty($bulan_rows)) : ?>
                            <div class="row mb-3">
                                <div class="col-md-3 col-6">
                                    <div class="small-box bg-info">
                                        <div class="inner">
                                            <h4><?= $angka($ringkas['pelanggan']); ?></h4>
                                            <p>Rata-rata Pelanggan <?= (int) $tahun_aktif; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="small-box bg-success">
                                        <div class="inner">
                                            <h5><?= $rupiah($ringkas['pendapatan']); ?></h5>
                                            <p>Total Pendapatan <?= (int) $tahun_aktif; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="small-box bg-primary">
                                        <div class="inner">
                                            <h4><?= $angka($ringkas['pemakaian']); ?> <small>m&sup3;</small></h4>
                                            <p>Total Pemakaian Air <?= (int) $tahun_aktif; ?></p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3 col-6">
                                    <div class="small-box bg-warning">
                                        <div class="inner">
                                            <h4><?= $angka($ringkas['pola'], 2); ?></h4>
                                            <p>Rata-rata Pola Konsumsi <?= (int) $tahun_aktif; ?></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php else : ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle mr-1"></i>
                                Data tahun <strong><?= (int) $tahun_aktif; ?></strong> belum tersedia.
                                <?php if (!empty($tahun_terakhir_data)) : ?>
                                    <a href="<?= base_url('monev/perkembangan'); ?>?<?= $semua_unit && $id_upk > 0 ? 'id_upk=' . (int) $id_upk . '&' : ''; ?>tahun=<?= (int) $tahun_terakhir_data; ?>" class="font-weight-bold">
                                        Lihat tahun terakhir yang ada datanya: <?= (int) $tahun_terakhir_data; ?>
                                    </a>
                                <?php else : ?>
                                    Silakan pilih tahun lain.
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($bulan_rows)) : ?>
                            <!-- Grafik bulanan tahun aktif -->
                            <div class="row">
                                <?php foreach ($chart as $k => $c) : ?>
                                    <div class="col-lg-6 mb-4">
                                        <div class="card card-outline card-secondary h-100">
                                            <div class="card-header py-2">
                                                <h6 class="mb-0"><?= html_escape($c['label']); ?> — <?= (int) $tahun_aktif; ?></h6>
                                            </div>
                                            <div class="card-body py-2">
                                                <div style="position:relative;height:220px;">
                                                    <canvas id="chart_<?= $k; ?>"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Tabel bulanan tahun aktif -->
                            <h6 class="mt-2 mb-2">
                                <i class="fas fa-table mr-1"></i>
                                Rincian Bulanan UPK <?= html_escape($upk->nama_bagian); ?> — <?= (int) $tahun_aktif; ?>
                            </h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-bordered table-striped mb-0">
                                    <thead class="thead-light">
                                        <tr>
                                            <th style="width:140px;">Bulan</th>
                                            <th class="text-right">Pelanggan</th>
                                            <th class="text-right">Pendapatan</th>
                                            <th class="text-right">Pemakaian Air</th>
                                            <th class="text-right">Pola Konsumsi</th>
                                            <th class="text-center">Sumber</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php for ($b = 1; $b <= 12; $b++) : ?>
                                            <?php $row = isset($bulan_rows[$b]) ? $bulan_rows[$b] : null; ?>
                                            <tr class="<?= $row ? '' : 'text-muted'; ?>">
                                                <td><?= html_escape($nama_bulan[$b]); ?></td>
                                                <td class="text-right"><?= $row ? $angka($row['pelanggan']) : '-'; ?></td>
                                                <td class="text-right"><?= $row ? $rupiah($row['pendapatan']) : '-'; ?></td>
                                                <td class="text-right"><?= $row ? $angka($row['pemakaian']) . ' m&sup3;' : '-'; ?></td>
                                                <td class="text-right"><?= $row ? $angka($row['pola'], 2) : '-'; ?></td>
                                                <td class="text-center">
                                                    <?php if (!$row) : ?>
                                                        <span class="badge badge-light">-</span>
                                                    <?php elseif ($row['sumber'] === 'realisasi') : ?>
                                                        <span class="badge badge-success">Realisasi</span>
                                                    <?php else : ?>
                                                        <span class="badge badge-secondary">Historis</span>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endfor; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>

                        <!-- Ringkasan semua tahun -->
                        <h6 class="mt-4 mb-2">
                            <i class="fas fa-chart-line mr-1"></i>
                            Ringkasan per Tahun — UPK <?= html_escape($upk->nama_bagian); ?>
                        </h6>
                        <div class="row mb-3">
                            <?php foreach ([
                                'pelanggan' => 'Pelanggan (rata-rata)',
                                'pendapatan' => 'Pendapatan (total)',
                                'pemakaian' => 'Pemakaian Air (total)',
                                'pola' => 'Pola Konsumsi (rata-rata)',
                            ] as $metric => $label) : ?>
                                <div class="col-lg-6 mb-3">
                                    <div class="card card-outline card-secondary h-100 mb-0">
                                        <div class="card-header py-2">
                                            <h6 class="mb-0"><?= html_escape($label); ?> per Tahun</h6>
                                        </div>
                                        <div class="card-body py-2">
                                            <div style="position:relative;height:220px;">
                                                <canvas id="chart_tahunan_<?= $metric; ?>"></canvas>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered table-striped mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Tahun</th>
                                        <th class="text-right">Pelanggan (rata-rata)</th>
                                        <th class="text-right">Pendapatan (total)</th>
                                        <th class="text-right">Pemakaian Air (total)</th>
                                        <th class="text-right">Pola Konsumsi (rata-rata)</th>
                                        <th class="text-right">Bulan Terisi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tahun_list as $t) : ?>
                                        <?php $a = isset($tahunan[$t]) ? $tahunan[$t] : null; ?>
                                        <tr>
                                            <td><strong><?= (int) $t; ?></strong></td>
                                            <td class="text-right"><?= $a ? $angka($a['pelanggan']) : '-'; ?></td>
                                            <td class="text-right"><?= $a ? $rupiah($a['pendapatan']) : '-'; ?></td>
                                            <td class="text-right"><?= $a ? $angka($a['pemakaian']) . ' m&sup3;' : '-'; ?></td>
                                            <td class="text-right"><?= $a ? $angka($a['pola'], 2) : '-'; ?></td>
                                            <td class="text-right"><?= $a ? (int) $a['bulan'] : 0; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>
<?php if (($upk && !empty($bulanan)) || $tampilkan_konsolidasi_bulanan) : ?>
    <script>
        function monevFormatNumber(v, d) {
            if (v === null || typeof v === 'undefined') {
                return '-';
            }
            return Number(v).toLocaleString('id-ID', {
                minimumFractionDigits: d,
                maximumFractionDigits: d
            });
        }

        function monevCompactNumber(v) {
            var a = Math.abs(v);
            if (a >= 1e12) {
                return (v / 1e12).toLocaleString('id-ID', {
                    maximumFractionDigits: 1
                }) + ' T';
            }
            if (a >= 1e9) {
                return (v / 1e9).toLocaleString('id-ID', {
                    maximumFractionDigits: 1
                }) + ' M';
            }
            if (a >= 1e6) {
                return (v / 1e6).toLocaleString('id-ID', {
                    maximumFractionDigits: 1
                }) + ' jt';
            }
            if (a >= 1e3) {
                return (v / 1e3).toLocaleString('id-ID', {
                    maximumFractionDigits: 1
                }) + ' rb';
            }
            return String(v);
        }
    </script>
<?php endif; ?>

<?php if ($tampilkan_konsolidasi_bulanan) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var labels = <?= json_encode(array_values($nama_bulan)); ?>;
            var monthly = <?= json_encode($konsolidasi_bulanan); ?>;
            var years = <?= json_encode($tahun_konsolidasi); ?>;
            var colors = [
                'rgba(23,162,184,1)',
                'rgba(40,167,69,1)',
                'rgba(0,123,255,1)',
                'rgba(255,193,7,1)',
                'rgba(220,53,69,1)'
            ];
            var metrics = {
                pelanggan: {
                    label: 'Total Pelanggan',
                    decimals: 0,
                    suffix: ''
                },
                pendapatan: {
                    label: 'Total Pendapatan',
                    decimals: 0,
                    suffix: ''
                },
                pemakaian: {
                    label: 'Total Pemakaian Air',
                    decimals: 0,
                    suffix: ' m3'
                },
                pola: {
                    label: 'Pola Konsolidasi',
                    decimals: 2,
                    suffix: ''
                }
            };

            Object.keys(metrics).forEach(function(metric) {
                var el = document.getElementById('chart_kons_bulanan_' + metric);
                if (!el) {
                    return;
                }
                var config = metrics[metric];
                var datasets = years.map(function(year, index) {
                    var data = [];
                    for (var month = 1; month <= 12; month++) {
                        var row = monthly[year] && monthly[year][month];
                        data.push(row && row[metric] !== null ? row[metric] : null);
                    }
                    return {
                        label: String(year),
                        data: data,
                        borderColor: colors[index % colors.length],
                        backgroundColor: colors[index % colors.length],
                        borderWidth: 2,
                        fill: false,
                        lineTension: 0.3,
                        pointRadius: 3,
                        spanGaps: true
                    };
                });
                var values = [];
                datasets.forEach(function(dataset) {
                    dataset.data.forEach(function(value) {
                        if (value !== null && typeof value !== 'undefined' && !isNaN(value)) {
                            values.push(Number(value));
                        }
                    });
                });
                var yTicks = {
                    beginAtZero: false,
                    callback: function(value) {
                        if (config.decimals) {
                            return monevFormatNumber(value, config.decimals);
                        }
                        return Math.abs(value) >= 1e3 ?
                            monevCompactNumber(value) + config.suffix :
                            monevFormatNumber(value, 0) + config.suffix;
                    }
                };
                if (values.length) {
                    var min = Math.min.apply(null, values);
                    var max = Math.max.apply(null, values);
                    var padding = min === max ? (Math.abs(min) * 0.1 || 1) : (max - min) * 0.15;
                    yTicks.min = min - padding;
                    yTicks.max = max + padding;
                }
                new Chart(el.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: datasets
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            display: true,
                            position: 'top'
                        },
                        tooltips: {
                            callbacks: {
                                label: function(item, data) {
                                    var value = data.datasets[item.datasetIndex].data[item.index];
                                    return data.datasets[item.datasetIndex].label + ': ' +
                                        monevFormatNumber(value, config.decimals) + config.suffix;
                                }
                            }
                        },
                        scales: {
                            yAxes: [{
                                ticks: yTicks
                            }]
                        }
                    }
                });
            });
        });
    </script>
<?php endif; ?>

<?php if ($upk && !empty($bulanan)) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var labels = <?= json_encode(array_values($nama_bulan)); ?>;
            var series = <?= json_encode([
                                'pelanggan'  => $chart['pelanggan']['data'],
                                'pendapatan' => $chart['pendapatan']['data'],
                                'pemakaian'  => $chart['pemakaian']['data'],
                                'pola'       => $chart['pola']['data'],
                            ]); ?>;
            var annualLabels = <?= json_encode($tahun_chart_upk); ?>;
            var annualSeries = <?= json_encode($chart_tahunan_upk); ?>;
            var meta = <?= json_encode([
                            'pelanggan'  => ['desimal' => 0, 'suffix' => '', 'compact' => false],
                            'pendapatan' => ['desimal' => 0, 'suffix' => '', 'compact' => true],
                            'pemakaian'  => ['desimal' => 0, 'suffix' => ' m3', 'compact' => false],
                            'pola'       => ['desimal' => 2, 'suffix' => '', 'compact' => false],
                        ]); ?>;
            var colors = {
                pelanggan: ['rgba(23,162,184,0.25)', 'rgba(23,162,184,1)'],
                pendapatan: ['rgba(40,167,69,0.25)', 'rgba(40,167,69,1)'],
                pemakaian: ['rgba(0,123,255,0.25)', 'rgba(0,123,255,1)'],
                pola: ['rgba(255,193,7,0.25)', 'rgba(255,193,7,1)']
            };

            function niceRange(values) {
                var nums = values.filter(function(v) {
                    return v !== null && typeof v !== 'undefined' && !isNaN(v);
                }).map(Number);
                if (!nums.length) {
                    return null;
                }
                var min = Math.min.apply(null, nums);
                var max = Math.max.apply(null, nums);
                if (min === max) {
                    var d = Math.abs(min) * 0.1 || 1;
                    return {
                        min: min - d,
                        max: max + d
                    };
                }
                var pad = (max - min) * 0.15;
                return {
                    min: min - pad,
                    max: max + pad
                };
            }

            function renderLineChart(canvasId, chartLabels, key, values) {
                var el = document.getElementById(canvasId);
                if (!el) {
                    return;
                }
                var m = meta[key];
                var range = niceRange(values);
                var yTicks = {
                    beginAtZero: false,
                    callback: function(value) {
                        return m.compact ? monevCompactNumber(value) + m.suffix :
                            monevFormatNumber(value, m.desimal) + m.suffix;
                    }
                };
                if (range) {
                    yTicks.suggestedMin = range.min;
                    yTicks.suggestedMax = range.max;
                }
                new Chart(el.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: chartLabels,
                        datasets: [{
                            label: key,
                            data: values,
                            backgroundColor: colors[key][0],
                            borderColor: colors[key][1],
                            borderWidth: 2,
                            fill: true,
                            lineTension: 0.3,
                            pointRadius: 4,
                            pointBackgroundColor: colors[key][1],
                            spanGaps: true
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
                                label: function(item, data) {
                                    var v = data.datasets[item.datasetIndex].data[item.index];
                                    return monevFormatNumber(v, m.desimal) + m.suffix;
                                }
                            }
                        },
                        scales: {
                            yAxes: [{
                                ticks: yTicks
                            }]
                        }
                    }
                });
            }

            Object.keys(series).forEach(function(key) {
                renderLineChart('chart_' + key, labels, key, series[key]);
            });
            Object.keys(annualSeries).forEach(function(key) {
                renderLineChart('chart_tahunan_' + key, annualLabels, key, annualSeries[key]);
            });
        });
    </script>
<?php endif; ?>

<?php if ($semua_unit && !empty($konsolidasi)) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var labels = <?= json_encode(array_keys($konsolidasi)); ?>;
            var pendapatan = <?= json_encode(array_values(array_map(function ($k) {
                                    return $k['pendapatan'];
                                }, $konsolidasi))) ?>;
            var pemakaian = <?= json_encode(array_values(array_map(function ($k) {
                                return $k['pemakaian'];
                            }, $konsolidasi))) ?>;
            var cfg = [{
                id: 'chart_kons_pelanggan',
                data: <?= json_encode(array_values(array_map(function ($k) {
                            return $k['pelanggan'];
                        }, $konsolidasi))) ?>,
                warna: 'rgba(23,162,184,1)',
                isi: 'rgba(23,162,184,0.6)',
                suffix: ''
            }, {
                id: 'chart_kons_pendapatan',
                data: pendapatan,
                warna: 'rgba(40,167,69,1)',
                isi: 'rgba(40,167,69,0.6)',
                suffix: ''
            }, {
                id: 'chart_kons_pemakaian',
                data: pemakaian,
                warna: 'rgba(0,123,255,1)',
                isi: 'rgba(0,123,255,0.6)',
                suffix: ' m3'
            }, {
                id: 'chart_kons_pola',
                data: <?= json_encode(array_values(array_map(function ($k) {
                            return $k['pola'];
                        }, $konsolidasi))) ?>,
                warna: 'rgba(255,193,7,1)',
                isi: 'rgba(255,193,7,0.6)',
                suffix: '',
                decimals: 2
            }];

            cfg.forEach(function(c) {
                var el = document.getElementById(c.id);
                if (!el) {
                    return;
                }
                var values = c.data.filter(function(value) {
                    return value !== null && typeof value !== 'undefined' && !isNaN(value);
                }).map(Number);
                var yTicks = {
                    callback: function(value) {
                        var label = c.decimals ?
                            monevFormatNumber(value, c.decimals) :
                            (Math.abs(value) >= 1e3 ?
                                monevCompactNumber(value) :
                                monevFormatNumber(value, 0));
                        return label + c.suffix;
                    }
                };
                if (values.length) {
                    var min = Math.min.apply(null, values);
                    var max = Math.max.apply(null, values);
                    var padding = min === max ? (Math.abs(min) * 0.1 || 1) : (max - min) * 0.15;
                    yTicks.min = min - padding;
                    yTicks.max = max + padding;
                }
                new Chart(el.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: c.id,
                            data: c.data,
                            backgroundColor: c.isi,
                            borderColor: c.warna,
                            borderWidth: 2,
                            fill: true,
                            lineTension: 0.3,
                            pointRadius: 4,
                            pointBackgroundColor: c.warna,
                            spanGaps: true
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
                                label: function(item, data) {
                                    return monevFormatNumber(data.datasets[item.datasetIndex].data[item.index], 0) + c.suffix;
                                }
                            }
                        },
                        scales: {
                            yAxes: [{
                                ticks: yTicks
                            }]
                        }
                    }
                });
            });
        });
    </script>
<?php endif; ?>
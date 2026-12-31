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
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <form method="get" action="<?= base_url('monev/laporan/kumulatif'); ?>" class="form-inline">
                        <div class="form-group mr-2">
                            <label>S.d. Bulan</label>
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
                    <a href="<?= base_url('monev/laporan/kumulatif_pdf?tahun=' . $tahun . '&bulan=' . $bulan); ?>" target="_blank" style="text-decoration: none;" class="neumorphic-button mt-2 mt-md-0"><i class="fas fa-file-pdf"></i> Cetak PDF</a>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5 class="mb-0">LAPORAN KUMULATIF EVALUASI UPK</h5>
                    <div>Januari s.d. <?= $nama_bulan[$bulan]; ?> <?= $tahun; ?></div>
                </div>

                <?php if (empty($baris)) : ?>
                    <div class="alert alert-info">Belum ada evaluasi Submitted/Approved pada rentang ini.</div>
                <?php else : ?>
                    <div class="card card-outline card-info">
                        <div class="card-header py-2"><strong>Grafik Skor Kumulatif UPK</strong></div>
                        <div class="card-body">
                            <div style="height:300px;">
                                <canvas id="chartKumulatif"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>Rank</th>
                                    <th>UPK</th>
                                    <th>Skor</th>
                                    <th>Kategori</th>
                                    <?php foreach ($indikator as $ind) : ?>
                                        <th style="min-width:110px;">
                                            <?= html_escape($ind->nama); ?><br>
                                            <small class="text-muted"><?= html_escape($ind->satuan); ?></small>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($baris as $upk) : ?>
                                    <tr>
                                        <td class="text-center"><?= $upk['rank'] ?: '-'; ?></td>
                                        <td><?= html_escape($upk['nama_bagian']); ?></td>
                                        <td class="text-right"><?= $upk['skor'] === null ? '-' : number_format($upk['skor'], 2, ',', '.'); ?></td>
                                        <td class="text-center"><span class="badge badge-<?= $upk['kategori']['warna']; ?>"><?= $upk['kategori']['label']; ?></span></td>
                                        <?php foreach ($indikator as $ind) : ?>
                                            <?php $d = isset($upk['indikator'][(int) $ind->id_indikator]) ? $upk['indikator'][(int) $ind->id_indikator] : null; ?>
                                            <td class="text-center">
                                                <?php if (!$d || $d['capaian'] === null) : ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php else : ?>
                                                    <span class="badge badge-<?= $this->monev_rkap->warna_status($d['status']); ?>">
                                                        <?= number_format($d['capaian'], 1, ',', '.'); ?>%
                                                    </span>
                                                    <div>
                                                        <small class="text-muted">
                                                            <?= $fmt($d['realisasi_kumulatif'], $ind->satuan); ?> /
                                                            <?= $fmt($d['target_kumulatif'], $ind->satuan); ?>
                                                        </small>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <small class="text-muted">Kumulatif mengikuti metode tiap indikator: penjumlahan bulanan, rata-rata (efisiensi &amp; pola konsumsi), atau nilai terakhir (jumlah rekening).</small>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>

<?php if (!empty($baris)) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var labels = <?= json_encode(array_map(function ($upk) {
                                return $upk['nama_bagian'];
                            }, $baris)); ?>;
            var data = <?= json_encode(array_map(function ($upk) {
                            return $upk['skor'];
                        }, $baris)); ?>;
            var colors = <?= json_encode(array_map(function ($upk) {
                                $w = $upk['skor'] === null ? 'secondary' : $upk['kategori']['warna'];
                                $map = ['success' => '#28a745', 'warning' => '#ffc107', 'danger' => '#dc3545', 'info' => '#17a2b8', 'primary' => '#007bff', 'secondary' => '#6c757d'];
                                return isset($map[$w]) ? $map[$w] : '#6c757d';
                            }, $baris)); ?>;

            new Chart(document.getElementById('chartKumulatif'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Skor kumulatif',
                        data: data,
                        backgroundColor: colors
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
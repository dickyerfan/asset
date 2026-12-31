<?php
$indikator = $laporan['indikator'];
$baris = $laporan['baris'];
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <form method="get" action="<?= base_url('monev/laporan/perbandingan'); ?>" class="form-inline">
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
                    <a href="<?= base_url('monev/laporan/perbandingan_pdf?tahun=' . $tahun . '&bulan=' . $bulan); ?>" target="_blank" style="text-decoration: none;" class="neumorphic-button mt-2 mt-md-0"><i class="fas fa-file-pdf"></i> Cetak PDF</a>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5 class="mb-0">PERBANDINGAN CAPAIAN INDIKATOR ANTAR UPK</h5>
                    <div><?= $nama_bulan[$bulan]; ?> <?= $tahun; ?> &middot; evaluasi Submitted/Approved</div>
                </div>

                <?php if (empty($baris)) : ?>
                    <div class="alert alert-info">Belum ada evaluasi yang disubmit pada periode ini.</div>
                <?php else : ?>
                    <div class="card card-outline card-info">
                        <div class="card-header py-2"><strong>Grafik Skor Kinerja UPK</strong></div>
                        <div class="card-body">
                            <div style="height:300px;">
                                <canvas id="chartPerbandingan"></canvas>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered text-center">
                            <thead>
                                <tr>
                                    <th style="width:50px;">Rank</th>
                                    <th style="min-width:150px;">UPK</th>
                                    <th style="min-width:70px;">Skor</th>
                                    <th style="min-width:90px;">Kategori</th>
                                    <?php foreach ($indikator as $ind) : ?>
                                        <th style="min-width:110px;">
                                            <?= html_escape($ind->nama); ?><br>
                                            <small class="text-muted"><?= html_escape($ind->satuan); ?></small>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($baris as $i => $row) : ?>
                                    <tr>
                                        <td><?= $i + 1; ?></td>
                                        <td class="text-left"><?= html_escape($row['evaluasi']->nama_bagian); ?></td>
                                        <td class="font-weight-bold"><?= $row['skor'] === null ? '-' : number_format($row['skor'], 2, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge badge-<?= $kategori($row['skor'])['warna']; ?>"><?= $kategori($row['skor'])['label']; ?></span>
                                        </td>
                                        <?php foreach ($indikator as $ind) :
                                            $d = isset($row['detail'][(int) $ind->id_indikator]) ? $row['detail'][(int) $ind->id_indikator] : null;
                                            $capaian = $d && $d->capaian !== null ? (float) $d->capaian : null;
                                            $warna = $capaian === null ? 'secondary' : ($capaian >= 100 ? 'success' : ($capaian >= 90 ? 'warning' : 'danger'));
                                        ?>
                                            <td>
                                                <?php if ($capaian === null) : ?>
                                                    <span class="text-muted">N/A</span>
                                                <?php else : ?>
                                                    <span class="badge badge-<?= $warna; ?>"><?= number_format($capaian, 1, ',', '.'); ?>%</span>
                                                    <div><small class="text-muted"><?= $d->realisasi === null ? '-' : number_format((float) $d->realisasi, 0, ',', '.'); ?> / <?= $d->target === null ? '-' : number_format((float) $d->target, 0, ',', '.'); ?></small></div>
                                                <?php endif; ?>
                                            </td>
                                        <?php endforeach; ?>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <small class="text-muted">Angka kecil di bawah capaian adalah realisasi / target bulan tersebut.</small>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>

<?php if (!empty($baris)) : ?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var labels = <?= json_encode(array_map(function ($row) {
                                return $row['evaluasi']->nama_bagian;
                            }, $baris)); ?>;
            var data = <?= json_encode(array_map(function ($row) {
                            return $row['skor'];
                        }, $baris)); ?>;
            var colors = <?= json_encode(array_map(function ($row) use ($kategori) {
                                $w = $row['skor'] === null ? 'secondary' : $kategori($row['skor'])['warna'];
                                $map = ['success' => '#28a745', 'warning' => '#ffc107', 'danger' => '#dc3545', 'info' => '#17a2b8', 'primary' => '#007bff', 'secondary' => '#6c757d'];
                                return isset($map[$w]) ? $map[$w] : '#6c757d';
                            }, $baris)); ?>;

            new Chart(document.getElementById('chartPerbandingan'), {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'Skor kinerja',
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
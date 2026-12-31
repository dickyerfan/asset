<?php
$format_nilai = function ($metrik, $nilai) {
    if ($nilai === null) {
        return '-';
    }
    if ($metrik === 'pelanggan') {
        return number_format($nilai, 0, ',', '.');
    }
    if ($metrik === 'pendapatan') {
        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }
    if ($metrik === 'pemakaian') {
        return number_format($nilai, 2, ',', '.') . ' m3';
    }
    return number_format($nilai, 2, ',', '.');
};

$format_selisih = function ($metrik, $nilai) use ($format_nilai) {
    if ($nilai === null) {
        return '-';
    }
    $tanda = $nilai > 0 ? '+' : ($nilai < 0 ? '-' : '');
    return $tanda . $format_nilai($metrik, abs($nilai));
};

$komponen = [
    'pelanggan' => 'Pelanggan',
    'pendapatan' => 'Pendapatan',
    'pemakaian' => 'Pemakaian',
    'pola' => 'Pola Konsumsi',
];
?>
<section class="content">
    <div class="container-fluid">
        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <h3 class="card-title">Perbandingan Data Bulanan per UPK</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Pilih dua atau tiga bulan dan tahun. Setiap UPK dibandingkan secara terpisah; periode tanpa data akan ditampilkan sebagai '-'.
                </p>

                <?php if ($pesan_validasi !== '') : ?>
                    <div class="alert alert-danger"><?= html_escape($pesan_validasi); ?></div>
                <?php endif; ?>

                <form method="get" action="<?= base_url('monev/perbandingan_bulanan'); ?>" class="mb-4">
                    <input type="hidden" name="bandingkan" value="1">
                    <div class="form-row align-items-end">
                        <div class="form-group col-md-4">
                            <label for="periode_1">Periode 1</label>
                            <input type="month" id="periode_1" name="periode_1" class="form-control" value="<?= html_escape($periode_1); ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="periode_2">Periode 2</label>
                            <input type="month" id="periode_2" name="periode_2" class="form-control" value="<?= html_escape($periode_2); ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="periode_3">Periode 3 (opsional)</label>
                            <input type="month" id="periode_3" name="periode_3" class="form-control" value="<?= html_escape($periode_3); ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-exchange-alt"></i> Bandingkan
                    </button>
                </form>

                <?php if (!$tampilkan_hasil && $pesan_validasi === '') : ?>
                    <div class="alert alert-info">Pilih dua periode untuk menampilkan perbandingan. Periode yang tidak memiliki data akan menampilkan '-'.</div>
                <?php endif; ?>

                <?php if ($tampilkan_hasil) : ?>
                        <div id="accordionPerbandinganKomponen">
                            <?php foreach ($komponen as $metrik => $nama_komponen) :
                                $panel_id = 'komponen_' . $metrik;
                                $panel_terbuka = $metrik === 'pelanggan';
                            ?>
                                <div class="card card-outline card-info mb-2">
                                    <div class="card-header p-2" id="heading_<?= html_escape($panel_id); ?>">
                                        <h2 class="mb-0">
                                            <button class="btn btn-link btn-block text-left font-weight-bold" type="button"
                                                data-toggle="collapse" data-target="#<?= html_escape($panel_id); ?>"
                                                aria-expanded="<?= $panel_terbuka ? 'true' : 'false'; ?>"
                                                aria-controls="<?= html_escape($panel_id); ?>">
                                                <?= html_escape($nama_komponen); ?>
                                                <i class="fas fa-chevron-down float-right mt-1"></i>
                                            </button>
                                        </h2>
                                    </div>
                                    <div id="<?= html_escape($panel_id); ?>" class="collapse <?= $panel_terbuka ? 'show' : ''; ?>"
                                        aria-labelledby="heading_<?= html_escape($panel_id); ?>">
                                        <div class="card-body p-2">
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered text-center mb-0">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>UPK</th>
                                                            <th>Nilai <?= html_escape($label_terpilih[0]); ?></th>
                                                            <th>Nilai <?= html_escape($label_terpilih[1]); ?></th>
                                                            <th>Selisih <?= html_escape($label_terpilih[1]); ?> vs <?= html_escape($label_terpilih[0]); ?></th>
                                                            <th>Persentase <?= html_escape($label_terpilih[1]); ?> vs <?= html_escape($label_terpilih[0]); ?></th>
                                                            <?php if (count($periode_terpilih) === 3) : ?>
                                                                <th>Nilai <?= html_escape($label_terpilih[2]); ?></th>
                                                                <th>Selisih <?= html_escape($label_terpilih[2]); ?> vs <?= html_escape($label_terpilih[1]); ?></th>
                                                                <th>Persentase <?= html_escape($label_terpilih[2]); ?> vs <?= html_escape($label_terpilih[1]); ?></th>
                                                            <?php endif; ?>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($perbandingan as $upk) :
                                                            $row = $upk['metrik'][$metrik];
                                                            $selisih = $row['perubahan'][0]['selisih'];
                                                            $warna = $selisih === null ? 'secondary' : ($selisih > 0 ? 'success' : ($selisih < 0 ? 'danger' : 'secondary'));
                                                        ?>
                                                            <tr>
                                                                <th class="text-left"><?= html_escape($upk['nama']); ?></th>
                                                                <td><?= $format_nilai($metrik, $row['nilai'][0]); ?></td>
                                                                <td><?= $format_nilai($metrik, $row['nilai'][1]); ?></td>
                                                                <td><span class="badge badge-<?= $warna; ?>"><?= $format_selisih($metrik, $selisih); ?></span></td>
                                                                <?php $persentase = $row['perubahan'][0]['persentase']; ?>
                                                                <td><?= $persentase === null ? '-' : (($persentase > 0 ? '+' : '') . number_format($persentase, 2, ',', '.') . '%'); ?></td>
                                                                <?php if (count($periode_terpilih) === 3) :
                                                                    $selisih_ketiga = $row['perubahan'][1]['selisih'];
                                                                    $warna_ketiga = $selisih_ketiga === null ? 'secondary' : ($selisih_ketiga > 0 ? 'success' : ($selisih_ketiga < 0 ? 'danger' : 'secondary'));
                                                                    $persentase_ketiga = $row['perubahan'][1]['persentase'];
                                                                ?>
                                                                    <td><?= $format_nilai($metrik, $row['nilai'][2]); ?></td>
                                                                    <td><span class="badge badge-<?= $warna_ketiga; ?>"><?= $format_selisih($metrik, $selisih_ketiga); ?></span></td>
                                                                    <td><?= $persentase_ketiga === null ? '-' : (($persentase_ketiga > 0 ? '+' : '') . number_format($persentase_ketiga, 2, ',', '.') . '%'); ?></td>
                                                                <?php endif; ?>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                        <?php
                                                        $row_total = $total_perbandingan[$metrik];
                                                        $selisih_total = $row_total['perubahan'][0]['selisih'];
                                                        $warna_total = $selisih_total === null ? 'secondary' : ($selisih_total > 0 ? 'success' : ($selisih_total < 0 ? 'danger' : 'secondary'));
                                                        ?>
                                                        <tr class="font-weight-bold table-info">
                                                            <th class="text-left">TOTAL</th>
                                                            <td><?= $format_nilai($metrik, $row_total['nilai'][0]); ?></td>
                                                            <td><?= $format_nilai($metrik, $row_total['nilai'][1]); ?></td>
                                                            <td><span class="badge badge-<?= $warna_total; ?>"><?= $format_selisih($metrik, $selisih_total); ?></span></td>
                                                            <?php $persentase_total = $row_total['perubahan'][0]['persentase']; ?>
                                                            <td><?= $persentase_total === null ? '-' : (($persentase_total > 0 ? '+' : '') . number_format($persentase_total, 2, ',', '.') . '%'); ?></td>
                                                            <?php if (count($periode_terpilih) === 3) :
                                                                $selisih_total_ketiga = $row_total['perubahan'][1]['selisih'];
                                                                $warna_total_ketiga = $selisih_total_ketiga === null ? 'secondary' : ($selisih_total_ketiga > 0 ? 'success' : ($selisih_total_ketiga < 0 ? 'danger' : 'secondary'));
                                                                $persentase_total_ketiga = $row_total['perubahan'][1]['persentase'];
                                                            ?>
                                                                <td><?= $format_nilai($metrik, $row_total['nilai'][2]); ?></td>
                                                                <td><span class="badge badge-<?= $warna_total_ketiga; ?>"><?= $format_selisih($metrik, $selisih_total_ketiga); ?></span></td>
                                                                <td><?= $persentase_total_ketiga === null ? '-' : (($persentase_total_ketiga > 0 ? '+' : '') . number_format($persentase_total_ketiga, 2, ',', '.') . '%'); ?></td>
                                                            <?php endif; ?>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                        </div>
                        <small class="text-muted">
                            Persentase dihitung terhadap nilai periode pembanding; jika nilai pembanding nol, persentase ditampilkan sebagai '-'.
                        </small>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>

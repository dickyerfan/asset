<?php
/**
 * PDF perbandingan capaian indikator antar UPK.
 * Variabel: $laporan, $nama_bulan, $bulan, $tahun, $kategori, $judul, $subjudul.
 */
$indikator = $laporan['indikator'];
$baris = $laporan['baris'];
$warna_map = [
    'success' => '#28a745', 'warning' => '#ffc107', 'danger' => '#dc3545',
    'info' => '#17a2b8', 'primary' => '#007bff', 'secondary' => '#6c757d',
];

$this->load->view('monev/pdf_header', ['judul' => $judul, 'subjudul' => $subjudul]);
?>

<?php if (empty($baris)) : ?>
    <p class="muted">Belum ada evaluasi Submitted/Approved pada periode ini.</p>
<?php else : ?>
    <h5>Grafik Skor Kinerja UPK</h5>
    <table class="chart">
        <?php foreach ($baris as $row) :
            $skor = $row['skor'];
            $kategori_row = $kategori($skor);
            $lebar = $skor === null ? 0 : max(0, min(100, (float) $skor));
            $warna = isset($warna_map[$kategori_row['warna']]) ? $warna_map[$kategori_row['warna']] : '#6c757d';
        ?>
            <tr>
                <td class="label"><?= html_escape($row['evaluasi']->nama_bagian); ?></td>
                <td class="track">
                    <div class="track-box"><div class="track-fill" style="width:<?= number_format($lebar, 2, '.', ''); ?>%; background:<?= $warna; ?>"></div></div>
                </td>
                <td class="value"><?= $skor === null ? '-' : number_format($skor, 2, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h5>Matriks Capaian per Indikator</h5>
    <table class="data">
        <thead>
            <tr>
                <th style="width:4%">Rank</th>
                <th style="width:15%">UPK</th>
                <th style="width:6%">Skor</th>
                <th style="width:8%">Kategori</th>
                <?php foreach ($indikator as $ind) : ?>
                    <th><?= html_escape($ind->nama); ?><br><span class="muted kecil"><?= html_escape($ind->satuan); ?></span></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($baris as $i => $row) : ?>
                <tr>
                    <td class="text-center"><?= $i + 1; ?></td>
                    <td><?= html_escape($row['evaluasi']->nama_bagian); ?></td>
                    <td class="text-right"><?= $row['skor'] === null ? '-' : number_format($row['skor'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?= html_escape($kategori($row['skor'])['label']); ?></td>
                    <?php foreach ($indikator as $ind) :
                        $d = isset($row['detail'][(int) $ind->id_indikator]) ? $row['detail'][(int) $ind->id_indikator] : null;
                        $capaian = $d && $d->capaian !== null ? (float) $d->capaian : null;
                    ?>
                        <td class="text-center">
                            <?php if ($capaian === null) : ?>
                                <span class="muted">N/A</span>
                            <?php else : ?>
                                <strong><?= number_format($capaian, 1, ',', '.'); ?>%</strong><br>
                                <span class="muted kecil">
                                    <?= $d->realisasi === null ? '-' : number_format((float) $d->realisasi, 0, ',', '.'); ?> /
                                    <?= $d->target === null ? '-' : number_format((float) $d->target, 0, ',', '.'); ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="muted kecil">Angka di bawah capaian adalah realisasi / target bulan tersebut.</p>
<?php endif; ?>

<?php $this->load->view('monev/pdf_footer'); ?>

<?php
/**
 * PDF laporan kumulatif Januari s.d. bulan terpilih.
 * Variabel: $baris, $indikator, $kategori, $nama_bulan, $bulan, $tahun, $judul, $subjudul.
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
$warna_map = [
    'success' => '#28a745', 'warning' => '#ffc107', 'danger' => '#dc3545',
    'info' => '#17a2b8', 'primary' => '#007bff', 'secondary' => '#6c757d',
];

$this->load->view('monev/pdf_header', ['judul' => $judul, 'subjudul' => $subjudul]);
?>

<?php if (empty($baris)) : ?>
    <p class="muted">Belum ada evaluasi Submitted/Approved pada rentang ini.</p>
<?php else : ?>
    <h5>Grafik Skor Kumulatif UPK</h5>
    <table class="chart">
        <?php foreach ($baris as $upk) :
            $skor = $upk['skor'];
            $kategori_row = $kategori($skor);
            $lebar = $skor === null ? 0 : max(0, min(100, (float) $skor));
            $warna = isset($warna_map[$kategori_row['warna']]) ? $warna_map[$kategori_row['warna']] : '#6c757d';
        ?>
            <tr>
                <td class="label"><?= html_escape($upk['nama_bagian']); ?></td>
                <td class="track">
                    <div class="track-box"><div class="track-fill" style="width:<?= number_format($lebar, 2, '.', ''); ?>%; background:<?= $warna; ?>"></div></div>
                </td>
                <td class="value"><?= $skor === null ? '-' : number_format($skor, 2, ',', '.'); ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h5>Rincian Capaian Kumulatif</h5>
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
            <?php foreach ($baris as $upk) : ?>
                <tr>
                    <td class="text-center"><?= $upk['rank'] ?: '-'; ?></td>
                    <td><?= html_escape($upk['nama_bagian']); ?></td>
                    <td class="text-right"><?= $upk['skor'] === null ? '-' : number_format($upk['skor'], 2, ',', '.'); ?></td>
                    <td class="text-center"><?= html_escape($upk['kategori']['label']); ?></td>
                    <?php foreach ($indikator as $ind) :
                        $d = isset($upk['indikator'][(int) $ind->id_indikator]) ? $upk['indikator'][(int) $ind->id_indikator] : null;
                    ?>
                        <td class="text-center">
                            <?php if (!$d || $d['capaian'] === null) : ?>
                                <span class="muted">N/A</span>
                            <?php else : ?>
                                <strong><?= number_format($d['capaian'], 1, ',', '.'); ?>%</strong><br>
                                <span class="muted kecil">
                                    <?= $fmt($d['realisasi_kumulatif'], $ind->satuan); ?> /
                                    <?= $fmt($d['target_kumulatif'], $ind->satuan); ?>
                                </span>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p class="muted kecil">
        Kumulatif mengikuti metode tiap indikator: penjumlahan bulanan, rata-rata (efisiensi &amp; pola konsumsi),
        atau nilai terakhir (jumlah rekening).
    </p>
<?php endif; ?>

<?php $this->load->view('monev/pdf_footer'); ?>

<?php
/**
 * Cetak Perbandingan Data Bulanan per UPK ke PDF (Dompdf) — A4 landscape.
 * Variabel sama dengan view_perbandingan_bulanan.php.
 */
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

$format_persen = function ($persentase) {
    if ($persentase === null) {
        return '-';
    }
    return ($persentase > 0 ? '+' : '') . number_format($persentase, 2, ',', '.') . '%';
};

$komponen = [
    'pelanggan' => 'Pelanggan',
    'pendapatan' => 'Pendapatan',
    'pemakaian' => 'Pemakaian',
    'pola' => 'Pola Konsumsi',
];
$jumlah_periode = count($periode_terpilih);

$this->load->view('monev/pdf_header', ['judul' => $judul, 'subjudul' => $subjudul]);
?>
<style>
    /* Gaya khusus cetak ini: folio portrait, rapat agar 4 tabel muat 1 lembar. */
    @page {
        margin: 7mm 7mm 7mm 7mm;
    }

    body {
        font-size: 9px;
    }

    .kop {
        padding-bottom: 3px;
        margin-bottom: 4px;
    }

    .kop img {
        height: 30px;
        margin-bottom: 2px;
    }

    .kop h2 {
        font-size: 12px;
    }

    .kop h3 {
        font-size: 9px;
    }

    .judul {
        margin: 3px 0 5px;
    }

    .judul h4 {
        font-size: 11.5px;
    }

    .judul p {
        margin-top: 1px;
        font-size: 8.2px;
    }

    h5 {
        font-size: 9.6px;
        margin: 6px 0 1px;
        padding: 2px 4px;
    }

    table.data {
        margin: 1px 0 3px;
    }

    table.data th,
    table.data td {
        font-size: 8.2px;
        padding: 1px 3px;
        line-height: 1.15;
    }

    table.data tr {
        page-break-inside: avoid;
    }

    .catatan {
        padding: 2px 5px;
        margin: 2px 0 3px;
    }

    .kecil {
        font-size: 7.8px;
    }
</style>

<?php foreach ($komponen as $metrik => $nama_komponen) : ?>
    <h5><?= html_escape($nama_komponen); ?></h5>
    <table class="data">
        <thead>
            <tr>
                <th style="width:16%">UPK</th>
                <th>Nilai <?= html_escape($label_terpilih[0]); ?></th>
                <th>Nilai <?= html_escape($label_terpilih[1]); ?></th>
                <th>Selisih <?= html_escape($label_terpilih[1]); ?> vs <?= html_escape($label_terpilih[0]); ?></th>
                <th>Persentase <?= html_escape($label_terpilih[1]); ?> vs <?= html_escape($label_terpilih[0]); ?></th>
                <?php if ($jumlah_periode === 3) : ?>
                    <th>Nilai <?= html_escape($label_terpilih[2]); ?></th>
                    <th>Selisih <?= html_escape($label_terpilih[2]); ?> vs <?= html_escape($label_terpilih[1]); ?></th>
                    <th>Persentase <?= html_escape($label_terpilih[2]); ?> vs <?= html_escape($label_terpilih[1]); ?></th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($perbandingan as $upk) : ?>
                <?php $row = $upk['metrik'][$metrik]; ?>
                <tr>
                    <td><?= html_escape($upk['nama']); ?></td>
                    <td class="text-right"><?= $format_nilai($metrik, $row['nilai'][0]); ?></td>
                    <td class="text-right"><?= $format_nilai($metrik, $row['nilai'][1]); ?></td>
                    <td class="text-right"><?= $format_selisih($metrik, $row['perubahan'][0]['selisih']); ?></td>
                    <td class="text-right"><?= $format_persen($row['perubahan'][0]['persentase']); ?></td>
                    <?php if ($jumlah_periode === 3) : ?>
                        <td class="text-right"><?= $format_nilai($metrik, $row['nilai'][2]); ?></td>
                        <td class="text-right"><?= $format_selisih($metrik, $row['perubahan'][1]['selisih']); ?></td>
                        <td class="text-right"><?= $format_persen($row['perubahan'][1]['persentase']); ?></td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if ($tampilkan_total) : ?>
                <?php $row_total = $total_perbandingan[$metrik]; ?>
                <tr style="font-weight:bold; background:#f1f3f5;">
                    <td>TOTAL</td>
                    <td class="text-right"><?= $format_nilai($metrik, $row_total['nilai'][0]); ?></td>
                    <td class="text-right"><?= $format_nilai($metrik, $row_total['nilai'][1]); ?></td>
                    <td class="text-right"><?= $format_selisih($metrik, $row_total['perubahan'][0]['selisih']); ?></td>
                    <td class="text-right"><?= $format_persen($row_total['perubahan'][0]['persentase']); ?></td>
                    <?php if ($jumlah_periode === 3) : ?>
                        <td class="text-right"><?= $format_nilai($metrik, $row_total['nilai'][2]); ?></td>
                        <td class="text-right"><?= $format_selisih($metrik, $row_total['perubahan'][1]['selisih']); ?></td>
                        <td class="text-right"><?= $format_persen($row_total['perubahan'][1]['persentase']); ?></td>
                    <?php endif; ?>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
<?php endforeach; ?>

<div class="catatan kecil">
    Persentase dihitung terhadap nilai periode pembanding; jika nilai pembanding nol, persentase ditampilkan sebagai '-'.
</div>
</body>

</html>

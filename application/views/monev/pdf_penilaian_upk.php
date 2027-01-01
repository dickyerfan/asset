<?php
/**
 * Cetak Penilaian dan Peringkat UPK ke PDF (Dompdf) — A4 landscape.
 * Variabel sama dengan view_perbandingan_bulanan.php.
 */
$daftar_tabel = [];
if ($penilaian['ada_peringkat']) {
    $daftar_tabel = [
        [
            'judul' => 'Peringkat YoY (dibanding ' . $penilaian['label_yoy'] . ')',
            'data' => $penilaian['tabel_yoy'],
        ],
        [
            'judul' => 'Peringkat MoM (dibanding ' . $penilaian['label_mom'] . ')',
            'data' => $penilaian['tabel_mom'],
        ],
    ];
}
$komponen = [
    'pelanggan' => 'Pelanggan',
    'pendapatan' => 'Pendapatan',
    'pemakaian' => 'Pemakaian',
    'pola' => 'Pola Konsumsi',
];

$this->load->view('monev/pdf_header', ['judul' => $judul, 'subjudul' => $subjudul]);
?>
<style>
    /* Gaya khusus cetak ini: folio portrait, font lebih besar, muat 1 lembar. */
    @page {
        margin: 10mm 9mm 10mm 9mm;
    }

    body {
        font-size: 10px;
    }

    .kop img {
        height: 40px;
    }

    .judul {
        margin: 6px 0 8px;
    }

    .judul h4 {
        font-size: 12.5px;
    }

    .judul p {
        font-size: 9.5px;
    }

    h5 {
        font-size: 10.5px;
        margin: 8px 0 2px;
        padding: 3px 5px;
    }

    table.data {
        margin: 2px 0 4px;
    }

    table.data th,
    table.data td {
        font-size: 9.6px;
        padding: 3px 4px;
        line-height: 1.2;
    }

    table.data tr {
        page-break-inside: avoid;
    }

    .catatan {
        padding: 4px 6px;
        margin: 3px 0 8px;
    }

    .kecil {
        font-size: 8.8px;
    }
</style>

<?php if (count($daftar_tabel) === 0) : ?>
    <div class="catatan kecil">
        Peringkat antar UPK hanya tersedia bagi pengguna yang dapat melihat semua UPK.
    </div>
<?php else : ?>
    <?php foreach ($daftar_tabel as $tabel) : ?>
        <?php if (count($tabel['data']) === 0) : ?>
            <?php continue; ?>
        <?php endif; ?>
        <?php
        $tabel_peringkat = $tabel['data'];
        usort($tabel_peringkat, function ($a, $b) {
            return $a['peringkat'] - $b['peringkat'];
        });
        ?>
        <h5><?= html_escape($tabel['judul']); ?></h5>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:7%">Peringkat</th>
                    <th class="text-left" style="width:18%">UPK</th>
                    <th style="width:14%">Status</th>
                    <th>Rata-rata Peringkat Komponen</th>
                    <?php foreach ($komponen as $nama_komponen) : ?>
                        <th><?= html_escape($nama_komponen); ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tabel_peringkat as $baris) : ?>
                    <tr>
                        <td class="text-center"><?= (int) $baris['peringkat']; ?></td>
                        <td><?= html_escape($baris['nama']); ?></td>
                        <td class="text-center"><?= $baris['status'] !== '' ? html_escape($baris['status']) : '-'; ?></td>
                        <td class="text-center"><?= $baris['rata'] === null ? '-' : number_format($baris['rata'], 2, ',', '.'); ?></td>
                        <?php foreach (array_keys($komponen) as $kunci_peringkat) : ?>
                            <td class="text-center"><?= $baris['peringkat_metrik'][$kunci_peringkat] === null ? '-' : (int) $baris['peringkat_metrik'][$kunci_peringkat]; ?></td>
                        <?php endforeach; ?>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <div class="catatan kecil">
            Kolom Pelanggan sampai Pola Konsumsi adalah peringkat selisih naik/turun tiap komponen.
            Peringkat 1 = selisih paling positif. Peringkat akhir = rata-rata keempat peringkat komponen;
            peringkat 1 berarti rata-rata paling kecil.
        </div>
    <?php endforeach; ?>
<?php endif; ?>
</body>

</html>

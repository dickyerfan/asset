<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asset | <?= $title; ?></title>
    <link href="<?= base_url(); ?>assets/datatables/bootstrap5/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
        }

        main {
            font-size: 0.8rem;
        }

        .header p {
            margin: 0;
            font-size: 0.7rem;
        }

        .header img {
            margin-right: 10px;
        }

        .tableUtama {
            border-collapse: collapse;
            width: 100%;
        }

        .tableUtama th,
        .tableUtama td {
            border: 1px solid black;
            font-size: 0.6rem;
            padding: 1.5px 3px;
        }

        .judul p {
            margin-bottom: 5px;
            font-size: 1rem;
            font-family: Arial, Helvetica, sans-serif;
            text-align: center;
        }
    </style>

</head>

<body>
    <div class="header">
        <table>
            <tbody class="text_center">
                <tr>
                    <td width="10%">
                        <img src="<?= logo_pdf_data_uri() ?>" alt="Logo" width="40">
                    </td>
                    <td>
                        <p>Perumdam Ijen Tirta</p>
                        <p>Bondowoso</p>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="judul">
        <p class="my-0 text-center fw-bold">PERSEDIAAN <br> PER 31 DESEMBER <?= htmlspecialchars((string) $tahun_lap); ?></p>
    </div>
    <table class="table tableUtama">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Jenis Barang Persediaan</th>
                <th>Harga Perolehan</th>
                <th>Penurunan Nilai</th>
                <th>Nilai Buku</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_harga_perolehan = 0;
            $total_nilai_penurunan = 0;
            $total_nilai_buku = 0;
            if (!empty($persediaan)) :
                foreach ($persediaan as $row) :
                    $total_harga_perolehan += (float) $row->harga_perolehan;
                    $total_nilai_penurunan += (float) $row->nilai_penurunan;
                    $total_nilai_buku += (float) $row->nilai_buku;
            ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++; ?></td>
                        <td><?= htmlspecialchars((string) $row->nama_persediaan); ?></td>
                        <td style="text-align: right;"><?= number_format((float) $row->harga_perolehan, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format((float) $row->nilai_penurunan, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format((float) $row->nilai_buku, 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach;
            else : ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Data tidak tersedia</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-light">
                <th colspan="2" style="text-align: right;">Total</th>
                <th style="text-align: right;"><?= number_format($total_harga_perolehan, 0, ',', '.'); ?></th>
                <th style="text-align: right;"><?= number_format($total_nilai_penurunan, 0, ',', '.'); ?></th>
                <th style="text-align: right;"><?= number_format($total_nilai_buku, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>
</body>

</html>

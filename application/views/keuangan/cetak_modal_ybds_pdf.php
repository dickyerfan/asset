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
        <p class="my-0 text-center fw-bold"><?= strtoupper($title); ?></p>
    </div>
    <table class="table tableUtama">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Jenis Asset</th>
                <th>Lokasi</th>
                <th>Tahun</th>
                <th>Nilai (Rp)</th>
                <th>Sumber Dana</th>
                <th>Unit Pemberi</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_rupiah = 0;
            if (!empty($modal_ybds)) :
                foreach ($modal_ybds as $row) :
                    $total_rupiah += (float) $row->rupiah;
            ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++; ?></td>
                        <td><?= htmlspecialchars((string) $row->jenis_asset); ?></td>
                        <td><?= htmlspecialchars((string) $row->nama_kec); ?></td>
                        <td style="text-align: center;"><?= htmlspecialchars((string) $row->tahun_data); ?></td>
                        <td style="text-align: right;"><?= number_format((float) $row->rupiah, 0, ',', '.'); ?></td>
                        <td><?= htmlspecialchars((string) $row->sumber_dana); ?></td>
                        <td><?= htmlspecialchars((string) $row->unit_pemberi); ?></td>
                        <td><?= htmlspecialchars((string) $row->keterangan); ?></td>
                    </tr>
                <?php endforeach;
            else : ?>
                <tr>
                    <td colspan="8" style="text-align: center;">Data tidak tersedia</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-light">
                <th colspan="4" style="text-align: center;">Jumlah</th>
                <th style="text-align: right;"><?= number_format($total_rupiah, 0, ',', '.'); ?></th>
                <th colspan="3"></th>
            </tr>
        </tfoot>
    </table>
</body>

</html>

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
                <th>UPK</th>
                <th>Nama Sumur Bor / Sumber</th>
                <th>Lokasi</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            if (!empty($sb_mag)) :
                foreach ($sb_mag as $row) :
            ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++; ?></td>
                        <td><?= htmlspecialchars((string) $row->nama_bagian); ?></td>
                        <td><?= htmlspecialchars((string) $row->nama_sb_mag); ?></td>
                        <td><?= htmlspecialchars((string) $row->lokasi_sb_mag); ?></td>
                    </tr>
                <?php endforeach;
            else : ?>
                <tr>
                    <td colspan="4" style="text-align: center;">Data tidak tersedia</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Jurnal Umum <?= (int) $tahun_lap ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 9px;
            color: #000;
        }

        h3,
        h4,
        p {
            margin: 0;
            text-align: center;
        }

        h3 {
            font-size: 12px;
        }

        h4 {
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 2px 3px;
        }

        th {
            background: #e8e8e8;
            text-align: center;
        }

        .kanan {
            text-align: right;
        }

        .tengah {
            text-align: center;
        }

        .blok {
            background: #f2f2f2;
            font-weight: bold;
        }

        .total {
            background: #d9edf7;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div>
        <table style="width:100%; border-collapse:collapse; margin:0;">
            <tr>
                <td style="border:none; padding:0; width:48px; vertical-align:middle;">
                    <img src="<?= base_url('assets/img/logo_ijen_tirta.png') ?>" alt="Logo" style="height:44px; display:block;">
                </td>
                <td style="border:none; padding:0 0 0 8px; vertical-align:middle;">
                    <div style="font-size:12.5px; font-weight:bold; line-height:1.25;">PERUMDAM IJEN TIRTA</div>
                    <div style="font-size:11px; font-weight:bold; line-height:1.25;">BONDOWOSO</div>
                </td>
            </tr>
        </table>
    </div>
    <h4>JURNAL UMUM PENYUSUTAN</h4>
    <p>PER 31 DESEMBER <?= (int) $tahun_lap ?></p>

    <table>
        <thead>
            <tr>
                <th style="width:25px">No</th>
                <th>Nama Perkiraan</th>
                <th>Biaya Penyusutan</th>
                <th>Akumulasi Penyusutan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($susun as $blok) : ?>
                <tr class="blok">
                    <td colspan="2">Total <?= html_escape($blok['label']) ?></td>
                    <td class="kanan"><?= ab_angka($blok['biaya']) ?></td>
                    <td class="kanan"><?= ab_angka($blok['akumulasi']) ?></td>
                    <td></td>
                </tr>
                <?php $no = 1; ?>
                <?php foreach ($blok['baris'] as $b) : ?>
                    <tr>
                        <td class="tengah"><?= $no++ ?></td>
                        <td><?= html_escape($blok['label']) ?> - <?= html_escape($b['upk']) ?></td>
                        <td class="kanan"><?= ab_angka($b['biaya']) ?></td>
                        <td class="kanan"><?= ab_angka($b['akumulasi']) ?></td>
                        <td></td>
                    </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="2">Total Keseluruhan</td>
                <td class="kanan"><?= ab_angka($total['biaya']) ?></td>
                <td class="kanan"><?= ab_angka($total['akumulasi']) ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Rekap Aset <?= (int) $tahun_lap ?></title>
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
            font-size: 13px;
        }

        h4 {
            font-size: 11px;
            margin-top: 2px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        th,
        td {
            border: 1px solid #444;
            padding: 5px 3px;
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

        .total {
            background: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <?php
    $label_unit = $unit === 'amdk' ? 'UNIT AMDK' : ($unit === 'perumdam' ? 'PERUMDAM' : '');
    ?>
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

    <h4>REKAP PERHITUNGAN PENYUSUTAN <?= $label_unit ?> PER 31 DESEMBER <?= (int) $tahun_lap ?></h4>
    <p>Dikelompokkan menurut <?= $jenis === 'upk' ? 'UPK' : 'Golongan' ?></p>

    <table>
        <thead>
            <tr>
                <th style="width:25px">No</th>
                <th><?= $jenis === 'upk' ? 'UPK' : 'Golongan' ?></th>
                <th>Jumlah</th>
                <th>Harga Perolehan</th>
                <th>Penambahan</th>
                <th>Pengurangan</th>
                <th>Akm Awal</th>
                <th>Penyusutan</th>
                <th>Akm Akhir</th>
                <th>Nilai Buku</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($rekap as $kunci => $r) : ?>
                <tr>
                    <td class="tengah"><?= $no++ ?></td>
                    <td><?= html_escape($kunci) ?></td>
                    <td class="tengah"><?= number_format($r['n'], 0, ',', '.') ?></td>
                    <td class="kanan"><?= ab_angka($r['hp']) ?></td>
                    <td class="kanan"><?= ab_angka($r['penambahan']) ?></td>
                    <td class="kanan"><?= ab_angka($r['pengurangan']) ?></td>
                    <td class="kanan"><?= ab_angka($r['akm_awal']) ?></td>
                    <td class="kanan"><?= ab_angka($r['penyusutan']) ?></td>
                    <td class="kanan"><?= ab_angka($r['akm_akhir']) ?></td>
                    <td class="kanan"><?= ab_angka($r['nilai_buku']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="2" class="kanan">Total</td>
                <td class="tengah"><?= number_format($total['n'], 0, ',', '.') ?></td>
                <td class="kanan"><?= ab_angka($total['hp']) ?></td>
                <td class="kanan"><?= ab_angka($total['penambahan']) ?></td>
                <td class="kanan"><?= ab_angka($total['pengurangan']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_awal']) ?></td>
                <td class="kanan"><?= ab_angka($total['penyusutan']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_akhir']) ?></td>
                <td class="kanan"><?= ab_angka($total['nilai_buku']) ?></td>
            </tr>
        </tfoot>
    </table>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Amortisasi <?= (int) $tahun_lap ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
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

        .total {
            background: #f2f2f2;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- <div style="width:18%; border-bottom:3px double #000; padding-bottom:6px; margin-bottom:8px;"> -->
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
    <h4>DAFTAR AMORTISASI PER 31 DESEMBER <?= (int) $tahun_lap ?></h4>

    <table>
        <thead>
            <tr>
                <th style="width:18px">No</th>
                <th>Nama Amortisasi</th>
                <th>UPK</th>
                <th>Tanggal</th>
                <th>Umur</th>
                <th>%</th>
                <th>Harga Perolehan</th>
                <th>Akm Awal</th>
                <th>Amortisasi</th>
                <th>Akm Akhir</th>
                <th>Nilai Buku</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($daftar as $r) : ?>
                <tr>
                    <td class="tengah"><?= $no++ ?></td>
                    <td><?= html_escape($r->nama_amortisasi) ?></td>
                    <td><?= html_escape($r->upk) ?></td>
                    <td class="tengah"><?= ab_tanggal($r->tanggal) ?></td>
                    <td class="tengah"><?= (int) $r->umur ?></td>
                    <td class="kanan"><?= ab_angka($r->persen_susut, 3) ?></td>
                    <td class="kanan"><?= ab_angka($r->rupiah) ?></td>
                    <td class="kanan"><?= ab_angka($r->akm_awal) ?></td>
                    <td class="kanan"><?= ab_angka($r->amortisasi) ?></td>
                    <td class="kanan"><?= ab_angka($r->akm_akhir) ?></td>
                    <td class="kanan"><?= ab_angka($r->nilai_buku) ?></td>
                    <td class="tengah"><?= html_escape($r->status_label) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="6" class="kanan">Total</td>
                <td class="kanan"><?= ab_angka($total['rupiah']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_awal']) ?></td>
                <td class="kanan"><?= ab_angka($total['amortisasi']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_akhir']) ?></td>
                <td class="kanan"><?= ab_angka($total['nilai_buku']) ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Rekap Detail <?= (int) $tahun_lap ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7px;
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

        p {
            font-size: 8px;
            margin-top: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th,
        td {
            border: 1px solid #777;
            padding: 1px 2px;
        }

        th {
            background: #e8e8e8;
            text-align: center;
        }

        .kanan {
            text-align: right;
            white-space: nowrap;
        }

        .tengah {
            text-align: center;
        }

        .judul td {
            background: #d9d9d9;
            font-weight: bold;
            font-size: 7.5px;
        }

        .kelompok td {
            font-weight: bold;
        }

        .sub td {
            background: #f2f2f2;
            font-weight: bold;
        }

        .total td {
            background: #ddebf7;
            font-weight: bold;
        }

        .akhir td {
            background: #d9d9d9;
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

    <h3 style="margin-top:6px">REKAP DETAIL PERHITUNGAN PENYUSUTAN FISKAL</h3>
    <p>PER 31 DESEMBER <?= (int) $tahun_lap ?></p>
    <p><?= html_escape($subjudul) ?></p>

    <table>
        <colgroup>
            <col style="width:26%">
            <?php for ($i = 0; $i < 9; $i++) : ?>
                <col style="width:8.2%">
            <?php endfor; ?>
        </colgroup>
        <thead>
            <tr>
                <th rowspan="2">Nama Asset</th>
                <th colspan="4">Harga Perolehan</th>
                <th rowspan="2">Akm<br>Thn Lalu</th>
                <th rowspan="2">Nilai Buku<br>Tahun Lalu</th>
                <th rowspan="2">Penyusutan<br>Tahun Ini</th>
                <th rowspan="2">Akm<br>Thn Ini</th>
                <th rowspan="2">Nilai Buku<br>Tahun Ini</th>
            </tr>
            <tr>
                <th>Tahun Lalu</th>
                <th>Penambahan</th>
                <th>Pengurangan</th>
                <th>Tahun Ini</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($baris as $b) : ?>
                <?php $n = $b['nilai']; ?>
                <?php if ($b['tipe'] === 'golongan') : ?>
                    <tr class="judul">
                        <td colspan="10"><?= html_escape($b['label']) ?></td>
                    </tr>
                <?php elseif ($b['tipe'] === 'kelompok') : ?>
                    <tr class="kelompok">
                        <td colspan="10" style="padding-left:8px"><?= html_escape($b['label']) ?></td>
                    </tr>
                <?php else : ?>
                    <?php
                    $kelas = '';
                    $gaya = '';
                    if ($b['tipe'] === 'subtotal') {
                        $kelas = 'sub';
                    } elseif ($b['tipe'] === 'total_golongan') {
                        $kelas = 'total';
                    } elseif ($b['tipe'] === 'akhir') {
                        $kelas = 'akhir';
                    } elseif ($b['tipe'] === 'lainnya') {
                        $gaya = 'font-style:italic; color:#555;';
                    } elseif ($b['tipe'] === 'rinci') {
                        $gaya = 'padding-left:14px;';
                    }
                    ?>
                    <tr class="<?= $kelas ?>">
                        <td style="<?= $gaya ?>"><?= html_escape($b['label']) ?></td>
                        <td class="kanan"><?= ab_angka($n['hp_awal']) ?></td>
                        <td class="kanan"><?= ab_angka($n['penambahan']) ?></td>
                        <td class="kanan"><?= ab_angka($n['pengurangan']) ?></td>
                        <td class="kanan"><?= ab_angka($n['hp_akhir']) ?></td>
                        <td class="kanan"><?= ab_angka($n['akm_awal']) ?></td>
                        <td class="kanan"><?= ab_angka($n['nilai_buku_awal']) ?></td>
                        <td class="kanan"><?= ab_angka($n['penyusutan']) ?></td>
                        <td class="kanan"><?= ab_angka($n['akm_akhir']) ?></td>
                        <td class="kanan"><?= ab_angka($n['nilai_buku']) ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>

</body>

</html>

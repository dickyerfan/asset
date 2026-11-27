<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Daftar Aset <?= (int) $tahun_lap ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.5px;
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

        p {
            font-size: 8.5px;
            margin-top: 1px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th,
        td {
            border: 1px solid #555;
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

        .total {
            background: #f2f2f2;
            font-weight: bold;
        }

        .kecil {
            font-size: 6.5px;
        }
    </style>
</head>

<body>

    <div>
        <table style="width:100%; border-collapse:collapse; margin:0;">
            <tr>
                <td style="border:none; padding:0; width:48px; vertical-align:middle;">
                    <img src="<?= logo_pdf_data_uri() ?>" alt="Logo" style="height:44px; display:block;">
                </td>
                <td style="border:none; padding:0 0 0 8px; vertical-align:middle;">
                    <div style="font-size:12.5px; font-weight:bold; line-height:1.25;">PERUMDAM IJEN TIRTA</div>
                    <div style="font-size:11px; font-weight:bold; line-height:1.25;">BONDOWOSO</div>
                </td>
            </tr>
        </table>
    </div>

    <?php
    $judul_laporan = isset($judul_laporan) ? $judul_laporan : 'DAFTAR ASET TETAP';
    $periode_laporan = isset($periode_laporan)
        ? $periode_laporan
        : 'PER 31 DESEMBER ' . (int) $tahun_lap;
    ?>
    <h4 style="margin-top:6px"><?= html_escape($judul_laporan) ?></h4>
    <p><?= html_escape($periode_laporan) ?></p>
    <?php if (!empty($subjudul)) : ?>
        <p><?= html_escape($subjudul) ?></p>
    <?php endif; ?>

    <table>
        <colgroup>
            <col style="width:3%">
            <col style="width:7%">
            <col style="width:26%">
            <col style="width:12%">
            <col style="width:15%">
            <col style="width:11%">
            <col style="width:7%">
            <col style="width:4%">
            <col style="width:4.5%">
            <!-- <col style="width:4.5%"> -->
            <col style="width:9%">
        </colgroup>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Aset</th>
                <th>Golongan</th>
                <th>Kelompok</th>
                <th>UPK</th>
                <th>Tanggal</th>
                <th>Umur</th>
                <th>Tarif</th>
                <!-- <th>Metode</th> -->
                <th>Harga Perolehan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php $jumlah_hp = 0; ?>
            <?php foreach ($daftar as $a) : ?>
                <?php $jumlah_hp += (float) $a->harga_perolehan; ?>
                <tr>
                    <td class="tengah"><?= $no++ ?></td>
                    <td class="kecil"><?= html_escape($a->kode_asset) ?></td>
                    <td>
                        <?= html_escape($a->nama_asset) ?>
                        <?php if ($a->tanggal_hapus) : ?>
                            (dihapus <?= ab_tanggal($a->tanggal_hapus) ?>)
                        <?php endif; ?>
                    </td>
                    <td class="kecil"><?= html_escape($a->golongan) ?></td>
                    <td class="kecil"><?= html_escape($a->kelompok) ?></td>
                    <td class="kecil"><?= html_escape($a->upk) ?></td>
                    <td class="tengah"><?= ab_tanggal($a->tanggal) ?></td>
                    <td class="tengah"><?= (int) $a->umur ?></td>
                    <td class="kanan"><?= ab_angka($a->tarif, 1) ?></td>
                    <!-- <td class="tengah"><?= html_escape($a->metode) ?></td> -->
                    <td class="kanan"><?= ab_angka($a->harga_perolehan) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="9" class="kanan">Total <?= number_format(count($daftar), 0, ',', '.') ?> aset</td>
                <td class="kanan"><?= ab_angka($jumlah_hp) ?></td>
            </tr>
        </tfoot>
    </table>

</body>

</html>
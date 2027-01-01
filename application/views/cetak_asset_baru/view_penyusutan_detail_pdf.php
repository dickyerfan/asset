<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title><?= isset($judul) ? html_escape($judul) : 'Penyusutan' ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 6.8px;
            color: #000;
        }

        h3,
        h4,
        p {
            margin: 0;
            text-align: center;
        }

        h3 {
            font-size: 11.5px;
        }

        h4 {
            font-size: 9.5px;
        }

        table.rincian {
            width: 100%;
            border-collapse: collapse;
            margin-top: 5px;
            table-layout: fixed;
        }

        table.rincian th,
        table.rincian td {
            border: 1px solid #555;
            padding: 1px 2px;
            word-wrap: break-word;
        }

        table.rincian th {
            background: #e8e8e8;
            text-align: center;
            font-weight: bold;
        }

        .kanan {
            text-align: right;
        }

        .tengah {
            text-align: center;
        }

        .grup td {
            background: #f2f2f2;
            font-weight: bold;
            font-size: 7.2px;
        }

        .subgrup td {
            background: #fafafa;
            font-weight: bold;
            padding-left: 12px;
        }

        .total td {
            background: #efefef;
            font-weight: bold;
        }

        .kecil {
            font-size: 6px;
        }
    </style>
</head>

<body>

    <?php
    $tahun   = (int) $tahun_lap;
    $bertingkat = isset($bertingkat) ? $bertingkat : array();
    $banyak_golongan = count($bertingkat) > 1;
    $jumlah_dash = function ($nilai) {
        return abs((float) $nilai) < 0.005 ? '-' : ab_angka($nilai);
    };
    ?>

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

    <h3 style="margin-top:4px;"><?= isset($judul) ? html_escape($judul) : 'PERHITUNGAN PENYUSUTAN FISKAL' ?></h3>
    <h4>PER 31 DESEMBER <?= $tahun ?></h4>
    <?php if (!empty($subjudul)) : ?>
        <p style="font-size:8px; margin-top:2px;"><?= html_escape($subjudul) ?></p>
    <?php endif; ?>

    <table class="rincian">
        <colgroup>
            <col style="width:3.2%">
            <col style="width:20%">
            <col style="width:5.6%">
            <col style="width:3.8%">
            <col style="width:3.8%">
            <col style="width:8%">
            <col style="width:6.4%">
            <col style="width:6.4%">
            <col style="width:8%">
            <col style="width:8%">
            <col style="width:7.6%">
            <col style="width:7.6%">
            <col style="width:7.6%">
            <col style="width:8%">
        </colgroup>
        <thead>
            <tr>
                <th rowspan="2">No</th>
                <th rowspan="2">Nama Asset</th>
                <th rowspan="2">Tgl Perolehan</th>
                <th rowspan="2">Umur</th>
                <th rowspan="2">Persen</th>
                <th>Harga Perolehan</th>
                <th rowspan="2">Penambahan</th>
                <th rowspan="2">Pengurangan</th>
                <th>Harga Perolehan</th>
                <th rowspan="2">Akm Thn Lalu</th>
                <th>Nilai Buku</th>
                <th rowspan="2">Penyusutan</th>
                <th rowspan="2">Akm Thn Ini</th>
                <th>Nilai Buku</th>
            </tr>
            <tr>
                <th>Tahun Lalu</th>
                <th>Tahun Ini</th>
                <th>Tahun Lalu</th>
                <th>Tahun Ini</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($bertingkat as $golongan => $gol) : ?>
                <?php if ($banyak_golongan) : ?>
                    <tr class="grup">
                        <td colspan="14" style="background:#dfe8f3;"><?= html_escape($golongan) ?></td>
                    </tr>
                <?php endif; ?>

                <?php foreach ($gol['kelompok'] as $kelompok) : ?>
                    <tr class="grup">
                        <td colspan="14"><?= html_escape($kelompok['nama']) ?></td>
                    </tr>

                    <?php foreach ($kelompok['upk'] as $upk) : ?>
                        <?php $judul_upk = $kelompok['nama'] . ' ' . $upk['label']; ?>
                        <tr class="subgrup">
                            <td colspan="14"><?= html_escape($judul_upk) ?></td>
                        </tr>

                        <?php foreach ($upk['baris'] as $r) : ?>
                            <tr>
                                <td class="tengah"><?= $no++ ?></td>
                                <td><?= html_escape($r->nama_asset) ?></td>
                                <td class="tengah"><?= ab_tanggal($r->tanggal, 'j/n/Y') ?></td>
                                <td class="tengah"><?= (int) $r->umur ?></td>
                                <td class="tengah"><?= ab_angka_penuh($r->tarif, 3) ?></td>
                                <td class="kanan"><?= ab_angka($r->hp_awal) ?></td>
                                <td class="kanan"><?= ab_angka($r->penambahan) ?></td>
                                <td class="kanan"><?= ab_angka($r->pengurangan) ?></td>
                                <td class="kanan"><?= ab_angka($r->hp_akhir) ?></td>
                                <td class="kanan"><?= ab_angka($r->akm_awal) ?></td>
                                <td class="kanan"><?= ab_angka((float) $r->hp_awal - (float) $r->akm_awal) ?></td>
                                <td class="kanan"><?= $jumlah_dash($r->penyusutan) ?></td>
                                <td class="kanan"><?= ab_angka($r->akm_akhir) ?></td>
                                <td class="kanan"><?= ab_angka($r->nilai_buku) ?></td>
                            </tr>
                        <?php endforeach; ?>

                        <tr class="total">
                            <td colspan="5" class="kanan">Sub Total <?= html_escape($judul_upk) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['hp_awal']) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['penambahan']) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['pengurangan']) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['hp_akhir']) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['akm_awal']) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['nbv_awal']) ?></td>
                            <td class="kanan"><?= $jumlah_dash($upk['total']['penyusutan']) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['akm_akhir']) ?></td>
                            <td class="kanan"><?= ab_angka($upk['total']['nilai_buku']) ?></td>
                        </tr>
                    <?php endforeach; ?>

                    <tr class="total">
                        <td colspan="5" class="kanan">Sub Total <?= html_escape($kelompok['nama']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['hp_awal']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['penambahan']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['pengurangan']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['hp_akhir']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['akm_awal']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['nbv_awal']) ?></td>
                        <td class="kanan"><?= $jumlah_dash($kelompok['total']['penyusutan']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['akm_akhir']) ?></td>
                        <td class="kanan"><?= ab_angka($kelompok['total']['nilai_buku']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <?php foreach ($bertingkat as $golongan => $gol) : ?>
                <tr class="total">
                    <td colspan="5" class="kanan">Total <?= html_escape(ab_nama_golongan($golongan)) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['hp_awal']) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['penambahan']) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['pengurangan']) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['hp_akhir']) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['akm_awal']) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['nbv_awal']) ?></td>
                    <td class="kanan"><?= $jumlah_dash($gol['total']['penyusutan']) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['akm_akhir']) ?></td>
                    <td class="kanan"><?= ab_angka($gol['total']['nilai_buku']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php
            $nbv_total = (float) $total['hp_awal'] - (float) $total['akm_awal'];
            ?>
            <tr class="total" style="background:#d9d9d9;">
                <td colspan="5" class="kanan">Total Keseluruhan</td>
                <td class="kanan"><?= ab_angka($total['hp_awal']) ?></td>
                <td class="kanan"><?= ab_angka($total['penambahan']) ?></td>
                <td class="kanan"><?= ab_angka($total['pengurangan']) ?></td>
                <td class="kanan"><?= ab_angka($total['hp_akhir']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_awal']) ?></td>
                <td class="kanan"><?= ab_angka($nbv_total) ?></td>
                <td class="kanan"><?= $jumlah_dash($total['penyusutan']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_akhir']) ?></td>
                <td class="kanan"><?= ab_angka($total['nilai_buku']) ?></td>
            </tr>
        </tfoot>
    </table>

</body>

</html>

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
        <p class="my-0 text-center fw-bold"><?= strtoupper($title) . ' ' . htmlspecialchars((string) $tahun_lap); ?></p>
    </div>
    <table class="table tableUtama">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>UPK</th>
                <th>Nama SB / MAG</th>
                <th>Jan</th>
                <th>Feb</th>
                <th>Mar</th>
                <th>Apr</th>
                <th>Mei</th>
                <th>Jun</th>
                <th>Jul</th>
                <th>Ags</th>
                <th>Sep</th>
                <th>Okt</th>
                <th>Nov</th>
                <th>Des</th>
                <th>Jumlah</th>
                <th>Rata-rata</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            $total_jan = $total_feb = $total_mar = $total_apr = 0;
            $total_mei = $total_jun = $total_jul = $total_agu = 0;
            $total_sep = $total_okt = $total_nov = $total_des = $total_semua = $total_rata_rata = 0;
            $tahun_pilihan = $tahun_lap;

            if (!empty($jam_ops)) :
                foreach ($jam_ops as $row) :
                    $mulai_ops_tahun = date('Y', strtotime($row->mulai_ops));
                    $mulai_ops_bulan = date('m', strtotime($row->mulai_ops));

                    if ($mulai_ops_tahun < $tahun_pilihan) {
                        $jumlah_bulan_aktif = 12;
                    } elseif ($mulai_ops_tahun == $tahun_pilihan) {
                        $jumlah_bulan_aktif = 13 - (int) $mulai_ops_bulan;
                    } else {
                        $jumlah_bulan_aktif = 0;
                    }

                    $rata_rata = ($jumlah_bulan_aktif > 0) ? round($row->total / $jumlah_bulan_aktif, 2) : 0;

                    $total_jan += $row->jan;
                    $total_feb += $row->feb;
                    $total_mar += $row->mar;
                    $total_apr += $row->apr;
                    $total_mei += $row->mei;
                    $total_jun += $row->jun;
                    $total_jul += $row->jul;
                    $total_agu += $row->agu;
                    $total_sep += $row->sep;
                    $total_okt += $row->okt;
                    $total_nov += $row->nov;
                    $total_des += $row->des;
                    $total_semua += $row->total;
                    $total_rata_rata += $rata_rata;
            ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++; ?></td>
                        <td><?= htmlspecialchars((string) $row->nama_bagian); ?></td>
                        <td><?= htmlspecialchars((string) $row->nama_sb_mag); ?></td>
                        <td style="text-align: center;"><?= $row->jan; ?></td>
                        <td style="text-align: center;"><?= $row->feb; ?></td>
                        <td style="text-align: center;"><?= $row->mar; ?></td>
                        <td style="text-align: center;"><?= $row->apr; ?></td>
                        <td style="text-align: center;"><?= $row->mei; ?></td>
                        <td style="text-align: center;"><?= $row->jun; ?></td>
                        <td style="text-align: center;"><?= $row->jul; ?></td>
                        <td style="text-align: center;"><?= $row->agu; ?></td>
                        <td style="text-align: center;"><?= $row->sep; ?></td>
                        <td style="text-align: center;"><?= $row->okt; ?></td>
                        <td style="text-align: center;"><?= $row->nov; ?></td>
                        <td style="text-align: center;"><?= $row->des; ?></td>
                        <td style="text-align: center;"><?= $row->total; ?></td>
                        <td style="text-align: center;"><?= number_format($rata_rata, 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach;
            else : ?>
                <tr>
                    <td colspan="17" style="text-align: center;">Data tidak tersedia</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr class="bg-light">
                <th colspan="3" style="text-align: center;">Jumlah</th>
                <th style="text-align: center;"><?= number_format($total_jan, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_feb, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_mar, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_apr, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_mei, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_jun, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_jul, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_agu, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_sep, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_okt, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_nov, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_des, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_semua, 0, ',', '.'); ?></th>
                <th style="text-align: center;"><?= number_format($total_rata_rata, 0, ',', '.'); ?></th>
            </tr>
        </tfoot>
    </table>
</body>

</html>

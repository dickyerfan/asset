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
            font-size: 0.9rem;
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
        <p class="my-0 text-center fw-bold">UNTUK TAHUN YANG BERAKHIR TANGGAL PER 31 DESEMBER <?= htmlspecialchars((string) $tahun_lap); ?> DAN 31 DESEMBER <?= htmlspecialchars((string) $tahun_lalu); ?></p>
    </div>
    <table class="table tableUtama">
        <thead>
            <tr class="text-center">
                <th>No</th>
                <th>Uraian</th>
                <th><?= htmlspecialchars((string) $tahun_lap); ?></th>
                <th><?= htmlspecialchars((string) $tahun_lap); ?> Audited</th>
                <th><?= htmlspecialchars((string) $tahun_lalu); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Pisahkan data tahun berjalan dan nilai tahun lalu per akun.
            $data_tahun_lalu = [];
            $baris = [];

            foreach ($lr_sak_ep as $row) {
                if ($row->tahun_lr_sak_ep == $tahun_lalu) {
                    $data_tahun_lalu[$row->akun] = (float) $row->nilai_lr_sak_ep_audited;
                }
                if ($row->tahun_lr_sak_ep == $tahun_lap) {
                    $baris[] = $row;
                }
            }

            // Kelompokkan per kategori sekaligus hitung subtotal.
            $kelompok = [];
            foreach ($baris as $row) {
                $kategori = $row->kategori;
                $nilai_lalu = isset($data_tahun_lalu[$row->akun]) ? $data_tahun_lalu[$row->akun] : 0;

                if (!isset($kelompok[$kategori])) {
                    $kelompok[$kategori] = [
                        'baris' => [],
                        'ini' => 0,
                        'audited' => 0,
                        'lalu' => 0,
                    ];
                }

                $kelompok[$kategori]['baris'][] = ['row' => $row, 'lalu' => $nilai_lalu];
                $kelompok[$kategori]['ini'] += (float) $row->nilai_lr_sak_ep;
                $kelompok[$kategori]['audited'] += (float) $row->nilai_lr_sak_ep_audited;
                $kelompok[$kategori]['lalu'] += $nilai_lalu;
            }

            // Kerugian luar biasa mengurangi laba, sama seperti perhitungan di layar.
            if (isset($kelompok['Keuntungan (Kerugian) Luar Biasa'])) {
                $nilai_ini = 0;
                $nilai_audited = 0;
                $nilai_lalu = 0;
                foreach ($kelompok['Keuntungan (Kerugian) Luar Biasa']['baris'] as $item) {
                    $tanda = ($item['row']->akun == 'Kerugian Luar biasa') ? -1 : 1;
                    $nilai_ini += $tanda * (float) $item['row']->nilai_lr_sak_ep;
                    $nilai_audited += $tanda * (float) $item['row']->nilai_lr_sak_ep_audited;
                    $nilai_lalu += $tanda * (float) $item['lalu'];
                }
                $kelompok['Keuntungan (Kerugian) Luar Biasa']['ini'] = $nilai_ini;
                $kelompok['Keuntungan (Kerugian) Luar Biasa']['audited'] = $nilai_audited;
                $kelompok['Keuntungan (Kerugian) Luar Biasa']['lalu'] = $nilai_lalu;
            }

            $sub = function ($kategori, $kunci) use ($kelompok) {
                return isset($kelompok[$kategori]) ? $kelompok[$kategori][$kunci] : 0;
            };

            $pendapatan_ini = $sub('Pendapatan Usaha', 'ini');
            $pendapatan_audited = $sub('Pendapatan Usaha', 'audited');
            $pendapatan_lalu = $sub('Pendapatan Usaha', 'lalu');

            $beban_usaha_ini = $sub('Beban Usaha', 'ini');
            $beban_usaha_audited = $sub('Beban Usaha', 'audited');
            $beban_usaha_lalu = $sub('Beban Usaha', 'lalu');

            $bua_ini = $sub('Beban Umum Dan Administrasi', 'ini');
            $bua_audited = $sub('Beban Umum Dan Administrasi', 'audited');
            $bua_lalu = $sub('Beban Umum Dan Administrasi', 'lalu');

            $lain_ini = $sub('Pendapatan - Beban Lain-lain', 'ini');
            $lain_audited = $sub('Pendapatan - Beban Lain-lain', 'audited');
            $lain_lalu = $sub('Pendapatan - Beban Lain-lain', 'lalu');

            $luar_biasa_ini = $sub('Keuntungan (Kerugian) Luar Biasa', 'ini');
            $luar_biasa_audited = $sub('Keuntungan (Kerugian) Luar Biasa', 'audited');
            $luar_biasa_lalu = $sub('Keuntungan (Kerugian) Luar Biasa', 'lalu');

            $pajak_ini = $sub('Beban Pajak Penghasilan', 'ini');
            $pajak_audited = $sub('Beban Pajak Penghasilan', 'audited');
            $pajak_lalu = $sub('Beban Pajak Penghasilan', 'lalu');

            $komp_lain_ini = $sub('(Kerugian) Penghasilan Komprehensip Lain', 'ini');
            $komp_lain_audited = $sub('(Kerugian) Penghasilan Komprehensip Lain', 'audited');
            $komp_lain_lalu = $sub('(Kerugian) Penghasilan Komprehensip Lain', 'lalu');

            $kotor_ini = $pendapatan_ini - $beban_usaha_ini;
            $kotor_audited = $pendapatan_audited - $beban_usaha_audited;
            $kotor_lalu = $pendapatan_lalu - $beban_usaha_lalu;

            $operasional_ini = $kotor_ini - $bua_ini;
            $operasional_audited = $kotor_audited - $bua_audited;
            $operasional_lalu = $kotor_lalu - $bua_lalu;

            $sebelum_pajak_ini = $operasional_ini + $lain_ini;
            $sebelum_pajak_audited = $operasional_audited + $lain_audited;
            $sebelum_pajak_lalu = $operasional_lalu + $lain_lalu;

            $komprehensif_ini = $sebelum_pajak_ini - ($pajak_ini + $komp_lain_ini) + $luar_biasa_ini;
            $komprehensif_audited = $sebelum_pajak_audited - ($pajak_audited + $komp_lain_audited) + $luar_biasa_audited;
            $komprehensif_lalu = $sebelum_pajak_lalu - ($pajak_lalu + $komp_lain_lalu) + $luar_biasa_lalu;

            $no = 1;
            $sudah_final = false;
            ?>

            <?php if (empty($kelompok)) : ?>
                <tr>
                    <td colspan="5" style="text-align: center;">Data tidak tersedia</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($kelompok as $kategori => $grup) : ?>
                <tr class="font-weight-bold">
                    <td colspan="5" style="background-color: lightgray;"><?= htmlspecialchars((string) $kategori); ?></td>
                </tr>

                <?php foreach ($grup['baris'] as $item) : ?>
                    <tr>
                        <td style="text-align: center;"><?= $no++; ?></td>
                        <td><?= htmlspecialchars((string) $item['row']->akun); ?></td>
                        <td style="text-align: right;"><?= number_format(abs((float) $item['row']->nilai_lr_sak_ep), 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format(abs((float) $item['row']->nilai_lr_sak_ep_audited), 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format(abs((float) $item['lalu']), 0, ',', '.'); ?></td>
                    </tr>
                <?php endforeach; ?>

                <tr class="font-weight-bold">
                    <td colspan="2" style="text-align: right;"><?= $kategori == 'Beban Umum Dan Administrasi' ? htmlspecialchars((string) $kategori) : 'Jumlah ' . htmlspecialchars((string) $kategori); ?></td>
                    <td style="text-align: right;"><?= number_format($grup['ini'], 0, ',', '.'); ?></td>
                    <td style="text-align: right;"><?= number_format($grup['audited'], 0, ',', '.'); ?></td>
                    <td style="text-align: right;"><?= number_format($grup['lalu'], 0, ',', '.'); ?></td>
                </tr>

                <?php if ($kategori == 'Beban Usaha') : ?>
                    <tr class="font-weight-bold" style="background-color: #ffc107;">
                        <td colspan="2" style="text-align: right;">LABA RUGI KOTOR</td>
                        <td style="text-align: right;"><?= number_format($kotor_ini, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($kotor_audited, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($kotor_lalu, 0, ',', '.'); ?></td>
                    </tr>
                <?php elseif ($kategori == 'Beban Umum Dan Administrasi') : ?>
                    <tr class="font-weight-bold" style="background-color: #ffc107;">
                        <td colspan="2" style="text-align: right;">LABA RUGI OPERASIONAL</td>
                        <td style="text-align: right;"><?= number_format($operasional_ini, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($operasional_audited, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($operasional_lalu, 0, ',', '.'); ?></td>
                    </tr>
                <?php elseif ($kategori == 'Pendapatan - Beban Lain-lain') : ?>
                    <tr class="font-weight-bold" style="background-color: #ffc107;">
                        <td colspan="2" style="text-align: right;">LABA RUGI BERSIH SEBELUM PAJAK</td>
                        <td style="text-align: right;"><?= number_format($sebelum_pajak_ini, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($sebelum_pajak_audited, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($sebelum_pajak_lalu, 0, ',', '.'); ?></td>
                    </tr>
                <?php elseif ($kategori == '(Kerugian) Penghasilan Komprehensip Lain') : ?>
                    <?php $sudah_final = true; ?>
                    <tr class="font-weight-bold" style="background-color: #ffc107;">
                        <td colspan="2" style="text-align: right;">JUMLAH PENGHASILAN KOMPREHENSIF TAHUN BERJALAN</td>
                        <td style="text-align: right;"><?= number_format($komprehensif_ini, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($komprehensif_audited, 0, ',', '.'); ?></td>
                        <td style="text-align: right;"><?= number_format($komprehensif_lalu, 0, ',', '.'); ?></td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; ?>

            <?php if (!$sudah_final && !empty($kelompok)) : ?>
                <tr class="font-weight-bold" style="background-color: #ffc107;">
                    <td colspan="2" style="text-align: right;">JUMLAH PENGHASILAN KOMPREHENSIF TAHUN BERJALAN</td>
                    <td style="text-align: right;"><?= number_format($komprehensif_ini, 0, ',', '.'); ?></td>
                    <td style="text-align: right;"><?= number_format($komprehensif_audited, 0, ',', '.'); ?></td>
                    <td style="text-align: right;"><?= number_format($komprehensif_lalu, 0, ',', '.'); ?></td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>

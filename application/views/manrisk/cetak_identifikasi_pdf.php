<?php

/**
 * Cetak Formulir Identifikasi Risiko — Lampiran 2 BPKP (Dompdf, A4 landscape).
 *
 * Delapan kolom sesuai pedoman Manajemen Risiko BPKP:
 *   No | Kegiatan | Tujuan Kegiatan | Kode Risiko | Pernyataan Risiko |
 *   Sebab | UC/C | Dampak
 *
 * Data: $title, $tahun, $filter, $daftar, $akibat, $nama_unit.
 * $akibat berisi [id_register => 'akibat 1; akibat 2'] dari model.
 */
$teks = function ($v) {
    $v = trim((string) $v);
    return $v === '' ? '&mdash;' : nl2br(html_escape($v));
};
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title><?= html_escape($title) ?> <?= (int) $tahun ?></title>
    <style>
        @page {
            size: A4 landscape;
            margin: 8mm 7mm 10mm 7mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8px;
            color: #111;
            margin: 0;
            padding: 0;
        }

        table.kop {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #333;
            margin-bottom: 5px;
        }

        table.kop td {
            vertical-align: middle;
            border: 0;
            padding: 0 4px 4px;
        }

        td.kop-logo {
            width: 54px;
            text-align: left;
        }

        td.kop-meta {
            width: 150px;
            text-align: right;
            font-size: 8px;
            line-height: 1.5;
        }

        .org {
            font-size: 10px;
            font-weight: bold;
            letter-spacing: .4px;
        }

        .sub-org {
            font-size: 8px;
            color: #444;
            letter-spacing: .3px;
        }

        .judul {
            font-size: 12px;
            font-weight: bold;
            margin-top: 2px;
        }

        .ket {
            font-size: 8px;
            color: #444;
        }

        table.data {
            width: 100%;
            table-layout: fixed;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #666;
            padding: 2px 3px;
            vertical-align: top;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        table.data th {
            background: #e9ecef;
            font-size: 7.5px;
            text-align: center;
            text-transform: uppercase;
        }

        table.data thead {
            display: table-header-group;
        }

        table.data tr {
            page-break-inside: avoid;
        }

        td.c {
            text-align: center;
        }

        .footer {
            position: fixed;
            bottom: 2mm;
            right: 7mm;
            font-size: 7.5px;
            color: #555;
            text-align: right;
        }

        table.ttd {
            width: 100%;
            margin-top: 14px;
            border-collapse: collapse;
            page-break-inside: avoid;
        }

        table.ttd td {
            width: 33.33%;
            text-align: center;
            vertical-align: bottom;
            font-size: 8px;
            padding: 0 6px;
        }

        .ttd-ruang {
            height: 48px;
        }
    </style>
</head>

<body>

    <table class="kop">
        <tr>
            <td class="kop-logo">
                <img src="<?= logo_pdf_data_uri() ?>" alt="Logo" style="height:40px;">
            </td>
            <td>
                <div class="org">PERUMDAM IJEN TIRTA</div>
                <div class="org">BONDOWOSO</div>
                <div class="judul"><?= html_escape($title) ?></div>
            </td>
            <td class="kop-meta">
                Unit: <strong><?= html_escape($nama_unit) ?></strong><br>
                Periode: <strong><?= (int) $tahun ?></strong><br>
                Jumlah risiko: <strong><?= count($daftar) ?></strong>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width:<?= !empty($akses_semua) ? '3' : '3' ?>%">No</th>
                <th style="width:<?= !empty($akses_semua) ? '13' : '15' ?>%">Kegiatan</th>
                <th style="width:<?= !empty($akses_semua) ? '12' : '14' ?>%">Tujuan Kegiatan</th>
                <th style="width:<?= !empty($akses_semua) ? '6' : '7' ?>%">Kode Risiko</th>
                <?php if (!empty($akses_semua)) : ?>
                    <th style="width:9%">Unit</th>
                <?php endif; ?>
                <th style="width:<?= !empty($akses_semua) ? '15' : '17' ?>%">Pernyataan Risiko</th>
                <th style="width:<?= !empty($akses_semua) ? '12' : '14' ?>%">Sebab</th>
                <th style="width:4%">UC/C</th>
                <th style="width:<?= !empty($akses_semua) ? '8' : '9' ?>%">Inherent</th>
                <th style="width:<?= !empty($akses_semua) ? '18' : '16' ?>%">Dampak</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$daftar) : ?>
                <tr>
                    <td colspan="<?= !empty($akses_semua) ? 10 : 9 ?>" class="c">Tidak ada risiko yang cocok dengan filter.</td>
                </tr>
            <?php endif; ?>
            <?php $no = 0;
            foreach ($daftar as $r) : $no++; ?>
                <tr>
                    <td class="c"><?= $no ?></td>
                    <td><?= $teks($r->kegiatan) ?></td>
                    <td><?= $teks($r->tujuan_kegiatan) ?></td>
                    <td class="c"><?= html_escape($r->kode_risiko) ?></td>
                    <?php if (!empty($akses_semua)) : ?>
                        <td><?= html_escape($r->nama_bagian ?: '-') ?></td>
                    <?php endif; ?>
                    <td><?= $teks($r->risiko) ?></td>
                    <td><?= $teks($r->penyebab) ?></td>
                    <td class="c"><?= html_escape($r->status_kendali) ?></td>
                    <td class="c">
                        <?php if (!empty($r->nilai_inherent)) : ?>
                            <?= html_escape($r->level_inherent) ?><br>
                            <small><?= (int) $r->inherent_l ?>&times;<?= (int) $r->inherent_d ?> = <?= (int) $r->nilai_inherent ?></small>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td><?= isset($akibat[$r->id_register]) ? $teks($akibat[$r->id_register]) : '&mdash;' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php $lebarTtd = ($nama_unit !== 'Semua Unit') ? '33.33%' : '50%'; ?>
    <table class="ttd">
        <tr>
            <?php if ($nama_unit !== 'Semua Unit') : ?>
                <td style="width:<?= $lebarTtd ?>">
                    Disusun oleh,<br>
                    Pemilik Risiko / UPK
                    <div class="ttd-ruang"></div>
                    <?php if (!empty($ttd_pemilik)) : ?>
                        <strong><?= html_escape($ttd_pemilik->nama_petugas ?: '') ?></strong><br>
                        <small><?= !empty($ttd_pemilik->nik) ? 'NIK ' . html_escape($ttd_pemilik->nik) : '' ?></small>
                    <?php else : ?>
                        (....................................)
                    <?php endif; ?>
                </td>
            <?php endif; ?>
            <td style="width:<?= $lebarTtd ?>">
                Diperiksa oleh,<br>
                Ketua Satgas MR
                <div class="ttd-ruang"></div>
                <?php if (!empty($ttd_ketua)) : ?>
                    <strong><?= html_escape($ttd_ketua->nama_petugas ?: '') ?></strong><br>
                    <small><?= !empty($ttd_ketua->nik) ? 'NIK ' . html_escape($ttd_ketua->nik) : '' ?></small>
                <?php else : ?>
                    (....................................)
                <?php endif; ?>
            </td>
            <td style="width:<?= $lebarTtd ?>">
                Disahkan oleh,<br>
                Direktur
                <div class="ttd-ruang"></div>
                <?php if (!empty($ttd_direktur)) : ?>
                    <strong><?= html_escape($ttd_direktur->nama_petugas ?: '') ?></strong><br>
                    <small><?= !empty($ttd_direktur->nik) ? 'NIK ' . html_escape($ttd_direktur->nik) : '' ?></small>
                <?php else : ?>
                    (....................................)
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <div class="footer">
        Dicetak dari Sistem Manajemen Risiko Perumdam Ijen Tirta &middot; <?= date('d/m/Y H:i') ?>
    </div>

</body>

</html>

<?php

/**
 * Cetak Risk Assessment ke PDF (Dompdf) — A4 landscape.
 *
 * Berbeda dari cetak_assessment.php yang mengandalkan dialog cetak browser,
 * view ini dirender oleh library Pdf (Dompdf) sehingga hasilnya berkas PDF
 * sungguhan seperti modul Laporan dan Monev.
 *
 * Data: $daftar, $tingkat, $tahun, $nama_unit, $total_biaya, $filter.
 */
$warnaLevel = [];
foreach ($tingkat as $t) {
    $warnaLevel[$t->nama_tingkat] = $t->warna;
}

$teks = function ($v) {
    $v = trim((string) $v);
    return $v === '' ? '&mdash;' : str_replace('; ', '<br>', html_escape($v));
};

$rp = function ($angka) {
    if ($angka === null || $angka === '') {
        return '&mdash;';
    }
    return 'Rp ' . number_format((float) $angka, 0, ',', '.');
};
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Risk Assessment <?= (int) $tahun ?></title>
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
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #666;
            padding: 2px 3px;
            vertical-align: top;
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

        .badge {
            display: inline-block;
            padding: 0 4px;
            color: #fff;
            font-size: 7px;
            white-space: nowrap;
        }

        .footer {
            margin-top: 6px;
            font-size: 7.5px;
            color: #555;
            text-align: right;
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
                <div class="judul">RISK ASSESSMENT</div>
                <div class="ket">Identifikasi, Analisis, dan Evaluasi Risiko &mdash; Rencana Pengendalian &amp; Penanganan</div>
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
                <th rowspan="2" style="width:18px">No</th>
                <th rowspan="2" style="width:64px">No. ID Risiko</th>
                <th rowspan="2" style="width:95px">Sasaran / KPI</th>
                <th rowspan="2" style="width:101px">Risiko</th>
                <th rowspan="2" style="width:78px">Sumber</th>
                <th rowspan="2" style="width:87px">Penyebab</th>
                <th rowspan="2" style="width:95px">Dampak</th>
                <th rowspan="2" style="width:114px">Rencana Pengendalian &amp; Penanganan</th>
                <th rowspan="2" style="width:80px">Deskripsi Biaya Mitigasi</th>
                <th rowspan="2" style="width:67px">PIC</th>
                <th colspan="4">Residual: Current &rarr; Target</th>
                <th rowspan="2" style="width:45px">Keputusan</th>
            </tr>
            <tr>
                <th style="width:15px">K</th>
                <th style="width:15px">D</th>
                <th style="width:23px">Nilai</th>
                <th style="width:49px">Tingkat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$daftar) : ?>
                <tr>
                    <td colspan="15" class="c">Tidak ada risiko yang cocok dengan filter.</td>
                </tr>
            <?php endif; ?>
            <?php $no = 0;
            foreach ($daftar as $r) : $no++; ?>
                <tr>
                    <td class="c"><?= $no ?></td>
                    <td><?= html_escape($r->kode_risiko) ?></td>
                    <td>
                        <?= $teks($r->sasaran_kpi) ?>
                        <?php if (trim((string) $r->objektif) !== '') : ?>
                            <br><em><?= $teks($r->objektif) ?></em>
                        <?php endif; ?>
                    </td>
                    <td><?= html_escape($r->peristiwa_risiko) ?></td>
                    <td><?= $teks($r->sumber_risiko) ?></td>
                    <td><?= $teks($r->penyebab) ?></td>
                    <td><?= $teks($r->dampak) ?></td>
                    <td>
                        <?php if (trim((string) $r->kontrol_uraian) !== '') : ?>
                            <em>Kontrol:</em> <?= $teks($r->kontrol_uraian) ?>
                            <?php if (!empty($r->kontrol_efektivitas)) : ?>
                                <?php
                                $ef = $r->kontrol_efektivitas;
                                $efWarna = $ef === 'E' ? '#198754' : ($ef === 'KE' ? '#f0ad4e' : '#dc3545');
                                ?>
                                <span class="badge" style="background:<?= $efWarna ?>"><?= html_escape($ef) ?></span>
                            <?php endif; ?>
                            <br>
                        <?php endif; ?>
                        <?php if (trim((string) $r->uraian_tindakan) !== '') : ?>
                            <em>Rencana:</em> <?= $teks($r->uraian_tindakan) ?>
                        <?php endif; ?>
                        <?php if (trim((string) $r->output_hasil) !== '') : ?>
                            <br><em>Output/Hasil:</em> <?= $teks($r->output_hasil) ?>
                        <?php endif; ?>
                        <?php if (trim((string) $r->kontrol_uraian) === '' && trim((string) $r->uraian_tindakan) === '' && trim((string) $r->output_hasil) === '') : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td><?= $rp($r->anggaran_biaya) ?></td>
                    <td>
                        <?= $r->nama_pic ? html_escape($r->nama_pic) : '&mdash;' ?>
                        <?php if ($r->jabatan_pic) : ?>
                            <br><em><?= html_escape($r->jabatan_pic) ?></em>
                        <?php endif; ?>
                    </td>
                    <td class="c">
                        <?= $r->residual_l !== null ? (int) $r->residual_l : '&mdash;' ?>
                        <?php if ($r->target_l !== null) : ?><br><strong>&rarr; <?= (int) $r->target_l ?></strong><?php endif; ?>
                    </td>
                    <td class="c">
                        <?= $r->residual_d !== null ? (int) $r->residual_d : '&mdash;' ?>
                        <?php if ($r->target_d !== null) : ?><br><strong>&rarr; <?= (int) $r->target_d ?></strong><?php endif; ?>
                    </td>
                    <td class="c">
                        <strong><?= $r->nilai_residual !== null ? (int) $r->nilai_residual : '&mdash;' ?></strong>
                        <?php if ($r->target_nilai !== null) : ?><br><strong>&rarr; <?= (int) $r->target_nilai ?></strong><?php endif; ?>
                    </td>
                    <td class="c">
                        <?php if ($r->level_residual !== null && $r->level_residual !== '') : ?>
                            <?php $w = isset($warnaLevel[$r->level_residual]) ? $warnaLevel[$r->level_residual] : '#6c757d'; ?>
                            <span class="badge" style="background:<?= html_escape($w) ?>"><?= html_escape($r->level_residual) ?></span>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                        <?php if ($r->target_level !== null && $r->target_level !== '') : ?>
                            <?php $wt = isset($warnaLevel[$r->target_level]) ? $warnaLevel[$r->target_level] : '#6c757d'; ?>
                            <br>&rarr; <span class="badge" style="background:<?= html_escape($wt) ?>"><?= html_escape($r->target_level) ?></span>
                        <?php endif; ?>
                    </td>
                    <td class="c"><?= $r->keputusan ? html_escape($r->keputusan) : '&mdash;' ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Dicetak dari Sistem Manajemen Risiko Perumdam Ijen Tirta &middot; <?= date('d/m/Y H:i') ?>
    </div>

</body>

</html>
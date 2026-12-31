<?php

/**
 * Cetak Evaluasi Risiko ke PDF (Dompdf) — A4 landscape.
 *
 * Mengikuti Formulir Evaluasi Risiko BPKP (Lampiran 3.b): No, Kode Risiko,
 * Pernyataan Risiko, Pengendalian yang Ada (Uraian | Desain A/T |
 * Efektivitas TE/KE/E), P, D, TR (Skor — Level), PR (prioritas dari urutan
 * TR), Pemilik Risiko, Keputusan.
 *
 * Data: $daftar, $evals, $tingkat, $tahun, $nama_unit, $ttd_*,
 *       $filter, $filter_review.
 */
$warnaLevel = [];
foreach ($tingkat as $t) {
    $warnaLevel[$t->nama_tingkat] = $t->warna;
}

$teks = function ($v) {
    $v = trim((string) $v);
    return $v === '' ? '&mdash;' : nl2br(html_escape($v));
};

$badgeLevel = function ($level) use ($warnaLevel) {
    if ($level === null || trim((string) $level) === '') {
        return '&mdash;';
    }
    $w = isset($warnaLevel[$level]) ? $warnaLevel[$level] : '#6c757d';
    return '<span class="badge" style="background:' . html_escape($w) . '">' . html_escape($level) . '</span>';
};

$efBadge = function ($ef) {
    $ef = trim((string) $ef);
    if (!in_array($ef, ['TE', 'KE', 'E'], true)) {
        return '&mdash;';
    }
    $warna = $ef === 'E' ? '#198754' : ($ef === 'KE' ? '#f0ad4e' : '#dc3545');
    return '<span class="badge" style="background:' . $warna . '">' . $ef . '</span>';
};

$adaKontrol = function ($r) {
    return isset($r->kontrol_ada) && trim((string) $r->kontrol_ada) === 'Ada';
};

// PR (prioritas risiko) diturunkan dari urutan TR residual: skor tertinggi
// mendapat prioritas tertinggi (1). Skor yang sama mendapat PR yang sama.
$skorUnik = [];
foreach ($daftar as $r) {
    if (isset($r->nilai_residual) && $r->nilai_residual !== null) {
        $skorUnik[] = (int) $r->nilai_residual;
    }
}
$skorUnik = array_values(array_unique($skorUnik));
rsort($skorUnik, SORT_NUMERIC);
$prioritasDariSkor = [];
foreach ($skorUnik as $i => $s) {
    $prioritasDariSkor[$s] = $i + 1;
}

$warnaKeputusan = [
    'Accept'   => '#6c757d',
    'Monitor'  => '#17a2b8',
    'Treat'    => '#ffc107',
    'Escalate' => '#dc3545',
];

$labelFilter = [];
if (!empty($filter['keputusan'])) {
    $labelFilter[] = 'Keputusan: ' . $filter['keputusan'];
}
if (!empty($filter_review)) {
    $labelReview = [
        'PERLU_REVIEW' => 'Perlu Review',
        'SESUAI'       => 'Sesuai Band',
        'DITINJAU'     => 'Sudah Ditinjau',
    ];
    $labelFilter[] = 'Status Review: ' . (isset($labelReview[$filter_review]) ? $labelReview[$filter_review] : $filter_review);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Evaluasi Risiko <?= (int) $tahun ?></title>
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

        .badge {
            display: inline-block;
            padding: 0 4px;
            color: #fff;
            font-size: 7px;
            white-space: nowrap;
        }

        .badge-warn {
            color: #111;
        }

        .footer {
            position: fixed;
            bottom: 2mm;
            right: 0;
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
                <div class="judul">EVALUASI RISIKO</div>
                <div class="ket">
                    Residual (P &times; D = TR) dibandingkan kriteria risiko &rarr;
                    Keputusan Accept / Monitor / Treat / Escalate
                    <?php if ($labelFilter) : ?>&middot; <?= html_escape(implode(' &middot; ', $labelFilter)) ?><?php endif; ?>
                </div>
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
                <th rowspan="2" style="width:3%">No</th>
                <th rowspan="2" style="width:8%">Kode Risiko</th>
                <th rowspan="2" style="width:16%">Pernyataan Risiko</th>
                <th colspan="3">Pengendalian yang Ada</th>
                <th rowspan="2" style="width:3%">P</th>
                <th rowspan="2" style="width:3%">D</th>
                <th rowspan="2" style="width:9%">TR<br>(Skor &mdash; Level)</th>
                <th rowspan="2" style="width:4%">PR</th>
                <th rowspan="2" style="width:12%">Pemilik Risiko</th>
                <th rowspan="2" style="width:9%">Keputusan</th>
            </tr>
            <tr>
                <th style="width:16%">Uraian</th>
                <th style="width:5%">Desain<br>A/T</th>
                <th style="width:7%">Efektivitas<br>TE/KE/E</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$daftar) : ?>
                <tr>
                    <td colspan="12" class="c">Tidak ada risiko yang cocok dengan filter.</td>
                </tr>
            <?php endif; ?>
            <?php $no = 0;
            foreach ($daftar as $r) : $no++; ?>
                <?php
                $e = isset($evals[$r->id_register]) ? $evals[$r->id_register] : null;
                $adaResidual = isset($r->nilai_residual) && $r->nilai_residual !== null;
                $controlAda = $adaResidual && $adaKontrol($r);
                $pernyataan = (isset($r->peristiwa_risiko) && trim((string) $r->peristiwa_risiko) !== '')
                    ? $r->peristiwa_risiko
                    : ($r->risiko ?? '');
                $pr = ($adaResidual && isset($prioritasDariSkor[(int) $r->nilai_residual]))
                    ? $prioritasDariSkor[(int) $r->nilai_residual]
                    : null;
                $wKep = ($e && isset($warnaKeputusan[$e->keputusan])) ? $warnaKeputusan[$e->keputusan] : '#6c757d';
                ?>
                <tr>
                    <td class="c"><?= $no ?></td>
                    <td class="c"><?= html_escape($r->kode_risiko) ?></td>
                    <td>
                        <?= $teks($pernyataan) ?>
                        <?php if (trim((string) ($r->nama_bagian ?? '')) !== '') : ?>
                            <br><small><em><?= html_escape($r->nama_bagian) ?></em></small>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$adaResidual) : ?>
                            <em>Belum dinilai</em>
                        <?php elseif ($controlAda) : ?>
                            <?= $teks($r->kontrol_uraian ?? '') ?>
                        <?php else : ?>
                            Tidak ada pengendalian
                        <?php endif; ?>
                    </td>
                    <td class="c">
                        <?= $adaResidual ? '<strong>' . ($controlAda ? 'A' : 'T') . '</strong>' : '&mdash;' ?>
                    </td>
                    <td class="c">
                        <?= ($adaResidual && $controlAda) ? $efBadge($r->kontrol_efektivitas ?? '') : '&mdash;' ?>
                    </td>
                    <td class="c"><?= ($adaResidual && isset($r->residual_l) && $r->residual_l !== null) ? (int) $r->residual_l : '&mdash;' ?></td>
                    <td class="c"><?= ($adaResidual && isset($r->residual_d) && $r->residual_d !== null) ? (int) $r->residual_d : '&mdash;' ?></td>
                    <td class="c">
                        <?php if ($adaResidual) : ?>
                            <strong><?= (int) $r->nilai_residual ?></strong> <?= $badgeLevel($r->level_residual ?? '') ?>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td class="c"><?= $pr !== null ? '<strong>' . (int) $pr . '</strong>' : '&mdash;' ?></td>
                    <td><?= $teks($r->nama_pemilik ?? '') ?></td>
                    <td class="c">
                        <?php if ($e) : ?>
                            <span class="badge<?= $wKep === '#ffc107' ? ' badge-warn' : '' ?>" style="background:<?= html_escape($wKep) ?>"><?= html_escape($e->keputusan) ?></span>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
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
        Dicetak dari Sistem Manajemen Risiko Perumdam Ijen Tirta &middot; <?= (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('d/m/Y H:i') ?> WIB
    </div>

</body>

</html>

<?php

/**
 * Kepala dokumen PDF monev (dompdf).
 * Variabel: $judul, $subjudul (boleh HTML ringan).
 */
$judul = isset($judul) ? $judul : 'LAPORAN EVALUASI KINERJA UPK';
$subjudul = isset($subjudul) ? $subjudul : '';
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title><?= strip_tags($judul); ?></title>
    <style>
        @page {
            margin: 13mm 11mm 15mm 11mm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8.5px;
            color: #111;
            line-height: 1.35;
        }

        .kop {
            text-align: center;
            border-bottom: 3px double #222;
            padding-bottom: 6px;
            margin-bottom: 9px;
        }

        .kop img {
            height: 42px;
            display: block;
            margin: 0 auto 4px;
        }

        .kop h2 {
            margin: 0;
            font-size: 13px;
            letter-spacing: .4px;
        }

        .kop h3 {
            margin: 2px 0 0;
            font-size: 10px;
            font-weight: normal;
        }

        .judul {
            text-align: center;
            margin: 8px 0 10px;
        }

        .judul h4 {
            margin: 0;
            font-size: 12px;
            text-decoration: underline;
        }

        .judul p {
            margin: 3px 0 0;
            font-size: 9px;
        }

        h5 {
            font-size: 9.5px;
            margin: 10px 0 4px;
            padding: 3px 5px;
            background: #e9ecef;
            border-left: 3px solid #343a40;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
            margin: 3px 0 8px;
        }

        table.data th,
        table.data td {
            border: 1px solid #666;
            padding: 3px 4px;
            font-size: 7.6px;
            vertical-align: top;
        }

        table.data th {
            background: #f1f3f5;
            text-align: center;
        }

        table.ringkas {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 8px;
        }

        table.ringkas td {
            border: 1px solid #bbb;
            padding: 5px 6px;
            width: 25%;
        }

        table.ringkas .label {
            display: block;
            color: #555;
            font-size: 7.5px;
        }

        table.ringkas .nilai {
            display: block;
            font-size: 11px;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .muted {
            color: #666;
        }

        .kecil {
            font-size: 7px;
        }

        .catatan {
            border: 1px solid #ccc;
            background: #f8f9fa;
            padding: 5px 6px;
            margin: 5px 0 8px;
        }

        table.chart {
            width: 100%;
            border-collapse: collapse;
            margin: 2px 0 7px;
        }

        table.chart td {
            padding: 1.5px 4px;
            font-size: 7.4px;
            vertical-align: middle;
        }

        table.chart td.label {
            width: 34%;
        }

        table.chart td.track {
            width: 52%;
        }

        table.chart td.value {
            width: 14%;
            text-align: right;
        }

        .track-box {
            width: 100%;
            height: 8px;
            background: #e9ecef;
            border: 1px solid #ced4da;
        }

        .track-fill {
            height: 7px;
            background: #3c8dbc;
        }

        .status {
            font-weight: bold;
        }

        .footer {
            margin-top: 12px;
            border-top: 1px solid #999;
            padding-top: 4px;
            font-size: 7px;
            color: #666;
        }

        .page-break {
            page-break-before: always;
        }
    </style>
</head>

<body>
    <div class="kop">
        <img src="<?= logo_pdf_data_uri() ?>" alt="Logo">
        <h2>PERUMDAM IJEN TIRTA</h2>
        <h3>SISTEM MONITORING &amp; EVALUASI UPK</h3>
    </div>
    <div class="judul">
        <h4><?= $judul; ?></h4>
        <?php if ($subjudul !== '') : ?>
            <p><?= $subjudul; ?></p>
        <?php endif; ?>
    </div>
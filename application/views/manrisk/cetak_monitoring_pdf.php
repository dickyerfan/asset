<?php
/**
 * Cetak Monitoring Risiko ke PDF (Dompdf) — A4 landscape.
 *
 * Mengikuti Formulir Monitoring dan Evaluasi BPKP (Lampiran 5.a Triwulan /
 * Lampiran 5.b Tahunan — kolom identik, beda judul + periode):
 * Prioritas Risiko, ID Risiko, Deskripsi Risiko (peristiwa_risiko),
 * Penanganan Risiko, Status Risiko, Aksi/Pengendalian, Output Target,
 * Output Realisasi, Waktu Implementasi, Penanggung Jawab, Tren + Level.
 *
 * Sumber data (Opsi A, tanpa struktur baru):
 * - PR & Level: urutan skor monitoring tertinggi; skor = nilai_baru
 *   catatan terakhir, fallback residual Analisa; level dari tingkat.
 * - Tren: kolom perubahan catatan monitoring terakhir.
 * - Penanganan/Output Target/Waktu/PJ: rencana Perlakuan (uraian_tindakan,
 *   output_hasil, jadwal_mulai..selesai, PIC).
 * - Aksi/Pengendalian & Output Realisasi: narasi hasil_monitoring /
 *   status_tindakan catatan terakhir (belum ada field realisasi khusus).
 *
 * Data: $daftar (baris lengkapiBaris), $tingkat, $tahun, $nama_unit, $ttd_*,
 *       $jenis ('triwulan'|'tahunan', default 'triwulan').
 */
$jenisPdf = (isset($jenis) && strtolower(trim((string) $jenis)) === 'tahunan') ? 'tahunan' : 'triwulan';
$judulForm = $jenisPdf === 'tahunan'
    ? 'Formulir Monitoring dan Evaluasi Tahunan (Lampiran 5.b)'
    : 'Formulir Monitoring dan Evaluasi Triwulan (Lampiran 5.a)';
$labelPeriode = $jenisPdf === 'tahunan'
    ? 'Periode Tahun ' . (int) $tahun
    : 'Tahun ' . (int) $tahun . ' (catatan monitoring terakhir per risiko)';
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

$deskripsi = function ($r) {
    $p = isset($r->peristiwa_risiko) ? trim((string) $r->peristiwa_risiko) : '';
    return $p !== '' ? $p : (isset($r->risiko) ? $r->risiko : '');
};

$levelDariSkor = function ($skor) use ($tingkat) {
    if ($skor === null || (int) $skor <= 0) {
        return '';
    }
    foreach ($tingkat as $t) {
        if ((int) $skor >= (int) $t->skor_min && (int) $skor <= (int) $t->skor_max) {
            return $t->nama_tingkat;
        }
    }
    return '';
};
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Monitoring Risiko <?= $jenisPdf === 'tahunan' ? 'Tahunan' : 'Triwulan' ?> <?= (int) $tahun ?></title>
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
                <div class="judul">MONITORING RISIKO</div>
                <div class="ket">
                    <?= html_escape($judulForm) ?> &middot;
                    Output Realisasi mengikuti narasi catatan monitoring terakhir
                </div>
            </td>
            <td class="kop-meta">
                Unit: <strong><?= html_escape($nama_unit) ?></strong><br>
                Periode: <strong><?= html_escape($labelPeriode) ?></strong><br>
                Jumlah risiko: <strong><?= count($daftar) ?></strong>
            </td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th style="width:6%">Prioritas Risiko (PR)</th>
                <th style="width:8%">ID Risiko</th>
                <th style="width:15%">Deskripsi Risiko</th>
                <th style="width:11%">Penanganan Risiko</th>
                <th style="width:8%">Status Risiko</th>
                <th style="width:13%">Aksi / Pengendalian</th>
                <th style="width:8%">Output Target</th>
                <th style="width:10%">Output Realisasi</th>
                <th style="width:8%">Waktu Implementasi</th>
                <th style="width:7%">Penanggung Jawab</th>
                <th style="width:6%">Tren + Level Risiko</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$daftar) : ?>
                <tr>
                    <td colspan="11" class="c">Tidak ada risiko terpantau yang cocok dengan filter.</td>
                </tr>
            <?php endif; ?>
            <?php foreach ($daftar as $b) : $r = $b->risiko; $m = $b->terakhir; $p = $b->perlakuan; ?>
                <?php
                $penanganan = $p ? trim((string) ($p->uraian_tindakan ?: '')) : '';
                if ($penanganan === '' && $p && !empty($p->strategi)) {
                    $penanganan = $p->strategi;
                }
                $statusRisiko = $p ? (string) $p->status_laksana : '';
                $aksi = '';
                if ($m) {
                    $aksi = trim((string) ($m->hasil_monitoring ?: ''));
                    if ($aksi === '') {
                        $aksi = trim((string) ($m->status_tindakan ?: ''));
                    }
                }
                $realisasi = '';
                if ($m) {
                    $realisasi = trim((string) ($m->status_tindakan ?: ''));
                    if ($realisasi === '') {
                        $realisasi = trim((string) ($m->hasil_monitoring ?: ''));
                    }
                }
                $tren = $m && !empty($m->perubahan) ? (string) $m->perubahan : '';
                $level = $levelDariSkor(isset($b->skor_monitoring) ? $b->skor_monitoring : null);
                ?>
                <tr>
                    <td class="c"><strong><?= $b->pr !== null ? (int) $b->pr : '&mdash;' ?></strong></td>
                    <td class="c"><?= html_escape($r->kode_risiko ?? '') ?></td>
                    <td>
                        <?= $teks($deskripsi($r)) ?>
                        <?php if (!empty($r->nama_bagian)) : ?>
                            <br><small><em><?= html_escape($r->nama_bagian) ?></em></small>
                        <?php endif; ?>
                    </td>
                    <td><?= $teks($penanganan) ?></td>
                    <td class="c">
                        <?= $teks($statusRisiko) ?>
                        <?php if ($m && !empty($m->kontrol_masih_efektif)) : ?>
                            <br><small>Kontrol: <?= html_escape($m->kontrol_masih_efektif) ?></small>
                        <?php endif; ?>
                    </td>
                    <td><?= $teks($aksi) ?></td>
                    <td><?= $p ? $teks($p->output_hasil ?? '') : '&mdash;' ?></td>
                    <td><?= $teks($realisasi) ?></td>
                    <td class="c">
                        <?php if ($p && (!empty($p->jadwal_mulai) || !empty($p->jadwal_selesai))) : ?>
                            <?= html_escape($p->jadwal_mulai ?: '-') ?><br>s/d<br><?= html_escape($p->jadwal_selesai ?: '-') ?>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td><?= $teks(!empty($b->nama_pic) ? $b->nama_pic : ($p && !empty($p->id_pic) ? $p->id_pic : '')) ?></td>
                    <td class="c">
                        <?php if ($tren !== '') : ?>
                            <strong><?= html_escape($tren) ?></strong><br>
                        <?php endif; ?>
                        <?php if (isset($b->skor_monitoring) && $b->skor_monitoring !== null) : ?>
                            <strong><?= (int) $b->skor_monitoring ?></strong><br>
                        <?php endif; ?>
                        <?= $badgeLevel($level) ?>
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
                    Penanggung Jawab / PIC UPK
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

<?php

/**
 * Cetak Perlakuan Risiko ke PDF (Dompdf) — A4 landscape.
 *
 * Mengikuti Formulir Perlakuan Risiko BPKP (Lampiran 4): No, ID Risiko,
 * Deskripsi Risiko (peristiwa_risiko), Level Current (P x D = skor-level),
 * Level Controlled (Target), Opsi Perlakuan (strategi), Rencana Aksi,
 * Output/Hasil, Jadwal Implementasi, Penanggung Jawab (PIC).
 *
 * Anggaran, Status Pelaksanaan, Status Verifikasi, dan Keputusan Evaluasi
 * tidak ditampilkan di PDF daftar (tetap ada di form/filter/rekap).
 * Target Residual dan Output/Hasil tetap opsional.
 *
 * Data: $daftar, $strategi, $tingkat, $tahun, $nama_unit, $ttd_*,
 *       $status_laksana, $status_verifikasi.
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

$deskripsi = function ($r) {
    $p = isset($r->peristiwa_risiko) ? trim((string) $r->peristiwa_risiko) : '';
    return $p !== '' ? $p : (isset($r->risiko) ? $r->risiko : '');
};

$labelFilter = [];
if (!empty($status_laksana)) {
    $labelFilter[] = 'Pelaksanaan: ' . $status_laksana;
}
if (!empty($status_verifikasi)) {
    $labelFilter[] = 'Verifikasi: ' . ($status_verifikasi === 'TANPA_RENCANA' ? 'Belum ada rencana' : $status_verifikasi);
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Perlakuan Risiko <?= (int) $tahun ?></title>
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
                <div class="judul">PERLAKUAN RISIKO</div>
                <div class="ket">
                    Level Current (residual) dibandingkan Level Controlled (target) sesuai opsi perlakuan risiko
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
                <th style="width:3%">No</th>
                <th style="width:8%">ID Risiko</th>
                <th style="width:16%">Deskripsi Risiko</th>
                <th style="width:10%">Level Risiko<br>Current<br>(P &times; D &mdash; Level)</th>
                <th style="width:10%">Level Risiko<br>Controlled<br>(Target)</th>
                <th style="width:10%">Opsi Perlakuan Risiko</th>
                <th style="width:19%">Rencana Aksi Perlakuan Risiko</th>
                <th style="width:10%">Output / Hasil</th>
                <th style="width:7%">Jadwal Implementasi</th>
                <th style="width:7%">Penanggung Jawab</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$daftar) : ?>
                <tr>
                    <td colspan="10" class="c">Tidak ada rencana perlakuan yang cocok dengan filter.</td>
                </tr>
            <?php endif; ?>
            <?php $no = 0;
            foreach ($daftar as $r) : $no++; ?>
                <?php $tanpa = !isset($r->id_perlakuan) || !$r->id_perlakuan; ?>
                <tr>
                    <td class="c"><?= $no ?></td>
                    <td class="c"><?= html_escape($r->kode_risiko ?? '') ?></td>
                    <td>
                        <?= $teks($deskripsi($r)) ?>
                        <?php if (!empty($r->nama_bagian)) : ?>
                            <br><small><em><?= html_escape($r->nama_bagian) ?></em></small>
                        <?php endif; ?>
                    </td>
                    <td class="c">
                        <?php if (isset($r->nilai_residual) && $r->nilai_residual !== null) : ?>
                            <strong><?= isset($r->residual_l) && $r->residual_l !== null ? (int) $r->residual_l : '?' ?> &times; <?= isset($r->residual_d) && $r->residual_d !== null ? (int) $r->residual_d : '?' ?> = <?= (int) $r->nilai_residual ?></strong><br>
                            <?= $badgeLevel($r->level_residual ?? '') ?>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td class="c">
                        <?php if (!$tanpa && isset($r->target_nilai) && $r->target_nilai !== null && (int) $r->target_nilai > 0) : ?>
                            <strong><?= (int) $r->target_l ?> &times; <?= (int) $r->target_d ?> = <?= (int) $r->target_nilai ?></strong><br>
                            <?= $badgeLevel($r->target_level ?? '') ?>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td class="c">
                        <?php if (!$tanpa && !empty($r->strategi)) : ?>
                            <strong><?= html_escape($r->strategi) ?></strong><br>
                            <small><?= html_escape(isset($strategi[$r->strategi]) ? $strategi[$r->strategi] : '') ?></small>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($tanpa) : ?>
                            <em>Belum ada rencana</em>
                        <?php else : ?>
                            <?= $teks($r->uraian_tindakan ?? '') ?>
                        <?php endif; ?>
                    </td>
                    <td><?= (!$tanpa) ? $teks($r->output_hasil ?? '') : '&mdash;' ?></td>
                    <td class="c">
                        <?php if (!$tanpa && (!empty($r->jadwal_mulai) || !empty($r->jadwal_selesai))) : ?>
                            <?= html_escape($r->jadwal_mulai ?: '-') ?><br>s/d<br><?= html_escape($r->jadwal_selesai ?: '-') ?>
                        <?php else : ?>
                            &mdash;
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if (!$tanpa) : ?>
                            <?= $teks($r->nama_pic ?? ($r->id_pic ?? '')) ?>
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

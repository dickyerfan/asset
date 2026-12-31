<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= html_escape($title) ?></title>
    <style>
        @page { margin: 18mm 16mm 18mm 16mm; }
        body { font-family: Arial, Helvetica, sans-serif; font-size: 10px; color: #111; line-height: 1.45; }
        .header { border-bottom: 3px double #000; padding-bottom: 6px; margin-bottom: 10px; }
        .header table { width: 100%; border-collapse: collapse; }
        .header td { vertical-align: middle; padding: 0; border: 0; }
        .header td.logo { width: 70px; text-align: left; }
        .header .org { font-size: 15px; font-weight: bold; letter-spacing: .5px; line-height: 1.15; }
        .header .org-2 { font-size: 14px; font-weight: bold; letter-spacing: .5px; line-height: 1.15; }
        .judul { text-align: center; margin: 12px 0 14px; }
        .judul h4 { margin: 0; font-size: 13px; text-decoration: underline; }
        .judul p { margin: 3px 0 0; font-size: 10px; }
        .identitas { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        .identitas td { padding: 2px 4px; vertical-align: top; font-size: 10px; }
        .identitas td.label { width: 120px; font-weight: bold; }
        h5 { font-size: 11px; margin: 14px 0 5px; padding: 4px 6px; background: #e9ecef; border-left: 4px solid #343a40; }
        .isi { text-align: justify; margin: 0 0 8px; white-space: pre-line; }
        table.data { width: 100%; border-collapse: collapse; margin: 4px 0 10px; }
        table.data th, table.data td { border: 1px solid #555; padding: 3px 4px; font-size: 9px; vertical-align: top; }
        table.data th { background: #f1f3f5; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .ttd { width: 100%; margin-top: 28px; page-break-inside: avoid; }
        .ttd td { width: 50%; text-align: center; font-size: 10px; vertical-align: bottom; }
        .ttd .ruang { height: 55px; }
        .ttd .nama { font-weight: bold; text-decoration: underline; }
        .small { font-size: 8.5px; color: #444; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>

<div class="header">
    <table>
        <tr>
            <td class="logo">
                <img src="<?= logo_pdf_data_uri() ?>" alt="Logo" style="height:52px;">
            </td>
            <td>
                <div class="org">PERUMDAM IJEN TIRTA</div>
                <div class="org-2">Bondowoso</div>
            </td>
        </tr>
    </table>
</div>

<div class="judul">
    <h4><?= html_escape($title) ?></h4>
    <?php if ($laporan->jenis_laporan === 'Tahunan') : ?>
        <p>Tahun <?= (int) $laporan->tahun ?> &middot; <?= html_escape($nama_unit) ?></p>
    <?php else : ?>
        <p>Periode <?= html_escape($triwulan) ?> Tahun <?= (int) $laporan->tahun ?> &middot; <?= html_escape($nama_unit) ?></p>
    <?php endif; ?>
</div>

<table class="identitas">
    <tr>
        <td class="label">Jenis Laporan</td><td>: <?= html_escape($laporan->jenis_laporan) ?></td>
        <td class="label">Status</td><td>: <?= html_escape($laporan->status) ?></td>
    </tr>
    <tr>
        <td class="label">Cakupan</td><td>: <?= html_escape($nama_unit) ?></td>
        <td class="label"><?= ($laporan->jenis_laporan === 'Tahunan') ? 'Tahun' : 'Triwulan' ?></td><td>: <?= ($laporan->jenis_laporan === 'Tahunan') ? (int) $laporan->tahun : html_escape($triwulan) ?></td>
    </tr>
    <tr>
        <td class="label">Disahkan Oleh</td><td>: <?= html_escape($laporan->disahkan_oleh ?: '-') ?></td>
        <td class="label">Tanggal Sah</td><td>: <?= html_escape($laporan->tanggal_sahkan ?: '-') ?></td>
    </tr>
</table>

<?php
$bagian = [
    'Ringkasan Eksekutif'        => $laporan->ringkasan_eksekutif,
    'Latar Belakang'             => $laporan->latar_belakang,
    'Tujuan Laporan'             => $laporan->tujuan_laporan,
    'Ruang Lingkup'              => $laporan->ruang_lingkup,
    'Rekap Inherent &amp; Residual' => $laporan->rekap_inherent_residual,
    'Catatan Peta Risiko'        => $laporan->catatan_peta_risiko,
    'Rekap Peluang'              => $laporan->rekap_peluang,
    'Evaluasi &amp; Tindak Lanjut'  => $laporan->evaluasi_tindak_lanjut,
    'Kesimpulan'                 => $laporan->kesimpulan,
    'Rencana Tindak Lanjut'      => $laporan->rencana_tindak_lanjut,
    'Sumber / Catatan Kaki'      => $laporan->sumber_catatan,
];
foreach ($bagian as $judul => $isi) :
    if (trim((string) $isi) === '') {
        continue;
    }
?>
    <h5><?= $judul ?></h5>
    <div class="isi"><?= nl2br(html_escape($isi)) ?></div>
<?php endforeach; ?>

<h5>Lampiran &mdash; Prioritas Risiko Residual</h5>
<table class="data">
    <thead>
        <tr>
            <th style="width:28px">No</th>
            <th style="width:78px">Kode</th>
            <th>Peristiwa Risiko</th>
            <th style="width:48px">Skor</th>
            <th style="width:80px">Level</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($data['ringkasan']['prioritas'])) : ?>
            <tr><td colspan="5" class="text-center">Belum ada risiko dengan skor residual.</td></tr>
        <?php endif; ?>
        <?php foreach ($data['ringkasan']['prioritas'] as $i => $r) : ?>
            <tr>
                <td class="text-center"><?= $i + 1 ?></td>
                <td><?= html_escape($r->kode_risiko) ?></td>
                <td><?= html_escape(!empty($r->peristiwa_risiko) ? $r->peristiwa_risiko : $r->risiko) ?></td>
                <td class="text-center"><?= (int) $r->nilai_residual ?></td>
                <td><?= html_escape($r->level_residual) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h5>Lampiran &mdash; Register &amp; Analisis Risiko</h5>
<table class="data">
    <thead>
        <tr>
            <th style="width:28px">No</th>
            <th style="width:72px">Kode</th>
            <th>Peristiwa Risiko</th>
            <th style="width:78px">Unit</th>
            <th style="width:48px">Inherent</th>
            <th style="width:48px">Residual</th>
            <th style="width:60px">Level</th>
            <th style="width:62px">Keputusan</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($data['daftar'])) : ?>
            <tr><td colspan="8" class="text-center">Belum ada risiko.</td></tr>
        <?php endif; ?>
        <?php foreach ($data['daftar'] as $i => $r) : ?>
            <tr>
                <td class="text-center"><?= $i + 1 ?></td>
                <td><?= html_escape($r->kode_risiko) ?></td>
                <td><?= html_escape(!empty($r->peristiwa_risiko) ? $r->peristiwa_risiko : $r->risiko) ?></td>
                <td><?= html_escape($r->nama_bagian ?: '-') ?></td>
                <td class="text-center"><?= $r->nilai_inherent !== null ? (int) $r->nilai_inherent : '-' ?></td>
                <td class="text-center"><?= $r->nilai_residual !== null ? (int) $r->nilai_residual : '-' ?></td>
                <td><?= html_escape($r->level_residual ?: '-') ?></td>
                <td><?= html_escape($r->keputusan ?: '-') ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h5>Lampiran &mdash; Perlakuan Risiko</h5>
<table class="data">
    <thead>
        <tr>
            <th style="width:28px">No</th>
            <th style="width:72px">Kode</th>
            <th style="width:55px">Strategi</th>
            <th>Uraian Tindakan</th>
            <th style="width:80px">PIC</th>
            <th style="width:65px">Jadwal</th>
            <th style="width:65px">Status</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($data['perlakuan'])) : ?>
            <tr><td colspan="7" class="text-center">Belum ada rencana perlakuan.</td></tr>
        <?php endif; ?>
        <?php foreach ($data['perlakuan'] as $i => $p) : ?>
            <tr>
                <td class="text-center"><?= $i + 1 ?></td>
                <td><?= html_escape($p->kode_risiko) ?></td>
                <td><?= html_escape($p->strategi) ?></td>
                <td><?= html_escape($p->uraian_tindakan ?: '-') ?></td>
                <td><?= html_escape($p->nama_pic ?: '-') ?></td>
                <td class="text-center"><?= html_escape($p->jadwal_selesai ?: '-') ?></td>
                <td><?= html_escape($p->status_laksana) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<h5>Lampiran &mdash; Monitoring Perlakuan Risiko <?= ($laporan->jenis_laporan === 'Tahunan') ? '(Tahunan)' : '(Triwulan)' ?></h5>
<table class="data">
    <thead>
        <tr>
            <th style="width:24px">No</th>
            <th style="width:62px">Kode</th>
            <th>Peristiwa Risiko</th>
            <th style="width:54px">Skor Lama&rarr;Baru</th>
            <th style="width:52px">Tren</th>
            <th style="width:58px">Kontrol Efektif</th>
            <th style="width:70px">Status</th>
            <th>Hasil Monitoring / Sebab Perubahan</th>
            <th style="width:50px">Reassess</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($data['monitoring'])) : ?>
            <tr><td colspan="9" class="text-center">Belum ada catatan monitoring pada periode ini.</td></tr>
        <?php endif; ?>
        <?php foreach ($data['monitoring'] as $i => $m) : ?>
            <?php
            $skorLama = (isset($m->nilai_lama) && $m->nilai_lama !== null && $m->nilai_lama !== '') ? (int) $m->nilai_lama : '-';
            $skorBaru = (isset($m->nilai_baru) && $m->nilai_baru !== null && $m->nilai_baru !== '') ? (int) $m->nilai_baru : '-';
            $peristiwa = !empty($m->peristiwa_risiko) ? $m->peristiwa_risiko : (isset($m->risiko) ? $m->risiko : '-');
            $hasilMon = trim((string) ($m->hasil_monitoring ?: ''));
            $sebab = trim((string) ($m->sebab_perubahan ?: ''));
            $isiMon = $hasilMon;
            if ($sebab !== '') {
                $isiMon .= ($isiMon !== '' ? "\n" : '') . 'Sebab: ' . $sebab;
            }
            ?>
            <tr>
                <td class="text-center"><?= $i + 1 ?></td>
                <td><?= html_escape($m->kode_risiko) ?></td>
                <td><?= html_escape($peristiwa) ?></td>
                <td class="text-center"><?= $skorLama ?>&rarr;<?= $skorBaru ?></td>
                <td class="text-center"><?= html_escape($m->perubahan ?: '-') ?></td>
                <td class="text-center"><?= html_escape($m->kontrol_masih_efektif ?: '-') ?></td>
                <td><?= html_escape($m->status_tindakan ?: '-') ?></td>
                <td><?= nl2br(html_escape($isiMon !== '' ? $isiMon : '-')) ?></td>
                <td class="text-center"><?= !empty($m->perlu_reassess) ? 'Ya' : 'Tidak' ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<table class="ttd">
    <tr>
        <td>
            Disusun oleh,<br>
            <strong>Pemilik Risiko</strong><br>
            <?= html_escape($nama_unit) ?>
            <div class="ruang"></div>
            <?php if (!empty($ttd_pemilik)) : ?>
                <span class="nama"><?= html_escape($ttd_pemilik->nama_petugas ?: '..............................') ?></span><br>
                <span class="small"><?= !empty($ttd_pemilik->nik) ? 'NIK ' . html_escape($ttd_pemilik->nik) : '' ?></span>
            <?php else : ?>
                <u>..............................</u>
            <?php endif; ?>
        </td>
        <td>
            Mengetahui,<br>
            <strong>Direktur</strong><br>
            Perumdam Ijen Tirta
            <div class="ruang"></div>
            <?php if (!empty($ttd_direktur)) : ?>
                <span class="nama"><?= html_escape($ttd_direktur->nama_petugas ?: '..............................') ?></span><br>
                <span class="small"><?= !empty($ttd_direktur->jabatan_ttd) ? html_escape($ttd_direktur->jabatan_ttd) : '' ?></span>
            <?php else : ?>
                <u>..............................</u>
            <?php endif; ?>
        </td>
    </tr>
</table>

<p class="small" style="margin-top: 50px;">
    Dokumen ini Dicetak <?= (new DateTime('now', new DateTimeZone('Asia/Jakarta')))->format('d/m/Y H:i') ?> WIB.
</p>

</body>
</html>

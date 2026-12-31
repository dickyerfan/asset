<?php
/**
 * PDF satu evaluasi UPK (dipakai detail dashboard dan laporan bulanan).
 * Variabel: $evaluasi, $kategori, $riwayat, $nama_bulan, $judul, $subjudul.
 */
$h = $evaluasi['header'];
$status_label = [
    'DRAFT'     => 'Draft',
    'SUBMITTED' => 'Menunggu Review',
    'REVISION'  => 'Revisi',
    'APPROVED'  => 'Disetujui',
];
$fmt = function ($v, $satuan = '') {
    if ($v === null || $v === '') {
        return '-';
    }
    if ($satuan === 'Rp') {
        return 'Rp ' . number_format((float) $v, 0, ',', '.');
    }
    if ($satuan === '%' || strpos($satuan, 'm3') === 0) {
        return number_format((float) $v, 2, ',', '.');
    }
    return number_format((float) $v, 0, ',', '.');
};

$this->load->view('monev/pdf_header', ['judul' => $judul, 'subjudul' => $subjudul]);
?>

<table class="ringkas">
    <tr>
        <td>
            <span class="label">Status Evaluasi</span>
            <span class="nilai"><?= isset($status_label[$h->status]) ? $status_label[$h->status] : $h->status; ?></span>
        </td>
        <td>
            <span class="label">Skor Kinerja</span>
            <span class="nilai"><?= $evaluasi['skor'] === null ? '-' : number_format($evaluasi['skor'], 2, ',', '.'); ?></span>
            <span class="muted"><?= html_escape($kategori['label']); ?></span>
        </td>
        <td>
            <span class="label">Indikator Terisi</span>
            <span class="nilai"><?= html_escape($evaluasi['lengkap']); ?></span>
        </td>
        <td>
            <span class="label">Disubmit</span>
            <span class="nilai" style="font-size:9px;"><?= $h->tgl_submit ? date('d/m/Y H:i', strtotime($h->tgl_submit)) : '-'; ?></span>
        </td>
    </tr>
</table>

<h5>Grafik Capaian per Indikator</h5>
<table class="chart">
    <?php foreach ($evaluasi['detail'] as $d) :
        $capaian = $d->capaian === null ? null : (float) $d->capaian;
        $lebar = $capaian === null ? 0 : max(0, min(100, $capaian));
        $warna = $capaian === null ? '#adb5bd' : ($capaian >= 100 ? '#28a745' : ($capaian >= 90 ? '#ffc107' : '#dc3545'));
    ?>
        <tr>
            <td class="label"><?= html_escape($d->nama); ?></td>
            <td class="track">
                <div class="track-box"><div class="track-fill" style="width:<?= number_format($lebar, 2, '.', ''); ?>%; background:<?= $warna; ?>"></div></div>
            </td>
            <td class="value"><?= $capaian === null ? 'N/A' : number_format($capaian, 1, ',', '.') . '%'; ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<h5>Rincian Evaluasi</h5>
<table class="data">
    <thead>
        <tr>
            <th style="width:13%">Indikator</th>
            <th style="width:8%">Target</th>
            <th style="width:8%">Realisasi</th>
            <th style="width:7%">Selisih</th>
            <th style="width:6%">Capaian</th>
            <th style="width:7%">Status</th>
            <th style="width:18%">Analisis Penyebab</th>
            <th style="width:16%">Permasalahan</th>
            <th style="width:17%">Tindak Lanjut</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($evaluasi['detail'] as $d) : ?>
            <tr>
                <td>
                    <?= html_escape($d->nama); ?><br>
                    <span class="muted kecil"><?= html_escape($d->satuan); ?> - bobot <?= (float) $d->bobot; ?>%</span>
                </td>
                <td class="text-right"><?= $fmt($d->target, $d->satuan); ?></td>
                <td class="text-right"><?= $fmt($d->realisasi, $d->satuan); ?></td>
                <td class="text-right"><?= $fmt($d->selisih, $d->satuan); ?></td>
                <td class="text-right"><?= $d->capaian === null ? 'N/A' : number_format((float) $d->capaian, 2, ',', '.') . '%'; ?></td>
                <td class="text-center"><?= html_escape($d->status_indikator); ?></td>
                <td><?= $d->analisis ? nl2br(html_escape($d->analisis)) : '-'; ?></td>
                <td><?= $d->masalah ? nl2br(html_escape($d->masalah)) : '-'; ?></td>
                <td><?= $d->tindakan ? nl2br(html_escape($d->tindakan)) : '-'; ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($h->catatan_upk) : ?>
    <div class="catatan"><strong>Catatan UPK:</strong> <?= nl2br(html_escape($h->catatan_upk)); ?></div>
<?php endif; ?>

<?php if ($h->catatan_review) : ?>
    <div class="catatan">
        <strong>Catatan Reviewer (<?= html_escape($h->user_review ?: '-'); ?>):</strong>
        <?= nl2br(html_escape($h->catatan_review)); ?>
    </div>
<?php endif; ?>

<?php if (!empty($riwayat)) : ?>
    <h5>Riwayat Review</h5>
    <table class="data">
        <thead>
            <tr><th style="width:12%">Keputusan</th><th style="width:18%">Reviewer</th><th style="width:18%">Waktu</th><th>Catatan</th></tr>
        </thead>
        <tbody>
            <?php foreach ($riwayat as $r) : ?>
                <tr>
                    <td class="text-center"><?= $r->keputusan === 'APPROVE' ? 'Disetujui' : 'Revisi'; ?></td>
                    <td><?= html_escape($r->user_review); ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($r->created_at)); ?></td>
                    <td><?= $r->catatan ? nl2br(html_escape($r->catatan)) : '-'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

<?php $this->load->view('monev/pdf_footer'); ?>

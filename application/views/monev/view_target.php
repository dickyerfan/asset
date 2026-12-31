<?php
/**
 * Input target RKAP + realisasi per bulan.
 * Variabel: $tahun, $bulan, $nama_bulan, $indikator, $semua_unit, $upk_list,
 *           $id_upk, $upk, $target, $realisasi, $evaluasi, $kunci,
 *           $status_evaluasi, $terkunci_evaluasi,
 *           $dapat_ubah_target, $dapat_ubah_realisasi.
 */
$fmt_input = function ($v) {
    if ($v === null) {
        return '';
    }
    return rtrim(rtrim(number_format((float) $v, 4, '.', ''), '0'), '.');
};
$status_label = [
    'DRAFT'     => ['Draft', 'secondary'],
    'SUBMITTED' => ['Menunggu Review', 'info'],
    'REVISION'  => ['Revisi', 'warning'],
    'APPROVED'  => ['Disetujui', 'success'],
];
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <form method="get" action="<?= base_url('monev/target'); ?>" class="form-inline">
                    <?php if ($semua_unit) : ?>
                        <div class="form-group mr-2">
                            <label>UPK</label>
                            <select name="id_upk" class="form-control ml-1">
                                <option value="">-- pilih UPK --</option>
                                <?php foreach ($upk_list as $u) : ?>
                                    <option value="<?= (int) $u->id_bagian; ?>" <?= (int) $id_upk === (int) $u->id_bagian ? 'selected' : ''; ?>>
                                        <?= html_escape($u->nama_bagian); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    <?php endif; ?>
                    <div class="form-group mr-2">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control ml-1">
                            <?php foreach ($nama_bulan as $i => $label) : ?>
                                <option value="<?= (int) $i; ?>" <?= (int) $bulan === (int) $i ? 'selected' : ''; ?>>
                                    <?= html_escape($label); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mr-2">
                        <label>Tahun</label>
                        <input type="number" name="tahun" value="<?= (int) $tahun; ?>" class="form-control ml-1" style="width:110px;">
                    </div>
                    <button type="submit" class="neumorphic-button">Tampilkan</button>
                </form>
            </div>
            <div class="card-body">
                <?php if (!$upk) : ?>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-info-circle"></i> Pilih UPK terlebih dahulu untuk mengisi target dan realisasi.
                    </div>
                <?php else : ?>
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="mb-0">TARGET &amp; REALISASI <?= strtoupper(html_escape($upk->nama_bagian)); ?></h5>
                            <div class="text-muted"><?= html_escape($nama_bulan[$bulan]); ?> <?= (int) $tahun; ?></div>
                        </div>
                        <div>
                            <?php if ($evaluasi) :
                                $st = $status_label[$evaluasi['header']->status] ?? [$evaluasi['header']->status, 'secondary'];
                            ?>
                                <span class="badge badge-<?= $st[1]; ?>"><?= html_escape($st[0]); ?></span>
                            <?php endif; ?>
                            <?php if ($kunci) : ?>
                                <span class="badge badge-dark">Periode Dikunci</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if ($kunci) : ?>
                        <div class="alert alert-warning py-2 px-3 small">
                            <i class="fas fa-lock"></i> Periode ini sudah dikunci. Target dan realisasi tidak dapat diubah.
                        </div>
                    <?php elseif ($status_evaluasi === 'APPROVED') : ?>
                        <div class="alert alert-success py-2 px-3 small">
                            <i class="fas fa-check-circle"></i> Evaluasi periode ini sudah <strong>disetujui dan dikunci</strong>.
                            Target dan realisasi tidak dapat diubah lagi.
                        </div>
                    <?php elseif ($status_evaluasi === 'SUBMITTED') : ?>
                        <div class="alert alert-info py-2 px-3 small">
                            <i class="fas fa-hourglass-half"></i> Evaluasi periode ini sedang <strong>menunggu review</strong>.
                            Target dan realisasi tidak dapat diubah sampai ada keputusan reviewer.
                        </div>
                    <?php elseif (!$dapat_ubah_realisasi) : ?>
                        <div class="alert alert-light border py-2 px-3 small">
                            Target dapat diisi/diubah. Realisasi hanya dapat diisi pada periode yang dibuka untuk UPK
                            selama evaluasi masih Draft/Revisi.
                        </div>
                    <?php endif; ?>

                    <form method="post" action="<?= base_url('monev/target/simpan'); ?>">
                        <input type="hidden" name="tahun" value="<?= (int) $tahun; ?>">
                        <input type="hidden" name="bulan" value="<?= (int) $bulan; ?>">
                        <input type="hidden" name="id_upk" value="<?= (int) $id_upk; ?>">
                        <?php if ($dapat_ubah_realisasi) : ?>
                            <input type="hidden" name="isi_realisasi" value="1">
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table table-sm table-bordered align-middle">
                                <thead class="text-center">
                                    <tr>
                                        <th class="text-left" style="min-width:240px;">Indikator</th>
                                        <th style="width:180px;">Target RKAP</th>
                                        <th style="width:180px;">Realisasi</th>
                                        <th style="width:120px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($indikator as $ind) :
                                        $id_ind = (int) $ind->id_indikator;
                                        $row = null;
                                        if ($evaluasi) {
                                            foreach ($evaluasi['detail'] as $d) {
                                                if ((int) $d->id_indikator === $id_ind) {
                                                    $row = $d;
                                                    break;
                                                }
                                            }
                                        }
                                    ?>
                                        <tr>
                                            <td>
                                                <?= html_escape($ind->nama); ?><br>
                                                <small class="text-muted"><?= html_escape($ind->satuan); ?> &middot; bobot <?= (float) $ind->bobot; ?>%</small>
                                            </td>
                                            <td>
                                                <input type="text" inputmode="decimal" class="form-control form-control-sm text-right"
                                                    name="target[<?= $id_ind; ?>]"
                                                    value="<?= html_escape($fmt_input(isset($target[$id_ind]) ? $target[$id_ind] : null)); ?>"
                                                    <?= $dapat_ubah_target && !$kunci ? '' : 'readonly'; ?>>
                                            </td>
                                            <td>
                                                <input type="text" inputmode="decimal" class="form-control form-control-sm text-right"
                                                    name="realisasi[<?= $id_ind; ?>]"
                                                    value="<?= html_escape($fmt_input(isset($realisasi[$id_ind]) ? $realisasi[$id_ind] : null)); ?>"
                                                    <?= $dapat_ubah_realisasi ? '' : 'readonly'; ?>>
                                            </td>
                                            <td class="text-center">
                                                <?php if ($row && $row->status_indikator) : ?>
                                                    <span class="badge badge-light border"><?= html_escape($row->status_indikator); ?></span>
                                                <?php else : ?>
                                                    <span class="text-muted small">-</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <?php if ($dapat_ubah_target || $dapat_ubah_realisasi) : ?>
                            <div class="mt-2">
                                <button type="submit" class="neumorphic-button">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                                <small class="text-muted ml-2">
                                    Isi seluruh target bulan ini agar realisasi dapat disimpan.
                                    Angka boleh memakai titik ribuan (contoh: 36.000.000).
                                </small>
                            </div>
                        <?php endif; ?>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
</div>

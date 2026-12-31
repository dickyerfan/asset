<?php
/**
 * Raport pengisian UPK per periode.
 * Variabel: $tahun, $bulan, $nama_bulan, $filter, $baris, $rekap,
 *           $total_upk, $total_indikator, $status_label,
 *           $boleh_master, $boleh_target, $boleh_detail.
 */
$fmt_waktu = function ($v) {
    return $v ? date('d/m/Y H:i', strtotime($v)) : '-';
};
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <form method="get" action="<?= base_url('monev/master/raport'); ?>" class="form-inline">
                        <div class="form-group mr-2">
                            <label>Bulan</label>
                            <select name="bulan" class="form-control ml-1">
                                <?php foreach ($nama_bulan as $no => $label) : ?>
                                    <option value="<?= (int) $no; ?>" <?= (int) $bulan === (int) $no ? 'selected' : ''; ?>>
                                        <?= html_escape($label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mr-2">
                            <label>Tahun</label>
                            <input type="number" name="tahun" value="<?= (int) $tahun; ?>" class="form-control ml-1" style="width:110px;">
                        </div>
                        <div class="form-group mr-2">
                            <label>Status</label>
                            <select name="status" class="form-control ml-1">
                                <option value="">Semua</option>
                                <?php foreach ($status_label as $kode => $label) : ?>
                                    <option value="<?= $kode; ?>" <?= $filter === $kode ? 'selected' : ''; ?>>
                                        <?= html_escape($label[0]); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <button type="submit" class="neumorphic-button">Tampilkan</button>
                    </form>
                    <?php if (!empty($boleh_master)) : ?>
                        <a href="<?= base_url('monev/master'); ?>" class="btn btn-sm btn-outline-secondary mt-2 mt-md-0">
                            <i class="fas fa-arrow-left"></i> Master &amp; Periode
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <h5 class="mb-0">RAPORT PENGISIAN UPK</h5>
                    <div class="text-muted"><?= html_escape($nama_bulan[$bulan]); ?> <?= (int) $tahun; ?></div>
                </div>

                <div class="row">
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-danger"><i class="fas fa-times"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Belum Mengisi</span>
                                <span class="info-box-number"><?= (int) $rekap['BELUM']; ?> / <?= (int) $total_upk; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-bullseye"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Target Saja</span>
                                <span class="info-box-number"><?= (int) $rekap['TARGET']; ?> / <?= (int) $total_upk; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-secondary"><i class="fas fa-pen"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Draft / Revisi</span>
                                <span class="info-box-number"><?= (int) $rekap['DRAFT'] + (int) $rekap['REVISION']; ?> / <?= (int) $total_upk; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-hourglass-half"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Menunggu Review</span>
                                <span class="info-box-number"><?= (int) $rekap['SUBMITTED']; ?> / <?= (int) $total_upk; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Disetujui</span>
                                <span class="info-box-number"><?= (int) $rekap['APPROVED']; ?> / <?= (int) $total_upk; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-sm table-bordered table-hover align-middle">
                        <thead class="text-center">
                            <tr>
                                <th style="width:40px;">No</th>
                                <th class="text-left" style="min-width:200px;">UPK</th>
                                <th style="width:150px;">Target RKAP</th>
                                <th style="width:150px;">Realisasi</th>
                                <th style="width:140px;">Status</th>
                                <th style="width:130px;">Tgl Submit</th>
                                <th style="width:130px;">Tgl Review</th>
                                <th style="width:110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!$baris) : ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-3">
                                        Tidak ada UPK yang cocok dengan filter ini.
                                    </td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($baris as $i => $row) : ?>
                                <?php
                                $st = $status_label[$row['status']] ?? [$row['status'], 'secondary'];
                                $target_lengkap = $row['target_terisi'] >= $total_indikator && $total_indikator > 0;
                                ?>
                                <tr>
                                    <td class="text-center"><?= $i + 1; ?></td>
                                    <td><?= html_escape($row['nama_bagian']); ?></td>
                                    <td class="text-center">
                                        <?php if ($row['target_terisi'] <= 0) : ?>
                                            <span class="badge badge-danger">Belum</span>
                                        <?php else : ?>
                                            <span class="badge badge-<?= $target_lengkap ? 'success' : 'warning'; ?>">
                                                <?= (int) $row['target_terisi']; ?> / <?= (int) $total_indikator; ?>
                                            </span>
                                            <?php if (!$target_lengkap) : ?>
                                                <div><small class="text-muted">sebagian</small></div>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <?php if ($row['realisasi_terisi'] <= 0) : ?>
                                            <span class="text-muted">0 / <?= (int) $total_indikator; ?></span>
                                        <?php else : ?>
                                            <span class="badge badge-<?= $row['realisasi_terisi'] >= $total_indikator ? 'success' : 'info'; ?>">
                                                <?= (int) $row['realisasi_terisi']; ?> / <?= (int) $total_indikator; ?>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= $st[1]; ?>"><?= html_escape($st[0]); ?></span>
                                    </td>
                                    <td class="text-center"><small><?= $fmt_waktu($row['tgl_submit']); ?></small></td>
                                    <td class="text-center"><small><?= $fmt_waktu($row['tgl_review']); ?></small></td>
                                    <td class="text-center">
                                        <?php if (!empty($boleh_target)) : ?>
                                            <a href="<?= base_url('monev/target?tahun=' . (int) $tahun . '&bulan=' . (int) $bulan . '&id_upk=' . (int) $row['id_upk']); ?>"
                                                class="btn btn-xs btn-outline-primary" title="Lihat target &amp; realisasi">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        <?php endif; ?>
                                        <?php if (!empty($boleh_detail) && $row['id_evaluasi']) : ?>
                                            <a href="<?= base_url('monev/dashboard/detail/' . (int) $row['id_evaluasi']); ?>"
                                                class="btn btn-xs btn-outline-secondary" title="Detail evaluasi">
                                                <i class="fas fa-search"></i>
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <small class="text-muted">
                    Target RKAP dihitung dari jumlah indikator aktif yang sudah diisi pada periode ini.
                    Realisasi dihitung dari detail evaluasi yang terisi. Status "Target Saja" berarti
                    UPK sudah mengisi target tetapi belum menyimpan realisasi.
                </small>
            </div>
        </div>
    </div>
</section>
</div>

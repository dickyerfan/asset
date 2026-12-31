<?php
$status_badge = $status_label;
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <form method="get" action="<?= base_url('monev/review'); ?>" class="form-inline">
                    <div class="form-group mr-2">
                        <label>Bulan</label>
                        <select name="bulan" class="form-control ml-1">
                            <option value="">Semua</option>
                            <?php foreach ($nama_bulan as $no => $label) : ?>
                                <option value="<?= $no; ?>" <?= (int) $bulan === (int) $no ? 'selected' : ''; ?>><?= $label; ?></option>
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
                            <?php foreach ($status_badge as $kode => $label) : ?>
                                <option value="<?= $kode; ?>" <?= $status === $kode ? 'selected' : ''; ?>><?= $label[0]; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="neumorphic-button">Tampilkan</button>
                </form>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-info"><i class="fas fa-hourglass-half"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Menunggu Review</span>
                                <span class="info-box-number"><?= (int) $rekap['SUBMITTED']; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-warning"><i class="fas fa-undo"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Revisi</span>
                                <span class="info-box-number"><?= (int) $rekap['REVISION']; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-success"><i class="fas fa-check"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Disetujui</span>
                                <span class="info-box-number"><?= (int) $rekap['APPROVED']; ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3 col-6">
                        <div class="info-box">
                            <span class="info-box-icon bg-secondary"><i class="fas fa-pen"></i></span>
                            <div class="info-box-content">
                                <span class="info-box-text">Draft</span>
                                <span class="info-box-number"><?= (int) $rekap['DRAFT']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-sm table-bordered" id="contoh2">
                        <thead>
                            <tr class="text-center">
                                <th>Periode</th>
                                <th>UPK</th>
                                <th>Status</th>
                                <th>Disubmit</th>
                                <th>Catatan UPK</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftar)) : ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Tidak ada data pada filter ini.</td>
                                </tr>
                            <?php endif; ?>
                            <?php foreach ($daftar as $ev) : ?>
                                <tr>
                                    <td><?= $nama_bulan[(int) $ev->bulan]; ?> <?= (int) $ev->tahun; ?></td>
                                    <td><?= html_escape($ev->nama_bagian); ?></td>
                                    <td class="text-center">
                                        <span class="badge badge-<?= $status_badge[$ev->status][1]; ?>"><?= $status_badge[$ev->status][0]; ?></span>
                                    </td>
                                    <td><small><?= $ev->tgl_submit ? date('d/m/Y H:i', strtotime($ev->tgl_submit)) : '-'; ?></small></td>
                                    <td><small><?= html_escape($ev->catatan_upk ?: '-'); ?></small></td>
                                    <td class="text-center">
                                        <a href="<?= base_url('monev/dashboard/detail/' . $ev->id_evaluasi); ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-search"></i> Periksa
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

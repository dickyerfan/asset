<?php
$status_badge = $status_label;
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <form method="get" action="<?= base_url('monev/evaluasi'); ?>" class="form-inline">
                        <?php if ($semua_unit) : ?>
                            <div class="form-group mr-2">
                                <label>UPK</label>
                                <select name="id_upk" class="form-control ml-1">
                                    <option value="">Semua UPK</option>
                                    <?php foreach ($upk_list as $upk) : ?>
                                        <option value="<?= (int) $upk->id_bagian; ?>" <?= (int) $id_upk === (int) $upk->id_bagian ? 'selected' : ''; ?>>
                                            <?= html_escape($upk->nama_bagian); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        <?php endif; ?>
                        <div class="form-group mr-2">
                            <label>Bulan</label>
                            <select name="bulan" class="form-control ml-1">
                                <option value="">Semua</option>
                                <?php foreach ($nama_bulan as $no => $label) : ?>
                                    <option value="<?= $no; ?>" <?= (int) $bulan_terpilih === (int) $no ? 'selected' : ''; ?>><?= $label; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mr-2">
                            <label>Tahun</label>
                            <input type="number" name="tahun" value="<?= (int) $tahun; ?>" class="form-control ml-1" style="width:110px;">
                        </div>
                        <button type="submit" class="neumorphic-button">Filter</button>
                    </form>
                    <div class="mt-2 mt-md-0">
                        <?php if ($bulan_terpilih && $id_upk && !in_array($this->session->userdata('bagian'), ['Publik', 'Langgan'], true)) : ?>
                            <a href="<?= base_url('monev/evaluasi/input?tahun=' . $tahun . '&bulan=' . $bulan_terpilih . '&id_upk=' . $id_upk); ?>" style="text-decoration:none ;" class="neumorphic-button">
                                <i class="fas fa-edit"></i> Input Evaluasi
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-sm table-bordered" id="contoh2">
                    <thead>
                        <tr class="text-center">
                            <th>Periode</th>
                            <th>UPK</th>
                            <th>Status</th>
                            <th>Disubmit</th>
                            <th>Direview</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($daftar)) : ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Belum ada evaluasi pada filter ini.</td>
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
                                <td><small><?= $ev->tgl_review ? date('d/m/Y H:i', strtotime($ev->tgl_review)) : '-'; ?></small></td>
                                <td class="text-center">
                                    <a href="<?= base_url('monev/dashboard/detail/' . $ev->id_evaluasi); ?>" class="btn btn-sm btn-info">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <?php if (in_array($ev->status, ['DRAFT', 'REVISION'], true) && !in_array($this->session->userdata('bagian'), ['Publik', 'Langgan'], true)) : ?>
                                        <a href="<?= base_url('monev/evaluasi/input?tahun=' . $ev->tahun . '&bulan=' . $ev->bulan . '&id_upk=' . $ev->id_upk); ?>" class="btn btn-sm btn-primary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
</div>
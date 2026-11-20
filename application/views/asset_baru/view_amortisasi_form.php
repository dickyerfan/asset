<?php
$angka = function ($nilai) {
    if ($nilai === '' || $nilai === null) {
        return '';
    }

    return ab_angka($nilai, 0);
};
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold"><?= html_escape($judul_form) ?></h5>
                    <a href="<?= base_url('asset_baru/amortisasi') ?>" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <form action="<?= $aksi ?>" method="post">
                <div class="card-body">
                    <div class="alert alert-info ab-kecil">
                        <i class="fas fa-info-circle"></i>
                        Amortisasi memakai garis lurus: tarif tahunan dibulatkan ke bawah, berhenti pada umur,
                        dan menyisakan Rp1 nilai buku.
                    </div>

                    <div class="row">
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nama Amortisasi <span class="text-danger">*</span></label>
                                <input type="text" name="nama_amortisasi" value="<?= html_escape($amortisasi->nama_amortisasi) ?>" class="form-control" required maxlength="255">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>UPK <span class="text-danger">*</span></label>
                                <select name="upk" class="form-control" required>
                                    <option value="">-- pilih UPK --</option>
                                    <?php foreach ($upk as $u) : ?>
                                        <option value="<?= html_escape($u) ?>" <?= (string) $amortisasi->upk === (string) $u ? 'selected' : '' ?>><?= html_escape($u) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Perolehan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" value="<?= html_escape(substr((string) $amortisasi->tanggal, 0, 10)) ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Persediaan / Lepas</label>
                                <input type="date" name="tanggal_persediaan" value="<?= html_escape(substr((string) $amortisasi->tanggal_persediaan, 0, 10)) ?>" class="form-control">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Rupiah <span class="text-danger">*</span></label>
                                <input type="text" name="rupiah" value="<?= html_escape($angka($amortisasi->rupiah)) ?>" class="form-control text-right" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control" required>
                                    <option value="1" <?= (int) $amortisasi->status === 1 ? 'selected' : '' ?>>Aktif</option>
                                    <option value="2" <?= (int) $amortisasi->status === 2 ? 'selected' : '' ?>>Dilepas</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Umur (tahun) <span class="text-danger">*</span></label>
                                <input type="number" min="1" name="umur" value="<?= html_escape($amortisasi->umur) ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Persen Susut (% / tahun) <span class="text-danger">*</span></label>
                                <input type="text" name="persen_susut" value="<?= html_escape($amortisasi->persen_susut) ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>No Bukti GD</label>
                                <input type="text" name="no_bukti_gd" value="<?= html_escape($amortisasi->no_bukti_gd) ?>" class="form-control" maxlength="20">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>No Bukti VCH</label>
                                <input type="text" name="no_bukti_vch" value="<?= html_escape($amortisasi->no_bukti_vch) ?>" class="form-control" maxlength="20">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                    <a href="<?= base_url('asset_baru/amortisasi') ?>" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>
</div>

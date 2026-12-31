<?php
$total_bobot = 0;
foreach ($indikator as $ind) {
    $total_bobot += (float) $ind->bobot;
}
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="d-flex justify-content-end mb-2">
            <a href="<?= base_url('monev/master/raport'); ?>" class="neumorphic-button">
                <i class="fas fa-clipboard-list"></i> Raport Pengisian UPK
            </a>
        </div>

        <div class="row">
            <div class="col-lg-7">
                <div class="card card-outline card-primary shadow">
                    <div class="card-header">
                        <h6 class="mb-0">Bobot Indikator</h6>
                    </div>
                    <form method="post" action="<?= base_url('monev/master/simpan_bobot'); ?>">
                        <input type="hidden" name="tahun" value="<?= (int) $tahun; ?>">
                        <div class="card-body table-responsive">
                            <table class="table table-sm table-bordered">
                                <thead>
                                    <tr class="text-center">
                                        <th>Indikator</th>
                                        <th>Kategori</th>
                                        <th>Jenis</th>
                                        <th style="width:110px;">Bobot (%)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($indikator as $ind) : ?>
                                        <tr>
                                            <td><?= html_escape($ind->nama); ?><br><small class="text-muted"><?= html_escape($ind->satuan); ?></small></td>
                                            <td class="text-center"><?= html_escape($ind->kategori); ?></td>
                                            <td class="text-center"><?= $ind->jenis_penilaian; ?></td>
                                            <td>
                                                <input type="number" step="0.01" min="0" class="form-control form-control-sm text-right input-bobot" name="bobot[<?= (int) $ind->id_indikator; ?>]" value="<?= (float) $ind->bobot; ?>">
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-right">Total</th>
                                        <th class="text-right" id="total-bobot"><?= number_format($total_bobot, 2, ',', '.'); ?>%</th>
                                    </tr>
                                </tfoot>
                            </table>
                            <small class="text-muted">Total bobot harus tepat 100% agar skor dan peringkat sebanding antar-UPK.</small>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="neumorphic-button"><i class="fas fa-save"></i> Simpan Bobot</button>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Kunci Periode <?= (int) $tahun; ?></h6>
                    </div>
                    <div class="card-body table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr class="text-center">
                                    <th>Bulan</th>
                                    <th>Status</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($nama_bulan as $no => $label) : ?>
                                    <?php
                                    $row = isset($periode[$no]) ? $periode[$no] : null;
                                    $status = $row ? $row->status : 'BUKA';
                                    ?>
                                    <tr>
                                        <td><?= $label; ?></td>
                                        <td class="text-center">
                                            <span class="badge badge-<?= $status === 'KUNCI' ? 'dark' : 'success'; ?>"><?= $status; ?></span>
                                        </td>
                                        <td><small><?= $row ? html_escape($row->keterangan) : '-'; ?></small></td>
                                        <td>
                                            <form method="post" action="<?= base_url('monev/master/simpan_periode'); ?>" class="form-inline">
                                                <input type="hidden" name="tahun" value="<?= (int) $tahun; ?>">
                                                <input type="hidden" name="bulan" value="<?= $no; ?>">
                                                <input type="hidden" name="status" value="<?= $status === 'KUNCI' ? 'BUKA' : 'KUNCI'; ?>">
                                                <input type="text" name="keterangan" class="form-control form-control-sm mr-1" placeholder="Keterangan" style="width:130px;">
                                                <button type="submit" class="btn btn-sm btn-<?= $status === 'KUNCI' ? 'success' : 'dark'; ?>">
                                                    <?= $status === 'KUNCI' ? 'Buka' : 'Kunci'; ?>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card card-outline card-primary shadow">
                    <div class="card-header">
                        <h6 class="mb-0">Konfigurasi Penilaian</h6>
                    </div>
                    <form method="post" action="<?= base_url('monev/master/simpan_konfigurasi'); ?>">
                        <input type="hidden" name="tahun" value="<?= (int) $tahun; ?>">
                        <div class="card-body">
                            <div class="form-group">
                                <label>Capaian minimal Tercapai (%)</label>
                                <input type="number" step="0.01" name="threshold_tercapai" class="form-control" value="<?= html_escape(isset($konfigurasi['threshold_tercapai']) ? $konfigurasi['threshold_tercapai'] : 100); ?>">
                            </div>
                            <div class="form-group">
                                <label>Capaian minimal Perlu Perhatian (%)</label>
                                <input type="number" step="0.01" name="threshold_perhatian" class="form-control" value="<?= html_escape(isset($konfigurasi['threshold_perhatian']) ? $konfigurasi['threshold_perhatian'] : 90); ?>">
                            </div>
                            <div class="form-group">
                                <label>Batas maksimum capaian untuk skor (%)</label>
                                <input type="number" step="0.01" name="cap_capaian" class="form-control" value="<?= html_escape(isset($konfigurasi['cap_capaian']) ? $konfigurasi['cap_capaian'] : 100); ?>">
                            </div>
                            <div class="form-group">
                                <label>Toleransi selisih total PDF</label>
                                <input type="number" step="0.01" name="total_toleransi" class="form-control" value="<?= html_escape(isset($konfigurasi['total_toleransi']) ? $konfigurasi['total_toleransi'] : 0.05); ?>">
                            </div>
                            <div class="form-group">
                                <label>Wajib analisis</label>
                                <select name="wajib_analisis" class="form-control">
                                    <option value="0" <?= (isset($konfigurasi['wajib_analisis']) && $konfigurasi['wajib_analisis'] == '0') ? 'selected' : ''; ?>>Hanya indikator tidak tercapai</option>
                                    <option value="1" <?= (isset($konfigurasi['wajib_analisis']) && $konfigurasi['wajib_analisis'] == '1') ? 'selected' : ''; ?>>Semua indikator</option>
                                </select>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="neumorphic-button"><i class="fas fa-save"></i> Simpan Konfigurasi</button>
                        </div>
                    </form>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">Catatan</h6>
                    </div>
                    <div class="card-body small text-muted">
                        <p class="mb-1">Skor = Σ (bobot × capaian dibatasi) / Σ bobot indikator yang memiliki capaian.</p>
                        <p class="mb-1">Indikator tanpa target/realisasi bernilai N/A dan tidak dihitung.</p>
                        <p class="mb-0">Indikator negatif (penutupan, pencabutan) memakai target sebagai batas maksimum; realisasi di atas batas tidak pernah dianggap tercapai.</p>
                    </div>
                </div>

                <div class="card card-outline card-secondary shadow">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-history"></i> Jejak Aktivitas Terakhir</h6>
                    </div>
                    <div class="card-body table-responsive p-0">
                        <table class="table table-sm table-bordered table-striped mb-0">
                            <thead>
                                <tr class="text-center">
                                    <th>Waktu</th>
                                    <th>Pengguna</th>
                                    <th>Aksi</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($log as $l) : ?>
                                    <tr>
                                        <td class="text-nowrap small"><?= date('d-m-Y H:i:s', strtotime($l->waktu)); ?></td>
                                        <td><?= html_escape($l->pengguna); ?></td>
                                        <td class="text-center"><span class="badge badge-dark border"><?= html_escape($l->aksi); ?></span></td>
                                        <td class="small"><?= html_escape($l->keterangan); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                <?php if (empty($log)) : ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">Belum ada aktivitas.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var inputs = document.querySelectorAll('.input-bobot');

        function total() {
            var t = 0;
            inputs.forEach(function(i) {
                t += parseFloat(i.value) || 0;
            });
            var sel = document.getElementById('total-bobot');
            if (sel) sel.textContent = t.toLocaleString('id-ID', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + '%';
        }
        inputs.forEach(function(i) {
            i.addEventListener('input', total);
        });
        total();
    });
</script>
</div>
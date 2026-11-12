<?php

/**
 * Salin (rollover) kerangka siklus manrisk ke tahun berikutnya.
 *
 * Variabel:
 *   $dari, $ke, $ringkasan_dari, $ringkasan_ke, $sudah_ada,
 *   $daftar_tahun, $tahun_aktif
 */
$item = [
    'lingkup'          => 'Dokumen lingkup',
    'objektif'         => 'Objektif RKAP',
    'register'         => 'Risk register',
    'relasi_objektif'  => 'Relasi risiko &rarr; objektif',
    'relasi_proses'    => 'Relasi risiko &rarr; proses',
    'appetite'         => 'Risk appetite',
    'checklist_target' => 'Target checklist',
];

$opsiDari = isset($daftar_tahun) && is_array($daftar_tahun) ? $daftar_tahun : [];
if (!in_array((int) $dari, $opsiDari, true)) {
    $opsiDari[] = (int) $dari;
}
sort($opsiDari);

$opsiKe = [];
for ($i = (int) $dari; $i <= (int) $dari + 5; $i++) {
    $opsiKe[] = $i;
}
for ($i = (int) date('Y'); $i <= (int) date('Y') + 5; $i++) {
    $opsiKe[] = $i;
}
$opsiKe[] = (int) $ke;
$opsiKe = array_values(array_unique(array_filter($opsiKe, function ($t) {
    return (int) $t >= 2027;
})));
sort($opsiKe);
?>
<section class="content">
    <div class="container-fluid">

        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="row align-items-center mb-2">
            <div class="col-md-8">
                <h4 class="mb-0"><?= strtoupper($title) ?></h4>
                <small class="text-muted">
                    Menyalin <strong>kerangka siklus</strong> (lingkup, objektif, register, relasi,
                    appetite, target checklist) ke tahun baru. Hasil analisa, evaluasi, perlakuan,
                    dan monitoring tahun lama tetap menjadi histori dan tidak disalin.
                </small>
            </div>
            <div class="col-md-4 text-md-right">
                <a href="<?= base_url('manrisk/pengaturan') ?>" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Pengaturan
                </a>
            </div>
        </div>

        <!-- ============== 1. PILIH TAHUN ============== -->
        <div class="card card-outline card-primary">
            <div class="card-header"><strong><i class="fas fa-calendar-alt"></i> 1. Pilih Tahun Sumber &amp; Tujuan</strong></div>
            <div class="card-body">
                <form method="get" action="<?= base_url('manrisk/salin_tahun') ?>" class="form-inline">
                    <div class="form-group mr-3 mb-2">
                        <label for="dari" class="mr-2">Dari tahun</label>
                        <select name="dari" id="dari" class="form-control">
                            <?php foreach ($opsiDari as $th) : ?>
                                <option value="<?= (int) $th ?>" <?= (int) $th === (int) $dari ? 'selected' : '' ?>><?= (int) $th ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group mr-3 mb-2">
                        <label for="ke" class="mr-2">Ke tahun</label>
                        <select name="ke" id="ke" class="form-control">
                            <?php foreach ($opsiKe as $th) : ?>
                                <option value="<?= (int) $th ?>" <?= (int) $th === (int) $ke ? 'selected' : '' ?>><?= (int) $th ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-outline-primary mb-2">
                        <i class="fas fa-search"></i> Tampilkan Pratinjau
                    </button>
                </form>
                <small class="text-muted d-block mt-2">
                    Tahun aktif saat ini: <strong><?= (int) $tahun_aktif ?></strong>.
                    Tahun tujuan harus belum memiliki data agar tidak menimpa histori.
                </small>
            </div>
        </div>

        <!-- ============== 2. PRATINJAU ============== -->
        <div class="row">
            <div class="col-lg-6">
                <div class="card card-outline card-info h-100">
                    <div class="card-header">
                        <strong><i class="fas fa-clipboard-check"></i> Isi tahun <?= (int) $dari ?></strong>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-bordered mb-0">
                            <tbody>
                                <?php foreach ($item as $k => $label) : ?>
                                    <tr>
                                        <td><?= $label ?></td>
                                        <td class="text-right"><strong><?= (int) $ringkasan_dari[$k] ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card card-outline <?= $sudah_ada ? 'card-danger' : 'card-success' ?> h-100">
                    <div class="card-header">
                        <strong><i class="fas fa-bullseye"></i> Kondisi tahun <?= (int) $ke ?></strong>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm table-bordered mb-0">
                            <tbody>
                                <?php foreach ($item as $k => $label) : ?>
                                    <tr>
                                        <td><?= $label ?></td>
                                        <td class="text-right"><strong><?= (int) $ringkasan_ke[$k] ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer py-2">
                        <?php if ($sudah_ada) : ?>
                            <span class="text-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                                Tahun <?= (int) $ke ?> sudah berisi data. Salin tahun ditolak agar data lama tidak tertimpa.
                            </span>
                        <?php else : ?>
                            <span class="text-success">
                                <i class="fas fa-check-circle"></i>
                                Tahun <?= (int) $ke ?> masih kosong dan siap diisi hasil salinan.
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ============== 3. JALANKAN ============== -->
        <div class="card card-outline card-primary">
            <div class="card-header"><strong><i class="fas fa-copy"></i> 2. Jalankan Salin Tahun</strong></div>
            <div class="card-body">
                <?php if ($sudah_ada || (int) $dari === (int) $ke || (int) $ringkasan_dari['register'] + (int) $ringkasan_dari['objektif'] + (int) $ringkasan_dari['lingkup'] === 0) : ?>
                    <div class="alert alert-warning mb-0">
                        <i class="fas fa-info-circle"></i>
                        <?php if ((int) $dari === (int) $ke) : ?>
                            Tahun sumber dan tujuan sama. Pilih tahun tujuan yang berbeda.
                        <?php elseif ($sudah_ada) : ?>
                            Tahun tujuan sudah berisi data. Pilih tahun lain atau kosongkan datanya terlebih dahulu.
                        <?php else : ?>
                            Tahun sumber belum memiliki data untuk disalin.
                        <?php endif; ?>
                    </div>
                <?php else : ?>
                    <?= form_open('manrisk/salin_tahun/proses', 'onsubmit="return confirm(\'Salin kerangka siklus tahun ' . (int) $dari . ' ke ' . (int) $ke . '? Tindakan ini membuat baris data baru.\');"') ?>
                    <input type="hidden" name="dari" value="<?= (int) $dari ?>">
                    <input type="hidden" name="ke" value="<?= (int) $ke ?>">

                    <div class="form-group">
                        <div class="custom-control custom-checkbox mb-2">
                            <input type="checkbox" class="custom-control-input" id="kosongkan_target" name="kosongkan_target" value="1" checked>
                            <label class="custom-control-label" for="kosongkan_target">
                                Kosongkan target RKAP tahun baru (isi manual)
                                <small class="text-muted d-block">
                                    Nilai target lama dipindahkan menjadi <em>baseline</em> tahun baru.
                                    Hapus centang bila ingin menyalin nilai target apa adanya.
                                </small>
                            </label>
                        </div>
                        <div class="custom-control custom-checkbox mb-2">
                            <input type="checkbox" class="custom-control-input" id="jadikan_aktif" name="jadikan_aktif" value="1" checked>
                            <label class="custom-control-label" for="jadikan_aktif">
                                Jadikan tahun <?= (int) $ke ?> sebagai tahun aktif
                            </label>
                        </div>
                        <div class="custom-control custom-checkbox mb-2">
                            <input type="checkbox" class="custom-control-input" id="kunci_sumber" name="kunci_sumber" value="1">
                            <label class="custom-control-label" for="kunci_sumber">
                                Kunci transaksi tahun <?= (int) $dari ?> setelah disalin
                                <small class="text-muted d-block">
                                    Mencegah perubahan pada tahun lama. Kunci dapat dibuka lagi di Pengaturan.
                                </small>
                            </label>
                        </div>
                    </div>

                    <div class="alert alert-info py-2">
                        <i class="fas fa-info-circle"></i>
                        Yang <strong>tidak</strong> disalin: analisa, evaluasi, perlakuan, monitoring,
                        riwayat skor, komunikasi, dan laporan tahun <?= (int) $dari ?>.
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-copy"></i> Salin <?= (int) $dari ?> &rarr; <?= (int) $ke ?>
                    </button>
                    <?= form_close() ?>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>
</div>
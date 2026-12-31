<?php
/**
 * Formulir tambah / ubah risiko.
 *
 * Pengisian kolom mengikuti ISO 31000:2018 Klausa 6.4 (identifikasi):
 * peristiwa, penyebab, konsekuensi (akibat), serta sasaran yang terpengaruh.
 */
$e = function ($k, $default = '') use ($risiko) {
    if ($risiko && isset($risiko->{$k}) && $risiko->{$k} !== null) {
        return set_value($k, $risiko->{$k});
    }
    return set_value($k, $default);
};
$isEdit = $risiko !== null;
$analisa = isset($analisa) ? $analisa : null;

/**
 * Nilai inherent berasal dari mri_analisa, bukan dari mri_register.
 * Dipisahkan dari $e agar tidak tertukar dengan kolom identifikasi.
 */
$eIn = function ($k, $default = '') use ($analisa) {
    if ($analisa && isset($analisa->{$k}) && $analisa->{$k} !== null && $analisa->{$k} !== '') {
        return set_value($k, $analisa->{$k});
    }
    return set_value($k, $default);
};

/** Peta level untuk pratinjau skor inherent di sisi klien. */
$petaJson = [];
foreach ($tingkat as $t) {
    $petaJson[] = [
        'nama'  => $t->nama_tingkat,
        'min'   => (int) $t->skor_min,
        'max'   => (int) $t->skor_max,
        'warna' => $t->warna,
        'aksi'  => $t->aksi,
    ];
}

/**
 * Nilai Sasaran/KPI saat ini (bisa dari data lama, bisa juga dari POST ulang
 * ketika validasi gagal). Dipakai untuk menebak apakah teksnya sama dengan
 * salah satu indikator Objektif RKAP, supaya dropdown bisa langsung terpilih.
 */
$sasaranNilai = (string) $e('sasaran_kpi');
$sasaranCocok = null;
foreach ($objektif_list as $o) {
    if ($sasaranNilai !== '' && $sasaranNilai === $o->indikator) {
        $sasaranCocok = (int) $o->id_objektif;
        break;
    }
}
$sasaranManual = ($sasaranNilai !== '' && $sasaranCocok === null);

/** Format angka target RKAP: 22.381.036.762 / 4,78 (tanpa nol berekor). */
$angkaRkap = function ($v) {
    $s = number_format((float) $v, 2, ',', '.');
    $s = rtrim(rtrim($s, '0'), ',');
    return $s === '' ? '0' : $s;
};
?>
<section class="content">
    <div class="container-fluid">

        <div class="card card-outline card-primary">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-<?= $isEdit ? 'edit' : 'plus' ?>"></i>
                    <?= strtoupper(html_escape($title)) ?>
                </h5>
            </div>

            <?= form_open('manrisk/register/form' . ($isEdit ? '/' . $risiko->id_register : ''), 'id="form-register"') ?>

            <?php if (validation_errors() || !empty($error_dampak)) : ?>
                <div class="card-body pb-0">
                    <div class="alert alert-danger mb-0">
                        <?= validation_errors() ?>
                        <?php if (!empty($error_dampak)) : ?>
                            <div><?= html_escape($error_dampak) ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card-body">

                <?php if (isset($status_inherent) && $status_inherent === 'DITOLAK') : ?>
                    <div class="callout callout-danger py-2">
                        <strong><i class="fas fa-exclamation-circle"></i> Verifikasi sebelumnya ditolak.</strong>
                        <div class="small mt-1">
                            Catatan Administrator:
                            <em><?= $analisa ? nl2br(html_escape($analisa->catatan_inherent ?: '-')) : '-' ?></em>
                        </div>
                        <div class="small mt-1">Perbaiki data di bawah, simpan, lalu ajukan verifikasi ulang dari halaman detail.</div>
                    </div>
                <?php elseif (isset($status_inherent) && $status_inherent === 'DRAFT' && $analisa) : ?>
                    <div class="callout callout-secondary py-2">
                        <small><i class="fas fa-info-circle"></i> Data masih <strong>draft</strong>. Setelah disimpan,
                            ajukan verifikasi dari halaman detail agar Administrator dapat memeriksa identifikasi + inherent.</small>
                    </div>
                <?php endif; ?>

                <!-- ================= IDENTIFIKASI ================= -->
                <h6 class="text-primary border-bottom pb-1 mb-3">
                    <i class="fas fa-id-card"></i> 1. Identifikasi
                </h6>

                <div class="form-row">
                    <div class="form-group col-md-2">
                        <label for="segmen">Kode Bidang <span class="text-danger">*</span></label>
                        <select name="segmen" id="segmen" class="form-control">
                            <?php
                            $segmenLabel = [
                                'OPR'  => 'Operasional', 'KEU'  => 'Keuangan', 'GOV'  => 'Governance',
                                'HR'   => 'SDM', 'IT'   => 'Teknologi Informasi', 'K3'   => 'K3',
                                'EXT'  => 'Eksternal', 'PEL'  => 'Pelanggan', 'REG'  => 'Regulasi',
                                'AMDK' => 'AMDK',
                            ];
                            foreach ($segmen_list as $s) : ?>
                                <option value="<?= html_escape($s) ?>" <?= $s === $segmen_terpilih ? 'selected' : '' ?>><?= html_escape($s) ?><?= isset($segmenLabel[$s]) ? ' / ' . html_escape($segmenLabel[$s]) : '' ?></option>
                            <?php endforeach; ?>
                            <?php if (!in_array($segmen_terpilih, $segmen_list, true)) : ?>
                                <option value="<?= html_escape($segmen_terpilih) ?>" selected><?= html_escape($segmen_terpilih) ?></option>
                            <?php endif; ?>
                        </select>
                    </div>
                    <div class="form-group col-md-1">
                        <label for="kode_urut">Urut <span class="text-danger">*</span></label>
                        <input type="number" name="kode_urut" id="kode_urut" class="form-control" min="1" value="<?= (int) $urut_terpilih ?>">
                        <small class="text-muted">Nomor dalam segmen.</small>
                    </div>
                    <div class="form-group col-md-2">
                        <label for="kode_risiko">Kode Risiko <span class="text-danger">*</span></label>
                        <input type="text" name="kode_risiko" id="kode_risiko"
                               class="form-control" maxlength="30" required
                               placeholder="RS.01.OPR.2027" value="<?= $e('kode_risiko', html_escape($saran_kode)) ?>">
                        <small class="text-muted">Terisi otomatis dari segmen + urut. Harus unik.</small>
                    </div>
                    <div class="form-group col-md-1">
                        <label for="tahun">Tahun <span class="text-danger">*</span></label>
                        <input type="number" name="tahun" id="tahun" class="form-control"
                               min="2027" max="2099" value="<?= $e('tahun', isset($tahun) ? (int) $tahun : 2027) ?>">
                        <small class="text-muted">Tahun anggaran.</small>
                    </div>
                    <div class="form-group col-md-1">
                        <label for="triwulan_awal">TW Awal</label>
                        <select name="triwulan_awal" id="triwulan_awal" class="form-control">
                            <?php for ($t = 1; $t <= 4; $t++) : ?>
                                <option value="<?= $t ?>" <?= (string) $e('triwulan_awal', 1) === (string) $t ? 'selected' : '' ?>><?= $t ?></option>
                            <?php endfor; ?>
                        </select>
                        <small class="text-muted">Mulai dipantau.</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="id_upk">Unit / Bagian <span class="text-danger">*</span></label>
                        <select name="id_upk" id="id_upk" class="form-control" required>
                            <option value="">— pilih unit —</option>
                            <?php foreach ($unit_list as $u) : ?>
                                <?php if (!$akses_semua && (!empty($unit_paksa) && (int) $u->id_bagian !== (int) $unit_paksa)) continue; ?>
                                <option value="<?= $u->id_bagian ?>"
                                    <?= (string) $e('id_upk', $akses_semua ? '' : (string) $unit_paksa) === (string) $u->id_bagian ? 'selected' : '' ?>>
                                    <?= html_escape($u->nama_bagian) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Pemilik risiko (risk owner).</small>
                    </div>
                    <div class="form-group col-md-2">
                        <label for="id_kategori">Kategori <span class="text-danger">*</span></label>
                        <select name="id_kategori" id="id_kategori" class="form-control" required>
                            <option value="">— pilih —</option>
                            <?php foreach ($kategori_list as $k) : ?>
                                <option value="<?= $k->id_kategori ?>"
                                        data-deskripsi="<?= html_escape(isset($k->deskripsi_kat) ? $k->deskripsi_kat : '') ?>"
                                        <?php
                                        $kodeBpkp = '';
                                        if (!empty($k->kode_legacy)) {
                                            $parts = explode(',', (string) $k->kode_legacy);
                                            $kodeBpkp = trim($parts[0]);
                                        }
                                        if ($kodeBpkp === '') {
                                            $kodeBpkp = isset($k->kode_kat) ? $k->kode_kat : '';
                                        }
                                        ?>
                                        data-kode="<?= html_escape($kodeBpkp) ?>"
                                        data-contoh="<?= html_escape(isset($k->contoh_kat) ? $k->contoh_kat : '') ?>"
                                        <?= (string) $e('id_kategori') === (string) $k->id_kategori ? 'selected' : '' ?>>
                                    <?php $kodeKat = isset($k->kode_kat) ? trim($k->kode_kat) : ''; ?>
                                    <?= $kodeKat !== '' ? html_escape($kodeKat) . ' — ' : '' ?><?= html_escape(!empty($k->nama_alias) ? $k->nama_alias : $k->nama_kat) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Beda dengan segmen kode.</small>
                    </div>
                </div>

                <!-- Keterangan singkat kategori mengikuti pilihan dropdown.
                     Bila dirasa membingungkan: hapus blok <p id="info-kategori"> ini
                     dan script "info-kategori" di bagian bawah berkas. -->
                <p class="small text-muted mb-2" id="info-kategori">
                    <i class="fas fa-tag"></i>
                    <span id="info-kategori-teks">Pilih kategori untuk melihat penjelasan singkatnya.</span>
                </p>

                <!-- Penjelasan kode risiko (IJT-SEG-NN).
                     Sengaja TIDAK memakai kelas .alert: templates/footer.php menghapus
                     semua elemen .alert secara otomatis setelah ~7 detik, sehingga
                     keterangan ini akan hilang sendiri. -->
                <div class="mb-3">
                    <a href="#penjelasan-kode" id="toggle-penjelasan-kode"
                       class="small font-weight-bold text-primary"
                       role="button" aria-expanded="false" aria-controls="penjelasan-kode"
                       style="text-decoration:none">
                        <i class="fas fa-info-circle"></i>
                        Apa arti kode risiko <code>KAT.NN.BIDANG.TAHUN</code>?
                        <i class="fas fa-chevron-down ml-1" id="chev-penjelasan-kode"></i>
                    </a>
                    <div class="collapse mt-2" id="penjelasan-kode">
                        <div class="border rounded bg-white small p-3">
                            <p class="mb-1">
                                <i class="fas fa-info-circle text-primary"></i>
                                <strong>Arti kode risiko:</strong>
                                <code>KAT.NN.BIDANG.TAHUN</code> &mdash;
                                <code>KAT</code> = kode kategori risiko (mengikuti dropdown Kategori),
                                <code>NN</code> = nomor urut 2 digit pada kategori &amp; bidang tersebut,
                                <code>BIDANG</code> = kode bidang/unit (mis. OPR, KEU, GOV),
                                <code>TAHUN</code> = tahun anggaran penilaian.
                            </p>
                            <p class="mb-1">
                                <strong>Segmen bukan turunan Kategori.</strong>
                                Pilih segmen sesuai <em>tema isi risiko</em>, bukan berdasarkan dropdown Kategori.
                                Contoh: segmen <code>GOV</code> bisa memuat kategori Strategic sekaligus Fraud.
                            </p>
                            <details>
                                <summary class="text-primary" style="cursor:pointer">Lihat arti tiap segmen</summary>
                                <div class="table-responsive mt-2">
                                    <table class="table table-sm table-bordered bg-white mb-0">
                                        <thead class="thead-light">
                                            <tr>
                                                <th style="width:90px">Segmen</th>
                                                <th style="width:190px">Arti</th>
                                                <th>Contoh isi risiko</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr><td><code>OPR</code></td><td>Operasional</td><td>gangguan produksi/distribusi, NRW, kontinuitas layanan</td></tr>
                                            <tr><td><code>KEU</code></td><td>Keuangan</td><td>piutang tak tertagih, likuiditas, penyalahgunaan anggaran</td></tr>
                                            <tr><td><code>GOV</code></td><td>Governance / tata kelola</td><td>konflik kepentingan, fraud, kelemahan pengawasan</td></tr>
                                            <tr><td><code>HR</code></td><td>SDM / Human Resources</td><td>kekurangan tenaga ahli, turnover, kompetensi</td></tr>
                                            <tr><td><code>IT</code></td><td>Teknologi Informasi</td><td>gangguan sistem billing, keamanan data, server down</td></tr>
                                            <tr><td><code>K3</code></td><td>Keselamatan &amp; Kesehatan Kerja</td><td>kecelakaan kerja, paparan bahan kimia, APD</td></tr>
                                            <tr><td><code>EXT</code></td><td>Eksternal</td><td>cuaca ekstrem, pemasok, kebijakan pemerintah</td></tr>
                                            <tr><td><code>PEL</code></td><td>Pelanggan</td><td>keluhan, pengaduan, kepuasan layanan</td></tr>
                                            <tr><td><code>REG</code></td><td>Regulasi / kepatuhan</td><td>perubahan aturan, sanksi, izin usaha</td></tr>
                                            <tr><td><code>AMDK</code></td><td>Unit usaha AMDK</td><td>risiko khusus lini Air Minum Dalam Kemasan</td></tr>
                                        </tbody>
                                    </table>
                                </div>
                                <p class="text-muted mt-2 mb-0">
                                    Daftar di atas adalah segmen yang sudah dipakai di data.
                                    Mengetik segmen baru akan menambah pilihan baru secara permanen,
                                    jadi gunakan yang sudah ada bila sesuai.
                                </p>
                            </details>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="id_lingkup">Lingkup / Unit Kerja</label>
                        <select name="id_lingkup" id="id_lingkup" class="form-control">
                            <option value="">— tanpa lingkup —</option>
                            <?php foreach ($lingkup_list as $l) : ?>
                                <option value="<?= $l->id_lingkup ?>" <?= (string) $e('id_lingkup') === (string) $l->id_lingkup ? 'selected' : '' ?>>
                                    <?= html_escape($l->nama_lingkup) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Dokumen lingkup yang berlaku; pilih yang berstatus FINAL.</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label class="d-block mb-1">Tipe Risiko <span class="text-danger">*</span></label>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipe_ancaman" name="tipe_risiko" value="Ancaman"
                                   class="custom-control-input" <?= $e('tipe_risiko', 'Ancaman') === 'Ancaman' ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="tipe_ancaman">Ancaman</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tipe_peluang" name="tipe_risiko" value="Peluang"
                                   class="custom-control-input" <?= $e('tipe_risiko') === 'Peluang' ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="tipe_peluang">Peluang</label>
                        </div>
                        <small class="text-muted d-block">Ancaman = efek negatif; Peluang = efek positif yang bisa dimanfaatkan.</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label class="d-block mb-1">Status Kendali</label>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="kendali_c" name="status_kendali" value="C"
                                   class="custom-control-input" <?= $e('status_kendali', 'UC') === 'C' ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="kendali_c">C — terkendali</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="kendali_uc" name="status_kendali" value="UC"
                                   class="custom-control-input" <?= $e('status_kendali') === 'UC' ? 'checked' : '' ?>>
                            <label class="custom-control-label" for="kendali_uc">UC — belum</label>
                        </div>
                        <small class="text-muted d-block">C = kendali sudah memadai; UC = belum ada/belum memadai.</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="status_risiko">Status Risiko</label>
                        <select name="status_risiko" id="status_risiko" class="form-control">
                            <?php foreach (['AKTIF', 'SELESAI', 'NONAKTIF'] as $s) : ?>
                                <option value="<?= $s ?>" <?= $e('status_risiko', 'AKTIF') === $s ? 'selected' : '' ?>><?= $s ?></option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">AKTIF = berjalan; SELESAI = ditutup; NONAKTIF = diarsipkan.</small>
                    </div>
                </div>

                <!-- ================= PERISTIWA, PENYEBAB & DAMPAK ================= -->
                <h6 class="text-primary border-bottom pb-1 mb-3 mt-3">
                    <i class="fas fa-exclamation-triangle"></i> 2. Peristiwa, Penyebab &amp; Dampak
                </h6>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="peristiwa_risiko">Peristiwa Risiko <span class="text-danger">*</span></label>
                        <textarea name="peristiwa_risiko" id="peristiwa_risiko" rows="2" class="form-control" required
                                  placeholder="mis. Kebocoran pipa di jalur distribusi utama"><?= html_escape($e('peristiwa_risiko')) ?></textarea>
                        <small class="text-muted">
                            <strong>Apa yang terjadi</strong> &mdash; bukan penyebab, bukan akibat.
                            Tulis ketidaksesuaian <em>kuantitas, kualitas, waktu,</em> atau <em>keamanan</em>.
                            Jangan menulis kebalikan sasaran (mis. <em>&ldquo;target tidak tercapai&rdquo;</em>).
                        </small>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="penyebab">Penyebab <span class="text-danger">*</span></label>
                        <textarea name="penyebab" id="penyebab" rows="2" class="form-control" required
                                  placeholder="mis. Pipa tua, tekanan tidak terkendali, inspeksi belum rutin"><?= html_escape($e('penyebab')) ?></textarea>
                        <small class="text-muted">
                            <strong>Mengapa bisa terjadi</strong> &mdash; akar masalah, bukan gejala.
                            Bila perlu tanyakan &ldquo;mengapa&rdquo; sampai akar penyebabnya (5 Why).
                        </small>
                    </div>
                </div>

                <div class="form-group">
                    <label>Dampak <span class="text-danger">*</span>
                        <small class="text-muted font-weight-normal">(boleh lebih dari satu)</small>
                    </label>
                    <div id="daftar-dampak">
                        <?php
                        $dampakAwal = [];
                        foreach ((array) $akibat as $a) {
                            $jenisAwal = isset($a->jenis) ? $a->jenis : '';
                            $dampakAwal[] = [
                                'jenis'  => in_array($jenisAwal, ['Finansial', 'Non-Finansial'], true) ? $jenisAwal : 'Non-Finansial',
                                'akibat' => isset($a->akibat) ? $a->akibat : '',
                            ];
                        }
                        if (!$dampakAwal) {
                            $dampakAwal[] = ['jenis' => 'Non-Finansial', 'akibat' => ''];
                        }
                        foreach ($dampakAwal as $d) : ?>
                            <div class="form-row dampak-baris mb-2">
                                <div class="col-md-3">
                                    <select name="jenis_akibat[]" class="form-control" aria-label="Jenis dampak">
                                        <option value="Non-Finansial" <?= $d['jenis'] === 'Non-Finansial' ? 'selected' : '' ?>>Non-Finansial</option>
                                        <option value="Finansial" <?= $d['jenis'] === 'Finansial' ? 'selected' : '' ?>>Finansial</option>
                                    </select>
                                </div>
                                <div class="col-md-8">
                                    <input type="text" name="akibat[]" class="form-control dampak-teks"
                                           placeholder="mis. Distribusi air terganggu"
                                           value="<?= html_escape($d['akibat']) ?>">
                                </div>
                                <div class="col-md-1 text-right">
                                    <button type="button" class="btn btn-outline-danger btn-sm hapus-dampak" title="Hapus dampak">&times;</button>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-primary" id="tambah-dampak">
                        <i class="fas fa-plus"></i> Tambah dampak
                    </button>
                    <small class="text-muted d-block mt-1">
                        Dampak = akibat bila peristiwa risiko benar-benar terjadi &mdash; keuangan,
                        reputasi, kinerja, atau keselamatan. Minimal satu.
                    </small>
                </div>

                <div class="form-group">
                    <label>Pernyataan Risiko
                        <small class="text-muted font-weight-normal">(disusun otomatis)</small>
                    </label>
                    <div id="rumusan_preview" class="border rounded bg-light p-3 text-dark">&mdash;</div>
                    <small class="text-muted">
                        Tidak perlu diketik. Sistem menyusun:
                        <em>&ldquo;Apabila {penyebab}, maka {peristiwa}, sehingga {dampak}.&rdquo;</em>
                    </small>
                </div>

                <!-- ================= KEGIATAN, TUJUAN & SASARAN ================= -->
                <h6 class="text-primary border-bottom pb-1 mb-3 mt-3">
                    <i class="fas fa-flag"></i> 3. Kegiatan, Tujuan &amp; Sasaran
                </h6>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="kegiatan">Kegiatan / Proses <span class="text-danger">*</span></label>
                        <input type="text" name="kegiatan" id="kegiatan" class="form-control" required
                               placeholder="mis. Produksi &amp; distribusi air dari 25 sumur bor"
                               value="<?= html_escape($e('kegiatan')) ?>">
                        <small class="text-muted">Kegiatan utama yang terkena risiko (kolom 2 Lampiran 2 BPKP).</small>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="tujuan_kegiatan">Tujuan Kegiatan <span class="text-danger">*</span></label>
                        <input type="text" name="tujuan_kegiatan" id="tujuan_kegiatan" class="form-control" required
                               placeholder="mis. Kontinuitas suplai air 24 jam terjamin"
                               value="<?= html_escape($e('tujuan_kegiatan')) ?>">
                        <small class="text-muted">
                            Hasil yang ingin dicapai/dijaga dari kegiatan tersebut (kolom 3).
                            Berbeda dari Sasaran / KPI yang berupa angka target.
                        </small>
                    </div>
                </div>

                <div class="form-group">
                    <label>Sasaran / KPI RKAP <span class="text-danger">*</span>
                        <small class="text-muted font-weight-normal">(diambil otomatis dari Objektif RKAP terkait di bawah)</small>
                    </label>
                    <input type="hidden" name="sasaran_kpi" id="sasaran_kpi" value="<?= html_escape($sasaranNilai) ?>">
                    <div id="sasaran_preview" class="border rounded bg-light p-2 small text-dark">
                        <?= $sasaranNilai !== '' ? html_escape($sasaranNilai) : '<span class="text-muted">Belum ada objektif terpilih.</span>' ?>
                    </div>
                    <small class="text-muted d-block mt-1">
                        Sasaran/KPI tidak lagi diketik manual: sistem mengambilnya dari
                        <strong>Objektif RKAP Terkait</strong> yang dicentang di bawah.
                        Centang minimal satu objektif agar sasaran terisi.
                    </small>
                </div>

                <!-- ================= TAUTAN ================= -->
                <h6 class="text-primary border-bottom pb-1 mb-3 mt-3">
                    <i class="fas fa-link"></i> 4. Tautan Proses &amp; Objektif
                </h6>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label>Proses Terkait (Risk Universe)</label>
                        <div class="border rounded p-2" style="max-height:260px;overflow-y:auto">
                            <?php foreach ($proses_list as $p) : ?>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" name="proses[]"
                                           id="proses_<?= (int) $p->id_proses ?>" value="<?= (int) $p->id_proses ?>"
                                           <?= in_array((int) $p->id_proses, array_map('intval', $proses_dipilih), true) ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="proses_<?= (int) $p->id_proses ?>">
                                        <strong><?= html_escape($p->kode_proses) ?></strong> — <?= html_escape($p->nama_proses) ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                            <?php if (!$proses_list) : ?>
                                <small class="text-muted">Belum ada data proses.</small>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">
                            Centang proses bisnis yang terkena dampak (boleh lebih dari satu).
                            Inilah "Risk Universe" yang dipakai saat pelaporan.
                        </small>
                    </div>

                    <div class="form-group col-md-6">
                        <label>Objektif RKAP Terkait</label>
                        <div class="border rounded p-2" style="max-height:260px;overflow-y:auto">
                            <?php foreach ($objektif_list as $o) : ?>
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" name="objektif[]"
                                           id="obj_<?= (int) $o->id_objektif ?>" value="<?= (int) $o->id_objektif ?>"
                                           data-indikator="<?= html_escape($o->indikator) ?>"
                                           <?= in_array((int) $o->id_objektif, array_map('intval', $objektif_dipilih), true) ? 'checked' : '' ?>>
                                    <label class="custom-control-label" for="obj_<?= (int) $o->id_objektif ?>">
                                        <?= html_escape($o->indikator) ?>
                                        <?php if ($o->nilai_rkap !== null) : ?>
                                            <small class="text-muted">(<?= html_escape($o->nilai_rkap) ?> <?= html_escape($o->satuan) ?>)</small>
                                        <?php endif; ?>
                                    </label>
                                </div>
                            <?php endforeach; ?>
                            <?php if (!$objektif_list) : ?>
                                <small class="text-muted">Belum ada objektif RKAP untuk tahun berjalan.</small>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted">
                            <strong>Wajib pilih minimal satu.</strong> Centang sasaran RKAP yang
                            terpengaruh risiko ini — inilah kaitan risiko &harr; sasaran.
                            Bila memilih dari dropdown Sasaran / KPI di atas, centangannya terisi otomatis.
                        </small>
                    </div>
                </div>

                <!-- ================= PENILAIAN AWAL (INHERENT) ================= -->
                <h6 class="text-primary border-bottom pb-1 mb-3 mt-3">
                    <i class="fas fa-tachometer-alt"></i> 5. Penilaian Awal (Inherent)
                </h6>

                <div class="form-row">
                    <div class="form-group col-md-3">
                        <label for="inherent_l">Likelihood Inherent <span class="text-danger">*</span></label>
                        <select name="inherent_l" id="inherent_l" class="form-control" required>
                            <option value="">— pilih —</option>
                            <?php
                            $ketL = [
                                1 => '1 — sangat jarang',
                                2 => '2 — jarang',
                                3 => '3 — kadang',
                                4 => '4 — sering',
                                5 => '5 — sangat sering',
                            ];
                            for ($i = 1; $i <= 5; $i++) :
                            ?>
                                <option value="<?= $i ?>" <?= (string) $eIn('inherent_l') === (string) $i ? 'selected' : '' ?>>
                                    <?= html_escape($ketL[$i]) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <small class="text-muted">Sebelum memperhitungkan kontrol.</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="inherent_d">Dampak Inherent <span class="text-danger">*</span></label>
                        <select name="inherent_d" id="inherent_d" class="form-control" required>
                            <option value="">— pilih —</option>
                            <?php
                            $ketD = [
                                1 => '1 — dapat diabaikan',
                                2 => '2 — kecil',
                                3 => '3 — sedang',
                                4 => '4 — besar',
                                5 => '5 — sangat besar',
                            ];
                            for ($i = 1; $i <= 5; $i++) :
                            ?>
                                <option value="<?= $i ?>" <?= (string) $eIn('inherent_d') === (string) $i ? 'selected' : '' ?>>
                                    <?= html_escape($ketD[$i]) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                        <small class="text-muted">Dampak terhadap sasaran bila risiko terjadi.</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Skor Inherent (L &times; D)</label>
                        <div class="form-control-plaintext font-weight-bold" id="kalk_inherent">—</div>
                        <div id="badge_inherent"></div>
                    </div>
                    <div class="form-group col-md-3">
                        <label>Tindakan yang Disarankan</label>
                        <div class="form-control-plaintext text-muted" id="aksi_inherent">—</div>
                    </div>
                </div>

                <div class="border rounded bg-light p-3 mb-0">
                    <small>
                        <strong>Inherent</strong> adalah skor risiko <em>sebelum</em> kontrol diperhitungkan.
                        Isian ini wajib agar risiko baru langsung memiliki nilai awal.
                        <strong>Residual</strong> (setelah kontrol) dan uraian kontrol diisi pada menu
                        <strong>Analisa Risiko</strong>, setelah kontrol dievaluasi.
                    </small>
                </div>

                <!-- ================= DETAIL TAMBAHAN (OPSIONAL) ================= -->
                <div class="mt-4">
                    <a href="#detail-tambahan" data-toggle="collapse" role="button" aria-expanded="false"
                       aria-controls="detail-tambahan" class="small font-weight-bold text-primary"
                       style="text-decoration:none">
                        <i class="fas fa-chevron-down"></i> Detail tambahan (opsional)
                    </a>
                    <div class="collapse mt-2" id="detail-tambahan">
                        <div class="border rounded p-3">
                            <div class="form-group">
                                <label for="sumber_risiko">Sumber Risiko Tambahan</label>
                                <input type="text" name="sumber_risiko" id="sumber_risiko" class="form-control"
                                       value="<?= html_escape($e('sumber_risiko')) ?>">
                                <small class="text-muted">
                                    Bukti atau rujukan yang mendasari risiko ini: riwayat kejadian, temuan audit,
                                    keluhan pelanggan, data tren. Contoh: <em>"Pemadaman listrik 3&times; dalam sebulan terakhir"</em>.
                                </small>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="indikator_emerging">Indikator Emerging</label>
                                    <input type="text" name="indikator_emerging" id="indikator_emerging" class="form-control"
                                           placeholder="mis. Perubahan regulasi air minum, tren kemarau panjang"
                                           value="<?= html_escape($e('indikator_emerging')) ?>">
                                    <small class="text-muted">
                                        Sinyal awal / peringatan dini atas perubahan yang <em>belum</em> menjadi
                                        risiko saat ini. Isi bila sudah terlihat tandanya; kosongkan bila belum ada.
                                    </small>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="asumsi_bias">Asumsi &amp; Bias</label>
                                    <input type="text" name="asumsi_bias" id="asumsi_bias" class="form-control"
                                           placeholder="mis. Genset diasumsikan selalu siap pakai"
                                           value="<?= html_escape($e('asumsi_bias')) ?>">
                                    <small class="text-muted">
                                        Asumsi yang dipakai saat menilai risiko dan bias yang mungkin muncul
                                        (mis. terlalu optimistis pada proyeksi).
                                    </small>
                                </div>
                            </div>
                            <div class="form-group mb-0">
                                <label for="keterangan">Catatan</label>
                                <textarea name="keterangan" id="keterangan" rows="2" class="form-control"><?= html_escape($e('keterangan')) ?></textarea>
                                <small class="text-muted">
                                    Catatan internal: prioritas, tindak lanjut, atau alasan khusus.
                                    Contoh: <em>"Prioritas tinggi — RKAP 2027 fokus efisiensi"</em>.
                                </small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ================= LEGENDA =================
                     Tanpa kelas .alert agar tidak ikut dihapus oleh footer.php. -->
                <div class="border rounded bg-light p-3 mb-0">
                    <strong>Skala risiko (<?= count($tingkat) ?> level):</strong>
                    <?php foreach ($tingkat as $t) : ?>
                        <span class="badge mr-1" style="background-color:<?= $t->warna ?>;color:#fff">
                            <?= html_escape($t->nama_tingkat) ?> <?= (int) $t->skor_min ?>&ndash;<?= (int) $t->skor_max ?>
                        </span>
                    <?php endforeach; ?>
                    <br>
                    <small>
                        Skor <strong>inherent</strong> diisi di formulir ini sebagai
                        <strong>Likelihood &times; Dampak</strong>. Skor <strong>residual</strong>
                        dihitung pada langkah Analisa setelah kontrol dinilai.
                        Data 2025&ndash;2026 tidak dimasukkan ke modul ini.
                    </small>
                </div>

            </div>

            <div class="card-footer">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="<?= $isEdit ? base_url('manrisk/register/detail/' . $risiko->id_register) : base_url('manrisk/register') ?>"
                   class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
            </div>

            <?= form_close() ?>
        </div>

    </div>
</section>
</div>

<script>
/* Tautan "Apa arti kode risiko" — buka/tutup panel penjelasan.
   Status terakhir diingat di localStorage supaya panel tidak menutup sendiri
   setelah beberapa waktu atau setelah halaman dimuat ulang. */
(function () {
    var tautan = document.getElementById('toggle-penjelasan-kode');
    var panel  = document.getElementById('penjelasan-kode');
    var chev   = document.getElementById('chev-penjelasan-kode');
    if (!tautan || !panel) return;

    var KUNCI = 'mri_penjelasan_kode_terbuka';

    function ikon(buka) {
        if (!chev) return;
        chev.classList.toggle('fa-chevron-down', !buka);
        chev.classList.toggle('fa-chevron-up', buka);
    }

    function setBuka(buka, simpan) {
        panel.classList.toggle('show', buka);
        tautan.setAttribute('aria-expanded', buka ? 'true' : 'false');
        ikon(buka);
        if (simpan) {
            try {
                window.localStorage.setItem(KUNCI, buka ? '1' : '0');
            } catch (e) {
                /* localStorage diblokir peramban: cukup diabaikan */
            }
        }
    }

    var tersimpan = null;
    try {
        tersimpan = window.localStorage.getItem(KUNCI);
    } catch (e) {
        /* abaikan */
    }
    setBuka(tersimpan === '1', false);

    tautan.addEventListener('click', function (e) {
        e.preventDefault();
        setBuka(!panel.classList.contains('show'), true);
    });
})();
</script>

<script>
/* Dropdown "Sasaran / KPI RKAP" -> isi otomatis teks sasaran dan centang
   Objektif RKAP yang sama. Teks tetap bisa disunting manual. */
(function () {
    var pilih = document.getElementById('sasaran_pilih');
    var teks  = document.getElementById('sasaran_kpi');
    if (!pilih || !teks) return;

    pilih.addEventListener('change', function () {
        var opt = pilih.options[pilih.selectedIndex];
        if (!opt) return;

        if (opt.value === '__manual') {
            teks.focus();
            return;
        }
        if (opt.value === '') {
            return; // placeholder: biarkan teks yang sudah ada
        }

        var indikator = opt.getAttribute('data-indikator') || '';
        if (indikator !== '') {
            teks.value = indikator;
        }

        var kotak = document.getElementById('obj_' + opt.value);
        if (kotak && !kotak.checked) {
            kotak.checked = true;
        }
    });
})();
</script>

<script>
/* Keterangan singkat kategori mengikuti pilihan dropdown (data dari
   mri_kategori_risiko: deskripsi_kat + contoh_kat). */
(function () {
    var pilih = document.getElementById('id_kategori');
    var teks  = document.getElementById('info-kategori-teks');
    if (!pilih || !teks) return;

    var BATAS = 180;

    function pendek(s) {
        s = (s || '').replace(/\s+/g, ' ').trim();
        return s.length > BATAS ? s.slice(0, BATAS).replace(/[\s,;:.]+$/, '') + '…' : s;
    }

    function tampil() {
        var opt = pilih.options[pilih.selectedIndex];
        if (!opt || !opt.value) {
            teks.textContent = 'Pilih kategori untuk melihat penjelasan singkatnya.';
            return;
        }
        var label = pendek(opt.text);
        var desc  = pendek(opt.getAttribute('data-deskripsi'));
        var contoh = pendek(opt.getAttribute('data-contoh'));

        var out = label;
        if (desc) out += ' — ' + desc;
        if (contoh) out += ' Contoh: ' + contoh + '.';
        teks.textContent = out;
    }

    pilih.addEventListener('change', tampil);
    tampil();
})();
</script>

<script>
(function () {
    var katSel = document.getElementById('id_kategori');
    var segmen = document.getElementById('segmen');
    var urut   = document.getElementById('kode_urut');
    var tahun  = document.getElementById('tahun');
    var kode   = document.getElementById('kode_risiko');
    var isEdit = <?= $isEdit ? 'true' : 'false' ?>;
    var touched = false;

    function pad(n) { return n < 10 ? '0' + n : String(n); }

    function susun() {
        // Saat membuka data lama, jangan menimpa kode yang sudah tersimpan.
        // Baru setelah pengguna mengubah segmen/urut, kode disusun ulang.
        if (isEdit && !touched) return;
        var k = 'RS';
        if (katSel && katSel.selectedOptions && katSel.selectedOptions[0]) {
            k = katSel.selectedOptions[0].getAttribute('data-kode') || k;
        }
        k = (k || 'RS').replace(/[^A-Za-z0-9]/g, '').toUpperCase() || 'RS';
        var s = segmen.value.replace(/[^A-Za-z0-9]/g, '').toUpperCase() || 'GEN';
        var u = parseInt(urut.value, 10);
        if (!u || u < 1) u = 1;
        var th = (tahun && tahun.value) ? tahun.value : '2027';
        kode.value = k + '.' + pad(u) + '.' + s + '.' + th;
    }

    if (katSel) katSel.addEventListener('change', function () { touched = true; susun(); });
    if (tahun) tahun.addEventListener('change', function () { touched = true; susun(); });
    segmen.addEventListener('change', function () {
        touched = true;
        // ambil nomor urut berikutnya dari server untuk segmen terpilih
        var s = segmen.value;
        var k = 'RS';
        if (katSel && katSel.selectedOptions && katSel.selectedOptions[0]) {
            k = katSel.selectedOptions[0].getAttribute('data-kode') || k;
        }
        var xhr = new XMLHttpRequest();
        xhr.open('GET', '<?= base_url('manrisk/register') ?>/saranKode/' + encodeURIComponent(s) + '?kat=' + encodeURIComponent(k), true);
        xhr.onload = function () {
            if (xhr.status === 200) {
                var m = /[A-Za-z0-9]+\.(\d+)/.exec(xhr.responseText);
                if (m) urut.value = parseInt(m[1], 10);
                susun();
            }
        };
        xhr.send();
        susun();
    });
    urut.addEventListener('input', function () { touched = true; susun(); });
    kode.addEventListener('input', function () { touched = true; });
    susun();
})();
</script>

<script>
/* Pratinjau skor inherent: L x D dan level dari mri_tingkat_risiko. */
(function () {
    var PETA = <?= json_encode($petaJson, JSON_UNESCAPED_UNICODE) ?>;
    var pL = document.getElementById('inherent_l');
    var pD = document.getElementById('inherent_d');
    var kalk = document.getElementById('kalk_inherent');
    var badge = document.getElementById('badge_inherent');
    var aksi = document.getElementById('aksi_inherent');
    if (!pL || !pD || !kalk || !badge || !aksi) return;

    function cariLevel(skor) {
        for (var i = 0; i < PETA.length; i++) {
            if (skor >= PETA[i].min && skor <= PETA[i].max) return PETA[i];
        }
        return null;
    }

    function gambar() {
        var l = parseInt(pL.value, 10);
        var d = parseInt(pD.value, 10);
        if (!l || !d) {
            kalk.textContent = '—';
            badge.innerHTML = '';
            aksi.textContent = '—';
            return;
        }
        var skor = l * d;
        kalk.innerHTML = l + ' &times; ' + d + ' = <strong>' + skor + '</strong>';
        var t = cariLevel(skor);
        if (t) {
            badge.innerHTML = '<span class="badge badge-pill px-3 py-2 mt-1" style="background-color:' +
                t.warna + ';color:#fff">' + t.nama + '</span>';
            aksi.textContent = t.aksi;
        } else {
            badge.innerHTML = '';
            aksi.textContent = '—';
        }
    }

    pL.addEventListener('change', gambar);
    pD.addEventListener('change', gambar);
    gambar();
})();
</script>

<script>
/* Dampak (bisa lebih dari satu) + pratinjau pernyataan risiko otomatis.
   Rumus sama dengan server: "Apabila {penyebab}, maka {peristiwa},
   sehingga {dampak1}, {dampak2}, dan {dampak terakhir}." */
(function () {
    var sebab = document.getElementById('penyebab');
    var kejadian = document.getElementById('peristiwa_risiko');
    var kotak = document.getElementById('rumusan_preview');
    var daftar = document.getElementById('daftar-dampak');
    var tambah = document.getElementById('tambah-dampak');
    if (!sebab || !kejadian || !kotak || !daftar) return;

    function bersih(s) {
        return (s || '').replace(/\s+/g, ' ').trim().replace(/[ .,;:]+$/, '');
    }

    function susun() {
        var p = bersih(sebab.value);
        var e = bersih(kejadian.value);
        var d = [];
        daftar.querySelectorAll('.dampak-teks').forEach(function (inp) {
            var t = bersih(inp.value);
            if (t) d.push(t);
        });
        if (!p || !e || !d.length) {
            kotak.textContent = '—';
            return;
        }
        var gabung = d.length === 1 ? d[0] : d.slice(0, -1).join(', ') + ', dan ' + d[d.length - 1];
        kotak.textContent = 'Apabila ' + p + ', maka ' + e + ', sehingga ' + gabung + '.';
    }

    function ikat(baris) {
        var inp = baris.querySelector('.dampak-teks');
        if (inp) inp.addEventListener('input', susun);
        var hapus = baris.querySelector('.hapus-dampak');
        if (hapus) hapus.addEventListener('click', function () {
            var semua = daftar.querySelectorAll('.dampak-baris');
            if (semua.length <= 1) {
                if (inp) inp.value = '';
                susun();
                return;
            }
            baris.parentNode.removeChild(baris);
            susun();
        });
    }

    daftar.querySelectorAll('.dampak-baris').forEach(ikat);

    if (tambah) tambah.addEventListener('click', function () {
        var contoh = daftar.querySelector('.dampak-baris');
        if (!contoh) return;
        var baru = contoh.cloneNode(true);
        var inp = baru.querySelector('.dampak-teks');
        if (inp) inp.value = '';
        var sel = baru.querySelector('select');
        if (sel) sel.selectedIndex = 0;
        daftar.appendChild(baru);
        ikat(baru);
        if (inp) inp.focus();
        susun();
    });

    sebab.addEventListener('input', susun);
    kejadian.addEventListener('input', susun);
    susun();
})();
</script>

<script>
(function () {
    var hidden = document.getElementById('sasaran_kpi');
    var preview = document.getElementById('sasaran_preview');
    if (!hidden || !preview) return;

    function sync() {
        var checked = document.querySelectorAll('input[name="objektif[]"]:checked');
        var final = [];
        checked.forEach(function (cb) {
            var ind = cb.getAttribute('data-indikator');
            if (ind && ind.trim() !== '') final.push(ind.trim());
        });
        hidden.value = final.join('; ');
        preview.innerHTML = final.length
            ? escapeHtml(final.join('; '))
            : '<span class="text-muted">Belum ada objektif terpilih.</span>';
    }

    function escapeHtml(s) {
        return s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    document.querySelectorAll('input[name="objektif[]"]').forEach(function (cb) {
        cb.addEventListener('change', sync);
    });
    sync();
})();
</script>

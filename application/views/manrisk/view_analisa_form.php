<?php

/**
 * Formulir analisis risiko: L x D inherent dan residual (ISO 31000 Klausa 6.4).
 *
 * Level ditentukan dari mri_tingkat_risiko, tidak di-hardcode di JavaScript —
 * peta band disuntikkan sebagai JSON sehingga keduanya tidak pernah berbeda.
 */
$a = $analisa;
// Baris parsial dari Register (inherent saja) belum dianggap "pernah diubah":
// yang ditampilkan di footer adalah waktu analisa lengkap terakhir.
$isEdit = $a !== null && $a->nilai_residual !== null;
$bolehResidual = !empty($boleh_residual);
$bolehAjukan = !empty($boleh_ajukan);
$bolehTarik = !empty($boleh_tarik);

$badgeVerif = function ($status) {
    $peta = [
        'DRAFT'     => ['secondary', 'Draft'],
        'DIAJUKAN'  => ['warning', 'Menunggu Verifikasi'],
        'DISETUJUI' => ['success', 'Disetujui'],
        'DITOLAK'   => ['danger', 'Ditolak'],
    ];
    if ($status === null || $status === '') {
        return '<span class="badge badge-secondary">Belum diajukan</span>';
    }
    $p = isset($peta[$status]) ? $peta[$status] : ['secondary', $status];
    return '<span class="badge badge-' . $p[0] . ' p-2">' . html_escape($p[1]) . '</span>';
};

$petaJson = [];
foreach ($tingkat as $t) {
    $petaJson[] = [
        'nama' => $t->nama_tingkat,
        'min'  => (int) $t->skor_min,
        'max'  => (int) $t->skor_max,
        'warna' => $t->warna,
        'aksi' => $t->aksi,
    ];
}

$e = function ($k, $default = '') use ($a) {
    if ($a && isset($a->{$k}) && $a->{$k} !== null) {
        return set_value($k, $a->{$k});
    }
    return set_value($k, $default);
};

/**
 * Nilai konteks untuk panel ringkasan di atas form.
 * Ditampilkan permanen supaya skor bisa dinilai tanpa membuka halaman lain.
 */
$kodeKat  = isset($risiko->kode_kat) ? trim((string) $risiko->kode_kat) : '';
$namaKat  = isset($risiko->nama_kat) ? trim((string) $risiko->nama_kat) : '';
$labelKat = ($kodeKat !== '' ? $kodeKat . ' — ' : '') . ($namaKat !== '' ? $namaKat : '—');
$twAwal   = (int) (isset($risiko->triwulan_awal) ? $risiko->triwulan_awal : 1);
if ($twAwal < 1 || $twAwal > 4) {
    $twAwal = 1;
}

$optL = function ($name, $current, $ro = false) {
    $ket = [
        1 => '1 — sangat jarang',
        2 => '2 — jarang',
        3 => '3 — kadang',
        4 => '4 — sering',
        5 => '5 — sangat sering',
    ];
    $html = '<select name="' . $name . '" id="' . $name . '" class="form-control form-control-sm" '
        . ($ro ? 'disabled' : 'required') . '>';
    for ($i = 1; $i <= 5; $i++) {
        $sel = ((string) $current === (string) $i) ? ' selected' : '';
        $html .= '<option value="' . $i . '"' . $sel . '>' . $ket[$i] . '</option>';
    }
    return $html . '</select>';
};
$optD = function ($name, $current, $ro = false) {
    $ket = [
        1 => '1 — dapat diabaikan',
        2 => '2 — kecil',
        3 => '3 — sedang',
        4 => '4 — besar',
        5 => '5 — sangat besar',
    ];
    $html = '<select name="' . $name . '" id="' . $name . '" class="form-control form-control-sm" '
        . ($ro ? 'disabled' : 'required') . '>';
    for ($i = 1; $i <= 5; $i++) {
        $sel = ((string) $current === (string) $i) ? ' selected' : '';
        $html .= '<option value="' . $i . '"' . $sel . '>' . $ket[$i] . '</option>';
    }
    return $html . '</select>';
};
?>
<section class="content">
    <div class="container-fluid">

        <div class="card card-outline card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calculator"></i> <?= strtoupper(html_escape($title)) ?></h5>
                <a href="<?= base_url('manrisk/analisa') ?>" class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
                <!-- <a href="<?= base_url('manrisk/register/detail/' . $risiko->id_register) ?>"
                   class="btn btn-sm btn-outline-secondary"><i class="fas fa-arrow-left"></i> Kembali</a> -->
            </div>

            <?= form_open('manrisk/analisa/isi/' . $risiko->id_register) ?>

            <?php if (validation_errors()) : ?>
                <div class="card-body pb-0">
                    <div class="border border-danger rounded text-danger bg-white p-2 mb-0"><?= validation_errors() ?></div>
                </div>
            <?php endif; ?>

            <div class="card-body">

                <div class="callout callout-<?= $status_residual === 'DISETUJUI' ? 'success' : ($status_residual === 'DITOLAK' ? 'danger' : ($status_residual === 'DIAJUKAN' ? 'warning' : 'secondary')) ?> py-2">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong>Verifikasi residual:</strong> <?= $badgeVerif($status_residual) ?>
                            <?php if ($status_residual === 'DIAJUKAN') : ?>
                                <small class="d-block mt-1">Menunggu keputusan Administrator. Residual terkunci sementara.</small>
                                <?php if ($a && !empty($a->diajukan_residual_at)) : ?>
                                    <small class="d-block text-muted">
                                        Diajukan <?= html_escape($a->diajukan_residual_at) ?>
                                        oleh <?= html_escape($a->diajukan_residual_by ?: '-') ?>.
                                    </small>
                                <?php endif; ?>
                                <?php if ($a && !empty($a->catatan_pengajuan_residual)) : ?>
                                    <small class="d-block text-muted">
                                        <strong>Catatan pengajuan:</strong> <?= nl2br(html_escape($a->catatan_pengajuan_residual)) ?>
                                    </small>
                                <?php endif; ?>
                            <?php elseif ($status_residual === 'DISETUJUI') : ?>
                                <small class="d-block mt-1">Residual sudah disetujui dan terkunci. Evaluasi risiko dapat dilakukan.</small>
                            <?php elseif ($status_residual === 'DITOLAK') : ?>
                                <small class="d-block mt-1 text-danger">
                                    Catatan: <?= $a ? nl2br(html_escape($a->catatan_residual ?: '-')) : '-' ?>
                                    &mdash; perbaiki lalu ajukan ulang.
                                </small>
                            <?php elseif ($bolehResidual) : ?>
                                <small class="d-block mt-1">Lengkapi kontrol dan residual, simpan, lalu ajukan verifikasi.</small>
                            <?php endif; ?>
                        </div>
                        <div>
                            <small class="text-muted">Inherent: <?= $badgeVerif($status_inherent) ?></small>
                        </div>
                    </div>
                </div>

                <!-- ============ KONTEKS ============
                     Tanpa kelas .alert: templates/footer.php menghapus semua
                     elemen .alert otomatis setelah ~7 detik, sehingga ringkasan
                     ini sebelumnya hilang sendiri. -->
                <div class="border rounded bg-light p-3 mb-3">
                    <div class="row">
                        <div class="col-md-3"><strong>Kode</strong><br><?= html_escape($risiko->kode_risiko) ?></div>
                        <div class="col-md-6"><strong>Risiko</strong><br><?= html_escape($risiko->risiko) ?></div>
                        <div class="col-md-3"><strong>Unit</strong><br><?= html_escape($risiko->nama_bagian) ?></div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-3"><strong>Kategori</strong><br><small><?= html_escape($labelKat) ?></small></div>
                        <div class="col-md-3"><strong>Tipe</strong><br><small><?= html_escape($risiko->tipe_risiko) ?></small></div>
                        <div class="col-md-3"><strong>Tahun / TW Awal</strong><br><small><?= (int) $risiko->tahun ?> / TW<?= $twAwal ?></small></div>
                        <div class="col-md-3">
                            <strong>Status Kendali</strong><br>
                            <small><?= $risiko->status_kendali === 'C' ? 'C — terkendali' : 'UC — belum terkendali' ?></small>
                        </div>
                    </div>
                    <div class="row mt-2">
                        <div class="col-md-6"><strong>Peristiwa</strong><br><small><?= html_escape($risiko->peristiwa_risiko) ?></small></div>
                        <div class="col-md-6"><strong>Penyebab</strong><br><small><?= html_escape($risiko->penyebab) ?></small></div>
                    </div>
                    <?php if (!empty($risiko->sasaran_kpi)) : ?>
                        <div class="row mt-2">
                            <div class="col-12"><strong>Sasaran / KPI</strong><br><small><?= html_escape($risiko->sasaran_kpi) ?></small></div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- ============ SKOR ============ -->
                <div class="row">
                    <!-- INHERENT -->
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100" style="border-color:#dc3545 !important">
                            <h6 class="text-danger mb-3">
                                <i class="fas fa-fire"></i> SEBELUM KONTROL &mdash; <em>Inherent</em>
                            </h6>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="inherent_l">Likelihood <span class="text-danger">*</span></label>
                                    <?= $optL('inherent_l', $e('inherent_l', 3), true) ?>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="inherent_d">Dampak <span class="text-danger">*</span></label>
                                    <?= $optD('inherent_d', $e('inherent_d', 3), true) ?>
                                </div>
                            </div>
                            <small class="text-muted d-block">Inherent diisi pada menu <strong>Register</strong> dan tidak dapat diubah di sini.</small>

                            <div class="text-center border-top pt-2">
                                <div class="display-4 mb-0" id="kalk_inherent">—</div>
                                <div id="badge_inherent"></div>
                                <small class="text-muted" id="aksi_inherent"></small>
                            </div>
                        </div>
                    </div>

                    <!-- RESIDUAL -->
                    <div class="col-md-6">
                        <div class="border rounded p-3 h-100" style="border-color:#007bff !important">
                            <h6 class="text-primary mb-3">
                                <i class="fas fa-shield-alt"></i> SETELAH KONTROL &mdash; <em>Residual</em>
                            </h6>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="residual_l">Likelihood <span class="text-danger">*</span></label>
                                    <?= $optL('residual_l', $e('residual_l', 2), !$bolehResidual) ?>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="residual_d">Dampak <span class="text-danger">*</span></label>
                                    <?= $optD('residual_d', $e('residual_d', 2), !$bolehResidual) ?>
                                </div>
                            </div>

                            <div class="text-center border-top pt-2">
                                <div class="display-4 mb-0" id="kalk_residual">—</div>
                                <div id="badge_residual"></div>
                                <small class="text-muted" id="aksi_residual"></small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ============ KONTROL ============
                     Urutan evaluasi kontrol (Formulir 3.a BPKP):
                     1) desain A/T — ada atau tidak pengendalian,
                     2) uraian kontrol (hanya bila Ada),
                     3) efektivitas TE/KE/E (hanya bila Ada).
                     Residual di panel skor di atas baru ditetapkan
                     setelah ketiga langkah ini dinilai. -->
                <?php
                $kontrolAdaTerpilih = trim((string) $e('kontrol_ada'));
                $tampilBlokKontrol  = $kontrolAdaTerpilih === 'Ada';
                ?>
                <h6 class="text-primary border-bottom pb-1 mb-3 mt-4">
                    <i class="fas fa-cogs"></i> Pengendalian yang Ada
                    <small class="text-muted font-weight-normal">— evaluasi kontrol sebelum residual ditetapkan</small>
                </h6>

                <div class="form-group">
                    <label class="d-block mb-1">1. Apakah sudah ada pengendalian atas risiko ini? <span class="text-danger">*</span></label>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="ka_ya" name="kontrol_ada" value="Ada" class="custom-control-input" <?= $kontrolAdaTerpilih === 'Ada' ? 'checked' : '' ?> <?= $bolehResidual ? '' : 'disabled' ?>>
                        <label class="custom-control-label" for="ka_ya">Ada</label>
                    </div>
                    <div class="custom-control custom-radio custom-control-inline">
                        <input type="radio" id="ka_tidak" name="kontrol_ada" value="Tidak" class="custom-control-input" <?= $kontrolAdaTerpilih === 'Tidak' ? 'checked' : '' ?> <?= $bolehResidual ? '' : 'disabled' ?>>
                        <label class="custom-control-label" for="ka_tidak">Tidak</label>
                    </div>
                    <small class="text-muted d-block">Desain: A = ada, T = tidak ada. Langkah 2 dan 3 hanya diisi bila memilih <strong>Ada</strong>.</small>
                </div>

                <div id="blok_kontrol_ada" style="display:<?= $tampilBlokKontrol ? '' : 'none' ?>">
                <div class="form-group">
                    <label for="kontrol_uraian">2. Uraian kontrol yang sudah ada <span class="text-danger">*</span></label>
                    <textarea name="kontrol_uraian" id="kontrol_uraian" rows="3" class="form-control" <?= $bolehResidual && $tampilBlokKontrol ? '' : 'disabled' ?> placeholder="Prosedur, sistem, atau mekanisme pengendalian yang sudah berjalan"><?= html_escape($e('kontrol_uraian')) ?></textarea>
                    <small class="text-muted d-block">Sebutkan prosedur/SOP/sistem yang benar-benar berjalan untuk menekan risiko ini.</small>
                </div>

                <div class="form-row">
                    <?php
                    // Efektivitas pengendalian (Formulir 3.a BPKP). Tidak ada
                    // pilihan bawaan: pengguna wajib menilai sendiri.
                    $efektivitas = trim((string) $e('kontrol_efektivitas'));
                    $pilihanEfektivitas = [
                        'TE' => 'Tidak Efektif (TE)',
                        'KE' => 'Kurang Efektif (KE)',
                        'E'  => 'Efektif (E)',
                    ];
                    ?>
                    <div class="form-group col-md-7">
                        <label class="d-block mb-1">3. Efektivitas Pengendalian <span class="text-danger">*</span></label>
                        <?php foreach ($pilihanEfektivitas as $kode => $label) : ?>
                            <div class="custom-control custom-radio custom-control-inline">
                                <input type="radio" id="ef_<?= $kode ?>" name="kontrol_efektivitas" value="<?= $kode ?>" class="custom-control-input" <?= $efektivitas === $kode ? 'checked' : '' ?> <?= $bolehResidual ? '' : 'disabled' ?>>
                                <label class="custom-control-label" for="ef_<?= $kode ?>"><?= $label ?></label>
                            </div>
                        <?php endforeach; ?>
                        <small class="text-muted d-block">TE = tidak efektif, KE = kurang efektif, E = efektif menurunkan risiko.</small>
                    </div>

                    <div class="form-group col-md-5">
                        <label for="id_risk_owner">Risk Owner</label>
                        <select name="id_risk_owner" id="id_risk_owner" class="form-control" <?= $bolehResidual ? '' : 'disabled' ?>>
                            <option value="">— belum ditetapkan —</option>
                            <?php foreach ($owner_list as $o) : ?>
                                <option value="<?= $o->id_risk_owner ?>" <?= (string) $e('id_risk_owner') === (string) $o->id_risk_owner ? 'selected' : '' ?>>
                                    <?= html_escape($o->nama_owner . ' — ' . $o->jabatan_owner) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                </div><!-- /#blok_kontrol_ada -->

                <small id="info_tanpa_kontrol" class="text-muted d-block mb-3" style="display:<?= $tampilBlokKontrol ? 'none' : '' ?>">
                    Tidak ada pengendalian: uraian dan efektivitas tidak perlu diisi. Residual ditetapkan dari kondisi tanpa pengendalian.
                </small>

                <!-- ============ RINGKASAN ============ -->
                <div class="form-group">
                    <label for="ringkasan">Ringkasan Analisis</label>
                    <textarea name="ringkasan" id="ringkasan" rows="2" class="form-control" <?= $bolehResidual ? '' : 'disabled' ?> placeholder="Penjelasan singkat mengapa skor dipilih"><?= html_escape($e('ringkasan')) ?></textarea>
                </div>

                <!-- ============ LEGENDA ============ -->
                <div class="card card-outline card-secondary mb-0">
                    <div class="card-header"><strong>Skala Skor (L &times; D)</strong></div>
                    <div class="card-body py-2">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Level</th>
                                    <th>Skor</th>
                                    <th>Arti</th>
                                    <th>Rekomendasi Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tingkat as $t) : ?>
                                    <tr>
                                        <td><span class="badge" style="background-color:<?= $t->warna ?>;color:#fff"><?= html_escape($t->nama_tingkat) ?></span></td>
                                        <td><?= (int) $t->skor_min ?>&ndash;<?= (int) $t->skor_max ?></td>
                                        <td><small><?= html_escape(preg_replace('/^\d+-[^:]*:\s*/', '', (string) $t->deskripsi)) ?></small></td>
                                        <td><small><?= html_escape($t->aksi) ?></small></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            <div class="card-footer">
                <?php if ($bolehResidual) : ?>
                    <?php if ($bolehAjukan) : ?>
                        <div class="form-group mb-2">
                            <label for="catatan_pengajuan" class="small mb-1">
                                Catatan pengajuan <span class="text-muted">(opsional)</span>
                            </label>
                            <textarea name="catatan_pengajuan" id="catatan_pengajuan" rows="2"
                                      class="form-control form-control-sm"
                                      placeholder="Mis. residual sudah dibahas dengan Risk Owner."></textarea>
                        </div>
                    <?php endif; ?>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Analisa</button>
                    <?php if ($bolehAjukan) : ?>
                        <button type="submit"
                                formaction="<?= base_url('manrisk/analisa/ajukanResidual/' . $risiko->id_register) ?>"
                                class="btn btn-success"
                                onclick="return confirm('Ajukan residual risiko ini untuk verifikasi Administrator? Selama menunggu, residual tidak dapat diubah.');">
                            <i class="fas fa-paper-plane"></i> Ajukan Verifikasi
                        </button>
                    <?php endif; ?>
                <?php else : ?>
                    <span class="badge badge-<?= $status_residual === 'DISETUJUI' ? 'success' : 'warning' ?> p-2">
                        <i class="fas fa-lock"></i>
                        <?= $status_residual === 'DISETUJUI'
                            ? 'Residual sudah diverifikasi — terkunci'
                            : ($status_residual === 'DIAJUKAN' ? 'Menunggu verifikasi Administrator' : 'Hanya baca') ?>
                    </span>
                    <?php if ($bolehTarik) : ?>
                        <form method="post" action="<?= base_url('manrisk/analisa/tarikResidual/' . $risiko->id_register) ?>" class="d-inline">
                            <button type="submit" class="btn btn-outline-danger"
                                    onclick="return confirm('Tarik pengajuan residual <?= html_escape($risiko->kode_risiko) ?> dan kembalikan ke DRAFT?');">
                                <i class="fas fa-undo"></i> Tarik Pengajuan
                            </button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
                <a href="<?= base_url('manrisk/analisa') ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-times"></i> Batal
                </a>
                <?php if ($isEdit) : ?>
                    <span class="badge badge-light float-right align-self-center mt-2">
                        Terakhir diubah: <?= html_escape($a->modified_at) ?> oleh <?= html_escape($a->modified_by) ?>
                    </span>
                <?php endif; ?>
            </div>

            <?= form_close() ?>
        </div>

    </div>
</section>
</div>

<script>
    var PETA = <?= json_encode($petaJson, JSON_UNESCAPED_UNICODE) ?>;

    function cariLevel(skor) {
        for (var i = 0; i < PETA.length; i++) {
            if (skor >= PETA[i].min && skor <= PETA[i].max) return PETA[i];
        }
        return null;
    }

    function gambar(pref, l, d) {
        var skor = parseInt(l, 10) * parseInt(d, 10);
        document.getElementById('kalk_' + pref).innerHTML =
            l + ' &times; ' + d + ' = <strong>' + skor + '</strong>';

        var t = cariLevel(skor);
        var el = document.getElementById('badge_' + pref);
        var ax = document.getElementById('aksi_' + pref);
        if (t) {
            el.innerHTML = '<span class="badge badge-pill px-3 py-2 mt-2" style="background-color:' +
                t.warna + ';color:#fff;font-size:1rem">' + t.nama + '</span>';
            ax.textContent = t.aksi;
        } else {
            el.innerHTML = '';
            ax.textContent = '';
        }
    }

    function hitung() {
        gambar('inherent',
            document.getElementById('inherent_l').value,
            document.getElementById('inherent_d').value);
        gambar('residual',
            document.getElementById('residual_l').value,
            document.getElementById('residual_d').value);
    }

    ['inherent_l', 'inherent_d', 'residual_l', 'residual_d'].forEach(function(id) {
        document.getElementById(id).addEventListener('change', hitung);
    });
    hitung();

    // Urutan evaluasi kontrol: 1) Ada/Tidak, 2) uraian, 3) efektivitas.
    // Uraian & efektivitas hanya bermakna bila pengendalian ada (desain A);
    // bila "Tidak", keduanya disembunyikan, dikosongkan, dan tidak dikirim
    // agar tidak tersimpan nilai yang bertentangan dengan Formulir 3.a BPKP.
    (function() {
        var ya = document.getElementById('ka_ya');
        var tidak = document.getElementById('ka_tidak');
        var uraian = document.getElementById('kontrol_uraian');
        var radioEf = document.querySelectorAll('input[name="kontrol_efektivitas"]');
        var blok = document.getElementById('blok_kontrol_ada');
        var info = document.getElementById('info_tanpa_kontrol');
        var bolehIsi = <?= $bolehResidual ? 'true' : 'false' ?>;

        function sinkron() {
            var ada = ya && ya.checked;
            if (blok) {
                blok.style.display = ada ? '' : 'none';
            }
            if (info) {
                info.style.display = ada ? 'none' : '';
            }
            if (uraian) {
                uraian.disabled = !bolehIsi || !ada;
                uraian.required = bolehIsi && ada;
                if (!ada) {
                    uraian.value = '';
                }
            }
            radioEf.forEach(function(el) {
                el.disabled = !bolehIsi || !ada;
                if (!ada) {
                    el.checked = false;
                }
            });
        }

        if (ya && tidak) {
            ya.addEventListener('change', sinkron);
            tidak.addEventListener('change', sinkron);
            sinkron();
        }
    })();
</script>
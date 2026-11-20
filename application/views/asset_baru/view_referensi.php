<?php
/**
 * Halaman Referensi Tarif.
 *
 * @var array  $tarif      baris asset_baru_tarif
 * @var array  $pasangan   pasangan golongan + kelompok dari master
 * @var array  $peta       "golongan|kelompok" => id_tarif
 * @var bool   $boleh_ubah
 */
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex flex-wrap justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-0 font-weight-bold">Referensi Tarif Penyusutan</h5>
                        <small class="text-muted">
                            Sumber: SK Direktur No. 188/35/430.12/2022 &mdash;
                            nilai di sini hanya menjadi saran di form Tambah/Sunting Aset.
                        </small>
                    </div>
                    <a href="<?= base_url('asset_baru/panduan') ?>" class="btn btn-light btn-sm">
                        <i class="fas fa-book"></i> Panduan
                    </a>
                </div>
            </div>

            <div class="card-body">

                <?php if (!$boleh_ubah) : ?>
                    <div class="alert alert-info ab-kecil">
                        <i class="fas fa-eye"></i>
                        Anda hanya dapat melihat referensi tarif. Perubahan hanya boleh dilakukan
                        oleh Admin atau bagian Keuangan.
                    </div>
                <?php endif; ?>

                <div class="alert alert-light border ab-kecil">
                    <i class="fas fa-info-circle text-primary"></i>
                    <strong>Ambang kapitalisasi Rp1.000.000.</strong>
                    Penyusutan dimulai setelah 1 tahun masa manfaat; pada tahun terakhir masa manfaat,
                    sisa nilai buku disusutkan sekaligus sampai Rp1.
                    Metode <strong>SM</strong> memakai kolom <em>Tarif SM</em>,
                    metode <strong>GL</strong> memakai kolom <em>Tarif GL</em>.
                </div>

                <!-- ============================================================
                     A. Klasifikasi tarif
                     ============================================================ -->
                <h6 class="font-weight-bold text-primary mt-3">A. Klasifikasi tarif</h6>
                <p class="ab-kecil text-muted mb-2">
                    Tujuh klasifikasi di bawah ini menjadi dasar saran umur, tarif, dan metode.
                    Tarif SM boleh dikosongkan bila klasifikasi memang hanya memakai garis lurus.
                </p>

                <form action="<?= base_url('asset_baru/referensi/simpan_tarif') ?>" method="post">
                    <div class="table-responsive">
                        <table class="table table-bordered table-sm align-middle mb-2">
                            <thead class="bg-light">
                                <tr class="text-center">
                                    <th style="min-width:210px">Klasifikasi</th>
                                    <th style="width:110px">Masa Manfaat<br><small>(tahun)</small></th>
                                    <th style="width:110px">Tarif GL<br><small>(%)</small></th>
                                    <th style="width:110px">Tarif SM<br><small>(%)</small></th>
                                    <th style="width:120px">Metode</th>
                                    <th style="min-width:220px">Keterangan</th>
                                    <th style="width:70px">Aktif</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($tarif as $t) : ?>
                                    <tr>
                                        <td class="font-weight-bold"><?= html_escape($t->klasifikasi) ?></td>

                                        <td class="text-right">
                                            <?php if ($boleh_ubah) : ?>
                                                <input type="number" min="0" max="100"
                                                       name="tarif[<?= (int) $t->id_tarif ?>][umur]"
                                                       value="<?= (int) $t->umur ?>"
                                                       class="form-control form-control-sm text-right">
                                            <?php else : ?>
                                                <?= (int) $t->umur ?>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-right">
                                            <?php if ($boleh_ubah) : ?>
                                                <input type="text"
                                                       name="tarif[<?= (int) $t->id_tarif ?>][tarif_gl]"
                                                       value="<?= html_escape(ab_angka_penuh($t->tarif_gl, 3)) ?>"
                                                       class="form-control form-control-sm text-right">
                                            <?php else : ?>
                                                <?= ab_angka_penuh($t->tarif_gl, 3) ?>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-right">
                                            <?php if ($boleh_ubah) : ?>
                                                <input type="text"
                                                       name="tarif[<?= (int) $t->id_tarif ?>][tarif_sm]"
                                                       value="<?= $t->tarif_sm === null ? '' : html_escape(ab_angka_penuh($t->tarif_sm, 3)) ?>"
                                                       placeholder="&mdash;"
                                                       class="form-control form-control-sm text-right">
                                            <?php else : ?>
                                                <?= $t->tarif_sm === null ? '&mdash;' : ab_angka_penuh($t->tarif_sm, 3) ?>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if ($boleh_ubah) : ?>
                                                <select name="tarif[<?= (int) $t->id_tarif ?>][metode]"
                                                        class="form-control form-control-sm">
                                                    <?php foreach (array('GL' => 'GL', 'SM' => 'SM', 'TIDAK' => 'TIDAK') as $kode => $label) : ?>
                                                        <option value="<?= $kode ?>" <?= strtoupper((string) $t->metode) === $kode ? 'selected' : '' ?>>
                                                            <?= $label ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php else : ?>
                                                <span class="badge badge-light border"><?= html_escape($t->metode) ?></span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?php if ($boleh_ubah) : ?>
                                                <input type="text" maxlength="255"
                                                       name="tarif[<?= (int) $t->id_tarif ?>][keterangan]"
                                                       value="<?= html_escape($t->keterangan) ?>"
                                                       class="form-control form-control-sm">
                                            <?php else : ?>
                                                <?= html_escape($t->keterangan) ?>
                                            <?php endif; ?>
                                        </td>

                                        <td class="text-center">
                                            <?php if ($boleh_ubah) : ?>
                                                <input type="checkbox"
                                                       name="tarif[<?= (int) $t->id_tarif ?>][aktif]"
                                                       value="1" <?= (int) $t->aktif === 1 ? 'checked' : '' ?>>
                                            <?php else : ?>
                                                <?= (int) $t->aktif === 1 ? 'Ya' : 'Tidak' ?>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($boleh_ubah) : ?>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-save"></i> Simpan klasifikasi
                        </button>
                    <?php endif; ?>
                </form>

                <!-- ============================================================
                     B. Default per kelompok
                     ============================================================ -->
                <hr class="my-4">

                <h6 class="font-weight-bold text-primary">B. Klasifikasi default per kelompok</h6>
                <p class="ab-kecil text-muted mb-2">
                    Saat pengguna memilih Golongan + Kelompok di form Tambah Aset, pilihan
                    <em>Klasifikasi</em> otomatis mengikuti tabel ini. Satu kelompok boleh
                    berbeda klasifikasi; pilihan ini hanya default dan tetap bisa diubah.
                </p>

                <form action="<?= base_url('asset_baru/referensi/simpan_kelompok') ?>" method="post">
                    <div class="table-responsive" style="max-height:520px;overflow-y:auto">
                        <table class="table table-bordered table-sm table-hover mb-2">
                            <thead class="bg-light" style="position:sticky;top:0;z-index:1">
                                <tr>
                                    <th style="min-width:190px">Golongan</th>
                                    <th style="min-width:230px">Kelompok</th>
                                    <th style="width:100px" class="text-right">Jumlah aset</th>
                                    <th style="min-width:260px">Klasifikasi default</th>
                                    <th style="min-width:190px">Saran saat ini</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pasangan as $i => $p) : ?>
                                    <?php
                                    $kunci = $p->golongan . '|' . $p->kelompok;
                                    $id_terpilih = isset($peta[$kunci]) ? (int) $peta[$kunci] : 0;
                                    ?>
                                    <tr>
                                        <td><?= html_escape($p->golongan) ?></td>
                                        <td><?= html_escape($p->kelompok) ?></td>
                                        <td class="text-right"><?= number_format((int) $p->jumlah, 0, ',', '.') ?></td>

                                        <td>
                                            <?php if ($boleh_ubah) : ?>
                                                <input type="hidden" name="peta_golongan[<?= (int) $i ?>]" value="<?= html_escape($p->golongan) ?>">
                                                <input type="hidden" name="peta_kelompok[<?= (int) $i ?>]" value="<?= html_escape($p->kelompok) ?>">
                                                <select name="peta[<?= (int) $i ?>]"
                                                        class="form-control form-control-sm">
                                                    <option value="">&mdash; belum diatur &mdash;</option>
                                                    <?php foreach ($tarif as $t) : ?>
                                                        <option value="<?= (int) $t->id_tarif ?>"
                                                            <?= $id_terpilih === (int) $t->id_tarif ? 'selected' : '' ?>>
                                                            <?= html_escape($t->klasifikasi) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php else : ?>
                                                <?= $p->klasifikasi ? html_escape($p->klasifikasi) : '&mdash; belum diatur &mdash;' ?>
                                            <?php endif; ?>
                                        </td>

                                        <td class="ab-kecil">
                                            <?php if ($p->id_tarif && strtoupper((string) $p->metode) === 'TIDAK') : ?>
                                                Tidak disusutkan
                                            <?php elseif ($p->id_tarif) : ?>
                                                <?php
                                                $tarif_saran = strtoupper((string) $p->metode) === 'SM' && $p->tarif_sm !== null
                                                    ? $p->tarif_sm
                                                    : $p->tarif_gl;
                                                ?>
                                                <?= (int) $p->umur ?> th /
                                                <?= ab_angka_penuh($tarif_saran, 3) ?>%
                                                (<?= html_escape($p->metode) ?>)
                                            <?php else : ?>
                                                <span class="text-muted">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <?php if ($boleh_ubah) : ?>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-save"></i> Simpan default kelompok
                        </button>
                    <?php endif; ?>
                </form>

                <div class="ab-kecil text-muted mt-3">
                    <i class="fas fa-shield-alt"></i>
                    Perubahan referensi tidak mengubah data aset lama dan tidak mengubah laporan.
                    Semua perubahan tercatat di jejak audit.
                </div>

            </div>
        </div>
    </div>
</section>

<?php
$angka = function ($nilai) {
    if ($nilai === '' || $nilai === null) {
        return '';
    }

    return ab_angka($nilai, 0);
};

$kode = ($aset->kode_asset === '' || $aset->kode_asset === null) ? $kode_baru : $aset->kode_asset;

// Pilihan kelompok disaring menurut golongan yang sedang dipilih.
$gol_terpilih   = (string) $aset->golongan;
$kel_terpilih   = (string) $aset->kelompok;
$peta_kelompok  = isset($peta_kelompok) ? $peta_kelompok : array();
$id_klas        = isset($klasifikasi_terpilih) ? (int) $klasifikasi_terpilih : 0;
$baru           = ((int) $aset->id_asset === 0);

// Pilihan dropdown Umur dan Tarif diambil dari nilai yang ada di Referensi
// Tarif. Nilai aset yang sedang disunting tetap dimasukkan agar tidak hilang
// walaupun tidak ada di referensi (data lama).
$tarif          = isset($tarif) ? $tarif : array();
$umur_terpilih  = (int) $aset->umur;
$tarif_terpilih = ab_angka_penuh($aset->tarif, 3);

$opsi_umur  = array();
$opsi_tarif = array();

foreach ($tarif as $t) {
    $opsi_umur[(int) $t->umur] = true;

    if ($t->tarif_gl !== null) {
        $opsi_tarif[ab_angka_penuh($t->tarif_gl, 3)] = (float) $t->tarif_gl;
    }
    if ($t->tarif_sm !== null) {
        $opsi_tarif[ab_angka_penuh($t->tarif_sm, 3)] = (float) $t->tarif_sm;
    }
}

$opsi_umur[$umur_terpilih] = true;
$opsi_tarif[$tarif_terpilih] = (float) $aset->tarif;

ksort($opsi_umur);
asort($opsi_tarif);

$opsi_kelompok = array();
if ($gol_terpilih !== '' && isset($peta_kelompok[$gol_terpilih])) {
    $opsi_kelompok = $peta_kelompok[$gol_terpilih];
}
if ($kel_terpilih !== '' && !in_array($kel_terpilih, $opsi_kelompok, true)) {
    $opsi_kelompok[] = $kel_terpilih;
}
sort($opsi_kelompok);
?>
<section class="content">
    <div class="container-fluid">
        <?= $this->session->flashdata('info'); ?>
        <?= $this->session->unset_userdata('info'); ?>

        <div class="card card-outline card-primary">
            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 font-weight-bold"><?= html_escape($judul_form) ?></h5>
                    <a href="<?= base_url('asset_baru/asset') ?>" class="btn btn-light btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <form action="<?= $aksi ?>" method="post">
                <div class="card-body">

                    <div class="alert alert-info ab-kecil">
                        <i class="fas fa-info-circle"></i>
                        Aset dengan tanggal perolehan pada tahun berjalan <strong>belum disusutkan</strong>
                        pada tahun itu; penyusutan dimulai tahun berikutnya. Isi <em>Tanggal Hapus</em>
                        bila aset dilepas/dihapus pada tahun berjalan, maka nilai bukunya menjadi nol.
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Kode Aset <span class="text-danger">*</span></label>
                                <input type="text" name="kode_asset" value="<?= html_escape($kode) ?>" class="form-control" required>
                                <small class="text-muted">Otomatis bila dikosongkan.</small>
                            </div>
                        </div>
                        <div class="col-md-8">
                            <div class="form-group">
                                <label>Nama Aset <span class="text-danger">*</span></label>
                                <input type="text" name="nama_asset" value="<?= html_escape($aset->nama_asset) ?>" class="form-control" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Golongan <span class="text-danger">*</span></label>
                                <select name="golongan" id="pilih-golongan" class="form-control" required>
                                    <option value="">-- pilih golongan --</option>
                                    <?php foreach ($golongan as $g) : ?>
                                        <option value="<?= html_escape($g->nama_golongan) ?>" <?= (string) $aset->golongan === (string) $g->nama_golongan ? 'selected' : '' ?>>
                                            <?= html_escape($g->nama_golongan) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Kelompok</label>
                                <select name="kelompok" id="pilih-kelompok" class="form-control" <?= $gol_terpilih === '' ? 'disabled' : '' ?>>
                                    <option value="">
                                        <?= $gol_terpilih === '' ? 'Pilih golongan dulu' : '— kosong —' ?>
                                    </option>
                                    <?php foreach ($opsi_kelompok as $k) : ?>
                                        <option value="<?= html_escape($k) ?>" <?= $kel_terpilih === $k ? 'selected' : '' ?>>
                                            <?= html_escape($k) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted d-block">Pilihan mengikuti golongan yang dipilih.</small>
                                <small class="text-muted d-block" id="petunjuk-kelompok-bondowoso" style="<?= $gol_terpilih === 'Instalasi Transmisi & Distribusi' ? '' : 'display:none' ?>">
                                    Untuk <strong>Pipa Transmisi dan Distribusi</strong> dan <strong>Meter Air Yang Terpasang</strong>:
                                    pilih varian <strong>UPK Bondowoso</strong> hanya bila UPK-nya <strong>Pusat/Bondowoso</strong>.
                                    UPK lain pilih nama tanpa akhiran.
                                </small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Klasifikasi</label>
                                <select name="klasifikasi" id="pilih-klasifikasi" class="form-control" <?= $baru ? 'required' : '' ?>>
                                    <option value="">— pilih klasifikasi —</option>
                                    <?php foreach ($tarif as $t) : ?>
                                        <option value="<?= (int) $t->id_tarif ?>" <?= $id_klas === (int) $t->id_tarif ? 'selected' : '' ?>>
                                            <?= html_escape($t->klasifikasi) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Mengisi saran umur/tarif/metode.</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>UPK <span class="text-danger">*</span></label>
                                <select name="upk" class="form-control" required>
                                    <option value="">-- pilih UPK --</option>
                                    <?php foreach ($upk as $u) : ?>
                                        <option value="<?= html_escape($u->nama_upk) ?>" <?= (string) $aset->upk === (string) $u->nama_upk ? 'selected' : '' ?>>
                                            <?= html_escape($u->nama_upk) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Perolehan <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" value="<?= html_escape(substr((string) $aset->tanggal, 0, 10)) ?>" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Umur (tahun) <span class="text-danger">*</span></label>
                                <select name="umur" id="pilih-umur" class="form-control" required>
                                    <?php foreach (array_keys($opsi_umur) as $u) : ?>
                                        <option value="<?= (int) $u ?>" <?= $umur_terpilih === (int) $u ? 'selected' : '' ?>>
                                            <?= (int) $u ?> tahun
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Dari referensi</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Tarif (% / tahun) <span class="text-danger">*</span></label>
                                <select name="tarif" id="pilih-tarif" class="form-control" required>
                                    <?php foreach ($opsi_tarif as $label => $nilai) : ?>
                                        <option value="<?= html_escape($label) ?>" <?= $tarif_terpilih === (string) $label ? 'selected' : '' ?>>
                                            <?= html_escape($label) ?>%
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Dari referensi</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Metode <span class="text-danger">*</span></label>
                                <input type="hidden" name="metode" id="metode-nilai"
                                       value="<?= strtoupper((string) $aset->metode) ?>">
                                <select id="metode-tampil" class="form-control bg-light" disabled
                                        tabindex="-1" title="Diisi otomatis dari Klasifikasi (Referensi Tarif)">
                                    <?php foreach ($metode as $k => $v) : ?>
                                        <option value="<?= $k ?>" <?= strtoupper((string) $aset->metode) === $k ? 'selected' : '' ?>><?= $v ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <small class="text-muted">Otomatis</small>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label>Nilai Jual (bila dilepas)</label>
                                <input type="text" name="nilai_jual" value="<?= html_escape($angka($aset->nilai_jual)) ?>" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="row" id="baris-saran" style="display:none">
                        <div class="col-md-12">
                            <div class="alert alert-light border ab-kecil mb-3">
                                <i class="fas fa-tags text-primary"></i>
                                Saran klasifikasi <strong id="saran-nama"></strong>:
                                umur <strong id="saran-umur"></strong> tahun,
                                tarif <strong id="saran-tarif"></strong>%,
                                metode <strong id="saran-metode"></strong>.
                                <span id="saran-catatan" class="text-muted"></span>
                                <button type="button" class="btn btn-outline-primary btn-sm ml-2" id="pakai-saran">
                                    <i class="fas fa-magic"></i> Pakai saran
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Harga Perolehan <span class="text-danger">*</span></label>
                                <input type="text" name="harga_perolehan" value="<?= html_escape($angka($aset->harga_perolehan)) ?>" class="form-control text-right" required>
                                <small class="text-muted">Boleh memakai titik ribuan, mis. 1.250.000</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Tanggal Hapus / Lepas</label>
                                <input type="date" name="tanggal_hapus" value="<?= html_escape(substr((string) $aset->tanggal_hapus, 0, 10)) ?>" class="form-control">
                                <small class="text-muted">Kosongkan bila aset masih dipakai.</small>
                            </div>
                        </div>
                        <div class="col-md-5">
                            <div class="form-group">
                                <label>Keterangan</label>
                                <input type="text" name="keterangan" value="<?= html_escape($aset->keterangan) ?>" class="form-control" maxlength="255">
                            </div>
                        </div>
                    </div>

                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="<?= base_url('asset_baru/asset') ?>" class="btn btn-light">Batal</a>
                </div>
            </form>
        </div>
    </div>
</section>
</div>

<script>
    (function() {
        var petaKelompok = <?= json_encode($peta_kelompok, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var petaTarif = <?= json_encode(isset($peta_tarif) ? $peta_tarif : array(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var daftarTarif = <?= json_encode(isset($tarif_js) ? $tarif_js : array(), JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
        var asetBaru = <?= $baru ? 'true' : 'false' ?>;

        var golongan = document.getElementById('pilih-golongan');
        var kelompok = document.getElementById('pilih-kelompok');
        var klasifikasi = document.getElementById('pilih-klasifikasi');
        var umur = document.getElementById('pilih-umur');
        var tarif = document.getElementById('pilih-tarif');
        var metode = document.getElementById('metode-nilai');
        var metodeTampil = document.getElementById('metode-tampil');
        var petunjukBondowoso = document.getElementById('petunjuk-kelompok-bondowoso');

        if (!golongan || !kelompok) {
            return;
        }

        var barisSaran = document.getElementById('baris-saran');
        var saranNama = document.getElementById('saran-nama');
        var saranUmur = document.getElementById('saran-umur');
        var saranTarif = document.getElementById('saran-tarif');
        var saranMetode = document.getElementById('saran-metode');
        var saranCatatan = document.getElementById('saran-catatan');
        var pakaiSaran = document.getElementById('pakai-saran');

        /* ----------------------------------------------------------
         * Pilihan kelompok mengikuti golongan
         * -------------------------------------------------------- */
        function isiKelompok(pilih) {
            var g = golongan.value;
            var daftar = (g !== '' && petaKelompok[g]) ? petaKelompok[g].slice() : [];

            if (pilih && daftar.indexOf(pilih) === -1) {
                daftar.push(pilih);
            }
            daftar.sort();

            kelompok.innerHTML = '';

            var kosong = document.createElement('option');
            kosong.value = '';
            kosong.textContent = g === '' ? 'Pilih golongan dulu' : '— kosong —';
            kelompok.appendChild(kosong);

            daftar.forEach(function(k) {
                var opsi = document.createElement('option');
                opsi.value = k;
                opsi.textContent = k;
                if (k === pilih) {
                    opsi.selected = true;
                }
                kelompok.appendChild(opsi);
            });

            kelompok.disabled = (g === '');
        }

        function perbaruiPetunjukKelompok() {
            if (!petunjukBondowoso) {
                return;
            }
            petunjukBondowoso.style.display =
                golongan.value === 'Instalasi Transmisi & Distribusi' ? '' : 'none';
        }

        /* ----------------------------------------------------------
         * Saran klasifikasi
         * -------------------------------------------------------- */
        function infoTerpilih() {
            var id = klasifikasi ? klasifikasi.value : '';
            return (id !== '' && daftarTarif[id]) ? daftarTarif[id] : null;
        }

        function angkaSaran(n) {
            var teks = (Math.round(n * 1000) / 1000).toString();
            return teks.replace('.', ',');
        }

        function nilaiTarif(t) {
            if (t.metode === 'SM' && t.sm !== null && t.sm !== undefined) {
                return t.sm;
            }
            return t.gl;
        }

        function kosong(nilai) {
            return nilai === null || nilai === undefined || String(nilai).trim() === '';
        }

        // Angka 0 pada form Tambah masih dianggap belum diisi, karena umur
        // punya nilai awal 0. Ini yang membuat umur/tarif ikut terisi saat
        // pengguna memilih klasifikasi.
        function kosongAtauNol(nilai) {
            if (kosong(nilai)) {
                return true;
            }

            var angka = parseFloat(String(nilai).trim().replace(',', '.'));

            return isNaN(angka) || angka === 0;
        }

        function tampilkanSaran(t, otomatis) {
            if (!barisSaran) {
                return;
            }
            if (!t) {
                barisSaran.style.display = 'none';
                return;
            }

            var tarifSaran = nilaiTarif(t);

            saranNama.textContent = t.nama;
            saranMetode.textContent = t.metode;
            saranUmur.textContent = t.metode === 'TIDAK' ? '—' : t.umur;
            saranTarif.textContent = t.metode === 'TIDAK' ? '—' : angkaSaran(tarifSaran);

            if (otomatis) {
                saranCatatan.textContent = 'Umur/tarif/metode sudah diisi dari saran klasifikasi ini.';
            } else if (kosong(umur ? umur.value : '') && kosong(tarif ? tarif.value : '')) {
                saranCatatan.textContent = 'Umur/tarif masih kosong. Pilih klasifikasi atau klik "Pakai saran" untuk mengisinya.';
            } else {
                saranCatatan.textContent = 'Umur/tarif/metode lama dipertahankan. Klik "Pakai saran" bila ingin menggantinya dengan nilai referensi.';
            }

            if (pakaiSaran) {
                pakaiSaran.style.display = '';
            }

            barisSaran.style.display = '';
        }

        function isiSemua(t) {
            if (umur) {
                umur.value = t.umur;
            }
            if (tarif) {
                tarif.value = t.metode === 'TIDAK' ? '0' : angkaSaran(nilaiTarif(t));
            }
            if (metode) {
                metode.value = t.metode;
            }
            if (metodeTampil) {
                metodeTampil.value = t.metode;
            }
        }

        /**
         * paksa = false : hanya menampilkan saran (dipakai saat halaman dibuka)
         * paksa = true  : mengisi umur/tarif/metode hanya bila keduanya kosong
         * paksa = 'semua' : selalu mengganti umur/tarif/metode
         */
        function terapkanSaran(paksa) {
            var t = infoTerpilih();

            if (!t) {
                if (asetBaru) {
                    if (umur) {
                        umur.value = '0';
                    }
                    if (tarif) {
                        tarif.value = '';
                    }
                }
                if (barisSaran) {
                    barisSaran.style.display = 'none';
                }
                return;
            }

            if (paksa === 'semua') {
                isiSemua(t);
                tampilkanSaran(t, true);

                return;
            }

            if (paksa === true
                && kosongAtauNol(umur ? umur.value : '')
                && kosongAtauNol(tarif ? tarif.value : '')) {
                isiSemua(t);
                tampilkanSaran(t, true);

                return;
            }

            tampilkanSaran(t, false);
        }

        /* ----------------------------------------------------------
         * Kejadian
         * -------------------------------------------------------- */
        golongan.addEventListener('change', function() {
            isiKelompok('');
            perbaruiPetunjukKelompok();
            if (klasifikasi) {
                klasifikasi.value = '';
            }
            if (barisSaran) {
                barisSaran.style.display = 'none';
            }
            if (asetBaru) {
                if (umur) {
                    umur.value = '0';
                }
                if (tarif) {
                    tarif.value = '';
                }
            }
        });

        kelompok.addEventListener('change', function() {
            var kunci = golongan.value + '|' + kelompok.value;
            if (klasifikasi) {
                klasifikasi.value = petaTarif[kunci] ? String(petaTarif[kunci]) : '';
            }
            // Tambah: klasifikasi selalu mengganti nilai. Sunting: nilai lama
            // dipertahankan sampai pengguna menekan "Pakai saran".
            terapkanSaran(asetBaru ? 'semua' : true);
        });

        if (klasifikasi) {
            klasifikasi.addEventListener('change', function() {
                terapkanSaran(asetBaru ? 'semua' : true);
            });
        }

        if (pakaiSaran) {
            pakaiSaran.addEventListener('click', function() {
                terapkanSaran('semua');
            });
        }

        if (umur) {
            umur.addEventListener('change', function() {
                if (saranCatatan && barisSaran && barisSaran.style.display !== 'none') {
                    saranCatatan.textContent = 'Umur dipilih dari daftar nilai Referensi Tarif.';
                }
            });
        }

        if (tarif) {
            tarif.addEventListener('change', function() {
                if (saranCatatan && barisSaran && barisSaran.style.display !== 'none') {
                    saranCatatan.textContent = 'Tarif dipilih dari daftar nilai Referensi Tarif.';
                }
            });
        }

        // Saat Sunting, nilai aset lama tidak boleh tertimpa. Cukup tampilkan
        // saran agar pengguna tahu klasifikasi yang cocok.
        perbaruiPetunjukKelompok();
        terapkanSaran(false);
    })();
</script>
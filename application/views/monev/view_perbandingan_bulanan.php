<?php
$format_nilai = function ($metrik, $nilai) {
    if ($nilai === null) {
        return '-';
    }
    if ($metrik === 'pelanggan') {
        return number_format($nilai, 0, ',', '.');
    }
    if ($metrik === 'pendapatan') {
        return 'Rp ' . number_format($nilai, 0, ',', '.');
    }
    if ($metrik === 'pemakaian') {
        return number_format($nilai, 2, ',', '.') . ' m3';
    }
    return number_format($nilai, 2, ',', '.');
};

$format_selisih = function ($metrik, $nilai) use ($format_nilai) {
    if ($nilai === null) {
        return '-';
    }
    $tanda = $nilai > 0 ? '+' : ($nilai < 0 ? '-' : '');
    return $tanda . $format_nilai($metrik, abs($nilai));
};

$komponen = [
    'pelanggan' => 'Pelanggan',
    'pendapatan' => 'Pendapatan',
    'pemakaian' => 'Pemakaian',
    'pola' => 'Pola Konsumsi',
];
?>
<section class="content">
    <div class="container-fluid">
        <div class="card card-outline card-primary shadow">
            <div class="card-header">
                <h3 class="card-title">Perbandingan Data Bulanan per UPK</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Pilih dua atau tiga bulan dan tahun. Setiap UPK dibandingkan secara terpisah; periode tanpa data akan ditampilkan sebagai '-'.
                    <?php if (!$tampilkan_total) : ?>
                        Halaman ini hanya menampilkan data UPK Anda sendiri.
                    <?php endif; ?>
                </p>

                <?php if ($pesan_validasi !== '') : ?>
                    <div class="alert alert-danger"><?= html_escape($pesan_validasi); ?></div>
                <?php endif; ?>

                <form method="get" action="<?= base_url('monev/perbandingan_bulanan'); ?>" class="mb-4">
                    <input type="hidden" name="bandingkan" value="1">
                    <div class="form-row align-items-end">
                        <div class="form-group col-md-4">
                            <label for="periode_1">Periode 1</label>
                            <input type="month" id="periode_1" name="periode_1" class="form-control" value="<?= html_escape($periode_1); ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="periode_2">Periode 2</label>
                            <input type="month" id="periode_2" name="periode_2" class="form-control" value="<?= html_escape($periode_2); ?>" required>
                        </div>
                        <div class="form-group col-md-4">
                            <label for="periode_3">Periode 3 (opsional)</label>
                            <input type="month" id="periode_3" name="periode_3" class="form-control" value="<?= html_escape($periode_3); ?>">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-exchange-alt"></i> Bandingkan
                    </button>
                </form>

                <?php if (!$tampilkan_hasil && $pesan_validasi === '') : ?>
                    <div class="alert alert-info">Pilih dua periode untuk menampilkan perbandingan. Periode yang tidak memiliki data akan menampilkan '-'.</div>
                <?php endif; ?>

                <?php if ($tampilkan_hasil) : ?>
                        <?php
                        $url_cetak_perbandingan = base_url('monev/perbandingan_bulanan/cetak_perbandingan_pdf') . '?' . http_build_query([
                            'bandingkan' => '1',
                            'periode_1' => $periode_1,
                            'periode_2' => $periode_2,
                            'periode_3' => $periode_3,
                        ]);
                        ?>
                        <div class="mb-2">
                            <a href="<?= html_escape($url_cetak_perbandingan); ?>" target="_blank" rel="noopener"
                                class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-file-pdf"></i> Cetak PDF Perbandingan
                            </a>
                        </div>
                        <div <?= $tampilkan_total ? 'id="accordionPerbandinganKomponen" class="accordion"' : 'class=""'; ?>>
                            <?php foreach ($komponen as $metrik => $nama_komponen) :
                                $panel_id = 'komponen_' . $metrik;
                                $panel_terbuka = !$tampilkan_total || $metrik === 'pelanggan';
                            ?>
                                <div class="card card-outline card-info mb-2">
                                    <div class="card-header p-2" id="heading_<?= html_escape($panel_id); ?>">
                                        <?php if ($tampilkan_total) : ?>
                                            <h2 class="mb-0">
                                                <button class="btn btn-link btn-block text-left font-weight-bold" type="button"
                                                    data-toggle="collapse" data-target="#<?= html_escape($panel_id); ?>"
                                                    aria-expanded="<?= $panel_terbuka ? 'true' : 'false'; ?>"
                                                    aria-controls="<?= html_escape($panel_id); ?>">
                                                    <?= html_escape($nama_komponen); ?>
                                                    <i class="fas fa-chevron-down float-right mt-1"></i>
                                                </button>
                                            </h2>
                                        <?php else : ?>
                                            <h5 class="mb-0 font-weight-bold text-dark"><?= html_escape($nama_komponen); ?></h5>
                                        <?php endif; ?>
                                    </div>
                                    <?php if ($tampilkan_total) : ?>
                                        <div id="<?= html_escape($panel_id); ?>" class="collapse <?= $panel_terbuka ? 'show' : ''; ?>"
                                            aria-labelledby="heading_<?= html_escape($panel_id); ?>">
                                            <div class="card-body p-2">
                                    <?php else : ?>
                                        <div class="card-body p-2">
                                    <?php endif; ?>
                                            <div class="table-responsive">
                                                <table class="table table-sm table-bordered text-center mb-0">
                                                    <thead class="thead-light">
                                                        <tr>
                                                            <th>UPK</th>
                                                            <th>Nilai <?= html_escape($label_terpilih[0]); ?></th>
                                                            <th>Nilai <?= html_escape($label_terpilih[1]); ?></th>
                                                            <th>Selisih <?= html_escape($label_terpilih[1]); ?> vs <?= html_escape($label_terpilih[0]); ?></th>
                                                            <th>Persentase <?= html_escape($label_terpilih[1]); ?> vs <?= html_escape($label_terpilih[0]); ?></th>
                                                            <?php if (count($periode_terpilih) === 3) : ?>
                                                                <th>Nilai <?= html_escape($label_terpilih[2]); ?></th>
                                                                <th>Selisih <?= html_escape($label_terpilih[2]); ?> vs <?= html_escape($label_terpilih[1]); ?></th>
                                                                <th>Persentase <?= html_escape($label_terpilih[2]); ?> vs <?= html_escape($label_terpilih[1]); ?></th>
                                                            <?php endif; ?>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php foreach ($perbandingan as $upk) :
                                                            $row = $upk['metrik'][$metrik];
                                                            $selisih = $row['perubahan'][0]['selisih'];
                                                            $warna = $selisih === null ? 'secondary' : ($selisih > 0 ? 'success' : ($selisih < 0 ? 'danger' : 'secondary'));
                                                        ?>
                                                            <tr>
                                                                <th class="text-left"><?= html_escape($upk['nama']); ?></th>
                                                                <td><?= $format_nilai($metrik, $row['nilai'][0]); ?></td>
                                                                <td><?= $format_nilai($metrik, $row['nilai'][1]); ?></td>
                                                                <td><span class="badge badge-<?= $warna; ?>"><?= $format_selisih($metrik, $selisih); ?></span></td>
                                                                <?php $persentase = $row['perubahan'][0]['persentase']; ?>
                                                                <td><?= $persentase === null ? '-' : (($persentase > 0 ? '+' : '') . number_format($persentase, 2, ',', '.') . '%'); ?></td>
                                                                <?php if (count($periode_terpilih) === 3) :
                                                                    $selisih_ketiga = $row['perubahan'][1]['selisih'];
                                                                    $warna_ketiga = $selisih_ketiga === null ? 'secondary' : ($selisih_ketiga > 0 ? 'success' : ($selisih_ketiga < 0 ? 'danger' : 'secondary'));
                                                                    $persentase_ketiga = $row['perubahan'][1]['persentase'];
                                                                ?>
                                                                    <td><?= $format_nilai($metrik, $row['nilai'][2]); ?></td>
                                                                    <td><span class="badge badge-<?= $warna_ketiga; ?>"><?= $format_selisih($metrik, $selisih_ketiga); ?></span></td>
                                                                    <td><?= $persentase_ketiga === null ? '-' : (($persentase_ketiga > 0 ? '+' : '') . number_format($persentase_ketiga, 2, ',', '.') . '%'); ?></td>
                                                                <?php endif; ?>
                                                            </tr>
                                                        <?php endforeach; ?>
                                                        <?php if ($tampilkan_total) : ?>
                                                        <?php
                                                        $row_total = $total_perbandingan[$metrik];
                                                        $selisih_total = $row_total['perubahan'][0]['selisih'];
                                                        $warna_total = $selisih_total === null ? 'secondary' : ($selisih_total > 0 ? 'success' : ($selisih_total < 0 ? 'danger' : 'secondary'));
                                                        ?>
                                                        <tr class="font-weight-bold table-info">
                                                            <th class="text-left">TOTAL</th>
                                                            <td><?= $format_nilai($metrik, $row_total['nilai'][0]); ?></td>
                                                            <td><?= $format_nilai($metrik, $row_total['nilai'][1]); ?></td>
                                                            <td><span class="badge badge-<?= $warna_total; ?>"><?= $format_selisih($metrik, $selisih_total); ?></span></td>
                                                            <?php $persentase_total = $row_total['perubahan'][0]['persentase']; ?>
                                                            <td><?= $persentase_total === null ? '-' : (($persentase_total > 0 ? '+' : '') . number_format($persentase_total, 2, ',', '.') . '%'); ?></td>
                                                            <?php if (count($periode_terpilih) === 3) :
                                                                $selisih_total_ketiga = $row_total['perubahan'][1]['selisih'];
                                                                $warna_total_ketiga = $selisih_total_ketiga === null ? 'secondary' : ($selisih_total_ketiga > 0 ? 'success' : ($selisih_total_ketiga < 0 ? 'danger' : 'secondary'));
                                                                $persentase_total_ketiga = $row_total['perubahan'][1]['persentase'];
                                                            ?>
                                                                <td><?= $format_nilai($metrik, $row_total['nilai'][2]); ?></td>
                                                                <td><span class="badge badge-<?= $warna_total_ketiga; ?>"><?= $format_selisih($metrik, $selisih_total_ketiga); ?></span></td>
                                                                <td><?= $persentase_total_ketiga === null ? '-' : (($persentase_total_ketiga > 0 ? '+' : '') . number_format($persentase_total_ketiga, 2, ',', '.') . '%'); ?></td>
                                                            <?php endif; ?>
                                                        </tr>
                                                        <?php endif; ?>
                                                    </tbody>
                                                </table>
                                            </div>
                                        <?php if ($tampilkan_total) : ?>
                                        </div>
                                    </div>
                                        <?php else : ?>
                                        </div>
                                        <?php endif; ?>
                                </div>
                                <?php endforeach; ?>
                        </div>
                        <small class="text-muted">
                            Persentase dihitung terhadap nilai periode pembanding; jika nilai pembanding nol, persentase ditampilkan sebagai '-'.
                        </small>
                <?php endif; ?>
            </div>
        </div>

        <?php if ($penilaian['tersedia']) : ?>
            <div class="card card-outline card-success shadow">
                <div class="card-header">
                    <h3 class="card-title">Penilaian dan Peringkat UPK &mdash; <?= html_escape($penilaian['label']); ?></h3>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Setiap UPK dinilai pada bulan yang dipilih, <?= html_escape($penilaian['label']); ?>.
                        Ada dua peringkat terpisah: <strong>YoY</strong> dibanding <?= html_escape($penilaian['label_yoy']); ?>
                        dan <strong>MoM</strong> dibanding <?= html_escape($penilaian['label_mom']); ?>.
                    </p>
                    <?php
                    $url_cetak_penilaian = base_url('monev/perbandingan_bulanan/cetak_penilaian_pdf') . '?' . http_build_query([
                        'bulan_evaluasi' => $penilaian['periode'],
                    ]);
                    ?>
                    <div class="mb-3">
                        <button type="button" class="btn btn-info btn-sm mr-1" data-toggle="modal" data-target="#modalPetunjukPenilaian">
                            <i class="fas fa-question-circle"></i> Petunjuk
                        </button>
                        <?php if ($penilaian['ada_peringkat']) : ?>
                            <a href="<?= html_escape($url_cetak_penilaian); ?>" target="_blank" rel="noopener"
                                class="btn btn-outline-danger btn-sm">
                                <i class="fas fa-file-pdf"></i> Cetak PDF Penilaian
                            </a>
                        <?php endif; ?>
                    </div>

                    <div class="modal fade" id="modalPetunjukPenilaian" tabindex="-1" role="dialog" aria-labelledby="judulPetunjukPenilaian" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="judulPetunjukPenilaian">Cara membaca penilaian</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <ul class="mb-2 pl-3">
                                        <li>Pada tiap komponen, UPK diurutkan menurut <strong>selisih naik/turun</strong> (bukan persen):
                                            yang paling banyak naik mendapat peringkat 1, yang paling banyak turun ada di bawah.</li>
                                        <li>Tiap komponen (Pelanggan, Pendapatan, Pemakaian, Pola Konsumsi) diberi peringkat sendiri,
                                            baik untuk YoY maupun MoM.</li>
                                        <li>Peringkat akhir = rata-rata keempat peringkat komponen, karena keempatnya dinilai sama penting.
                                            Peringkat 1 berarti rata-rata paling kecil (paling baik).</li>
                                        <li>Tiga teratas ditandai "Performa terbaik", tiga terbawah "Perlu perhatian".</li>
                                    </ul>
                                    <strong>Catatan:</strong> YoY menunjukkan kinerja tahunan; MoM peka musim sehingga hanya pembanding jangka pendek.
                                    Selisih dihitung dalam satuan komponennya (orang, rupiah, m3).
                                    <?php if (!$penilaian['ada_peringkat']) : ?>
                                        Peringkat antar UPK hanya tersedia bagi pengguna yang dapat melihat semua UPK.
                                    <?php endif; ?>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <form method="get" action="<?= base_url('monev/perbandingan_bulanan'); ?>" class="mb-4">
                        <?php if ($tampilkan_hasil) : ?>
                            <input type="hidden" name="bandingkan" value="1">
                            <input type="hidden" name="periode_1" value="<?= html_escape($periode_1); ?>">
                            <input type="hidden" name="periode_2" value="<?= html_escape($periode_2); ?>">
                            <?php if ($periode_3 !== '') : ?>
                                <input type="hidden" name="periode_3" value="<?= html_escape($periode_3); ?>">
                            <?php endif; ?>
                        <?php endif; ?>
                        <div class="form-row align-items-end">
                            <div class="form-group col-md-4">
                                <label for="bulan_evaluasi">Bulan yang dinilai</label>
                                <input type="month" id="bulan_evaluasi" name="bulan_evaluasi" class="form-control"
                                    value="<?= html_escape($penilaian['periode']); ?>" required>
                            </div>
                            <div class="form-group col-md-4">
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-list-ol"></i> Tampilkan penilaian
                                </button>
                            </div>
                        </div>
                    </form>

                    <?php
                    $daftar_tabel = [];
                    if ($penilaian['ada_peringkat']) {
                        $daftar_tabel = [
                            [
                                'judul' => 'Peringkat YoY (dibanding ' . $penilaian['label_yoy'] . ')',
                                'data' => $penilaian['tabel_yoy'],
                            ],
                            [
                                'judul' => 'Peringkat MoM (dibanding ' . $penilaian['label_mom'] . ')',
                                'data' => $penilaian['tabel_mom'],
                            ],
                        ];
                    }
                    ?>
                    <?php foreach ($daftar_tabel as $tabel) : ?>
                        <?php if (count($tabel['data']) === 0) : ?>
                            <?php continue; ?>
                        <?php endif; ?>
                        <?php
                        $tabel_peringkat = $tabel['data'];
                        usort($tabel_peringkat, function ($a, $b) {
                            return $a['peringkat'] - $b['peringkat'];
                        });
                        ?>
                        <h5 class="font-weight-bold"><?= html_escape($tabel['judul']); ?></h5>
                        <small class="text-muted d-block mb-2">
                            Kolom Pelanggan sampai Pola Konsumsi adalah peringkat selisih naik/turun tiap komponen.
                            Peringkat 1 = selisih paling positif.
                        </small>
                        <div class="table-responsive mb-4">
                            <table class="table table-sm table-bordered text-center mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Peringkat</th>
                                        <th class="text-left">UPK</th>
                                        <th>Status</th>
                                        <th>Rata-rata Peringkat Komponen</th>
                                        <th>Pelanggan</th>
                                        <th>Pendapatan</th>
                                        <th>Pemakaian</th>
                                        <th>Pola Konsumsi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($tabel_peringkat as $baris) : ?>
                                        <tr>
                                            <td><span class="badge badge-primary"><?= (int) $baris['peringkat']; ?></span></td>
                                            <th class="text-left"><?= html_escape($baris['nama']); ?></th>
                                            <td>
                                                <?php if ($baris['status'] === 'Performa terbaik') : ?>
                                                    <span class="badge badge-success">Performa terbaik</span>
                                                <?php elseif ($baris['status'] === 'Perlu perhatian') : ?>
                                                    <span class="badge badge-danger">Perlu perhatian</span>
                                                <?php else : ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $baris['rata'] === null ? '-' : number_format($baris['rata'], 2, ',', '.'); ?></td>
                                            <?php foreach (['pelanggan', 'pendapatan', 'pemakaian', 'pola'] as $kunci_peringkat) : ?>
                                                <td><?= $baris['peringkat_metrik'][$kunci_peringkat] === null ? '-' : (int) $baris['peringkat_metrik'][$kunci_peringkat]; ?></td>
                                            <?php endforeach; ?>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endforeach; ?>

                    <h5 class="font-weight-bold">Narasi Penilaian per UPK</h5>
                    <?php if ($tampilkan_total) : ?>
                        <div class="accordion" id="accordionNarasiUpk">
                            <?php foreach ($penilaian['daftar'] as $nomor_narasi => $item) : ?>
                                <?php $id_target = 'narasi_' . (int) $item['id_upk'] . '_' . (int) $nomor_narasi; ?>
                                <div class="card mb-2">
                                    <div class="card-header p-2" id="judul_<?= $id_target; ?>">
                                        <button type="button" class="btn btn-link btn-block text-left p-0 font-weight-bold text-dark"
                                            data-toggle="collapse" data-target="#<?= $id_target; ?>"
                                            aria-expanded="false" aria-controls="<?= $id_target; ?>">
                                            <?php if ($item['peringkat_yoy'] !== null) : ?>
                                                <span class="badge badge-success mr-1">Peringkat YoY <?= (int) $item['peringkat_yoy']; ?></span>
                                            <?php endif; ?>
                                            <?php if ($item['peringkat_mom'] !== null) : ?>
                                                <span class="badge badge-info mr-1">Peringkat MoM <?= (int) $item['peringkat_mom']; ?></span>
                                            <?php endif; ?>
                                            <?= html_escape($item['nama']); ?>
                                        </button>
                                    </div>
                                    <div id="<?= $id_target; ?>" class="collapse" aria-labelledby="judul_<?= $id_target; ?>"
                                        data-parent="#accordionNarasiUpk">
                                        <div class="card-body p-2">
                                            <?php foreach ((array) $item['narasi'] as $baris_narasi) : ?>
                                                <div><?= html_escape($baris_narasi); ?></div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <?php foreach ($penilaian['daftar'] as $item) : ?>
                            <div class="mb-3">
                                <div class="font-weight-bold mb-1"><?= html_escape($item['nama']); ?></div>
                                <?php foreach ((array) $item['narasi'] as $baris_narasi) : ?>
                                    <div><?= html_escape($baris_narasi); ?></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
</div>

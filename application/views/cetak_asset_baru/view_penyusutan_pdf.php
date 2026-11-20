<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Penyusutan <?= (int) $tahun_lap ?></title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 7.5px;
            color: #000;
        }

        h3,
        h4,
        p {
            margin: 0;
            text-align: center;
        }

        h3 {
            font-size: 12px;
        }

        h4 {
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 1px 2px;
        }

        th {
            background: #e8e8e8;
            text-align: center;
        }

        .kanan {
            text-align: right;
        }

        .tengah {
            text-align: center;
        }

        .total {
            background: #f2f2f2;
            font-weight: bold;
        }

        .kecil {
            font-size: 6.5px;
        }
    </style>
</head>

<body>

    <div>
        <table style="width:100%; border-collapse:collapse; margin:0;">
            <tr>
                <td style="border:none; padding:0; width:48px; vertical-align:middle;">
                    <img src="<?= base_url('assets/img/logo_ijen_tirta.png') ?>" alt="Logo" style="height:44px; display:block;">
                </td>
                <td style="border:none; padding:0 0 0 8px; vertical-align:middle;">
                    <div style="font-size:12.5px; font-weight:bold; line-height:1.25;">PERUMDAM IJEN TIRTA</div>
                    <div style="font-size:11px; font-weight:bold; line-height:1.25;">BONDOWOSO</div>
                </td>
            </tr>
        </table>
    </div>
    <h4>DAFTAR PENYUSUTAN ASET PER 31 DESEMBER <?= (int) $tahun_lap ?></h4>
    <?php if (!empty($subjudul)) : ?>
        <p style="font-size:9px; margin-top:2px;"><?= html_escape($subjudul) ?></p>
    <?php endif; ?>

    <?php $tampil_golongan = empty($filter['golongan']); ?>

    <table>
        <thead>
            <tr>
                <th style="width:18px">No</th>
                <th>Kode</th>
                <th>Nama Aset</th>
                <?php if ($tampil_golongan) : ?>
                    <th>Golongan</th>
                <?php endif; ?>
                <th>UPK</th>
                <th>Tanggal</th>
                <th>Umur</th>
                <th>Tarif</th>
                <th>HP</th>
                <th>Akm Awal</th>
                <th>Penyusutan</th>
                <th>Akm Akhir</th>
                <th>Nilai Buku</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; ?>
            <?php foreach ($daftar as $r) : ?>
                <tr>
                    <td class="tengah"><?= $no++ ?></td>
                    <td><?= html_escape($r->kode_asset) ?></td>
                    <td><?= html_escape($r->nama_asset) ?></td>
                    <?php if ($tampil_golongan) : ?>
                        <td class="kecil"><?= html_escape($r->golongan) ?></td>
                    <?php endif; ?>
                    <td class="kecil"><?= html_escape($r->upk) ?></td>
                    <td class="tengah"><?= ab_tanggal($r->tanggal) ?></td>
                    <td class="tengah"><?= (int) $r->umur ?></td>
                    <td class="kanan"><?= ab_angka($r->tarif, 3) ?></td>
                    <td class="kanan"><?= ab_angka($r->harga_perolehan) ?></td>
                    <td class="kanan"><?= ab_angka($r->akm_awal) ?></td>
                    <td class="kanan"><?= ab_angka($r->penyusutan) ?></td>
                    <td class="kanan"><?= ab_angka($r->akm_akhir) ?></td>
                    <td class="kanan"><?= ab_angka($r->nilai_buku) ?></td>
                    <td class="tengah kecil"><?= html_escape($r->status_tahun) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr class="total">
                <td colspan="<?= $tampil_golongan ? 8 : 7 ?>" class="kanan">Total</td>
                <td class="kanan"><?= ab_angka($total['hp']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_awal']) ?></td>
                <td class="kanan"><?= ab_angka($total['penyusutan']) ?></td>
                <td class="kanan"><?= ab_angka($total['akm_akhir']) ?></td>
                <td class="kanan"><?= ab_angka($total['nilai_buku']) ?></td>
                <td></td>
            </tr>
        </tfoot>
    </table>

    <?php if ($tampil_golongan && !empty($rekap)) : ?>
        <h4 style="margin-top:12px"><?= isset($judul_rekap) ? html_escape($judul_rekap) : 'REKAP PER GOLONGAN' ?></h4>

        <table>
            <thead>
                <tr>
                    <th><?= isset($kolom_rekap) ? html_escape($kolom_rekap) : 'Golongan' ?></th>
                    <th>Jumlah</th>
                    <th>Harga Perolehan</th>
                    <th>Akm Awal</th>
                    <th>Penyusutan</th>
                    <th>Akm Akhir</th>
                    <th>Nilai Buku</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rekap as $kunci => $r) : ?>
                    <?php if ($r['n'] == 0) {
                        continue;
                    } ?>
                    <tr>
                        <td><?= html_escape($kunci) ?></td>
                        <td class="tengah"><?= number_format($r['n'], 0, ',', '.') ?></td>
                        <td class="kanan"><?= ab_angka($r['hp']) ?></td>
                        <td class="kanan"><?= ab_angka($r['akm_awal']) ?></td>
                        <td class="kanan"><?= ab_angka($r['penyusutan']) ?></td>
                        <td class="kanan"><?= ab_angka($r['akm_akhir']) ?></td>
                        <td class="kanan"><?= ab_angka($r['nilai_buku']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</body>

</html>
<?php
/**
 * Partial opsi tahun untuk dropdown filter.
 *
 * Variabel yang dipakai:
 *   $daftar_tahun : array tahun (boleh kosong)
 *   $tahun        : tahun terpilih
 */
$daftar_tahun = isset($daftar_tahun) && is_array($daftar_tahun) ? $daftar_tahun : [];
$tahun = isset($tahun) ? (int) $tahun : 0;

$angka = [];
foreach ($daftar_tahun as $th) {
    $angka[] = (int) $th;
}
if ($tahun > 0 && !in_array($tahun, $angka, true)) {
    $angka[] = $tahun;
}
$angka = array_values(array_unique(array_filter($angka, function ($t) {
    return (int) $t > 0;
})));
sort($angka);

foreach ($angka as $th) : ?>
    <option value="<?= (int) $th ?>" <?= (int) $th === $tahun ? 'selected' : '' ?>><?= (int) $th ?></option>
<?php endforeach;

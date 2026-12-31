<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Rumus dan aturan penilaian Monitoring & Evaluasi RKAP UPK.
 * Semua formula sengaja dikumpulkan di satu tempat (spec bagian 14/17).
 */
class Monev_rkap
{
    /** @var array */
    protected $cfg = [];

    public function __construct($params = [])
    {
        $this->cfg = array_merge([
            'threshold_tercapai'  => 100,
            'threshold_perhatian' => 90,
            'cap_capaian'         => 100,
            'total_toleransi'     => 0.05,
            'wajib_analisis'      => 0,
        ], is_array($params) ? $params : []);
    }

    public function cfg($kunci, $default = null)
    {
        return array_key_exists($kunci, $this->cfg) ? $this->cfg[$kunci] : $default;
    }

    /**
     * Normalisasi angka format Indonesia/PDF menjadi float.
     * Contoh: "548.412.683" -> 548412683 ; "93,00" -> 93.0 ;
     *         "1,180" -> 1180 ; "13,62" -> 13.62 ; "-" -> null.
     */
    public function normalisasi_angka($teks)
    {
        if ($teks === null) {
            return null;
        }
        $s = trim((string) $teks);
        $s = str_replace(["\xc2\xa0", ' ', 'Rp', 'rp'], '', $s);
        if ($s === '' || $s === '-' || $s === '—') {
            return null;
        }

        $negatif = false;
        if (preg_match('/^\((.*)\)$/', $s, $m)) {
            $negatif = true;
            $s = $m[1];
        }
        $s = str_replace('%', '', $s);

        if (strpos($s, '.') !== false && strpos($s, ',') !== false) {
            if (strrpos($s, '.') > strrpos($s, ',')) {
                $s = str_replace(',', '', $s);
            } else {
                $s = str_replace('.', '', $s);
                $s = str_replace(',', '.', $s);
            }
        } elseif (strpos($s, ',') !== false) {
            if (preg_match('/^\d{1,3}(,\d{3})+$/', $s)) {
                $s = str_replace(',', '', $s);
            } else {
                $s = str_replace(',', '.', $s);
            }
        } elseif (strpos($s, '.') !== false) {
            if (preg_match('/^\d{1,3}(\.\d{3})+$/', $s)) {
                $s = str_replace('.', '', $s);
            }
        }

        if (!is_numeric($s)) {
            return null;
        }
        $nilai = (float) $s;
        return $negatif ? -$nilai : $nilai;
    }

    /**
     * Capaian per indikator.
     * - positif : realisasi / target * 100
     * - negatif : target adalah batas maksimum; realisasi <= target = 100
     * Target 0 atau realisasi kosong -> null (N/A, tidak dihitung).
     */
    public function hitung_capaian($target, $realisasi, $jenis = 'positif')
    {
        if ($target === null || $realisasi === null) {
            return null;
        }
        $target = (float) $target;
        $realisasi = (float) $realisasi;

        if ($jenis === 'negatif') {
            if ($realisasi <= $target) {
                return 100.0;
            }
            if ($realisasi <= 0) {
                return 100.0;
            }
            return round($target / $realisasi * 100, 2);
        }

        if ($target == 0.0) {
            return null;
        }
        return round($realisasi / $target * 100, 2);
    }

    public function hitung_selisih($target, $realisasi, $jenis = 'positif')
    {
        if ($target === null || $realisasi === null) {
            return null;
        }
        return (float) $realisasi - (float) $target;
    }

    /**
     * Status indikator. Indikator negatif yang melebihi batas tidak pernah
     * diberi label "Tercapai" meskipun capaiannya dihitung dari rasio.
     */
    public function status_indikator($capaian, $target = null, $realisasi = null, $jenis = 'positif')
    {
        if ($capaian === null) {
            return 'N/A';
        }
        if ($jenis === 'negatif' && $realisasi !== null && $target !== null && (float) $realisasi > (float) $target) {
            return ((float) $capaian >= (float) $this->cfg('threshold_perhatian'))
                ? 'Perlu Perhatian'
                : 'Tidak Tercapai';
        }
        if ((float) $capaian >= (float) $this->cfg('threshold_tercapai')) {
            return 'Tercapai';
        }
        if ((float) $capaian >= (float) $this->cfg('threshold_perhatian')) {
            return 'Perlu Perhatian';
        }
        return 'Tidak Tercapai';
    }

    /** Warna badge Bootstrap untuk status. */
    public function warna_status($status)
    {
        switch ($status) {
            case 'Tercapai':
                return 'success';
            case 'Perlu Perhatian':
                return 'warning';
            case 'Tidak Tercapai':
                return 'danger';
            default:
                return 'secondary';
        }
    }

    /**
     * Skor tertimbang. Indikator N/A tidak dihitung dan bobotnya tidak
     * dijadikan penyebut, sehingga data yang belum lengkap tidak otomatis
     * menjatuhkan skor.
     *
     * @param array $baris tiap elemen: ['capaian'=>float|null, 'bobot'=>float]
     */
    public function hitung_skor(array $baris)
    {
        $cap = (float) $this->cfg('cap_capaian');
        $jumlah = 0.0;
        $bobot = 0.0;
        foreach ($baris as $row) {
            if (!isset($row['capaian']) || $row['capaian'] === null) {
                continue;
            }
            $capaian = min((float) $row['capaian'], $cap);
            $b = isset($row['bobot']) ? (float) $row['bobot'] : 0.0;
            if ($b <= 0) {
                continue;
            }
            $jumlah += $capaian * $b;
            $bobot += $b;
        }
        if ($bobot <= 0) {
            return null;
        }
        return round($jumlah / $bobot, 2);
    }

    public function kategori_skor($skor)
    {
        if ($skor === null) {
            return ['label' => 'Belum Dinilai', 'warna' => 'secondary'];
        }
        if ($skor >= 100) {
            return ['label' => 'Sangat Baik', 'warna' => 'success'];
        }
        if ($skor >= 90) {
            return ['label' => 'Baik', 'warna' => 'info'];
        }
        if ($skor >= 80) {
            return ['label' => 'Cukup', 'warna' => 'warning'];
        }
        return ['label' => 'Perlu Perhatian', 'warna' => 'danger'];
    }

    /**
     * Agregasi deret nilai per bulan sesuai metode: sum, avg, last.
     * Nilai null dilewati.
     */
    public function agregat(array $nilai_per_bulan, $metode = 'sum')
    {
        $nilai = array_values(array_filter($nilai_per_bulan, function ($v) {
            return $v !== null && $v !== '';
        }));
        if (!$nilai) {
            return null;
        }
        if ($metode === 'avg') {
            return round(array_sum($nilai) / count($nilai), 4);
        }
        if ($metode === 'last') {
            return (float) end($nilai);
        }
        return array_sum($nilai);
    }

    /** Total PDF menurut metode indikator. */
    public function total_menurut_metode(array $bulan, $metode)
    {
        return $this->agregat($bulan, $metode);
    }

    public function selisih_total_signifikan($total_pdf, $total_hitung, $metode)
    {
        if ($total_pdf === null || $total_hitung === null) {
            return false;
        }
        $selisih = abs((float) $total_pdf - (float) $total_hitung);
        $toleransi = (float) $this->cfg('total_toleransi');
        if ($metode === 'avg') {
            return $selisih > max($toleransi, 0.05);
        }
        // Nilai bulanan pada PDF sudah dibulatkan, sehingga penjumlahan bisa
        // berbeda beberapa satuan dari total yang tercetak.
        return $selisih > max($toleransi, 1.0);
    }
}

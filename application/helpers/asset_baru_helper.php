<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Helper tampilan modul penyusutan aset baru.
 *
 * Semua nama fungsi diberi awalan ab_ agar tidak bentrok dengan helper
 * aplikasi lama (tanggal_helper.php dan lain-lain).
 */

if (!function_exists('ab_angka')) {
    /**
     * Format angka gaya Indonesia untuk tampilan.
     *
     * Semua nilai rupiah dibulatkan ke satuan penuh (0 desimal) supaya
     * seragam dengan format #,##0 pada berkas Excel DINAMIS.
     * Tarif tetap ditampilkan dengan desimal sesuai kebutuhan ($desimal = 3).
     */
    function ab_angka($nilai, $desimal = 0)
    {
        return number_format((float) $nilai, (int) $desimal, ',', '.');
    }
}

if (!function_exists('ab_angka_penuh')) {
    /**
     * Format angka tanpa pembulatan tampilan, dipakai untuk ekspor CSV.
     * Nol di belakang koma dibuang agar tidak menambah derau.
     */
    function ab_angka_penuh($nilai, $desimal = 3)
    {
        $teks = number_format((float) $nilai, (int) $desimal, ',', '.');
        $teks = rtrim($teks, '0');
        $teks = rtrim($teks, ',');

        return $teks === '' ? '0' : $teks;
    }
}

if (!function_exists('ab_nama_golongan')) {
    /**
     * Nama golongan ringkas untuk judul laporan.
     * Contoh: "Bangunan/Gedung" menjadi "Bangunan".
     */
    function ab_nama_golongan($golongan)
    {
        $teks = trim((string) $golongan);
        $pos  = strpos($teks, '/');

        if ($pos !== false) {
            $teks = trim(substr($teks, 0, $pos));
        }

        return $teks === '' ? 'Tanpa Golongan' : $teks;
    }
}

if (!function_exists('ab_tanggal')) {
    function ab_tanggal($tanggal, $format = 'd-m-Y')
    {
        if (empty($tanggal) || $tanggal === '0000-00-00') {
            return '-';
        }

        $waktu = strtotime($tanggal);

        return $waktu ? date($format, $waktu) : '-';
    }
}

if (!function_exists('ab_badge')) {
    /**
     * Warna badge untuk status baris tahun.
     */
    function ab_badge($status)
    {
        $peta = array(
            'Aktif'                 => 'success',
            'Baru'                  => 'info',
            'Tahun terakhir'        => 'warning',
            'Lewat umur'            => 'secondary',
            'Tidak disusutkan'      => 'secondary',
            'Dihapus'               => 'danger',
            'Penghapusan (legacy)'  => 'danger',
            'Data master tidak ditemukan' => 'dark',
        );

        $warna = isset($peta[$status]) ? $peta[$status] : 'light';

        return '<span class="badge badge-' . $warna . '">' . html_escape($status) . '</span>';
    }
}

if (!function_exists('ab_angka_masuk')) {
    /**
     * Ubah input angka menjadi float.
     *
     * Menerima gaya Indonesia ("1.234.567,89") maupun angka tanpa pemisah.
     * Koma selalu dianggap desimal. Titik tunggal dengan 3 digit di belakang
     * dianggap pemisah ribuan (mis. "1.250"), sedangkan 1-2 digit dianggap
     * desimal ("1234.56").
     */
    function ab_angka_masuk($teks)
    {
        $teks = trim((string) $teks);
        if ($teks === '') {
            return 0.0;
        }

        $teks = str_replace(array(' ', "\xC2\xA0", 'Rp', 'rp', 'RP', '%'), '', $teks);

        $titik = substr_count($teks, '.');
        $koma = substr_count($teks, ',');

        if ($koma > 0 && $titik > 0) {
            // Keduanya dipakai: pemisah desimal adalah yang terakhir muncul.
            if (strrpos($teks, ',') > strrpos($teks, '.')) {
                $teks = str_replace('.', '', $teks);
                $teks = str_replace(',', '.', $teks);
            } else {
                $teks = str_replace(',', '', $teks);
            }
        } elseif ($koma > 0) {
            // Koma selalu desimal (gaya Indonesia): 12,5 atau 0,875.
            $teks = str_replace(',', '.', $teks);
        } elseif ($titik > 0) {
            $belakang = strlen($teks) - strrpos($teks, '.') - 1;
            if ($titik > 1 || $belakang === 3) {
                // Titik ribuan: 1.234.567 atau 1.250.
                $teks = str_replace('.', '', $teks);
            }
            // Titik desimal tunggal dibiarkan apa adanya.
        }

        return (float) $teks;
    }
}

if (!function_exists('ab_tahun_pilihan')) {
    /**
     * Daftar tahun untuk dropdown: 2025 s.d. tahun berjalan + 2.
     */
    function ab_tahun_pilihan($tahun_terpilih = null, $tahun_awal = 2025)
    {
        $akhir = (int) date('Y') + 2;
        if ($tahun_terpilih !== null && (int) $tahun_terpilih > $akhir) {
            $akhir = (int) $tahun_terpilih;
        }

        return range($tahun_awal, $akhir);
    }
}

if (!function_exists('ab_logo_data_uri')) {
    /**
     * Logo dalam bentuk data URI untuk cetak PDF (Dompdf).
     *
     * Dompdf di server Linux sering gagal mengambil gambar lewat URL
     * (base_url) karena masalah host, port, atau izin akses jaringan.
     * Membaca berkas langsung dari disk lalu menanamkannya sebagai
     * data:image/png;base64 membuat logo selalu ikut tercetak.
     *
     * @param string $berkas nama berkas di assets/img
     * @return string data URI, atau URL biasa bila berkas tidak terbaca
     */
    function ab_logo_data_uri($berkas = 'logo_ijen_tirta.png')
    {
        $jalur = FCPATH . 'assets/img/' . $berkas;

        if (is_readable($jalur)) {
            $isi = file_get_contents($jalur);
            if ($isi !== false && $isi !== '') {
                $jenis = 'image/png';
                if (preg_match('/\.jpe?g$/i', $berkas)) {
                    $jenis = 'image/jpeg';
                } elseif (preg_match('/\.gif$/i', $berkas)) {
                    $jenis = 'image/gif';
                }

                return 'data:' . $jenis . ';base64,' . base64_encode($isi);
            }
        }

        return base_url('assets/img/' . $berkas);
    }
}

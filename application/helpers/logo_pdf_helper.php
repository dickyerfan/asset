<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Logo untuk cetak PDF.
 *
 * Dompdf mengambil gambar dari URL (base_url) secara terpisah. Di server
 * Linux pengambilan itu sering gagal karena konfigurasi host/port, DNS,
 * atau allow_url_fopen dimatikan, sehingga yang tercetak hanya teks alt.
 *
 * Fungsi ini membaca berkas logo langsung dari disk lalu menanamkannya
 * sebagai data URI. Hasilnya tidak bergantung pada jaringan dan selalu
 * ikut tercetak, baik di Windows (XAMPP) maupun Linux.
 */
if (!function_exists('logo_pdf_data_uri')) {
    /**
     * @param string $berkas nama berkas di assets/img
     * @return string data URI, atau URL biasa bila berkas tidak terbaca
     */
    function logo_pdf_data_uri($berkas = 'logo_ijen_tirta.png')
    {
        static $cache = array();

        if (isset($cache[$berkas])) {
            return $cache[$berkas];
        }

        $akar = defined('FCPATH') ? FCPATH : '';
        $jalur = $akar . 'assets/img/' . $berkas;

        if ($akar !== '' && is_readable($jalur)) {
            $isi = file_get_contents($jalur);
            if ($isi !== false && $isi !== '') {
                $jenis = 'image/png';
                if (preg_match('/\.jpe?g$/i', $berkas)) {
                    $jenis = 'image/jpeg';
                } elseif (preg_match('/\.gif$/i', $berkas)) {
                    $jenis = 'image/gif';
                }

                $cache[$berkas] = 'data:' . $jenis . ';base64,' . base64_encode($isi);

                return $cache[$berkas];
            }
        }

        $cache[$berkas] = base_url('assets/img/' . $berkas);

        return $cache[$berkas];
    }
}

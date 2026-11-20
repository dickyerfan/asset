<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Penyusutan Laporan: laporan resmi menurut golongan dan kelompok.
 *
 * Halaman ini terpisah dari menu Penyusutan biasa, supaya pengguna yang
 * terbiasa dengan rincian "golongan -> kelompok" pada aplikasi lama tetap
 * mendapat alur yang sama tanpa harus menambah puluhan halaman.
 *
 * Susunan cetaknya mengikuti format aplikasi lama dan lembar Excel per
 * golongan, sehingga dapat dipakai sebagai lampiran laporan ke auditor
 * maupun laporan Perumdam. Semua angka tetap berasal dari Penyusutan_engine,
 * jadi hasilnya identik dengan menu Penyusutan dan Rekap Aset.
 */
class Penyusutan_detail extends Asset_baru_Controller
{
    /** Batas baris untuk satu berkas PDF (sama dengan menu Penyusutan). */
    const BATAS_CETAK = 900;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_penyusutan_baru');
    }

    /** Peta golongan -> kelompok beserta totalnya. */
    public function index()
    {
        $data = array(
            'rekap' => $this->Model_penyusutan_baru->per_kelompok($this->tahun_lap),
            'total' => $this->Model_penyusutan_baru->total($this->tahun_lap),
        );

        $this->render('asset_baru/view_penyusutan_detail', $data, 'Penyusutan Laporan');
    }

    /** Daftar aset dalam satu golongan / kelompok. */
    public function lihat()
    {
        $filter = $this->filter();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        $data = array(
            'filter'     => $filter,
            'daftar'     => $daftar,
            'bertingkat' => $this->Model_penyusutan_baru->bertingkat_dari($daftar),
            'total'      => $this->Model_penyusutan_baru->total_dari($daftar),
        );

        $this->render('asset_baru/view_penyusutan_detail_lihat', $data, 'Penyusutan Laporan');
    }

    /** Cetak PDF daftar aset dalam satu golongan / kelompok. */
    public function cetak()
    {
        $filter = $this->filter();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        // Satu berkas PDF dibatasi, sama seperti menu Penyusutan.
        if (count($daftar) > self::BATAS_CETAK) {
            $this->pesan(
                'Baris yang tampil <strong>' . number_format(count($daftar), 0, ',', '.') . '</strong>'
                . ' terlalu banyak untuk satu berkas PDF (maksimal ' . self::BATAS_CETAK . ').'
                . ' Pilih kelompok yang lebih kecil, atau pakai <strong>Ekspor CSV</strong>'
                . ' di menu Penyusutan.',
                'warning'
            );
            redirect('asset_baru/penyusutan_detail/lihat?' . $this->kueri($filter));
        }

        $data = array(
            'filter'     => $filter,
            'tahun_lap'  => $this->tahun_lap,
            'bertingkat' => $this->Model_penyusutan_baru->bertingkat_dari($daftar),
            'total'      => $this->Model_penyusutan_baru->total_dari($daftar),
            'judul'      => $this->judul($filter),
            'subjudul'   => $this->subjudul($filter),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'penyusutan_detail_' . $this->nama_berkas($filter) . '_' . (int) $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_penyusutan_detail_pdf', $data);
    }

    /* ------------------------------------------------------------------
     * Bantuan
     * ---------------------------------------------------------------- */

    private function filter()
    {
        return array(
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
        );
    }

    /** Judul cetak: golongan menjadi judul laporan (tidak diulang di tabel). */
    private function judul($filter)
    {
        if ($filter['golongan'] !== '') {
            return 'PERHITUNGAN PENYUSUTAN FISKAL ' . strtoupper(ab_nama_golongan($filter['golongan']));
        }

        return 'PERHITUNGAN PENYUSUTAN FISKAL SELURUH ASET';
    }

    /** Keterangan tambahan bila dicetak untuk kelompok / UPK tertentu. */
    private function subjudul($filter)
    {
        $bagian = array();

        if ($filter['kelompok'] !== '') {
            $bagian[] = 'Kelompok: ' . $filter['kelompok'];
        }
        if ($filter['upk'] !== '') {
            $bagian[] = 'UPK: ' . $this->Model_penyusutan_baru->label_upk($filter['upk']);
        }

        return implode('   |   ', $bagian);
    }

    private function nama_berkas($filter)
    {
        $teks = $filter['golongan'] . '_' . $filter['kelompok'] . '_' . $filter['upk'];
        $teks = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '_', $teks), '_'));

        return $teks === '' ? 'semua' : $teks;
    }

    /** Query string saringan + tahun, untuk redirect balik. */
    private function kueri($filter)
    {
        $isi = array_filter(
            array_merge(array('tahun' => (int) $this->tahun_lap), $filter),
            function ($v) {
                return $v !== '' && $v !== null;
            }
        );

        return http_build_query($isi);
    }
}

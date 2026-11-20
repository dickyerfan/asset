<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Daftar penyusutan per aset untuk satu tahun.
 */
class Penyusutan extends Asset_baru_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_penyusutan_baru');
        $this->load->model('Model_asset_baru');
    }

    /** Batas baris untuk satu berkas PDF. */
    const BATAS_CETAK = 900;

    public function index()
    {
        $filter = $this->filter_masuk();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        $data = array(
            'filter'           => $filter,
            'daftar'           => $daftar,
            'total'            => $this->Model_penyusutan_baru->total_dari($daftar),
            'golongan'         => $this->Model_asset_baru->daftar_golongan(),
            // Kelompok hanya ditampilkan bila golongan sudah dipilih,
            // supaya daftar pilihan tidak terlalu panjang.
            'kelompok'         => $filter['golongan'] === ''
                ? array()
                : $this->Model_asset_baru->daftar_kelompok($filter['golongan']),
            'upk'              => $this->Model_asset_baru->daftar_upk(),
            'metode'           => $this->Model_asset_baru->daftar_metode(),
            'status_ringkas'   => $this->Model_penyusutan_baru->status_ringkas($this->tahun_lap),
            'batas_cetak'      => self::BATAS_CETAK,
            // Cetak baru aktif setelah ada filter, supaya berkas PDF
            // tidak pernah memuat lebih dari BATAS_CETAK baris.
            'boleh_cetak'      => $this->ada_saringan($filter)
                && count($daftar) > 0
                && count($daftar) <= self::BATAS_CETAK,
        );

        $this->render('asset_baru/view_penyusutan', $data, 'Penyusutan Aset');
    }

    public function cetak()
    {
        $filter = $this->filter_masuk();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        if (!$this->ada_saringan($filter)) {
            $this->pesan(
                'Pilih <strong>golongan</strong>, <strong>kelompok</strong>, <strong>UPK</strong>,'
                    . ' atau <strong>metode</strong>, atau isi kata kunci lebih dulu.'
                    . ' Cetak dibatasi ' . self::BATAS_CETAK . ' baris per berkas PDF.',
                'warning'
            );
            redirect('asset_baru/penyusutan?' . $this->kueri($filter));
        }

        // Dompdf tidak sanggup memuat ribuan baris sekaligus; arahkan
        // pengguna menyaring dulu atau memakai ekspor CSV.
        if (count($daftar) > self::BATAS_CETAK) {
            $this->pesan(
                'Baris yang tampil <strong>' . number_format(count($daftar), 0, ',', '.') . '</strong>'
                    . ' terlalu banyak untuk satu berkas PDF (maksimal ' . self::BATAS_CETAK . ').'
                    . ' Pilih golongan, kelompok, atau UPK, persempit pencarian, atau gunakan <strong>Ekspor CSV</strong>.',
                'warning'
            );
            redirect('asset_baru/penyusutan?' . $this->kueri($filter));
        }

        $data = array(
            'tahun_lap'   => $this->tahun_lap,
            'filter'      => $filter,
            'daftar'      => $daftar,
            'total'       => $this->Model_penyusutan_baru->total_dari($daftar),
            'subjudul'    => $this->subjudul($filter),
            'judul_rekap' => 'REKAP PER GOLONGAN',
            'kolom_rekap' => 'Golongan',
            'rekap'       => $this->Model_penyusutan_baru->kelompokkan_dari($daftar, 'golongan'),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'penyusutan_' . $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_penyusutan_pdf', $data);
    }

    /**
     * Unduh seluruh baris (sesuai saringan) sebagai CSV.
     * Dipakai bila daftar terlalu besar untuk dicetak PDF.
     */
    public function ekspor()
    {
        $filter = $this->filter_masuk();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);
        $total = $this->Model_penyusutan_baru->total_dari($daftar);

        $nama = 'penyusutan_' . $this->tahun_lap . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $nama . '"');
        header('Cache-Control: no-store');

        echo "\xEF\xBB\xBF";

        $keluar = fopen('php://output', 'w');

        fputcsv($keluar, array(
            'Kode', 'Nama Aset', 'Golongan', 'Kelompok', 'UPK', 'Tanggal',
            'Umur', 'Tarif', 'Metode', 'Harga Perolehan', 'HP Awal',
            'Penambahan', 'Pengurangan', 'HP Akhir', 'Akm Awal',
            'Penyusutan', 'Akm Akhir', 'Nilai Buku', 'Tahun ke-', 'Status',
        ), ';');

        foreach ($daftar as $r) {
            fputcsv($keluar, array(
                $r->kode_asset,
                $r->nama_asset,
                $r->golongan,
                $r->kelompok,
                $r->upk,
                ab_tanggal($r->tanggal),
                (int) $r->umur,
                ab_angka($r->tarif, 3),
                $r->metode,
                ab_angka_penuh($r->harga_perolehan),
                ab_angka_penuh($r->hp_awal),
                ab_angka_penuh($r->penambahan),
                ab_angka_penuh($r->pengurangan),
                ab_angka_penuh($r->hp_akhir),
                ab_angka_penuh($r->akm_awal),
                ab_angka_penuh($r->penyusutan),
                ab_angka_penuh($r->akm_akhir),
                ab_angka_penuh($r->nilai_buku),
                (int) $r->tahun_ke,
                $r->status_tahun,
            ), ';');
        }

        fputcsv($keluar, array(
            'TOTAL', count($daftar) . ' aset', '', '', '', '', '', '', '',
            ab_angka_penuh($total['hp']),
            ab_angka_penuh($total['hp_awal']),
            ab_angka_penuh($total['penambahan']),
            ab_angka_penuh($total['pengurangan']),
            ab_angka_penuh($total['hp_akhir']),
            ab_angka_penuh($total['akm_awal']),
            ab_angka_penuh($total['penyusutan']),
            ab_angka_penuh($total['akm_akhir']),
            ab_angka_penuh($total['nilai_buku']),
            '',
            '',
        ), ';');

        fclose($keluar);

        exit;
    }

    /* ------------------------------------------------------------------
     * Bantuan
     * ---------------------------------------------------------------- */

    private function filter_masuk()
    {
        return array(
            'cari'     => $this->teks('cari'),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'metode'   => $this->teks('metode'),
        );
    }

    /** Apakah pengguna sudah memilih salah satu saringan? */
    private function ada_saringan($filter)
    {
        foreach ($filter as $nilai) {
            if ($nilai !== '' && $nilai !== null) {
                return true;
            }
        }

        return false;
    }

    /** Keterangan saringan yang ikut tercetak di bagian atas PDF. */
    private function subjudul($filter)
    {
        $bagian = array();

        if ($filter['cari'] !== '') {
            $bagian[] = 'Pencarian: "' . $filter['cari'] . '"';
        }
        if ($filter['golongan'] !== '') {
            $bagian[] = 'Golongan: ' . $filter['golongan'];
        }
        if ($filter['kelompok'] !== '') {
            $bagian[] = 'Kelompok: ' . $filter['kelompok'];
        }
        if ($filter['upk'] !== '') {
            $bagian[] = 'UPK: ' . $filter['upk'];
        }
        if ($filter['metode'] !== '') {
            $bagian[] = 'Metode: ' . $filter['metode'];
        }

        return implode('   |   ', $bagian);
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

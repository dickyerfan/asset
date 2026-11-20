<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Jurnal umum penyusutan, disusun otomatis dari buku besar.
 */
class Jurnal extends Asset_baru_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_jurnal_baru');
    }

    public function index()
    {
        $susun = $this->Model_jurnal_baru->susun($this->tahun_lap);

        $data = array(
            'susun'      => $susun,
            'total'      => $this->Model_jurnal_baru->total($susun),
            'tersimpan'  => $this->Model_jurnal_baru->tersimpan($this->tahun_lap),
            'boleh_ubah' => $this->boleh_ubah(),
        );

        $this->render('asset_baru/view_jurnal', $data, 'Jurnal Umum Penyusutan');
    }

    /**
     * Merekam jurnal tahun berjalan (juga dipanggil saat tutup buku).
     */
    public function simpan()
    {
        $this->wajib_ubah('asset_baru/jurnal');

        if (!$this->diposting()) {
            redirect('asset_baru/jurnal');
        }

        $jumlah = $this->Model_jurnal_baru->simpan($this->tahun_lap);

        $this->catat_log('JURNAL', $this->tahun_lap, 'Menyimpan ' . $jumlah . ' baris jurnal tahun ' . $this->tahun_lap);
        $this->pesan('Jurnal tahun <strong>' . $this->tahun_lap . '</strong> disimpan (' . $jumlah . ' baris).');
        redirect('asset_baru/jurnal');
    }

    public function cetak()
    {
        $susun = $this->Model_jurnal_baru->susun($this->tahun_lap);

        $data = array(
            'tahun_lap' => $this->tahun_lap,
            'susun'     => $susun,
            'total'     => $this->Model_jurnal_baru->total($susun),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'portrait');
        $this->pdf->filename = 'jurnal_umum_' . $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_jurnal_pdf', $data);
    }
}

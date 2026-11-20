<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Tutup buku tahunan.
 *
 * Menutup tahun berarti membekukan angka tahun itu ke buku besar, lalu
 * membuka tahun berikutnya. Hanya Administrator yang boleh melakukannya.
 */
class Tutup_buku extends Asset_baru_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_jurnal_baru');
        $this->load->model('Model_amortisasi_baru');
        $this->load->model('Model_penyusutan_baru');
    }

    public function index()
    {
        $tahun_buka = (int) $this->Model_tahun_buku_baru->tahun_buka_angka();

        $jumlah = array();
        foreach ($this->Model_tahun_buku_baru->semua() as $b) {
            $jumlah[(int) $b->tahun] = (int) $this->db
                ->where('tahun', (int) $b->tahun)
                ->count_all_results('asset_baru_tahun');
        }

        $data = array(
            'tahun_buku' => $this->Model_tahun_buku_baru->semua(),
            'tahun_buka' => $tahun_buka,
            'jumlah'     => $jumlah,
            'total'      => $tahun_buka > 0 ? $this->Model_penyusutan_baru->total($tahun_buka) : null,
            'log'        => $this->Model_tahun_buku_baru->log_terakhir(25),
            'admin'      => (string) $this->session->userdata('level') === 'Admin',
        );

        $this->render('asset_baru/view_tutup_buku', $data, 'Tutup Buku');
    }

    public function tutup()
    {
        $this->wajib_admin();

        if (!$this->diposting()) {
            redirect('asset_baru/tutup_buku');
        }

        $tahun = (int) $this->teks('tahun', $this->Model_tahun_buku_baru->tahun_buka_angka());
        $pengguna = $this->nama_pengguna();

        list($berhasil, $pesan) = $this->Model_tahun_buku_baru->tutup($tahun, $pengguna);

        if (!$berhasil) {
            $this->pesan($pesan, 'danger');
            redirect('asset_baru/tutup_buku');
        }

        $jurnal = $this->Model_jurnal_baru->simpan($tahun);
        $amortisasi = $this->Model_amortisasi_baru->simpan_tahun($tahun);
        $this->catat_log('TUTUP', $tahun, $pesan . ' Jurnal ' . $jurnal . ' baris, amortisasi ' . $amortisasi . ' baris.');

        $this->pesan($pesan . ' Jurnal umum dan amortisasi ikut direkam.', 'success');
        redirect('asset_baru/tutup_buku');
    }

    public function batal()
    {
        $this->wajib_admin();

        if (!$this->diposting()) {
            redirect('asset_baru/tutup_buku');
        }

        $tahun = (int) $this->teks('tahun', $this->tahun_lap);
        $pengguna = $this->nama_pengguna();

        list($berhasil, $pesan) = $this->Model_tahun_buku_baru->batal($tahun, $pengguna);

        if (!$berhasil) {
            $this->pesan($pesan, 'danger');
            redirect('asset_baru/tutup_buku');
        }

        // Rekaman yang dibuat saat tutup buku ikut dibatalkan.
        $this->db->where('tahun', $tahun)->delete('asset_baru_jurnal');
        $this->db->where('tahun', $tahun)->delete('asset_baru_amortisasi_tahun');

        $this->catat_log('BATAL', $tahun, $pesan);

        $this->pesan($pesan, 'warning');
        redirect('asset_baru/tutup_buku');
    }

    private function nama_pengguna()
    {
        $nama = $this->session->userdata('nama_lengkap');
        if (!$nama) {
            $nama = $this->session->userdata('nama_pengguna');
        }

        return $nama ? $nama : 'sistem';
    }
}

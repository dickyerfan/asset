<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Amortisasi aset tak berwujud.
 */
class Amortisasi extends Asset_baru_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_amortisasi_baru');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $filter = array(
            'cari'   => $this->teks('cari'),
            'upk'    => $this->teks('upk'),
            'status' => $this->teks('status'),
        );

        $hitung = $this->Model_amortisasi_baru->hitung($this->tahun_lap);
        $daftar = $this->saring($hitung['rows'], $filter);

        $data = array(
            'filter'     => $filter,
            'daftar'     => $daftar,
            'total'      => $this->Model_amortisasi_baru->total($daftar),
            'upk'        => $this->Model_amortisasi_baru->daftar_upk(),
            'boleh_ubah' => $this->boleh_ubah(),
            'boleh_hapus' => $this->boleh_hapus(),
        );

        $this->render('asset_baru/view_amortisasi', $data, 'Amortisasi');
    }

    /* ------------------------------------------------------------------
     * Tambah / sunting
     * ---------------------------------------------------------------- */

    public function tambah()
    {
        $this->wajib_ubah('asset_baru/amortisasi');

        $data = array(
            'amortisasi' => $this->contoh(),
            'upk'        => $this->Model_amortisasi_baru->daftar_upk(),
            'judul_form' => 'Tambah Amortisasi',
            'aksi'       => base_url('asset_baru/amortisasi/simpan'),
        );

        $this->render('asset_baru/view_amortisasi_form', $data, 'Tambah Amortisasi');
    }

    public function simpan()
    {
        $this->wajib_ubah('asset_baru/amortisasi');

        if (!$this->diposting()) {
            redirect('asset_baru/amortisasi');
        }

        if ($this->validasi() !== true) {
            $this->pesan(validation_errors(), 'danger');
            redirect('asset_baru/amortisasi/tambah');
        }

        $data = $this->data_masuk();
        $id = $this->Model_amortisasi_baru->simpan($data, null);

        $this->catat_log('TAMBAH', $id, 'Amortisasi ' . $data['nama_amortisasi']);
        $this->pesan('Amortisasi <strong>' . html_escape($data['nama_amortisasi']) . '</strong> disimpan.');
        redirect('asset_baru/amortisasi');
    }

    public function edit($id = 0)
    {
        $this->wajib_ubah('asset_baru/amortisasi');

        $amortisasi = $this->Model_amortisasi_baru->get($id);
        if (!$amortisasi) {
            $this->pesan('Data amortisasi tidak ditemukan.', 'danger');
            redirect('asset_baru/amortisasi');
        }

        $data = array(
            'amortisasi' => $amortisasi,
            'upk'        => $this->Model_amortisasi_baru->daftar_upk(),
            'judul_form' => 'Sunting Amortisasi',
            'aksi'       => base_url('asset_baru/amortisasi/update/' . (int) $amortisasi->id_amortisasi),
        );

        $this->render('asset_baru/view_amortisasi_form', $data, 'Sunting Amortisasi');
    }

    public function update($id = 0)
    {
        $this->wajib_ubah('asset_baru/amortisasi');

        if (!$this->diposting()) {
            redirect('asset_baru/amortisasi');
        }

        $amortisasi = $this->Model_amortisasi_baru->get($id);
        if (!$amortisasi) {
            $this->pesan('Data amortisasi tidak ditemukan.', 'danger');
            redirect('asset_baru/amortisasi');
        }

        if ($this->validasi() !== true) {
            $this->pesan(validation_errors(), 'danger');
            redirect('asset_baru/amortisasi/edit/' . (int) $amortisasi->id_amortisasi);
        }

        $data = $this->data_masuk();
        $this->Model_amortisasi_baru->simpan($data, $amortisasi->id_amortisasi);

        $this->catat_log('UBAH', $amortisasi->id_amortisasi, 'Amortisasi ' . $data['nama_amortisasi']);
        $this->pesan('Perubahan amortisasi <strong>' . html_escape($data['nama_amortisasi']) . '</strong> disimpan.');
        redirect('asset_baru/amortisasi');
    }

    public function hapus($id = 0)
    {
        $this->wajib_hapus('asset_baru/amortisasi');

        $amortisasi = $this->Model_amortisasi_baru->get($id);
        if (!$amortisasi) {
            $this->pesan('Data amortisasi tidak ditemukan.', 'danger');
            redirect('asset_baru/amortisasi');
        }

        $this->Model_amortisasi_baru->hapus($amortisasi->id_amortisasi);
        $this->catat_log('HAPUS', $amortisasi->id_amortisasi, 'Amortisasi ' . $amortisasi->nama_amortisasi);

        $this->pesan('Amortisasi <strong>' . html_escape($amortisasi->nama_amortisasi) . '</strong> dihapus.', 'warning');
        redirect('asset_baru/amortisasi');
    }

    /* ------------------------------------------------------------------
     * Cetak
     * ---------------------------------------------------------------- */

    public function cetak()
    {
        $filter = array(
            'cari'   => $this->teks('cari'),
            'upk'    => $this->teks('upk'),
            'status' => $this->teks('status'),
        );

        $hitung = $this->Model_amortisasi_baru->hitung($this->tahun_lap);
        $daftar = $this->saring($hitung['rows'], $filter);

        $data = array(
            'tahun_lap' => $this->tahun_lap,
            'daftar'    => $daftar,
            'total'     => $this->Model_amortisasi_baru->total($daftar),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'amortisasi_' . $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_amortisasi_pdf', $data);
    }

    /* ------------------------------------------------------------------
     * Bantuan
     * ---------------------------------------------------------------- */

    private function saring($rows, $filter)
    {
        $cari = isset($filter['cari']) ? trim((string) $filter['cari']) : '';

        $hasil = array();
        foreach ($rows as $r) {
            if ($cari !== '' && stripos($r->nama_amortisasi . ' ' . $r->upk, $cari) === false) {
                continue;
            }
            if (!empty($filter['upk']) && (string) $r->upk !== (string) $filter['upk']) {
                continue;
            }
            if (isset($filter['status']) && $filter['status'] !== '' && (int) $r->status !== (int) $filter['status']) {
                continue;
            }
            $hasil[] = $r;
        }

        return $hasil;
    }

    private function validasi()
    {
        $this->form_validation->set_error_delimiters('<div>&bull; ', '</div>');

        $this->form_validation->set_message('required', '%s masih kosong.');
        $this->form_validation->set_message('integer', '%s harus berupa angka bulat.');
        $this->form_validation->set_message('max_length', '%s terlalu panjang.');
        $this->form_validation->set_message('greater_than', '%s harus lebih besar dari %s.');
        $this->form_validation->set_message('in_list', '%s tidak dikenal.');

        $this->form_validation->set_rules('nama_amortisasi', 'Nama Amortisasi', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('upk', 'UPK', 'trim|required');
        $this->form_validation->set_rules('tanggal', 'Tanggal', 'trim|required|callback_cek_tanggal');
        $this->form_validation->set_rules('rupiah', 'Rupiah', 'trim|required|callback_cek_rupiah');
        $this->form_validation->set_rules('umur', 'Umur', 'trim|required|integer|greater_than[0]');
        $this->form_validation->set_rules('persen_susut', 'Persen Susut', 'trim|required|callback_cek_persen');
        $this->form_validation->set_rules('status', 'Status', 'trim|required|in_list[1,2]');

        return $this->form_validation->run();
    }

    public function cek_tanggal($teks)
    {
        if (strtotime((string) $teks) === false) {
            $this->form_validation->set_message('cek_tanggal', 'Tanggal <strong>%s</strong> tidak sah.');

            return false;
        }

        return true;
    }

    public function cek_rupiah($teks)
    {
        if (ab_angka_masuk($teks) <= 0) {
            $this->form_validation->set_message('cek_rupiah', 'Rupiah harus lebih besar dari nol.');

            return false;
        }

        return true;
    }

    public function cek_persen($teks)
    {
        $nilai = ab_angka_masuk($teks);
        if ($nilai <= 0 || $nilai > 100) {
            $this->form_validation->set_message('cek_persen', 'Persen susut harus antara 0 dan 100.');

            return false;
        }

        return true;
    }

    private function data_masuk()
    {
        $tanggal_persediaan = $this->teks('tanggal_persediaan');

        return array(
            'upk'                => $this->teks('upk'),
            'nama_amortisasi'    => $this->teks('nama_amortisasi'),
            'tanggal'            => $this->teks('tanggal'),
            'tanggal_persediaan' => $tanggal_persediaan === '' ? null : $tanggal_persediaan,
            'no_bukti_gd'        => $this->teks('no_bukti_gd'),
            'no_bukti_vch'       => $this->teks('no_bukti_vch'),
            'rupiah'             => ab_angka_masuk($this->teks('rupiah')),
            'umur'               => (int) $this->teks('umur'),
            'persen_susut'       => ab_angka_masuk($this->teks('persen_susut')),
            'status'             => (int) $this->teks('status', 1),
        );
    }

    private function contoh()
    {
        return (object) array(
            'id_amortisasi'      => 0,
            'upk'                => 'Kantor Pusat',
            'nama_amortisasi'    => '',
            'tanggal'            => date('Y-m-d'),
            'tanggal_persediaan' => '',
            'no_bukti_gd'        => '',
            'no_bukti_vch'       => '',
            'rupiah'             => 0,
            'umur'               => 5,
            'persen_susut'       => 20,
            'status'             => 1,
        );
    }
}

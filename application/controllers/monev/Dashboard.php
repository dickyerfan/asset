<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        $this->load->model('model_monev_evaluasi');
        $this->load->model('model_monev_target');
    }

    protected function semua_unit()
    {
        return in_array($this->bagian(), ['Administrator', 'Publik', 'Langgan'], true);
    }

    protected function unit_saya()
    {
        $id = (int) $this->session->userdata('id_bagian');
        if ($id > 0) {
            return $id;
        }
        $row = $this->db->get_where('bagian_upk', ['nama_bagian' => $this->bagian()])->row();
        return $row ? (int) $row->id_bagian : 0;
    }

    public function index()
    {
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'UPK', 'Langgan'], true)) {
            $this->pesan('<strong>Maaf,</strong> Anda tidak memiliki akses ke modul Monitoring & Evaluasi RKAP.', 'danger');
            redirect('auth');
        }

        $periode = $this->model_monev->periode_default();
        $tahun = (int) $this->input->get('tahun');
        if ($tahun <= 0) {
            $tahun = $periode['tahun'];
        }
        $bulan = (int) $this->input->get('bulan');
        if ($bulan < 1 || $bulan > 12) {
            $bulan = $periode['bulan'];
        }

        $data['tahun'] = $tahun;
        $data['periode_input'] = $periode;
        $data['bulan'] = $bulan;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['role'] = $this->bagian();
        $data['semua_unit'] = $this->semua_unit();
        $data['versi'] = $this->model_monev_target->versi_aktif($tahun);
        $data['tren'] = $this->model_monev_evaluasi->tren_skor($tahun);

        if ($data['semua_unit']) {
            $data['rekap'] = $this->model_monev_evaluasi->rekap_status($tahun, $bulan);
            $data['ranking'] = $this->model_monev_evaluasi->ranking($tahun, $bulan);
            $data['ringkasan'] = $this->model_monev_evaluasi->ringkasan_periode($tahun, $bulan);
            $data['jumlah_upk'] = count($this->model_monev->upk_list());
            $data['tl_belum'] = $this->model_monev_evaluasi->tindak_lanjut_belum($tahun, $bulan);
            $data['upk_target'] = $this->model_monev_target->upk_sudah_target($tahun);
            $data['periode_list'] = $this->model_monev->periode_list($tahun);
        } else {
            $id_upk = $this->unit_saya();
            $data['id_upk'] = $id_upk;
            $data['upk'] = $this->model_monev->upk($id_upk);
            $header = $this->model_monev_evaluasi->get_periode($id_upk, $tahun, $bulan);
            $data['evaluasi'] = $header
                ? $this->model_monev_evaluasi->lengkap($header->id_evaluasi)
                : null;
            $data['pesan_target'] = null;
            if (!$header && !$data['versi']) {
                $data['pesan_target'] = 'Target RKAP tahun ' . $tahun . ' belum tersedia. Silakan isi target RKAP terlebih dahulu di menu Target RKAP.';
            }
            $data['kategori'] = $data['evaluasi']
                ? $this->monev_rkap->kategori_skor($data['evaluasi']['skor'])
                : ['label' => '-', 'warna' => 'secondary'];
            $data['tl_belum'] = $this->model_monev_evaluasi->tindak_lanjut_belum($tahun, $bulan, $id_upk);
            $data['boleh_input'] = $this->model_monev->boleh_input_upk($tahun, $bulan);
        }

        $this->render('monev/view_dashboard', $data, 'Monitoring & Evaluasi RKAP');
    }

    public function detail($id_evaluasi = 0)
    {
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'UPK', 'Langgan'], true)) {
            redirect('auth');
        }
        $data_eval = $this->model_monev_evaluasi->lengkap((int) $id_evaluasi);
        if (!$data_eval) {
            $this->pesan('Evaluasi tidak ditemukan.', 'danger');
            redirect('monev/dashboard');
        }
        if (!$this->semua_unit() && (int) $data_eval['header']->id_upk !== $this->unit_saya()) {
            $this->pesan('<strong>Maaf,</strong> Anda hanya dapat melihat data unit sendiri.', 'danger');
            redirect('monev/dashboard');
        }

        $data['evaluasi'] = $data_eval;
        $data['kategori'] = $this->monev_rkap->kategori_skor($data_eval['skor']);
        $data['riwayat'] = $this->model_monev_evaluasi->riwayat_review($id_evaluasi);
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['semua_unit'] = $this->semua_unit();
        $data['boleh_review'] = in_array($this->bagian(), ['Administrator', 'Publik'], true);
        $data['periode_kunci'] = $this->model_monev->periode_status($data_eval['header']->tahun, $data_eval['header']->bulan) === 'KUNCI';

        $this->render('monev/view_detail', $data, 'Detail Evaluasi UPK');
    }

    /** Cetak detail evaluasi ke PDF (dompdf). */
    public function pdf($id_evaluasi = 0)
    {
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'UPK', 'Langgan'], true)) {
            redirect('auth');
        }
        $data_eval = $this->model_monev_evaluasi->lengkap((int) $id_evaluasi);
        if (!$data_eval) {
            $this->pesan('Evaluasi tidak ditemukan.', 'danger');
            redirect('monev/dashboard');
        }
        if (!$this->semua_unit() && (int) $data_eval['header']->id_upk !== $this->unit_saya()) {
            $this->pesan('<strong>Maaf,</strong> Anda hanya dapat melihat data unit sendiri.', 'danger');
            redirect('monev/dashboard');
        }

        $nama_bulan = $this->model_monev->nama_bulan();
        $data['evaluasi'] = $data_eval;
        $data['kategori'] = $this->monev_rkap->kategori_skor($data_eval['skor']);
        $data['riwayat'] = $this->model_monev_evaluasi->riwayat_review($id_evaluasi);
        $data['nama_bulan'] = $nama_bulan;
        $data['semua_unit'] = $this->semua_unit();
        $data['judul'] = 'LAPORAN EVALUASI KINERJA UPK';
        $data['subjudul'] = strtoupper($data_eval['header']->nama_bagian) . ' - '
            . $nama_bulan[(int) $data_eval['header']->bulan] . ' ' . (int) $data_eval['header']->tahun;

        $this->load->library('Pdf');
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->filename = 'Evaluasi_' . preg_replace('/[^A-Za-z0-9]+/', '_', $data_eval['header']->nama_bagian)
            . '_' . $nama_bulan[(int) $data_eval['header']->bulan] . '_' . (int) $data_eval['header']->tahun . '.pdf';
        $this->pdf->generate('monev/pdf_evaluasi', $data);
    }
}

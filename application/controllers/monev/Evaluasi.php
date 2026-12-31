<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Evaluasi extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        $this->load->model('model_monev_evaluasi');
        $this->load->model('model_monev_target');
        $this->load->model('model_monev_log');
        $this->load->library('monev_rkap');
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'UPK', 'Langgan'], true)) {
            $this->pesan('<strong>Maaf,</strong> Anda tidak memiliki akses ke modul evaluasi RKAP.', 'danger');
            redirect('auth');
        }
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

    /** Label UPK + periode untuk jejak aktivitas. */
    protected function label_evaluasi($header)
    {
        $upk = $this->model_monev->upk($header->id_upk);
        $nama_bulan = $this->model_monev->nama_bulan();
        $bulan = (int) $header->bulan;

        return ($upk ? $upk->nama_bagian : 'UPK #' . (int) $header->id_upk)
            . ' ' . (isset($nama_bulan[$bulan]) ? $nama_bulan[$bulan] : $bulan)
            . ' ' . (int) $header->tahun;
    }

    public function index()
    {
        $periode = $this->model_monev->periode_default();
        $tahun = (int) $this->input->get('tahun');
        if ($tahun <= 0) {
            $tahun = $periode['tahun'];
        }
        // Default daftar mengikuti periode evaluasi berjalan, yaitu bulan
        // sebelumnya (Nov -> Okt, Jan 2027 -> Des 2026). Pilihan "Semua" tetap
        // tersedia lewat ?bulan= (kosong).
        $bulan_get = $this->input->get('bulan');
        $bulan = $bulan_get === null ? $periode['bulan'] : (int) $bulan_get;

        $id_upk = $this->semua_unit() ? (int) $this->input->get('id_upk') : $this->unit_saya();
        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['id_upk'] = $id_upk;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['semua_unit'] = $this->semua_unit();
        $data['upk_list'] = $this->model_monev->upk_list();
        $data['daftar'] = $this->model_monev_evaluasi->daftar($tahun, $bulan ?: null, $id_upk ?: null);
        $data['bulan_terpilih'] = $bulan;
        $data['status_label'] = [
            'DRAFT'     => ['Draft', 'secondary'],
            'SUBMITTED' => ['Menunggu Review', 'info'],
            'REVISION'  => ['Revisi', 'warning'],
            'APPROVED'  => ['Disetujui', 'success'],
        ];

        $this->render('monev/view_evaluasi_list', $data, 'Evaluasi UPK');
    }

    public function input()
    {
        if (in_array($this->bagian(), ['Publik', 'Langgan'], true)) {
            $this->pesan('<strong>Maaf,</strong> akun Publik hanya dapat melihat data.', 'danger');
            redirect('monev/evaluasi');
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

        if (!$this->semua_unit() && !$this->model_monev->boleh_input_upk($tahun, $bulan)) {
            $nama_bulan = $this->model_monev->nama_bulan();
            $this->pesan('Input realisasi UPK hanya dibuka untuk periode <strong>' . $nama_bulan[$periode['bulan']] . ' ' . $periode['tahun'] . '</strong> (bulan sebelumnya).', 'warning');
            redirect('monev/dashboard');
        }

        if ($this->semua_unit()) {
            $id_upk = (int) $this->input->get('id_upk');
            if ($id_upk <= 0) {
                $this->pesan('Pilih UPK terlebih dahulu.', 'warning');
                redirect('monev/evaluasi?tahun=' . $tahun);
            }
        } else {
            $id_upk = $this->unit_saya();
        }

        $upk = $this->model_monev->upk($id_upk);
        if (!$upk) {
            $this->pesan('UPK tidak ditemukan.', 'danger');
            redirect('monev/evaluasi?tahun=' . $tahun);
        }

        $ambil = $this->model_monev_evaluasi->get_or_create($id_upk, $tahun, $bulan, $this->session->userdata('nama_pengguna'));
        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['id_upk'] = $id_upk;
        $data['upk'] = $upk;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['pesan_target'] = $ambil['pesan'];
        $data['kunci'] = $this->model_monev->periode_status($tahun, $bulan) === 'KUNCI';
        $data['dapat_ubah'] = false;

        if ($ambil['evaluasi']) {
            $lengkap = $this->model_monev_evaluasi->lengkap($ambil['evaluasi']->id_evaluasi);
            $data['evaluasi'] = $lengkap;
            $data['dapat_ubah'] = in_array($ambil['evaluasi']->status, ['DRAFT', 'REVISION'], true) && !$data['kunci'];
            $data['kategori'] = $this->monev_rkap->kategori_skor($lengkap['skor']);
        }

        $this->render('monev/view_input', $data, 'Input Evaluasi UPK');
    }

    public function simpan()
    {
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/evaluasi');
        }
        $id_evaluasi = (int) $this->input->post('id_evaluasi');
        $header = $this->model_monev_evaluasi->get($id_evaluasi);
        if (!$header) {
            $this->pesan('Evaluasi tidak ditemukan.', 'danger');
            redirect('monev/evaluasi');
        }
        if (!$this->semua_unit() && (int) $header->id_upk !== $this->unit_saya()) {
            $this->pesan('<strong>Maaf,</strong> Anda hanya dapat mengubah evaluasi unit sendiri.', 'danger');
            redirect('monev/evaluasi');
        }
        if (in_array($this->bagian(), ['Publik', 'Langgan'], true)) {
            redirect('monev/evaluasi');
        }
        if (!$this->semua_unit() && !$this->model_monev->boleh_input_upk($header->tahun, $header->bulan)) {
            $this->pesan('Periode evaluasi ini sudah tidak dibuka untuk input UPK.', 'danger');
            redirect('monev/dashboard');
        }

        $error = $this->model_monev_evaluasi->simpan(
            $id_evaluasi,
            (array) $this->input->post('nilai'),
            (array) $this->input->post('analisis'),
            (array) $this->input->post('tl'),
            $this->input->post('catatan_upk', true),
            $this->session->userdata('nama_pengguna')
        );

        if ($error) {
            $this->pesan($error, 'danger');
        } elseif ($this->input->post('aksi') === 'submit') {
            $error_submit = $this->model_monev_evaluasi->submit($id_evaluasi, $this->session->userdata('nama_pengguna'));
            if ($error_submit) {
                $this->pesan('Draft tersimpan, tetapi belum dapat disubmit: ' . $error_submit, 'warning');
            } else {
                $this->model_monev_log->catat('SUBMIT', $id_evaluasi, 'Evaluasi ' . $this->label_evaluasi($header) . ' disubmit.');
                $this->pesan('Evaluasi berhasil disubmit dan menunggu review serta persetujuan.', 'success');
            }
        } else {
            $this->model_monev_log->catat('EVALUASI', $id_evaluasi, 'Evaluasi ' . $this->label_evaluasi($header) . ' disimpan sebagai draft.');
            $this->pesan('Evaluasi berhasil disimpan sebagai draft.', 'success');
        }
        redirect('monev/evaluasi/input?tahun=' . $header->tahun . '&bulan=' . $header->bulan . '&id_upk=' . $header->id_upk);
    }

    public function submit()
    {
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/evaluasi');
        }
        $id_evaluasi = (int) $this->input->post('id_evaluasi');
        $header = $this->model_monev_evaluasi->get($id_evaluasi);
        if (!$header) {
            $this->pesan('Evaluasi tidak ditemukan.', 'danger');
            redirect('monev/evaluasi');
        }
        if (!$this->semua_unit() && (int) $header->id_upk !== $this->unit_saya()) {
            redirect('monev/evaluasi');
        }
        if (in_array($this->bagian(), ['Publik', 'Langgan'], true)) {
            redirect('monev/evaluasi');
        }
        if (!$this->semua_unit() && !$this->model_monev->boleh_input_upk($header->tahun, $header->bulan)) {
            $this->pesan('Periode evaluasi ini sudah tidak dibuka untuk input UPK.', 'danger');
            redirect('monev/dashboard');
        }

        $error = $this->model_monev_evaluasi->submit($id_evaluasi, $this->session->userdata('nama_pengguna'));
        if (!$error) {
            $this->model_monev_log->catat('SUBMIT', $id_evaluasi, 'Evaluasi ' . $this->label_evaluasi($header) . ' disubmit.');
        }
        $this->pesan($error ? $error : 'Evaluasi berhasil disubmit dan menunggu review serta persetujuan.', $error ? 'danger' : 'success');
        redirect('monev/evaluasi/input?tahun=' . $header->tahun . '&bulan=' . $header->bulan . '&id_upk=' . $header->id_upk);
    }
}

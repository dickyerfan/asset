<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Review extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        $this->load->model('model_monev_evaluasi');
        $this->load->model('model_monev_log');
        // Langgan boleh melihat daftar review, tetapi tidak boleh memutuskan.
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'Langgan'], true)) {
            $this->pesan('<strong>Maaf,</strong> hanya bagian Publik, Langgan, dan Administrator yang dapat mengakses menu review.', 'danger');
            redirect('monev/dashboard');
        }
    }

    /** Aksi persetujuan/pengembalian dan tindak lanjut hanya untuk Administrator dan SPI. */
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

    protected function wajib_reviewer()
    {
        if (!in_array($this->bagian(), ['Administrator', 'Publik'], true)) {
            $this->pesan('<strong>Maaf,</strong> akun Langgan hanya dapat melihat daftar review.', 'danger');
            redirect('monev/review');
        }
    }

    public function index()
    {
        $periode = $this->model_monev->periode_default();
        $tahun = (int) $this->input->get('tahun');
        if ($tahun <= 0) {
            $tahun = $periode['tahun'];
        }
        $bulan_get = $this->input->get('bulan');
        $bulan = ($bulan_get === null || $bulan_get === '') ? $periode['bulan'] : (int) $bulan_get;
        $status = $this->input->get('status');

        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['status'] = $status;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['daftar'] = $this->model_monev_evaluasi->daftar(
            $tahun,
            $bulan ?: null,
            null,
            $status ?: null
        );
        $data['rekap'] = $this->model_monev_evaluasi->rekap_status($tahun, $bulan ?: $periode['bulan']);
        $data['status_label'] = [
            'DRAFT'     => ['Draft', 'secondary'],
            'SUBMITTED' => ['Menunggu Review', 'info'],
            'REVISION'  => ['Revisi', 'warning'],
            'APPROVED'  => ['Disetujui', 'success'],
        ];

        $this->render('monev/view_review', $data, 'Review Evaluasi UPK');
    }

    public function aksi()
    {
        $this->wajib_reviewer();
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/review');
        }
        $id_evaluasi = (int) $this->input->post('id_evaluasi');
        $keputusan = $this->input->post('keputusan');
        $catatan = $this->input->post('catatan', true);

        $error = $this->model_monev_evaluasi->review(
            $id_evaluasi,
            $keputusan,
            $catatan,
            $this->session->userdata('nama_pengguna'),
            (array) $this->input->post('catatan_detail')
        );
        if ($error) {
            $this->pesan($error, 'danger');
        } else {
            $this->pesan(
                $keputusan === 'APPROVE'
                    ? 'Evaluasi disetujui dan dikunci.'
                    : 'Evaluasi dikembalikan ke UPK untuk revisi.',
                'success'
            );
        }

        $header = $this->model_monev_evaluasi->get($id_evaluasi);
        if (!$error && $header) {
            $this->model_monev_log->catat(
                $keputusan === 'APPROVE' ? 'APPROVE' : 'REVISI',
                $id_evaluasi,
                ($keputusan === 'APPROVE' ? 'Menyetujui' : 'Mengembalikan') . ' evaluasi '
                    . $this->label_evaluasi($header) . ($keputusan === 'APPROVE' ? '.' : ' untuk revisi.')
            );
        }
        redirect($header ? 'monev/dashboard/detail/' . $id_evaluasi : 'monev/review');
    }

    public function tindak_lanjut()
    {
        $this->wajib_reviewer();
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/review');
        }
        $id_evaluasi = (int) $this->input->post('id_evaluasi');
        $error = $this->model_monev_evaluasi->simpan_tindak_lanjut(
            $id_evaluasi,
            (array) $this->input->post('tl')
        );

        $this->pesan(
            $error ? $error : 'Tindak lanjut berhasil disimpan.',
            $error ? 'danger' : 'success'
        );
        $header = $this->model_monev_evaluasi->get($id_evaluasi);
        if (!$error && $header) {
            $this->model_monev_log->catat(
                'TINDAK LANJUT',
                $id_evaluasi,
                'Menyimpan tindak lanjut evaluasi ' . $this->label_evaluasi($header) . '.'
            );
        }
        redirect($header ? 'monev/dashboard/detail/' . $id_evaluasi : 'monev/review');
    }
}

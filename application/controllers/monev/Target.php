<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Input target RKAP dan realisasi per bulan oleh UPK.
 *
 * UPK memilih bulan lalu mengisi target 11 indikator beserta realisasinya.
 * Tidak perlu mengisi target 12 bulan sekaligus.
 */
class Target extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        $this->load->model('model_monev_target');
        $this->load->model('model_monev_evaluasi');
        $this->load->model('model_monev_log');
        $this->load->library('monev_rkap');
        if (!in_array($this->bagian(), ['Administrator', 'UPK'], true)) {
            $this->pesan('<strong>Maaf,</strong> Anda tidak memiliki akses ke input target RKAP.', 'danger');
            redirect('monev/dashboard');
        }
    }

    protected function semua_unit()
    {
        return $this->bagian() === 'Administrator';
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
        $periode = $this->model_monev->periode_default();
        $tahun = (int) $this->input->get('tahun');
        if ($tahun <= 0) {
            $tahun = $periode['tahun'];
        }
        $bulan = (int) $this->input->get('bulan');
        if ($bulan < 1 || $bulan > 12) {
            $bulan = $periode['bulan'];
        }

        $id_upk = $this->semua_unit() ? (int) $this->input->get('id_upk') : $this->unit_saya();

        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['indikator'] = $this->model_monev->indikator();
        $data['semua_unit'] = $this->semua_unit();
        $data['upk_list'] = $this->model_monev->upk_list();
        $data['id_upk'] = $id_upk;
        $data['upk'] = $id_upk ? $this->model_monev->upk($id_upk) : null;

        $target = $this->model_monev_target->target_bulan($tahun, $id_upk, $bulan);
        $data['target'] = $target['nilai'];
        $data['realisasi'] = [];
        $data['evaluasi'] = null;

        $header = $id_upk ? $this->model_monev_evaluasi->get_periode($id_upk, $tahun, $bulan) : null;
        if ($header) {
            $lengkap = $this->model_monev_evaluasi->lengkap($header->id_evaluasi);
            $data['evaluasi'] = $lengkap;
            foreach ($lengkap['detail'] as $row) {
                $data['realisasi'][(int) $row->id_indikator] = $row->realisasi;
            }
        }

        $data['kunci'] = $this->model_monev->periode_status($tahun, $bulan) === 'KUNCI';
        $status = $header ? $header->status : null;

        // Target RKAP hanya boleh diubah selama evaluasi belum disubmit.
        // Setelah SUBMITTED (menunggu review) dan APPROVED (disetujui) target
        // dikunci, sama seperti realisasi, agar nilai yang direview reviewer
        // tidak berubah di belakang layar.
        $terkunci_evaluasi = $status !== null && !in_array($status, ['DRAFT', 'REVISION'], true);
        $data['status_evaluasi'] = $status;
        $data['terkunci_evaluasi'] = $terkunci_evaluasi;
        $data['dapat_ubah_target'] = !$data['kunci'] && !$terkunci_evaluasi;
        $data['dapat_ubah_realisasi'] = !$data['kunci'] && !$terkunci_evaluasi && (
            $this->semua_unit()
            ? true
            : $this->model_monev->boleh_input_upk($tahun, $bulan)
        );

        $this->render('monev/view_target', $data, 'Target & Realisasi RKAP');
    }

    public function simpan()
    {
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/target');
        }

        $tahun = (int) $this->input->post('tahun');
        $bulan = (int) $this->input->post('bulan');
        if ($tahun < 2000 || $bulan < 1 || $bulan > 12) {
            $this->pesan('Periode tidak valid.', 'danger');
            redirect('monev/target');
        }

        $id_upk = $this->semua_unit() ? (int) $this->input->post('id_upk') : $this->unit_saya();
        $upk = $id_upk ? $this->model_monev->upk($id_upk) : null;
        if (!$upk) {
            $this->pesan('UPK tidak ditemukan.', 'danger');
            redirect('monev/target?tahun=' . $tahun . '&bulan=' . $bulan);
        }

        $nama_bulan = $this->model_monev->nama_bulan();
        $kembali = 'monev/target?tahun=' . $tahun . '&bulan=' . $bulan . ($this->semua_unit() ? '&id_upk=' . $id_upk : '');

        // Penjagaan sisi server: form readonly saja tidak cukup.
        if ($this->model_monev->periode_status($tahun, $bulan) === 'KUNCI') {
            $this->pesan('Periode ini sudah dikunci. Target dan realisasi tidak dapat diubah.', 'danger');
            redirect($kembali);
        }

        $header = $this->model_monev_evaluasi->get_periode($id_upk, $tahun, $bulan);
        if ($header && !in_array($header->status, ['DRAFT', 'REVISION'], true)) {
            $this->pesan(
                'Target RKAP ' . html_escape($upk->nama_bagian) . ' bulan ' . $nama_bulan[$bulan] . ' ' . $tahun
                . ' sudah ' . ($header->status === 'APPROVED' ? 'disetujui dan dikunci' : 'disubmit dan menunggu review')
                . ', sehingga tidak dapat diubah lagi.',
                'danger'
            );
            redirect($kembali);
        }

        $post_target = (array) $this->input->post('target');
        $post_realisasi = (array) $this->input->post('realisasi');
        $indikator = $this->model_monev->indikator();

        $target = [];
        $realisasi = [];
        $errors = [];

        foreach ($indikator as $ind) {
            $id_ind = (int) $ind->id_indikator;

            $raw_target = isset($post_target[$id_ind]) ? trim((string) $post_target[$id_ind]) : '';
            $target[$id_ind] = null;
            if ($raw_target !== '') {
                $angka = $this->monev_rkap->normalisasi_angka($raw_target);
                if ($angka === null) {
                    $errors[] = 'Target ' . $ind->nama . ' tidak valid.';
                } else {
                    $target[$id_ind] = $angka;
                }
            }

            $raw_realisasi = isset($post_realisasi[$id_ind]) ? trim((string) $post_realisasi[$id_ind]) : '';
            $realisasi[$id_ind] = null;
            if ($raw_realisasi !== '') {
                $angka = $this->monev_rkap->normalisasi_angka($raw_realisasi);
                if ($angka === null) {
                    $errors[] = 'Realisasi ' . $ind->nama . ' tidak valid.';
                } else {
                    $realisasi[$id_ind] = $angka;
                }
            }
        }

        if ($errors) {
            $this->pesan(implode('<br>', array_map('html_escape', $errors)), 'danger');
            redirect($kembali);
        }

        $this->model_monev_target->simpan_bulan($tahun, $id_upk, $bulan, $target, $this->session->userdata('nama_pengguna'));
        $this->model_monev_log->catat(
            'TARGET',
            $id_upk . '-' . $tahun . '-' . $bulan,
            'Target ' . $upk->nama_bagian . ' ' . $nama_bulan[$bulan] . ' ' . $tahun . ' disimpan.'
        );

        // Samakan snapshot target pada evaluasi (dipakai menu admin/SPI,
        // dashboard, ranking) dan hitung ulang capaiannya.
        if ($header) {
            $this->model_monev_evaluasi->sinkron_target($header->id_evaluasi, $target);
        }

        $ada_realisasi = count(array_filter($realisasi, function ($v) {
            return $v !== null;
        })) > 0;

        if (!$this->input->post('isi_realisasi') || !$ada_realisasi) {
            $this->pesan('Target RKAP ' . html_escape($upk->nama_bagian) . ' bulan ' . $nama_bulan[$bulan] . ' ' . $tahun . ' berhasil disimpan.', 'success');
            redirect($kembali);
        }

        $ambil = $this->model_monev_evaluasi->get_or_create($id_upk, $tahun, $bulan, $this->session->userdata('nama_pengguna'));
        if (!$ambil['evaluasi']) {
            $this->pesan('Target tersimpan, tetapi realisasi belum dapat disimpan: ' . $ambil['pesan'], 'warning');
            redirect($kembali);
        }

        $error = $this->model_monev_evaluasi->simpan_realisasi(
            $ambil['evaluasi']->id_evaluasi,
            $realisasi,
            $this->session->userdata('nama_pengguna')
        );

        if ($error) {
            $this->pesan('Target tersimpan, tetapi realisasi gagal disimpan: ' . html_escape($error), 'warning');
        } else {
            $this->model_monev_log->catat(
                'REALISASI',
                $id_upk . '-' . $tahun . '-' . $bulan,
                'Realisasi ' . $upk->nama_bagian . ' ' . $nama_bulan[$bulan] . ' ' . $tahun . ' disimpan.'
            );
            $this->pesan('Target dan realisasi ' . html_escape($upk->nama_bagian) . ' bulan ' . $nama_bulan[$bulan] . ' ' . $tahun . ' berhasil disimpan.', 'success');
        }
        redirect($kembali);
    }
}

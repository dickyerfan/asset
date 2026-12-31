<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Verifikasi berjenjang analisa risiko.
 *
 * Dua tahap yang diverifikasi Administrator:
 *   1. inherent : identifikasi risiko + skor inherent (diajukan dari Register)
 *   2. residual : kontrol + skor residual (diajukan dari Analisa)
 *
 * Auditor dapat membuka antrean dan melihat materi (lini ketiga), tetapi
 * tidak dapat menyetujui/menolak. Hanya Administrator yang memutuskan.
 */
class Verifikasi extends MY_Controller
{
    private $tujuan = 'manrisk/verifikasi';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_mri_register');
        $this->load->model('Model_mri_analisa');
        $this->load->model('Model_mri_master');
    }

    /** Hanya Administrator & Auditor yang boleh membuka halaman verifikasi. */
    private function pastikanLihat()
    {
        if ($this->bolehLihatVerifikasi()) {
            return true;
        }
        $this->pesan('<strong>Maaf,</strong> halaman verifikasi hanya untuk Administrator &amp; Auditor.', 'danger');
        redirect('manrisk/dashboard');
        return false;
    }

    // ------------------------------------------------------------------
    // ANTREAN
    // ------------------------------------------------------------------
    public function index()
    {
        if (!$this->pastikanLihat()) {
            return;
        }

        $tahun = $this->tahunAktif();
        $filter = ['tahun' => $tahun, 'diproses' => 1];
        if ($this->angka('id_upk')) {
            $filter['id_upk'] = $this->angka('id_upk');
        }

        $status = strtolower($this->teks('status'));
        if (!in_array($status, ['menunggu', 'inherent', 'residual', 'ditolak', 'semua'], true)) {
            $status = 'menunggu';
        }

        $semua = $this->Model_mri_register->getListDenganSkor($filter);
        $hitung = ['menunggu' => 0, 'inherent' => 0, 'residual' => 0, 'ditolak' => 0, 'disetujui' => 0];
        $daftar = [];

        foreach ($semua as $r) {
            $si = $r->status_inherent;
            $sr = $r->status_residual;

            if ($si === 'DIAJUKAN') {
                $hitung['inherent']++;
            }
            if ($sr === 'DIAJUKAN') {
                $hitung['residual']++;
            }
            if ($si === 'DIAJUKAN' || $sr === 'DIAJUKAN') {
                $hitung['menunggu']++;
            }
            if ($si === 'DITOLAK' || $sr === 'DITOLAK') {
                $hitung['ditolak']++;
            }
            if ($si === 'DISETUJUI' && $sr === 'DISETUJUI') {
                $hitung['disetujui']++;
            }

            $cocok = ($status === 'semua')
                || ($status === 'menunggu' && ($si === 'DIAJUKAN' || $sr === 'DIAJUKAN'))
                || ($status === 'inherent' && $si === 'DIAJUKAN')
                || ($status === 'residual' && $sr === 'DIAJUKAN')
                || ($status === 'ditolak' && ($si === 'DITOLAK' || $sr === 'DITOLAK'));

            if ($cocok) {
                $daftar[] = $r;
            }
        }

        $this->render('manrisk/view_verifikasi', [
            'title'        => 'VERIFIKASI ANALISA',
            'tahun'        => $tahun,
            'filter'       => $filter,
            'status'       => $status,
            'daftar'       => $daftar,
            'hitung'       => $hitung,
            'unit_list'    => $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result(),
            'daftar_tahun' => $this->daftarTahun($tahun),
            'akses_semua'  => $this->aksesSemuaUnit(),
            'boleh_putuskan' => $this->bolehVerifikasi(),
        ]);
    }

    // ------------------------------------------------------------------
    // DETAIL VERIFIKASI
    // ------------------------------------------------------------------
    public function detail($id_register = null)
    {
        if (!$this->pastikanLihat()) {
            return;
        }

        $r = $this->Model_mri_register->getById($id_register);
        if (!$r) {
            $this->pesan('Risiko tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        $analisa = $this->Model_mri_analisa->getByRegister($r->id_register);
        if (!$analisa) {
            $this->pesan('Risiko ini belum memiliki data analisa.', 'warning');
            redirect($this->tujuan);
            return;
        }

        $this->render('manrisk/view_verifikasi_detail', [
            'title'          => 'VERIFIKASI ' . $r->kode_risiko,
            'risiko'         => $r,
            'analisa'        => $analisa,
            'akibat'         => $this->Model_mri_register->getAkibat($r->id_register),
            'tingkat'        => $this->Model_mri_master->getTingkat(),
            'owner_list'     => $this->db->from('mri_risk_owner')->where('status', 1)->order_by('id_risk_owner', 'ASC')->get()->result(),
            'boleh_putuskan' => $this->bolehVerifikasi(),
        ]);
    }

    // ------------------------------------------------------------------
    // KEPUTUSAN: SETUJUI / TOLAK
    // ------------------------------------------------------------------
    public function putuskan($id_register = null, $tahap = null)
    {
        if (!$this->pastikanLihat()) {
            return;
        }
        if (!$this->bolehVerifikasi()) {
            $this->pesan('<strong>Maaf,</strong> hanya Administrator yang boleh memverifikasi.', 'danger');
            redirect($this->tujuan);
            return;
        }
        $r = $this->Model_mri_register->getById($id_register);
        if (!$r || !$this->diposting()) {
            redirect($this->tujuan);
            return;
        }

        $tahap = strtolower((string) $tahap);
        if (!in_array($tahap, ['inherent', 'residual'], true)) {
            $this->pesan('Tahap verifikasi tidak dikenal.', 'danger');
            redirect('manrisk/verifikasi/detail/' . $r->id_register);
            return;
        }

        $aksi = strtolower($this->teks('aksi'));
        if (!in_array($aksi, ['setuju', 'tolak'], true)) {
            $this->pesan('Pilihan keputusan tidak valid.', 'danger');
            redirect('manrisk/verifikasi/detail/' . $r->id_register);
            return;
        }
        $keputusan = $aksi === 'setuju' ? 'DISETUJUI' : 'DITOLAK';
        $catatan = $this->teks('catatan');
        if ($keputusan === 'DITOLAK' && $catatan === '') {
            $this->pesan('Catatan wajib diisi saat menolak pengajuan.', 'warning');
            redirect('manrisk/verifikasi/detail/' . $r->id_register);
            return;
        }

        $ok = $this->Model_mri_analisa->putuskan(
            (int) $r->id_register,
            $tahap,
            $keputusan,
            $catatan,
            $this->session->userdata('nama_pengguna') ?: 'sistem'
        );

        if ($ok) {
            $label = $keputusan === 'DISETUJUI' ? 'disetujui' : 'ditolak';
            $this->pesan('Verifikasi ' . $tahap . ' risiko <strong>' . html_escape($r->kode_risiko)
                . '</strong> ' . $label . '.', $keputusan === 'DISETUJUI' ? 'success' : 'warning');
        } else {
            $this->pesan('Keputusan gagal disimpan. Pastikan status masih <strong>DIAJUKAN</strong>.', 'danger');
        }
        redirect('manrisk/verifikasi/detail/' . $r->id_register);
    }

    // ------------------------------------------------------------------
    // BUKA KEMBALI VERIFIKASI YANG SUDAH DISETUJUI
    // ------------------------------------------------------------------
    public function buka($id_register = null, $tahap = null)
    {
        if (!$this->pastikanLihat()) {
            return;
        }
        if (!$this->bolehVerifikasi()) {
            $this->pesan('<strong>Maaf,</strong> hanya Administrator yang boleh membuka verifikasi.', 'danger');
            redirect($this->tujuan);
            return;
        }
        $r = $this->Model_mri_register->getById($id_register);
        if (!$r || !$this->diposting()) {
            redirect($this->tujuan);
            return;
        }

        $tahap = strtolower((string) $tahap);
        if (!in_array($tahap, ['inherent', 'residual'], true)) {
            $this->pesan('Tahap verifikasi tidak dikenal.', 'danger');
            redirect('manrisk/verifikasi/detail/' . $r->id_register);
            return;
        }
        $catatan = $this->teks('catatan');
        if ($catatan === '') {
            $this->pesan('Catatan alasan wajib diisi saat membuka verifikasi.', 'warning');
            redirect('manrisk/verifikasi/detail/' . $r->id_register);
            return;
        }

        $ok = $this->Model_mri_analisa->bukaVerifikasi(
            (int) $r->id_register,
            $tahap,
            $catatan,
            $this->session->userdata('nama_pengguna') ?: 'sistem'
        );
        if ($ok) {
            $this->pesan('Verifikasi ' . $tahap . ' risiko <strong>' . html_escape($r->kode_risiko)
                . '</strong> dibuka kembali. Unit dapat memperbaiki dan mengajukan ulang.', 'warning');
        } else {
            $this->pesan('Gagal membuka verifikasi. Pastikan status masih <strong>DISETUJUI</strong>.', 'danger');
        }
        redirect('manrisk/verifikasi/detail/' . $r->id_register);
    }
}

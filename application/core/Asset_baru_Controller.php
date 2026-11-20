<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Induk controller modul penyusutan aset baru (asset_baru).
 *
 * Tugasnya hanya tiga:
 *   1. memastikan pengguna sudah login dan berhak membuka modul,
 *   2. menyediakan tahun laporan yang sedang dipakai,
 *   3. menyusun header + navbar + sidebar + isi + footer.
 *
 * Tidak ada aturan bisnis di sini; semua perhitungan ada di
 * application/libraries/Penyusutan_engine.php.
 */
class Asset_baru_Controller extends CI_Controller
{
    /** Tahun laporan yang sedang dilihat. */
    protected $tahun_lap = 2026;

    /** Nama modul untuk jejak audit. */
    protected $modul = 'asset_baru';

    /** Bagian (role) yang boleh membuka modul, sama seperti menu lama. */
    protected $role_boleh = array('Keuangan', 'Administrator', 'Auditor');

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');

        if (!$this->session->userdata('nama_pengguna')) {
            $this->session->set_flashdata(
                'info',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Maaf,</strong> Anda harus login untuk akses halaman ini...
                  </div>'
            );
            redirect('auth');
        }

        if (!in_array((string) $this->session->userdata('bagian'), $this->role_boleh, true)) {
            $this->session->set_flashdata(
                'info',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Maaf,</strong> Anda tidak memiliki hak akses untuk halaman ini...
                  </div>'
            );
            redirect('auth');
        }

        $this->load->database();
        $this->load->helper('asset_baru');
        $this->load->model('Model_tahun_buku_baru');

        $this->tahun_lap = $this->tahun_dipilih();
    }

    /* ------------------------------------------------------------------
     * Tahun
     * ---------------------------------------------------------------- */

    /**
     * Tahun laporan: ?tahun= bila ada, kalau tidak parameter Tahun.
     */
    protected function tahun_dipilih()
    {
        $tahun = (int) $this->input->get('tahun');
        if ($tahun > 0) {
            return $tahun;
        }

        $row = $this->db
            ->get_where('asset_baru_parameter', array('nama_parameter' => 'Tahun'))
            ->row();

        if ($row && (int) $row->nilai > 0) {
            return (int) $row->nilai;
        }

        return (int) date('Y');
    }

    /** Daftar tahun untuk dropdown. */
    protected function daftar_tahun()
    {
        $tahun = ab_tahun_pilihan($this->tahun_lap, 2025);

        foreach ($this->Model_tahun_buku_baru->semua() as $b) {
            if (!in_array((int) $b->tahun, $tahun, true)) {
                $tahun[] = (int) $b->tahun;
            }
        }

        $tahun = array_unique($tahun);
        sort($tahun);

        return $tahun;
    }

    /* ------------------------------------------------------------------
     * Hak akses
     * ---------------------------------------------------------------- */

    /** Hentikan aksi bila pengguna bukan Administrator. */
    protected function wajib_admin($kembali = 'asset_baru/tutup_buku')
    {
        if ((string) $this->session->userdata('level') !== 'Admin') {
            $this->pesan('<strong>Maaf,</strong> tindakan ini hanya boleh dilakukan oleh Administrator.', 'danger');
            redirect($kembali);
        }
    }

    /**
     * Boleh menambah/mengubah data?
     * Auditor hanya membaca; Keuangan dan Administrator boleh menulis.
     */
    protected function boleh_ubah()
    {
        if ((string) $this->session->userdata('bagian') === 'Auditor') {
            return false;
        }

        return (string) $this->session->userdata('level') === 'Admin'
            || (string) $this->session->userdata('bagian') === 'Keuangan';
    }

    /** Hentikan aksi bila pengguna hanya boleh membaca. */
    protected function wajib_ubah($kembali = 'asset_baru/asset')
    {
        if (!$this->boleh_ubah()) {
            $this->pesan('<strong>Maaf,</strong> Anda hanya dapat melihat data pada modul ini.', 'danger');
            redirect($kembali);
        }
    }

    /**
     * Boleh menghapus data?
     * Sengaja lebih ketat daripada boleh_ubah(): hanya level Admin
     * DAN bagian Administrator. Bagian Keuangan tetap boleh menambah
     * dan menyunting, tetapi tidak boleh menghapus.
     */
    protected function boleh_hapus()
    {
        return (string) $this->session->userdata('level') === 'Admin'
            && (string) $this->session->userdata('bagian') === 'Administrator';
    }

    /** Hentikan aksi hapus bila pengguna bukan Admin + Administrator. */
    protected function wajib_hapus($kembali = 'asset_baru/asset')
    {
        if (!$this->boleh_hapus()) {
            $this->pesan(
                '<strong>Maaf,</strong> hapus data hanya boleh dilakukan oleh Administrator.',
                'danger'
            );
            redirect($kembali);
        }
    }

    /* ------------------------------------------------------------------
     * Tampilan
     * ---------------------------------------------------------------- */

    protected function render($view, $data = array(), $title = null)
    {
        if ($title !== null) {
            $data['title'] = $title;
        }
        if (!isset($data['title'])) {
            $data['title'] = 'Penyusutan Aset';
        }

        $data['tahun_lap'] = $this->tahun_lap;
        $data['daftar_tahun'] = $this->daftar_tahun();
        $data['tahun_buku'] = $this->Model_tahun_buku_baru->semua();

        $this->load->view('asset_baru/templates/header', $data);
        $this->load->view('asset_baru/templates/navbar', $data);
        // Sidebar sengaja memakai template milik aplikasi lama supaya menu,
        // tampilan, dan perilakunya sama persis di kedua modul.
        $this->load->view('templates/sidebar', $data);
        $this->load->view($view, $data);
        $this->load->view('asset_baru/templates/footer', $data);
    }

    /**
     * Pesan untuk halaman berikutnya.
     */
    protected function pesan($teks, $jenis = 'success')
    {
        $this->session->set_flashdata(
            'info',
            '<div class="alert alert-' . $jenis . ' alert-dismissible fade show" role="alert">'
            . $teks .
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button></div>'
        );
    }

    /* ------------------------------------------------------------------
     * Jejak audit
     * ---------------------------------------------------------------- */

    protected function catat_log($aksi, $id_data = null, $keterangan = null)
    {
        $pengguna = $this->session->userdata('nama_lengkap');
        if (!$pengguna) {
            $pengguna = $this->session->userdata('nama_pengguna');
        }

        $this->db->insert('asset_baru_log', array(
            'waktu'      => date('Y-m-d H:i:s'),
            'pengguna'   => $pengguna,
            'aksi'       => $aksi,
            'modul'      => $this->modul,
            'id_data'    => $id_data === null ? null : (string) $id_data,
            'keterangan' => $keterangan,
        ));
    }

    /* ------------------------------------------------------------------
     * Bantuan request
     * ---------------------------------------------------------------- */

    protected function teks($kunci, $default = '')
    {
        $nilai = $this->input->post($kunci, true);
        if ($nilai === null) {
            $nilai = $this->input->get($kunci, true);
        }

        return $nilai === null ? $default : trim((string) $nilai);
    }

    protected function angka($kunci, $default = 0)
    {
        $nilai = $this->teks($kunci, '');

        return $nilai === '' ? $default : ab_angka_masuk($nilai);
    }

    protected function diposting()
    {
        return $this->input->method(true) === 'POST';
    }
}

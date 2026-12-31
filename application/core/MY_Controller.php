<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Base controller modul manrisk (SNI ISO 31000:2018).
 *
 * Modul baru ini berdiri sendiri: prefix tabel mri_, folder controllers/
 * manrisk, folder views/manrisk. Tidak ada satu pun berkas legacy yang
 * diubah untuk membangunnya.
 *
 * Yang diwarisi dari pola legacy (agar tampilan & hak akses konsisten):
 *   - cek login memakai session 'nama_pengguna'
 *   - pemilihan sidebar berdasar session 'bagian'
 *   - akses menyeluruh atas unit untuk Administrator/Keuangan/Publik/Auditor
 *
 * Yang berbeda dari legacy (perbaikan sadar, tidak mengubah perilaku lama):
 *   - pemilihan sidebar dipusatkan di satu tempat; legacy menuliskan
 *     percabangan if/else yang sama pada hampir setiap method controller
 *   - header hanya dimuat sekali (pada cabang Administrator di controller
 *     legacy header dimuat dua kali)
 */
class MY_Controller extends CI_Controller
{
    /** Role yang boleh melihat seluruh unit. */
    protected $role_semua_unit = ['Administrator', 'Keuangan', 'Publik', 'Auditor'];

    /** Cache pemetaan unit dari role bila session id_bagian kosong. */
    private $unitDariBagian = null;

    /** Pemetaan role -> berkas sidebar. */
    protected $sidebar = [
        'Administrator'  => 'templates/sidebar',
        'Keuangan'       => 'templates/sidebar',
        'Auditor'        => 'templates/sidebar',
        'Publik'         => 'templates/sidebar_publik',
        'Umum'           => 'templates/sidebar_umum',
        'Langgan'        => 'templates/sidebar_langgan',
        'Perencanaan'    => 'templates/sidebar_rencana',
        'Pemeliharaan'   => 'templates/sidebar_pelihara',
        'UPK'            => 'templates/sidebar_upk',
    ];

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('nama_pengguna')) {
            $this->session->set_flashdata(
                'info',
                '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>Maaf,</strong> Anda harus login untuk akses halaman ini...
                      </div>'
            );
            redirect('auth');
        }
    }

    /** Session 'bagian' (role) pengguna aktif. */
    protected function bagian()
    {
        return (string) $this->session->userdata('bagian');
    }

    /** Apakah role ini boleh melihat seluruh unit? */
    protected function aksesSemuaUnit()
    {
        return in_array($this->bagian(), $this->role_semua_unit, true);
    }

    /**
     * Role unit (UPK/PIC bagian): terikat pada satu unit dan bukan akun
     * langganan. Role lintas unit (Administrator/Keuangan/Publik/Auditor)
     * tidak termasuk di sini.
     */
    protected function roleUnit()
    {
        $b = $this->bagian();
        return $b !== '' && $b !== 'Langgan' && !$this->aksesSemuaUnit();
    }

    /**
     * Siapa yang boleh mengisi identifikasi risiko + inherent dan residual.
     * UPK/PIC unit mengisi unitnya sendiri; Administrator sebagai superuser.
     * Role lintas unit lain (Keuangan/Publik/Auditor) hanya membaca.
     */
    protected function bolehIsiRisiko()
    {
        return $this->bagian() === 'Administrator' || $this->roleUnit();
    }

    /**
     * Hanya Administrator/Tim Satgas MR yang menetapkan nilai & keputusan
     * evaluasi risiko. UPK/PIC dan role lain hanya membaca hasilnya.
     */
    protected function bolehEvaluasi()
    {
        return $this->bagian() === 'Administrator';
    }

    /** Hanya Administrator yang boleh memverifikasi analisa. */
    protected function bolehVerifikasi()
    {
        return $this->bagian() === 'Administrator';
    }

    /** Administrator & Auditor boleh membuka antrean verifikasi (Auditor baca-saja). */
    protected function bolehLihatVerifikasi()
    {
        return in_array($this->bagian(), ['Administrator', 'Auditor'], true);
    }

    /**
     * Hanya Administrator yang boleh merekonsiliasi objektif RKAP.
     * Rekonsiliasi = mengonfirmasi angka RKAP dan mengunci objektif dari
     * perubahan unit. UPK/PIC cukup mengisi, tidak menandai SELESAI sendiri.
     */
    protected function bolehRekonsiliasi()
    {
        return $this->bagian() === 'Administrator';
    }

    /**
     * Unit yang dipaksa pada query. null = tanpa batasan (akses menyeluruh).
     * @return int|null
     */
    protected function unitPaksa()
    {
        if ($this->aksesSemuaUnit()) {
            return null;
        }
        $id = $this->session->userdata('id_bagian');
        if ($id !== null && $id !== '') {
            return (int) $id;
        }

        // Sebagian akun lama tidak memiliki id_bagian karena nama_lengkap
        // berbeda dengan nama_bagian (mis. "Bagian Pemeliharaan" vs
        // "Pemeliharaan"). Petakan lewat role agar filter unit tetap bekerja.
        if ($this->unitDariBagian === null) {
            $bagian = $this->bagian();
            $row = $bagian !== ''
                ? $this->db->get_where('bagian_upk', ['nama_bagian' => $bagian])->row()
                : null;
            $this->unitDariBagian = $row ? (int) $row->id_bagian : 0;
        }
        return $this->unitDariBagian > 0 ? $this->unitDariBagian : null;
    }

    /** Nama berkas sidebar untuk role aktif. */
    protected function namaSidebar()
    {
        $b = $this->bagian();
        return isset($this->sidebar[$b]) ? $this->sidebar[$b] : 'templates/sidebar';
    }

    /**
     * Susun blok header + navbar + sidebar + isi + footer.
     *
     * @param string $view isi, mis. 'manrisk/view_dashboard'
     * @param array  $data variabel untuk view
     * @param string $title judul tab (opsional, mengisi $data['title'])
     */
    protected function render($view, $data = [], $title = null)
    {
        if ($title !== null) {
            $data['title'] = $title;
        }
        if (!isset($data['title'])) {
            $data['title'] = 'MANAJEMEN RISIKO';
        }

        $this->load->view('templates/header', $data);
        $this->load->view('templates/navbar');
        $this->load->view($this->namaSidebar());
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }

    /**
     * Pesan sukses/galat yang tampil di halaman berikutnya.
     * @param string $teks isi pesan (boleh HTML)
     * @param string $jenis 'success' | 'danger' | 'warning' | 'info'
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

    /** Cache tahun aktif dari setting agar tidak query berulang. */
    private $tahunAktifCache = null;

    /**
     * Tahun siklus manajemen risiko yang dipakai halaman ini.
     *
     * Urutan resolusi:
     *   1. parameter URL ?tahun=
     *   2. setting tahun_aktif (menu Pengaturan)
     *   3. $default bila diberikan
     *   4. fallback aman: tahun berjalan, minimal 2027
     *
     * @param int|null $default
     * @return int
     */
    protected function tahunAktif($default = null)
    {
        $t = (int) $this->input->get('tahun');
        if ($t > 0) {
            return $t;
        }

        if ($this->tahunAktifCache === null) {
            $this->load->model('Model_mri_pengaturan');
            $this->tahunAktifCache = (int) $this->Model_mri_pengaturan->getTahunAktif();
        }
        if ($this->tahunAktifCache > 0) {
            return $this->tahunAktifCache;
        }

        if ($default !== null) {
            return (int) $default;
        }

        $kini = (int) date('Y');
        return $kini < 2027 ? 2027 : $kini;
    }

    /**
     * Daftar tahun untuk dropdown filter.
     *
     * Menggabungkan tahun yang benar-benar ada di tabel manrisk dengan
     * tahun aktif, tahun berjalan, tahun berikutnya, dan tahun yang sedang
     * dipilih. Selalu memuat minimal 2027 (modul baru).
     *
     * @param int|null $tahunTerpilih
     * @return int[]
     */
    protected function daftarTahun($tahunTerpilih = null)
    {
        $tahun = [];

        foreach ([
            'mri_register',
            'mri_lingkup',
            'mri_objektif',
            'mri_monitoring',
            'mri_laporan',
            'mri_appetite',
            'mri_checklist_target',
            'mri_komunikasi',
            'mri_riwayat_skor',
        ] as $tabel) {
            if (!$this->db->table_exists($tabel) || !$this->db->field_exists('tahun', $tabel)) {
                continue;
            }
            foreach ($this->db->select('tahun')->distinct()->from($tabel)->get()->result() as $r) {
                $tahun[] = (int) $r->tahun;
            }
        }

        $kini = (int) date('Y');
        $tahun[] = $this->tahunAktif();
        $tahun[] = $kini;
        $tahun[] = $kini + 1;
        if ($tahunTerpilih !== null && (int) $tahunTerpilih > 0) {
            $tahun[] = (int) $tahunTerpilih;
        }

        $tahun = array_values(array_unique(array_filter($tahun, function ($t) {
            return (int) $t >= 2027;
        })));
        sort($tahun);

        return $tahun;
    }

    /**
     * Nilai integer aman dari request.
     * @param string $kunci nama kunci GET/POST
     * @param int|null $default
     * @return int|null
     */
    protected function angka($kunci, $default = null)
    {
        $sumber = $this->input->post($kunci, true);
        if ($sumber === null) {
            $sumber = $this->input->get($kunci);
        }
        if ($sumber === null || $sumber === '') {
            return $default;
        }
        return (int) $sumber;
    }

    /**
     * Teks bersih dari request.
     * @param string $kunci
     * @return string
     */
    protected function teks($kunci)
    {
        $sumber = $this->input->post($kunci, true);
        if ($sumber === null) {
            $sumber = $this->input->get($kunci);
        }
        return is_string($sumber) ? trim($sumber) : '';
    }

    /**
     * Apakah permintaan ini POST?
     * @return bool
     */
    protected function diposting()
    {
        return $this->input->method(true) === 'POST';
    }

    /**
     * Kirim user kembali ke daftar dengan pesan bila tidak berhak.
     *
     * @param int|null $id_upk unit pemilik data
     * @param string   $tujuan route tujuan bila ditolak
     * @return bool true = boleh lanjut, false = sudah dialihkan
     */
    protected function tolakBilaBukanUnit($id_upk, $tujuan)
    {
        if ($this->aksesSemuaUnit()) {
            return true;
        }
        $paks = $this->unitPaksa();
        if ($paks !== null && $id_upk !== null && (int) $id_upk !== $paks) {
            $this->pesan('<strong>Maaf,</strong> Anda hanya dapat mengelola data unit sendiri.', 'danger');
            redirect($tujuan);
            return false;
        }
        return true;
    }
}

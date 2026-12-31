<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Risk Register — identifikasi risiko (ISO 31000:2018 Klausa 6.2 - 6.3).
 *
 * Menangani daftar, detail (dengan tahapan siklus), formulir tambah/ubah,
 * serta penonaktifan. Analisis, evaluasi, perlakuan, dan monitoring
 * dipegang controller masing-masing agar satu tanggung jawab per berkas.
 */
class Register extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->load->model('Model_mri_register');
        $this->load->model('Model_mri_risk_owner');
        $this->load->model('Model_mri_master');
        $this->load->model('Model_mri_lingkup');
        $this->load->model('Model_mri_analisa');
        $this->load->model('Model_mri_evaluasi');
        $this->load->model('Model_mri_perlakuan');
        $this->load->model('Model_mri_pengaturan');
        $this->load->library('form_validation');
    }

    /** Route tujuan bila ditolak akses. */
    private $tujuan = 'manrisk/register';

    /** Filter daftar dari request. */
    private function filter()
    {
        $f = [];
        $id_upk = $this->angka('id_upk');
        if (!$this->aksesSemuaUnit()) {
            $id_upk = $this->unitPaksa();
        }
        if ($id_upk) {
            $f['id_upk'] = $id_upk;
        }
        foreach (['id_kategori', 'triwulan'] as $k) {
            $v = $this->angka($k);
            if ($v) {
                $f[$k] = $v;
            }
        }
        foreach (['tipe_risiko', 'status_risiko', 'status_kendali', 'q'] as $k) {
            $v = $this->teks($k);
            if ($v !== '') {
                $f[$k] = $v;
            }
        }
        if ($this->angka('id_proses')) {
            $f['id_proses'] = $this->angka('id_proses');
        }
        if ($this->angka('id_objektif')) {
            $f['id_objektif'] = $this->angka('id_objektif');
        }
        $f['tahun'] = $this->tahunAktif();
        return $f;
    }

    /**
     * Kode risiko berikutnya untuk sebuah segmen (dipakai form via XHR).
     * Mengembalikan teks polos agar bisa dibaca langsung oleh JavaScript.
     */
    public function saranKode($segmen = 'OPR')
    {
        $kat = $this->input->get('kat');
        $this->output
            ->set_content_type('text/plain', 'utf-8')
            ->set_output($this->Model_mri_register->kodeBerikut($segmen, $kat ?: 'RS'));
    }

    // ------------------------------------------------------------------
    // DAFTAR
    // ------------------------------------------------------------------
    public function index()
    {
        $f = $this->filter();

        // Register menampilkan semua risiko. Filter diproses hanya dipakai
        // lewat parameter ?tampil=diproses / ?tampil=belum bila diperlukan;
        // default (tanpa parameter) = semua risiko.
        $tampil = $this->teks('tampil');
        if ($tampil === 'diproses') {
            $f['diproses'] = 1;
        } elseif ($tampil === 'belum') {
            $f['diproses'] = 0;
        } else {
            $tampil = 'semua';
            // tanpa filter diproses
        }
        $f['tampil'] = $tampil;

        $data = [
            'title'          => 'Daftar Identifikasi Risiko',
            'tahun'          => $f['tahun'],
            'filter'         => $f,
            'daftar'         => $this->Model_mri_register->getListDenganSkor($f),
            'unit_list'      => $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result(),
            'kategori_list'  => $this->Model_mri_master->getKategori(),
            'proses_list'    => $this->Model_mri_master->getProses(),
            'objektif_list'  => $this->Model_mri_lingkup->getObjektif($f['tahun']),
            'daftar_tahun'   => $this->daftarTahun($f['tahun']),
            'tingkat'        => $this->Model_mri_master->getTingkat(),
            'akses_semua'    => $this->aksesSemuaUnit(),
            'boleh_tulis'    => $this->Model_mri_pengaturan->bolehUbah('input_risiko', $f['tahun']),
            'boleh_isi'       => $this->bolehIsiRisiko(),
            'boleh_verifikasi' => $this->bolehVerifikasi(),
            'boleh_toggle'    => $this->bagian() === 'Administrator',
            'boleh_nonaktif'  => $this->bagian() === 'Administrator',
        ];

        $this->render('manrisk/view_register', $data);
    }

    /**
     * Profil Risiko — daftar khusus risiko yang ditandai diproses.
     * Tidak menambah menu sidebar; diakses dari tombol di Register.
     */
    public function profil()
    {
        $f = $this->filter();
        $f['diproses'] = 1;
        $f['tampil'] = 'diproses';

        $data = [
            'title'          => 'PROFIL RISIKO',
            'tahun'          => $f['tahun'],
            'filter'         => $f,
            'daftar'         => $this->Model_mri_register->getListDenganSkor($f),
            'unit_list'      => $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result(),
            'kategori_list'  => $this->Model_mri_master->getKategori(),
            'proses_list'    => $this->Model_mri_master->getProses(),
            'objektif_list'  => $this->Model_mri_lingkup->getObjektif($f['tahun']),
            'daftar_tahun'   => $this->daftarTahun($f['tahun']),
            'tingkat'        => $this->Model_mri_master->getTingkat(),
            'akses_semua'    => $this->aksesSemuaUnit(),
            'boleh_tulis'    => $this->Model_mri_pengaturan->bolehUbah('input_risiko', $f['tahun']),
            'boleh_isi'       => $this->bolehIsiRisiko(),
            'boleh_verifikasi' => $this->bolehVerifikasi(),
            'boleh_toggle'    => ($this->bagian() === 'Administrator'),
            'profil_mode'     => true,
            'boleh_nonaktif'  => ($this->bagian() === 'Administrator'),
        ];

        $this->render('manrisk/view_register', $data);
    }

    /**
     * Tandai / batalkan risiko yang akan dilanjutkan ke analisa.
     * Hanya admin & operator (boleh isi risiko) yang boleh.
     */
    public function toggleDiproses()
    {
        if ($this->bagian() !== 'Administrator') {
            $this->pesan('Anda tidak berhak mengubah status pemrosesan risiko.', 'warning');
            redirect('manrisk/register');
            return;
        }

        $ids = (array) $this->input->post('id_register');
        $aksi = (string) $this->input->post('aksi');
        $nilai = ($aksi === 'batalkan') ? 0 : 1;

        $n = $this->Model_mri_register->setDiproses($ids, $nilai);
        if ($n > 0) {
            $this->pesan($n . ' risiko ' . ($nilai ? 'ditandai diproses' : 'dibatalkan dari proses') . '.');
        } else {
            $this->pesan('Tidak ada risiko yang dipilih.', 'warning');
        }

        $ref = $this->input->server('HTTP_REFERER');
        redirect($ref ? $ref : 'manrisk/register');
    }

    /**
     * Cetak Formulir Identifikasi Risiko (Lampiran 2 BPKP) ke PDF memakai
     * Dompdf, sama seperti modul Assessment/Laporan/Monev.
     *
     * Delapan kolom BPKP: No, Kegiatan, Tujuan Kegiatan, Kode Risiko,
     * Pernyataan Risiko, Sebab, UC/C, dan Dampak. Dampak diambil dari
     * mri_akibat (naratif), bukan skor 1-5 di mri_analisa.
     */
    public function cetak_pdf()
    {
        $f = $this->filter();
        $daftar = $this->Model_mri_register->getListDenganSkor($f);
        $akibat = $this->Model_mri_register->ambilAkibatBanyak(array_column($daftar, 'id_register'));

        // Penandatangan dari menu Pengaturan · Petugas TTD
        $ttdKetua = $this->Model_mri_risk_owner->getTtdByKode('KETUA_SATGAS_MR');
        $ttdDirektur = $this->Model_mri_risk_owner->getTtdByKode('DIREKTUR');
        $ttdPemilik = null;
        if (!empty($f['id_upk'])) {
            $ttdPemilik = $this->Model_mri_risk_owner->getTtdByKode('PJR_B' . (int) $f['id_upk']);
            if (!$ttdPemilik) {
                foreach ($this->Model_mri_risk_owner->getPetugasTtd(true) as $t) {
                    if ((int) $t->id_bagian === (int) $f['id_upk']) {
                        $ttdPemilik = $t;
                        break;
                    }
                }
            }
        }

        $namaUnit = 'Semua Unit';
        if (!empty($f['id_upk'])) {
            $unit = $this->db->from('bagian_upk')
                ->where('id_bagian', (int) $f['id_upk'])
                ->get()->row();
            if ($unit) {
                $namaUnit = $unit->nama_bagian;
            }
        }

        $nama = 'Formulir_Identifikasi_Risiko_' . (int) $f['tahun'];
        if ($namaUnit !== 'Semua Unit') {
            $unitNama = preg_replace('/[^A-Za-z0-9]+/', '_', $namaUnit);
            $nama .= '_' . trim($unitNama, '_');
        }

        $this->load->library('Pdf');
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->filename = $nama . '.pdf';
        $this->pdf->generate('manrisk/cetak_identifikasi_pdf', [
            'title'        => 'DAFTAR IDENTIFIKASI RISIKO',
            'tahun'        => (int) $f['tahun'],
            'filter'       => $f,
            'daftar'       => $daftar,
            'akibat'       => $akibat,
            'nama_unit'    => $namaUnit,
            'akses_semua'  => $this->aksesSemuaUnit(),
            'ttd_pemilik'  => $ttdPemilik,
            'ttd_ketua'    => $ttdKetua,
            'ttd_direktur' => $ttdDirektur,
        ]);
    }

    // ------------------------------------------------------------------
    // DETAIL — identifikasi + ringkasan seluruh tahapan siklus
    // ------------------------------------------------------------------
    public function detail($id = null)
    {
        $r = $this->Model_mri_register->getById($id);
        if (!$r) {
            $this->pesan('Risiko tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->tolakBilaBukanUnit($r->id_upk, $this->tujuan)) {
            return;
        }

        $data = [
            'title'      => 'DETAIL RISIKO ' . $r->kode_risiko,
            'risiko'     => $r,
            'akibat'     => $this->Model_mri_register->getAkibat($r->id_register),
            'proses'     => $this->Model_mri_register->getProses($r->id_register),
            'objektif'   => $this->Model_mri_register->getObjektifTerkait($r->id_register),
            'analisa'    => $this->Model_mri_analisa->getByRegister($r->id_register),
            'evaluasi'   => $this->Model_mri_evaluasi->getRiwayatEvaluasi($r->id_register),
            'perlakuan'  => $this->Model_mri_perlakuan->getByRegister($r->id_register),
            'monitoring' => $this->Model_mri_perlakuan->getMonitorByRegister($r->id_register),
            'riwayat'    => $this->Model_mri_evaluasi->getRiwayatSkor($r->id_register),
            'tingkat'    => $this->Model_mri_master->getTingkat(),
            'owner_list' => $this->db->from('mri_risk_owner')->where('status', 1)->order_by('id_risk_owner', 'ASC')->get()->result(),
            'pic_list'   => $this->db->from('mri_pic')->where('status', 1)->order_by('nama_pic', 'ASC')->get()->result(),
            'boleh_tulis' => $this->Model_mri_pengaturan->bolehUbah('input_risiko', (int) $r->tahun),
            'boleh_perlakuan' => $this->Model_mri_pengaturan->bolehUbah('penanganan_risiko', (int) $r->tahun),
            'boleh_monitoring' => $this->Model_mri_pengaturan->bolehUbah('monitoring_risiko', (int) $r->tahun),
            'boleh_isi'   => $this->bolehIsiRisiko(),
            'boleh_verifikasi' => $this->bolehVerifikasi(),
        ];

        $this->render('manrisk/view_register_detail', $data);
    }

    // ------------------------------------------------------------------
    // FORM TAMBAH / UBAH
    // ------------------------------------------------------------------
    public function form($id = null)
    {
        $risiko = null;
        if ($id) {
            $risiko = $this->Model_mri_register->getById($id);
            if (!$risiko) {
                $this->pesan('Risiko tidak ditemukan.', 'warning');
                redirect($this->tujuan);
                return;
            }
            if (!$this->tolakBilaBukanUnit($risiko->id_upk, $this->tujuan)) {
                return;
            }
        }

        $tahunForm = $risiko ? (int) $risiko->tahun : $this->tahunAktif();

        // Hanya UPK/PIC unit (dan Administrator) yang boleh mengisi identifikasi.
        if (!$this->bolehIsiRisiko()) {
            $this->pesan('<strong>Maaf,</strong> identifikasi risiko hanya dapat diisi UPK/PIC unit. '
                . 'Role Anda hanya dapat melihat data.', 'danger');
            redirect($id ? 'manrisk/register/detail/' . $id : $this->tujuan);
            return;
        }

        // Identifikasi + inherent yang sedang menunggu/sudah diverifikasi
        // dibekukan. Administrator membuka kembali lewat menu Verifikasi.
        $analisaForm = $id ? $this->Model_mri_analisa->getByRegister($id) : null;
        $statusInherent = $analisaForm ? $analisaForm->status_inherent : null;
        if (in_array($statusInherent, ['DIAJUKAN', 'DISETUJUI'], true)) {
            $ket = $statusInherent === 'DIAJUKAN'
                ? 'sedang menunggu verifikasi Administrator'
                : 'sudah diverifikasi Administrator';
            $this->pesan('Identifikasi risiko <strong>' . html_escape($risiko->kode_risiko) . '</strong> ' . $ket
                . '. Data tidak dapat diubah sampai Administrator membuka kembali verifikasi.', 'warning');
            redirect('manrisk/register/detail/' . $id);
            return;
        }

        // Nilai awal segmen & urut: saat ubah, ambil dari kode risiko yang
        // tersimpan; saat validasi gagal, ikuti pilihan terakhir pengguna.
        // Simpan nilai asli dari database untuk dicek kembali jika form gagal validasi.
        $kodeAcuanAwal = $risiko ? $risiko->kode_risiko : $this->Model_mri_register->kodeBerikut('OPR');
        $kodeAcuan = $kodeAcuanAwal;
        if ($this->diposting()) {
            $kodeBaruPost = $this->teks('kode_risiko');
            $kodeAcuan = $kodeBaruPost ?: $kodeAcuanAwal;
        }
        $segmenTerpilih = 'OPR';
        $urutTerpilih = 1;
        if (preg_match('/^IJT-([A-Za-z0-9]+)-(\d+)$/', strtoupper(trim($kodeAcuan)), $m)) {
            $segmenTerpilih = $m[1];
            $urutTerpilih = (int) $m[2];
        } elseif (preg_match('/^([A-Za-z0-9]+)\.(\d+)\.([A-Za-z0-9]+)\.(\d{4})$/', strtoupper(trim($kodeAcuan)), $m)) {
            $urutTerpilih = (int) $m[2];
            $segmenTerpilih = $m[3];
        }
        // Jika edit dan kode asli ada, gunakan segment & urut dari kode asli
        // Ini memastikan data lama tetap terlihat jika user tidak sentuh segmen/urut
        if ($risiko && !$this->diposting()) {
            $kodeLama = strtoupper(trim($risiko->kode_risiko));
            if (preg_match('/^IJT-([A-Za-z0-9]+)-(\d+)$/', $kodeLama, $m)) {
                $segmenTerpilih = $m[1];
                $urutTerpilih = (int) $m[2];
            } elseif (preg_match('/^([A-Za-z0-9]+)\.(\d+)\.([A-Za-z0-9]+)\.(\d{4})$/', $kodeLama, $m)) {
                $urutTerpilih = (int) $m[2];
                $segmenTerpilih = $m[3];
            }
        }
        if ($this->diposting()) {
            $segmenPost = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $this->input->post('segmen')));
            if ($segmenPost !== '') {
                $segmenTerpilih = $segmenPost;
            }
            $urutPost = (int) $this->input->post('kode_urut');
            if ($urutPost > 0) {
                $urutTerpilih = $urutPost;
            }
        }

        $boleh = $this->Model_mri_pengaturan->bolehUbah('input_risiko', $tahunForm);
        if (!$boleh) {
            $this->pesan('Register risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect($id ? 'manrisk/register/detail/' . $id : $this->tujuan);
            return;
        }
        // role terbatas hanya boleh mengelola unitnya sendiri
        if (!$this->aksesSemuaUnit() && $id === null) {
            if ($this->unitPaksa() === null) {
                $this->pesan('Unit Anda belum terpetakan, hubungi Administrator.', 'danger');
                redirect($this->tujuan);
                return;
            }
        }

        $aturan = [
            ['kode_risiko', 'Kode Risiko', 'required|trim|max_length[30]'],
            ['tahun', 'Tahun', 'required|integer'],
            ['id_upk', 'Unit / Bagian', 'required|integer'],
            ['id_kategori', 'Kategori', 'required|integer'],
            ['tipe_risiko', 'Tipe Risiko', 'required|in_list[Ancaman,Peluang]'],
            ['kegiatan', 'Kegiatan', 'required|trim'],
            ['tujuan_kegiatan', 'Tujuan Kegiatan', 'required|trim'],
            ['peristiwa_risiko', 'Peristiwa Risiko', 'required|trim'],
            ['penyebab', 'Penyebab', 'required|trim'],
            ['inherent_l', 'Likelihood Inherent', 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]'],
            ['inherent_d', 'Dampak Inherent', 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]'],
        ];
        foreach ($aturan as $a) {
            $this->form_validation->set_rules($a[0], $a[1], $a[2]);
        }
        $this->form_validation->set_message('required', '%s masih kosong');
        $this->form_validation->set_message('in_list', '%s tidak valid');
        $this->form_validation->set_message('greater_than_equal_to', '%s minimal %s');
        $this->form_validation->set_message('less_than_equal_to', '%s maksimal %s');

        // Dampak wajib minimal satu. Dibaca lebih awal agar bisa ikut
        // divalidasi sebelum data disimpan.
        $akibatPost = $this->bacaDampak();
        $errorDampak = '';
        $lolosValidasi = $this->diposting() && $this->form_validation->run() === true;
        if ($lolosValidasi && !$akibatPost) {
            $lolosValidasi = false;
            $errorDampak = 'Dampak masih kosong — isi minimal satu dampak.';
        }
        $objektifPost = (array) $this->input->post('objektif');
        if ($lolosValidasi && !$objektifPost) {
            $lolosValidasi = false;
            $errorDampak = ($errorDampak !== '' ? $errorDampak . ' ' : '')
                . 'Objektif RKAP terkait wajib dipilih minimal satu.';
        }

        if ($lolosValidasi) {
            $unit = (int) $this->input->post('id_upk', true);
            if (!$this->tolakBilaBukanUnit($unit, $this->tujuan)) {
                return;
            }

            $kodeBaru = $this->teks('kode_risiko');
            if (!$this->Model_mri_register->kodeTersedia($kodeBaru, $id)) {
                $this->pesan('<strong>Kode risiko</strong> sudah dipakai risiko lain.', 'danger');
                redirect('manrisk/register/form' . ($id ? '/' . $id : ''));
                return;
            }

            $proses = $this->input->post('proses', true);
            $objektif = $this->input->post('objektif', true);

            // Sasaran/KPI diambil otomatis dari Objektif RKAP terkait (gabungan).
            $sasaranKpiAuto = '';
            if (is_array($objektif) && $objektif) {
                $rowsObj = $this->db->where_in('id_objektif', array_map('intval', $objektif))
                    ->get('mri_objektif')->result();
                $ind = [];
                foreach ($rowsObj as $o) {
                    if (trim((string) $o->indikator) !== '') {
                        $ind[] = trim((string) $o->indikator);
                    }
                }
                $sasaranKpiAuto = implode('; ', $ind);
            }
            if ($sasaranKpiAuto === '') {
                $sasaranKpiAuto = $this->teks('sasaran_kpi');
            }

            $d = [
                'kode_risiko'      => strtoupper($kodeBaru),
                'tahun'            => (int) $this->input->post('tahun', true),
                'triwulan_awal'    => (int) $this->input->post('triwulan_awal', true) ?: 1,
                'id_upk'           => $unit,
                'id_lingkup'       => $this->angka('id_lingkup') ?: null,
                'id_kategori'      => (int) $this->input->post('id_kategori', true),
                'tipe_risiko'      => $this->input->post('tipe_risiko', true),
                'kegiatan'         => $this->teks('kegiatan'),
                'tujuan_kegiatan'  => $this->teks('tujuan_kegiatan'),
                'sasaran_kpi'      => $sasaranKpiAuto,
                'sumber_risiko'    => $this->teks('sumber_risiko'),
                'penyebab'         => $this->teks('penyebab'),
                'peristiwa_risiko' => $this->teks('peristiwa_risiko'),
                'indikator_emerging' => $this->teks('indikator_emerging'),
                'asumsi_bias'      => $this->teks('asumsi_bias'),
                'status_kendali'   => in_array($this->teks('status_kendali'), ['C', 'UC'], true) ? $this->teks('status_kendali') : 'UC',
                'status_risiko'    => in_array($this->teks('status_risiko'), ['AKTIF', 'SELESAI', 'NONAKTIF'], true) ? $this->teks('status_risiko') : 'AKTIF',
                'keterangan'       => $this->teks('keterangan'),
            ];

            // Pernyataan risiko tidak lagi diketik manual: disusun dari
            // penyebab + peristiwa + seluruh dampak (Lampiran 2 BPKP kolom 5).
            $akibat = $akibatPost;
            $d['risiko'] = $this->susunRumusan(
                $d['penyebab'],
                $d['peristiwa_risiko'],
                array_column($akibat, 'akibat')
            );

            // Register dan skor inherent harus tersimpan bersama: risiko tanpa
            // inherent tidak boleh lolos, karena inherent wajib pada tahap ini.
            // Transaksi luar ini membungkus transaksi di dalam model register.
            $this->db->trans_begin();

            $baru = $this->Model_mri_register->simpan($id, $d, $akibat, (array) $proses, (array) $objektif);

            if ($baru) {
                // Inherent disimpan ke mri_analisa sebagai satu-satunya sumber
                // skor. Residual sengaja dibiarkan kosong sampai menu Analisa.
                $inherenTersimpan = $this->Model_mri_analisa->simpanInherent(
                    $baru,
                    $this->input->post('inherent_l', true),
                    $this->input->post('inherent_d', true)
                );

                if ($inherenTersimpan) {
                    $this->db->trans_commit();
                    $this->pesan('Risiko <strong>' . html_escape($d['kode_risiko']) . '</strong> berhasil disimpan. '
                        . 'Skor inherent tersimpan; residual diisi di menu Analisa.');
                    redirect('manrisk/register/detail/' . $baru);
                    return;
                }

                // Batalkan juga register agar tidak ada risiko tanpa inherent.
                $this->db->trans_rollback();
                $this->pesan('Risiko <strong>' . html_escape($d['kode_risiko']) . '</strong> gagal disimpan '
                    . 'karena skor inherent tidak dapat ditulis. Silakan ulangi.', 'danger');
                redirect('manrisk/register/form' . ($id ? '/' . $id : ''));
                return;
            }

            $this->db->trans_rollback();
            $this->pesan('Gagal menyimpan risiko.', 'danger');
            redirect('manrisk/register/form' . ($id ? '/' . $id : ''));
            return;
        }

        // Pilihan relasi: dari database saat membuka data lama
        $prosesDipilih = $id ? array_column($this->Model_mri_register->getProses($id), 'id_proses') : [];
        $objektifDipilih = $id ? array_column($this->Model_mri_register->getObjektifTerkait($id), 'id_objektif') : [];
        // Jika form diposting (submit), gabungkan dengan nilai POST agar centang tidak hilang
        // tapi pastikan nilai asli dari database tetap menjadi referensi utama
        if ($this->diposting()) {
            $prosesPost = array_map('intval', (array) $this->input->post('proses'));
            $objektifPost = array_map('intval', (array) $this->input->post('objektif'));
            // Gunakan POST value jika ada, otherwise tetap gunakan nilai dari database
            $prosesDipilih = !$this->input->post('proses') ? $prosesDipilih : $prosesPost;
            $objektifDipilih = !$this->input->post('objektif') ? $objektifDipilih : $objektifPost;
        }

        // Dampak yang ditampilkan: hasil POST bila validasi gagal, selain itu
        // dari database (mode ubah).
        $akibatTampil = $id ? $this->Model_mri_register->getAkibat($id) : [];
        if ($this->diposting() && $akibatPost) {
            $akibatTampil = array_map(function ($a) {
                return (object) $a;
            }, $akibatPost);
        }

        // UPK/PIC hanya boleh memilih sasaran/KPI milik unitnya sendiri;
        // Administrator dan role lintas unit tetap melihat semuanya.
        $unitSaring = $this->aksesSemuaUnit()
            ? null
            : ($risiko ? (int) $risiko->id_upk : $this->unitPaksa());

        $data = [
            'title'          => $id ? 'UBAH RISIKO' : 'TAMBAH RISIKO',
            'risiko'         => $risiko,
            'analisa'        => $analisaForm,
            'status_inherent' => $statusInherent,
            'tahun'          => $tahunForm,
            'akibat'         => $akibatTampil,
            'error_dampak'   => $errorDampak,
            'proses_dipilih' => $prosesDipilih,
            'objektif_dipilih' => $objektifDipilih,
            'segmen_terpilih' => $segmenTerpilih,
            'urut_terpilih'   => $urutTerpilih,
            'unit_list'      => $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result(),
            'kategori_list'  => $this->Model_mri_master->getKategori(),
            'proses_list'    => $this->Model_mri_master->getProses(),
            'objektif_list'  => $this->Model_mri_lingkup->getObjektif($tahunForm, null, null, $unitSaring),
            'lingkup_list'   => $this->Model_mri_lingkup->getLingkup($tahunForm),
            'saran_kode'     => $id && $risiko ? $risiko->kode_risiko
                : $this->Model_mri_register->kodeBerikut('OPR', 'RS'),
            'segmen_list'    => $this->Model_mri_register->daftarSegmen(),
            'tingkat'        => $this->Model_mri_master->getTingkat(),
            'akses_semua'    => $this->aksesSemuaUnit(),
            'unit_paksa'     => $this->unitPaksa(),
            'boleh_verifikasi' => $this->bolehVerifikasi(),
        ];

        $this->render('manrisk/view_register_form', $data);
    }

    // ------------------------------------------------------------------
    // AJUKAN VERIFIKASI IDENTIFIKASI + INHERENT
    // ------------------------------------------------------------------
    public function ajukanInherent($id = null)
    {
        $r = $this->Model_mri_register->getById($id);
        if (!$r) {
            $this->pesan('Risiko tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->tolakBilaBukanUnit($r->id_upk, $this->tujuan)) {
            return;
        }
        if (!$this->diposting() || !$this->bolehIsiRisiko() || $this->bolehVerifikasi()) {
            $this->pesan('<strong>Maaf,</strong> pengajuan verifikasi tidak dapat dilakukan.', 'danger');
            redirect('manrisk/register/detail/' . $id);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('input_risiko', (int) $r->tahun)) {
            $this->pesan('Register sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect('manrisk/register/detail/' . $id);
            return;
        }

        $ok = $this->Model_mri_analisa->ajukan(
            (int) $r->id_register,
            'inherent',
            $this->session->userdata('nama_pengguna') ?: 'sistem',
            $this->teks('catatan_pengajuan')
        );
        if ($ok) {
            $this->pesan('Identifikasi risiko <strong>' . html_escape($r->kode_risiko)
                . '</strong> diajukan untuk verifikasi Administrator.');
        } else {
            $this->pesan('Pengajuan gagal: skor inherent belum ada atau statusnya tidak memungkinkan.', 'warning');
        }
        redirect('manrisk/register/detail/' . $id);
    }

    // ------------------------------------------------------------------
    // TARIK PENGAJUAN IDENTIFIKASI + INHERENT (UNIT)
    // ------------------------------------------------------------------
    public function tarikInherent($id = null)
    {
        $r = $this->Model_mri_register->getById($id);
        if (!$r) {
            $this->pesan('Risiko tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->tolakBilaBukanUnit($r->id_upk, $this->tujuan)) {
            return;
        }
        if (!$this->diposting() || !$this->roleUnit()) {
            $this->pesan('<strong>Maaf,</strong> penarikan pengajuan hanya dapat dilakukan unit pemilik risiko.', 'danger');
            redirect('manrisk/register/detail/' . $id);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('input_risiko', (int) $r->tahun)) {
            $this->pesan('Register sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect('manrisk/register/detail/' . $id);
            return;
        }

        $ok = $this->Model_mri_analisa->tarikAjukan(
            (int) $r->id_register,
            'inherent',
            $this->session->userdata('nama_pengguna') ?: 'sistem'
        );
        if ($ok) {
            $this->pesan('Pengajuan identifikasi <strong>' . html_escape($r->kode_risiko)
                . '</strong> ditarik. Status kembali <strong>DRAFT</strong> dan dapat diperbaiki.');
        } else {
            $this->pesan('Pengajuan tidak dapat ditarik: identifikasi tidak berstatus DIAJUKAN.', 'warning');
        }
        redirect('manrisk/register/detail/' . $id);
    }

    // ------------------------------------------------------------------
    // PENONAKTIFAN (tidak menghapus fisik agar jejak audit terjaga)
    // ------------------------------------------------------------------
    public function hapus($id = null)
    {
        $r = $this->Model_mri_register->getById($id);
        if (!$r) {
            $this->pesan('Risiko tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->tolakBilaBukanUnit($r->id_upk, $this->tujuan)) {
            return;
        }
        if ($this->bagian() !== 'Administrator') {
            $this->pesan('<strong>Maaf,</strong> hanya Administrator yang boleh menonaktifkan risiko.', 'danger');
            redirect($this->tujuan);
            return;
        }
        $analisa = $this->Model_mri_analisa->getByRegister($r->id_register);
        if ($analisa && in_array($analisa->status_inherent, ['DIAJUKAN', 'DISETUJUI'], true)) {
            $this->pesan('Risiko yang sedang/sudah diverifikasi tidak dapat dinonaktifkan. '
                . 'Minta Administrator membuka verifikasi terlebih dahulu.', 'warning');
            redirect('manrisk/register/detail/' . $id);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('input_risiko', (int) $r->tahun)) {
            $this->pesan('Register sedang dikunci.', 'warning');
            redirect('manrisk/register/detail/' . $id);
            return;
        }

        $this->Model_mri_register->nonaktifkan($id);
        $this->pesan('Risiko <strong>' . html_escape($r->kode_risiko) . '</strong> dinonaktifkan. Data tetap tersimpan sebagai arsip.');
        redirect($this->tujuan);
    }

    // ------------------------------------------------------------------
    // BANTUAN FORM — dampak & pernyataan risiko otomatis
    // ------------------------------------------------------------------

    /**
     * Baca dampak dari formulir: pasangan akibat[] + jenis_akibat[].
     * Format lama "akibat_baris" (satu baris "Jenis|Teks") tetap diterima
     * agar data/tautan lama tidak rusak.
     *
     * @return array daftar ['akibat' => string, 'jenis' => string]
     */
    private function bacaDampak()
    {
        $isi = (array) $this->input->post('akibat', true);
        $jenis = (array) $this->input->post('jenis_akibat', true);
        $hasil = [];

        foreach ($isi as $i => $teks) {
            $teks = trim(preg_replace('/\s+/', ' ', (string) $teks));
            if ($teks === '') {
                continue;
            }
            $j = isset($jenis[$i]) ? trim((string) $jenis[$i]) : 'Non-Finansial';
            if (!in_array($j, ['Finansial', 'Non-Finansial'], true)) {
                $j = 'Non-Finansial';
            }
            $hasil[] = ['akibat' => $teks, 'jenis' => $j];
        }

        if ($hasil) {
            return $hasil;
        }

        foreach (explode("\n", (string) $this->input->post('akibat_baris', true)) as $baris) {
            $baris = trim($baris);
            if ($baris === '') {
                continue;
            }
            $j = 'Non-Finansial';
            $teks = $baris;
            if (strpos($baris, '|') !== false) {
                list($kandidat, $teks) = array_map('trim', explode('|', $baris, 2));
                if (in_array($kandidat, ['Finansial', 'Non-Finansial'], true)) {
                    $j = $kandidat;
                }
            }
            $hasil[] = ['akibat' => $teks, 'jenis' => $j];
        }

        return $hasil;
    }

    /**
     * Susun pernyataan risiko dari penyebab, peristiwa, dan seluruh dampak:
     * "Apabila <penyebab>, maka <peristiwa>, sehingga <dampak>."
     */
    private function susunRumusan($penyebab, $peristiwa, $dampak)
    {
        $bersih = function ($v) {
            $v = trim(preg_replace('/\s+/', ' ', (string) $v));
            return rtrim($v, " .,;:");
        };

        $sebab = $bersih($penyebab);
        $kejadian = $bersih($peristiwa);

        $daftar = [];
        foreach ((array) $dampak as $d) {
            $d = $bersih($d);
            if ($d !== '') {
                $daftar[] = $d;
            }
        }

        if ($sebab === '' || $kejadian === '' || !$daftar) {
            return '';
        }

        if (count($daftar) === 1) {
            $gabung = $daftar[0];
        } else {
            $akhir = array_pop($daftar);
            $gabung = implode(', ', $daftar) . ', dan ' . $akhir;
        }

        return 'Apabila ' . $sebab . ', maka ' . $kejadian . ', sehingga ' . $gabung . '.';
    }
}

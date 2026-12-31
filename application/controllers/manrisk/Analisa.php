<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Analisis risiko (ISO 31000:2018 Klausa 6.4) — skor L x D.
 *
 * Tanpa $id : daftar risiko beserta status analisisnya.
 * Dengan $id: formulir analisis satu risiko (dipakai juga dari halaman detail).
 */
class Analisa extends MY_Controller
{
    private $tujuan = 'manrisk/analisa';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_mri_register');
        $this->load->model('Model_mri_analisa');
        $this->load->model('Model_mri_master');
        $this->load->model('Model_mri_pengaturan');
        $this->load->model('Model_mri_risk_owner');
        $this->load->library('form_validation');
    }

    /** Filter daftar risiko (tanpa id) dari request. */
    private function filter()
    {
        $f = [];
        if (!$this->aksesSemuaUnit()) {
            $f['id_upk'] = $this->unitPaksa();
        } elseif ($this->angka('id_upk')) {
            $f['id_upk'] = $this->angka('id_upk');
        }
        if ($this->angka('id_kategori')) {
            $f['id_kategori'] = $this->angka('id_kategori');
        }
        if ($this->teks('status_risiko') !== '') {
            $f['status_risiko'] = $this->teks('status_risiko');
        }
        if ($this->teks('q') !== '') {
            $f['q'] = $this->teks('q');
        }
        $f['tahun'] = $this->tahunAktif();
        // Hanya risiko yang ditandai "diproses" yang dilanjutkan ke analisa.
        $f['diproses'] = 1;
        return $f;
    }

    // ------------------------------------------------------------------
    // DAFTAR
    // ------------------------------------------------------------------
    public function index($id = null)
    {
        if ($id !== null) {
            $this->isi($id);
            return;
        }

        $f = $this->filter();
        $semua = $this->Model_mri_register->getListDenganSkor($f);

        $teranalisa = 0;
        $terverifikasi = 0;
        foreach ($semua as $r) {
            // Analisa dianggap selesai bila residual sudah ada. Inherent saja
            // berarti baru penilaian awal dari menu Register.
            if ($r->nilai_residual !== null) {
                $teranalisa++;
            }
            if ($r->status_residual === 'DISETUJUI') {
                $terverifikasi++;
            }
        }

        $this->render('manrisk/view_analisa', [
            'title'          => 'ANALISIS RISIKO',
            'tahun'          => $f['tahun'],
            'filter'         => $f,
            'daftar'         => $semua,
            'unit_list'      => $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result(),
            'kategori_list'  => $this->Model_mri_master->getKategori(),
            'tingkat'        => $this->Model_mri_master->getTingkat(),
            'teranalisa'     => $teranalisa,
            'terverifikasi'  => $terverifikasi,
            'daftar_tahun'   => $this->daftarTahun($f['tahun']),
            'akses_semua'    => $this->aksesSemuaUnit(),
            'boleh_tulis'    => $this->Model_mri_pengaturan->bolehUbah('analisa_risiko', $f['tahun']),
            'boleh_isi'      => $this->bolehIsiRisiko(),
            'boleh_verifikasi' => $this->bolehVerifikasi(),
        ]);
    }

    /**
     * Cetak Analisis Risiko ke PDF (Dompdf, A4 landscape) mengikuti format
     * Profil Risiko BPKP: Kegiatan, Tujuan Kegiatan, Kode Risiko, Risiko,
     * Pengendalian yang Ada (Uraian | Desain A/T | Efektivitas TE/KE/E),
     * Inherent dan Residual (Skor-Level), C/UC. Filter mengikuti daftar.
     */
    public function cetak_pdf()
    {
        $f = $this->filter();
        $daftar = $this->Model_mri_register->getListDenganSkor($f);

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
            $unitBaris = $this->db->select('nama_bagian')
                ->get_where('bagian_upk', ['id_bagian' => (int) $f['id_upk']])->row();
            $namaUnit = ($unitBaris && trim((string) $unitBaris->nama_bagian) !== '')
                ? $unitBaris->nama_bagian
                : 'Semua Unit';
        }

        $nama = 'Analisis_Risiko_' . (int) $f['tahun'];
        if ($namaUnit !== 'Semua Unit') {
            $nama .= '_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_', $namaUnit), '_');
        }

        $this->load->library('Pdf');
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->filename = $nama . '.pdf';
        $this->pdf->generate('manrisk/cetak_analisa_pdf', [
            'title'         => 'ANALISIS RISIKO',
            'tahun'         => (int) $f['tahun'],
            'filter'        => $f,
            'daftar'        => $daftar,
            'tingkat'       => $this->Model_mri_master->getTingkat(),
            'nama_unit'     => $namaUnit,
            'ttd_pemilik'   => $ttdPemilik,
            'ttd_ketua'     => $ttdKetua,
            'ttd_direktur'  => $ttdDirektur,
        ]);
    }

    // ------------------------------------------------------------------
    // FORMULIR
    // ------------------------------------------------------------------
    public function isi($id_register = null)
    {
        $r = $this->Model_mri_register->getById($id_register);
        if (!$r) {
            $this->pesan('Risiko tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->tolakBilaBukanUnit($r->id_upk, $this->tujuan)) {
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('analisa_risiko', (int) $r->tahun)) {
            $this->pesan('Analisa risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect('manrisk/register/detail/' . $r->id_register);
            return;
        }

        $analisa = $this->Model_mri_analisa->getByRegister($r->id_register);
        $statusResidual = $analisa ? $analisa->status_residual : null;
        $statusInherent = $analisa ? $analisa->status_inherent : null;

        // Residual beku saat sedang menunggu verifikasi atau sudah disetujui.
        $terkunci = in_array($statusResidual, ['DIAJUKAN', 'DISETUJUI'], true);
        $bolehIsi = $this->bolehIsiRisiko();
        $bolehResidual = $bolehIsi && !$terkunci;

        if ($this->diposting() && !$bolehResidual) {
            $ket = !$bolehIsi
                ? 'Role Anda tidak berhak mengisi analisa risiko.'
                : ($statusResidual === 'DIAJUKAN'
                    ? 'Residual sedang menunggu verifikasi Administrator.'
                    : 'Residual sudah diverifikasi Administrator.');
            $this->pesan('<strong>Tidak dapat menyimpan.</strong> ' . $ket, 'danger');
            redirect('manrisk/analisa/isi/' . $r->id_register);
            return;
        }

        // Inherent berasal dari menu Register dan tidak boleh diubah di sini.
        // Residual hanya bermakna bila inherent sudah ada.
        if ($bolehResidual && (!$analisa || $analisa->nilai_inherent === null)) {
            $this->pesan('Skor inherent belum ada. Lengkapi identifikasi risiko di menu Register terlebih dahulu.', 'warning');
            redirect('manrisk/register/form/' . $r->id_register);
            return;
        }

        $aturan = [
            ['residual_l', 'Likelihood Residual', 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]'],
            ['residual_d', 'Dampak Residual', 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]'],
        ];
        foreach ($aturan as $a) {
            $this->form_validation->set_rules($a[0], $a[1], $a[2]);
        }

        // Urutan Formulir 3.a BPKP: 1) desain A/T (ada/tidak), 2) uraian
        // kontrol, 3) efektivitas (TE/KE/E). Pilihan Ada/Tidak wajib
        // dipilih; uraian dan efektivitas hanya wajib bila "Ada".
        // Bila "Tidak", keduanya dikosongkan dan cukup ditandai T.
        $kontrolAda = $this->teks('kontrol_ada') === 'Ada' ? 'Ada' : 'Tidak';
        if ($this->diposting() && $bolehResidual) {
            $this->form_validation->set_rules(
                'kontrol_ada',
                'Kontrol Ada?',
                'required|in_list[Ada,Tidak]'
            );
            if ($kontrolAda === 'Ada') {
                $this->form_validation->set_rules('kontrol_uraian', 'Uraian Kontrol', 'required');
                $this->form_validation->set_rules(
                    'kontrol_efektivitas',
                    'Efektivitas Pengendalian',
                    'required|in_list[TE,KE,E]'
                );
            }
        }
        $this->form_validation->set_message('in_list', '%s harus dipilih: TE, KE, atau E');
        $this->form_validation->set_message('greater_than_equal_to', '%s minimal %s');
        $this->form_validation->set_message('less_than_equal_to', '%s maksimal %s');
        $this->form_validation->set_message('required', '%s masih kosong');

        if ($this->diposting() && $bolehResidual && $this->form_validation->run() === true) {
            $efektivitas = $kontrolAda === 'Ada'
                ? strtoupper($this->teks('kontrol_efektivitas'))
                : '';
            if (!in_array($efektivitas, ['TE', 'KE', 'E'], true)) {
                $efektivitas = null;
            }

            $d = [
                'residual_l'     => (int) $this->input->post('residual_l', true),
                'residual_d'     => (int) $this->input->post('residual_d', true),
                'kontrol_uraian' => $kontrolAda === 'Ada' ? $this->teks('kontrol_uraian') : '',
                'kontrol_ada'    => $kontrolAda,
                'kontrol_efektivitas' => $efektivitas,
                // Ringkasan lama tetap diisi agar kode lain tidak berubah.
                'memadai'        => $efektivitas === 'E' ? 'Memadai' : 'Belum Memadai',
                'ringkasan'      => $this->teks('ringkasan'),
                'id_risk_owner'  => $this->angka('id_risk_owner'),
            ];

            $this->Model_mri_analisa->simpan($r->id_register, $d);

            // status kendali mengikuti ketersediaan & efektivitas kontrol
            $status = ($d['kontrol_ada'] === 'Ada' && $d['kontrol_efektivitas'] === 'E') ? 'C' : 'UC';
            $this->db->where('id_register', $r->id_register);
            $this->db->update('mri_register', [
                'status_kendali' => $status,
                'modified_at'    => date('Y-m-d H:i:s'),
                'modified_by'    => $this->session->userdata('nama_pengguna') ?: 'sistem',
            ]);

            $this->pesan('Analisa <strong>' . html_escape($r->kode_risiko) . '</strong> disimpan. '
                . 'Kendali ditetapkan <strong>' . $status . '</strong>. '
                . 'Ajukan verifikasi residual bila sudah siap.');
            redirect('manrisk/analisa');
            return;
        }

        $this->render('manrisk/view_analisa_form', [
            'title'          => 'ANALISA ' . $r->kode_risiko,
            'risiko'         => $r,
            'analisa'        => $analisa,
            'tingkat'        => $this->Model_mri_master->getTingkat(),
            'owner_list'     => $this->Model_mri_risk_owner->getOwner(),
            'peta'           => $this->Model_mri_master->petaLevel(),
            'status_inherent' => $statusInherent,
            'status_residual' => $statusResidual,
            'boleh_residual' => $bolehResidual,
            // Pengajuan hanya oleh unit; Administrator memverifikasi.
            'boleh_ajukan'   => $bolehIsi && !$this->bolehVerifikasi()
                && in_array($statusResidual, ['DRAFT', 'DITOLAK'], true)
                && $analisa && $analisa->nilai_residual !== null,
            // Penarikan hanya oleh unit selama residual masih DIAJUKAN.
            'boleh_tarik'    => $bolehIsi && !$this->bolehVerifikasi()
                && $statusResidual === 'DIAJUKAN',
        ]);
    }

    // ------------------------------------------------------------------
    // AJUKAN VERIFIKASI RESIDUAL
    // ------------------------------------------------------------------
    public function ajukanResidual($id_register = null)
    {
        $r = $this->Model_mri_register->getById($id_register);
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
            redirect('manrisk/analisa/isi/' . $id_register);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('analisa_risiko', (int) $r->tahun)) {
            $this->pesan('Analisa risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect('manrisk/analisa/isi/' . $id_register);
            return;
        }

        $ok = $this->Model_mri_analisa->ajukan(
            (int) $r->id_register,
            'residual',
            $this->session->userdata('nama_pengguna') ?: 'sistem',
            $this->teks('catatan_pengajuan')
        );
        if ($ok) {
            $this->pesan('Residual risiko <strong>' . html_escape($r->kode_risiko)
                . '</strong> diajukan untuk verifikasi Administrator.');
        } else {
            $this->pesan('Pengajuan gagal: skor residual belum ada atau statusnya tidak memungkinkan.', 'warning');
        }
        redirect('manrisk/analisa');
    }

    // ------------------------------------------------------------------
    // TARIK PENGAJUAN RESIDUAL (UNIT)
    // ------------------------------------------------------------------
    public function tarikResidual($id_register = null)
    {
        $r = $this->Model_mri_register->getById($id_register);
        if (!$r) {
            $this->pesan('Risiko tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->tolakBilaBukanUnit($r->id_upk, $this->tujuan)) {
            return;
        }

        $kembali = 'manrisk/analisa/isi/' . $r->id_register;
        if (!$this->diposting() || !$this->roleUnit()) {
            $this->pesan('<strong>Maaf,</strong> penarikan pengajuan hanya dapat dilakukan unit pemilik analisa.', 'danger');
            redirect($kembali);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('analisa_risiko', (int) $r->tahun)) {
            $this->pesan('Analisa risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect($kembali);
            return;
        }

        $ok = $this->Model_mri_analisa->tarikAjukan(
            (int) $r->id_register,
            'residual',
            $this->session->userdata('nama_pengguna') ?: 'sistem'
        );
        if ($ok) {
            $this->pesan('Pengajuan residual <strong>' . html_escape($r->kode_risiko)
                . '</strong> ditarik. Status kembali <strong>DRAFT</strong> dan dapat diperbaiki.');
        } else {
            $this->pesan('Pengajuan tidak dapat ditarik: residual tidak berstatus DIAJUKAN.', 'warning');
        }
        redirect($kembali);
    }

    // ------------------------------------------------------------------
    // PERIKSA INVARIAN (alat pemeriksaan, tidak mengubah data)
    // ------------------------------------------------------------------
    public function periksa()
    {
        if ($this->aksesSemuaUnit()) {
            $pelanggaran = $this->Model_mri_analisa->verifikasiInvarian();
            if (!$pelanggaran) {
                $this->pesan('Seluruh analisa memenuhi invarian L&times;D dan band level. <strong>Tidak ada pelanggaran.</strong>');
            } else {
                $this->pesan('Ditemukan <strong>' . count($pelanggaran) . '</strong> pelanggaran invarian.', 'danger');
            }
        }
        redirect($this->tujuan);
    }
}

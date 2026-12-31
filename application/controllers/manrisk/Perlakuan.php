<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Perlakuan risiko (ISO 31000:2018 Klausa 6.7) — memilih strategi
 * AVOID / REDUCE / SHARE / ACCEPT, menyusun rencana tindakan,
 * anggaran, jadwal, dan PIC.
 *
 * Alur verifikasi:
 *   unit/Administrator menyimpan DRAFT -> unit mengajukan -> Administrator
 *   memutuskan DISETUJUI/DITOLAK. Perubahan atas rencana yang sudah
 *   disetujui mengembalikan status ke DRAFT untuk diverifikasi ulang.
 */
class Perlakuan extends MY_Controller
{
    private $tujuan = 'manrisk/perlakuan';

    /** id_register yang sedang divalidasi (untuk callback). */
    private $idRegisterForm = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_mri_register');
        $this->load->model('Model_mri_evaluasi');
        $this->load->model('Model_mri_perlakuan');
        $this->load->model('Model_mri_pengaturan');
        $this->load->model('Model_mri_risk_owner');
        $this->load->model('Model_mri_master');
        $this->load->library('form_validation');
    }

    // ------------------------------------------------------------------
    // DAFTAR RENCANA PERLAKUAN
    // ------------------------------------------------------------------
    public function index()
    {
        $tahun = $this->tahunAktif();
        $f = ['tahun' => $tahun];
        if (!$this->aksesSemuaUnit()) {
            $f['id_upk'] = $this->unitPaksa();
        } elseif ($this->angka('id_upk')) {
            $f['id_upk'] = $this->angka('id_upk');
        }

        $status = $this->teks('status_laksana');
        if (!in_array($status, $this->Model_mri_perlakuan::STATUS_LAKSANA, true)) {
            $status = '';
        }

        // 'TANPA_RENCANA' adalah filter semu: menampilkan risiko yang sudah
        // dievaluasi tetapi belum punya baris mri_perlakuan.
        $statusVerifikasi = strtoupper($this->teks('status_verifikasi'));
        $hanyaTanpaRencana = ($statusVerifikasi === 'TANPA_RENCANA');
        if ($hanyaTanpaRencana) {
            $statusVerifikasi = '';
        } elseif (!in_array($statusVerifikasi, $this->Model_mri_perlakuan::STATUS_VERIFIKASI, true)) {
            $statusVerifikasi = '';
        }

        $idUpk = isset($f['id_upk']) ? $f['id_upk'] : null;

        $daftar = $hanyaTanpaRencana
            ? []
            : $this->Model_mri_perlakuan->getListPerlakuan($tahun, $idUpk, $status, $statusVerifikasi);

        // Tahan akses unit (lapisan kedua setelah filter query).
        if (!$this->aksesSemuaUnit()) {
            $paks = $this->unitPaksa();
            $daftar = array_values(array_filter($daftar, function ($row) use ($paks) {
                return $paks !== null && (int) $row->id_upk === (int) $paks;
            }));
        }

        $rekap = [];
        foreach ($this->Model_mri_perlakuan->rekapStatus($tahun) as $row) {
            $rekap[$row->status_laksana] = (int) $row->jml;
        }

        $rekapVerifikasi = $this->Model_mri_perlakuan->rekapVerifikasi(
            $tahun,
            isset($f['id_upk']) ? $f['id_upk'] : null
        );

        // Baris risiko tanpa rencana digabung langsung ke tabel agar daftar
        // tidak memanjang di luar tabel. Hanya ditampilkan saat tidak ada
        // filter pelaksanaan/verifikasi, atau saat filter 'TANPA_RENCANA'.
        $tampilkanTanpaRencana = ($status === '' && $statusVerifikasi === '');
        $tanpaRencana = $tampilkanTanpaRencana
            ? $this->Model_mri_perlakuan->getRisikoTanpaPerlakuan($tahun, $idUpk)
            : [];

        $this->render('manrisk/view_perlakuan', [
            'title'         => 'PERLAKUAN RISIKO',
            'tahun'         => $tahun,
            'filter'        => $f + [
                'status_laksana'    => $status,
                'status_verifikasi' => $hanyaTanpaRencana ? 'TANPA_RENCANA' : $statusVerifikasi,
            ],
            'daftar'        => $daftar,
            'tanpa_rencana' => $tanpaRencana,
            'rekap'         => $rekap,
            'rekap_verifikasi' => $rekapVerifikasi,
            'strategi'      => $this->Model_mri_perlakuan::LABEL_STRATEGI,
            'label_verifikasi' => $this->Model_mri_perlakuan::LABEL_VERIFIKASI,
            'daftar_tahun'  => $this->daftarTahun($tahun),
            'unit_list'     => $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result(),
            'akses_semua'   => $this->aksesSemuaUnit(),
            'boleh_tulis'   => $this->Model_mri_pengaturan->bolehUbah('penanganan_risiko', $tahun),
            'boleh_isi'     => $this->bolehIsiRisiko(),
            'boleh_verifikasi' => $this->bolehVerifikasi(),
            'tingkat'       => $this->Model_mri_master->getTingkat(),
        ]);
    }

    /**
     * Cetak Perlakuan Risiko ke PDF (Dompdf, A4 landscape) mengikuti
     * Formulir Perlakuan Risiko BPKP (Lampiran 4): ID Risiko, Deskripsi
     * Risiko (peristiwa_risiko), Level Risiko Current (residual) /
     * Controlled (target), Opsi Perlakuan (strategi), Rencana Aksi,
     * Output/Hasil, Jadwal Implementasi, Penanggung Jawab (PIC).
     * Filter mengikuti daftar: tahun, unit, status pelaksanaan,
     * status verifikasi (termasuk filter semu TANPA_RENCANA).
     * Target Residual dan Output/Hasil tetap opsional (sesuai pilihan user).
     */
    public function cetak_pdf()
    {
        $tahun = $this->tahunAktif();
        $f = ['tahun' => $tahun];
        if (!$this->aksesSemuaUnit()) {
            $f['id_upk'] = $this->unitPaksa();
        } elseif ($this->angka('id_upk')) {
            $f['id_upk'] = $this->angka('id_upk');
        }

        $status = $this->teks('status_laksana');
        if (!in_array($status, $this->Model_mri_perlakuan::STATUS_LAKSANA, true)) {
            $status = '';
        }

        $statusVerifikasi = strtoupper($this->teks('status_verifikasi'));
        $hanyaTanpaRencana = ($statusVerifikasi === 'TANPA_RENCANA');
        if ($hanyaTanpaRencana) {
            $statusVerifikasi = '';
        } elseif (!in_array($statusVerifikasi, $this->Model_mri_perlakuan::STATUS_VERIFIKASI, true)) {
            $statusVerifikasi = '';
        }

        $idUpk = isset($f['id_upk']) ? $f['id_upk'] : null;

        $daftar = $hanyaTanpaRencana
            ? $this->Model_mri_perlakuan->getRisikoTanpaPerlakuan($tahun, $idUpk)
            : $this->Model_mri_perlakuan->getListPerlakuan($tahun, $idUpk, $status, $statusVerifikasi);

        if (!$this->aksesSemuaUnit()) {
            $paks = $this->unitPaksa();
            $daftar = array_values(array_filter($daftar, function ($row) use ($paks) {
                return $paks !== null && (int) $row->id_upk === (int) $paks;
            }));
        }

        $namaUnit = 'Semua Unit';
        if (!empty($f['id_upk']) && (int) $f['id_upk'] > 0) {
            $unitBaris = $this->db->select('nama_bagian')
                ->get_where('bagian_upk', ['id_bagian' => (int) $f['id_upk']])->row();
            $namaUnit = ($unitBaris && trim((string) $unitBaris->nama_bagian) !== '')
                ? $unitBaris->nama_bagian
                : 'Semua Unit';
        }

        $ttdKetua = $this->Model_mri_risk_owner->getTtdByKode('KETUA_SATGAS_MR');
        $ttdDirektur = $this->Model_mri_risk_owner->getTtdByKode('DIREKTUR');
        $ttdPemilik = null;
        if ($namaUnit !== 'Semua Unit' && !empty($f['id_upk'])) {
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

        $nama = 'Perlakuan_Risiko_' . (int) $tahun;
        if ($namaUnit !== 'Semua Unit') {
            $nama .= '_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_', $namaUnit), '_');
        }

        $this->load->library('Pdf');
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->filename = $nama . '.pdf';
        $this->pdf->generate('manrisk/cetak_perlakuan_pdf', [
            'title'              => 'PERLAKUAN RISIKO',
            'tahun'              => (int) $tahun,
            'daftar'             => $daftar,
            'strategi'           => $this->Model_mri_perlakuan::LABEL_STRATEGI,
            'tingkat'            => $this->Model_mri_master->getTingkat(),
            'nama_unit'          => $namaUnit,
            'ttd_pemilik'        => $ttdPemilik,
            'ttd_ketua'          => $ttdKetua,
            'ttd_direktur'       => $ttdDirektur,
            'status_laksana'     => $status,
            'status_verifikasi'  => $hanyaTanpaRencana ? 'TANPA_RENCANA' : $statusVerifikasi,
        ]);
    }

    // ------------------------------------------------------------------
    // DETAIL RENCANA (baca-saja, terpisah dari form Ubah)
    // ------------------------------------------------------------------
    public function detail($id_register = null)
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

        $perlakuan = $this->Model_mri_perlakuan->getByRegister($r->id_register);
        $evaluasi = $this->Model_mri_evaluasi->getByRegister($r->id_register);
        $statusVerifikasi = $perlakuan && in_array($perlakuan->status_verifikasi, $this->Model_mri_perlakuan::STATUS_VERIFIKASI, true)
            ? $perlakuan->status_verifikasi : 'DRAFT';

        $terbuka = $this->Model_mri_pengaturan->bolehUbah('penanganan_risiko', (int) $r->tahun);
        $bolehEdit = $this->bolehIsiRisiko()
            && $terbuka
            && $evaluasi !== null
            && (!$perlakuan || in_array($statusVerifikasi, ['DRAFT', 'DITOLAK'], true));

        $namaPic = '';
        if ($perlakuan && !empty($perlakuan->id_pic)) {
            foreach ($this->Model_mri_risk_owner->getPic() as $pc) {
                if ((int) $pc->id_pic === (int) $perlakuan->id_pic) {
                    $namaPic = trim((string) $pc->nama_pic);
                    break;
                }
            }
            if ($namaPic === '') {
                $namaPic = (string) $perlakuan->id_pic;
            }
        }

        $this->render('manrisk/view_perlakuan_detail', [
            'title' => 'DETAIL PERLAKUAN ' . $r->kode_risiko,
            'risiko' => $r,
            'perlakuan' => $perlakuan,
            'evaluasi' => $evaluasi,
            'monitoring' => $this->Model_mri_perlakuan->getMonitorByRegister($r->id_register),
            'strategi' => $this->Model_mri_perlakuan::LABEL_STRATEGI,
            'status_laksana' => $this->Model_mri_perlakuan::STATUS_LAKSANA,
            'label_verifikasi' => $this->Model_mri_perlakuan::LABEL_VERIFIKASI,
            'status_verifikasi' => $statusVerifikasi,
            'nama_pic' => $namaPic,
            'boleh_edit' => $bolehEdit,
            'boleh_isi' => $this->bolehIsiRisiko(),
            'terbuka' => $terbuka,
            'tingkat' => $this->Model_mri_master->getTingkat(),
        ]);
    }

    // ------------------------------------------------------------------
    // FORMULIR
    // ------------------------------------------------------------------
    public function form($id_register = null)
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

        $this->idRegisterForm = (int) $r->id_register;
        $perlakuan = $this->Model_mri_perlakuan->getByRegister($r->id_register);
        $evaluasi  = $this->Model_mri_evaluasi->getByRegister($r->id_register);
        $statusVerifikasi = $perlakuan && in_array($perlakuan->status_verifikasi, $this->Model_mri_perlakuan::STATUS_VERIFIKASI, true)
            ? $perlakuan->status_verifikasi : 'DRAFT';

        $terbuka  = $this->Model_mri_pengaturan->bolehUbah('penanganan_risiko', (int) $r->tahun);
        $bolehIsi = $this->bolehIsiRisiko();
        $bolehVerif = $this->bolehVerifikasi();

        // Penarikan pengajuan hanya untuk unit (bukan Administrator) selama
        // rencana masih DIAJUKAN dan Administrator belum memutuskan.
        $bolehTarik = $bolehIsi && !$bolehVerif && $terbuka && $statusVerifikasi === 'DIAJUKAN';

        // Apakah DRAFT terakhir disiapkan/diubah Administrator? Berguna agar
        // unit meninjau sebelum mengajukan.
        $disiapkanAdmin = false;
        if ($perlakuan && $statusVerifikasi === 'DRAFT') {
            $aktor = $perlakuan->modified_by ?: $perlakuan->created_by;
            if ($aktor) {
                $u = $this->db->select('bagian')->get_where('user', ['nama_pengguna' => $aktor])->row();
                $disiapkanAdmin = $u && $u->bagian === 'Administrator';
            }
        }

        // Rencana hanya boleh diubah saat DRAFT/DITOLAK. Rencana yang sedang
        // diajukan atau sudah disetujui harus dibuka kembali oleh Administrator.
        $bolehEdit = $bolehIsi
            && $terbuka
            && $evaluasi !== null
            && (!$perlakuan || in_array($statusVerifikasi, ['DRAFT', 'DITOLAK'], true));

        if ($this->diposting()) {
            if (!$bolehIsi) {
                $this->pesan('<strong>Tidak dapat menyimpan.</strong> Rencana perlakuan hanya dapat diisi '
                    . 'UPK/PIC unit atau Administrator. Role Anda hanya dapat melihat.', 'danger');
                redirect('manrisk/register/detail/' . $r->id_register);
                return;
            }
            if (!$terbuka) {
                $this->pesan('Perlakuan risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
                redirect('manrisk/register/detail/' . $r->id_register);
                return;
            }
            if (!$evaluasi) {
                $this->pesan('Rencana perlakuan belum dapat disimpan karena risiko belum <strong>dievaluasi</strong>. '
                    . 'Tetapkan keputusan evaluasi terlebih dahulu.', 'warning');
                redirect('manrisk/evaluasi/form/' . $r->id_register);
                return;
            }
            if (!$bolehEdit) {
                $ket = $statusVerifikasi === 'DIAJUKAN'
                    ? 'sedang menunggu verifikasi Administrator'
                    : 'sudah disetujui Administrator';
                $this->pesan('Rencana perlakuan ini ' . $ket
                    . '. Administrator harus membuka verifikasi terlebih dahulu sebelum data dapat diubah.', 'warning');
                redirect('manrisk/register/detail/' . $r->id_register);
                return;
            }
        }

        $aturan = [
            ['strategi', 'Strategi', 'required|in_list[AVOID,REDUCE,SHARE,ACCEPT]|callback__validasi_strategi'],
            ['alasan_strategi', 'Alasan Pemilihan Strategi', 'required|trim'],
            ['uraian_tindakan', 'Uraian Tindakan', 'required|trim'],
            ['indikator_sukses', 'Indikator Keberhasilan', 'required|trim'],
            ['output_hasil', 'Output/Hasil', 'trim'],
            ['target_l', 'Target Kemungkinan', 'trim|permit_empty|integer|greater_than[0]|less_than[6]'],
            ['target_d', 'Target Dampak', 'trim|permit_empty|integer|greater_than[0]|less_than[6]'],
            ['sumber_daya', 'Sumber Daya', 'trim'],
            ['anggaran_biaya', 'Anggaran Biaya', 'trim|callback__validasi_anggaran'],
            ['jadwal_mulai', 'Jadwal Mulai', 'required|callback__validasi_tanggal'],
            ['jadwal_selesai', 'Jadwal Selesai', 'required|callback__validasi_tanggal|callback__validasi_jadwal'],
            ['id_pic', 'PIC', 'required|integer'],
            ['status_laksana', 'Status Pelaksanaan', 'required|in_list[BELUM,DALAM_PROSES,SELESAI]'],
        ];
        foreach ($aturan as $a) {
            $this->form_validation->set_rules($a[0], $a[1], $a[2]);
        }
        $this->form_validation->set_message('in_list', '%s tidak valid');
        $this->form_validation->set_message('required', '%s masih kosong');
        $this->form_validation->set_message('integer', '%s harus berupa angka');
        $this->form_validation->set_message('greater_than', '%s harus antara 1 sampai 5');
        $this->form_validation->set_message('less_than', '%s harus antara 1 sampai 5');

        if ($this->diposting() && $bolehEdit && $this->form_validation->run() === true) {
            $d = [
                'id_evaluasi'      => $evaluasi ? $evaluasi->id_evaluasi : null,
                'strategi'         => $this->teks('strategi'),
                'alasan_strategi'  => $this->teks('alasan_strategi'),
                'uraian_tindakan'  => $this->teks('uraian_tindakan'),
                'indikator_sukses' => $this->teks('indikator_sukses'),
                'output_hasil'     => $this->teks('output_hasil'),
                'target_l'         => $this->angka('target_l'),
                'target_d'         => $this->angka('target_d'),
                'anggaran_biaya'   => $this->teks('anggaran_biaya'),
                'sumber_daya'      => $this->teks('sumber_daya'),
                'jadwal_mulai'     => $this->teks('jadwal_mulai'),
                'jadwal_selesai'   => $this->teks('jadwal_selesai'),
                'id_pic'           => $this->angka('id_pic'),
                'status_laksana'   => $this->teks('status_laksana'),
            ];

            $lama = $perlakuan ? $perlakuan->status_verifikasi : null;
            $this->Model_mri_perlakuan->simpan($r->id_register, $d);

            $pesan = 'Rencana perlakuan <strong>' . html_escape($r->kode_risiko) . '</strong> disimpan.';
            if (in_array($lama, ['DIAJUKAN', 'DISETUJUI', 'DITOLAK'], true)) {
                $pesan .= ' Status verifikasi kembali <strong>DRAFT</strong> — ajukan verifikasi ulang kepada Administrator.';
            } else {
                $pesan .= ' Ajukan verifikasi setelah rencana dinyatakan lengkap.';
            }
            $this->pesan($pesan);
            redirect('manrisk/perlakuan?tahun=' . (int) $r->tahun);
            return;
        }

        $this->render('manrisk/view_perlakuan_form', [
            'title'     => 'PERLAKUAN ' . $r->kode_risiko,
            'risiko'    => $r,
            'perlakuan' => $perlakuan,
            'evaluasi'  => $evaluasi,
            'pic_list'  => $this->Model_mri_risk_owner->getPic(),
            'strategi'  => $this->Model_mri_perlakuan::LABEL_STRATEGI,
            'status_laksana' => $this->Model_mri_perlakuan::STATUS_LAKSANA,
            'label_verifikasi' => $this->Model_mri_perlakuan::LABEL_VERIFIKASI,
            'status_verifikasi' => $statusVerifikasi,
            'monitoring' => $this->Model_mri_perlakuan->getMonitorByRegister($r->id_register),
            'boleh_edit' => $bolehEdit,
            'boleh_isi'  => $bolehIsi,
            'boleh_verifikasi' => $bolehVerif,
            'boleh_tarik' => $bolehTarik,
            'disiapkan_admin' => $disiapkanAdmin,
            'terbuka'    => $terbuka,
            'tingkat'    => $this->Model_mri_master->getTingkat(),
        ]);
    }

    // ------------------------------------------------------------------
    // AJUKAN VERIFIKASI RENCANA
    // ------------------------------------------------------------------
    public function ajukan($id_register = null)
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

        $kembali = 'manrisk/register/detail/' . $r->id_register;
        if (!$this->diposting() || !$this->bolehIsiRisiko()) {
            $this->pesan('<strong>Maaf,</strong> pengajuan verifikasi tidak dapat dilakukan.', 'danger');
            redirect($kembali);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('penanganan_risiko', (int) $r->tahun)) {
            $this->pesan('Perlakuan risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect($kembali);
            return;
        }

        $perlakuan = $this->Model_mri_perlakuan->getByRegister($r->id_register);
        if (!$perlakuan) {
            $this->pesan('Belum ada rencana perlakuan yang dapat diajukan.', 'warning');
            redirect('manrisk/perlakuan/form/' . $r->id_register);
            return;
        }
        if (!$this->Model_mri_perlakuan->rencanaLengkap($perlakuan)) {
            $this->pesan('Rencana belum lengkap. Isi strategi, alasan, uraian, indikator, PIC, dan jadwal '
                . 'sebelum diajukan.', 'warning');
            redirect('manrisk/perlakuan/form/' . $r->id_register);
            return;
        }

        // Administrator boleh mengajukan atas nama unit sebagai jalur darurat,
        // tetapi wajib menuliskan alasan agar jejak audit jelas.
        $catatan = trim((string) $this->input->post('catatan_pengajuan', true));
        $atasNamaUnit = $this->bolehVerifikasi();
        if ($atasNamaUnit && $catatan === '') {
            $this->pesan('Pengajuan atas nama unit wajib disertai <strong>catatan alasan</strong>.', 'warning');
            redirect('manrisk/perlakuan/form/' . $r->id_register);
            return;
        }

        $ok = $this->Model_mri_perlakuan->ajukan(
            (int) $r->id_register,
            $this->session->userdata('nama_pengguna') ?: 'sistem',
            $catatan
        );
        if ($ok) {
            $pesan = 'Rencana perlakuan <strong>' . html_escape($r->kode_risiko) . '</strong> diajukan';
            $pesan .= $atasNamaUnit
                ? ' <strong>atas nama unit</strong> untuk verifikasi Administrator.'
                : ' untuk verifikasi Administrator.';
            $this->pesan($pesan);
        } else {
            $this->pesan('Pengajuan gagal: status rencana tidak memungkinkan untuk diajukan ulang.', 'warning');
        }
        redirect($this->tujuan . '?tahun=' . (int) $r->tahun);
    }

    // ------------------------------------------------------------------
    // TARIK PENGAJUAN (UNIT)
    // ------------------------------------------------------------------
    public function tarik($id_register = null)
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

        $kembali = 'manrisk/perlakuan/form/' . $r->id_register;
        if (!$this->diposting() || !$this->roleUnit()) {
            $this->pesan('<strong>Maaf,</strong> penarikan pengajuan hanya dapat dilakukan unit pemilik rencana.', 'danger');
            redirect($kembali);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('penanganan_risiko', (int) $r->tahun)) {
            $this->pesan('Perlakuan risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect($kembali);
            return;
        }

        $ok = $this->Model_mri_perlakuan->tarikAjukan(
            (int) $r->id_register,
            $this->session->userdata('nama_pengguna') ?: 'sistem'
        );
        if ($ok) {
            $this->pesan('Pengajuan rencana <strong>' . html_escape($r->kode_risiko)
                . '</strong> ditarik. Status kembali <strong>DRAFT</strong> dan dapat diperbaiki.');
        } else {
            $this->pesan('Pengajuan tidak dapat ditarik: rencana tidak berstatus DIAJUKAN.', 'warning');
        }
        redirect($kembali);
    }

    // ------------------------------------------------------------------
    // KEPUTUSAN VERIFIKASI (ADMINISTRATOR)
    // ------------------------------------------------------------------
    public function putuskan($id_register = null)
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

        $kembali = 'manrisk/perlakuan/form/' . $r->id_register;
        if (!$this->diposting() || !$this->bolehVerifikasi()) {
            $this->pesan('<strong>Maaf,</strong> hanya Administrator/Tim Satgas yang dapat memutuskan verifikasi perlakuan.', 'danger');
            redirect($kembali);
            return;
        }
        if (!$this->Model_mri_pengaturan->bolehUbah('penanganan_risiko', (int) $r->tahun)) {
            $this->pesan('Perlakuan risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect($kembali);
            return;
        }

        $aksi = strtolower($this->teks('aksi'));
        $catatan = $this->teks('catatan_verifikasi');
        $oleh = $this->session->userdata('nama_pengguna') ?: 'sistem';

        if ($aksi === 'buka') {
            if ($catatan === '') {
                $this->pesan('Catatan alasan wajib diisi saat membuka verifikasi.', 'warning');
                redirect($kembali);
                return;
            }
            $ok = $this->Model_mri_perlakuan->bukaVerifikasi((int) $r->id_register, $catatan, $oleh);
            $pesanOk = 'Verifikasi perlakuan <strong>' . html_escape($r->kode_risiko)
                . '</strong> dibuka kembali. Unit dapat memperbaiki dan mengajukan ulang.';
            $pesanGagal = 'Verifikasi tidak dapat dibuka pada status rencana saat ini.';
        } elseif (in_array($aksi, ['setuju', 'tolak'], true)) {
            if ($aksi === 'tolak' && $catatan === '') {
                $this->pesan('Catatan alasan wajib diisi saat menolak rencana.', 'warning');
                redirect($kembali);
                return;
            }
            $keputusan = $aksi === 'setuju' ? 'DISETUJUI' : 'DITOLAK';
            $ok = $this->Model_mri_perlakuan->putuskan((int) $r->id_register, $keputusan, $catatan, $oleh);
            $pesanOk = $keputusan === 'DISETUJUI'
                ? 'Rencana perlakuan <strong>' . html_escape($r->kode_risiko) . '</strong> disetujui.'
                : 'Rencana perlakuan <strong>' . html_escape($r->kode_risiko) . '</strong> ditolak. '
                    . 'Catatan telah dikirim ke unit.';
            $pesanGagal = 'Keputusan gagal disimpan. Pastikan rencana lengkap dan statusnya sedang diajukan.';
        } else {
            $this->pesan('Pilihan keputusan tidak valid.', 'danger');
            redirect($kembali);
            return;
        }

        $this->pesan($ok ? $pesanOk : $pesanGagal, $ok ? 'success' : 'warning');
        redirect($this->tujuan . '?tahun=' . (int) $r->tahun);
    }

    // ------------------------------------------------------------------
    // VALIDASI SILANG
    // ------------------------------------------------------------------

    /**
     * ACCEPT tidak boleh dipakai bila evaluasi memutuskan Treat/Escalate:
     * kedua keputusan itu menuntut tindakan, bukan penerimaan pasif.
     */
    public function _validasi_strategi($strategi)
    {
        if (!$this->idRegisterForm) {
            return true;
        }
        $eval = $this->Model_mri_evaluasi->getByRegister($this->idRegisterForm);
        if ($eval && in_array($eval->keputusan, ['Treat', 'Escalate'], true) && $strategi === 'ACCEPT') {
            $this->form_validation->set_message(
                '_validasi_strategi',
                'Strategi ACCEPT tidak boleh dipilih karena keputusan evaluasi adalah <strong>'
                . html_escape($eval->keputusan) . '</strong>. Pilih AVOID, REDUCE, atau SHARE.'
            );
            return false;
        }
        return true;
    }

    /** Tanggal harus valid dengan format YYYY-MM-DD. */
    public function _validasi_tanggal($nilai)
    {
        $nilai = trim((string) $nilai);
        if ($nilai === '') {
            return true;
        }
        $d = DateTime::createFromFormat('Y-m-d', $nilai);
        if (!$d || $d->format('Y-m-d') !== $nilai) {
            $this->form_validation->set_message(
                '_validasi_tanggal',
                '%s harus berupa tanggal yang valid (YYYY-MM-DD).'
            );
            return false;
        }
        return true;
    }

    /** Tanggal selesai tidak boleh lebih awal dari tanggal mulai. */
    public function _validasi_jadwal($selesai)
    {
        $mulai = $this->teks('jadwal_mulai');
        if ($mulai !== '' && $selesai !== '' && strtotime($selesai) !== false
            && strtotime($mulai) !== false && strtotime($selesai) < strtotime($mulai)) {
            $this->form_validation->set_message(
                '_validasi_jadwal',
                'Jadwal Selesai tidak boleh lebih awal dari Jadwal Mulai.'
            );
            return false;
        }
        return true;
    }

    /** Anggaran opsional, tetapi bila diisi formatnya harus dapat dibaca. */
    public function _validasi_anggaran($nilai)
    {
        if (trim((string) $nilai) === '') {
            return true;
        }
        if ($this->Model_mri_perlakuan->normalisasiAnggaran($nilai) === null) {
            $this->form_validation->set_message(
                '_validasi_anggaran',
                'Anggaran Biaya tidak valid. Contoh format: 25.000.000 atau 25000000.'
            );
            return false;
        }
        return true;
    }
}

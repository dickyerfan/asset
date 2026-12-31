<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Evaluasi risiko (ISO 31000:2018 Klausa 6.6) — membandingkan hasil analisis
 * terhadap kriteria risiko (tingkat risiko + risk appetite) lalu memutuskan
 * keputusan perlakuan: Accept, Monitor, Treat, atau Escalate.
 */
class Evaluasi extends MY_Controller
{
    private $tujuan = 'manrisk/evaluasi';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_mri_register');
        $this->load->model('Model_mri_analisa');
        $this->load->model('Model_mri_evaluasi');
        $this->load->model('Model_mri_master');
        $this->load->model('Model_mri_pengaturan');
        $this->load->model('Model_mri_risk_owner');
        $this->load->library('form_validation');
    }

    // ------------------------------------------------------------------
    // DAFTAR + REKAP KEPUTUSAN
    // ------------------------------------------------------------------
    public function index()
    {
        $tahun = $this->tahunAktif();

        // Cakupan unit: UPK/PIC hanya melihat unitnya sendiri; role lintas
        // unit (Administrator/Keuangan/Publik/Auditor) melihat seluruh unit.
        // Bila akun unit belum terhubung ke unit mana pun, daftar dikosongkan
        // agar data unit lain tidak ikut tampil.
        $tampilSemua = $this->aksesSemuaUnit();
        $unitSaya    = $tampilSemua ? null : $this->unitPaksa();
        $punyaUnit   = $tampilSemua || $unitSaya !== null;

        $f = ['tahun' => $tahun, 'diproses' => 1];
        if (!$tampilSemua) {
            // -1 sengaja dipakai saat unit tidak diketahui: hasil query kosong,
            // bukan seluruh unit.
            $f['id_upk'] = $unitSaya !== null ? $unitSaya : -1;
        } elseif ($this->angka('id_upk')) {
            $f['id_upk'] = $this->angka('id_upk');
        }

        // Filter keputusan dievaluasi di PHP karena keputusan tersimpan di
        // mri_evaluasi, bukan di mri_register yang dibaca getListDenganSkor().
        $filterKeputusan = $this->teks('keputusan');
        if (!in_array($filterKeputusan, $this->Model_mri_evaluasi::KEPUTUSAN, true)) {
            $filterKeputusan = '';
        }
        if ($filterKeputusan !== '') {
            $f['keputusan'] = $filterKeputusan;
        }

        // Filter status review: ?review=PERLU_REVIEW | SESUAI | DITINJAU
        $statusReview = strtoupper($this->teks('review'));
        if (!in_array($statusReview, ['SESUAI', 'PERLU_REVIEW', 'DITINJAU'], true)) {
            $statusReview = '';
        }

        $daftar = $punyaUnit ? $this->Model_mri_register->getListDenganSkor($f) : [];
        $evals  = [];
        foreach ($daftar as $id => $r) {
            $evals[$r->id_register] = $this->Model_mri_evaluasi->getByRegister($r->id_register);
        }
        // Pemilik Risiko untuk kolom terakhir tabel BPKP: nama dari
        // mri_analisa.id_risk_owner (diisi di menu Analisa).
        $ownersById = [];
        $ownerIds = [];
        foreach ($daftar as $r) {
            if (!empty($r->id_risk_owner)) {
                $ownerIds[] = (int) $r->id_risk_owner;
            }
        }
        if ($ownerIds) {
            foreach ($this->Model_mri_risk_owner->getOwner(false) as $o) {
                if (in_array((int) $o->id_risk_owner, array_unique($ownerIds), true)) {
                    $ownersById[(int) $o->id_risk_owner] = $o;
                }
            }
        }
        foreach ($daftar as $r) {
            $r->nama_pemilik = (!empty($r->id_risk_owner) && isset($ownersById[(int) $r->id_risk_owner]))
                ? trim($ownersById[(int) $r->id_risk_owner]->nama_owner)
                : '';
        }
        if ($filterKeputusan !== '') {
            $daftar = array_values(array_filter($daftar, function ($r) use ($evals, $filterKeputusan) {
                $e = isset($evals[$r->id_register]) ? $evals[$r->id_register] : null;
                return $e && $e->keputusan === $filterKeputusan;
            }));
        }
        if ($statusReview !== '') {
            $daftar = array_values(array_filter($daftar, function ($r) use ($evals, $statusReview) {
                $e = isset($evals[$r->id_register]) ? $evals[$r->id_register] : null;
                return $e && $e->status_review === $statusReview;
            }));
        }

        // Rekap mengikuti cakupan unit pada daftar (bukan seluruh organisasi).
        $unitRekap = isset($f['id_upk']) ? (int) $f['id_upk'] : null;
        $rekap = [];
        if ($punyaUnit) {
            foreach ($this->Model_mri_evaluasi->rekapKeputusan($tahun, $unitRekap) as $row) {
                $rekap[$row->keputusan] = (int) $row->jml;
            }
        }
        $rekapReview = $punyaUnit
            ? $this->Model_mri_evaluasi->rekapStatusReview($tahun, $unitRekap)
            : ['SESUAI' => 0, 'PERLU_REVIEW' => 0, 'DITINJAU' => 0];
        $eskalasi = $punyaUnit
            ? count($this->Model_mri_evaluasi->perluEskalasi($tahun, $unitRekap))
            : 0;

        $this->render('manrisk/view_evaluasi', [
            'title'         => 'EVALUASI RISIKO',
            'tahun'         => $tahun,
            'filter'        => $f,
            'filter_review' => $statusReview,
            'daftar'        => $daftar,
            'evals'         => $evals,
            'rekap'         => $rekap,
            'rekap_review'  => $rekapReview,
            'eskalasi'      => $eskalasi,
            'keputusan'     => $this->Model_mri_evaluasi::KEPUTUSAN,
            'daftar_tahun'  => $this->daftarTahun($tahun),
            'unit_list'     => $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result(),
            'tingkat'       => $this->Model_mri_master->getTingkat(),
            'akses_semua'   => $tampilSemua,
            'boleh_tulis'   => $this->Model_mri_pengaturan->bolehUbah('analisa_risiko', $tahun),
            'boleh_evaluasi' => $this->bolehEvaluasi(),
            'boleh_isi'     => $this->bolehIsiRisiko(),
            'boleh_review'  => $this->bolehReview(),
        ]);
    }

    /**
     * Cetak Evaluasi Risiko ke PDF (Dompdf, A4 landscape) mengikuti
     * Formulir Evaluasi Risiko BPKP (Lampiran 3.b): Kode Risiko,
     * Pernyataan Risiko, Pengendalian yang Ada (Uraian | Desain A/T |
     * Efektivitas TE/KE/E), P, D, TR (Skor \u2014 Level), PR, Keputusan,
     * Pemilik Risiko. Filter mengikuti daftar (tahun, unit, keputusan,
     * status review).
     */
    public function cetak_pdf()
    {
        $tahun = $this->tahunAktif();

        $tampilSemua = $this->aksesSemuaUnit();
        $unitSaya    = $tampilSemua ? null : $this->unitPaksa();
        $punyaUnit   = $tampilSemua || $unitSaya !== null;

        $f = ['tahun' => $tahun, 'diproses' => 1];
        if (!$tampilSemua) {
            $f['id_upk'] = $unitSaya !== null ? $unitSaya : -1;
        } elseif ($this->angka('id_upk')) {
            $f['id_upk'] = $this->angka('id_upk');
        }

        $filterKeputusan = $this->teks('keputusan');
        if (!in_array($filterKeputusan, $this->Model_mri_evaluasi::KEPUTUSAN, true)) {
            $filterKeputusan = '';
        }
        if ($filterKeputusan !== '') {
            $f['keputusan'] = $filterKeputusan;
        }

        $statusReview = strtoupper($this->teks('review'));
        if (!in_array($statusReview, ['SESUAI', 'PERLU_REVIEW', 'DITINJAU'], true)) {
            $statusReview = '';
        }

        $daftar = $punyaUnit ? $this->Model_mri_register->getListDenganSkor($f) : [];
        $evals  = [];
        foreach ($daftar as $r) {
            $evals[$r->id_register] = $this->Model_mri_evaluasi->getByRegister($r->id_register);
        }
        $ownersById = [];
        $ownerIds = [];
        foreach ($daftar as $r) {
            if (!empty($r->id_risk_owner)) {
                $ownerIds[] = (int) $r->id_risk_owner;
            }
        }
        if ($ownerIds) {
            foreach ($this->Model_mri_risk_owner->getOwner(false) as $o) {
                if (in_array((int) $o->id_risk_owner, array_unique($ownerIds), true)) {
                    $ownersById[(int) $o->id_risk_owner] = $o;
                }
            }
        }
        foreach ($daftar as $r) {
            $r->nama_pemilik = (!empty($r->id_risk_owner) && isset($ownersById[(int) $r->id_risk_owner]))
                ? trim($ownersById[(int) $r->id_risk_owner]->nama_owner)
                : '';
        }
        if ($filterKeputusan !== '') {
            $daftar = array_values(array_filter($daftar, function ($r) use ($evals, $filterKeputusan) {
                $e = isset($evals[$r->id_register]) ? $evals[$r->id_register] : null;
                return $e && $e->keputusan === $filterKeputusan;
            }));
        }
        if ($statusReview !== '') {
            $daftar = array_values(array_filter($daftar, function ($r) use ($evals, $statusReview) {
                $e = isset($evals[$r->id_register]) ? $evals[$r->id_register] : null;
                return $e && $e->status_review === $statusReview;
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

        $nama = 'Evaluasi_Risiko_' . (int) $tahun;
        if ($namaUnit !== 'Semua Unit') {
            $nama .= '_' . trim(preg_replace('/[^A-Za-z0-9]+/', '_', $namaUnit), '_');
        }

        $this->load->library('Pdf');
        $this->pdf->setPaper('A4', 'landscape');
        $this->pdf->filename = $nama . '.pdf';
        $this->pdf->generate('manrisk/cetak_evaluasi_pdf', [
            'title'         => 'EVALUASI RISIKO',
            'tahun'         => (int) $tahun,
            'filter'        => $f,
            'filter_review' => $statusReview,
            'daftar'        => $daftar,
            'evals'         => $evals,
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

        // Hanya Administrator/Tim Satgas yang menetapkan keputusan evaluasi.
        // UPK/PIC dan role lain (Keuangan/Publik/Auditor) hanya membaca,
        // sesuai prinsip "Auditor/SPI melihat materi".
        $bolehEvaluasi = $this->bolehEvaluasi();
        $terbuka  = $this->Model_mri_pengaturan->bolehUbah('analisa_risiko', (int) $r->tahun);
        $bolehEdit = $bolehEvaluasi && $terbuka;

        if ($this->diposting() && !$bolehEvaluasi) {
            $this->pesan('<strong>Tidak dapat menyimpan.</strong> Keputusan evaluasi hanya ditetapkan Administrator/Tim Satgas. Role Anda hanya dapat melihat.', 'danger');
            redirect('manrisk/register/detail/' . $r->id_register);
            return;
        }
        if ($this->diposting() && !$terbuka) {
            $this->pesan('Evaluasi risiko sedang dikunci. Buka kunci pada Pengaturan terlebih dahulu.', 'warning');
            redirect('manrisk/register/detail/' . $r->id_register);
            return;
        }

        // Evaluasi hanya boleh dilakukan setelah residual disetujui
        // Administrator (gerbang Tahap 4).
        $analisa = $this->Model_mri_analisa->getByRegister($r->id_register);
        if (!$analisa || $analisa->nilai_residual === null) {
            $this->pesan('Risiko ini belum lengkap dianalisis (skor residual belum ada). Selesaikan <strong>Analisa</strong> terlebih dahulu.', 'warning');
            redirect('manrisk/analisa/isi/' . $r->id_register);
            return;
        }
        if ($analisa->status_residual !== 'DISETUJUI') {
            switch ($analisa->status_residual) {
                case 'DIAJUKAN':
                    $ket = 'sedang menunggu verifikasi Administrator';
                    break;
                case 'DITOLAK':
                    $ket = 'ditolak Administrator dan perlu diperbaiki di menu Analisa';
                    break;
                case 'DRAFT':
                    $ket = 'belum diajukan untuk diverifikasi Administrator';
                    break;
                default:
                    $ket = 'belum diverifikasi Administrator';
            }
            $this->pesan('Residual risiko ini ' . $ket . '. '
                . 'Evaluasi baru dapat dilakukan setelah residual <strong>disetujui</strong>.', 'warning');
            redirect('manrisk/register/detail/' . $r->id_register);
            return;
        }

        // Sesuai QRMO slide 39: evaluasi TIDAK membuat skor baru. Skor yang
        // dievaluasi adalah residual yang sudah disetujui; level & band
        // dihitung dari residual tersebut, lalu Administrator/Tim Satgas
        // menetapkan keputusan (Accept/Monitor/Treat/Escalate).
        $nilaiResidual = (int) $analisa->nilai_residual;
        $band          = $this->Model_mri_evaluasi->aksiBandDariSkor($nilaiResidual);
        $levelResidual = $analisa->level_residual
            ?: $this->Model_mri_evaluasi->level($nilaiResidual);

        $aturan = [
            ['keputusan', 'Keputusan', 'required|in_list[Accept,Monitor,Treat,Escalate]|callback__validasi_eskalasi'],
            ['alasan_evaluasi', 'Alasan / Dasar Penilaian', 'required'],
            ['triwulan', 'Triwulan', 'required|integer|greater_than_equal_to[1]|less_than_equal_to[4]'],
        ];
        foreach ($aturan as $a) {
            $this->form_validation->set_rules($a[0], $a[1], $a[2]);
        }
        $this->form_validation->set_message('greater_than_equal_to', '%s minimal %s');
        $this->form_validation->set_message('less_than_equal_to', '%s maksimal %s');
        $this->form_validation->set_message('in_list', '%s tidak valid');
        $this->form_validation->set_message('required', '%s masih kosong');

        if ($this->diposting() && $bolehEdit && $this->form_validation->run() === true) {
            $keputusan     = $this->teks('keputusan');
            $alasan        = $this->teks('alasan_evaluasi');
            $override      = $band !== null && $keputusan !== $band;
            $perluEskalasi = $this->teks('perlu_eskalasi') === 'YA';

            // Snapshot kriteria: residual dibandingkan dengan ambang/band aktif.
            $kriteria = sprintf(
                'Residual %d (%s) dibandingkan kriteria: %s; rekomendasi band %s',
                $nilaiResidual,
                $levelResidual ?: '-',
                $this->ringkasSkala(),
                $band ?: '-'
            );

            $d = [
                // Kolom nilai_evaluasi dipertahankan, tetapi isinya selalu
                // skor residual yang dievaluasi — bukan skor baru.
                'nilai_evaluasi'   => $nilaiResidual,
                'keputusan'        => $keputusan,
                'keputusan_band'   => $band,
                'status_review'    => $override ? 'PERLU_REVIEW' : 'SESUAI',
                'alasan_evaluasi'  => $alasan,
                'kriteria_rujukan' => $kriteria,
                'perlu_eskalasi'   => $perluEskalasi,
                // Simpan tujuan eskalasi hanya bila eskalasi dicentang.
                'eskalasi_ke'      => $perluEskalasi ? $this->teks('eskalasi_ke') : null,
                'tanggal_evaluasi' => $this->teks('tanggal_evaluasi') ?: date('Y-m-d'),
                'triwulan'         => (int) $this->input->post('triwulan', true),
                'id_analisa'       => $analisa->id_analisa,
            ];

            $this->Model_mri_evaluasi->simpan($r->id_register, $d);

            $pesan = 'Evaluasi <strong>' . html_escape($r->kode_risiko) . '</strong> disimpan dengan keputusan '
                . '<strong>' . html_escape($keputusan) . '</strong> (skor residual ' . $nilaiResidual
                . ($levelResidual ? ', ' . $levelResidual : '') . ').';
            if ($override) {
                $pesan .= ' Keputusan berbeda dari rekomendasi band <strong>' . html_escape($band)
                    . '</strong> — masuk antrean <strong>Perlu Review</strong>.';
            }
            $this->pesan($pesan, $override ? 'warning' : 'success');
            // Setelah simpan, kembali ke daftar Evaluasi (bukan detail Register)
            // agar hasilnya langsung terlihat pada tabel beserta status review-nya.
            redirect('manrisk/evaluasi?tahun=' . (int) $r->tahun);
            return;
        }

        $this->render('manrisk/view_evaluasi_form', [
            'title'      => 'EVALUASI ' . $r->kode_risiko,
            'risiko'     => $r,
            'analisa'    => $analisa,
            'evaluasi'   => $this->Model_mri_evaluasi->getByRegister($r->id_register),
            'riwayat'    => $this->Model_mri_evaluasi->getRiwayatEvaluasi($r->id_register),
            'tingkat'    => $this->Model_mri_master->getTingkat(),
            'appetite'   => $this->Model_mri_pengaturan->getAppetite((int) $r->tahun),
            'band'       => $band,
            'nilai_residual' => $nilaiResidual,
            'level_residual' => $levelResidual,
            'skala_teks' => $this->ringkasSkala(),
            'boleh_edit' => $bolehEdit,
            'boleh_evaluasi' => $bolehEvaluasi,
            'terbuka'    => $terbuka,
        ]);
    }

    /**
     * Detail evaluasi (baca-saja) — halaman terpisah dari form Ubah.
     * Menampilkan konteks risiko, pengendalian yang ada, skor residual,
     * keputusan beserta Band, Status Review, TW, dan Eskalasi. Tombol
     * "Detail" di daftar Evaluasi membuka halaman ini; tombol Ubah tetap
     * membuka form().
     */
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

        $analisa  = $this->Model_mri_analisa->getByRegister($r->id_register);
        $evaluasi = $this->Model_mri_evaluasi->getByRegister($r->id_register);

        // Band: prefer snapshot tersimpan pada evaluasi; bila belum ada
        // evaluasi, hitung dari skor residual yang sudah disetujui.
        $band = null;
        if ($evaluasi && !empty($evaluasi->keputusan_band)) {
            $band = $evaluasi->keputusan_band;
        } elseif ($analisa && $analisa->nilai_residual !== null) {
            $band = $this->Model_mri_evaluasi->aksiBandDariSkor((int) $analisa->nilai_residual);
        }

        $levelResidual = null;
        if ($analisa && $analisa->nilai_residual !== null) {
            $levelResidual = $analisa->level_residual
                ?: $this->Model_mri_evaluasi->level((int) $analisa->nilai_residual);
        }

        // Nama Pemilik Risiko dari mri_analisa.id_risk_owner (diisi di Analisa).
        $namaPemilik = '';
        if ($analisa && !empty($analisa->id_risk_owner)) {
            foreach ($this->Model_mri_risk_owner->getOwner(false) as $o) {
                if ((int) $o->id_risk_owner === (int) $analisa->id_risk_owner) {
                    $namaPemilik = trim((string) $o->nama_owner);
                    break;
                }
            }
        }

        $terbuka = $this->Model_mri_pengaturan->bolehUbah('analisa_risiko', (int) $r->tahun);
        $residualDisetujui = $analisa && $analisa->status_residual === 'DISETUJUI';

        $this->render('manrisk/view_evaluasi_detail', [
            'title'           => 'DETAIL EVALUASI ' . $r->kode_risiko,
            'risiko'          => $r,
            'analisa'         => $analisa,
            'evaluasi'        => $evaluasi,
            'riwayat'         => $this->Model_mri_evaluasi->getRiwayatEvaluasi($r->id_register),
            'tingkat'         => $this->Model_mri_master->getTingkat(),
            'band'            => $band,
            'level_residual'  => $levelResidual,
            'nama_pemilik'    => $namaPemilik,
            'boleh_edit'      => $this->bolehEvaluasi() && $terbuka && $residualDisetujui,
        ]);
    }

    /**
     * Validasi silang: keputusan Escalate wajib menyertakan tujuan eskalasi.
     * Awalan "_" membuat method ini tidak dapat diakses lewat URL.
     */
    public function _validasi_eskalasi($keputusan)
    {
        if ($keputusan === 'Escalate') {
            if ($this->teks('perlu_eskalasi') !== 'YA') {
                $this->form_validation->set_message(
                    '_validasi_eskalasi',
                    'Keputusan Escalate wajib mencentang Perlu Eskalasi.'
                );
                return false;
            }
            if ($this->teks('eskalasi_ke') === '') {
                $this->form_validation->set_message(
                    '_validasi_eskalasi',
                    'Keputusan Escalate wajib mengisi tujuan Eskalasi ke.'
                );
                return false;
            }
        }
        return true;
    }

    // ------------------------------------------------------------------
    // REVIEW KEPUTUSAN (override band) — N7
    // ------------------------------------------------------------------
    public function review($id_evaluasi = null)
    {
        $e = $id_evaluasi ? $this->Model_mri_evaluasi->getById($id_evaluasi) : null;
        if (!$e) {
            $this->pesan('Evaluasi tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        $r = $this->Model_mri_register->getById($e->id_register);
        if (!$r || !$this->tolakBilaBukanUnit($r->id_upk, $this->tujuan)) {
            return;
        }
        if (!$this->bolehReview()) {
            $this->pesan('<strong>Maaf,</strong> peninjauan override hanya untuk Administrator &amp; Auditor.', 'danger');
            redirect($this->tujuan);
            return;
        }

        // Review hanya untuk keputusan yang berbeda dari band. Evaluasi yang
        // sudah sesuai band tidak memiliki antrean review.
        if (!in_array($e->status_review, ['PERLU_REVIEW', 'DITINJAU'], true)) {
            $this->pesan('Evaluasi ini sudah sesuai rekomendasi band, tidak perlu ditinjau.', 'info');
            redirect($this->tujuan);
            return;
        }

        if ($this->diposting()) {
            if ($e->status_review !== 'PERLU_REVIEW') {
                $this->pesan('Evaluasi ini sudah ditinjau sebelumnya.', 'info');
                redirect($this->tujuan . '?review=PERLU_REVIEW');
                return;
            }
            $catatan = $this->teks('catatan_review');
            if ($catatan === '') {
                $this->pesan('Catatan review wajib diisi.', 'warning');
                redirect('manrisk/evaluasi/review/' . (int) $e->id_evaluasi);
                return;
            }
            $this->Model_mri_evaluasi->tandaiDitinjau(
                (int) $e->id_evaluasi,
                $catatan,
                $this->session->userdata('nama_pengguna') ?: 'sistem'
            );
            $this->pesan('Evaluasi <strong>' . html_escape($r->kode_risiko) . '</strong> ditandai sudah ditinjau.');
            redirect($this->tujuan . '?review=PERLU_REVIEW');
            return;
        }

        $this->render('manrisk/view_evaluasi_review', [
            'title'     => 'REVIEW EVALUASI ' . $r->kode_risiko,
            'risiko'    => $r,
            'evaluasi'  => $e,
            'analisa'   => $this->Model_mri_analisa->getByRegister($r->id_register),
            'tingkat'   => $this->Model_mri_master->getTingkat(),
            'boleh_edit' => $this->bolehEvaluasi()
                && $this->Model_mri_pengaturan->bolehUbah('analisa_risiko', (int) $r->tahun),
        ]);
    }

    /**
     * Hanya Administrator & Auditor yang boleh menandai review override band.
     * Ini sesuai materi CRMO: SPI/Auditor memberi assurance, bukan mengesahkan
     * laporan; keputusan akhir tetap milik pejabat berwenang.
     */
    private function bolehReview()
    {
        return in_array($this->bagian(), ['Administrator', 'Auditor'], true);
    }

    /** Ringkasan skala band aktif, mis. "Rendah 1-10; Sedang 11-15; Tinggi 16-25". */
    private function ringkasSkala()
    {
        $parts = [];
        foreach ($this->Model_mri_master->getTingkat() as $t) {
            $parts[] = $t->nama_tingkat . ' ' . (int) $t->skor_min . '-' . (int) $t->skor_max;
        }
        return implode('; ', $parts);
    }
}

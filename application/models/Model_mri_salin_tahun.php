<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Salin (rollover) data tahunan manrisk.
 *
 * Yang disalin adalah KERANGKA siklus, bukan hasil pelaksanaan:
 *   - mri_lingkup
 *   - mri_objektif
 *   - mri_register
 *   - mri_risiko_objektif (dengan pemetaan ID baru)
 *   - mri_risiko_proses   (dengan pemetaan ID baru)
 *   - mri_appetite
 *   - mri_checklist_target
 *
 * Yang TIDAK disalin (tetap menjadi histori tahun sumber):
 *   - mri_analisa, mri_evaluasi, mri_perlakuan, mri_monitoring,
 *     mri_riwayat_skor, mri_komunikasi, mri_laporan
 *
 * Target tahun yang sudah berisi data ditolak agar histori tidak tertimpa.
 */
class Model_mri_salin_tahun extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    private function user()
    {
        $u = $this->session->userdata('nama_pengguna');
        return $u ?: 'sistem';
    }

    /** @return int jumlah baris pada tabel untuk satu tahun */
    private function jumlah($tabel, $tahun)
    {
        if (!$this->db->table_exists($tabel) || !$this->db->field_exists('tahun', $tabel)) {
            return 0;
        }
        return (int) $this->db->where('tahun', (int) $tahun)->count_all_results($tabel);
    }

    /** @return int jumlah relasi junction milik register pada satu tahun */
    private function jumlahRelasi($tabel, $tahun)
    {
        if (!$this->db->table_exists($tabel)) {
            return 0;
        }
        return (int) $this->db->from($tabel . ' x')
            ->join('mri_register r', 'r.id_register = x.id_register')
            ->where('r.tahun', (int) $tahun)
            ->count_all_results();
    }

    /**
     * Ringkasan isi satu tahun untuk pratinjau rollover.
     * @return array<string,int>
     */
    public function ringkasan($tahun)
    {
        $tahun = (int) $tahun;
        return [
            'lingkup'          => $this->jumlah('mri_lingkup', $tahun),
            'objektif'         => $this->jumlah('mri_objektif', $tahun),
            'register'         => $this->jumlah('mri_register', $tahun),
            'relasi_objektif'  => $this->jumlahRelasi('mri_risiko_objektif', $tahun),
            'relasi_proses'    => $this->jumlahRelasi('mri_risiko_proses', $tahun),
            'appetite'         => $this->jumlah('mri_appetite', $tahun),
            'checklist_target' => $this->jumlah('mri_checklist_target', $tahun),
        ];
    }

    /**
     * Apakah tahun target sudah punya data? Semua tabel yang akan disalin
     * diperiksa, bukan hanya register/objektif/lingkup, agar salin tidak
     * gagal di tengah karena benturan unique key appetite/checklist.
     */
    public function sudahAdaData($tahun)
    {
        foreach ([
            'mri_lingkup',
            'mri_objektif',
            'mri_register',
            'mri_appetite',
            'mri_checklist_target',
        ] as $tabel) {
            if ($this->jumlah($tabel, $tahun) > 0) {
                return true;
            }
        }
        return false;
    }

    /** Apakah tahun sumber punya data yang bisa disalin? */
    public function adaDataSumber($tahun)
    {
        $r = $this->ringkasan($tahun);
        return ($r['lingkup'] + $r['objektif'] + $r['register']) > 0;
    }

    /** Geser tanggal sejumlah tahun (untuk target checklist). */
    private function geserTanggal($tanggal, $selisih)
    {
        if (!$tanggal) {
            return null;
        }
        $ts = strtotime($tanggal);
        if (!$ts) {
            return $tanggal;
        }
        $selisih = (int) $selisih;
        if ($selisih === 0) {
            return date('Y-m-d', $ts);
        }
        $tanda = $selisih > 0 ? '+' : '-';
        return date('Y-m-d', strtotime($tanda . abs($selisih) . ' years', $ts));
    }

    /**
     * Salin kerangka siklus dari $dari ke $ke.
     *
     * @param  int   $dari
     * @param  int   $ke
     * @param  array $opsi kosongkan_target (bool), default true
     * @return array<string,int> jumlah baris yang dibuat
     * @throws RuntimeException
     */
    public function salin($dari, $ke, $opsi = [])
    {
        $dari = (int) $dari;
        $ke   = (int) $ke;

        if ($dari < 2027 || $ke < 2027) {
            throw new RuntimeException('Tahun minimal 2027 (modul manajemen risiko baru).');
        }
        if ($dari === $ke) {
            throw new RuntimeException('Tahun sumber dan tahun tujuan tidak boleh sama.');
        }
        if ($this->sudahAdaData($ke)) {
            throw new RuntimeException('Tahun ' . $ke . ' sudah memiliki data. Kosongkan dulu atau pilih tahun lain agar data tidak tertimpa.');
        }
        if (!$this->adaDataSumber($dari)) {
            throw new RuntimeException('Tahun ' . $dari . ' tidak memiliki data lingkup/objektif/register untuk disalin.');
        }

        $kosongkanTarget = !array_key_exists('kosongkan_target', $opsi) || !empty($opsi['kosongkan_target']);
        $sekarang = date('Y-m-d H:i:s');
        $oleh = $this->user();
        $hasil = [
            'lingkup'          => 0,
            'objektif'         => 0,
            'register'         => 0,
            'relasi_objektif'  => 0,
            'relasi_proses'    => 0,
            'appetite'         => 0,
            'checklist_target' => 0,
        ];

        $this->db->trans_begin();

        // ---------------- 1. Lingkup ----------------
        $mapLingkup = [];
        foreach ($this->db->get_where('mri_lingkup', ['tahun' => $dari])->result() as $r) {
            $data = [
                'tahun'               => $ke,
                'triwulan'            => (int) $r->triwulan,
                'id_upk'              => $r->id_upk,
                'nama_lingkup'        => $r->nama_lingkup,
                'objek_evaluasi'      => $r->objek_evaluasi,
                'batas_evaluasi'      => $r->batas_evaluasi,
                'konteks_internal'    => $r->konteks_internal,
                'konteks_eksternal'   => $r->konteks_eksternal,
                'kriteria_acuan'      => $r->kriteria_acuan,
                'tanggal_konsultasi'  => $r->tanggal_konsultasi,
                'peserta'             => $r->peserta,
                'q_sasaran'           => $r->q_sasaran,
                'q_risiko'            => $r->q_risiko,
                'q_kontrol'           => $r->q_kontrol,
                'q_tindakan'          => $r->q_tindakan,
                'hasil_konsultasi'    => $r->hasil_konsultasi,
                'pic_konsultasi'      => $r->pic_konsultasi,
                'status'              => 'DRAFT',
                'created_at'          => $sekarang,
                'created_by'          => $oleh,
            ];
            $this->db->insert('mri_lingkup', $data);
            $mapLingkup[(int) $r->id_lingkup] = (int) $this->db->insert_id();
            $hasil['lingkup']++;
        }

        // ---------------- 2. Objektif ----------------
        $mapObjektif = [];
        foreach ($this->db->get_where('mri_objektif', ['tahun' => $dari])->result() as $r) {
            $idLingkup = null;
            if ($r->id_lingkup && isset($mapLingkup[(int) $r->id_lingkup])) {
                $idLingkup = $mapLingkup[(int) $r->id_lingkup];
            }
            $data = [
                'tahun'                => $ke,
                'id_bagian'            => $r->id_bagian,
                'id_upk'               => $r->id_upk,
                'id_proses'            => $r->id_proses,
                'id_lingkup'           => $idLingkup,
                'indikator'            => $r->indikator,
                'nilai_rkap'           => $kosongkanTarget ? null : $r->nilai_rkap,
                // Baseline tahun baru = target tahun sumber (data terbaik
                // yang tersedia); dapat diubah manual setelah disalin.
                'baseline_2026'        => $kosongkanTarget ? $r->nilai_rkap : $r->baseline_2026,
                'satuan'               => $r->satuan,
                'sumber_nilai'         => $r->sumber_nilai,
                'status_rekonsiliasi'  => 'BELUM',
                'catatan_rekonsiliasi' => null,
                'status'               => (int) $r->status,
                'created_at'           => $sekarang,
                'created_by'           => $oleh,
            ];
            $this->db->insert('mri_objektif', $data);
            $mapObjektif[(int) $r->id_objektif] = (int) $this->db->insert_id();
            $hasil['objektif']++;
        }

        // ---------------- 3. Register ----------------
        $mapRegister = [];
        foreach ($this->db->get_where('mri_register', ['tahun' => $dari])->result() as $r) {
            $idLingkup = null;
            if ($r->id_lingkup && isset($mapLingkup[(int) $r->id_lingkup])) {
                $idLingkup = $mapLingkup[(int) $r->id_lingkup];
            }
            $data = [
                'kode_risiko'        => $r->kode_risiko,
                'tahun'              => $ke,
                'triwulan_awal'      => $r->triwulan_awal,
                'id_upk'             => $r->id_upk,
                'id_lingkup'         => $idLingkup,
                'id_kategori'        => $r->id_kategori,
                'tipe_risiko'        => $r->tipe_risiko,
                'kegiatan'           => $r->kegiatan,
                'tujuan_kegiatan'    => $r->tujuan_kegiatan,
                'sasaran_kpi'        => $r->sasaran_kpi,
                'sumber_risiko'      => $r->sumber_risiko,
                'risiko'             => $r->risiko,
                'penyebab'           => $r->penyebab,
                'peristiwa_risiko'   => $r->peristiwa_risiko,
                'indikator_emerging' => $r->indikator_emerging,
                'asumsi_bias'        => $r->asumsi_bias,
                'status_kendali'     => $r->status_kendali,
                'status_risiko'      => $r->status_risiko,
                'keterangan'         => $r->keterangan,
                'created_at'         => $sekarang,
                'created_by'         => $oleh,
            ];
            $this->db->insert('mri_register', $data);
            $mapRegister[(int) $r->id_register] = (int) $this->db->insert_id();
            $hasil['register']++;
        }

        // ---------------- 4. Relasi risiko -> objektif ----------------
        if ($mapRegister && $mapObjektif && $this->db->table_exists('mri_risiko_objektif')) {
            $rel = $this->db->select('x.id_register, x.id_objektif')
                ->from('mri_risiko_objektif x')
                ->join('mri_register r', 'r.id_register = x.id_register')
                ->where('r.tahun', $dari)
                ->get()->result();
            foreach ($rel as $x) {
                $idRegister = isset($mapRegister[(int) $x->id_register]) ? $mapRegister[(int) $x->id_register] : 0;
                $idObjektif = isset($mapObjektif[(int) $x->id_objektif]) ? $mapObjektif[(int) $x->id_objektif] : 0;
                if (!$idRegister || !$idObjektif) {
                    continue;
                }
                $this->db->insert('mri_risiko_objektif', [
                    'id_register' => $idRegister,
                    'id_objektif' => $idObjektif,
                ]);
                $hasil['relasi_objektif']++;
            }
        }

        // ---------------- 5. Relasi risiko -> proses ----------------
        if ($mapRegister && $this->db->table_exists('mri_risiko_proses')) {
            $rel = $this->db->select('x.id_register, x.id_proses, x.jenis')
                ->from('mri_risiko_proses x')
                ->join('mri_register r', 'r.id_register = x.id_register')
                ->where('r.tahun', $dari)
                ->get()->result();
            foreach ($rel as $x) {
                $idRegister = isset($mapRegister[(int) $x->id_register]) ? $mapRegister[(int) $x->id_register] : 0;
                if (!$idRegister) {
                    continue;
                }
                $this->db->insert('mri_risiko_proses', [
                    'id_register' => $idRegister,
                    'id_proses'   => $x->id_proses,
                    'jenis'       => $x->jenis,
                ]);
                $hasil['relasi_proses']++;
            }
        }

        // ---------------- 6. Risk appetite ----------------
        foreach ($this->db->get_where('mri_appetite', ['tahun' => $dari])->result() as $r) {
            $this->db->insert('mri_appetite', [
                'tahun'          => $ke,
                'id_kategori'    => $r->id_kategori,
                'risk_appetite'  => $r->risk_appetite,
                'risk_tolerance' => $r->risk_tolerance,
                'risk_capacity'  => $r->risk_capacity,
                'batas_eskalasi' => $r->batas_eskalasi,
                'status'         => (int) $r->status,
                'created_at'     => $sekarang,
                'created_by'     => $oleh,
            ]);
            $hasil['appetite']++;
        }

        // ---------------- 7. Target checklist ----------------
        foreach ($this->db->get_where('mri_checklist_target', ['tahun' => $dari])->result() as $r) {
            $this->db->insert('mri_checklist_target', [
                'tahun'          => $ke,
                'id_upk'         => (int) $r->id_upk,
                'tahap_no'       => (int) $r->tahap_no,
                'kode_item'      => $r->kode_item,
                'target_mulai'   => $this->geserTanggal($r->target_mulai, $ke - $dari),
                'target_selesai' => $this->geserTanggal($r->target_selesai, $ke - $dari),
                'pic'            => $r->pic,
                'catatan'        => $r->catatan,
                'created_at'     => $sekarang,
                'created_by'     => $oleh,
            ]);
            $hasil['checklist_target']++;
        }

        if ($this->db->trans_status() === false) {
            $this->db->trans_rollback();
            throw new RuntimeException('Penyalinan gagal dan dibatalkan. Periksa log database.');
        }

        $this->db->trans_commit();
        return $hasil;
    }
}

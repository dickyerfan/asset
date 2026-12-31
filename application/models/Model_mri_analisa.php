<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Analisis risiko (ISO 31000:2018 Klausa 6.4) — mri_analisa.
 *
 * Perhitungan skor selalu L x D (skala 1..5, hasil 1..25).
 * Level diambil dari mri_tingkat_risiko, TIDAK di-hardcode di sini.
 *
 * Model ini menjamin dua invarian setiap kali menulis:
 *   1. nilai_inherent  = inherent_l  * inherent_d
 *   2. nilai_residual  = residual_l  * residual_d
 *   3. level_*          = band di mri_tingkat_risiko yang memuat nilai_*
 */
class Model_mri_analisa extends CI_Model
{
    /** Status verifikasi tiap tahap. */
    const STATUS = ['DRAFT', 'DIAJUKAN', 'DISETUJUI', 'DITOLAK'];

    /** Tahap verifikasi -> prefix kolom. */
    private $tahapKolom = [
        'inherent' => 'inherent',
        'residual' => 'residual',
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model('Model_mri_master');
    }

    private function user()
    {
        $u = $this->session->userdata('nama_pengguna');
        return $u ?: 'sistem';
    }

    public function getById($id)
    {
        return $this->db->get_where('mri_analisa', ['id_analisa' => $id])->row();
    }

    public function getByRegister($id_register)
    {
        $this->db->where('id_register', $id_register);
        return $this->db->get('mri_analisa')->row();
    }

    /**
     * Nilai inherent + residual untuk sekumpulan id_register.
     * @return array [id_register => row]
     */
    public function getBanyak($id_register)
    {
        $out = [];
        if (!$id_register) {
            return $out;
        }
        $this->db->where_in('id_register', $id_register);
        foreach ($this->db->get('mri_analisa')->result() as $r) {
            $out[$r->id_register] = $r;
        }
        return $out;
    }

    /** Hitung level dari sebuah skor memakai tabel tingkat risiko. */
    private function level($skor)
    {
        $t = $this->Model_mri_master->levelDariSkor($skor);
        return $t ? $t->nama_tingkat : null;
    }

    /**
     * Simpan analisa untuk satu risiko.
     *
     * @param int    $id_register
     * @param array  $d minimal: residual_l, residual_d; opsional inherent_l,
     *                inherent_d, kontrol_uraian, kontrol_ada, kontrol_efektivitas,
     *                memadai, ringkasan, id_risk_owner
     * @param string $statusAwal 'DRAFT' (alur normal) atau 'DISETUJUI'
     *                (impor data lama yang sudah dianggap terverifikasi)
     * @return int id_analisa
     */
    public function simpan($id_register, $d, $statusAwal = 'DRAFT')
    {
        $existing = $this->getByRegister($id_register);
        $row = [
            'id_register' => $id_register,
            'modified_at' => date('Y-m-d H:i:s'),
            'modified_by' => $this->user(),
        ];

        // ---- Tahap inherent (hanya bila dikirim eksplisit) ----
        $adaInherent = array_key_exists('inherent_l', $d) || array_key_exists('inherent_d', $d);
        if ($adaInherent) {
            $il = max(1, min(5, (int) (isset($d['inherent_l']) ? $d['inherent_l'] : 1)));
            $id = max(1, min(5, (int) (isset($d['inherent_d']) ? $d['inherent_d'] : 1)));
            $nilai = $il * $id;

            // Sudah diajukan/disetujui = beku. Perubahan hanya lewat bukaVerifikasi().
            // Pengecualian: impor data lama yang memang membawa status final.
            if (!$existing || !in_array($existing->status_inherent, ['DIAJUKAN', 'DISETUJUI'], true)
                || $statusAwal === 'DISETUJUI') {
                $row['inherent_l']     = $il;
                $row['inherent_d']     = $id;
                $row['nilai_inherent'] = $nilai;
                $row['level_inherent'] = $this->level($nilai);
                $row['status_inherent'] = $statusAwal === 'DISETUJUI' ? 'DISETUJUI' : 'DRAFT';
                if ($statusAwal === 'DISETUJUI') {
                    $row['verifikasi_inherent_at'] = date('Y-m-d H:i:s');
                    $row['verifikasi_inherent_by'] = $this->user();
                } else {
                    $this->kosongkanJejak($row, 'inherent');
                }
            }
        }

        // ---- Tahap residual + kontrol (hanya bila dikirim) ----
        $adaResidual = array_key_exists('residual_l', $d) || array_key_exists('residual_d', $d);
        if ($adaResidual) {
            $rl = max(1, min(5, (int) (isset($d['residual_l']) ? $d['residual_l'] : 1)));
            $rd = max(1, min(5, (int) (isset($d['residual_d']) ? $d['residual_d'] : 1)));
            $nilai = $rl * $rd;

            if (!$existing || !in_array($existing->status_residual, ['DIAJUKAN', 'DISETUJUI'], true)
                || $statusAwal === 'DISETUJUI') {
                $row['residual_l']     = $rl;
                $row['residual_d']     = $rd;
                $row['nilai_residual'] = $nilai;
                $row['level_residual'] = $this->level($nilai);
                $row['kontrol_uraian'] = isset($d['kontrol_uraian']) ? $d['kontrol_uraian'] : null;
                // 'Tidak' adalah string non-kosong, jadi tidak boleh diuji
                // dengan !empty(): nilai apa pun selain "Ada"/1 berarti tidak ada.
                $ka = strtolower(trim((string) (isset($d['kontrol_ada']) ? $d['kontrol_ada'] : '')));
                $row['kontrol_ada'] = in_array($ka, ['ada', '1'], true) ? 'Ada' : 'Tidak';
                // Konsisten dengan urutan Formulir 3.a: tanpa pengendalian
                // (T) tidak boleh ada uraian yang tersimpan.
                if ($row['kontrol_ada'] === 'Tidak') {
                    $row['kontrol_uraian'] = null;
                }

                // Efektivitas pengendalian mengikuti Formulir 3.a BPKP
                // (TE/KE/E). `memadai` tetap diisi sebagai ringkasan agar
                // kode lama dan data historis tetap konsisten.
                if (array_key_exists('kontrol_efektivitas', $d)) {
                    $ef = strtoupper(trim((string) $d['kontrol_efektivitas']));
                    $row['kontrol_efektivitas'] = ($row['kontrol_ada'] === 'Ada' && in_array($ef, ['TE', 'KE', 'E'], true)) ? $ef : null;
                    $row['memadai'] = $row['kontrol_efektivitas'] === 'E' ? 'Memadai' : 'Belum Memadai';
                } else {
                    // Pemanggil lama (mis. impor) hanya mengirim `memadai`;
                    // turunkan efektivitas dengan pemetaan yang sama seperti
                    // migrasi agar kedua kolom tidak pernah bertentangan.
                    $row['memadai'] = !empty($d['memadai']) ? 'Memadai' : 'Belum Memadai';
                    $row['kontrol_efektivitas'] = $row['kontrol_ada'] === 'Ada'
                        ? ($row['memadai'] === 'Memadai' ? 'E' : 'KE')
                        : null;
                }
                $row['ringkasan']      = isset($d['ringkasan']) ? $d['ringkasan'] : null;
                $row['id_risk_owner']  = isset($d['id_risk_owner']) && $d['id_risk_owner'] !== ''
                    ? $d['id_risk_owner'] : null;
                $row['status_residual'] = $statusAwal === 'DISETUJUI' ? 'DISETUJUI' : 'DRAFT';
                if ($statusAwal === 'DISETUJUI') {
                    $row['verifikasi_residual_at'] = date('Y-m-d H:i:s');
                    $row['verifikasi_residual_by'] = $this->user();
                } else {
                    $this->kosongkanJejak($row, 'residual');
                }
            }
        }

        if ($existing) {
            $this->db->where('id_analisa', $existing->id_analisa);
            $this->db->update('mri_analisa', $row);
            return $existing->id_analisa;
        }

        $row['created_at'] = date('Y-m-d H:i:s');
        $row['created_by'] = $this->user();
        if (!isset($row['kontrol_ada'])) {
            $row['kontrol_ada'] = 'Tidak';
        }
        if (!isset($row['memadai'])) {
            $row['memadai'] = 'Belum Memadai';
        }
        $this->db->insert('mri_analisa', $row);
        return $this->db->insert_id();
    }

    /** Hapus jejak ajukan/verifikasi saat data diedit ulang (kembali DRAFT). */
    private function kosongkanJejak(array &$row, $tahap)
    {
        $row['diajukan_' . $tahap . '_at'] = null;
        $row['diajukan_' . $tahap . '_by'] = null;
        $row['verifikasi_' . $tahap . '_at'] = null;
        $row['verifikasi_' . $tahap . '_by'] = null;
        $row['catatan_' . $tahap] = null;
    }

    /**
     * Simpan HANYA skor inherent untuk sebuah risiko.
     *
     * Dipakai saat risiko baru dibuat/diubah dari menu Register: inherent
     * sudah ditetapkan pada tahap identifikasi, sedangkan kontrol dan
     * residual tetap kosong sampai menu Analisa dilengkapi.
     *
     * Bila baris analisa sudah ada, hanya kolom inherent yang diperbarui
     * sehingga kontrol, residual, ringkasan, dan risk owner tidak hilang.
     *
     * Nilai inherent yang sedang DIAJUKAN atau sudah DISETUJUI tidak boleh
     * diubah lagi. Untuk memperbaikinya, Administrator harus membuka
     * verifikasi terlebih dahulu.
     *
     * @param int $id_register
     * @param int $l likelihood 1..5
     * @param int $d dampak 1..5
     * @return bool
     */
    public function simpanInherent($id_register, $l, $d)
    {
        $l = max(1, min(5, (int) $l));
        $d = max(1, min(5, (int) $d));
        $nilai = $l * $d;

        // Hitung level SEBELUM query builder menyentuh mri_analisa.
        $level = $this->level($nilai);

        $existing = $this->getByRegister($id_register);
        if ($existing) {
            if (in_array($existing->status_inherent, ['DIAJUKAN', 'DISETUJUI'], true)) {
                return false;
            }
            $this->db->where('id_analisa', $existing->id_analisa);
            return $this->db->update('mri_analisa', [
                'inherent_l'     => $l,
                'inherent_d'     => $d,
                'nilai_inherent' => $nilai,
                'level_inherent' => $level,
                'status_inherent' => 'DRAFT',
                'diajukan_inherent_at' => null,
                'diajukan_inherent_by' => null,
                'verifikasi_inherent_at' => null,
                'verifikasi_inherent_by' => null,
                'catatan_inherent' => null,
                'modified_at'    => date('Y-m-d H:i:s'),
                'modified_by'    => $this->user(),
            ]);
        }

        return $this->db->insert('mri_analisa', [
            'id_register'    => $id_register,
            'inherent_l'     => $l,
            'inherent_d'     => $d,
            'nilai_inherent' => $nilai,
            'level_inherent' => $level,
            'status_inherent' => 'DRAFT',
            'kontrol_ada'    => 'Tidak',
            'memadai'        => 'Belum Memadai',
            'created_at'     => date('Y-m-d H:i:s'),
            'created_by'     => $this->user(),
        ]);
    }

    /**
     * Perbarui HANYA residual (L, D, nilai, level).
     *
     * Dipakai sinkronisasi dari Monitoring: pengguna mencatat Skor Baru di
     * sana, lalu residual resmi di Analisa ikut diperbarui tanpa menimpa
     * inherent/kontrol/ringkasan. Tidak membuat baris baru bila belum ada.
     *
     * @return bool true bila baris analisa diperbarui
     */
    public function perbaruiResidual($id_register, $l, $d)
    {
        $l = max(1, min(5, (int) $l));
        $d = max(1, min(5, (int) $d));
        $nilai = $l * $d;

        $existing = $this->getByRegister($id_register);
        if (!$existing) {
            return false;
        }

        // Hitung level SEBELUM menyentuh query builder: Model_mri_master memakai
        // koneksi DB yang sama, sehingga where('id_analisa') yang masih menggantung
        // bisa ikut terbawa ke query mri_tingkat_risiko.
        $level = $this->level($nilai);

        $this->db->where('id_analisa', $existing->id_analisa);
        return $this->db->update('mri_analisa', [
            'residual_l'     => $l,
            'residual_d'     => $d,
            'nilai_residual' => $nilai,
            'level_residual' => $level,
            // Residual yang berubah wajib diverifikasi ulang.
            'status_residual' => 'DRAFT',
            'diajukan_residual_at' => null,
            'diajukan_residual_by' => null,
            'verifikasi_residual_at' => null,
            'verifikasi_residual_by' => null,
            'catatan_residual' => null,
            'modified_at'    => date('Y-m-d H:i:s'),
            'modified_by'    => $this->user(),
        ]);
    }

    // ------------------------------------------------------------------
    // ALUR VERIFIKASI BERJENJANG
    // ------------------------------------------------------------------

    /** Baris kolom untuk satu tahap; null bila tahap tidak dikenal. */
    private function kolomTahap($tahap)
    {
        $tahap = strtolower((string) $tahap);
        return isset($this->tahapKolom[$tahap]) ? $this->tahapKolom[$tahap] : null;
    }

    /**
     * Ajukan satu tahap untuk diverifikasi Administrator.
     * Hanya boleh dari DRAFT atau DITOLAK.
     *
     * @param string|null $catatan catatan unit saat mengajukan (opsional)
     */
    public function ajukan($id_register, $tahap, $oleh, $catatan = null)
    {
        $t = $this->kolomTahap($tahap);
        if ($t === null) {
            return false;
        }
        $a = $this->getByRegister($id_register);
        if (!$a) {
            return false;
        }
        $status = $a->{'status_' . $t};
        if (!in_array($status, ['DRAFT', 'DITOLAK'], true)) {
            return false;
        }
        // Tahap harus punya nilai skor sebelum diajukan.
        if ($t === 'inherent' && $a->nilai_inherent === null) {
            return false;
        }
        if ($t === 'residual' && $a->nilai_residual === null) {
            return false;
        }

        $catatan = trim((string) $catatan);
        $this->db->where('id_analisa', $a->id_analisa);
        return $this->db->update('mri_analisa', [
            'status_' . $t           => 'DIAJUKAN',
            'diajukan_' . $t . '_at' => date('Y-m-d H:i:s'),
            'diajukan_' . $t . '_by' => $oleh,
            'verifikasi_' . $t . '_at' => null,
            'verifikasi_' . $t . '_by' => null,
            'catatan_' . $t          => null,
            'catatan_pengajuan_' . $t => $catatan !== '' ? $catatan : null,
            'ditarik_' . $t . '_at'  => null,
            'ditarik_' . $t . '_by'  => null,
            'modified_at'            => date('Y-m-d H:i:s'),
            'modified_by'            => $oleh,
        ]);
    }

    /**
     * Tarik pengajuan satu tahap: DIAJUKAN -> DRAFT.
     * Hanya selama Administrator belum memutuskan. Jejak penarikan dicatat
     * agar audit tetap jelas siapa dan kapan menariknya.
     */
    public function tarikAjukan($id_register, $tahap, $oleh)
    {
        $t = $this->kolomTahap($tahap);
        if ($t === null) {
            return false;
        }
        $a = $this->getByRegister($id_register);
        if (!$a || $a->{'status_' . $t} !== 'DIAJUKAN') {
            return false;
        }

        $this->db->where('id_analisa', $a->id_analisa);
        return $this->db->update('mri_analisa', [
            'status_' . $t           => 'DRAFT',
            'diajukan_' . $t . '_at' => null,
            'diajukan_' . $t . '_by' => null,
            'ditarik_' . $t . '_at'  => date('Y-m-d H:i:s'),
            'ditarik_' . $t . '_by'  => $oleh,
            'modified_at'            => date('Y-m-d H:i:s'),
            'modified_by'            => $oleh,
        ]);
    }

    /**
     * Putuskan pengajuan: DISETUJUI atau DITOLAK.
     * Penolakan wajib disertai catatan.
     */
    public function putuskan($id_register, $tahap, $keputusan, $catatan, $oleh)
    {
        $t = $this->kolomTahap($tahap);
        if ($t === null || !in_array($keputusan, ['DISETUJUI', 'DITOLAK'], true)) {
            return false;
        }
        if ($keputusan === 'DITOLAK' && trim((string) $catatan) === '') {
            return false;
        }
        $a = $this->getByRegister($id_register);
        if (!$a || $a->{'status_' . $t} !== 'DIAJUKAN') {
            return false;
        }

        $this->db->where('id_analisa', $a->id_analisa);
        return $this->db->update('mri_analisa', [
            'status_' . $t            => $keputusan,
            'verifikasi_' . $t . '_at' => date('Y-m-d H:i:s'),
            'verifikasi_' . $t . '_by' => $oleh,
            'catatan_' . $t            => trim((string) $catatan) !== '' ? trim((string) $catatan) : null,
            'modified_at'             => date('Y-m-d H:i:s'),
            'modified_by'             => $oleh,
        ]);
    }

    /**
     * Buka kembali tahap yang sudah DISETUJUI agar unit dapat memperbaiki.
     * Status menjadi DITOLAK dan catatan alasan wajib diisi.
     */
    public function bukaVerifikasi($id_register, $tahap, $catatan, $oleh)
    {
        $t = $this->kolomTahap($tahap);
        if ($t === null || trim((string) $catatan) === '') {
            return false;
        }
        $a = $this->getByRegister($id_register);
        if (!$a || $a->{'status_' . $t} !== 'DISETUJUI') {
            return false;
        }

        $this->db->where('id_analisa', $a->id_analisa);
        return $this->db->update('mri_analisa', [
            'status_' . $t            => 'DITOLAK',
            'verifikasi_' . $t . '_at' => null,
            'verifikasi_' . $t . '_by' => null,
            'catatan_' . $t            => trim((string) $catatan),
            'modified_at'             => date('Y-m-d H:i:s'),
            'modified_by'             => $oleh,
        ]);
    }

    /**
     * Verifikasi seluruh baris mri_analisa terhadap dua invarian.
     * Dipakai sebagai pemeriksaan pascapenulisan, bukan hanya saat runtime.
     *
     * @return array daftar pelanggaran: [['tipe', 'id_analisa', 'detail']]
     */
    public function verifikasiInvarian()
    {
        $this->load->model('Model_mri_master');
        $tingkat = $this->db->order_by('urut_tampil', 'ASC')->get('mri_tingkat_risiko')->result();
        $baik = [];
        foreach ($tingkat as $t) {
            $baik[] = $t;
        }

        $pelanggaran = [];
        foreach ($this->db->get('mri_analisa')->result() as $r) {
            // Baris parsial dari Risk Register hanya punya inherent; residual,
            // kontrol, dan owner memang belum diisi. Jangan dianggap pelanggaran.
            $pasangan = [
                [
                    'aktif' => $r->inherent_l !== null && $r->inherent_d !== null,
                    'skor'  => $r->inherent_l !== null && $r->inherent_d !== null
                        ? (int) $r->inherent_l * (int) $r->inherent_d : null,
                    'nilai' => $r->nilai_inherent,
                    'level' => $r->level_inherent,
                    'nama'  => 'inherent',
                ],
                [
                    'aktif' => $r->residual_l !== null && $r->residual_d !== null,
                    'skor'  => $r->residual_l !== null && $r->residual_d !== null
                        ? (int) $r->residual_l * (int) $r->residual_d : null,
                    'nilai' => $r->nilai_residual,
                    'level' => $r->level_residual,
                    'nama'  => 'residual',
                ],
            ];

            foreach ($pasangan as $p) {
                if (!$p['aktif']) {
                    continue;
                }
                if ($p['skor'] !== (int) $p['nilai']) {
                    $pelanggaran[] = ['LxD ' . $p['nama'], $r->id_analisa,
                        "dihitung {$p['skor']}, tersimpan {$p['nilai']}"];
                }

                $cocok = null;
                foreach ($tingkat as $t) {
                    if ($p['skor'] >= $t->skor_min && $p['skor'] <= $t->skor_max) {
                        $cocok = $t->nama_tingkat;
                        break;
                    }
                }
                if ($cocok !== null && $cocok !== $p['level']) {
                    $pelanggaran[] = ['level_' . $p['nama'], $r->id_analisa,
                        "skor {$p['skor']} seharusnya '{$cocok}', tersimpan '{$p['level']}'"];
                }
            }
        }
        return $pelanggaran;
    }
}

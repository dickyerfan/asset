<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Perlakuan risiko (ISO 31000:2018 Klausa 6.6) — mri_perlakuan
 * serta pemantauan & komunikasi (Klausa 6.7) — mri_monitoring.
 */
class Model_mri_perlakuan extends CI_Model
{
    /** Strategi perlakuan — persis dengan enum mri_perlakuan.strategi. */
    const STRATEGI = ['AVOID', 'REDUCE', 'SHARE', 'ACCEPT'];

    /** Terjemahan tampilan untuk enum strategi. */
    const LABEL_STRATEGI = [
        'AVOID'  => 'Hindari',
        'REDUCE' => 'Kurangi',
        'SHARE'  => 'Transfer / Bagi',
        'ACCEPT' => 'Terima',
    ];

    /** Status pelaksanaan — persis dengan enum mri_perlakuan.status_laksana. */
    const STATUS_LAKSANA = ['BELUM', 'DALAM_PROSES', 'SELESAI'];

    /** Status verifikasi rencana perlakuan. */
    const STATUS_VERIFIKASI = ['DRAFT', 'DIAJUKAN', 'DISETUJUI', 'DITOLAK'];

    /** Terjemahan tampilan status verifikasi. */
    const LABEL_VERIFIKASI = [
        'DRAFT'     => 'Draft',
        'DIAJUKAN'  => 'Menunggu Verifikasi',
        'DISETUJUI' => 'Disetujui',
        'DITOLAK'   => 'Ditolak',
    ];

    /** Field rencana yang wajib lengkap sebelum diajukan/diverifikasi. */
    private $fieldWajib = [
        'strategi',
        'alasan_strategi',
        'uraian_tindakan',
        'indikator_sukses',
        'id_pic',
        'jadwal_mulai',
        'jadwal_selesai',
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

    // ---------------- mri_perlakuan ----------------

    public function getById($id)
    {
        return $this->db->get_where('mri_perlakuan', ['id_perlakuan' => $id])->row();
    }

    public function getByRegister($id_register)
    {
        $this->db->where('id_register', $id_register);
        $this->db->order_by('id_perlakuan', 'DESC');
        return $this->db->get('mri_perlakuan')->row();
    }

    public function getListPerlakuan($tahun, $id_upk = null, $status_laksana = null, $status_verifikasi = null)
    {
        $this->db->select('p.*, r.kode_risiko, r.risiko, r.peristiwa_risiko, r.id_upk, r.tahun, r.sasaran_kpi, b.nama_bagian, e.keputusan, e.nilai_evaluasi, e.level_evaluasi, pc.nama_pic, pu.bagian AS aktor_bagian, a.residual_l, a.residual_d, a.nilai_residual, a.level_residual');
        $this->db->from('mri_perlakuan p');
        $this->db->join('mri_register r', 'r.id_register = p.id_register', 'left');
        $this->db->join('mri_evaluasi e', 'e.id_register = p.id_register', 'left');
        $this->db->join('bagian_upk b', 'b.id_bagian = r.id_upk', 'left');
        $this->db->join('mri_pic pc', 'pc.id_pic = p.id_pic', 'left');
        $this->db->join('mri_analisa a', 'a.id_register = p.id_register', 'left');
        // Peran penyunting terakhir, untuk menandai rencana yang disiapkan Admin.
        $this->db->join('user pu', 'pu.nama_pengguna = COALESCE(p.modified_by, p.created_by)', 'left');
        if ($tahun) {
            $this->db->where('r.tahun', $tahun);
            $this->db->where('r.diproses', 1);
        }
        if ($id_upk) {
            $this->db->where('r.id_upk', $id_upk);
        }
        if ($status_laksana !== null && $status_laksana !== '') {
            $this->db->where('p.status_laksana', $status_laksana);
        }
        if ($status_verifikasi !== null && $status_verifikasi !== '') {
            $this->db->where('p.status_verifikasi', $status_verifikasi);
        }
        $this->db->order_by('p.jadwal_selesai', 'ASC');
        $this->db->order_by('p.id_perlakuan', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Risiko yang SUDAH dievaluasi tetapi BELUM punya rencana perlakuan.
     *
     * Daftar Perlakuan hanya menampilkan baris mri_perlakuan, sehingga risiko
     * yang baru dievaluasi (dan belum dibuatkan rencana) tidak terlihat.
     * Method ini dipakai untuk menampilkan selisih tersebut secara eksplisit.
     *
     * @param int      $tahun
     * @param int|null $id_upk batasi ke satu unit (untuk pengguna non-pusat)
     * @return array baris: register + keputusan evaluasi terakhir
     */
    public function getRisikoTanpaPerlakuan($tahun, $id_upk = null)
    {
        $this->db->select(
            'r.id_register, r.kode_risiko, r.risiko, r.peristiwa_risiko, r.id_upk, r.sasaran_kpi, b.nama_bagian,
             e.keputusan, e.nilai_evaluasi, e.level_evaluasi, e.status_review, e.perlu_eskalasi,
             a.residual_l, a.residual_d, a.nilai_residual, a.level_residual'
        );
        $this->db->from('mri_register r');
        $this->db->join('mri_analisa a', 'a.id_register = r.id_register', 'left');
        $this->db->join('mri_evaluasi e', 'e.id_register = r.id_register');
        $this->db->join('bagian_upk b', 'b.id_bagian = r.id_upk', 'left');
        $this->db->where('r.tahun', (int) $tahun);
        $this->db->where('r.diproses', 1);
        if ($id_upk) {
            $this->db->where('r.id_upk', (int) $id_upk);
        }
        $this->db->where(
            'NOT EXISTS (SELECT 1 FROM mri_perlakuan p WHERE p.id_register = r.id_register)',
            null,
            false
        );
        $this->db->order_by('r.kode_risiko', 'ASC');
        return $this->db->get()->result();
    }

    /**
     * Simpan rencana perlakuan.
     *
     * Rencana yang sudah diajukan/disetujui/ditolak akan kembali DRAFT saat
     * diubah, sehingga perubahan wajib diverifikasi ulang. Catatan penolakan
     * terakhir dipertahankan agar unit tahu alasan yang harus diperbaiki.
     *
     * @return int|false id_perlakuan
     */
    public function simpan($id_register, $d)
    {
        $row = [
            'id_register'     => $id_register,
            'id_evaluasi'     => isset($d['id_evaluasi']) ? $d['id_evaluasi'] : null,
            // Tidak ada default strategi: pemilihan harus dilakukan pengguna
            // agar tidak semua risiko otomatis memakai REDUCE.
            'strategi'        => isset($d['strategi']) && in_array($d['strategi'], self::STRATEGI, true)
                ? $d['strategi'] : null,
            'alasan_strategi' => isset($d['alasan_strategi']) ? $d['alasan_strategi'] : null,
            'uraian_tindakan' => isset($d['uraian_tindakan']) ? $d['uraian_tindakan'] : null,
            'indikator_sukses' => isset($d['indikator_sukses']) ? $d['indikator_sukses'] : null,
            'output_hasil'    => isset($d['output_hasil']) ? $d['output_hasil'] : null,
            // Target residual (Formulir 4 BPKP). Bila salah satu L/D kosong,
            // seluruh target dikosongkan agar tidak ada skor separuh jadi.
            'target_l'        => $this->angkaTarget($d, 'target_l'),
            'target_d'        => $this->angkaTarget($d, 'target_d'),
            'target_nilai'    => $this->targetSkor($d),
            'target_level'    => $this->targetLevel($d),
            'anggaran_biaya'  => $this->normalisasiAnggaran(isset($d['anggaran_biaya']) ? $d['anggaran_biaya'] : null),
            'sumber_daya'     => isset($d['sumber_daya']) ? $d['sumber_daya'] : null,
            'jadwal_mulai'    => !empty($d['jadwal_mulai']) ? $d['jadwal_mulai'] : null,
            'jadwal_selesai'  => !empty($d['jadwal_selesai']) ? $d['jadwal_selesai'] : null,
            'id_pic'          => isset($d['id_pic']) && $d['id_pic'] !== '' ? (int) $d['id_pic'] : null,
            'status_laksana'  => isset($d['status_laksana']) && in_array($d['status_laksana'], self::STATUS_LAKSANA, true)
                ? $d['status_laksana'] : 'BELUM',
            'modified_at'     => date('Y-m-d H:i:s'),
            'modified_by'     => $this->user(),
        ];

        $existing = $this->getByRegister($id_register);
        if ($existing) {
            $statusLama = in_array($existing->status_verifikasi, self::STATUS_VERIFIKASI, true)
                ? $existing->status_verifikasi : 'DRAFT';
            if ($statusLama !== 'DRAFT') {
                $row['status_verifikasi'] = 'DRAFT';
                $row['diajukan_at'] = null;
                $row['diajukan_by'] = null;
                $row['verifikasi_at'] = null;
                $row['verifikasi_by'] = null;
                if ($statusLama !== 'DITOLAK') {
                    $row['catatan_verifikasi'] = null;
                }
            }

            $this->db->where('id_perlakuan', $existing->id_perlakuan);
            $this->db->update('mri_perlakuan', $row);
            return $existing->id_perlakuan;
        }

        $row['status_verifikasi'] = 'DRAFT';
        $row['created_at'] = date('Y-m-d H:i:s');
        $row['created_by'] = $this->user();
        $this->db->insert('mri_perlakuan', $row);
        return $this->db->insert_id();
    }

    /**
     * Nilai 1..5 untuk target L/D; null bila kosong, di luar skala, atau
     * pasangannya belum diisi. Target tidak pernah tersimpan setengah.
     */
    private function angkaTarget($d, $kunci)
    {
        $l = $this->bacaTarget($d, 'target_l');
        $r = $this->bacaTarget($d, 'target_d');
        if ($l === null || $r === null) {
            return null;
        }
        return $this->bacaTarget($d, $kunci);
    }

    /** Baca satu angka target 1..5 tanpa syarat pasangan. */
    private function bacaTarget($d, $kunci)
    {
        if (!isset($d[$kunci]) || $d[$kunci] === '') {
            return null;
        }
        $n = (int) $d[$kunci];
        return ($n >= 1 && $n <= 5) ? $n : null;
    }

    /** Skor target L x D; null bila L atau D belum lengkap. */
    private function targetSkor($d)
    {
        $l = $this->angkaTarget($d, 'target_l');
        $r = $this->angkaTarget($d, 'target_d');
        return ($l !== null && $r !== null) ? $l * $r : null;
    }

    /** Level target dibaca dari band mri_tingkat_risiko, bukan hardcode. */
    private function targetLevel($d)
    {
        $skor = $this->targetSkor($d);
        if ($skor === null) {
            return null;
        }
        $t = $this->Model_mri_master->levelDariSkor($skor);
        return $t ? $t->nama_tingkat : null;
    }

    /**
     * Normalisasi input anggaran Indonesia/umum menjadi string DECIMAL(18,2).
     * "25.000.000", "25000000", "25,000,000", "1.234,56" -> angka yang benar.
     */
    public function normalisasiAnggaran($nilai)
    {
        if ($nilai === null) {
            return null;
        }
        $s = trim((string) $nilai);
        if ($s === '') {
            return null;
        }

        $s = preg_replace('/[^0-9,.]/', '', $s);
        if ($s === '' || !preg_match('/\d/', $s)) {
            return null;
        }

        $lastComma = strrpos($s, ',');
        $lastDot   = strrpos($s, '.');
        $posDesimal = false;
        $pemisah = null;

        if ($lastComma !== false && $lastDot !== false) {
            $posDesimal = max($lastComma, $lastDot);
            $pemisah = $s[$posDesimal];
        } elseif ($lastComma !== false || $lastDot !== false) {
            $pos = $lastComma !== false ? $lastComma : $lastDot;
            $pemisah = $s[$pos];
            $setelah = substr($s, $pos + 1);
            $jumlah = substr_count($s, $pemisah);
            // Satu pemisah dengan 1-2 digit di belakang = desimal.
            // Lebih dari satu pemisah atau 3 digit = pemisah ribuan.
            if ($jumlah === 1 && strlen($setelah) >= 1 && strlen($setelah) <= 2) {
                $posDesimal = $pos;
            }
        }

        if ($posDesimal !== false) {
            $bulat = substr($s, 0, $posDesimal);
            $pecahan = substr($s, $posDesimal + 1);
        } else {
            $bulat = $s;
            $pecahan = '';
        }

        $bulat  = ltrim(preg_replace('/\D/', '', $bulat), '0');
        $pecahan = substr(preg_replace('/\D/', '', $pecahan), 0, 2);
        if ($bulat === '') {
            $bulat = '0';
        }
        // Batasi agar tidak melebihi kapasitas DECIMAL(18,2).
        if (strlen($bulat) > 16) {
            $bulat = substr($bulat, 0, 16);
        }
        if ($pecahan === '') {
            $pecahan = '0';
        }

        return $bulat . '.' . str_pad($pecahan, 2, '0');
    }

    /** Apakah rencana sudah lengkap untuk diajukan/diverifikasi? */
    public function rencanaLengkap($row)
    {
        if (!$row) {
            return false;
        }
        foreach ($this->fieldWajib as $k) {
            if (!isset($row->{$k}) || $row->{$k} === null || $row->{$k} === '') {
                return false;
            }
        }
        return true;
    }

    /**
     * Ajukan rencana untuk verifikasi Administrator.
     * Hanya DRAFT/DITOLAK yang boleh diajukan dan rencana harus lengkap.
     *
     * @param string|null $catatan alasan bila Administrator mengajukan atas nama unit
     */
    public function ajukan($id_register, $oleh, $catatan = null)
    {
        $row = $this->getByRegister($id_register);
        if (!$row || !in_array($row->status_verifikasi, ['DRAFT', 'DITOLAK'], true)) {
            return false;
        }
        if (!$this->rencanaLengkap($row)) {
            return false;
        }

        $catatan = trim((string) $catatan);
        $this->db->where('id_perlakuan', $row->id_perlakuan);
        return $this->db->update('mri_perlakuan', [
            'status_verifikasi' => 'DIAJUKAN',
            'diajukan_at'       => date('Y-m-d H:i:s'),
            'diajukan_by'       => $oleh,
            'catatan_pengajuan' => $catatan !== '' ? $catatan : null,
            'ditarik_at'        => null,
            'ditarik_by'        => null,
            'modified_at'       => date('Y-m-d H:i:s'),
            'modified_by'       => $oleh,
        ]);
    }

    /**
     * Tarik pengajuan: DIAJUKAN -> DRAFT, hanya selama Administrator belum
     * memutuskan. Status verifikasi dan jejak diajukan dikosongkan, jejak
     * penarikan dicatat agar audit tetap jelas.
     */
    public function tarikAjukan($id_register, $oleh)
    {
        $row = $this->getByRegister($id_register);
        if (!$row || $row->status_verifikasi !== 'DIAJUKAN') {
            return false;
        }

        $this->db->where('id_perlakuan', $row->id_perlakuan);
        return $this->db->update('mri_perlakuan', [
            'status_verifikasi' => 'DRAFT',
            'diajukan_at'       => null,
            'diajukan_by'       => null,
            'ditarik_at'        => date('Y-m-d H:i:s'),
            'ditarik_by'        => $oleh,
            'modified_at'       => date('Y-m-d H:i:s'),
            'modified_by'       => $oleh,
        ]);
    }

    /**
     * Keputusan Administrator: DISETUJUI atau DITOLAK.
     * Penolakan wajib menyertakan catatan.
     */
    public function putuskan($id_register, $keputusan, $catatan, $oleh)
    {
        if (!in_array($keputusan, ['DISETUJUI', 'DITOLAK'], true)) {
            return false;
        }
        $catatan = trim((string) $catatan);
        if ($keputusan === 'DITOLAK' && $catatan === '') {
            return false;
        }

        $row = $this->getByRegister($id_register);
        if (!$row || $row->status_verifikasi !== 'DIAJUKAN') {
            return false;
        }
        if ($keputusan === 'DISETUJUI' && !$this->rencanaLengkap($row)) {
            return false;
        }

        $this->db->where('id_perlakuan', $row->id_perlakuan);
        return $this->db->update('mri_perlakuan', [
            'status_verifikasi'  => $keputusan,
            'verifikasi_at'      => date('Y-m-d H:i:s'),
            'verifikasi_by'      => $oleh,
            'catatan_verifikasi' => $catatan !== '' ? $catatan : null,
            'modified_at'        => date('Y-m-d H:i:s'),
            'modified_by'        => $oleh,
        ]);
    }

    /**
     * Buka kembali verifikasi agar unit dapat memperbaiki rencana.
     * Status kembali DRAFT; catatan alasan wajib diisi.
     */
    public function bukaVerifikasi($id_register, $catatan, $oleh)
    {
        $catatan = trim((string) $catatan);
        if ($catatan === '') {
            return false;
        }

        $row = $this->getByRegister($id_register);
        if (!$row || !in_array($row->status_verifikasi, ['DIAJUKAN', 'DISETUJUI', 'DITOLAK'], true)) {
            return false;
        }

        $this->db->where('id_perlakuan', $row->id_perlakuan);
        return $this->db->update('mri_perlakuan', [
            'status_verifikasi'  => 'DRAFT',
            'diajukan_at'        => null,
            'diajukan_by'        => null,
            'verifikasi_at'      => date('Y-m-d H:i:s'),
            'verifikasi_by'      => $oleh,
            'catatan_verifikasi' => $catatan,
            'modified_at'        => date('Y-m-d H:i:s'),
            'modified_by'        => $oleh,
        ]);
    }

    /**
     * Sinkronisasi status pelaksanaan dari Monitoring.
     * Tidak mengubah status verifikasi: monitoring rutin bukan pengajuan ulang.
     */
    public function perbaruiStatusLaksana($id_register, $status, $oleh = null)
    {
        if (!in_array($status, self::STATUS_LAKSANA, true)) {
            return false;
        }
        $row = $this->getByRegister($id_register);
        if (!$row) {
            return false;
        }

        $this->db->where('id_perlakuan', $row->id_perlakuan);
        return $this->db->update('mri_perlakuan', [
            'status_laksana' => $status,
            'modified_at'    => date('Y-m-d H:i:s'),
            'modified_by'    => $oleh ?: $this->user(),
        ]);
    }

    /**
     * Rekap progres perlakuan per status untuk dashboard.
     */
    public function rekapStatus($tahun)
    {
        $this->db->select('p.status_laksana, COUNT(*) AS jml', false);
        $this->db->from('mri_perlakuan p');
        $this->db->join('mri_register r', 'r.id_register = p.id_register', 'left');
        if ($tahun) {
            $this->db->where('r.tahun', $tahun);
            $this->db->where('r.diproses', 1);
        }
        $this->db->group_by('p.status_laksana');
        return $this->db->get()->result();
    }

    /**
     * Rekap status verifikasi rencana perlakuan untuk kartu/filter.
     *
     * @return array<string,int> mis. ['DRAFT'=>3,'DIAJUKAN'=>1,...]
     */
    public function rekapVerifikasi($tahun, $id_upk = null)
    {
        $this->db->select('p.status_verifikasi, COUNT(*) AS jml', false);
        $this->db->from('mri_perlakuan p');
        $this->db->join('mri_register r', 'r.id_register = p.id_register', 'left');
        if ($tahun) {
            $this->db->where('r.tahun', (int) $tahun);
            $this->db->where('r.diproses', 1);
        }
        if ($id_upk) {
            $this->db->where('r.id_upk', (int) $id_upk);
        }
        $this->db->group_by('p.status_verifikasi');

        $out = array_fill_keys(self::STATUS_VERIFIKASI, 0);
        foreach ($this->db->get()->result() as $row) {
            $out[$row->status_verifikasi] = (int) $row->jml;
        }
        return $out;
    }

    // ---------------- mri_monitoring ----------------

    public function getMonitorById($id)
    {
        return $this->db->get_where('mri_monitoring', ['id_monitoring' => $id])->row();
    }

    public function getMonitorByRegister($id_register, $limit = null)
    {
        $this->db->where('id_register', $id_register);
        $this->db->order_by('id_monitoring', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get('mri_monitoring')->result();
    }

    public function getMonitorTerakhir($id_register)
    {
        $this->db->where('id_register', $id_register);
        $this->db->order_by('id_monitoring', 'DESC');
        return $this->db->get('mri_monitoring')->row();
    }

    public function simpanMonitor($d, $id = null)
    {
        $row = [
            'id_register'         => $d['id_register'],
            'tahun'               => isset($d['tahun']) ? (int) $d['tahun'] : (int) date('Y'),
            'triwulan'            => isset($d['triwulan']) ? (int) $d['triwulan'] : 1,
            'status_tindakan'     => isset($d['status_tindakan']) ? $d['status_tindakan'] : null,
            'hasil_monitoring'    => isset($d['hasil_monitoring']) ? $d['hasil_monitoring'] : null,
            'kontrol_masih_efektif' => isset($d['kontrol_masih_efektif']) && in_array($d['kontrol_masih_efektif'], ['YA', 'TIDAK', 'SEBAGIAN'], true)
                ? $d['kontrol_masih_efektif'] : 'YA',
            'nilai_lama'          => isset($d['nilai_lama']) && $d['nilai_lama'] !== '' ? (int) $d['nilai_lama'] : null,
            'nilai_baru'          => isset($d['nilai_baru']) && $d['nilai_baru'] !== '' ? (int) $d['nilai_baru'] : null,
            'perubahan'           => isset($d['perubahan']) && in_array($d['perubahan'], ['Naik', 'Turun', 'Tetap'], true)
                ? $d['perubahan'] : null,
            'sebab_perubahan'     => isset($d['sebab_perubahan']) ? $d['sebab_perubahan'] : null,
            'perlu_reassess'      => !empty($d['perlu_reassess']) ? 1 : 0,
            'tanggal_review'      => !empty($d['tanggal_review']) ? $d['tanggal_review'] : date('Y-m-d'),
            'review_oleh'         => $this->user(),
            'file_document'       => isset($d['file_document']) && $d['file_document'] !== '' ? $d['file_document'] : null,
            'modified_at'         => date('Y-m-d H:i:s'),
            'modified_by'         => $this->user(),
        ];

        if ($id) {
            $this->db->where('id_monitoring', $id);
            return $this->db->update('mri_monitoring', $row);
        }
        $row['created_at'] = date('Y-m-d H:i:s');
        $row['created_by'] = $this->user();
        return $this->db->insert('mri_monitoring', $row);
    }

    public function deleteMonitor($id)
    {
        $this->db->where('id_monitoring', $id);
        return $this->db->delete('mri_monitoring');
    }
}

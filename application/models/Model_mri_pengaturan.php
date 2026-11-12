<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Pengaturan modul manrisk:
 *  - mri_setting    : setting key/value, termasuk tahun aktif
 *  - mri_kunci      : kunci transaksi (global tahun 0 atau khusus per tahun)
 *  - mri_appetite   : risk appetite / tolerance / capacity per kategori per tahun
 *
 * Status kunci: 0 = terbuka (bisa edit), 1 = terkunci (read-only).
 * Nilai default 0 mengikuti konvensi legacy.
 */
class Model_mri_pengaturan extends CI_Model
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

    private function adaSetting()
    {
        return $this->db->table_exists('mri_setting');
    }

    // ---------------- mri_setting ----------------

    /** Ambil satu nilai setting; null bila belum ada. */
    public function getSetting($kunci)
    {
        if (!$this->adaSetting()) {
            return null;
        }
        $row = $this->db->get_where('mri_setting', ['kunci' => $kunci])->row();
        return $row ? $row->nilai : null;
    }

    /** Simpan (upsert) satu nilai setting. */
    public function setSetting($kunci, $nilai, $keterangan = null)
    {
        if (!$this->adaSetting()) {
            return false;
        }
        $data = [
            'nilai'      => (string) $nilai,
            'updated_at' => date('Y-m-d H:i:s'),
            'updated_by' => $this->user(),
        ];
        if ($keterangan !== null) {
            $data['keterangan'] = $keterangan;
        }
        $ada = $this->db->get_where('mri_setting', ['kunci' => $kunci])->row();
        if ($ada) {
            $this->db->where('kunci', $kunci);
            return $this->db->update('mri_setting', $data);
        }
        $data['kunci'] = $kunci;
        return $this->db->insert('mri_setting', $data);
    }

    /** Tahun siklus yang aktif; 0 bila belum diatur. */
    public function getTahunAktif()
    {
        return (int) $this->getSetting('tahun_aktif');
    }

    public function setTahunAktif($tahun)
    {
        $tahun = (int) $tahun;
        if ($tahun < 2027) {
            return false;
        }
        return $this->setSetting(
            'tahun_aktif',
            $tahun,
            'Tahun siklus manajemen risiko yang sedang aktif'
        );
    }

    // ---------------- mri_kunci ----------------

    /**
     * Daftar kunci efektif. Baris global (tahun 0) menjadi dasar; baris
     * khusus tahun terpilih (bila ada) menimpa status & jejak auditnya.
     *
     * @param int|null $tahun null = tampilkan baris global saja
     * @return array
     */
    public function getKunci($tahun = null)
    {
        if (!$this->db->field_exists('tahun', 'mri_kunci')) {
            $this->db->order_by('id_kunci', 'ASC');
            return $this->db->get('mri_kunci')->result();
        }

        $this->db->order_by('id_kunci', 'ASC');
        $dasar = $this->db->get_where('mri_kunci', ['tahun' => 0])->result();

        $tahun = (int) $tahun;
        if ($tahun <= 0) {
            return $dasar;
        }

        $khusus = [];
        foreach ($this->db->get_where('mri_kunci', ['tahun' => $tahun])->result() as $r) {
            $khusus[$r->kode_kunci] = $r;
        }

        foreach ($dasar as $k) {
            $k->tahun = $tahun;
            if (isset($khusus[$k->kode_kunci])) {
                $o = $khusus[$k->kode_kunci];
                $k->id_kunci      = $o->id_kunci;
                $k->status_kunci  = $o->status_kunci;
                $k->locked_at     = $o->locked_at;
                $k->locked_by     = $o->locked_by;
                $k->unlocked_at   = $o->unlocked_at;
                $k->unlocked_by   = $o->unlocked_by;
                $k->updated_at    = $o->updated_at;
                $k->khusus_tahun  = 1;
            } else {
                $k->khusus_tahun  = 0;
            }
        }
        return $dasar;
    }

    /**
     * Cari kunci efektif untuk satu kode. Bila ada baris khusus tahun,
     * baris itu yang dipakai; jika tidak, jatuh ke baris global.
     */
    public function getKunciByKode($kode, $tahun = null)
    {
        if ($this->db->field_exists('tahun', 'mri_kunci')) {
            $tahun = (int) $tahun;
            if ($tahun > 0) {
                $row = $this->db->get_where('mri_kunci', [
                    'kode_kunci' => $kode,
                    'tahun'      => $tahun,
                ])->row();
                if ($row) {
                    return $row;
                }
            }
            return $this->db->get_where('mri_kunci', [
                'kode_kunci' => $kode,
                'tahun'      => 0,
            ])->row();
        }
        return $this->db->get_where('mri_kunci', ['kode_kunci' => $kode])->row();
    }

    /**
     * Apakah transaksi terkait kode kunci ini masih boleh diubah?
     * @param  string   $kode
     * @param  int|null $tahun null = pakai tahun aktif dari setting
     * @return bool true = boleh edit
     */
    public function bolehUbah($kode, $tahun = null)
    {
        if ($tahun === null) {
            // Ikuti tahun yang sedang dibuka (?tahun= / POST tahun), lalu tahun aktif.
            $t = (int) $this->input->get('tahun');
            if ($t <= 0) {
                $t = (int) $this->input->post('tahun');
            }
            $tahun = $t > 0 ? $t : $this->getTahunAktif();
        }
        $k = $this->getKunciByKode($kode, $tahun);
        if (!$k) {
            return true; // belum ada kunci = terbuka
        }
        return ((int) $k->status_kunci) === 0;
    }

    /**
     * Ubah status kunci. Bila $tahun diisi, perubahan disimpan pada baris
     * khusus tahun tersebut (membuat baris baru bila perlu) sehingga tahun
     * lain tidak ikut terkunci.
     */
    public function setKunci($kode, $kunci, $tahun = null)
    {
        $kunci = (int) $kunci;
        $now = date('Y-m-d H:i:s');
        $data = ['status_kunci' => $kunci, 'updated_at' => $now];
        if ($kunci === 1) {
            $data['locked_at'] = $now;
            $data['locked_by'] = $this->user();
            $data['unlocked_at'] = null;
            $data['unlocked_by'] = null;
        } else {
            $data['unlocked_at'] = $now;
            $data['unlocked_by'] = $this->user();
        }

        $tahun = $tahun === null ? 0 : (int) $tahun;

        if (!$this->db->field_exists('tahun', 'mri_kunci')) {
            $this->db->where('kode_kunci', $kode);
            return $this->db->update('mri_kunci', $data);
        }

        $ada = $this->db->get_where('mri_kunci', [
            'kode_kunci' => $kode,
            'tahun'      => $tahun,
        ])->row();

        if ($ada) {
            $this->db->where('id_kunci', $ada->id_kunci);
            return $this->db->update('mri_kunci', $data);
        }

        // Buat baris khusus tahun, salin nama dari baris global.
        $global = $this->db->get_where('mri_kunci', [
            'kode_kunci' => $kode,
            'tahun'      => 0,
        ])->row();
        $data['kode_kunci'] = $kode;
        $data['tahun']      = $tahun;
        $data['nama_kunci'] = $global ? $global->nama_kunci : $kode;
        return $this->db->insert('mri_kunci', $data);
    }

    // ---------------- mri_appetite ----------------

    public function getAppetite($tahun)
    {
        $this->db->select('a.*, k.kode_kat, k.nama_kat');
        $this->db->from('mri_appetite a');
        $this->db->join('mri_kategori_risiko k', 'k.id_kategori = a.id_kategori', 'left');
        $this->db->where('a.tahun', $tahun);
        $this->db->order_by('k.urut', 'ASC');
        return $this->db->get()->result();
    }

    public function getAppetiteById($id)
    {
        return $this->db->get_where('mri_appetite', ['id_appetite' => $id])->row();
    }

    public function simpanAppetite($id, $data)
    {
        $data['modified_at'] = date('Y-m-d H:i:s');
        $data['modified_by'] = $this->user();
        if ($id) {
            $this->db->where('id_appetite', $id);
            return $this->db->update('mri_appetite', $data);
        }
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['created_by'] = $this->user();
        return $this->db->insert('mri_appetite', $data);
    }

    /**
     * Daftar tahun yang sudah punya data appetite (untup dropdown filter).
     */
    public function getTahunAppetite()
    {
        $this->db->select('tahun');
        $this->db->distinct();
        $this->db->from('mri_appetite');
        $this->db->order_by('tahun', 'DESC');
        return $this->db->get()->result();
    }
}

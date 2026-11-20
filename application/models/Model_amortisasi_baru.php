<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Amortisasi aset tak berwujud.
 *
 * Rumusnya sama dengan penyusutan garis lurus pada SK: tarif tahunan
 * dibulatkan ke bawah, berhenti pada umur, dan menyisakan Rp1 agar
 * nilai buku tidak pernah nol.
 *
 * Seluruh baris dihitung ulang setiap kali dibuka; tabel
 * asset_baru_amortisasi_tahun hanya menyimpan rekaman saat tutup buku.
 */
class Model_amortisasi_baru extends CI_Model
{
    public function semua($filter = array())
    {
        $this->db->from('asset_baru_amortisasi');

        if (!empty($filter['cari'])) {
            $cari = trim($filter['cari']);
            $this->db->group_start()
                ->like('nama_amortisasi', $cari)
                ->or_like('upk', $cari)
                ->group_end();
        }
        if (!empty($filter['upk'])) {
            $this->db->where('upk', $filter['upk']);
        }
        if (isset($filter['status']) && $filter['status'] !== '') {
            $this->db->where('status', (int) $filter['status']);
        }

        $this->db->order_by('tanggal', 'ASC');
        $this->db->order_by('id_amortisasi', 'ASC');

        return $this->db->get()->result();
    }

    public function get($id)
    {
        return $this->db->get_where('asset_baru_amortisasi', array('id_amortisasi' => (int) $id))->row();
    }

    public function jumlah()
    {
        return (int) $this->db->count_all_results('asset_baru_amortisasi');
    }

    /**
     * Pilihan UPK: gabungan UPK resmi dan UPK yang sudah dipakai data lama.
     */
    public function daftar_upk()
    {
        $hasil = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_upk')->result() as $u) {
            $hasil[] = $u->nama_upk;
        }

        foreach ($this->db->distinct()->select('upk')->order_by('upk', 'ASC')->get('asset_baru_amortisasi')->result() as $u) {
            if ($u->upk !== null && $u->upk !== '' && !in_array($u->upk, $hasil, true)) {
                $hasil[] = $u->upk;
            }
        }

        return $hasil;
    }

    /* ------------------------------------------------------------------
     * Simpan & hapus
     * ---------------------------------------------------------------- */

    public function simpan($data, $id = null)
    {
        $pengguna = $this->nama_pengguna();

        if ($id === null || $id === '' || (int) $id <= 0) {
            $data['input_amortisasi'] = $pengguna;
            $data['tanggal_input'] = date('Y-m-d H:i:s');
            $data['status_update'] = 0;

            $this->db->insert('asset_baru_amortisasi', $data);

            return (int) $this->db->insert_id();
        }

        $data['status_update'] = 1;
        $this->db->where('id_amortisasi', (int) $id)->update('asset_baru_amortisasi', $data);

        return (int) $id;
    }

    public function hapus($id)
    {
        $this->db->where('id_amortisasi', (int) $id)->delete('asset_baru_amortisasi');
        $this->db->where('id_amortisasi', (int) $id)->delete('asset_baru_amortisasi_tahun');

        return $this->db->affected_rows() > 0;
    }

    /* ------------------------------------------------------------------
     * Perhitungan
     * ---------------------------------------------------------------- */

    /**
     * @return array ['rows' => objek[], 'total' => angka]
     */
    public function hitung($tahun)
    {
        $tahun = (int) $tahun;
        $rows = array();

        foreach ($this->semua() as $a) {
            $rows[] = $this->hitung_satu($a, $tahun);
        }

        return array(
            'rows'  => $rows,
            'total' => $this->total($rows),
        );
    }

    /**
     * Satu baris amortisasi untuk satu tahun.
     */
    public function hitung_satu($a, $tahun)
    {
        $tahun = (int) $tahun;
        $hp = (float) $a->rupiah;
        $umur = (int) $a->umur;
        $persen = (float) $a->persen_susut;
        $thn_perolehan = $a->tanggal ? (int) substr($a->tanggal, 0, 4) : 0;

        $w = $thn_perolehan ? $tahun - $thn_perolehan : 0;
        $maks = max(0.0, $hp - 1);
        $tarif_tahunan = ($umur > 0 && $persen > 0)
            ? (int) floor($hp * $persen / 100 + 1e-9)
            : 0;

        $akm_awal = 0.0;
        $amortisasi = 0.0;
        $status = ((int) $a->status === 1) ? 'Aktif' : 'Dilepas';

        for ($y = 1; $y <= max(0, $w); $y++) {
            if ($hp <= 0 || $umur <= 0) {
                $n = 0.0;
            } elseif ($y > $umur) {
                $n = 0.0;
            } elseif ($y == $umur) {
                $n = max(0.0, $maks - $akm_awal);
            } else {
                $n = min((float) $tarif_tahunan, max(0.0, $maks - $akm_awal));
            }

            if ($y == $w) {
                $amortisasi = $n;
            } else {
                $akm_awal += $n;
            }
        }

        // Aset yang sudah dilepas: beban berhenti, nilai buku menjadi nol.
        $tahun_lepas = null;
        if ((int) $a->status !== 1) {
            $acuan = $a->tanggal_persediaan ? $a->tanggal_persediaan : $a->tanggal;
            $tahun_lepas = $acuan ? (int) substr($acuan, 0, 4) : $thn_perolehan;
        }
        if ($tahun_lepas !== null && $tahun >= $tahun_lepas) {
            $amortisasi = 0.0;
            $akm_awal = $maks;
        }

        $akm_akhir = min($hp, $akm_awal + $amortisasi);
        $nilai_buku = $hp - $akm_akhir;

        return (object) array(
            'id_amortisasi'    => (int) $a->id_amortisasi,
            'upk'              => $a->upk,
            'nama_amortisasi'  => $a->nama_amortisasi,
            'tanggal'          => $a->tanggal,
            'tanggal_persediaan' => $a->tanggal_persediaan,
            'umur'             => $umur,
            'persen_susut'     => $persen,
            'status'           => (int) $a->status,
            'status_label'     => $status,
            'tahun'            => $tahun,
            'tahun_ke'         => $w,
            'rupiah'           => $hp,
            'hp_awal'          => $hp,
            'penambahan'       => 0.0,
            'pengurangan'      => 0.0,
            'hp_akhir'         => $hp,
            'akm_awal'         => $akm_awal,
            'nilai_buku_lalu'  => $hp - $akm_awal,
            'amortisasi'       => $amortisasi,
            'akm_akhir'        => $akm_akhir,
            'nilai_buku'       => $nilai_buku,
        );
    }

    public function total($rows)
    {
        $t = array(
            'n' => 0, 'rupiah' => 0, 'akm_awal' => 0, 'nilai_buku_lalu' => 0,
            'amortisasi' => 0, 'akm_akhir' => 0, 'nilai_buku' => 0,
        );

        foreach ($rows as $r) {
            $t['n']++;
            $t['rupiah'] += $r->rupiah;
            $t['akm_awal'] += $r->akm_awal;
            $t['nilai_buku_lalu'] += $r->nilai_buku_lalu;
            $t['amortisasi'] += $r->amortisasi;
            $t['akm_akhir'] += $r->akm_akhir;
            $t['nilai_buku'] += $r->nilai_buku;
        }

        return $t;
    }

    /**
     * Rekaman amortisasi satu tahun (dipanggil saat tutup buku).
     */
    public function simpan_tahun($tahun)
    {
        $tahun = (int) $tahun;
        $hitung = $this->hitung($tahun);
        $waktu = date('Y-m-d H:i:s');

        $this->db->where('tahun', $tahun)->delete('asset_baru_amortisasi_tahun');

        $data = array();
        foreach ($hitung['rows'] as $r) {
            $data[] = array(
                'id_amortisasi' => $r->id_amortisasi,
                'tahun'         => $tahun,
                'hp_awal'       => $r->hp_awal,
                'penambahan'    => $r->penambahan,
                'pengurangan'   => $r->pengurangan,
                'hp_akhir'      => $r->hp_akhir,
                'akm_awal'      => $r->akm_awal,
                'amortisasi'    => $r->amortisasi,
                'akm_akhir'     => $r->akm_akhir,
                'nilai_buku'    => $r->nilai_buku,
                'sumber_data'   => 'TUTUP',
                'created_at'    => $waktu,
            );
        }

        if (!empty($data)) {
            $this->db->insert_batch('asset_baru_amortisasi_tahun', $data, 200);
        }

        return count($data);
    }

    private function nama_pengguna()
    {
        $nama = $this->session->userdata('nama_lengkap');
        if (!$nama) {
            $nama = $this->session->userdata('nama_pengguna');
        }

        return $nama ? $nama : 'sistem';
    }
}

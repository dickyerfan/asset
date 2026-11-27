<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Data induk aset tetap.
 *
 * Tabel asset_baru_master adalah sumber kebenaran untuk seluruh laporan.
 * Buku besar (asset_baru_tahun) hanya menyimpan angka; nama, golongan,
 * dan UPK selalu diambil dari sini.
 *
 * Setiap perubahan yang menyentuh angka perhitungan (harga, tanggal, umur,
 * tarif, metode, tanggal hapus) akan menghapus baris buku besar aset itu
 * mulai tahun berjalan, supaya laporan menghitung ulang dengan data baru.
 * Baris impor tahun berjalan ikut dihapus hanya untuk aset yang berubah;
 * aset lain tetap memakai angka Excel apa adanya.
 */
class Model_asset_baru extends CI_Model
{
    /** Kolom yang memengaruhi hasil perhitungan. */
    private $kolom_hitung = array(
        'harga_perolehan', 'tanggal', 'umur', 'tarif', 'metode', 'tanggal_hapus',
    );

    public function __construct()
    {
        parent::__construct();
        $this->load->library('penyusutan_engine');
    }

    /* ------------------------------------------------------------------
     * Daftar & pencarian
     * ---------------------------------------------------------------- */

    /**
     * @param array $filter cari, golongan, upk, metode, status, asal
     */
    public function semua($filter = array())
    {
        $this->db->from('asset_baru_master');

        if (!empty($filter['cari'])) {
            $cari = trim($filter['cari']);
            $this->db->group_start()
                ->like('kode_asset', $cari)
                ->or_like('nama_asset', $cari)
                ->or_like('kelompok', $cari)
                ->group_end();
        }
        foreach (array('golongan', 'kelompok', 'upk', 'metode', 'status', 'asal') as $kolom) {
            if (!empty($filter[$kolom])) {
                $this->db->where($kolom, $filter[$kolom]);
            }
        }
        if (!empty($filter['tahun'])) {
            $this->db->where('YEAR(tanggal)', (int) $filter['tahun']);
        }

        // Urut menurut angka kode, bukan teks, supaya AST-10000 tetap
        // berada setelah AST-9999 ketika jumlah aset melewati 9.999.
        $this->db->order_by('CAST(SUBSTRING(kode_asset, 5) AS UNSIGNED)', 'ASC', false);

        return $this->db->get()->result();
    }

    public function get($id)
    {
        return $this->db->get_where('asset_baru_master', array('id_asset' => (int) $id))->row();
    }

    public function get_by_kode($kode)
    {
        return $this->db->get_where('asset_baru_master', array('kode_asset' => $kode))->row();
    }

    public function jumlah()
    {
        return (int) $this->db->count_all_results('asset_baru_master');
    }

    /* ------------------------------------------------------------------
     * Pilihan dropdown
     * ---------------------------------------------------------------- */

    public function daftar_golongan()
    {
        return $this->db
            ->order_by('urutan', 'ASC')
            ->get('asset_baru_golongan')
            ->result();
    }

    public function daftar_upk()
    {
        return $this->db
            ->order_by('urutan', 'ASC')
            ->get('asset_baru_upk')
            ->result();
    }

    public function daftar_kelompok($golongan = null)
    {
        $this->db->distinct()->select('kelompok')->from('asset_baru_master');
        if ($golongan !== null && $golongan !== '') {
            $this->db->where('golongan', $golongan);
        }
        $this->db->where('kelompok IS NOT NULL', null, false);
        $this->db->where('kelompok <>', '');
        $this->db->order_by('kelompok', 'ASC');

        $hasil = array();
        foreach ($this->db->get()->result() as $r) {
            $hasil[] = $r->kelompok;
        }

        if ($golongan !== null && $golongan !== '') {
            $hasil = $this->_urutkan_kelompok($golongan, $hasil);
        }

        return $hasil;
    }

    /**
     * Peta golongan => daftar kelompok yang sudah dipakai aset.
     *
     * Dipakai form Tambah/Sunting Aset agar pilihan kelompok mengikuti
     * golongan yang sedang dipilih.
     */
    public function peta_kelompok()
    {
        $this->db->select('golongan, kelompok')
            ->from('asset_baru_master')
            ->where('kelompok IS NOT NULL', null, false)
            ->where('kelompok <>', '')
            ->group_by(array('golongan', 'kelompok'))
            ->order_by('golongan', 'ASC')
            ->order_by('kelompok', 'ASC');

        $hasil = array();
        foreach ($this->db->get()->result() as $r) {
            $hasil[$r->golongan][] = $r->kelompok;
        }

        foreach (array_keys($hasil) as $gol) {
            $hasil[$gol] = $this->_urutkan_kelompok($gol, $hasil[$gol]);
        }

        return $hasil;
    }

    /**
     * Urutkan daftar kelompok sesuai tabel asset_baru_kelompok.
     * Bila tabel/kelompok belum terdaftar, dipakai urutan abjad di akhir.
     */
    private function _urutkan_kelompok($golongan, $daftar)
    {
        $peta = array();

        if ($this->db->table_exists('asset_baru_kelompok')) {
            foreach ($this->db->get_where('asset_baru_kelompok', array('golongan' => $golongan))->result() as $k) {
                $peta[trim((string) $k->nama_kelompok)] = (int) $k->urutan;
            }
        }

        usort($daftar, function ($a, $b) use ($peta) {
            $ua = isset($peta[$a]) ? $peta[$a] : 9999;
            $ub = isset($peta[$b]) ? $peta[$b] : 9999;

            if ($ua !== $ub) {
                return $ua <=> $ub;
            }

            return strnatcasecmp($a, $b);
        });

        return $daftar;
    }

    public function daftar_metode()
    {
        return array(
            'GL'    => 'Garis Lurus (GL)',
            'SM'    => 'Saldo Menurun (SM)',
            'TIDAK' => 'Tidak disusutkan',
        );
    }

    /* ------------------------------------------------------------------
     * Nomor aset
     * ---------------------------------------------------------------- */

    /**
     * Nomor berikutnya, mis. AST-2996.
     */
    public function kode_baru()
    {
        $row = $this->db
            ->select('MAX(CAST(SUBSTRING(kode_asset, 5) AS UNSIGNED)) AS nomor', false)
            ->get('asset_baru_master')
            ->row();

        $nomor = $row && $row->nomor !== null ? (int) $row->nomor : 0;

        do {
            $nomor++;
            $kode = 'AST-' . str_pad($nomor, 4, '0', STR_PAD_LEFT);
        } while ($this->get_by_kode($kode));

        return $kode;
    }

    /* ------------------------------------------------------------------
     * Simpan & hapus
     * ---------------------------------------------------------------- */

    /**
     * @param array    $data kolom yang sudah bersih
     * @param int|null $id   null berarti data baru
     * @return int id_asset
     */
    public function simpan($data, $id = null)
    {
        $pengguna = $this->nama_pengguna();
        $waktu = date('Y-m-d H:i:s');

        if ($id === null || $id === '' || (int) $id <= 0) {
            $data['created_at'] = $waktu;
            $data['created_by'] = $pengguna;
            $data['asal'] = 'INPUT';
            $data['sumber'] = 'INPUT';

            if (empty($data['kode_asset'])) {
                $data['kode_asset'] = $this->kode_baru();
            }

            $this->db->insert('asset_baru_master', $data);
            $id = (int) $this->db->insert_id();

            // Jurnal tahun berjalan perlu disusun ulang.
            $this->bersihkan_jurnal();
        } else {
            $id = (int) $id;
            $lama = $this->get($id);

            $data['modified_at'] = $waktu;
            $data['modified_by'] = $pengguna;

            $this->db->where('id_asset', $id)->update('asset_baru_master', $data);

            if ($lama && $this->berubah_hitung($lama, $data)) {
                $this->bersihkan_buku_besar($id);
            }

            // Susunan jurnal ikut berubah bila nama/golongan/UPK berganti.
            $this->bersihkan_jurnal();
        }

        $this->penyusutan_engine->bersihkan_cache();

        return $id;
    }

    /**
     * Menghapus aset beserta seluruh baris buku besarnya.
     * Hanya boleh untuk aset yang belum masuk tahun tutup buku.
     *
     * @return bool
     */
    public function hapus($id)
    {
        $id = (int) $id;
        $lama = $this->get($id);
        if (!$lama) {
            return false;
        }

        $this->db->trans_start();
        $this->db->where('id_asset', $id)->delete('asset_baru_tahun');
        $this->db->where('id_asset', $id)->delete('asset_baru_master');
        $this->db->trans_complete();

        $this->bersihkan_jurnal();
        $this->penyusutan_engine->bersihkan_cache();

        return $this->db->trans_status();
    }

    /**
     * Apakah perubahan data menyentuh angka perhitungan?
     */
    private function berubah_hitung($lama, $baru)
    {
        foreach ($this->kolom_hitung as $kolom) {
            if (!array_key_exists($kolom, $baru)) {
                continue;
            }

            $kiri = $this->rapikan($lama->$kolom);
            $kanan = $this->rapikan($baru[$kolom]);

            if ($kiri !== $kanan) {
                return true;
            }
        }

        return false;
    }

    private function rapikan($nilai)
    {
        if ($nilai === null) {
            return '';
        }
        if (is_numeric($nilai)) {
            return rtrim(rtrim(number_format((float) $nilai, 4, '.', ''), '0'), '.');
        }

        return trim((string) $nilai);
    }

    /**
     * Menghapus baris buku besar satu aset mulai tahun berjalan.
     * Tahun-tahun yang sudah ditutup sebelum tahun berjalan tidak diusik.
     */
    private function bersihkan_buku_besar($id)
    {
        $mulai = $this->tahun_berjalan();
        if ($mulai <= 0) {
            return;
        }

        $this->db
            ->where('id_asset', (int) $id)
            ->where('tahun >=', $mulai)
            ->delete('asset_baru_tahun');
    }

    /**
     * Membuang rekaman jurnal sejak tahun berjalan; jurnal dihitung ulang
     * dari buku besar saat halaman dibuka.
     */
    private function bersihkan_jurnal()
    {
        $mulai = $this->tahun_berjalan();
        if ($mulai <= 0) {
            return;
        }

        $this->db->where('tahun >=', $mulai)->delete('asset_baru_jurnal');
        $this->db->where('tahun >=', $mulai)->delete('asset_baru_amortisasi_tahun');
    }

    private function tahun_berjalan()
    {
        $row = $this->db
            ->where('status', 'BUKA')
            ->order_by('tahun', 'ASC')
            ->limit(1)
            ->get('asset_baru_tahun_buku')
            ->row();

        if ($row) {
            return (int) $row->tahun;
        }

        $par = $this->db
            ->get_where('asset_baru_parameter', array('nama_parameter' => 'Tahun'))
            ->row();

        return $par ? (int) $par->nilai : (int) date('Y');
    }

    private function nama_pengguna()
    {
        $nama = $this->session->userdata('nama_lengkap');
        if (!$nama) {
            $nama = $this->session->userdata('nama_pengguna');
        }

        return $nama ? $nama : 'sistem';
    }

    /* ------------------------------------------------------------------
     * Ringkasan untuk halaman daftar
     * ---------------------------------------------------------------- */

    public function ringkasan()
    {
        $row = $this->db
            ->select('COUNT(*) AS jumlah, SUM(harga_perolehan) AS hp', false)
            ->get('asset_baru_master')
            ->row();

        return array(
            'jumlah' => $row ? (int) $row->jumlah : 0,
            'hp'     => $row ? (float) $row->hp : 0.0,
        );
    }

    public function per_golongan()
    {
        return $this->db
            ->select('golongan, COUNT(*) AS jumlah, SUM(harga_perolehan) AS hp', false)
            ->group_by('golongan')
            ->order_by('golongan', 'ASC')
            ->get('asset_baru_master')
            ->result();
    }
}

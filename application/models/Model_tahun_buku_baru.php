<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Status tutup buku per tahun.
 *
 * Aturannya sederhana:
 *   - hanya satu tahun yang berstatus BUKA pada satu waktu;
 *   - tahun ditutup berurutan, tidak boleh melompat;
 *   - pembatalan hanya untuk tahun tertutup terakhir;
 *   - baris hasil impor (2026) tidak dihapus saat pembatalan.
 */
class Model_tahun_buku_baru extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('penyusutan_engine');
    }

    public function semua()
    {
        return $this->db->order_by('tahun', 'ASC')->get('asset_baru_tahun_buku')->result();
    }

    public function status($tahun)
    {
        return $this->db->get_where('asset_baru_tahun_buku', array('tahun' => (int) $tahun))->row();
    }

    public function tahun_buka()
    {
        return $this->db
            ->where('status', 'BUKA')
            ->order_by('tahun', 'ASC')
            ->limit(1)
            ->get('asset_baru_tahun_buku')
            ->row();
    }

    public function tahun_buka_angka()
    {
        $row = $this->tahun_buka();

        return $row ? (int) $row->tahun : 0;
    }

    public function boleh_ubah($tahun)
    {
        $row = $this->status($tahun);

        return $row && $row->status === 'BUKA';
    }

    public function tahun_tutup_terakhir()
    {
        $row = $this->db
            ->where('status', 'TUTUP')
            ->order_by('tahun', 'DESC')
            ->limit(1)
            ->get('asset_baru_tahun_buku')
            ->row();

        return $row ? (int) $row->tahun : 0;
    }

    /**
     * Membuka tahun. Tidak menghapus data apa pun.
     */
    public function buka($tahun, $pengguna)
    {
        $tahun = (int) $tahun;
        if ($tahun <= 0) {
            return;
        }

        $row = $this->status($tahun);
        if ($row) {
            if ($row->status !== 'BUKA') {
                $this->db->where('tahun', $tahun)->update('asset_baru_tahun_buku', array(
                    'status'      => 'BUKA',
                    'dibuka_oleh' => $pengguna,
                    'dibuka_pada' => date('Y-m-d H:i:s'),
                    'ditutup_oleh' => null,
                    'ditutup_pada' => null,
                ));
            }

            return;
        }

        $this->db->insert('asset_baru_tahun_buku', array(
            'tahun'       => $tahun,
            'status'      => 'BUKA',
            'dibuka_oleh' => $pengguna,
            'dibuka_pada' => date('Y-m-d H:i:s'),
        ));
    }

    /**
     * Menutup tahun berjalan.
     *
     * @return array [berhasil, pesan]
     */
    public function tutup($tahun, $pengguna)
    {
        $tahun = (int) $tahun;
        $buku = $this->status($tahun);

        if (!$buku) {
            return array(false, 'Tahun ' . $tahun . ' belum dibuka.');
        }
        if ($buku->status !== 'BUKA') {
            return array(false, 'Tahun ' . $tahun . ' sudah ditutup.');
        }

        $terbuka = $this->tahun_buka_angka();
        if ($terbuka !== $tahun) {
            return array(false, 'Tahun yang boleh ditutup adalah ' . $terbuka . ', bukan ' . $tahun . '.');
        }

        // Tahun yang punya baris impor dipertahankan apa adanya.
        $impor = $this->db
            ->where('tahun', $tahun)
            ->where('sumber_data', 'IMPOR')
            ->count_all_results('asset_baru_tahun');

        if ($impor > 0) {
            $jumlah = $this->penyusutan_engine->simpan_tambahan($tahun, 'IMPOR', $pengguna);
        } else {
            $jumlah = $this->penyusutan_engine->simpan($tahun, 'TUTUP', $pengguna);
        }

        $tersedia = $this->db->where('tahun', $tahun)->count_all_results('asset_baru_tahun');
        if ($tersedia <= 0) {
            return array(false, 'Tidak ada data yang bisa ditutup pada tahun ' . $tahun . '.');
        }

        $this->db->where('tahun', $tahun)->update('asset_baru_tahun_buku', array(
            'status'       => 'TUTUP',
            'ditutup_oleh' => $pengguna,
            'ditutup_pada' => date('Y-m-d H:i:s'),
        ));

        $this->buka($tahun + 1, $pengguna);
        $this->set_parameter_tahun($tahun + 1);
        $this->penyusutan_engine->bersihkan_cache();

        $pesan = 'Tahun ' . $tahun . ' ditutup. ' . number_format($tersedia, 0, ',', '.') . ' baris buku besar tersimpan.';
        if ($jumlah > 0) {
            $pesan .= ' ' . number_format($jumlah, 0, ',', '.') . ' baris baru ditambahkan.';
        }

        return array(true, $pesan);
    }

    /**
     * Membatalkan tutup buku tahun terakhir.
     *
     * @return array [berhasil, pesan]
     */
    public function batal($tahun, $pengguna)
    {
        $tahun = (int) $tahun;
        $buku = $this->status($tahun);

        if (!$buku) {
            return array(false, 'Tahun ' . $tahun . ' tidak ditemukan.');
        }
        if ($buku->status !== 'TUTUP') {
            return array(false, 'Tahun ' . $tahun . ' masih terbuka.');
        }

        $terakhir = $this->tahun_tutup_terakhir();
        if ($terakhir !== $tahun) {
            return array(false, 'Hanya tahun tertutup terakhir (' . $terakhir . ') yang bisa dibatalkan.');
        }

        // Hapus hanya baris hasil hitung. Baris impor 2026 tetap disimpan.
        $this->db
            ->where('tahun', $tahun)
            ->where('sumber_data', 'TUTUP')
            ->delete('asset_baru_tahun');

        $this->db->where('tahun', $tahun)->update('asset_baru_tahun_buku', array(
            'status'       => 'BUKA',
            'dibuka_oleh'  => $pengguna,
            'dibuka_pada'  => date('Y-m-d H:i:s'),
            'ditutup_oleh' => null,
            'ditutup_pada' => null,
        ));

        // Tahun sesudahnya yang masih kosong ikut dibersihkan.
        $sesudah = $this->db
            ->where('tahun >', $tahun)
            ->where('status', 'BUKA')
            ->order_by('tahun', 'ASC')
            ->get('asset_baru_tahun_buku')
            ->result();

        foreach ($sesudah as $row) {
            $isi = $this->db->where('tahun', $row->tahun)->count_all_results('asset_baru_tahun');
            if ($isi == 0) {
                $this->db->where('tahun', $row->tahun)->delete('asset_baru_tahun_buku');
            }
        }

        $this->set_parameter_tahun($tahun);
        $this->penyusutan_engine->bersihkan_cache();

        return array(true, 'Tutup buku tahun ' . $tahun . ' dibatalkan. Tahun ' . $tahun . ' kembali terbuka.');
    }

    public function set_parameter_tahun($tahun)
    {
        $tahun = (int) $tahun;
        $row = $this->db
            ->get_where('asset_baru_parameter', array('nama_parameter' => 'Tahun'))
            ->row();

        if ($row) {
            $this->db
                ->where('nama_parameter', 'Tahun')
                ->update('asset_baru_parameter', array('nilai' => (string) $tahun));
        } else {
            $this->db->insert('asset_baru_parameter', array(
                'nama_parameter' => 'Tahun',
                'nilai'          => (string) $tahun,
                'keterangan'     => 'Tahun laporan berjalan',
            ));
        }
    }

    /**
     * Log aktivitas terakhir.
     */
    public function log_terakhir($batas = 20)
    {
        return $this->db
            ->order_by('id_log', 'DESC')
            ->limit((int) $batas)
            ->get('asset_baru_log')
            ->result();
    }
}

<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Jurnal umum penyusutan.
 *
 * Susunannya mengikuti jurnal aplikasi lama: satu blok per kategori
 * (8 golongan yang disusutkan), lalu satu baris per UPK berisi
 * biaya penyusutan dan akumulasi penyusutan.
 *
 * Angka selalu dihitung ulang dari Penyusutan_engine saat halaman dibuka.
 * Penyimpanan ke asset_baru_jurnal hanya untuk merekam beban yang sudah
 * diposting (dipanggil saat tutup buku).
 */
class Model_jurnal_baru extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('penyusutan_engine');
    }

    public function perkiraan()
    {
        return $this->db
            ->order_by('urutan', 'ASC')
            ->get('asset_baru_perkiraan')
            ->result();
    }

    /**
     * Menyusun jurnal satu tahun.
     *
     * @return array daftar blok:
     *   kategori, label, baris (upk => biaya, akumulasi, n),
     *   biaya, akumulasi, jumlah_baris
     */
    public function susun($tahun)
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);
        $perkiraan = $this->perkiraan();

        $urutan_upk = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_upk')->result() as $u) {
            $urutan_upk[$u->nama_upk] = (int) $u->urutan;
        }

        $hasil = array();

        foreach ($perkiraan as $p) {
            $baris = array();
            $biaya = 0.0;
            $akumulasi = 0.0;
            $jumlah = 0;

            foreach ($rows as $r) {
                if ((string) $r->golongan !== (string) $p->golongan) {
                    continue;
                }

                $upk = $r->upk !== null && $r->upk !== '' ? $r->upk : 'Tanpa UPK';

                if (!isset($baris[$upk])) {
                    $baris[$upk] = array(
                        'upk' => $upk, 'n' => 0, 'biaya' => 0.0, 'akumulasi' => 0.0,
                    );
                }

                $baris[$upk]['n']++;
                $baris[$upk]['biaya'] += $r->penyusutan;
                $baris[$upk]['akumulasi'] += $r->akm_akhir;

                $biaya += $r->penyusutan;
                $akumulasi += $r->akm_akhir;
                $jumlah++;
            }

            if (empty($baris)) {
                continue;
            }

            uasort($baris, function ($a, $b) use ($urutan_upk) {
                $ua = isset($urutan_upk[$a['upk']]) ? $urutan_upk[$a['upk']] : 999;
                $ub = isset($urutan_upk[$b['upk']]) ? $urutan_upk[$b['upk']] : 999;

                return $ua <=> $ub;
            });

            $hasil[] = array(
                'id_perkiraan' => (int) $p->id_perkiraan,
                'kategori'     => $p->kategori,
                'label'        => $p->nama_perkiraan,
                'golongan'     => $p->golongan,
                'baris'        => $baris,
                'jumlah'       => $jumlah,
                'biaya'        => $biaya,
                'akumulasi'    => $akumulasi,
            );
        }

        return $hasil;
    }

    /**
     * Total seluruh blok.
     */
    public function total($susun)
    {
        $total = array('biaya' => 0.0, 'akumulasi' => 0.0, 'jumlah' => 0);

        foreach ($susun as $blok) {
            $total['biaya'] += $blok['biaya'];
            $total['akumulasi'] += $blok['akumulasi'];
            $total['jumlah'] += $blok['jumlah'];
        }

        return $total;
    }

    /**
     * Merekam jurnal satu tahun ke tabel (snapshot).
     *
     * @return int jumlah baris yang disimpan
     */
    public function simpan($tahun)
    {
        $tahun = (int) $tahun;
        $susun = $this->susun($tahun);

        $this->db->where('tahun', $tahun)->delete('asset_baru_jurnal');

        $data = array();
        $waktu = date('Y-m-d H:i:s');

        foreach ($susun as $blok) {
            foreach ($blok['baris'] as $b) {
                $data[] = array(
                    'tahun'                => $tahun,
                    'kategori'             => $blok['kategori'],
                    'nama_perkiraan'       => $blok['label'] . ' - ' . $b['upk'],
                    'upk'                  => $b['upk'],
                    'biaya_penyusutan'     => $b['biaya'],
                    'akumulasi_penyusutan' => $b['akumulasi'],
                    'keterangan'           => 'Penyusutan tahun ' . $tahun,
                    'created_at'           => $waktu,
                );
            }
        }

        if (!empty($data)) {
            $this->db->insert_batch('asset_baru_jurnal', $data, 200);
        }

        return count($data);
    }

    public function tersimpan($tahun)
    {
        return $this->db
            ->where('tahun', (int) $tahun)
            ->order_by('id_jurnal', 'ASC')
            ->get('asset_baru_jurnal')
            ->result();
    }
}

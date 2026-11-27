<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Laporan penyusutan per aset.
 *
 * Tidak ada rumus di sini. Semua angka berasal dari Penyusutan_engine,
 * sehingga hasil layar, PDF, dan rekap selalu sama.
 */
class Model_penyusutan_baru extends CI_Model
{
    /** UPK yang dipakai sebagai penanda unit AMDK. */
    const UPK_AMDK = 'UPK A M D K';

    /** Cache urutan kelompok per golongan. */
    private $_urutan_kelompok = null;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('asset_baru');
        $this->load->library('penyusutan_engine');
    }

    /**
     * Baris satu tahun, sudah disaring dan diurutkan.
     *
     * @param int   $tahun
     * @param array $filter cari, golongan, upk, metode, status_tahun
     * @return array id_asset => objek baris
     */
    public function daftar($tahun, $filter = array())
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);
        $cari = isset($filter['cari']) ? trim((string) $filter['cari']) : '';

        $hasil = array();
        foreach ($rows as $id => $r) {
            if ($cari !== '') {
                $teks = $r->kode_asset . ' ' . $r->nama_asset . ' ' . $r->kelompok;
                if (stripos($teks, $cari) === false) {
                    continue;
                }
            }

            if (!empty($filter['unit']) && in_array($filter['unit'], array('perumdam', 'amdk'), true)) {
                $milik_amdk = ab_upk_amdk($r->upk);
                if ($milik_amdk !== ($filter['unit'] === 'amdk')) {
                    continue;
                }
            }

            foreach (array('golongan', 'kelompok', 'upk', 'metode', 'status_tahun') as $kolom) {
                if (empty($filter[$kolom])) {
                    continue;
                }

                // Nama UPK dibandingkan lewat kunci yang diseragamkan,
                // supaya pilihan "A M D K" tetap menemukan "UPK A M D K".
                if ($kolom === 'upk') {
                    if (ab_upk_kunci($r->upk) !== ab_upk_kunci($filter[$kolom])) {
                        continue 2;
                    }
                    continue;
                }

                if ((string) $r->$kolom !== (string) $filter[$kolom]) {
                    continue 2;
                }
            }

            $hasil[$id] = $r;
        }

        return $this->urutkan($hasil);
    }

    /**
     * Urut golongan (sesuai daftar resmi), lalu UPK, lalu kode aset.
     */
    public function urutkan($rows)
    {
        $golongan = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_golongan')->result() as $g) {
            $golongan[$g->nama_golongan] = (int) $g->urutan;
        }

        $upk = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_upk')->result() as $u) {
            $upk[ab_upk_kunci($u->nama_upk)] = (int) $u->urutan;
        }

        uasort($rows, function ($a, $b) use ($golongan, $upk) {
            $ga = isset($golongan[$a->golongan]) ? $golongan[$a->golongan] : 999;
            $gb = isset($golongan[$b->golongan]) ? $golongan[$b->golongan] : 999;
            if ($ga !== $gb) {
                return $ga <=> $gb;
            }

            $ka = ab_upk_kunci($a->upk);
            $kb = ab_upk_kunci($b->upk);
            $ua = isset($upk[$ka]) ? $upk[$ka] : 999;
            $ub = isset($upk[$kb]) ? $upk[$kb] : 999;
            if ($ua !== $ub) {
                return $ua <=> $ub;
            }

            // strnatcmp membandingkan angka di dalam teks, sehingga
            // AST-10000 diurutkan setelah AST-9999 (bukan sebelumnya).
            return strnatcmp((string) $a->kode_asset, (string) $b->kode_asset);
        });

        return $rows;
    }

    public function total($tahun)
    {
        return $this->penyusutan_engine->total(
            $this->penyusutan_engine->hitung((int) $tahun)
        );
    }

    public function total_dari($rows)
    {
        return $this->penyusutan_engine->total($rows);
    }

    /**
     * Rekap per golongan, urut sesuai daftar golongan.
     */
    public function per_golongan($tahun)
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);
        $data = $this->penyusutan_engine->kelompokkan($rows, 'golongan');

        $hasil = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_golongan')->result() as $g) {
            $k = $g->nama_golongan;
            $hasil[$k] = isset($data[$k]) ? $data[$k] : array(
                'n' => 0, 'hp' => 0, 'penambahan' => 0, 'pengurangan' => 0,
                'akm_awal' => 0, 'penyusutan' => 0, 'akm_akhir' => 0, 'nilai_buku' => 0,
            );
            $hasil[$k]['urutan'] = (int) $g->urutan;
        }

        return $hasil;
    }

    public function per_upk($tahun)
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);
        $data = $this->penyusutan_engine->kelompokkan($rows, 'upk');

        // Urutan resmi dicocokkan lewat kunci yang sudah diseragamkan,
        // supaya "A M D K", "AMDK", dan "UPK A M D K" dianggap sama.
        $urutan = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_upk')->result() as $u) {
            $urutan[ab_upk_kunci($u->nama_upk)] = (int) $u->urutan;
        }

        $hasil = array();
        foreach ($data as $nama => $d) {
            $kunci = ab_upk_kunci($nama);
            $hasil[$nama] = $d;
            $hasil[$nama]['urutan'] = isset($urutan[$kunci]) ? $urutan[$kunci] : 999;
        }

        uasort($hasil, function ($a, $b) {
            return $a['urutan'] <=> $b['urutan'];
        });

        return $hasil;
    }

    /**
     * Rekap bertingkat: golongan => kelompok => total.
     *
     * Golongan mengikuti urutan tabel golongan, kelompok urut abjad.
     */
    public function per_kelompok($tahun)
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);

        $kosong = array(
            'n' => 0, 'hp' => 0, 'penambahan' => 0, 'pengurangan' => 0,
            'akm_awal' => 0, 'penyusutan' => 0, 'akm_akhir' => 0, 'nilai_buku' => 0,
        );

        $hasil = array();
        foreach ($rows as $r) {
            $gol = trim((string) $r->golongan);
            $kel = trim((string) $r->kelompok);
            if ($gol === '') {
                $gol = 'Tanpa Golongan';
            }
            if ($kel === '') {
                $kel = 'Tanpa Kelompok';
            }

            if (!isset($hasil[$gol])) {
                $hasil[$gol] = array();
            }
            if (!isset($hasil[$gol][$kel])) {
                $hasil[$gol][$kel] = $kosong;
            }

            $hasil[$gol][$kel]['n']++;
            $hasil[$gol][$kel]['hp'] += (float) $r->harga_perolehan;
            $hasil[$gol][$kel]['penambahan'] += (float) $r->penambahan;
            $hasil[$gol][$kel]['pengurangan'] += (float) $r->pengurangan;
            $hasil[$gol][$kel]['akm_awal'] += (float) $r->akm_awal;
            $hasil[$gol][$kel]['penyusutan'] += (float) $r->penyusutan;
            $hasil[$gol][$kel]['akm_akhir'] += (float) $r->akm_akhir;
            $hasil[$gol][$kel]['nilai_buku'] += (float) $r->nilai_buku;
        }

        $urutan = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_golongan')->result() as $g) {
            $urutan[] = $g->nama_golongan;
        }
        foreach (array_keys($hasil) as $gol) {
            if (!in_array($gol, $urutan, true)) {
                $urutan[] = $gol;
            }
        }

        $rapi = array();
        foreach ($urutan as $gol) {
            if (empty($hasil[$gol])) {
                continue;
            }
            $hasil[$gol] = $this->_urutkan_kelompok($gol, $hasil[$gol]);
            $rapi[$gol] = $hasil[$gol];
        }

        return $rapi;
    }

    /**
     * Rincian bertingkat untuk layar dan cetak: golongan => kelompok => UPK.
     *
     * Baris dipertahankan sesuai urutan yang sudah diberikan (golongan,
     * UPK, lalu kode aset), sehingga UPK muncul mengikuti urutan tabel UPK.
     * Kelompok mengikuti urutan tabel asset_baru_kelompok (sama dengan
     * susunan masing-masing sheet pada berkas Excel).
     *
     * @param array $rows baris hasil daftar() / penyusutan_engine
     * @return array
     */
    public function bertingkat_dari($rows)
    {
        $kumpulan = array();

        foreach ($rows as $r) {
            $gol = trim((string) $r->golongan);
            $kel = trim((string) $r->kelompok);
            $upk = trim((string) $r->upk);

            if ($gol === '') {
                $gol = 'Tanpa Golongan';
            }
            if ($kel === '') {
                $kel = 'Tanpa Kelompok';
            }
            if ($upk === '') {
                $upk = 'Tanpa UPK';
            }

            $kumpulan[$gol][$kel][$upk][] = $r;
        }

        $hasil = array();
        foreach ($kumpulan as $gol => $daftar_kelompok) {
            $daftar_kelompok = $this->_urutkan_kelompok($gol, $daftar_kelompok);

            $isi_kelompok = array();
            $semua_gol    = array();

            foreach ($daftar_kelompok as $kel => $daftar_upk) {
                $isi_upk        = array();
                $semua_kelompok = array();

                foreach ($daftar_upk as $upk => $baris) {
                    $isi_upk[] = array(
                        'nama'  => $upk,
                        'label' => $this->label_upk($upk),
                        'baris' => $baris,
                        'total' => $this->_total($baris),
                    );

                    $semua_kelompok = array_merge($semua_kelompok, $baris);
                }

                $isi_kelompok[] = array(
                    'nama'  => $kel,
                    'upk'   => $isi_upk,
                    'total' => $this->_total($semua_kelompok),
                );

                $semua_gol = array_merge($semua_gol, $semua_kelompok);
            }

            $hasil[$gol] = array(
                'kelompok' => $isi_kelompok,
                'total'    => $this->_total($semua_gol),
                'n'        => count($semua_gol),
            );
        }

        return $hasil;
    }

    /** Label UPK untuk judul kelompok (mengikuti berkas Excel). */
    public function label_upk($upk)
    {
        $upk = trim((string) $upk);

        if ($upk === 'Pusat/Bondowoso') {
            return 'Kantor Pusat';
        }
        if (ab_upk_amdk($upk)) {
            return 'AMDK';
        }

        return $upk === '' ? 'Tanpa UPK' : $upk;
    }

    /**
     * Urutan kelompok per golongan sesuai susunan sheet Excel.
     * Bila tabel belum ada / kelompok baru belum terdaftar, kelompok
     * tersebut diletakkan di akhir dan diurutkan abjad.
     *
     * @return array golongan => array(nama_kelompok => urutan)
     */
    public function urutan_kelompok()
    {
        if ($this->_urutan_kelompok !== null) {
            return $this->_urutan_kelompok;
        }

        $this->_urutan_kelompok = array();

        if ($this->db->table_exists('asset_baru_kelompok')) {
            foreach ($this->db->get('asset_baru_kelompok')->result() as $k) {
                $gol = trim((string) $k->golongan);
                $kel = trim((string) $k->nama_kelompok);
                $this->_urutan_kelompok[$gol][$kel] = (int) $k->urutan;
            }
        }

        return $this->_urutan_kelompok;
    }

    /** Urutkan satu daftar kelompok sesuai referensi urutan. */
    private function _urutkan_kelompok($golongan, $kelompok)
    {
        $semua = $this->urutan_kelompok();
        $peta  = isset($semua[$golongan]) ? $semua[$golongan] : array();

        uksort($kelompok, function ($a, $b) use ($peta) {
            $ua = isset($peta[$a]) ? $peta[$a] : 9999;
            $ub = isset($peta[$b]) ? $peta[$b] : 9999;

            if ($ua !== $ub) {
                return $ua <=> $ub;
            }

            return strnatcasecmp($a, $b);
        });

        return $kelompok;
    }

    /** Total baris + nilai buku awal tahun (hp_awal - akm_awal). */
    private function _total($rows)
    {
        $t = $this->penyusutan_engine->total($rows);

        $t['nbv_awal'] = (float) $t['hp_awal'] - (float) $t['akm_awal'];

        return $t;
    }

    /** Kelompokkan baris hasil filter (dipakai cetak per kelompok). */
    public function kelompokkan_dari($rows, $kolom)
    {
        return $this->penyusutan_engine->kelompokkan($rows, $kolom);
    }

    /**
     * Pilihan status baris tahun untuk filter.
     */
    public function pilihan_status()
    {
        return array(
            'Baru', 'Aktif', 'Tahun terakhir', 'Lewat umur',
            'Tidak disusutkan', 'Dihapus', 'Penghapusan (legacy)',
            'Data master tidak ditemukan',
        );
    }

    /**
     * Jumlah aset per status pada satu tahun.
     */
    public function status_ringkas($tahun)
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);
        $hasil = array();
        foreach ($rows as $r) {
            $k = $r->status_tahun;
            if (!isset($hasil[$k])) {
                $hasil[$k] = 0;
            }
            $hasil[$k]++;
        }
        ksort($hasil);

        return $hasil;
    }
}

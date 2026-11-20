<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Rekap nilai aset dan penyusutan.
 *
 * Hanya membungkus hasil Penyusutan_engine menjadi bentuk tabel rekap.
 */
class Model_asset_rekap_baru extends CI_Model
{
    /** UPK yang dipakai sebagai penanda unit AMDK. */
    const UPK_AMDK = 'UPK A M D K';

    public function __construct()
    {
        parent::__construct();
        $this->load->library('penyusutan_engine');
    }

    /**
     * Baris satu tahun, disaring menurut unit usaha.
     *
     * @param int    $tahun
     * @param string $unit semua | perumdam | amdk
     * @return array
     */
    public function baris($tahun, $unit = 'semua')
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);

        if ($unit === 'amdk' || $unit === 'perumdam') {
            $amdk = $unit === 'amdk';
            foreach ($rows as $id => $r) {
                $milik_amdk = (string) $r->upk === self::UPK_AMDK;
                if ($milik_amdk !== $amdk) {
                    unset($rows[$id]);
                }
            }
        }

        return $rows;
    }

    /**
     * Rekap satu tahun per kolom pengelompokan.
     *
     * @param int    $tahun
     * @param string $kolom golongan | upk | kelompok
     * @param string $unit  semua | perumdam | amdk
     * @return array kunci => [n, hp, penambahan, pengurangan, akm_awal,
     *                        penyusutan, akm_akhir, nilai_buku, urutan]
     */
    public function rekap($tahun, $kolom = 'golongan', $unit = 'semua')
    {
        $rows = $this->baris($tahun, $unit);
        $data = $this->penyusutan_engine->kelompokkan($rows, $kolom);

        $urutan = $this->urutan($kolom);
        $hasil = array();

        foreach ($urutan as $kunci => $no) {
            if (!isset($data[$kunci])) {
                continue;
            }
            $hasil[$kunci] = $data[$kunci];
            $hasil[$kunci]['urutan'] = $no;
        }

        // Kunci yang tidak ada di daftar resmi tetap ditampilkan di bawah.
        foreach ($data as $kunci => $d) {
            if (isset($hasil[$kunci])) {
                continue;
            }
            $hasil[$kunci] = $d;
            $hasil[$kunci]['urutan'] = 999;
        }

        uasort($hasil, function ($a, $b) {
            return $a['urutan'] <=> $b['urutan'];
        });

        return $hasil;
    }

    /**
     * Matriks golongan x UPK berisi penyusutan dan akumulasi akhir.
     * Dipakai untuk rekap silang.
     */
    public function matriks($tahun)
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);

        $upk = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_upk')->result() as $u) {
            $upk[$u->nama_upk] = (int) $u->urutan;
        }

        $isi = array();
        foreach ($rows as $r) {
            $g = (string) $r->golongan;
            $u = (string) $r->upk;

            if (!isset($isi[$g])) {
                $isi[$g] = array();
            }
            if (!isset($isi[$g][$u])) {
                $isi[$g][$u] = array('n' => 0, 'penyusutan' => 0, 'akm_akhir' => 0, 'nilai_buku' => 0);
            }

            $isi[$g][$u]['n']++;
            $isi[$g][$u]['penyusutan'] += $r->penyusutan;
            $isi[$g][$u]['akm_akhir'] += $r->akm_akhir;
            $isi[$g][$u]['nilai_buku'] += $r->nilai_buku;
        }

        return array(
            'upk'  => $upk,
            'isi'  => $isi,
            'rows' => $this->rekap($tahun, 'golongan'),
        );
    }

    /**
     * Rincian satu kelompok pada satu golongan.
     */
    public function per_kelompok($tahun, $golongan)
    {
        $rows = $this->penyusutan_engine->hitung((int) $tahun);

        $saring = array();
        foreach ($rows as $r) {
            if ((string) $r->golongan === (string) $golongan) {
                $saring[] = $r;
            }
        }

        $data = $this->penyusutan_engine->kelompokkan($saring, 'kelompok');
        ksort($data);

        return $data;
    }

    public function total($tahun, $unit = 'semua')
    {
        return $this->penyusutan_engine->total(
            $this->baris($tahun, $unit)
        );
    }

    /* ==================================================================
     * Laporan bentuk lembar kerja DINAMIS
     * ================================================================== */

    /**
     * REKAP DETAIL PERHITUNGAN PENYUSUTAN FISKAL.
     *
     * Susunan baris mengikuti lembar "REKAP DETAIL":
     *   judul golongan -> judul kelompok -> rincian per UPK ->
     *   sub total kelompok -> Lainnya -> Total golongan -> Total.
     *
     * @param int    $tahun
     * @param string $unit     semua | perumdam | amdk
     * @param string $golongan penyaring golongan ('' = semua)
     * @param string $upk      penyaring UPK ('' = semua)
     * @return array daftar baris siap tampil
     */
    public function laporan_detail($tahun, $unit = 'semua', $golongan = '', $upk = '')
    {
        $rows = $this->_saring($this->baris($tahun, $unit), $golongan, $upk);

        $pohon = array();
        $total_gol = array();
        $semua = $this->_nol();

        foreach ($rows as $r) {
            $g = (string) $r->golongan;
            $k = (string) $r->kelompok;
            $u = (string) $r->upk;

            if (!isset($pohon[$g])) {
                $pohon[$g] = array();
                $total_gol[$g] = $this->_nol();
            }
            if (!isset($pohon[$g][$k])) {
                $pohon[$g][$k] = array();
            }
            if (!isset($pohon[$g][$k][$u])) {
                $pohon[$g][$k][$u] = $this->_nol();
            }

            $this->_tambah($pohon[$g][$k][$u], $r);
            $this->_tambah($total_gol[$g], $r);
            $this->_tambah($semua, $r);
        }

        $hasil = array();
        $label_gol = $this->label_golongan();
        $susunan = $this->susunan_kelompok();
        $induk = $this->kelompok_induk();
        $urutan_gol = $this->urutan_golongan();
        $urutan_upk = $this->_urutan_upk();

        uksort($pohon, function ($a, $b) use ($urutan_gol) {
            $ia = isset($urutan_gol[$a]) ? $urutan_gol[$a] : 999;
            $ib = isset($urutan_gol[$b]) ? $urutan_gol[$b] : 999;

            return $ia <=> $ib;
        });

        foreach ($pohon as $g => $kelompok) {
            // Gabungkan kelompok lama (mis. "... UPK Bondowoso") ke induknya.
            $rapi = array();
            $langsung = array();
            foreach ($kelompok as $k => $isi) {
                $base = isset($induk[$k]) ? $induk[$k] : $k;
                if (!isset($rapi[$base])) {
                    $rapi[$base] = array();
                }
                foreach ($isi as $u => $agg) {
                    if (!isset($rapi[$base][$u])) {
                        $rapi[$base][$u] = $this->_nol();
                    }
                    $this->_gabung($rapi[$base][$u], $agg);
                    if ($k === $base) {
                        $langsung[$base][$u] = true;
                    }
                }
            }

            $daftar_kel = isset($susunan[$g]) ? $susunan[$g] : array();
            foreach (array_keys($rapi) as $base) {
                if (!in_array($base, $daftar_kel, true)) {
                    $daftar_kel[] = $base;
                }
            }

            $hasil[] = array(
                'tipe'  => 'golongan',
                'label' => (isset($urutan_gol[$g]) ? $urutan_gol[$g] . '. ' : '')
                    . (isset($label_gol[$g]) ? $label_gol[$g] : $g),
                'nilai' => null,
            );

            $tercatat = $this->_nol();

            foreach ($daftar_kel as $base) {
                if (empty($rapi[$base])) {
                    continue;
                }

                $isi = $rapi[$base];

                // Urutkan UPK sesuai daftar resmi.
                $kunci_upk = array_keys($isi);
                usort($kunci_upk, function ($a, $b) use ($urutan_upk) {
                    $ia = isset($urutan_upk[$a]) ? $urutan_upk[$a] : 999;
                    $ib = isset($urutan_upk[$b]) ? $urutan_upk[$b] : 999;

                    return $ia <=> $ib;
                });

                $hasil[] = array(
                    'tipe'  => 'kelompok',
                    'label' => $this->label_kelompok($base),
                    'nilai' => null,
                );

                $sub = $this->_nol();

                foreach ($kunci_upk as $u) {
                    $label = $this->_label_detail(
                        $base,
                        $u,
                        $induk,
                        isset($langsung[$base][$u])
                    );
                    $hasil[] = array(
                        'tipe'  => 'rinci',
                        'label' => $label,
                        'nilai' => $this->_lengkap($isi[$u]),
                    );
                    $this->_gabung($sub, $isi[$u]);
                }

                $hasil[] = array(
                    'tipe'  => 'subtotal',
                    'label' => 'Sub Total ' . $this->label_kelompok($base),
                    'nilai' => $this->_lengkap($sub),
                );
                $this->_gabung($tercatat, $sub);
            }

            $sisa = $this->_kurang($total_gol[$g], $tercatat);
            $hasil[] = array(
                'tipe'  => 'lainnya',
                'label' => 'Lainnya (UPK/kelompok belum terdaftar)',
                'nilai' => $this->_lengkap($sisa),
            );

            $hasil[] = array(
                'tipe'  => 'total_golongan',
                'label' => 'Total ' . (isset($label_gol[$g]) ? $label_gol[$g] : $g),
                'nilai' => $this->_lengkap($total_gol[$g]),
            );
        }

        $hasil[] = array(
            'tipe'  => 'akhir',
            'label' => 'Total',
            'nilai' => $this->_lengkap($semua),
        );

        return $hasil;
    }

    /**
     * REKAP PERHITUNGAN PENYUSUTAN FISKAL per UPK.
     *
     * Susunan baris mengikuti lembar "REKAP UPK":
     *   judul golongan -> rincian per UPK -> UPK Lainnya -> Total golongan.
     * Golongan Tanah hanya menampilkan satu baris "Total Tanah".
     *
     * @param int    $tahun
     * @param string $unit     semua | perumdam | amdk
     * @param string $golongan penyaring golongan ('' = semua)
     * @param string $upk      penyaring UPK ('' = semua)
     * @return array
     */
    public function laporan_upk($tahun, $unit = 'semua', $golongan = '', $upk = '')
    {
        $rows = $this->_saring($this->baris($tahun, $unit), $golongan, $upk);

        $pohon = array();
        $total_gol = array();
        $semua = $this->_nol();

        foreach ($rows as $r) {
            $g = (string) $r->golongan;
            $u = (string) $r->upk;

            if (!isset($pohon[$g])) {
                $pohon[$g] = array();
                $total_gol[$g] = $this->_nol();
            }
            if (!isset($pohon[$g][$u])) {
                $pohon[$g][$u] = $this->_nol();
            }

            $this->_tambah($pohon[$g][$u], $r);
            $this->_tambah($total_gol[$g], $r);
            $this->_tambah($semua, $r);
        }

        $hasil = array();
        $label_gol = $this->label_golongan();
        $urutan_gol = $this->urutan_golongan();
        $urutan_upk = $this->_urutan_upk();

        uksort($pohon, function ($a, $b) use ($urutan_gol) {
            $ia = isset($urutan_gol[$a]) ? $urutan_gol[$a] : 999;
            $ib = isset($urutan_gol[$b]) ? $urutan_gol[$b] : 999;

            return $ia <=> $ib;
        });

        $jumlah_bulan = array('by_bulan' => 0, 'by_januari' => 0, 'selisih' => 0);

        foreach ($pohon as $g => $isi) {
            $nama = isset($label_gol[$g]) ? $label_gol[$g] : $g;

            $hasil[] = array(
                'tipe'  => 'golongan',
                'label' => (isset($urutan_gol[$g]) ? $urutan_gol[$g] . '. ' : '') . $nama,
                'nilai' => null,
            );

            if ($g === 'Tanah & Penyempurnaan Tanah') {
                $total = $this->_lengkap($total_gol[$g]);
                $this->_bulanan($total);

                $hasil[] = array(
                    'tipe'  => 'total_golongan',
                    'label' => 'Total ' . $nama,
                    'nilai' => $total,
                );

                foreach (array('by_bulan', 'by_januari', 'selisih') as $kolom) {
                    $jumlah_bulan[$kolom] += $total[$kolom];
                }

                continue;
            }

            $kunci_upk = array_keys($isi);
            usort($kunci_upk, function ($a, $b) use ($urutan_upk) {
                $ia = isset($urutan_upk[$a]) ? $urutan_upk[$a] : 999;
                $ib = isset($urutan_upk[$b]) ? $urutan_upk[$b] : 999;

                return $ia <=> $ib;
            });

            $tercatat = $this->_nol();
            $total_bulan = array('by_bulan' => 0, 'by_januari' => 0, 'selisih' => 0);

            foreach ($kunci_upk as $u) {
                $nilai = $this->_lengkap($isi[$u]);
                $this->_bulanan($nilai);

                $hasil[] = array(
                    'tipe'  => 'rinci',
                    'label' => $u,
                    'nilai' => $nilai,
                );

                $this->_gabung($tercatat, $isi[$u]);
                foreach (array('by_bulan', 'by_januari', 'selisih') as $kolom) {
                    $total_bulan[$kolom] += $nilai[$kolom];
                }
            }

            $sisa = $this->_lengkap($this->_kurang($total_gol[$g], $tercatat));
            $this->_bulanan($sisa);

            $hasil[] = array(
                'tipe'  => 'lainnya',
                'label' => 'UPK Lainnya (belum terdaftar)',
                'nilai' => $sisa,
            );

            foreach (array('by_bulan', 'by_januari', 'selisih') as $kolom) {
                $total_bulan[$kolom] += $sisa[$kolom];
            }

            $total = $this->_lengkap($total_gol[$g]);
            $total['by_bulan']   = $total_bulan['by_bulan'];
            $total['by_januari'] = $total_bulan['by_januari'];
            $total['selisih']    = $total_bulan['selisih'];

            $hasil[] = array(
                'tipe'  => 'total_golongan',
                'label' => 'Total ' . $nama,
                'nilai' => $total,
            );

            foreach (array('by_bulan', 'by_januari', 'selisih') as $kolom) {
                $jumlah_bulan[$kolom] += $total[$kolom];
            }
        }

        $akhir = $this->_lengkap($semua);
        $akhir['by_bulan']   = $jumlah_bulan['by_bulan'];
        $akhir['by_januari'] = $jumlah_bulan['by_januari'];
        $akhir['selisih']    = $jumlah_bulan['selisih'];

        $hasil[] = array(
            'tipe'  => 'akhir',
            'label' => 'Total',
            'nilai' => $akhir,
        );

        return $hasil;
    }

    /** Label golongan pada judul bagian laporan. */
    public function label_golongan()
    {
        return array(
            'Tanah & Penyempurnaan Tanah'      => 'Tanah',
            'Bangunan/Gedung'                  => 'Bangunan Gedung',
            'Instalasi Sumber'                 => 'Instalasi Sumber',
            'Instalasi Pompa'                  => 'Instalasi Pompa',
            'Instalasi Pengolahan Air'         => 'Instalasi Pengolahan Air',
            'Instalasi Transmisi & Distribusi' => 'Instalasi Transmisi & Distribusi',
            'Peralatan/Perlengkapan'           => 'Peralatan & Perlengkapan',
            'Kendaraan/Alat Angkut'            => 'Kendaraan & Alat Angkut',
            'Inventaris/Perabotan Kantor'      => 'Inventaris/Perabotan Kantor',
        );
    }

    /** Label kelompok sebagaimana tercetak pada judul baris. */
    public function label_kelompok($kelompok)
    {
        $peta = array(
            'Bangunan dan Perbaikannya'        => 'Bangunan & Perbaikan',
            'Rupa2 Inventaris Kantor Lainnya'  => 'Rupa2 Inv. Ktr Lainnya',
            'Kendaraan Angkut Barang/Material' => 'Kendaraan Angkut Barang',
        );

        return isset($peta[$kelompok]) ? $peta[$kelompok] : $kelompok;
    }

    /** Label UPK di dalam REKAP DETAIL. */
    public function label_upk($upk)
    {
        if ($upk === 'Pusat/Bondowoso') {
            return 'Kantor Pusat';
        }
        if ($upk === self::UPK_AMDK) {
            return 'AMDK';
        }

        return $upk;
    }

    /** Urutan golongan sesuai lembar REKAP DETAIL / REKAP UPK. */
    private function urutan_golongan()
    {
        return array(
            'Tanah & Penyempurnaan Tanah'      => 1,
            'Bangunan/Gedung'                  => 2,
            'Instalasi Sumber'                 => 3,
            'Instalasi Pompa'                  => 4,
            'Instalasi Pengolahan Air'         => 5,
            'Instalasi Transmisi & Distribusi' => 6,
            'Peralatan/Perlengkapan'           => 7,
            'Kendaraan/Alat Angkut'            => 8,
            'Inventaris/Perabotan Kantor'      => 9,
        );
    }

    /** Urutan kelompok di dalam tiap golongan (sama dengan lembar Excel). */
    private function susunan_kelompok()
    {
        return array(
            'Tanah & Penyempurnaan Tanah' => array(
                'Tanah dan Hak Atas Tanah',
            ),
            'Bangunan/Gedung' => array(
                'Bangunan Kantor',
                'Bangunan Bengkel',
                'Instalasi Umum Lainnya',
                'Bangunan Gedung Peralatan',
                'Bangunan Laboratorium',
            ),
            'Instalasi Sumber' => array(
                'Bangunan & Perbaikan',
                'Sumur-sumur',
                'Instalasi Sumber Lainnya',
                'Reservoir Penampungan Air',
            ),
            'Instalasi Pompa' => array(
                'Bangunan dan Perbaikannya',
                'Pembangkit Tenaga Listrik',
                'Peralatan Pompa',
                'Instalasi Pompa Lainnya',
            ),
            'Instalasi Pengolahan Air' => array(
                'Bangunan dan Perbaikannya',
                'Alat-alat Pengolahan air',
                'Resevoir/Penampungan Air',
                'Instalasi Pengolahan Air Lainnya',
            ),
            'Instalasi Transmisi & Distribusi' => array(
                'Pipa Transmisi dan Distribusi',
                'Ledeng Umum',
                'Jembatan Pipa',
                'Inst.Trans & Dist Lainnya',
                'Meter Air Yang Terpasang',
                'Bangunan dan Perbaikannya',
                'Reservoir,Tandon & MnrAir',
            ),
            'Peralatan/Perlengkapan' => array(
                'Alat-alat Pergudangan',
                'Alat-alat Telekomunikasi',
                'Alat-alat Bengkel',
                'Alat-alat Laboratorium',
                'Alat Perlengkapan Lainnya',
            ),
            'Kendaraan/Alat Angkut' => array(
                'Kendaraan Penumpang',
                'Kendaraan Angkut Barang/Material',
                'Kendaraan Tangki Air',
                'Kendaraan Roda Dua',
            ),
            'Inventaris/Perabotan Kantor' => array(
                'Meubelair Kantor',
                'Mesin-mesin Kantor',
                'Rupa2 Inventaris Kantor Lainnya',
            ),
        );
    }

    /** Kelompok lama yang digabung ke kelompok induknya. */
    private function kelompok_induk()
    {
        return array(
            'Pipa Transmisi dan Distribusi UPK Bondowoso' => 'Pipa Transmisi dan Distribusi',
            'Meter Air Yang Terpasang UPK Bondowoso'      => 'Meter Air Yang Terpasang',
        );
    }

    /** Label rincian: "<kelompok> <UPK>" atau nama kelompok lama. */
    private function _label_detail($base, $upk, $induk, $ada_langsung = false)
    {
        if ($upk === 'Pusat/Bondowoso' && !$ada_langsung) {
            foreach ($induk as $lama => $asal) {
                if ($asal === $base) {
                    return $lama;
                }
            }
        }

        return $base . ' ' . $this->label_upk($upk);
    }

    private function _saring($rows, $golongan, $upk)
    {
        if ($golongan === '' && $upk === '') {
            return $rows;
        }

        $hasil = array();
        foreach ($rows as $r) {
            if ($golongan !== '' && (string) $r->golongan !== $golongan) {
                continue;
            }
            if ($upk !== '' && (string) $r->upk !== $upk) {
                continue;
            }
            $hasil[] = $r;
        }

        return $hasil;
    }

    private function _nol()
    {
        return array(
            'n' => 0, 'hp_awal' => 0, 'penambahan' => 0, 'pengurangan' => 0,
            'hp_akhir' => 0, 'akm_awal' => 0, 'penyusutan' => 0,
            'akm_akhir' => 0, 'nilai_buku' => 0,
        );
    }

    private function _tambah(&$agg, $r)
    {
        $agg['n']++;
        $agg['hp_awal'] += $r->hp_awal;
        $agg['penambahan'] += $r->penambahan;
        $agg['pengurangan'] += $r->pengurangan;
        $agg['hp_akhir'] += $r->hp_akhir;
        $agg['akm_awal'] += $r->akm_awal;
        $agg['penyusutan'] += $r->penyusutan;
        $agg['akm_akhir'] += $r->akm_akhir;
        $agg['nilai_buku'] += $r->nilai_buku;
    }

    private function _gabung(&$tujuan, $asal)
    {
        foreach ($this->_nol() as $kunci => $nihil) {
            if ($kunci !== 'n') {
                $tujuan[$kunci] += $asal[$kunci];
            }
        }
        $tujuan['n'] += $asal['n'];
    }

    private function _kurang($total, $dikurangi)
    {
        $hasil = $this->_nol();
        foreach ($hasil as $kunci => $nihil) {
            $hasil[$kunci] = $total[$kunci] - (isset($dikurangi[$kunci]) ? $dikurangi[$kunci] : 0);
        }

        return $hasil;
    }

    /** Lengkapi nilai buku awal (HP akhir - akumulasi awal). */
    private function _lengkap($agg)
    {
        $agg['nilai_buku_awal'] = $agg['hp_akhir'] - $agg['akm_awal'];

        return $agg;
    }

    /** Kolom bantu biaya penyusutan bulanan pada REKAP UPK. */
    private function _bulanan(&$agg)
    {
        $bulan = round($agg['penyusutan'] / 12, 0);
        $selisih = ($bulan * 12) - $agg['penyusutan'];

        $agg['by_bulan']   = $bulan;
        $agg['selisih']    = $selisih;
        $agg['by_januari'] = $bulan + $selisih;
    }

    /** Peta nama UPK -> urutan resmi. */
    private function _urutan_upk()
    {
        $hasil = array();
        foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_upk')->result() as $u) {
            $hasil[$u->nama_upk] = (int) $u->urutan;
        }

        return $hasil;
    }

    private function urutan($kolom)
    {
        $hasil = array();

        if ($kolom === 'golongan') {
            foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_golongan')->result() as $g) {
                $hasil[$g->nama_golongan] = (int) $g->urutan;
            }
        } elseif ($kolom === 'upk') {
            foreach ($this->db->order_by('urutan', 'ASC')->get('asset_baru_upk')->result() as $u) {
                $hasil[$u->nama_upk] = (int) $u->urutan;
            }
        }

        return $hasil;
    }
}

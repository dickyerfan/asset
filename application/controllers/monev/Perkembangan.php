<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perkembangan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'UPK', 'Langgan'], true)) {
            $this->pesan('<strong>Maaf,</strong> Anda tidak memiliki akses ke menu Perkembangan UPK.', 'danger');
            redirect('auth');
        }
    }

    public function index()
    {
        $semua_unit = $this->aksesSemuaUnit() || $this->bagian() === 'Langgan';

        if ($semua_unit) {
            $id_upk = (int) $this->input->get('id_upk');
        } else {
            $id_upk = (int) $this->unitPaksa();
        }

        $data['semua_unit'] = $semua_unit;
        $data['upk_list']   = $this->model_monev->upk_list();
        $data['id_upk']     = $id_upk;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['upk']        = $id_upk > 0 ? $this->model_monev->upk($id_upk) : null;

        $bulanan = [];
        if ($id_upk > 0) {
            $bulanan = $this->susun_bulanan($id_upk);
        }
        // Dropdown memuat 2023 s.d. tahun berjalan (walau belum ada data) dan tahun lain yang sudah ada datanya.
        $tahun_sekarang = (int) date('Y');
        $tahun_list = array_values(array_unique(array_merge(
            range(2023, max(2026, $tahun_sekarang)),
            array_keys($bulanan)
        )));
        sort($tahun_list);

        // Default tahun adalah tahun berjalan, meski datanya belum ada.
        $tahun_aktif = (int) $this->input->get('tahun');
        if (!in_array($tahun_aktif, $tahun_list, true)) {
            $tahun_aktif = $tahun_sekarang;
        }

        $data['bulanan']     = $bulanan;
        $data['tahunan']     = $this->susun_tahunan($bulanan);
        $data['tahun_list']  = $tahun_list;
        $data['ringkas']     = isset($data['tahunan'][$tahun_aktif])
            ? $data['tahunan'][$tahun_aktif]
            : ['pelanggan' => null, 'pendapatan' => null, 'pemakaian' => null, 'pola' => null, 'bulan' => 0];
        $data['tahun_aktif'] = $tahun_aktif;
        $data['tahun_terakhir_data'] = !empty($bulanan) ? (int) max(array_keys($bulanan)) : null;
        // Ringkasan tahunan selalu seluruh UPK; rincian bulanan dapat dibatasi ke UPK terpilih.
        $tahun_awal_konsolidasi = max(2023, $tahun_sekarang - 4);
        $tahun_konsolidasi = range($tahun_awal_konsolidasi, $tahun_sekarang);
        $data['tahun_konsolidasi'] = $tahun_konsolidasi;
        $id_upk_bulanan = $semua_unit && $id_upk > 0 ? $id_upk : null;
        if ($semua_unit) {
            $hasil_konsolidasi = $this->susun_konsolidasi($tahun_konsolidasi, $id_upk_bulanan);
        } elseif ($id_upk > 0) {
            $hasil_konsolidasi = $this->susun_konsolidasi($tahun_konsolidasi, $id_upk, false);
        } else {
            $hasil_konsolidasi = ['tahunan' => [], 'bulanan' => []];
        }
        $data['konsolidasi'] = $semua_unit ? $hasil_konsolidasi['tahunan'] : [];
        $data['konsolidasi_bulanan'] = $hasil_konsolidasi['bulanan'];
        $data['tampilkan_konsolidasi_bulanan'] = $semua_unit || $id_upk > 0;
        $data['tahun_chart_upk'] = $tahun_konsolidasi;
        $data['chart_tahunan_upk'] = [];
        foreach (['pelanggan', 'pendapatan', 'pemakaian', 'pola'] as $metric) {
            $data['chart_tahunan_upk'][$metric] = [];
            foreach ($tahun_konsolidasi as $tahun) {
                $data['chart_tahunan_upk'][$metric][] = isset($data['tahunan'][$tahun])
                    ? $data['tahunan'][$tahun][$metric]
                    : null;
            }
        }

        // Chart data for 4 monthly line charts: pelanggan, pendapatan, pemakaian, pola
        $data['chart'] = $this->susun_chart_data($bulanan, $tahun_aktif);

        // Bulanan rows for monthly table and chart visibility
        $data['bulan_rows'] = [];
        if (isset($bulanan[$tahun_aktif])) {
            for ($b = 1; $b <= 12; $b++) {
                $data['bulan_rows'][$b] = isset($bulanan[$tahun_aktif][$b]) ? $bulanan[$tahun_aktif][$b] : null;
            }
        }

        // Chart data for 4 consolidation year charts: pelanggan, pendapatan, pemakaian, pola
        $data['kons_chart'] = $this->susun_kons_chart($data['konsolidasi']);

        $this->render('monev/view_perkembangan', $data, 'Perkembangan UPK');
    }

    protected function susun_bulanan($id_upk)
    {
        $map = [];

        foreach ($this->model_monev->perkembangan_historis($id_upk) as $r) {
            $map[(int) $r->tahun][(int) $r->bulan] = [
                'pelanggan'  => $r->pelanggan !== null ? (float) $r->pelanggan : null,
                'pendapatan' => $r->pendapatan !== null ? (float) $r->pendapatan : null,
                'pemakaian'  => $r->pemakaian !== null ? (float) $r->pemakaian : null,
                'pola'       => $r->pola !== null ? (float) $r->pola : null,
                'sumber'     => 'historis',
            ];
        }

        $kolom = [
            'REKENING'   => 'pelanggan',
            'PENDAPATAN' => 'pendapatan',
            'PEMAKAIAN'  => 'pemakaian',
            'POLA'       => 'pola',
        ];
        foreach ($this->model_monev->perkembangan_realisasi($id_upk) as $r) {
            $t = (int) $r->tahun;
            $b = (int) $r->bulan;
            if (!isset($map[$t][$b])) {
                $map[$t][$b] = [
                    'pelanggan'  => null,
                    'pendapatan' => null,
                    'pemakaian'  => null,
                    'pola'       => null,
                    'sumber'     => 'realisasi',
                ];
            }
            $key = isset($kolom[$r->kode]) ? $kolom[$r->kode] : null;
            if ($key !== null) {
                $map[$t][$b][$key] = (float) $r->nilai;
                $map[$t][$b]['sumber'] = 'realisasi';
            }
        }

        ksort($map);
        foreach ($map as &$baris) {
            ksort($baris);
        }
        unset($baris);

        return $map;
    }

    protected function susun_konsolidasi(array $tahun_list, $id_upk_bulanan = null, $hitung_tahunan = true)
    {
        $per_upk = [];
        foreach ($this->model_monev->upk_list() as $u) {
            $id_unit = (int) $u->id_bagian;
            if (!$hitung_tahunan && $id_upk_bulanan !== null && $id_unit !== (int) $id_upk_bulanan) {
                continue;
            }
            $per_upk[$id_unit] = $this->susun_bulanan($id_unit);
        }

        $hasil = [];
        $hasil_bulanan = [];
        foreach ($tahun_list as $tahun) {
            $pendapatan = 0.0;
            $pemakaian  = 0.0;
            $total_pelanggan_bulan = 0.0;
            $bulan_ada  = [];
            $upk_ada    = [];
            $bulanan_akumulasi = [];

            foreach ($per_upk as $id_upk => $bulanan) {
                if (empty($bulanan[$tahun])) {
                    continue;
                }
                foreach ($bulanan[$tahun] as $bulan => $row) {
                    if ($hitung_tahunan) {
                        $bulan_ada[$bulan] = true;
                        $upk_ada[$id_upk]  = true;
                        $pendapatan += (float) $row['pendapatan'];
                        $pemakaian  += (float) $row['pemakaian'];
                        $total_pelanggan_bulan += (float) $row['pelanggan'];
                    }

                    if ($id_upk_bulanan !== null && $id_upk !== (int) $id_upk_bulanan) {
                        continue;
                    }

                    if (!isset($bulanan_akumulasi[$bulan])) {
                        $bulanan_akumulasi[$bulan] = [
                            'pelanggan' => 0.0,
                            'pendapatan' => 0.0,
                            'pemakaian' => 0.0,
                            'ada_pelanggan' => false,
                            'ada_pendapatan' => false,
                            'ada_pemakaian' => false,
                            'upk' => [],
                        ];
                    }
                    $bulanan_akumulasi[$bulan]['upk'][$id_upk] = true;
                    foreach (['pelanggan', 'pendapatan', 'pemakaian'] as $metric) {
                        if ($row[$metric] !== null) {
                            $bulanan_akumulasi[$bulan][$metric] += (float) $row[$metric];
                            $bulanan_akumulasi[$bulan]['ada_' . $metric] = true;
                        }
                    }
                }
            }

            foreach ($bulanan_akumulasi as $bulan => $akumulasi) {
                $pelanggan = $akumulasi['ada_pelanggan'] ? $akumulasi['pelanggan'] : null;
                $pemakaian_bulan = $akumulasi['ada_pemakaian'] ? $akumulasi['pemakaian'] : null;
                $hasil_bulanan[$tahun][$bulan] = [
                    'pelanggan' => $pelanggan,
                    'pendapatan' => $akumulasi['ada_pendapatan'] ? $akumulasi['pendapatan'] : null,
                    'pemakaian' => $pemakaian_bulan,
                    'pola' => $pelanggan !== null && $pelanggan > 0 && $pemakaian_bulan !== null
                        ? $pemakaian_bulan / $pelanggan
                        : null,
                    'upk' => count($akumulasi['upk']),
                ];
            }
            if (isset($hasil_bulanan[$tahun])) {
                ksort($hasil_bulanan[$tahun]);
            }

            if ($hitung_tahunan) {
                $jml_bulan = count($bulan_ada);
                // Tahun tanpa data: semua metrik kosong (null), bukan 0.
                $hasil[$tahun] = [
                    'pendapatan'       => $jml_bulan ? $pendapatan : null,
                    'pemakaian'        => $jml_bulan ? $pemakaian : null,
                    'pelanggan'        => $jml_bulan ? $total_pelanggan_bulan / $jml_bulan : null,
                    'pelanggan_total'  => $jml_bulan ? $total_pelanggan_bulan : null,
                    'pola'             => ($jml_bulan && $total_pelanggan_bulan > 0) ? $pemakaian / $total_pelanggan_bulan : null,
                    'bulan'            => $jml_bulan,
                    'upk'              => count($upk_ada),
                ];
            }
        }

        return ['tahunan' => $hasil, 'bulanan' => $hasil_bulanan];
    }

    protected function susun_tahunan(array $bulanan)
    {
        $hasil = [];
        foreach ($bulanan as $tahun => $rows) {
            $sum = ['pelanggan' => 0, 'pendapatan' => 0, 'pemakaian' => 0, 'pola' => 0];
            $cnt = ['pelanggan' => 0, 'pendapatan' => 0, 'pemakaian' => 0, 'pola' => 0];
            $bulan_ada = 0;
            foreach ($rows as $row) {
                foreach ($row as $k => $v) {
                    if ($k === 'sumber' || $v === null) {
                        continue;
                    }
                    $sum[$k] += (float) $v;
                    $cnt[$k]++;
                }
                $bulan_ada++;
            }
            $hasil[$tahun] = [
                'pelanggan'  => $cnt['pelanggan'] ? $sum['pelanggan'] / $cnt['pelanggan'] : null,
                'pendapatan' => $cnt['pendapatan'] ? $sum['pendapatan'] : null,
                'pemakaian'  => $cnt['pemakaian'] ? $sum['pemakaian'] : null,
                'pola'       => $cnt['pola'] ? $sum['pola'] / $cnt['pola'] : null,
                'bulan'      => $bulan_ada,
            ];
        }
        return $hasil;
    }

    protected function susun_chart_data(array $bulanan, $tahun_aktif)
    {
        $chart = [];
        $labels = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $metrics = ['pelanggan', 'pendapatan', 'pemakaian', 'pola'];
        $colors = [
            'pelanggan'  => 'rgba(23,162,184,0.25)',
            'pendapatan' => 'rgba(40,167,69,0.25)',
            'pemakaian'  => 'rgba(0,123,255,0.25)',
            'pola'       => 'rgba(255,193,7,0.25)'
        ];
        $borderColors = [
            'pelanggan'  => 'rgba(23,162,184,1)',
            'pendapatan' => 'rgba(40,167,69,1)',
            'pemakaian'  => 'rgba(0,123,255,1)',
            'pola'       => 'rgba(255,193,7,1)'
        ];

        // Determine which year to use for chart data (prefer aktif, then latest available)
        $tahunChart = null;
        if (isset($bulanan[$tahun_aktif])) {
            $tahunChart = (int) $tahun_aktif;
        } elseif (!empty($bulanan)) {
            $tahunChart = (int) max(array_keys($bulanan));
        }

        if ($tahunChart === null || !isset($bulanan[$tahunChart])) {
            // Return empty chart data if no data available
            foreach ($metrics as $metric) {
                $chart[$metric]['label'] = ucfirst($metric);
                $chart[$metric]['data'] = array_fill(0, 12, null);
                $chart[$metric]['borderColor'] = $borderColors[$metric];
                $chart[$metric]['backgroundColor'] = $colors[$metric];
            }
            return $chart;
        }

        foreach ($metrics as $metric) {
            $chart[$metric]['label'] = ucfirst($metric);
            $chart[$metric]['data'] = [];
            for ($b = 1; $b <= 12; $b++) {
                $val = null;
                if (isset($bulanan[$tahunChart][$b][$metric])) {
                    $val = $bulanan[$tahunChart][$b][$metric];
                }
                $chart[$metric]['data'][] = $val;
            }
            $chart[$metric]['borderColor'] = $borderColors[$metric];
            $chart[$metric]['backgroundColor'] = $colors[$metric];
        }

        return $chart;
    }

    protected function susun_kons_chart(array $konsolidasi)
    {
        $kons_chart = [];
        $labels = array_keys($konsolidasi);
        $metrics = ['pelanggan', 'pendapatan', 'pemakaian', 'pola'];
        $colors = [
            'pelanggan'  => 'rgba(23,162,184,0.25)',
            'pendapatan' => 'rgba(40,167,69,0.25)',
            'pemakaian'  => 'rgba(0,123,255,0.25)',
            'pola'       => 'rgba(255,193,7,0.25)'
        ];
        $borderColors = [
            'pelanggan'  => 'rgba(23,162,184,1)',
            'pendapatan' => 'rgba(40,167,69,1)',
            'pemakaian'  => 'rgba(0,123,255,1)',
            'pola'       => 'rgba(255,193,7,1)'
        ];

        foreach ($metrics as $metric) {
            $kons_chart[$metric] = [
                'label' => ucfirst($metric),
                'data' => [],
                'borderColor' => $borderColors[$metric],
                'backgroundColor' => $colors[$metric],
            ];
            foreach ($konsolidasi as $tahun => $k) {
                $kons_chart[$metric]['data'][] = $k[$metric] ?? null;
            }
        }

        return $kons_chart;
    }
}

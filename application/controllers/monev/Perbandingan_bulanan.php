<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perbandingan_bulanan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');

        if (!$this->aksesSemuaUnit() && $this->bagian() !== 'Langgan') {
            $this->pesan('<strong>Maaf,</strong> Anda tidak memiliki akses ke menu Perbandingan Bulanan.', 'danger');
            redirect('auth');
        }
    }

    public function index()
    {
        $data_per_upk = $this->susun_data_per_upk();
        $nama_bulan = $this->model_monev->nama_bulan();
        $periode_tersedia = $data_per_upk['periode'];
        sort($periode_tersedia);

        $dikirim = $this->input->get('bandingkan', true) === '1';
        $periode_terpilih = [];
        $label_terpilih = [];
        $periode_1 = '';
        $periode_2 = '';
        $periode_3 = '';
        $pesan_validasi = '';
        $tampilkan_hasil = false;

        if ($dikirim) {
            $periode_pertama = $this->input->get('periode_1', true);
            $periode_kedua = $this->input->get('periode_2', true);
            $periode_ketiga = $this->input->get('periode_3', true);
            $periode_1 = is_string($periode_pertama) ? $periode_pertama : '';
            $periode_2 = is_string($periode_kedua) ? $periode_kedua : '';
            $periode_3 = is_string($periode_ketiga) ? $periode_ketiga : '';
            $periode_terpilih = [
                $periode_1 !== '' ? $periode_1 : null,
                $periode_2 !== '' ? $periode_2 : null,
            ];
            if ($periode_3 !== '' || ($periode_ketiga !== null && $periode_ketiga !== '')) {
                $periode_terpilih[] = $periode_3 !== '' ? $periode_3 : null;
            }

            foreach ($periode_terpilih as $periode) {
                if (!$this->format_periode_valid($periode)) {
                    $pesan_validasi = 'Pilih bulan dan tahun yang valid untuk setiap periode.';
                    break;
                }
            }

            if ($pesan_validasi === '' && count(array_unique($periode_terpilih)) !== count($periode_terpilih)) {
                $pesan_validasi = 'Setiap pilihan periode harus berbeda.';
            }
            $tampilkan_hasil = $pesan_validasi === '';
        } elseif (count($periode_tersedia) >= 2) {
            $periode_terpilih = array_slice($periode_tersedia, -2);
            $periode_1 = $periode_terpilih[0];
            $periode_2 = $periode_terpilih[1];
            $tampilkan_hasil = true;
        } else {
            $periode_terpilih = ['', ''];
        }

        if ($tampilkan_hasil) {
            foreach ($periode_terpilih as $periode) {
                $tahun = (int) substr($periode, 0, 4);
                $bulan = (int) substr($periode, 5, 2);
                $label_terpilih[] = $nama_bulan[$bulan] . ' ' . $tahun;
            }
        }

        $perbandingan = [];
        if ($tampilkan_hasil) {
            $metrik = [
                'pelanggan' => 'Pelanggan',
                'pendapatan' => 'Pendapatan',
                'pemakaian' => 'Pemakaian',
                'pola' => 'Pola Konsumsi',
            ];

            foreach ($data_per_upk['upk'] as $id_upk => $upk) {
                $perbandingan[$id_upk] = [
                    'nama' => $upk['nama'],
                    'metrik' => [],
                ];

                foreach ($metrik as $kunci => $label) {
                    $nilai = [];
                    foreach ($periode_terpilih as $periode) {
                        $nilai[] = isset($upk['data'][$periode]) && array_key_exists($kunci, $upk['data'][$periode])
                            ? $upk['data'][$periode][$kunci]
                            : null;
                    }

                    $perbandingan[$id_upk]['metrik'][$kunci] = [
                        'label' => $label,
                        'nilai' => $nilai,
                        'perubahan' => $this->hitung_perubahan($nilai),
                    ];
                }
            }
        }

        $total_perbandingan = [];
        if ($tampilkan_hasil) {
            foreach ($metrik as $kunci => $label) {
                $nilai = [];
                foreach (array_keys($periode_terpilih) as $index) {
                    if ($kunci === 'pola') {
                        $pelanggan = $this->jumlah_nilai_periode($perbandingan, 'pelanggan', $index);
                        $pemakaian = $this->jumlah_nilai_periode($perbandingan, 'pemakaian', $index);
                        $nilai[] = $pelanggan !== null && $pelanggan > 0 && $pemakaian !== null
                            ? $pemakaian / $pelanggan
                            : null;
                    } else {
                        $nilai[] = $this->jumlah_nilai_periode($perbandingan, $kunci, $index);
                    }
                }

                $total_perbandingan[$kunci] = [
                    'label' => $label,
                    'nilai' => $nilai,
                    'perubahan' => $this->hitung_perubahan($nilai),
                ];
            }
        }

        $data['periode_1'] = $periode_1;
        $data['periode_2'] = $periode_2;
        $data['periode_3'] = $periode_3;
        $data['periode_terpilih'] = $periode_terpilih;
        $data['label_terpilih'] = $label_terpilih;
        $data['pesan_validasi'] = $pesan_validasi;
        $data['tampilkan_hasil'] = $tampilkan_hasil;
        $data['perbandingan'] = $perbandingan;
        $data['total_perbandingan'] = $total_perbandingan;
        $this->render('monev/view_perbandingan_bulanan', $data, 'Perbandingan Data Bulanan');
    }

    protected function format_periode_valid($periode)
    {
        return is_string($periode) && preg_match('/\A\d{4}-(0[1-9]|1[0-2])\z/', $periode) === 1;
    }

    protected function hitung_perubahan(array $nilai)
    {
        $perubahan = [];
        $pasangan = [[1, 0]];
        if (count($nilai) === 3) {
            $pasangan[] = [2, 1];
        }

        foreach ($pasangan as $indeks) {
            $nilai_dibandingkan = $nilai[$indeks[0]];
            $nilai_pembanding = $nilai[$indeks[1]];
            $selisih = null;
            $persentase = null;

            if ($nilai_dibandingkan !== null && $nilai_pembanding !== null) {
                $selisih = $nilai_dibandingkan - $nilai_pembanding;
                if ($nilai_pembanding != 0.0) {
                    $persentase = ($selisih / abs($nilai_pembanding)) * 100;
                }
            }

            $perubahan[] = [
                'selisih' => $selisih,
                'persentase' => $persentase,
            ];
        }

        return $perubahan;
    }

    protected function jumlah_nilai_periode(array $perbandingan, $metrik, $index)
    {
        $total = 0.0;
        $ada_nilai = false;

        foreach ($perbandingan as $upk) {
            $nilai = $upk['metrik'][$metrik]['nilai'][$index];
            if ($nilai !== null) {
                $total += $nilai;
                $ada_nilai = true;
            }
        }

        return $ada_nilai ? $total : null;
    }

    /**
     * Urutan UPK tampil di halaman perbandingan: mengikuti urutan wilayah,
     * bukan abjad. UPK lain yang tidak ada di daftar ditaruh di belakang.
     */
    protected function urutan_upk()
    {
        return [
            'Bondowoso', 'Sukosari 1', 'Maesan', 'Tegalampel', 'Tapen',
            'Prajekan', 'Tlogosari', 'Wringin', 'Curahdami', 'Tamanan',
            'Tenggarang', 'Tamankrocok', 'Wonosari', 'Klabang', 'Sukosari 2',
        ];
    }

    protected function urutkan_upk(array $daftar_upk)
    {
        $urutan = array_flip($this->urutan_upk());
        $posisi = function ($upk) use ($urutan) {
            $nama = strtolower(trim((string) $upk->nama_bagian));
            foreach ($urutan as $nama_urutan => $indeks) {
                if (strtolower($nama_urutan) === $nama) {
                    return $indeks;
                }
            }
            return PHP_INT_MAX;
        };

        usort($daftar_upk, function ($a, $b) use ($posisi) {
            $beda = $posisi($a) - $posisi($b);
            if ($beda !== 0) {
                return $beda;
            }
            return strcasecmp((string) $a->nama_bagian, (string) $b->nama_bagian);
        });

        return $daftar_upk;
    }

    protected function susun_data_per_upk()
    {
        $kolom = [
            'REKENING' => 'pelanggan',
            'PENDAPATAN' => 'pendapatan',
            'PEMAKAIAN' => 'pemakaian',
            'POLA' => 'pola',
        ];
        $per_upk = [];
        $periode_ada = [];

        foreach ($this->urutkan_upk($this->model_monev->upk_list()) as $upk) {
            $id_upk = (int) $upk->id_bagian;
            $bulanan = [];

            foreach ($this->model_monev->perkembangan_historis($id_upk) as $row) {
                $tahun = (int) $row->tahun;
                $bulan = (int) $row->bulan;
                if ($bulan < 1 || $bulan > 12) {
                    continue;
                }

                $periode = sprintf('%04d-%02d', $tahun, $bulan);
                $bulanan[$periode] = [
                    'pelanggan' => $row->pelanggan !== null ? (float) $row->pelanggan : null,
                    'pendapatan' => $row->pendapatan !== null ? (float) $row->pendapatan : null,
                    'pemakaian' => $row->pemakaian !== null ? (float) $row->pemakaian : null,
                    'pola' => $row->pola !== null ? (float) $row->pola : null,
                ];
            }

            foreach ($this->model_monev->perkembangan_realisasi($id_upk) as $row) {
                $tahun = (int) $row->tahun;
                $bulan = (int) $row->bulan;
                if ($bulan < 1 || $bulan > 12) {
                    continue;
                }

                $periode = sprintf('%04d-%02d', $tahun, $bulan);
                if (!isset($bulanan[$periode])) {
                    $bulanan[$periode] = [
                        'pelanggan' => null,
                        'pendapatan' => null,
                        'pemakaian' => null,
                        'pola' => null,
                    ];
                }

                if (isset($kolom[$row->kode])) {
                    $bulanan[$periode][$kolom[$row->kode]] = (float) $row->nilai;
                }
            }

            $per_upk[$id_upk] = [
                'nama' => $upk->nama_bagian,
                'data' => $bulanan,
            ];
            foreach (array_keys($bulanan) as $periode) {
                $periode_ada[$periode] = true;
            }
        }

        $periode_tersedia = array_keys($periode_ada);
        sort($periode_tersedia);
        return [
            'periode' => $periode_tersedia,
            'upk' => $per_upk,
        ];
    }
}

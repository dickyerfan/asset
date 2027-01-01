<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Perbandingan_bulanan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');

        if (!$this->aksesSemuaUnit() && !in_array($this->bagian(), ['Langgan', 'UPK'], true)) {
            $this->pesan('<strong>Maaf,</strong> Anda tidak memiliki akses ke menu Perbandingan Bulanan.', 'danger');
            redirect('auth');
        }
    }

    public function index()
    {
        $data = $this->siapkan_data();
        $this->render('monev/view_perbandingan_bulanan', $data, 'Perbandingan Data Bulanan');
    }

    /** Cetak tabel perbandingan periode ke PDF (Dompdf, folio portrait). */
    public function cetak_perbandingan_pdf()
    {
        $data = $this->siapkan_data();
        if (!$data['tampilkan_hasil']) {
            show_error('Pilih dua periode yang valid untuk dicetak.', 400);
        }

        $nama_file = 'Perbandingan_Bulanan_' . $data['periode_1'] . '_' . $data['periode_2'];
        if ($data['periode_3'] !== '') {
            $nama_file .= '_' . $data['periode_3'];
        }
        $data['judul'] = 'PERBANDINGAN DATA BULANAN PER UPK';
        $data['subjudul'] = 'Periode: ' . implode(', ', $data['label_terpilih']);

        $this->cetak_pdf_view('monev/pdf_perbandingan_bulanan', $data, $nama_file . '.pdf', 'portrait', 'folio');
    }

    /** Cetak tabel penilaian dan peringkat UPK ke PDF (Dompdf, folio portrait). */
    public function cetak_penilaian_pdf()
    {
        $data = $this->siapkan_data();
        if (!$data['penilaian']['tersedia']) {
            show_error('Belum ada data penilaian untuk dicetak.', 400);
        }

        $data['judul'] = 'PENILAIAN DAN PERINGKAT UPK';
        $data['subjudul'] = 'Bulan yang dinilai: ' . $data['penilaian']['label'];

        $this->cetak_pdf_view(
            'monev/pdf_penilaian_upk',
            $data,
            'Penilaian_Peringkat_UPK_' . $data['penilaian']['periode'] . '.pdf',
            'portrait',
            'folio'
        );
    }

    protected function cetak_pdf_view($view, array $data, $filename, $orientation = 'portrait', $paper = 'A4')
    {
        $this->load->library('Pdf');
        $this->pdf->setPaper($paper, $orientation);
        $this->pdf->filename = $filename;
        $this->pdf->generate($view, $data);
    }

    /** Susun semua data yang dipakai halaman perbandingan dan penilaian. */
    protected function siapkan_data()
    {
        // UPK hanya melihat dan membandingkan unitnya sendiri; role lain melihat semua UPK.
        $semua_unit = $this->aksesSemuaUnit() || $this->bagian() === 'Langgan';
        $id_upk_paksa = $semua_unit ? null : $this->unitPaksa();
        if (!$semua_unit && $id_upk_paksa === null) {
            $this->pesan('<strong>Maaf,</strong> Akun UPK Anda belum terhubung ke data unit.', 'danger');
            redirect('auth');
        }

        $data_per_upk = $this->susun_data_per_upk($id_upk_paksa);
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

        // Penilaian bulanan per UPK: perubahan terhadap bulan sebelumnya (MoM),
        // terhadap bulan yang sama tahun lalu (YoY), dan peringkat antar UPK.
        $metrik_penilaian = [
            'pelanggan' => 'Pelanggan',
            'pendapatan' => 'Pendapatan',
            'pemakaian' => 'Pemakaian',
            'pola' => 'Pola Konsumsi',
        ];
        $bulan_evaluasi_input = $this->input->get('bulan_evaluasi', true);
        $periode_evaluasi = $this->format_periode_valid($bulan_evaluasi_input)
            ? $bulan_evaluasi_input
            : (count($periode_tersedia) > 0 ? $periode_tersedia[count($periode_tersedia) - 1] : '');

        // Penilaian dua peringkat: YoY dan MoM dipisah, tanpa skor persen.
        // Tiap komponen diberi peringkat menurut selisih naik/turun (bukan persen);
        // peringkat 1 = selisih paling positif. Peringkat akhir = rata-rata
        // peringkat keempat komponen dengan bobot sama.
        $penilaian = [
            'tersedia' => false,
            'periode' => $periode_evaluasi,
            'label' => '',
            'label_mom' => '',
            'label_yoy' => '',
            'ada_peringkat' => $semua_unit,
            'jumlah_upk' => 0,
            'tabel_yoy' => [],
            'tabel_mom' => [],
            'daftar' => [],
        ];

        if ($periode_evaluasi !== '') {
            $tahun_eval = (int) substr($periode_evaluasi, 0, 4);
            $bulan_eval = (int) substr($periode_evaluasi, 5, 2);
            $periode_mom = $this->geser_periode($periode_evaluasi, 1);
            $periode_yoy = sprintf('%04d-%02d', $tahun_eval - 1, $bulan_eval);

            $penilaian['label'] = $nama_bulan[$bulan_eval] . ' ' . $tahun_eval;
            $penilaian['label_mom'] = $nama_bulan[(int) substr($periode_mom, 5, 2)] . ' ' . (int) substr($periode_mom, 0, 4);
            $penilaian['label_yoy'] = $nama_bulan[$bulan_eval] . ' ' . ($tahun_eval - 1);

            $data_upk = [];
            foreach ($data_per_upk['upk'] as $id_upk => $upk) {
                $baris = [
                    'nama' => $upk['nama'],
                    'metrik' => [],
                    'rata_yoy' => null,
                    'rata_mom' => null,
                    'peringkat_yoy' => null,
                    'peringkat_mom' => null,
                    'status_yoy' => '',
                    'status_mom' => '',
                ];
                foreach ($metrik_penilaian as $kunci => $label) {
                    $nilai = isset($upk['data'][$periode_evaluasi][$kunci]) ? $upk['data'][$periode_evaluasi][$kunci] : null;
                    $nilai_mom = isset($upk['data'][$periode_mom][$kunci]) ? $upk['data'][$periode_mom][$kunci] : null;
                    $nilai_yoy = isset($upk['data'][$periode_yoy][$kunci]) ? $upk['data'][$periode_yoy][$kunci] : null;

                    $baris['metrik'][$kunci] = [
                        'label' => $label,
                        'nilai' => $nilai,
                        'mom' => $this->perubahan_pasangan($nilai, $nilai_mom),
                        'yoy' => $this->perubahan_pasangan($nilai, $nilai_yoy),
                        'peringkat_mom' => null,
                        'peringkat_yoy' => null,
                    ];
                }
                $data_upk[$id_upk] = $baris;
            }

            if ($semua_unit) {
                foreach ($metrik_penilaian as $kunci => $label) {
                    $nilai_yoy = [];
                    $nilai_mom = [];
                    foreach ($data_upk as $id_upk => $baris) {
                        if ($baris['metrik'][$kunci]['yoy']['selisih'] !== null) {
                            $nilai_yoy[$id_upk] = $baris['metrik'][$kunci]['yoy']['selisih'];
                        }
                        if ($baris['metrik'][$kunci]['mom']['selisih'] !== null) {
                            $nilai_mom[$id_upk] = $baris['metrik'][$kunci]['mom']['selisih'];
                        }
                    }
                    foreach ($this->hitung_peringkat($nilai_yoy) as $id_upk => $peringkat) {
                        $data_upk[$id_upk]['metrik'][$kunci]['peringkat_yoy'] = $peringkat;
                    }
                    foreach ($this->hitung_peringkat($nilai_mom) as $id_upk => $peringkat) {
                        $data_upk[$id_upk]['metrik'][$kunci]['peringkat_mom'] = $peringkat;
                    }
                }

                $rata_yoy = [];
                $rata_mom = [];
                foreach ($data_upk as $id_upk => $baris) {
                    $daftar_yoy = [];
                    $daftar_mom = [];
                    foreach ($baris['metrik'] as $m) {
                        if ($m['peringkat_yoy'] !== null) {
                            $daftar_yoy[] = $m['peringkat_yoy'];
                        }
                        if ($m['peringkat_mom'] !== null) {
                            $daftar_mom[] = $m['peringkat_mom'];
                        }
                    }
                    if (count($daftar_yoy) > 0) {
                        $rata_yoy[$id_upk] = array_sum($daftar_yoy) / count($daftar_yoy);
                        $data_upk[$id_upk]['rata_yoy'] = $rata_yoy[$id_upk];
                    }
                    if (count($daftar_mom) > 0) {
                        $rata_mom[$id_upk] = array_sum($daftar_mom) / count($daftar_mom);
                        $data_upk[$id_upk]['rata_mom'] = $rata_mom[$id_upk];
                    }
                }

                $penilaian['jumlah_upk'] = count($rata_yoy);
                $jumlah_mom = count($rata_mom);
                foreach ($this->hitung_peringkat($rata_yoy, false) as $id_upk => $peringkat) {
                    $data_upk[$id_upk]['peringkat_yoy'] = $peringkat;
                    if ($peringkat <= 3) {
                        $data_upk[$id_upk]['status_yoy'] = 'Performa terbaik';
                    } elseif ($peringkat > count($rata_yoy) - 3) {
                        $data_upk[$id_upk]['status_yoy'] = 'Perlu perhatian';
                    }
                }
                foreach ($this->hitung_peringkat($rata_mom, false) as $id_upk => $peringkat) {
                    $data_upk[$id_upk]['peringkat_mom'] = $peringkat;
                    if ($peringkat <= 3) {
                        $data_upk[$id_upk]['status_mom'] = 'Performa terbaik';
                    } elseif ($peringkat > $jumlah_mom - 3) {
                        $data_upk[$id_upk]['status_mom'] = 'Perlu perhatian';
                    }
                }
            }

            $daftar_penilaian = [];
            foreach ($data_upk as $id_upk => $baris) {
                $potongan = [];
                foreach ($baris['metrik'] as $kunci => $m) {
                    if ($m['nilai'] === null) {
                        $potongan[] = $m['label'] . ': belum ada data.';
                        continue;
                    }
                    $teks = $m['label'] . ' ' . $this->format_nilai_metrik($kunci, $m['nilai']);
                    if ($m['mom']['selisih'] === null) {
                        $teks .= ' (pembanding ' . $penilaian['label_mom'] . ' belum ada)';
                    } else {
                        $teks .= ', ' . $this->kata_perubahan($m['mom']) . ' dibanding ' . $penilaian['label_mom'];
                        if ($m['peringkat_mom'] !== null) {
                            $teks .= ' (peringkat MoM ' . $m['peringkat_mom'] . ')';
                        }
                    }
                    if ($m['yoy']['selisih'] === null) {
                        $teks .= ' (pembanding ' . $penilaian['label_yoy'] . ' belum ada)';
                    } else {
                        $teks .= ', ' . $this->kata_perubahan($m['yoy']) . ' dibanding ' . $penilaian['label_yoy'];
                        if ($m['peringkat_yoy'] !== null) {
                            $teks .= ' (peringkat YoY ' . $m['peringkat_yoy'] . ')';
                        }
                    }
                    $potongan[] = $teks . '.';
                }

                $narasi = [];
                if ($baris['peringkat_yoy'] !== null) {
                    $baris_narasi = 'Peringkat YoY ' . $baris['peringkat_yoy'] . ' dari ' . $penilaian['jumlah_upk'] . ' UPK';
                    if ($baris['rata_yoy'] !== null) {
                        $baris_narasi .= ', rata-rata peringkat komponen ' . number_format($baris['rata_yoy'], 2, ',', '.');
                    }
                    if ($baris['status_yoy'] !== '') {
                        $baris_narasi .= ' (' . $baris['status_yoy'] . ')';
                    }
                    $narasi[] = $baris_narasi . '.';
                }
                if ($baris['peringkat_mom'] !== null) {
                    $baris_narasi = 'Peringkat MoM ' . $baris['peringkat_mom'] . ' dari ' . $penilaian['jumlah_upk'] . ' UPK';
                    if ($baris['rata_mom'] !== null) {
                        $baris_narasi .= ', rata-rata peringkat komponen ' . number_format($baris['rata_mom'], 2, ',', '.');
                    }
                    if ($baris['status_mom'] !== '') {
                        $baris_narasi .= ' (' . $baris['status_mom'] . ')';
                    }
                    $narasi[] = $baris_narasi . '.';
                }
                foreach ($potongan as $baris_potongan) {
                    $narasi[] = $baris_potongan;
                }

                $daftar_penilaian[] = [
                    'id_upk' => $id_upk,
                    'nama' => $baris['nama'],
                    'peringkat_yoy' => $baris['peringkat_yoy'],
                    'peringkat_mom' => $baris['peringkat_mom'],
                    'metrik' => $baris['metrik'],
                    'narasi' => $narasi,
                ];

                $peringkat_metrik = [];
                foreach ($metrik_penilaian as $kunci => $label) {
                    $peringkat_metrik[$kunci] = $baris['metrik'][$kunci]['peringkat_yoy'];
                }
                if ($baris['peringkat_yoy'] !== null) {
                    $penilaian['tabel_yoy'][] = [
                        'nama' => $baris['nama'],
                        'peringkat' => $baris['peringkat_yoy'],
                        'rata' => $baris['rata_yoy'],
                        'status' => $baris['status_yoy'],
                        'peringkat_metrik' => $peringkat_metrik,
                    ];
                }

                $peringkat_metrik = [];
                foreach ($metrik_penilaian as $kunci => $label) {
                    $peringkat_metrik[$kunci] = $baris['metrik'][$kunci]['peringkat_mom'];
                }
                if ($baris['peringkat_mom'] !== null) {
                    $penilaian['tabel_mom'][] = [
                        'nama' => $baris['nama'],
                        'peringkat' => $baris['peringkat_mom'],
                        'rata' => $baris['rata_mom'],
                        'status' => $baris['status_mom'],
                        'peringkat_metrik' => $peringkat_metrik,
                    ];
                }
            }

            usort($daftar_penilaian, function ($a, $b) {
                if ($a['peringkat_yoy'] === null && $b['peringkat_yoy'] === null) {
                    return strcmp($a['nama'], $b['nama']);
                }
                if ($a['peringkat_yoy'] === null) {
                    return 1;
                }
                if ($b['peringkat_yoy'] === null) {
                    return -1;
                }
                return $a['peringkat_yoy'] - $b['peringkat_yoy'];
            });
            $penilaian['daftar'] = $daftar_penilaian;
            $penilaian['tersedia'] = true;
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
        $data['tampilkan_total'] = $semua_unit;
        $data['penilaian'] = $penilaian;
        return $data;
    }

    /** Periode YYYY-MM digeser sejumlah bulan ke belakang. */
    protected function geser_periode($periode, $bulan_mundur = 1)
    {
        $tahun = (int) substr($periode, 0, 4);
        $bulan = (int) substr($periode, 5, 2);
        $total = $tahun * 12 + ($bulan - 1) - (int) $bulan_mundur;
        $tahun_baru = (int) floor($total / 12);
        $bulan_baru = ($total % 12) + 1;
        return sprintf('%04d-%02d', $tahun_baru, $bulan_baru);
    }

    /** Perubahan nilai terhadap pembanding: selisih dan persentase. */
    protected function perubahan_pasangan($nilai, $pembanding)
    {
        $selisih = null;
        $persentase = null;
        if ($nilai !== null && $pembanding !== null) {
            $selisih = $nilai - $pembanding;
            if ($pembanding != 0.0) {
                $persentase = ($selisih / abs($pembanding)) * 100;
            }
        }

        return [
            'selisih' => $selisih,
            'persentase' => $persentase,
        ];
    }

    /** Peringkat 1 = nilai terbaik. Nilai sama mendapat peringkat sama. */
    protected function hitung_peringkat(array $nilai, $menurun = true)
    {
        if (count($nilai) === 0) {
            return [];
        }
        $urut = $nilai;
        if ($menurun) {
            arsort($urut);
        } else {
            asort($urut);
        }

        $peringkat = [];
        $posisi = 1;
        $nilai_sebelumnya = null;
        $nomor = 0;
        foreach ($urut as $id => $v) {
            $nomor++;
            if ($nilai_sebelumnya !== null && $v != $nilai_sebelumnya) {
                $posisi = $nomor;
            }
            $peringkat[$id] = $posisi;
            $nilai_sebelumnya = $v;
        }

        return $peringkat;
    }

    protected function format_nilai_metrik($metrik, $nilai)
    {
        if ($nilai === null) {
            return '-';
        }
        if ($metrik === 'pelanggan') {
            return number_format($nilai, 0, ',', '.');
        }
        if ($metrik === 'pendapatan') {
            return 'Rp ' . number_format($nilai, 0, ',', '.');
        }
        if ($metrik === 'pemakaian') {
            return number_format($nilai, 2, ',', '.') . ' m3';
        }
        return number_format($nilai, 2, ',', '.');
    }

    protected function kata_perubahan(array $perubahan)
    {
        if ($perubahan['selisih'] === null) {
            return 'belum ada data pembanding';
        }
        if ($perubahan['selisih'] == 0) {
            return 'tidak berubah';
        }
        $arah = $perubahan['selisih'] > 0 ? 'naik' : 'turun';
        if ($perubahan['persentase'] === null) {
            return $arah . ' (persentase tidak dapat dihitung karena nilai pembanding nol)';
        }
        return $arah . ' ' . number_format(abs($perubahan['persentase']), 2, ',', '.') . '%';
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

    protected function susun_data_per_upk($hanya_id = null)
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
            if ($hanya_id !== null && $id_upk !== (int) $hanya_id) {
                continue;
            }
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

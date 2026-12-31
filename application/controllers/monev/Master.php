<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Master extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        $this->load->model('model_monev_log');
        // Raport pengisian UPK juga dipakai SPI (role Publik) dan Langgan untuk memantau.
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'Langgan'], true)) {
            $this->pesan('<strong>Maaf,</strong> hanya Administrator, SPI, dan Langgan yang dapat mengakses menu master evaluasi.', 'danger');
            redirect('auth');
        }
    }

    /** Halaman master (ubah bobot/konfigurasi/periode) tetap hanya Administrator. */
    protected function wajib_admin()
    {
        if ($this->bagian() !== 'Administrator') {
            $this->pesan('<strong>Maaf,</strong> hanya Administrator yang dapat mengubah master evaluasi.', 'danger');
            redirect('monev/master/raport');
        }
    }

    public function index()
    {
        $this->wajib_admin();

        // Tampilkan jam log dalam WIB, bukan zona waktu default server.
        date_default_timezone_set('Asia/Jakarta');

        $tahun = (int) $this->input->get('tahun');
        if ($tahun <= 0) {
            $tahun = $this->model_monev->periode_default()['tahun'];
        }
        $data['tahun'] = $tahun;
        $data['indikator'] = $this->model_monev->indikator(false);
        $data['konfigurasi'] = $this->model_monev->konfigurasi();
        $data['periode'] = $this->model_monev->periode_list($tahun);
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['log'] = $this->model_monev_log->terakhir(15);
        $this->render('monev/view_master', $data, 'Master Evaluasi RKAP');
    }

    /**
     * Raport pengisian per UPK: siapa yang sudah input target/realisasi,
     * masih draft, menunggu review, disetujui, atau belum mengerjakan.
     */
    public function raport()
    {
        $this->load->model('model_monev_evaluasi');
        $this->load->model('model_monev_target');

        $periode = $this->model_monev->periode_default();
        $tahun = (int) $this->input->get('tahun');
        if ($tahun <= 0) {
            $tahun = $periode['tahun'];
        }
        $bulan = (int) $this->input->get('bulan');
        if ($bulan < 1 || $bulan > 12) {
            $bulan = $periode['bulan'];
        }
        $filter = (string) $this->input->get('status');

        $raport = $this->model_monev_evaluasi->raport_upk($tahun, $bulan);
        $baris = $this->urutkan_baris_upk($raport['baris']);
        if ($filter !== '') {
            $baris = array_values(array_filter($baris, function ($row) use ($filter) {
                return $row['status'] === $filter;
            }));
        }

        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['filter'] = $filter;
        $data['baris'] = $baris;
        $data['rekap'] = $raport['rekap'];
        $data['total_upk'] = $raport['total_upk'];
        $data['total_indikator'] = $raport['total_indikator'];
        $data['boleh_master'] = $this->bagian() === 'Administrator';
        $data['boleh_target'] = in_array($this->bagian(), ['Administrator', 'UPK'], true);
        $data['boleh_detail'] = in_array($this->bagian(), ['Administrator', 'Publik', 'UPK', 'Langgan'], true);
        $data['status_label'] = [
            'BELUM'     => ['Belum Mengisi', 'danger'],
            'TARGET'    => ['Target Saja', 'warning'],
            'DRAFT'     => ['Draft', 'secondary'],
            'REVISION'  => ['Revisi', 'warning'],
            'SUBMITTED' => ['Menunggu Review', 'info'],
            'APPROVED'  => ['Disetujui', 'success'],
        ];

        $this->render('monev/view_raport', $data, 'Raport Pengisian UPK');
    }

    /**
     * Urutan baris UPK di raport mengikuti urutan wilayah, bukan abjad.
     * UPK lain yang tidak ada di daftar ditaruh di belakang.
     */
    protected function urutan_upk()
    {
        return [
            'Bondowoso', 'Sukosari 1', 'Maesan', 'Tegalampel', 'Tapen',
            'Prajekan', 'Tlogosari', 'Wringin', 'Curahdami', 'Tamanan',
            'Tenggarang', 'Tamankrocok', 'Wonosari', 'Klabang', 'Sukosari 2',
        ];
    }

    protected function urutkan_baris_upk(array $baris)
    {
        $urutan = array_flip($this->urutan_upk());
        $posisi = function ($row) use ($urutan) {
            $nama = strtolower(trim((string) $row['nama_bagian']));
            foreach ($urutan as $nama_urutan => $indeks) {
                if (strtolower($nama_urutan) === $nama) {
                    return $indeks;
                }
            }
            return PHP_INT_MAX;
        };

        usort($baris, function ($a, $b) use ($posisi) {
            $beda = $posisi($a) - $posisi($b);
            if ($beda !== 0) {
                return $beda;
            }
            return strcasecmp((string) $a['nama_bagian'], (string) $b['nama_bagian']);
        });

        return $baris;
    }

    public function simpan_bobot()
    {
        $this->wajib_admin();
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/master');
        }
        $bobot = (array) $this->input->post('bobot');
        $total = 0;
        foreach ($bobot as $nilai) {
            $total += (float) $nilai;
        }
        if (abs($total - 100) > 0.01) {
            $this->pesan('Total bobot harus tepat 100%. Saat ini ' . number_format($total, 2, ',', '.') . '%.', 'danger');
            redirect('monev/master?tahun=' . (int) $this->input->post('tahun'));
        }
        $this->model_monev->simpan_bobot($bobot);
        $this->model_monev_log->catat('BOBOT', (int) $this->input->post('tahun'), 'Mengubah bobot indikator tahun ' . (int) $this->input->post('tahun') . '.');
        $this->pesan('Bobot indikator berhasil disimpan.', 'success');
        redirect('monev/master?tahun=' . (int) $this->input->post('tahun'));
    }

    public function simpan_konfigurasi()
    {
        $this->wajib_admin();
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/master');
        }
        $kunci = ['threshold_tercapai', 'threshold_perhatian', 'cap_capaian', 'total_toleransi', 'wajib_analisis'];
        $data = [];
        foreach ($kunci as $k) {
            $data[$k] = $this->input->post($k, true);
        }
        $this->model_monev->simpan_konfigurasi($data);
        $this->model_monev_log->catat('KONFIGURASI', (int) $this->input->post('tahun'), 'Mengubah konfigurasi penilaian tahun ' . (int) $this->input->post('tahun') . '.');
        $this->pesan('Konfigurasi penilaian berhasil disimpan.', 'success');
        redirect('monev/master?tahun=' . (int) $this->input->post('tahun'));
    }

    public function simpan_periode()
    {
        $this->wajib_admin();
        if ($this->input->method(true) !== 'POST') {
            redirect('monev/master');
        }
        $tahun = (int) $this->input->post('tahun');
        $bulan = (int) $this->input->post('bulan');
        $status = $this->input->post('status') === 'KUNCI' ? 'KUNCI' : 'BUKA';
        $this->model_monev->set_periode(
            $tahun,
            $bulan,
            $status,
            $this->session->userdata('nama_pengguna'),
            $this->input->post('keterangan', true)
        );
        $nama_bulan = $this->model_monev->nama_bulan();
        $this->model_monev_log->catat(
            'PERIODE',
            $tahun . '-' . $bulan,
            'Periode ' . (isset($nama_bulan[$bulan]) ? $nama_bulan[$bulan] : $bulan) . ' ' . $tahun . ' diubah menjadi ' . $status . '.'
        );
        $this->pesan('Status periode ' . $bulan . '/' . $tahun . ' diubah menjadi ' . $status . '.', 'success');
        redirect('monev/master?tahun=' . $tahun);
    }
}

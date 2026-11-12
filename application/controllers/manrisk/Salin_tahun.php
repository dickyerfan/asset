<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Salin Tahun (rollover) manrisk.
 *
 * Membuat kerangka siklus tahun baru dari tahun sebelumnya:
 * lingkup, objektif, register, relasi, appetite, dan target checklist.
 * Hasil analisa/evaluasi/perlakuan/monitoring tahun lama TIDAK disalin
 * sehingga tetap utuh sebagai histori.
 */
class Salin_tahun extends MY_Controller
{
    private $tujuan = 'manrisk/salin_tahun';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_mri_salin_tahun');
        $this->load->model('Model_mri_pengaturan');
    }

    /** Tolak bila bukan role lintas unit. */
    private function tolakAkses()
    {
        if ($this->aksesSemuaUnit()) {
            return false;
        }
        $this->pesan('Hanya Administrator, Keuangan, Publik, atau Auditor yang boleh menyalin tahun.', 'danger');
        redirect('manrisk/pengaturan');
        return true;
    }

    public function index()
    {
        if ($this->tolakAkses()) {
            return;
        }

        $dari = (int) $this->angka('dari');
        if ($dari <= 0) {
            $dari = $this->tahunAktif();
        }
        $ke = (int) $this->angka('ke');
        if ($ke <= 0) {
            $ke = $dari + 1;
        }

        $this->render('manrisk/view_salin_tahun', [
            'title'          => 'SALIN TAHUN MANAJEMEN RISIKO',
            'dari'           => $dari,
            'ke'             => $ke,
            'ringkasan_dari' => $this->Model_mri_salin_tahun->ringkasan($dari),
            'sudah_ada'      => $this->Model_mri_salin_tahun->sudahAdaData($ke),
            'ringkasan_ke'   => $this->Model_mri_salin_tahun->ringkasan($ke),
            'daftar_tahun'   => $this->daftarTahun($dari),
            'tahun_aktif'    => $this->Model_mri_pengaturan->getTahunAktif(),
        ]);
    }

    public function proses()
    {
        if (!$this->diposting()) {
            redirect($this->tujuan);
            return;
        }
        if ($this->tolakAkses()) {
            return;
        }

        $dari = (int) $this->input->post('dari', true);
        $ke   = (int) $this->input->post('ke', true);

        if ($dari < 2027 || $ke < 2027) {
            $this->pesan('Tahun sumber dan tujuan minimal <strong>2027</strong>.', 'warning');
            redirect($this->tujuan . '?dari=' . $dari . '&ke=' . $ke);
            return;
        }

        try {
            $hasil = $this->Model_mri_salin_tahun->salin($dari, $ke, [
                'kosongkan_target' => $this->input->post('kosongkan_target') !== null,
            ]);

            $aktif = $this->input->post('jadikan_aktif') !== null;
            if ($aktif) {
                $this->Model_mri_pengaturan->setTahunAktif($ke);
            }

            $kunciSumber = $this->input->post('kunci_sumber') !== null;
            if ($kunciSumber) {
                foreach ($this->Model_mri_pengaturan->getKunci($dari) as $k) {
                    $this->Model_mri_pengaturan->setKunci($k->kode_kunci, 1, $dari);
                }
            }

            $this->pesan(
                '<strong>Berhasil menyalin tahun ' . $dari . ' ke ' . $ke . '.</strong><br>'
                . 'Lingkup: ' . $hasil['lingkup']
                . ' &middot; Objektif: ' . $hasil['objektif']
                . ' &middot; Register: ' . $hasil['register']
                . '<br>Relasi objektif: ' . $hasil['relasi_objektif']
                . ' &middot; Relasi proses: ' . $hasil['relasi_proses']
                . ' &middot; Appetite: ' . $hasil['appetite']
                . ' &middot; Target checklist: ' . $hasil['checklist_target']
                . ($aktif ? '<br>Tahun aktif kini <strong>' . $ke . '</strong>.' : '')
                . ($kunciSumber ? '<br>Transaksi tahun <strong>' . $dari . '</strong> dikunci.' : '')
                . '<br><em>Analisa, evaluasi, perlakuan, dan monitoring tahun ' . $dari . ' tidak disalin.</em>'
            );

            redirect('manrisk/pengaturan?tahun=' . ($aktif ? $ke : $dari));
        } catch (RuntimeException $e) {
            $this->pesan('<strong>Gagal menyalin tahun.</strong> ' . html_escape($e->getMessage()), 'danger');
            redirect($this->tujuan . '?dari=' . $dari . '&ke=' . $ke);
        } catch (Throwable $e) {
            $this->pesan('<strong>Gagal menyalin tahun.</strong> ' . html_escape($e->getMessage()), 'danger');
            redirect($this->tujuan . '?dari=' . $dari . '&ke=' . $ke);
        }
    }
}

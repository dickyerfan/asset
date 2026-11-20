<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Referensi tarif penyusutan.
 *
 * Halaman ini hanya mengatur saran umur/tarif/metode. Perhitungan laporan
 * tetap memakai nilai yang tersimpan pada masing-masing aset.
 */
class Referensi extends Asset_baru_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_referensi_baru');
    }

    public function index()
    {
        $data = array(
            'tarif'      => $this->Model_referensi_baru->daftar_tarif(false),
            'pasangan'   => $this->Model_referensi_baru->pasangan_kelompok(),
            'peta'       => $this->Model_referensi_baru->peta_kelompok(),
            'boleh_ubah' => $this->boleh_ubah(),
        );

        $this->render('asset_baru/view_referensi', $data, 'Referensi Tarif');
    }

    /* ------------------------------------------------------------------
     * Simpan klasifikasi
     * ---------------------------------------------------------------- */

    public function simpan_tarif()
    {
        $this->wajib_ubah('asset_baru/referensi');

        if (!$this->diposting()) {
            redirect('asset_baru/referensi');
        }

        $masuk = $this->input->post('tarif');
        if (!is_array($masuk) || empty($masuk)) {
            $this->pesan('Tidak ada data referensi yang dikirim.', 'danger');
            redirect('asset_baru/referensi');
        }

        $bersih = array();
        $salah = array();

        foreach ($masuk as $id => $r) {
            $id = (int) $id;
            if ($id <= 0 || !is_array($r)) {
                continue;
            }

            $umur = (int) (isset($r['umur']) ? $r['umur'] : 0);
            $gl = ab_angka_masuk(isset($r['tarif_gl']) ? $r['tarif_gl'] : 0);
            $sm_teks = trim((string) (isset($r['tarif_sm']) ? $r['tarif_sm'] : ''));
            $sm = $sm_teks === '' ? null : ab_angka_masuk($sm_teks);
            $metode = strtoupper(trim((string) (isset($r['metode']) ? $r['metode'] : 'GL')));
            $keterangan = trim((string) (isset($r['keterangan']) ? $r['keterangan'] : ''));
            $aktif = !empty($r['aktif']) ? 1 : 0;

            if ($umur < 0 || $umur > 100) {
                $salah[] = 'Masa manfaat harus antara 0 dan 100 tahun.';
            }
            if ($gl < 0 || $gl > 100) {
                $salah[] = 'Tarif GL harus antara 0 dan 100.';
            }
            if ($sm !== null && ($sm < 0 || $sm > 100)) {
                $salah[] = 'Tarif SM harus antara 0 dan 100.';
            }
            if (!in_array($metode, array('GL', 'SM', 'TIDAK'), true)) {
                $salah[] = 'Metode hanya boleh GL, SM, atau TIDAK.';
            }
            if (strlen($keterangan) > 255) {
                $salah[] = 'Keterangan terlalu panjang (maksimal 255 karakter).';
            }

            $bersih[$id] = array(
                'umur'       => $umur,
                'tarif_gl'   => $gl,
                'tarif_sm'   => $sm,
                'metode'     => $metode,
                'keterangan' => $keterangan === '' ? null : $keterangan,
                'aktif'      => $aktif,
            );
        }

        if (!empty($salah)) {
            $this->pesan(implode('<br>', array_unique($salah)), 'danger');
            redirect('asset_baru/referensi');
        }

        $this->Model_referensi_baru->simpan_tarif($bersih);
        $this->catat_log('UBAH', null, 'Referensi tarif: klasifikasi penyusutan');
        $this->pesan('Referensi klasifikasi tarif berhasil disimpan.');

        redirect('asset_baru/referensi');
    }

    /* ------------------------------------------------------------------
     * Simpan default per kelompok
     * ---------------------------------------------------------------- */

    public function simpan_kelompok()
    {
        $this->wajib_ubah('asset_baru/referensi');

        if (!$this->diposting()) {
            redirect('asset_baru/referensi');
        }

        $masuk = $this->input->post('peta');
        if (!is_array($masuk)) {
            $this->pesan('Tidak ada data pemetaan yang dikirim.', 'danger');
            redirect('asset_baru/referensi');
        }

        $golongan = $this->input->post('peta_golongan');
        $kelompok = $this->input->post('peta_kelompok');

        if (!is_array($golongan) || !is_array($kelompok)) {
            $this->pesan('Data pemetaan tidak lengkap.', 'danger');
            redirect('asset_baru/referensi');
        }

        // Daftar pasangan yang sah, diambil dari data aset. Ini mencegah
        // pengiriman golongan/kelompok sembarang lewat POST.
        $pasangan_sah = array();
        foreach ($this->Model_referensi_baru->pasangan_kelompok() as $p) {
            $pasangan_sah[$p->golongan . '|' . $p->kelompok] = true;
        }

        $id_sah = array();
        foreach ($this->Model_referensi_baru->daftar_tarif(false) as $t) {
            $id_sah[] = (int) $t->id_tarif;
        }

        $bersih = array();
        foreach ($masuk as $i => $nilai) {
            $i = (int) $i;
            $g = isset($golongan[$i]) ? trim((string) $golongan[$i]) : '';
            $k = isset($kelompok[$i]) ? trim((string) $kelompok[$i]) : '';

            if ($g === '' || $k === '' || !isset($pasangan_sah[$g . '|' . $k])) {
                continue;
            }

            $id = (int) $nilai;
            if ($id > 0 && !in_array($id, $id_sah, true)) {
                $id = 0;
            }

            $bersih[] = array(
                'golongan' => $g,
                'kelompok' => $k,
                'id_tarif' => $id > 0 ? $id : null,
            );
        }

        if (empty($bersih)) {
            $this->pesan('Tidak ada pasangan kelompok yang bisa disimpan.', 'danger');
            redirect('asset_baru/referensi');
        }

        $this->Model_referensi_baru->simpan_peta($bersih);
        $this->catat_log('UBAH', null, 'Referensi tarif: default per kelompok');
        $this->pesan('Klasifikasi default per kelompok berhasil disimpan.');

        redirect('asset_baru/referensi');
    }
}

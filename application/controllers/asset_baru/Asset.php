<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Daftar dan pemeliharaan data induk aset tetap.
 */
class Asset extends Asset_baru_Controller
{
    /** Batas baris untuk satu berkas PDF. */
    const BATAS_CETAK = 900;

    /** id yang sedang disunting, dipakai aturan kode unik. */
    private $id_sunting = 0;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_asset_baru');
        $this->load->model('Model_referensi_baru');
        $this->load->library('form_validation');
    }

    /* ------------------------------------------------------------------
     * Daftar
     * ---------------------------------------------------------------- */

    public function index()
    {
        $filter = array(
            'cari'     => $this->teks('cari'),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'metode'   => $this->teks('metode'),
            'status'   => $this->teks('status'),
        );

        $daftar = $this->Model_asset_baru->semua($filter);

        // Ringkasan di kepala halaman mengikuti hasil filter yang tampil,
        // bukan total seluruh aset.
        $hp_tampil = 0;
        foreach ($daftar as $a) {
            $hp_tampil += (float) $a->harga_perolehan;
        }

        $data = array(
            'filter'     => $filter,
            'daftar'     => $daftar,
            'ringkasan_tampil' => array(
                'jumlah' => count($daftar),
                'hp'     => $hp_tampil,
            ),
            'golongan'   => $this->Model_asset_baru->daftar_golongan(),
            // Kelompok hanya ditampilkan bila golongan sudah dipilih,
            // supaya daftar pilihan tidak terlalu panjang.
            'kelompok'   => $filter['golongan'] === ''
                ? array()
                : $this->Model_asset_baru->daftar_kelompok($filter['golongan']),
            'upk'        => $this->Model_asset_baru->daftar_upk(),
            'metode'     => $this->Model_asset_baru->daftar_metode(),
            'boleh_ubah' => $this->boleh_ubah(),
            'boleh_hapus' => $this->boleh_hapus(),
        );

        $data['boleh_cetak'] = $this->boleh_cetak($filter, count($data['daftar']));
        $data['batas_cetak'] = self::BATAS_CETAK;

        $this->render('asset_baru/view_asset', $data, 'Daftar Aset Tetap');
    }

    /**
     * Cetak daftar aset sesuai saringan yang sedang dipakai.
     */
    public function cetak()
    {
        $filter = array(
            'cari'     => $this->teks('cari'),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'metode'   => $this->teks('metode'),
            'status'   => $this->teks('status'),
        );

        $daftar = $this->Model_asset_baru->semua($filter);

        // Dompdf tidak sanggup memuat ribuan baris. Pengguna diarahkan
        // menyaring lebih dulu, sama seperti menu Penyusutan.
        if (!$this->boleh_cetak($filter, count($daftar))) {
            $this->pesan(
                'Cetak daftar aset dibatasi <strong>' . self::BATAS_CETAK . '</strong> baris.'
                    . ' Pilih golongan, kelompok, UPK, atau kata kunci lebih dulu'
                    . ' (sekarang <strong>' . number_format(count($daftar), 0, ',', '.') . '</strong> baris).',
                'warning'
            );
            redirect('asset_baru/asset?' . $this->kueri($filter));
        }

        $data = array(
            'tahun_lap' => $this->tahun_lap,
            'filter'    => $filter,
            'daftar'    => $daftar,
            'ringkasan' => $this->Model_asset_baru->ringkasan(),
            'subjudul'  => $this->subjudul($filter),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'daftar_aset_' . (int) $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_asset_pdf', $data);
    }

    /* ------------------------------------------------------------------
     * Penambahan TAHUN
     * ---------------------------------------------------------------- */

    public function asset_tambah_tahun()
    {
        // Bila parameter bulan tidak dikirim sama sekali, tampilkan bulan
        // berjalan. Parameter bulan= (kosong) tetap berarti "Semua Bulan".
        $bulan_get = $this->input->get('bulan', true);

        $filter = array(
            'cari'     => $this->teks('cari'),
            'bulan'    => $bulan_get === null ? date('m') : trim((string) $bulan_get),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'tahun'    => (int) $this->teks('tahun', $this->tahun_lap),
        );

        // Penambahan = aset dengan tanggal perolehan pada tahun terpilih.
        if ($filter['tahun'] > 0) {
            $this->db->where('YEAR(tanggal)', $filter['tahun']);
        }

        if ($filter['bulan'] !== '') {
            $this->db->where('MONTH(tanggal)', (int) $filter['bulan']);
        }

        // Apply golongan filter if specified
        if (!empty($filter['golongan'])) {
            $this->db->where('golongan', $filter['golongan']);
        }

        // Apply kelompok/UPK filter if specified
        if (!empty($filter['kelompok'])) {
            $this->db->where('kelompok', $filter['kelompok']);
        }

        // Apply UPK filter if specified
        if (!empty($filter['upk'])) {
            $this->db->where('upk', $filter['upk']);
        }

        $daftar = $this->db->from('asset_baru_master')
            ->group_start()
            ->like('kode_asset', $filter['cari'])
            ->or_like('nama_asset', $filter['cari'])
            ->group_end()
            ->order_by('CAST(SUBSTRING(kode_asset, 5) AS UNSIGNED)', 'ASC', false)
            ->get()->result();

        // Ringkasan di kepala halaman mengikuti hasil filter yang tampil,
        // bukan total seluruh aset.
        $hp_tampil = 0;
        foreach ($daftar as $a) {
            $hp_tampil += (float) $a->harga_perolehan;
        }

        $data = array(
            'filter'     => $filter,
            'daftar'     => $daftar,
            'ringkasan_tampil' => array(
                'jumlah' => count($daftar),
                'hp'     => $hp_tampil,
            ),
            'golongan'   => $this->Model_asset_baru->daftar_golongan(),
            // Kelompok hanya ditampilkan bila golongan sudah dipilih,
            // supaya daftar pilihan tidak terlalu panjang.
            'kelompok'   => $filter['golongan'] === ''
                ? array()
                : $this->Model_asset_baru->daftar_kelompok($filter['golongan']),
            'upk'        => $this->Model_asset_baru->daftar_upk(),
            'metode'     => $this->Model_asset_baru->daftar_metode(),
            'boleh_ubah' => $this->boleh_ubah(),
            'boleh_hapus' => $this->boleh_hapus(),
        );

        $data['boleh_cetak'] = $this->boleh_cetak($filter, count($data['daftar']));
        $data['batas_cetak'] = self::BATAS_CETAK;

        $this->render('asset_baru/asset_tambah_tahun', $data, 'Penambahan Aset TAHUN');
    }

    /**
     * Cetak penambahan aset per tahun
     */
    public function asset_tambah_cetak()
    {
        // Samakan default dengan halaman tampilan: bulan berjalan bila
        // parameter bulan tidak dikirim, "Semua Bulan" bila bulan= kosong.
        $bulan_get = $this->input->get('bulan', true);

        $filter = array(
            'cari'     => $this->teks('cari'),
            'bulan'    => $bulan_get === null ? date('m') : trim((string) $bulan_get),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'tahun'    => (int) $this->teks('tahun', $this->tahun_lap),
        );

        // Penambahan = aset dengan tanggal perolehan pada tahun terpilih.
        if ($filter['tahun'] > 0) {
            $this->db->where('YEAR(tanggal)', $filter['tahun']);
        }

        if ($filter['bulan'] !== '') {
            $this->db->where('MONTH(tanggal)', (int) $filter['bulan']);
        }

        // Apply golongan filter if specified
        if (!empty($filter['golongan'])) {
            $this->db->where('golongan', $filter['golongan']);
        }

        // Apply kelompok/UPK filter if specified
        if (!empty($filter['kelompok'])) {
            $this->db->where('kelompok', $filter['kelompok']);
        }

        // Apply UPK filter if specified
        if (!empty($filter['upk'])) {
            $this->db->where('upk', $filter['upk']);
        }

        $daftar = $this->db->from('asset_baru_master')
            ->group_start()
            ->like('kode_asset', $filter['cari'])
            ->or_like('nama_asset', $filter['cari'])
            ->group_end()
            ->order_by('CAST(SUBSTRING(kode_asset, 5) AS UNSIGNED)', 'ASC', false)
            ->get()->result();

        // Dompdf tidak sanggup memuat ribuan baris.
        if (!$this->boleh_cetak($filter, count($daftar))) {
            $this->pesan(
                'Cetak daftar aset penambahan dibatasi <strong>' . self::BATAS_CETAK . '</strong> baris.'
                    . ' Pilih golongan, kelompok, UPK, atau kata kunci lebih dulu'
                    . ' (sekarang <strong>' . number_format(count($daftar), 0, ',', '.') . '</strong> baris).',
                'warning'
            );
            redirect('asset_baru/asset/asset_tambah_tahun?' . $this->kueri($filter));
        }

        $nama_bulan = array(
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        );
        $periode = 'TAHUN ' . (int) $filter['tahun'];
        $bulan_cetak = (int) $filter['bulan'];
        if ($bulan_cetak > 0 && isset($nama_bulan[$bulan_cetak])) {
            $periode = 'BULAN ' . strtoupper($nama_bulan[$bulan_cetak]) . ' ' . (int) $filter['tahun'];
        }

        $data = array(
            'tahun_lap' => $this->tahun_lap,
            'filter'    => $filter,
            'daftar'    => $daftar,
            'ringkasan' => $this->Model_asset_baru->ringkasan(),
            'subjudul'  => $this->subjudul($filter),
            'judul_laporan'   => 'DAFTAR PENAMBAHAN ASET TETAP',
            'periode_laporan' => $periode,
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'daftar_aset_penambahan_' . (int) $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_asset_pdf', $data);
    }

    /**
     * Pengurangan TAHUN
     * ---------------------------------------------------------------- */

    public function asset_kurang_tahun()
    {
        $filter = array(
            'cari'     => $this->teks('cari'),
            'bulan'    => $this->teks('bulan'),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'tahun'    => (int) $this->teks('tahun', $this->tahun_lap),
        );

        // Pengurangan = aset yang Tanggal Hapus / Lepas-nya jatuh pada tahun terpilih.
        if ($filter['tahun'] > 0) {
            $this->db->where('YEAR(tanggal_hapus)', $filter['tahun']);
        }

        if ($filter['bulan'] !== '') {
            $this->db->where('MONTH(tanggal_hapus)', (int) $filter['bulan']);
        }

        // Apply golongan filter if specified
        if (!empty($filter['golongan'])) {
            $this->db->where('golongan', $filter['golongan']);
        }

        // Apply kelompok/UPK filter if specified
        if (!empty($filter['kelompok'])) {
            $this->db->where('kelompok', $filter['kelompok']);
        }

        // Apply UPK filter if specified
        if (!empty($filter['upk'])) {
            $this->db->where('upk', $filter['upk']);
        }

        $daftar = $this->db->from('asset_baru_master')
            ->group_start()
            ->like('kode_asset', $filter['cari'])
            ->or_like('nama_asset', $filter['cari'])
            ->group_end()
            ->order_by('CAST(SUBSTRING(kode_asset, 5) AS UNSIGNED)', 'ASC', false)
            ->get()->result();

        // Ringkasan di kepala halaman mengikuti hasil filter yang tampil,
        // bukan total seluruh aset.
        $hp_tampil = 0;
        foreach ($daftar as $a) {
            $hp_tampil += (float) $a->harga_perolehan;
        }

        $data = array(
            'filter'     => $filter,
            'daftar'     => $daftar,
            'ringkasan_tampil' => array(
                'jumlah' => count($daftar),
                'hp'     => $hp_tampil,
            ),
            'golongan'   => $this->Model_asset_baru->daftar_golongan(),
            // Kelompok hanya ditampilkan bila golongan sudah dipilih,
            // supaya daftar pilihan tidak terlalu panjang.
            'kelompok'   => $filter['golongan'] === ''
                ? array()
                : $this->Model_asset_baru->daftar_kelompok($filter['golongan']),
            'upk'        => $this->Model_asset_baru->daftar_upk(),
            'metode'     => $this->Model_asset_baru->daftar_metode(),
            'boleh_ubah' => $this->boleh_ubah(),
            'boleh_hapus' => $this->boleh_hapus(),
        );

        $data['boleh_cetak'] = $this->boleh_cetak($filter, count($data['daftar']));
        $data['batas_cetak'] = self::BATAS_CETAK;

        $this->render('asset_baru/asset_kurang_tahun', $data, 'Pengurangan Aset TAHUN');
    }

    /**
     * Cetak pengurangan aset per tahun
     */
    public function asset_kurang_cetak()
    {
        $filter = array(
            'cari'     => $this->teks('cari'),
            'bulan'    => $this->teks('bulan'),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'tahun'    => (int) $this->teks('tahun', $this->tahun_lap),
        );

        // Pengurangan = aset yang Tanggal Hapus / Lepas-nya jatuh pada tahun terpilih.
        if ($filter['tahun'] > 0) {
            $this->db->where('YEAR(tanggal_hapus)', $filter['tahun']);
        }

        if ($filter['bulan'] !== '') {
            $this->db->where('MONTH(tanggal_hapus)', (int) $filter['bulan']);
        }

        // Apply golongan filter if specified
        if (!empty($filter['golongan'])) {
            $this->db->where('golongan', $filter['golongan']);
        }

        // Apply kelompok/UPK filter if specified
        if (!empty($filter['kelompok'])) {
            $this->db->where('kelompok', $filter['kelompok']);
        }

        // Apply UPK filter if specified
        if (!empty($filter['upk'])) {
            $this->db->where('upk', $filter['upk']);
        }

        $daftar = $this->db->from('asset_baru_master')
            ->group_start()
            ->like('kode_asset', $filter['cari'])
            ->or_like('nama_asset', $filter['cari'])
            ->group_end()
            ->order_by('CAST(SUBSTRING(kode_asset, 5) AS UNSIGNED)', 'ASC', false)
            ->get()->result();

        // Dompdf tidak sanggup memuat ribuan baris.
        if (!$this->boleh_cetak($filter, count($daftar))) {
            $this->pesan(
                'Cetak daftar aset pengurangan dibatasi <strong>' . self::BATAS_CETAK . '</strong> baris.'
                    . ' Pilih golongan, kelompok, UPK, atau kata kunci lebih dulu'
                    . ' (sekarang <strong>' . number_format(count($daftar), 0, ',', '.') . '</strong> baris).',
                'warning'
            );
            redirect('asset_baru/asset/asset_kurang_tahun?' . $this->kueri($filter));
        }

        $data = array(
            'tahun_lap' => $this->tahun_lap,
            'filter'    => $filter,
            'daftar'    => $daftar,
            'ringkasan' => $this->Model_asset_baru->ringkasan(),
            'subjudul'  => $this->subjudul($filter),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'daftar_aset_pengurangan_' . (int) $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_asset_pdf', $data);
    }

    /* ------------------------------------------------------------------
     * Bantuan cetak
     * ---------------------------------------------------------------- */

    /**
     * Cetak hanya boleh bila ada saringan dan jumlah baris masih wajar,
     * supaya berkas PDF tidak gagal dibuat.
     */
    private function boleh_cetak($filter, $jumlah)
    {
        $ada_saringan = false;
        foreach ($filter as $nilai) {
            if ($nilai !== '' && $nilai !== null) {
                $ada_saringan = true;
                break;
            }
        }

        return $ada_saringan && $jumlah > 0 && $jumlah <= self::BATAS_CETAK;
    }

    /** Keterangan saringan yang ikut tercetak. */
    private function subjudul($filter)
    {
        $bagian = array();

        // Sebagian pemanggil (mis. daftar aset) tidak mengirim semua kunci
        // saringan, jadi setiap kunci diperiksa dengan empty() agar tidak
        // muncul notice/warning PHP yang bisa merusak berkas PDF.
        if (!empty($filter['cari'])) {
            $bagian[] = 'Pencarian: "' . $filter['cari'] . '"';
        }
        if (!empty($filter['golongan'])) {
            $bagian[] = 'Golongan: ' . $filter['golongan'];
        }
        if (!empty($filter['kelompok'])) {
            $bagian[] = 'Kelompok: ' . $filter['kelompok'];
        }
        if (!empty($filter['upk'])) {
            $bagian[] = 'UPK: ' . $filter['upk'];
        }
        if (!empty($filter['metode'])) {
            $bagian[] = 'Metode: ' . $filter['metode'];
        }
        if (!empty($filter['status'])) {
            $bagian[] = 'Status: ' . $filter['status'];
        }

        return implode('   |   ', $bagian);
    }

    /** Query string saringan, untuk redirect balik. */
    private function kueri($filter)
    {
        $isi = array_filter($filter, function ($v) {
            return $v !== '' && $v !== null;
        });

        return http_build_query($isi);
    }

    /* ------------------------------------------------------------------
     * Tambah
     * ---------------------------------------------------------------- */

    public function tambah()
    {
        $this->wajib_ubah('asset_baru/asset');

        $data = $this->data_form(
            $this->contoh(),
            'Tambah Aset Tetap',
            base_url('asset_baru/asset/simpan')
        );

        $this->render('asset_baru/view_asset_form', $data, 'Tambah Aset Tetap');
    }

    public function simpan()
    {
        $this->wajib_ubah('asset_baru/asset');

        if (!$this->diposting()) {
            redirect('asset_baru/asset');
        }

        $this->id_sunting = 0;

        if ($this->validasi() !== true) {
            $this->pesan(validation_errors(), 'danger');
            $data = $this->data_form(
                $this->contoh(True),
                'Tambah Aset Tetap',
                base_url('asset_baru/asset/simpan')
            );
            $this->render('asset_baru/view_asset_form', $data, 'Tambah Aset Tetap');

            return;
        }

        $data = $this->data_masuk();
        $id = $this->Model_asset_baru->simpan($data, null);

        $this->catat_log('TAMBAH', $id, 'Aset ' . $data['kode_asset'] . ' - ' . $data['nama_asset']);
        $this->pesan('Aset <strong>' . html_escape($data['kode_asset']) . '</strong> berhasil disimpan.');
        redirect('asset_baru/asset');
    }

    /* ------------------------------------------------------------------
     * Sunting
     * ---------------------------------------------------------------- */

    public function edit($id = 0)
    {
        $this->wajib_ubah('asset_baru/asset');

        $aset = $this->Model_asset_baru->get($id);
        if (!$aset) {
            $this->pesan('Aset tidak ditemukan.', 'danger');
            redirect('asset_baru/asset');
        }

        $data = $this->data_form(
            $aset,
            'Sunting Aset Tetap',
            base_url('asset_baru/asset/update/' . (int) $aset->id_asset)
        );

        $this->render('asset_baru/view_asset_form', $data, 'Sunting Aset Tetap');
    }

    public function update($id = 0)
    {
        $this->wajib_ubah('asset_baru/asset');

        if (!$this->diposting()) {
            redirect('asset_baru/asset');
        }

        $aset = $this->Model_asset_baru->get($id);
        if (!$aset) {
            $this->pesan('Aset tidak ditemukan.', 'danger');
            redirect('asset_baru/asset');
        }

        $this->id_sunting = (int) $aset->id_asset;

        if ($this->validasi() !== true) {
            $this->pesan(validation_errors(), 'danger');
            $data = $this->data_form(
                $this->contoh(True),
                'Sunting Aset Tetap',
                base_url('asset_baru/asset/update/' . (int) $aset->id_asset)
            );
            $this->render('asset_baru/view_asset_form', $data, 'Sunting Aset Tetap');

            return;
        }

        $data = $this->data_masuk();
        $this->Model_asset_baru->simpan($data, $aset->id_asset);

        $this->catat_log('UBAH', $aset->id_asset, 'Aset ' . $data['kode_asset'] . ' - ' . $data['nama_asset']);
        $this->pesan('Perubahan aset <strong>' . html_escape($data['kode_asset']) . '</strong> disimpan.');
        redirect('asset_baru/asset');
    }

    /* ------------------------------------------------------------------
     * Hapus & rincian
     * ---------------------------------------------------------------- */

    public function hapus($id = 0)
    {
        $this->wajib_hapus('asset_baru/asset');

        $aset = $this->Model_asset_baru->get($id);
        if (!$aset) {
            $this->pesan('Aset tidak ditemukan.', 'danger');
            redirect('asset_baru/asset');
        }

        $this->Model_asset_baru->hapus($aset->id_asset);
        $this->catat_log('HAPUS', $aset->id_asset, 'Aset ' . $aset->kode_asset . ' - ' . $aset->nama_asset);

        $this->pesan('Aset <strong>' . html_escape($aset->kode_asset) . '</strong> dihapus.', 'warning');
        redirect('asset_baru/asset');
    }

    public function detail($id = 0)
    {
        $aset = $this->Model_asset_baru->get($id);
        if (!$aset) {
            $this->pesan('Aset tidak ditemukan.', 'danger');
            redirect('asset_baru/asset');
        }

        $this->load->library('penyusutan_engine');

        $tahun_akhir = max((int) $this->tahun_lap + 1, (int) date('Y') + 1);
        $riwayat = array();

        for ($t = 2025; $t <= $tahun_akhir; $t++) {
            $rows = $this->penyusutan_engine->hitung($t);
            if (isset($rows[(int) $aset->id_asset])) {
                $riwayat[$t] = $rows[(int) $aset->id_asset];
            }
        }

        $data = array(
            'aset'    => $aset,
            'riwayat' => $riwayat,
        );

        $this->render('asset_baru/view_asset_detail', $data, 'Rincian Aset');
    }

    /* ------------------------------------------------------------------
     * Validasi
     * ---------------------------------------------------------------- */

    private function validasi()
    {
        $this->form_validation->set_error_delimiters('<div>&bull; ', '</div>');

        $this->form_validation->set_message('required', '%s masih kosong.');
        $this->form_validation->set_message('integer', '%s harus berupa angka bulat.');
        $this->form_validation->set_message('max_length', '%s terlalu panjang.');
        $this->form_validation->set_message('greater_than_equal_to', '%s tidak boleh negatif.');
        $this->form_validation->set_message('in_list', '%s tidak dikenal.');

        $this->form_validation->set_rules('kode_asset', 'Kode Aset', 'trim|required|callback_cek_kode');
        $this->form_validation->set_rules('nama_asset', 'Nama Aset', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('golongan', 'Golongan', 'trim|required');
        $this->form_validation->set_rules('upk', 'UPK', 'trim|required');
        $this->form_validation->set_rules('tanggal', 'Tanggal Perolehan', 'trim|required|callback_cek_tanggal');
        $this->form_validation->set_rules('harga_perolehan', 'Harga Perolehan', 'trim|required|callback_cek_angka');
        $this->form_validation->set_rules('umur', 'Umur', 'trim|required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('tarif', 'Tarif', 'trim|required|callback_cek_tarif');
        $this->form_validation->set_rules('metode', 'Metode', 'trim|required|in_list[GL,SM,TIDAK]');
        $this->form_validation->set_rules('tanggal_hapus', 'Tanggal Hapus', 'trim|callback_cek_tanggal_hapus');

        return $this->form_validation->run();
    }

    public function cek_kode($kode)
    {
        $kode = trim((string) $kode);
        if ($kode === '') {
            return true;
        }

        $ada = $this->Model_asset_baru->get_by_kode($kode);
        if ($ada && (int) $ada->id_asset !== (int) $this->id_sunting) {
            $this->form_validation->set_message('cek_kode', 'Kode aset <strong>%s</strong> sudah dipakai.');

            return false;
        }

        return true;
    }

    public function cek_tanggal($teks)
    {
        if ($teks === '' || $teks === null) {
            return true;
        }

        if (strtotime((string) $teks) === false) {
            $this->form_validation->set_message('cek_tanggal', 'Tanggal <strong>%s</strong> tidak sah.');

            return false;
        }

        return true;
    }

    public function cek_tanggal_hapus($teks)
    {
        if ($teks === '' || $teks === null) {
            return true;
        }

        if (!$this->cek_tanggal($teks)) {
            $this->form_validation->set_message('cek_tanggal_hapus', 'Tanggal hapus tidak sah.');

            return false;
        }

        $perolehan = strtotime((string) $this->input->post('tanggal'));
        if ($perolehan !== false && strtotime((string) $teks) < $perolehan) {
            $this->form_validation->set_message('cek_tanggal_hapus', 'Tanggal hapus tidak boleh sebelum tanggal perolehan.');

            return false;
        }

        return true;
    }

    public function cek_angka($teks)
    {
        if (ab_angka_masuk($teks) < 0) {
            $this->form_validation->set_message('cek_angka', 'Nilai <strong>%s</strong> tidak boleh negatif.');

            return false;
        }

        return true;
    }

    public function cek_tarif($teks)
    {
        $nilai = ab_angka_masuk($teks);
        if ($nilai < 0 || $nilai > 100) {
            $this->form_validation->set_message('cek_tarif', 'Nilai <strong>%s</strong> harus antara 0 dan 100.');

            return false;
        }

        return true;
    }

    /* ------------------------------------------------------------------
     * Bantuan
     * ---------------------------------------------------------------- */

    private function data_form($aset, $judul, $aksi)
    {
        $daftar_tarif = $this->Model_referensi_baru->daftar_tarif(true);

        // Klasifikasi awal: pakai pilihan yang baru dikirim (saat validasi
        // gagal), atau cocokkan dengan umur/tarif/metode aset yang disunting.
        $klasifikasi = (isset($aset->klasifikasi) && $aset->klasifikasi !== '')
            ? (int) $aset->klasifikasi
            : 0;
        if ($klasifikasi <= 0 && isset($aset->id_asset) && (int) $aset->id_asset > 0) {
            $cocok = $this->Model_referensi_baru->cocokkan(
                $aset->umur,
                $aset->tarif,
                $aset->metode
            );
            $klasifikasi = $cocok === null ? 0 : (int) $cocok;
        }

        $tarif_js = array();
        foreach ($daftar_tarif as $t) {
            $tarif_js[(int) $t->id_tarif] = array(
                'nama'   => $t->klasifikasi,
                'umur'   => (int) $t->umur,
                'gl'     => (float) $t->tarif_gl,
                'sm'     => $t->tarif_sm === null ? null : (float) $t->tarif_sm,
                'metode' => strtoupper((string) $t->metode),
            );
        }

        return array(
            'aset'          => $aset,
            'golongan'      => $this->Model_asset_baru->daftar_golongan(),
            'upk'           => $this->Model_asset_baru->daftar_upk(),
            'peta_kelompok' => $this->Model_asset_baru->peta_kelompok(),
            'metode'        => $this->Model_asset_baru->daftar_metode(),
            'kode_baru'     => $this->Model_asset_baru->kode_baru(),
            'judul_form'    => $judul,
            'aksi'          => $aksi,
            'boleh_ubah'    => true,
            'tarif'         => $daftar_tarif,
            'tarif_js'      => $tarif_js,
            'peta_tarif'    => $this->Model_referensi_baru->peta_kelompok(),
            'klasifikasi_terpilih' => $klasifikasi,
        );
    }

    private function data_masuk()
    {
        $tanggal_hapus = $this->teks('tanggal_hapus');

        return array(
            'kode_asset'      => $this->teks('kode_asset'),
            'nama_asset'      => $this->teks('nama_asset'),
            'golongan'        => $this->teks('golongan'),
            'kelompok'        => $this->teks('kelompok'),
            'upk'             => $this->teks('upk'),
            'tanggal'         => $this->teks('tanggal'),
            'harga_perolehan' => ab_angka_masuk($this->teks('harga_perolehan')),
            'umur'            => (int) $this->teks('umur'),
            'tarif'           => ab_angka_masuk($this->teks('tarif')),
            'metode'          => strtoupper($this->teks('metode')),
            'tanggal_hapus'   => $tanggal_hapus === '' ? null : $tanggal_hapus,
            'nilai_jual'      => ab_angka_masuk($this->teks('nilai_jual')),
            'keterangan'      => $this->teks('keterangan'),
        );
    }

    /**
     * Nilai awal form. Bila $dari_post = true, isian yang baru dikirim
     * dipakai kembali supaya pengguna tidak perlu mengetik ulang.
     */
    private function contoh($dari_post = false)
    {
        $awal = array(
            'id_asset'        => 0,
            'kode_asset'      => '',
            'nama_asset'      => '',
            'golongan'        => '',
            'kelompok'        => '',
            'upk'             => 'Pusat/Bondowoso',
            'tanggal'         => date('Y-m-d'),
            'harga_perolehan' => '',
            'umur'            => 0,
            'tarif'           => '',
            'metode'          => 'SM',
            'tanggal_hapus'   => '',
            'nilai_jual'      => '',
            'keterangan'      => '',
        );

        if (!$dari_post) {
            return (object) $awal;
        }

        foreach ($this->input->post() as $k => $v) {
            if (is_scalar($v)) {
                $awal[$k] = $v;
            }
        }

        return (object) $awal;
    }
}

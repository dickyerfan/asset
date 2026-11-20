<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Rekap nilai aset dan penyusutan per golongan / UPK.
 *
 * Rekap dapat dipisah menurut unit usaha:
 *   - semua    : seluruh aset
 *   - perumdam : seluruh UPK kecuali UPK A M D K
 *   - amdk     : hanya UPK A M D K
 */
class Asset_rekap extends Asset_baru_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_asset_rekap_baru');
        $this->load->model('Model_penyusutan_baru');
        $this->load->model('Model_asset_baru');
    }

    public function index()
    {
        $this->tampil('golongan', 'semua', 'Rekap Aset dan Penyusutan');
    }

    public function upk()
    {
        $this->tampil('upk', 'semua', 'Rekap Aset per UPK');
    }

    /** Rekap khusus unit Perumdam (seluruh UPK selain AMDK). */
    public function perumdam()
    {
        $this->tampil('golongan', 'perumdam', 'Rekap Aset Perumdam');
    }

    /** Rekap khusus unit AMDK. */
    public function amdk()
    {
        $this->tampil('golongan', 'amdk', 'Rekap Aset AMDK');
    }

    /**
     * Rincian aset dalam satu golongan / UPK.
     */
    public function detail()
    {
        $jenis = $this->teks('jenis', 'golongan');
        $kunci = $this->teks('kunci');
        if (!in_array($jenis, array('golongan', 'upk'), true)) {
            $jenis = 'golongan';
        }

        $filter = array($jenis => $kunci, 'unit' => $this->unit());
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        $data = array(
            'jenis'  => $jenis,
            'unit'   => $this->unit(),
            'kunci'  => $kunci,
            'daftar' => $daftar,
            'total'  => $this->Model_penyusutan_baru->total_dari($daftar),
        );

        $this->render('asset_baru/view_asset_rekap_detail', $data, 'Rincian Rekap Aset');
    }

    /**
     * Rekap Detail, susunannya sama dengan lembar "REKAP DETAIL"
     * pada berkas Excel DINAMIS.
     */
    public function rekap_detail()
    {
        $this->tampil_detail($this->unit(), 'Rekap Detail Penyusutan');
    }

    /** Rekap per UPK, susunannya sama dengan lembar "REKAP UPK". */
    public function rekap_upk()
    {
        $this->tampil_upk($this->unit(), 'Rekap Penyusutan per UPK');
    }

    /** Cetak PDF Rekap Detail. */
    public function cetak_detail()
    {
        $unit = $this->unit();
        $golongan = $this->teks('golongan');

        $data = array(
            'tahun_lap' => $this->tahun_lap,
            'unit'      => $unit,
            'subjudul'  => 'UPK: ' . $this->label_unit($unit)
                . '   |   GOLONGAN: ' . ($golongan === '' ? 'SEMUA' : $golongan),
            'baris'     => $this->Model_asset_rekap_baru->laporan_detail(
                $this->tahun_lap,
                $unit,
                $golongan
            ),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'rekap_detail_' . $unit . '_' . $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_rekap_detail_fiskal_pdf', $data);
    }

    /** Cetak PDF Rekap UPK. */
    public function cetak_upk()
    {
        $unit = $this->unit();
        $upk = $this->teks('upk');

        $data = array(
            'tahun_lap' => $this->tahun_lap,
            'unit'      => $unit,
            'subjudul'  => 'UPK: ' . ($upk === '' ? $this->label_unit($unit) : $upk)
                . '   |   GOLONGAN: SEMUA',
            'baris'     => $this->Model_asset_rekap_baru->laporan_upk(
                $this->tahun_lap,
                $unit,
                '',
                $upk
            ),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'rekap_upk_' . $unit . '_' . $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_rekap_upk_fiskal_pdf', $data);
    }

    public function cetak()
    {
        $jenis = $this->teks('jenis', 'golongan');
        if (!in_array($jenis, array('golongan', 'upk'), true)) {
            $jenis = 'golongan';
        }
        $unit = $this->unit();

        $data = array(
            'jenis'     => $jenis,
            'unit'      => $unit,
            'tahun_lap' => $this->tahun_lap,
            'rekap'     => $this->Model_asset_rekap_baru->rekap($this->tahun_lap, $jenis, $unit),
            'total'     => $this->Model_asset_rekap_baru->total($this->tahun_lap, $unit),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'rekap_aset_' . $unit . '_' . $jenis . '_' . $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_rekap_pdf', $data);
    }

    /* ------------------------------------------------------------------
     * Bantuan
     * ---------------------------------------------------------------- */

    private function tampil($jenis, $unit, $title)
    {
        $data = array(
            'jenis'   => $jenis,
            'unit'    => $unit,
            'rekap'   => $this->Model_asset_rekap_baru->rekap($this->tahun_lap, $jenis, $unit),
            'per_upk' => $jenis === 'golongan'
                ? $this->Model_asset_rekap_baru->rekap($this->tahun_lap, 'upk', $unit)
                : array(),
            'total'   => $this->Model_asset_rekap_baru->total($this->tahun_lap, $unit),
        );

        $this->render('asset_baru/view_asset_rekap', $data, $title);
    }

    private function tampil_detail($unit, $title)
    {
        $golongan = $this->teks('golongan');

        $data = array(
            'unit'      => $unit,
            'golongan'  => $golongan,
            'pilihan'   => $this->Model_asset_baru->daftar_golongan(),
            'subjudul'  => 'UPK: ' . $this->label_unit($unit)
                . '   |   GOLONGAN: ' . ($golongan === '' ? 'SEMUA' : $golongan),
            'baris'     => $this->Model_asset_rekap_baru->laporan_detail(
                $this->tahun_lap,
                $unit,
                $golongan
            ),
        );

        $this->render('asset_baru/view_asset_rekap_detail_fiskal', $data, $title);
    }

    private function tampil_upk($unit, $title)
    {
        $upk = $this->teks('upk');

        $data = array(
            'unit'     => $unit,
            'upk'      => $upk,
            'pilihan'  => $this->Model_asset_baru->daftar_upk(),
            'subjudul' => 'UPK: ' . ($upk === '' ? $this->label_unit($unit) : $upk)
                . '   |   GOLONGAN: SEMUA',
            'baris'    => $this->Model_asset_rekap_baru->laporan_upk(
                $this->tahun_lap,
                $unit,
                '',
                $upk
            ),
        );

        $this->render('asset_baru/view_asset_rekap_upk_fiskal', $data, $title);
    }

    /** Label unit untuk keterangan cetak. */
    private function label_unit($unit)
    {
        if ($unit === 'amdk') {
            return 'AMDK';
        }
        if ($unit === 'perumdam') {
            return 'PERUMDAM';
        }

        return 'SEMUA';
    }

    /** Unit usaha yang dipilih lewat ?unit=. */
    private function unit()
    {
        $unit = $this->teks('unit', 'semua');
        if (!in_array($unit, array('semua', 'perumdam', 'amdk'), true)) {
            $unit = 'semua';
        }

        return $unit;
    }
}

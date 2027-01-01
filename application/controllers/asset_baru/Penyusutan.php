<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Daftar penyusutan per aset untuk satu tahun.
 */
class Penyusutan extends Asset_baru_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_penyusutan_baru');
        $this->load->model('Model_asset_baru');
    }

    /** Batas baris untuk satu berkas PDF. */
    const BATAS_CETAK = 900;

    public function index()
    {
        $filter = $this->filter_masuk();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        $data = array(
            'filter'           => $filter,
            'daftar'           => $daftar,
            'total'            => $this->Model_penyusutan_baru->total_dari($daftar),
            'golongan'         => $this->Model_asset_baru->daftar_golongan(),
            // Kelompok hanya ditampilkan bila golongan sudah dipilih,
            // supaya daftar pilihan tidak terlalu panjang.
            'kelompok'         => $filter['golongan'] === ''
                ? array()
                : $this->Model_asset_baru->daftar_kelompok($filter['golongan']),
            'upk'              => $this->Model_asset_baru->daftar_upk(),
            'metode'           => $this->Model_asset_baru->daftar_metode(),
            'status_ringkas'   => $this->Model_penyusutan_baru->status_ringkas($this->tahun_lap),
            'batas_cetak'      => self::BATAS_CETAK,
            // Cetak baru aktif setelah ada filter, supaya berkas PDF
            // tidak pernah memuat lebih dari BATAS_CETAK baris.
            'boleh_cetak'      => $this->ada_saringan($filter)
                && count($daftar) > 0
                && count($daftar) <= self::BATAS_CETAK,
        );

        $this->render('asset_baru/view_penyusutan', $data, 'Penyusutan Aset');
    }

    public function cetak()
    {
        $filter = $this->filter_masuk();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        if (!$this->ada_saringan($filter)) {
            $this->pesan(
                'Pilih <strong>golongan</strong>, <strong>kelompok</strong>, <strong>UPK</strong>,'
                    . ' atau <strong>metode</strong>, atau isi kata kunci lebih dulu.'
                    . ' Cetak dibatasi ' . self::BATAS_CETAK . ' baris per berkas PDF.',
                'warning'
            );
            redirect('asset_baru/penyusutan?' . $this->kueri($filter));
        }

        // Dompdf tidak sanggup memuat ribuan baris sekaligus; arahkan
        // pengguna menyaring dulu atau memakai ekspor CSV.
        if (count($daftar) > self::BATAS_CETAK) {
            $this->pesan(
                'Baris yang tampil <strong>' . number_format(count($daftar), 0, ',', '.') . '</strong>'
                    . ' terlalu banyak untuk satu berkas PDF (maksimal ' . self::BATAS_CETAK . ').'
                    . ' Pilih golongan, kelompok, atau UPK, persempit pencarian, atau gunakan <strong>Ekspor CSV</strong>.',
                'warning'
            );
            redirect('asset_baru/penyusutan?' . $this->kueri($filter));
        }

        $data = array(
            'tahun_lap'   => $this->tahun_lap,
            'filter'      => $filter,
            'daftar'      => $daftar,
            'total'       => $this->Model_penyusutan_baru->total_dari($daftar),
            'subjudul'    => $this->subjudul($filter),
            'judul_rekap' => 'REKAP PER GOLONGAN',
            'kolom_rekap' => 'Golongan',
            'rekap'       => $this->Model_penyusutan_baru->kelompokkan_dari($daftar, 'golongan'),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'penyusutan_' . $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_penyusutan_pdf', $data);
    }

    /**
     * Unduh seluruh baris (sesuai saringan) sebagai CSV.
     * Dipakai bila daftar terlalu besar untuk dicetak PDF.
     */
    public function ekspor()
    {
        $filter = $this->filter_masuk();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);
        $total = $this->Model_penyusutan_baru->total_dari($daftar);

        $nama = 'penyusutan_' . $this->tahun_lap . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $nama . '"');
        header('Cache-Control: no-store');

        echo "\xEF\xBB\xBF";

        $keluar = fopen('php://output', 'w');

        fputcsv($keluar, array(
            'Kode', 'Nama Aset', 'Golongan', 'Kelompok', 'UPK', 'Tanggal',
            'Umur', 'Tarif', 'Metode', 'Harga Perolehan', 'HP Awal',
            'Penambahan', 'Pengurangan', 'HP Akhir', 'Akm Awal',
            'Penyusutan', 'Akm Akhir', 'Nilai Buku', 'Tahun ke-', 'Status',
        ), ';');

        foreach ($daftar as $r) {
            fputcsv($keluar, array(
                $r->kode_asset,
                $r->nama_asset,
                $r->golongan,
                $r->kelompok,
                $r->upk,
                ab_tanggal($r->tanggal),
                (int) $r->umur,
                ab_angka($r->tarif, 3),
                $r->metode,
                ab_angka_penuh($r->harga_perolehan),
                ab_angka_penuh($r->hp_awal),
                ab_angka_penuh($r->penambahan),
                ab_angka_penuh($r->pengurangan),
                ab_angka_penuh($r->hp_akhir),
                ab_angka_penuh($r->akm_awal),
                ab_angka_penuh($r->penyusutan),
                ab_angka_penuh($r->akm_akhir),
                ab_angka_penuh($r->nilai_buku),
                (int) $r->tahun_ke,
                $r->status_tahun,
            ), ';');
        }

        fputcsv($keluar, array(
            'TOTAL', count($daftar) . ' aset', '', '', '', '', '', '', '',
            ab_angka_penuh($total['hp']),
            ab_angka_penuh($total['hp_awal']),
            ab_angka_penuh($total['penambahan']),
            ab_angka_penuh($total['pengurangan']),
            ab_angka_penuh($total['hp_akhir']),
            ab_angka_penuh($total['akm_awal']),
            ab_angka_penuh($total['penyusutan']),
            ab_angka_penuh($total['akm_akhir']),
            ab_angka_penuh($total['nilai_buku']),
            '',
            '',
        ), ';');

        fclose($keluar);

        exit;
    }

    /* ------------------------------------------------------------------
     * Bantuan
     * ---------------------------------------------------------------- */

    private function filter_masuk()
    {
        return array(
            'cari'     => $this->teks('cari'),
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
            'metode'   => $this->teks('metode'),
        );
    }

    /** Apakah pengguna sudah memilih salah satu saringan? */
    private function ada_saringan($filter)
    {
        foreach ($filter as $nilai) {
            if ($nilai !== '' && $nilai !== null) {
                return true;
            }
        }

        return false;
    }

    /** Keterangan saringan yang ikut tercetak di bagian atas PDF. */
    private function subjudul($filter)
    {
        $bagian = array();

        if ($filter['cari'] !== '') {
            $bagian[] = 'Pencarian: "' . $filter['cari'] . '"';
        }
        if ($filter['golongan'] !== '') {
            $bagian[] = 'Golongan: ' . $filter['golongan'];
        }
        if ($filter['kelompok'] !== '') {
            $bagian[] = 'Kelompok: ' . $filter['kelompok'];
        }
        if ($filter['upk'] !== '') {
            $bagian[] = 'UPK: ' . $filter['upk'];
        }
        if ($filter['metode'] !== '') {
            $bagian[] = 'Metode: ' . $filter['metode'];
        }

        return implode('   |   ', $bagian);
    }

    /** Query string saringan + tahun, untuk redirect balik. */
    private function kueri($filter)
    {
        $isi = array_filter(
            array_merge(array('tahun' => (int) $this->tahun_lap), $filter),
            function ($v) {
                return $v !== '' && $v !== null;
            }
        );

        return http_build_query($isi);
    }

    /**
     * Unduh seluruh baris (sesuai saringan) sebagai berkas Excel.
     */
    public function ekspor_excel()
    {
        $filter = $this->filter_masuk();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);
        $total  = $this->Model_penyusutan_baru->total_dari($daftar);

        $this->load->library('zip');
        $this->zip->clear_data();

        $esc = function ($teks) {
            return htmlspecialchars((string) $teks, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        };
        $num = function ($nilai) {
            return (string) (float) $nilai;
        };

        $konten_tipe = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';

        $rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';

        $workbook = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="Penyusutan" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';

        $workbook_rels = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';

        $styles = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="#,##0"/>'
            . '<numFmt numFmtId="165" formatCode="0.000"/>'
            . '</numFmts>'
            . '<fonts count="5">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="14"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="12"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F4E79"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFD9D9D9"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color auto="1"/></left>'
            . '<right style="thin"><color auto="1"/></right>'
            . '<top style="thin"><color auto="1"/></top>'
            . '<bottom style="thin"><color auto="1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="11">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="165" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $headers = array(
            'Kode', 'Nama Aset', 'Golongan', 'Kelompok', 'UPK', 'Tanggal',
            'Umur', 'Tarif', 'Harga Perolehan', 'HP Awal', 'Penambahan',
            'Pengurangan', 'HP Akhir', 'Akm Awal', 'Penyusutan', 'Akm Akhir',
            'Nilai Buku',
        );
        $lebar = array(12, 35, 18, 20, 15, 12, 8, 10, 16, 16, 16, 16, 16, 16, 16, 16, 16);

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            . '<cols>';
        foreach ($lebar as $i => $w) {
            $sheet .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        $sheet .= '</cols><sheetData>';

        $sheet .= '<row r="1" ht="24" customHeight="1">'
            . '<c r="A1" s="1" t="inlineStr"><is><t>' . $esc('PERUMDAM IJEN TIRTA BONDOWOSO') . '</t></is></c>'
            . '</row>';
        $sheet .= '<row r="2" ht="20" customHeight="1">'
            . '<c r="A2" s="2" t="inlineStr"><is><t>' . $esc('DAFTAR ASET DAN PENYUSUTAN TAHUN ' . (int) $this->tahun_lap) . '</t></is></c>'
            . '</row>';
        $sheet .= '<row r="3"/>';
        $sheet .= '<row r="4">';
        foreach ($headers as $i => $h) {
            $kol = chr(65 + $i);
            $sheet .= '<c r="' . $kol . '4" s="3" t="inlineStr"><is><t>' . $esc($h) . '</t></is></c>';
        }
        $sheet .= '</row>';

        $baris = 5;
        foreach ($daftar as $r) {
            $sheet .= '<row r="' . $baris . '">';
            $sheet .= '<c r="A' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc($r->kode_asset) . '</t></is></c>';
            $sheet .= '<c r="B' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc($r->nama_asset) . '</t></is></c>';
            $sheet .= '<c r="C' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc($r->golongan) . '</t></is></c>';
            $sheet .= '<c r="D' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc($r->kelompok) . '</t></is></c>';
            $sheet .= '<c r="E' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc($r->upk) . '</t></is></c>';
            $sheet .= '<c r="F' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc(ab_tanggal($r->tanggal)) . '</t></is></c>';
            $sheet .= '<c r="G' . $baris . '" s="7"><v>' . $num($r->umur) . '</v></c>';
            $sheet .= '<c r="H' . $baris . '" s="6"><v>' . $num($r->tarif) . '</v></c>';
            $sheet .= '<c r="I' . $baris . '" s="5"><v>' . $num($r->harga_perolehan) . '</v></c>';
            $sheet .= '<c r="J' . $baris . '" s="5"><v>' . $num($r->hp_awal) . '</v></c>';
            $sheet .= '<c r="K' . $baris . '" s="5"><v>' . $num($r->penambahan) . '</v></c>';
            $sheet .= '<c r="L' . $baris . '" s="5"><v>' . $num($r->pengurangan) . '</v></c>';
            $sheet .= '<c r="M' . $baris . '" s="5"><v>' . $num($r->hp_akhir) . '</v></c>';
            $sheet .= '<c r="N' . $baris . '" s="5"><v>' . $num($r->akm_awal) . '</v></c>';
            $sheet .= '<c r="O' . $baris . '" s="5"><v>' . $num($r->penyusutan) . '</v></c>';
            $sheet .= '<c r="P' . $baris . '" s="5"><v>' . $num($r->akm_akhir) . '</v></c>';
            $sheet .= '<c r="Q' . $baris . '" s="5"><v>' . $num($r->nilai_buku) . '</v></c>';
            $sheet .= '</row>';
            $baris++;
        }

        $total_baris = $baris;
        $sheet .= '<row r="' . $total_baris . '">';
        $sheet .= '<c r="A' . $total_baris . '" s="8" t="inlineStr"><is><t>TOTAL</t></is></c>';
        $sheet .= '<c r="B' . $total_baris . '" s="8" t="inlineStr"><is><t>' . $esc(count($daftar) . ' aset') . '</t></is></c>';
        for ($i = 2; $i <= 7; $i++) {
            $kol = chr(65 + $i);
            $sheet .= '<c r="' . $kol . $total_baris . '" s="8" t="inlineStr"><is><t></t></is></c>';
        }
        $sheet .= '<c r="I' . $total_baris . '" s="9"><v>' . $num($total['hp']) . '</v></c>';
        $sheet .= '<c r="J' . $total_baris . '" s="9"><v>' . $num($total['hp_awal']) . '</v></c>';
        $sheet .= '<c r="K' . $total_baris . '" s="9"><v>' . $num($total['penambahan']) . '</v></c>';
        $sheet .= '<c r="L' . $total_baris . '" s="9"><v>' . $num($total['pengurangan']) . '</v></c>';
        $sheet .= '<c r="M' . $total_baris . '" s="9"><v>' . $num($total['hp_akhir']) . '</v></c>';
        $sheet .= '<c r="N' . $total_baris . '" s="9"><v>' . $num($total['akm_awal']) . '</v></c>';
        $sheet .= '<c r="O' . $total_baris . '" s="9"><v>' . $num($total['penyusutan']) . '</v></c>';
        $sheet .= '<c r="P' . $total_baris . '" s="9"><v>' . $num($total['akm_akhir']) . '</v></c>';
        $sheet .= '<c r="Q' . $total_baris . '" s="9"><v>' . $num($total['nilai_buku']) . '</v></c>';
        $sheet .= '</row>';

        $sheet .= '</sheetData>';
        $sheet .= '<mergeCells count="2">'
            . '<mergeCell ref="A1:Q1"/>'
            . '<mergeCell ref="A2:Q2"/>'
            . '</mergeCells>';
        $sheet .= '</worksheet>';

        $this->zip->add_data('[Content_Types].xml', $konten_tipe);
        $this->zip->add_data('_rels/.rels', $rels);
        $this->zip->add_data('xl/workbook.xml', $workbook);
        $this->zip->add_data('xl/_rels/workbook.xml.rels', $workbook_rels);
        $this->zip->add_data('xl/styles.xml', $styles);
        $this->zip->add_data('xl/worksheets/sheet1.xml', $sheet);
        $zip_content = $this->zip->get_zip();

        $nama = 'penyusutan_' . $this->tahun_lap . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nama . '"');
        header('Content-Length: ' . strlen($zip_content));
        header('Cache-Control: no-store');
        echo $zip_content;
        exit;
    }
}

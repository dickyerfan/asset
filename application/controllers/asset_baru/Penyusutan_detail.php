<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'core/Asset_baru_Controller.php';

/**
 * Penyusutan Laporan: laporan resmi menurut golongan dan kelompok.
 *
 * Halaman ini terpisah dari menu Penyusutan biasa, supaya pengguna yang
 * terbiasa dengan rincian "golongan -> kelompok" pada aplikasi lama tetap
 * mendapat alur yang sama tanpa harus menambah puluhan halaman.
 *
 * Susunan cetaknya mengikuti format aplikasi lama dan lembar Excel per
 * golongan, sehingga dapat dipakai sebagai lampiran laporan ke auditor
 * maupun laporan Perumdam. Semua angka tetap berasal dari Penyusutan_engine,
 * jadi hasilnya identik dengan menu Penyusutan dan Rekap Aset.
 */
class Penyusutan_detail extends Asset_baru_Controller
{
    /** Batas baris untuk satu berkas PDF (sama dengan menu Penyusutan). */
    const BATAS_CETAK = 900;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_penyusutan_baru');
    }

    /** Peta golongan -> kelompok beserta totalnya. */
    public function index()
    {
        $data = array(
            'rekap' => $this->Model_penyusutan_baru->per_kelompok($this->tahun_lap),
            'total' => $this->Model_penyusutan_baru->total($this->tahun_lap),
        );

        $this->render('asset_baru/view_penyusutan_detail', $data, 'Penyusutan Laporan');
    }

    /** Daftar aset dalam satu golongan / kelompok. */
    public function lihat()
    {
        $filter = $this->filter();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        $data = array(
            'filter'     => $filter,
            'daftar'     => $daftar,
            'bertingkat' => $this->Model_penyusutan_baru->bertingkat_dari($daftar),
            'total'      => $this->Model_penyusutan_baru->total_dari($daftar),
        );

        $this->render('asset_baru/view_penyusutan_detail_lihat', $data, 'Penyusutan Laporan');
    }

    /** Cetak PDF daftar aset dalam satu golongan / kelompok. */
    public function cetak()
    {
        $filter = $this->filter();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);

        // Satu berkas PDF dibatasi, sama seperti menu Penyusutan.
        if (count($daftar) > self::BATAS_CETAK) {
            $this->pesan(
                'Baris yang tampil <strong>' . number_format(count($daftar), 0, ',', '.') . '</strong>'
                . ' terlalu banyak untuk satu berkas PDF (maksimal ' . self::BATAS_CETAK . ').'
                . ' Pilih kelompok yang lebih kecil, atau pakai <strong>Ekspor CSV</strong>'
                . ' di menu Penyusutan.',
                'warning'
            );
            redirect('asset_baru/penyusutan_detail/lihat?' . $this->kueri($filter));
        }

        $data = array(
            'filter'     => $filter,
            'tahun_lap'  => $this->tahun_lap,
            'bertingkat' => $this->Model_penyusutan_baru->bertingkat_dari($daftar),
            'total'      => $this->Model_penyusutan_baru->total_dari($daftar),
            'judul'      => $this->judul($filter),
            'subjudul'   => $this->subjudul($filter),
        );

        $this->load->library('pdf');
        $this->pdf->setPaper('folio', 'landscape');
        $this->pdf->filename = 'penyusutan_detail_' . $this->nama_berkas($filter) . '_' . (int) $this->tahun_lap . '.pdf';
        $this->pdf->generate('cetak_asset_baru/view_penyusutan_detail_pdf', $data);
    }

    /* ------------------------------------------------------------------
     * Bantuan
     * ---------------------------------------------------------------- */

    private function filter()
    {
        return array(
            'golongan' => $this->teks('golongan'),
            'kelompok' => $this->teks('kelompok'),
            'upk'      => $this->teks('upk'),
        );
    }

    /** Judul cetak: golongan menjadi judul laporan (tidak diulang di tabel). */
    private function judul($filter)
    {
        if ($filter['golongan'] !== '') {
            return 'PERHITUNGAN PENYUSUTAN FISKAL ' . strtoupper(ab_nama_golongan($filter['golongan']));
        }

        return 'PERHITUNGAN PENYUSUTAN FISKAL SELURUH ASET';
    }

    /** Keterangan tambahan bila dicetak untuk kelompok / UPK tertentu. */
    private function subjudul($filter)
    {
        $bagian = array();

        if ($filter['kelompok'] !== '') {
            $bagian[] = 'Kelompok: ' . $filter['kelompok'];
        }
        if ($filter['upk'] !== '') {
            $bagian[] = 'UPK: ' . $this->Model_penyusutan_baru->label_upk($filter['upk']);
        }

        return implode('   |   ', $bagian);
    }

    private function nama_berkas($filter)
    {
        $teks = $filter['golongan'] . '_' . $filter['kelompok'] . '_' . $filter['upk'];
        $teks = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '_', $teks), '_'));

        return $teks === '' ? 'semua' : $teks;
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
     * Unduh daftar aset (sesuai filter) sebagai berkas Excel, dengan tampilan
     * sama dengan cetak PDF: judul, subjudul, tabel berperingkat, dan total.
     */
    public function ekspor_excel()
    {
        $filter = $this->filter();
        $daftar = $this->Model_penyusutan_baru->daftar($this->tahun_lap, $filter);
        $bertingkat = $this->Model_penyusutan_baru->bertingkat_dari($daftar);

        $tahun = (int) $this->tahun_lap;
        $judul = $this->judul($filter);
        $subjudul = $this->subjudul($filter);
        $banyak_golongan = count($bertingkat) > 1;

                $this->load->library('zip');
        $this->zip->clear_data();


        $esc = function ($teks) {
            return htmlspecialchars((string) $teks, ENT_XML1 | ENT_QUOTES, 'UTF-8');
        };
        $num = function ($nilai) {
            return (string) (float) $nilai;
        };

        $kolom = 14;
        $huruf = range('A', 'N');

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
            . '<fonts count="6">'
            . '<font><sz val="11"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="14"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="12"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="11"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="5">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1F4E79"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF2F2F2"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFEFEFEF"/></patternFill></fill>'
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
            . '<cellXfs count="15">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment horizontal="center" vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="1" xfId="0" applyBorder="1" applyAlignment="1"><alignment horizontal="center"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="165" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="0" fontId="4" fillId="3" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center"/></xf>'
            . '<xf numFmtId="0" fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1"/>'
            . '<xf numFmtId="164" fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '<xf numFmtId="165" fontId="5" fillId="4" borderId="1" xfId="0" applyFont="1" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';

        $lebar = array(5, 30, 11, 6, 7, 14, 12, 12, 14, 14, 14, 12, 14, 14);

        $sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<cols>';
        foreach ($lebar as $i => $w) {
            $sheet .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $w . '" customWidth="1"/>';
        }
        $sheet .= '</cols><sheetData>';

        // Title rows
        $r = 1;
        $sheet .= '<row r="' . $r . '" ht="20" customHeight="1">'
            . '<c r="A' . $r . '" s="1" t="inlineStr"><is><t>' . $esc('PERUMDAM IJEN TIRTA BONDOWOSO') . '</t></is></c>'
            . '</row>';
        $merge = array('A1:N1');
        $r = 2;
        $sheet .= '<row r="' . $r . '" ht="18" customHeight="1">'
            . '<c r="A' . $r . '" s="2" t="inlineStr"><is><t>' . $esc($judul) . '</t></is></c>'
            . '</row>';
        $merge[] = 'A2:N2';
        $r = 3;
        $sheet .= '<row r="' . $r . '">'
            . '<c r="A' . $r . '" s="2" t="inlineStr"><is><t>PER 31 DESEMBER ' . $tahun . '</t></is></c>'
            . '</row>';
        $merge[] = 'A3:N3';
        if ($subjudul !== '') {
            $r = 4;
            $sheet .= '<row r="' . $r . '">'
                . '<c r="A' . $r . '" s="0" t="inlineStr"><is><t>' . $esc($subjudul) . '</t></is></c>'
                . '</row>';
            $merge[] = 'A4:N4';
            $headerRow1 = 6;
        } else {
            $headerRow1 = 5;
        }
        $headerRow2 = $headerRow1 + 1;
        $firstData = $headerRow2 + 1;

        // Header row 1
        $sheet .= '<row r="' . $headerRow1 . '">';
        $labels1 = array(
            'A' => 'No', 'B' => 'Nama Asset', 'C' => 'Tgl Perolehan', 'D' => 'Umur',
            'E' => 'Persen', 'F' => 'Harga Perolehan', 'G' => 'Penambahan', 'H' => 'Pengurangan',
            'I' => 'Harga Perolehan', 'J' => 'Akm Thn Lalu', 'K' => 'Nilai Buku',
            'L' => 'Penyusutan', 'M' => 'Akm Thn Ini', 'N' => 'Nilai Buku',
        );
        foreach ($huruf as $kol) {
            $sheet .= '<c r="' . $kol . $headerRow1 . '" s="3" t="inlineStr"><is><t>' . $esc($labels1[$kol]) . '</t></is></c>';
        }
        $sheet .= '</row>';

        // Header row 2
        $sheet .= '<row r="' . $headerRow2 . '">';
        foreach ($huruf as $kol) {
            $val = '';
            if ($kol === 'F') {
                $val = 'Tahun Lalu';
            } elseif ($kol === 'I') {
                $val = 'Tahun Ini';
            } elseif ($kol === 'K') {
                $val = 'Tahun Lalu';
            } elseif ($kol === 'N') {
                $val = 'Tahun Ini';
            }
            $sheet .= '<c r="' . $kol . $headerRow2 . '" s="3" t="inlineStr"><is><t>' . $esc($val) . '</t></is></c>';
        }
        $sheet .= '</row>';

        // merges for rowspan header columns
        $rowspanCols = array('A', 'B', 'C', 'D', 'E', 'G', 'H', 'J', 'L', 'M');
        foreach ($rowspanCols as $kol) {
            $merge[] = $kol . $headerRow1 . ':' . $kol . $headerRow2;
        }

        $baris = $firstData;
        $no = 1;
        foreach ($bertingkat as $golongan => $gol) {
            if ($banyak_golongan) {
                $sheet .= '<row r="' . $baris . '">';
                $sheet .= '<c r="A' . $baris . '" s="8" t="inlineStr"><is><t>' . $esc($golongan) . '</t></is></c>';
                for ($i = 1; $i < $kolom; $i++) {
                    $sheet .= '<c r="' . $huruf[$i] . $baris . '" s="8" t="inlineStr"><is><t></t></is></c>';
                }
                $sheet .= '</row>';
                $merge[] = 'A' . $baris . ':N' . $baris;
                $baris++;
            }

            foreach ($gol['kelompok'] as $kelompok) {
                $sheet .= '<row r="' . $baris . '">';
                $sheet .= '<c r="A' . $baris . '" s="8" t="inlineStr"><is><t>' . $esc($kelompok['nama']) . '</t></is></c>';
                for ($i = 1; $i < $kolom; $i++) {
                    $sheet .= '<c r="' . $huruf[$i] . $baris . '" s="8" t="inlineStr"><is><t></t></is></c>';
                }
                $sheet .= '</row>';
                $merge[] = 'A' . $baris . ':N' . $baris;
                $baris++;

                foreach ($kelompok['upk'] as $upk) {
                    $judul_upk = $kelompok['nama'] . ' ' . $upk['label'];
                    $sheet .= '<row r="' . $baris . '">';
                    $sheet .= '<c r="A' . $baris . '" s="8" t="inlineStr"><is><t>' . $esc($judul_upk) . '</t></is></c>';
                    for ($i = 1; $i < $kolom; $i++) {
                        $sheet .= '<c r="' . $huruf[$i] . $baris . '" s="8" t="inlineStr"><is><t></t></is></c>';
                    }
                    $sheet .= '</row>';
                    $merge[] = 'A' . $baris . ':N' . $baris;
                    $baris++;

                    foreach ($upk['baris'] as $rrow) {
                        $tarif = (float) $rrow->tarif;
                        $penyusutan = (float) $rrow->penyusutan;
                        $nbv_awal = (float) $rrow->hp_awal - (float) $rrow->akm_awal;
                        $sheet .= '<row r="' . $baris . '">';
                        $sheet .= '<c r="A' . $baris . '" s="7"><v>' . $no . '</v></c>';
                        $sheet .= '<c r="B' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc($rrow->nama_asset) . '</t></is></c>';
                        $sheet .= '<c r="C' . $baris . '" s="4" t="inlineStr"><is><t>' . $esc(ab_tanggal($rrow->tanggal, 'j/n/Y')) . '</t></is></c>';
                        $sheet .= '<c r="D' . $baris . '" s="7"><v>' . (int) $rrow->umur . '</v></c>';
                        $sheet .= '<c r="E' . $baris . '" s="6"><v>' . $num($tarif) . '</v></c>';
                        $sheet .= '<c r="F' . $baris . '" s="5"><v>' . $num($rrow->hp_awal) . '</v></c>';
                        $sheet .= '<c r="G' . $baris . '" s="5"><v>' . $num($rrow->penambahan) . '</v></c>';
                        $sheet .= '<c r="H' . $baris . '" s="5"><v>' . $num($rrow->pengurangan) . '</v></c>';
                        $sheet .= '<c r="I' . $baris . '" s="5"><v>' . $num($rrow->hp_akhir) . '</v></c>';
                        $sheet .= '<c r="J' . $baris . '" s="5"><v>' . $num($rrow->akm_awal) . '</v></c>';
                        $sheet .= '<c r="K' . $baris . '" s="5"><v>' . $num($nbv_awal) . '</v></c>';
                        if (abs($penyusutan) < 0.005) {
                            $sheet .= '<c r="L' . $baris . '" s="4" t="inlineStr"><is><t>-</t></is></c>';
                        } else {
                            $sheet .= '<c r="L' . $baris . '" s="5"><v>' . $num($penyusutan) . '</v></c>';
                        }
                        $sheet .= '<c r="M' . $baris . '" s="5"><v>' . $num($rrow->akm_akhir) . '</v></c>';
                        $sheet .= '<c r="N' . $baris . '" s="5"><v>' . $num($rrow->nilai_buku) . '</v></c>';
                        $sheet .= '</row>';
                        $baris++;
                        $no++;
                    }

                    $t = $upk['total'];
                    $sheet .= '<row r="' . $baris . '">';
                    $sheet .= '<c r="A' . $baris . '" s="11" t="inlineStr"><is><t>Sub Total ' . $esc($judul_upk) . '</t></is></c>';
                    for ($i = 1; $i <= 4; $i++) {
                        $sheet .= '<c r="' . $huruf[$i] . $baris . '" s="11" t="inlineStr"><is><t></t></is></c>';
                    }
                    $sheet .= '<c r="F' . $baris . '" s="9"><v>' . $num($t['hp_awal']) . '</v></c>';
                    $sheet .= '<c r="G' . $baris . '" s="9"><v>' . $num($t['penambahan']) . '</v></c>';
                    $sheet .= '<c r="H' . $baris . '" s="9"><v>' . $num($t['pengurangan']) . '</v></c>';
                    $sheet .= '<c r="I' . $baris . '" s="9"><v>' . $num($t['hp_akhir']) . '</v></c>';
                    $sheet .= '<c r="J' . $baris . '" s="9"><v>' . $num($t['akm_awal']) . '</v></c>';
                    $sheet .= '<c r="K' . $baris . '" s="9"><v>' . $num($t['nbv_awal']) . '</v></c>';
                    if (abs((float) $t['penyusutan']) < 0.005) {
                        $sheet .= '<c r="L' . $baris . '" s="11" t="inlineStr"><is><t>-</t></is></c>';
                    } else {
                        $sheet .= '<c r="L' . $baris . '" s="9"><v>' . $num($t['penyusutan']) . '</v></c>';
                    }
                    $sheet .= '<c r="M' . $baris . '" s="9"><v>' . $num($t['akm_akhir']) . '</v></c>';
                    $sheet .= '<c r="N' . $baris . '" s="9"><v>' . $num($t['nilai_buku']) . '</v></c>';
                    $sheet .= '</row>';
                    $merge[] = 'A' . $baris . ':E' . $baris;
                    $baris++;
                }

                $t = $kelompok['total'];
                $sheet .= '<row r="' . $baris . '">';
                $sheet .= '<c r="A' . $baris . '" s="11" t="inlineStr"><is><t>Sub Total ' . $esc($kelompok['nama']) . '</t></is></c>';
                for ($i = 1; $i <= 4; $i++) {
                    $sheet .= '<c r="' . $huruf[$i] . $baris . '" s="11" t="inlineStr"><is><t></t></is></c>';
                }
                $sheet .= '<c r="F' . $baris . '" s="9"><v>' . $num($t['hp_awal']) . '</v></c>';
                $sheet .= '<c r="G' . $baris . '" s="9"><v>' . $num($t['penambahan']) . '</v></c>';
                $sheet .= '<c r="H' . $baris . '" s="9"><v>' . $num($t['pengurangan']) . '</v></c>';
                $sheet .= '<c r="I' . $baris . '" s="9"><v>' . $num($t['hp_akhir']) . '</v></c>';
                $sheet .= '<c r="J' . $baris . '" s="9"><v>' . $num($t['akm_awal']) . '</v></c>';
                $sheet .= '<c r="K' . $baris . '" s="9"><v>' . $num($t['nbv_awal']) . '</v></c>';
                if (abs((float) $t['penyusutan']) < 0.005) {
                    $sheet .= '<c r="L' . $baris . '" s="11" t="inlineStr"><is><t>-</t></is></c>';
                } else {
                    $sheet .= '<c r="L' . $baris . '" s="9"><v>' . $num($t['penyusutan']) . '</v></c>';
                }
                $sheet .= '<c r="M' . $baris . '" s="9"><v>' . $num($t['akm_akhir']) . '</v></c>';
                $sheet .= '<c r="N' . $baris . '" s="9"><v>' . $num($t['nilai_buku']) . '</v></c>';
                $sheet .= '</row>';
                $merge[] = 'A' . $baris . ':E' . $baris;
                $baris++;
            }
        }

        foreach ($bertingkat as $golongan => $gol) {
            $t = $gol['total'];
            $sheet .= '<row r="' . $baris . '">';
            $sheet .= '<c r="A' . $baris . '" s="12" t="inlineStr"><is><t>Total ' . $esc(ab_nama_golongan($golongan)) . '</t></is></c>';
            for ($i = 1; $i <= 4; $i++) {
                $sheet .= '<c r="' . $huruf[$i] . $baris . '" s="12" t="inlineStr"><is><t></t></is></c>';
            }
            $sheet .= '<c r="F' . $baris . '" s="13"><v>' . $num($t['hp_awal']) . '</v></c>';
            $sheet .= '<c r="G' . $baris . '" s="13"><v>' . $num($t['penambahan']) . '</v></c>';
            $sheet .= '<c r="H' . $baris . '" s="13"><v>' . $num($t['pengurangan']) . '</v></c>';
            $sheet .= '<c r="I' . $baris . '" s="13"><v>' . $num($t['hp_akhir']) . '</v></c>';
            $sheet .= '<c r="J' . $baris . '" s="13"><v>' . $num($t['akm_awal']) . '</v></c>';
            $sheet .= '<c r="K' . $baris . '" s="13"><v>' . $num($t['nbv_awal']) . '</v></c>';
            if (abs((float) $t['penyusutan']) < 0.005) {
                $sheet .= '<c r="L' . $baris . '" s="12" t="inlineStr"><is><t>-</t></is></c>';
            } else {
                $sheet .= '<c r="L' . $baris . '" s="13"><v>' . $num($t['penyusutan']) . '</v></c>';
            }
            $sheet .= '<c r="M' . $baris . '" s="13"><v>' . $num($t['akm_akhir']) . '</v></c>';
            $sheet .= '<c r="N' . $baris . '" s="13"><v>' . $num($t['nilai_buku']) . '</v></c>';
            $sheet .= '</row>';
            $merge[] = 'A' . $baris . ':E' . $baris;
            $baris++;
        }

        $total_semua = $this->Model_penyusutan_baru->total_dari($daftar);
        $nbv_semua = (float) $total_semua['hp_awal'] - (float) $total_semua['akm_awal'];
        $sheet .= '<row r="' . $baris . '">';
        $sheet .= '<c r="A' . $baris . '" s="12" t="inlineStr"><is><t>Total Keseluruhan</t></is></c>';
        for ($i = 1; $i <= 4; $i++) {
            $sheet .= '<c r="' . $huruf[$i] . $baris . '" s="12" t="inlineStr"><is><t></t></is></c>';
        }
        $sheet .= '<c r="F' . $baris . '" s="13"><v>' . $num($total_semua['hp_awal']) . '</v></c>';
        $sheet .= '<c r="G' . $baris . '" s="13"><v>' . $num($total_semua['penambahan']) . '</v></c>';
        $sheet .= '<c r="H' . $baris . '" s="13"><v>' . $num($total_semua['pengurangan']) . '</v></c>';
        $sheet .= '<c r="I' . $baris . '" s="13"><v>' . $num($total_semua['hp_akhir']) . '</v></c>';
        $sheet .= '<c r="J' . $baris . '" s="13"><v>' . $num($total_semua['akm_awal']) . '</v></c>';
        $sheet .= '<c r="K' . $baris . '" s="13"><v>' . $num($nbv_semua) . '</v></c>';
        if (abs((float) $total_semua['penyusutan']) < 0.005) {
            $sheet .= '<c r="L' . $baris . '" s="12" t="inlineStr"><is><t>-</t></is></c>';
        } else {
            $sheet .= '<c r="L' . $baris . '" s="13"><v>' . $num($total_semua['penyusutan']) . '</v></c>';
        }
        $sheet .= '<c r="M' . $baris . '" s="13"><v>' . $num($total_semua['akm_akhir']) . '</v></c>';
        $sheet .= '<c r="N' . $baris . '" s="13"><v>' . $num($total_semua['nilai_buku']) . '</v></c>';
        $sheet .= '</row>';
        $merge[] = 'A' . $baris . ':E' . $baris;
        $baris++;

        $sheet .= '</sheetData>';

        $sheet .= '<mergeCells count="' . count($merge) . '">';
        foreach ($merge as $m) {
            $sheet .= '<mergeCell ref="' . $m . '"/>';
        }
        $sheet .= '</mergeCells>';

        $sheet .= '</worksheet>';

        $this->zip->add_data('[Content_Types].xml', $konten_tipe);
        $this->zip->add_data('_rels/.rels', $rels);
        $this->zip->add_data('xl/workbook.xml', $workbook);
        $this->zip->add_data('xl/_rels/workbook.xml.rels', $workbook_rels);
        $this->zip->add_data('xl/styles.xml', $styles);
        $this->zip->add_data('xl/worksheets/sheet1.xml', $sheet);
        $zip_content = $this->zip->get_zip();

        $nama = 'penyusutan_detail_' . $this->nama_berkas($filter) . '_' . $tahun . '.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $nama . '"');
        header('Content-Length: ' . strlen($zip_content));
        header('Cache-Control: no-store');
        echo $zip_content;
        exit;
    }
}

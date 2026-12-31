<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Laporan extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        $this->load->model('model_monev_evaluasi');
        $this->load->library('monev_rkap');
        if (!in_array($this->bagian(), ['Administrator', 'Publik', 'UPK', 'Langgan'], true)) {
            $this->pesan('<strong>Maaf,</strong> Anda tidak memiliki akses laporan evaluasi RKAP.', 'danger');
            redirect('auth');
        }
    }

    protected function semua_unit()
    {
        return in_array($this->bagian(), ['Administrator', 'Publik', 'Langgan'], true);
    }

    protected function unit_saya()
    {
        $id = (int) $this->session->userdata('id_bagian');
        if ($id > 0) {
            return $id;
        }
        $row = $this->db->get_where('bagian_upk', ['nama_bagian' => $this->bagian()])->row();
        return $row ? (int) $row->id_bagian : 0;
    }

    protected function tahun_default()
    {
        $tahun = (int) $this->input->get('tahun');
        if ($tahun <= 0) {
            $tahun = $this->model_monev->periode_default()['tahun'];
        }
        return $tahun;
    }

    protected function bulan_default()
    {
        $bulan = (int) $this->input->get('bulan');
        if ($bulan < 1 || $bulan > 12) {
            $bulan = $this->model_monev->periode_default()['bulan'];
        }
        return $bulan;
    }

    protected function data_bulanan($tahun, $bulan, $id_upk)
    {
        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['id_upk'] = $id_upk;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['upk_list'] = $this->model_monev->upk_list();
        $data['semua_unit'] = $this->semua_unit();
        $data['upk'] = $id_upk ? $this->model_monev->upk($id_upk) : null;
        $data['evaluasi'] = null;
        $data['kategori'] = ['label' => '-', 'warna' => 'secondary'];
        $data['riwayat'] = [];

        if ($id_upk) {
            $header = $this->model_monev_evaluasi->get_periode($id_upk, $tahun, $bulan);
            if ($header) {
                $data['evaluasi'] = $this->model_monev_evaluasi->lengkap($header->id_evaluasi);
                $data['kategori'] = $this->monev_rkap->kategori_skor($data['evaluasi']['skor']);
                $data['riwayat'] = $this->model_monev_evaluasi->riwayat_review($header->id_evaluasi);
            }
        }

        return $data;
    }

    public function bulanan()
    {
        $tahun = $this->tahun_default();
        $bulan = $this->bulan_default();
        $id_upk = $this->semua_unit() ? (int) $this->input->get('id_upk') : $this->unit_saya();

        $this->render('monev/view_laporan_bulanan', $this->data_bulanan($tahun, $bulan, $id_upk), 'Laporan Bulanan Evaluasi UPK');
    }

    public function bulanan_pdf()
    {
        $tahun = $this->tahun_default();
        $bulan = $this->bulan_default();
        $id_upk = $this->semua_unit() ? (int) $this->input->get('id_upk') : $this->unit_saya();
        $data = $this->data_bulanan($tahun, $bulan, $id_upk);

        if (!$data['upk'] || !$data['evaluasi']) {
            $this->pesan('Laporan belum tersedia untuk dicetak.', 'warning');
            redirect('monev/laporan/bulanan?tahun=' . $tahun . '&bulan=' . $bulan . '&id_upk=' . $id_upk);
        }

        $data['judul'] = 'LAPORAN EVALUASI KINERJA UPK';
        $data['subjudul'] = strtoupper($data['upk']->nama_bagian) . ' - '
            . $data['nama_bulan'][$bulan] . ' ' . $tahun;

        $this->cetak_pdf(
            'monev/pdf_evaluasi',
            $data,
            'Laporan_Bulanan_' . preg_replace('/[^A-Za-z0-9]+/', '_', $data['upk']->nama_bagian)
                . '_' . $data['nama_bulan'][$bulan] . '_' . $tahun . '.pdf'
        );
    }

    protected function data_perbandingan($tahun, $bulan, $id_upk)
    {
        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['semua_unit'] = $this->semua_unit();
        $data['laporan'] = $this->model_monev_evaluasi->perbandingan($tahun, $bulan);

        if ($id_upk) {
            $data['laporan']['baris'] = array_values(array_filter($data['laporan']['baris'], function ($row) use ($id_upk) {
                return (int) $row['evaluasi']->id_upk === (int) $id_upk;
            }));
        }
        $data['kategori'] = function ($skor) {
            return $this->monev_rkap->kategori_skor($skor);
        };

        return $data;
    }

    public function perbandingan()
    {
        $tahun = $this->tahun_default();
        $bulan = $this->bulan_default();
        $id_upk = $this->semua_unit() ? null : $this->unit_saya();

        $this->render('monev/view_perbandingan', $this->data_perbandingan($tahun, $bulan, $id_upk), 'Perbandingan Kinerja UPK');
    }

    public function perbandingan_pdf()
    {
        $tahun = $this->tahun_default();
        $bulan = $this->bulan_default();
        $id_upk = $this->semua_unit() ? null : $this->unit_saya();
        $data = $this->data_perbandingan($tahun, $bulan, $id_upk);
        $data['judul'] = 'PERBANDINGAN CAPAIAN INDIKATOR ANTAR UPK';
        $data['subjudul'] = $data['nama_bulan'][$bulan] . ' ' . $tahun
            . ' - evaluasi Submitted/Approved';

        $this->cetak_pdf(
            'monev/pdf_perbandingan',
            $data,
            'Perbandingan_Kinerja_UPK_' . $data['nama_bulan'][$bulan] . '_' . $tahun . '.pdf',
            'landscape'
        );
    }

    protected function data_kumulatif($tahun, $bulan, $id_upk)
    {
        $data['tahun'] = $tahun;
        $data['bulan'] = $bulan;
        $data['nama_bulan'] = $this->model_monev->nama_bulan();
        $data['indikator'] = $this->model_monev->indikator();
        $data['baris'] = $this->model_monev_evaluasi->kumulatif($tahun, $bulan, $id_upk);
        $data['semua_unit'] = $this->semua_unit();
        $data['kategori'] = function ($skor) {
            return $this->monev_rkap->kategori_skor($skor);
        };

        return $data;
    }

    public function kumulatif()
    {
        $tahun = $this->tahun_default();
        $bulan = $this->bulan_default();
        $id_upk = $this->semua_unit() ? null : $this->unit_saya();

        $this->render('monev/view_kumulatif', $this->data_kumulatif($tahun, $bulan, $id_upk), 'Laporan Kumulatif Evaluasi UPK');
    }

    public function kumulatif_pdf()
    {
        $tahun = $this->tahun_default();
        $bulan = $this->bulan_default();
        $id_upk = $this->semua_unit() ? null : $this->unit_saya();
        $data = $this->data_kumulatif($tahun, $bulan, $id_upk);
        $data['judul'] = 'LAPORAN KUMULATIF EVALUASI UPK';
        $data['subjudul'] = 'Januari s.d. ' . $data['nama_bulan'][$bulan] . ' ' . $tahun;

        $this->cetak_pdf(
            'monev/pdf_kumulatif',
            $data,
            'Kumulatif_UPK_Jan_' . $data['nama_bulan'][$bulan] . '_' . $tahun . '.pdf',
            'landscape'
        );
    }

    protected function cetak_pdf($view, array $data, $filename, $orientation = 'portrait')
    {
        $this->load->library('Pdf');
        $this->pdf->setPaper('A4', $orientation);
        $this->pdf->filename = $filename;
        $this->pdf->generate($view, $data);
    }
}

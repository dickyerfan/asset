<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_monev_target extends CI_Model
{
    public function versi_aktif($tahun)
    {
        return $this->db->where(['tahun' => (int) $tahun, 'status' => 'aktif'])
            ->order_by('versi', 'DESC')->limit(1)
            ->get('mv_target_versi')->row();
    }

    /** Target satu UPK pada satu bulan dari versi aktif. */
    public function target_bulan($tahun, $id_upk, $bulan)
    {
        $versi = $this->versi_aktif($tahun);
        if (!$versi) {
            return ['id_versi' => null, 'nilai' => []];
        }
        $rows = $this->db->where([
            'id_versi' => $versi->id_versi,
            'id_upk'   => (int) $id_upk,
            'bulan'    => (int) $bulan,
        ])->get('mv_target')->result();

        $nilai = [];
        foreach ($rows as $row) {
            $nilai[(int) $row->id_indikator] = (float) $row->nilai;
        }
        return ['id_versi' => (int) $versi->id_versi, 'nilai' => $nilai];
    }

    /** Matriks target setahun: [bulan][id_indikator] => nilai. */
    public function target_matriks($tahun, $id_upk)
    {
        $versi = $this->versi_aktif($tahun);
        if (!$versi) {
            return ['id_versi' => null, 'nilai' => []];
        }
        $rows = $this->db->where([
            'id_versi' => $versi->id_versi,
            'id_upk'   => (int) $id_upk,
        ])->get('mv_target')->result();

        $nilai = [];
        foreach ($rows as $row) {
            $nilai[(int) $row->bulan][(int) $row->id_indikator] = (float) $row->nilai;
        }
        return ['id_versi' => (int) $versi->id_versi, 'nilai' => $nilai];
    }

    /** Daftar UPK yang sudah punya target pada versi aktif tahun tsb. */
    public function upk_sudah_target($tahun)
    {
        $versi = $this->versi_aktif($tahun);
        if (!$versi) {
            return [];
        }
        $rows = $this->db->distinct()->select('id_upk')
            ->where(['id_versi' => $versi->id_versi])
            ->get('mv_target')->result();
        return array_map(function ($r) {
            return (int) $r->id_upk;
        }, $rows);
    }

    /**
     * Simpan target satu bulan yang diinput UPK/Administrator.
     *
     * Memakai versi aktif yang ada, atau membuat versi baru bila belum ada.
     * Sel yang dikosongkan akan menghapus target lama pada sel tersebut.
     *
     * @param array $nilai [id_indikator] => float|null (hanya bulan ini)
     */
    public function simpan_bulan($tahun, $id_upk, $bulan, array $nilai, $user = null)
    {
        $this->db->trans_start();

        $versi = $this->versi_aktif($tahun);
        if ($versi) {
            $id_versi = (int) $versi->id_versi;
        } else {
            $max = $this->db->select_max('versi')->where('tahun', (int) $tahun)
                ->get('mv_target_versi')->row();
            $versi_baru = $max && $max->versi ? ((int) $max->versi + 1) : 1;

            $this->db->insert('mv_target_versi', [
                'tahun'        => (int) $tahun,
                'versi'        => $versi_baru,
                'status'       => 'aktif',
                'user_pembuat' => $user,
                'keterangan'   => 'Input target UPK',
                'created_at'   => date('Y-m-d H:i:s'),
            ]);
            $id_versi = (int) $this->db->insert_id();
        }

        foreach ($nilai as $id_indikator => $row) {
            $where = [
                'id_versi'     => $id_versi,
                'id_upk'       => (int) $id_upk,
                'bulan'        => (int) $bulan,
                'id_indikator' => (int) $id_indikator,
            ];

            if ($row === null || $row === '') {
                $this->db->delete('mv_target', $where);
                continue;
            }

            $this->db->replace('mv_target', $where + [
                'tahun'      => (int) $tahun,
                'nilai'      => (float) $row,
                'sumber'     => 'manual',
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}

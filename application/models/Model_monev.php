<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_monev extends CI_Model
{
    public function nama_bulan()
    {
        return [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
    }

    /**
     * Periode evaluasi berjalan: realisasi bulan sebelumnya.
     * Contoh: Desember 2026 -> November 2026; Januari 2027 -> Desember 2026.
     */
    public function periode_default()
    {
        $ts = strtotime(date('Y-m-01') . ' -1 month');
        return ['tahun' => (int) date('Y', $ts), 'bulan' => (int) date('n', $ts)];
    }

    /** UPK hanya boleh menginput realisasi pada periode evaluasi berjalan. */
    public function boleh_input_upk($tahun, $bulan)
    {
        $p = $this->periode_default();
        return (int) $tahun === $p['tahun'] && (int) $bulan === $p['bulan'];
    }

    public function indikator($aktif = true)
    {
        if ($aktif) {
            $this->db->where('aktif', 1);
        }
        return $this->db->order_by('urutan', 'ASC')->get('mv_indikator')->result();
    }

    public function indikator_map()
    {
        $map = [];
        foreach ($this->indikator(false) as $row) {
            $map[(int) $row->id_indikator] = $row;
        }
        return $map;
    }

    public function indikator_by_kode($kode)
    {
        return $this->db->get_where('mv_indikator', ['kode' => $kode])->row();
    }

    public function simpan_bobot($bobot)
    {
        foreach ($bobot as $id => $nilai) {
            $this->db->where('id_indikator', (int) $id)->update('mv_indikator', [
                'bobot' => (float) $nilai,
            ]);
        }
    }

    public function konfigurasi()
    {
        $cfg = [];
        foreach ($this->db->get('mv_konfigurasi')->result() as $row) {
            $cfg[$row->kunci] = $row->nilai;
        }
        return $cfg;
    }

    public function simpan_konfigurasi(array $data)
    {
        foreach ($data as $kunci => $nilai) {
            $this->db->where('kunci', $kunci)->update('mv_konfigurasi', ['nilai' => (string) $nilai]);
        }
    }

    /**
     * Urutan UPK tampil di modul monev mengikuti urutan wilayah, bukan abjad.
     * UPK lain yang tidak ada di daftar ditaruh di belakang (urut abjad).
     */
    public function urutan_upk()
    {
        return [
            'Bondowoso', 'Sukosari 1', 'Maesan', 'Tegalampel', 'Tapen',
            'Prajekan', 'Tlogosari', 'Wringin', 'Curahdami', 'Tamanan',
            'Tenggarang', 'Tamankrocok', 'Wonosari', 'Klabang', 'Sukosari 2',
        ];
    }

    /** Urutkan daftar baris (object atau array) berdasarkan nama_bagian. */
    public function urutkan_upk(array $rows)
    {
        $urutan = array_flip($this->urutan_upk());
        $nama = function ($row) {
            if (is_array($row)) {
                return (string) $row['nama_bagian'];
            }
            if (is_object($row)) {
                return (string) $row->nama_bagian;
            }
            return '';
        };
        $posisi = function ($row) use ($urutan, $nama) {
            $kunci = strtolower(trim($nama($row)));
            foreach ($urutan as $nama_urutan => $indeks) {
                if (strtolower($nama_urutan) === $kunci) {
                    return $indeks;
                }
            }
            return PHP_INT_MAX;
        };

        usort($rows, function ($a, $b) use ($posisi, $nama) {
            $beda = $posisi($a) - $posisi($b);
            if ($beda !== 0) {
                return $beda;
            }
            return strcasecmp($nama($a), $nama($b));
        });

        return $rows;
    }

    public function upk_list()
    {
        $rows = $this->db->where('status_evkin', 1)
            ->get('bagian_upk')->result();
        return $this->urutkan_upk($rows);
    }

    public function upk($id)
    {
        return $this->db->get_where('bagian_upk', ['id_bagian' => (int) $id])->row();
    }

    /** Data historis perkembangan UPK (2023-2026) untuk satu UPK. */
    public function perkembangan_historis($id_upk)
    {
        return $this->db->where('id_upk', (int) $id_upk)
            ->order_by('tahun', 'ASC')
            ->order_by('bulan', 'ASC')
            ->get('mv_perkembangan_historis')->result();
    }

    /**
     * Realisasi input UPK (mv_evaluasi_detail) untuk satu UPK, mulai 2026.
     * Tahun 2023-2025 memakai data historis resmi, sedangkan 2026+ memakai
     * realisasi yang diinput UPK. Dikembalikan per tahun/bulan/kode indikator.
     */
    public function perkembangan_realisasi($id_upk, $tahun_min = 2026)
    {
        $this->db->select('e.tahun, e.bulan, i.kode, AVG(d.realisasi) AS nilai', false);
        $this->db->from('mv_evaluasi e');
        $this->db->join('mv_evaluasi_detail d', 'd.id_evaluasi = e.id_evaluasi');
        $this->db->join('mv_indikator i', 'i.id_indikator = d.id_indikator');
        $this->db->where('e.id_upk', (int) $id_upk);
        $this->db->where('e.tahun >=', (int) $tahun_min);
        $this->db->where_in('i.kode', ['REKENING', 'PENDAPATAN', 'PEMAKAIAN', 'POLA']);
        $this->db->where('d.realisasi IS NOT NULL', null, false);
        $this->db->group_by(['e.tahun', 'e.bulan', 'i.kode']);
        $this->db->order_by('e.tahun', 'ASC');
        $this->db->order_by('e.bulan', 'ASC');
        return $this->db->get()->result();
    }

    public function periode_status($tahun, $bulan)
    {
        $row = $this->db->get_where('mv_periode', [
            'tahun' => (int) $tahun,
            'bulan' => (int) $bulan,
        ])->row();
        return $row ? $row->status : 'BUKA';
    }

    public function periode_list($tahun)
    {
        $rows = $this->db->where('tahun', (int) $tahun)->get('mv_periode')->result();
        $map = [];
        foreach ($rows as $row) {
            $map[(int) $row->bulan] = $row;
        }
        return $map;
    }

    public function set_periode($tahun, $bulan, $status, $user, $keterangan = '')
    {
        $data = [
            'tahun'       => (int) $tahun,
            'bulan'       => (int) $bulan,
            'status'      => $status === 'KUNCI' ? 'KUNCI' : 'BUKA',
            'keterangan'  => $keterangan,
            'user_update' => $user,
            'updated_at'  => date('Y-m-d H:i:s'),
        ];
        $this->db->replace('mv_periode', $data);
    }
}

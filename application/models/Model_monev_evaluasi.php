<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_monev_evaluasi extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('model_monev');
        $this->load->model('model_monev_target');
        $this->load->library('monev_rkap', $this->model_monev->konfigurasi());
    }

    /**
     * Ubah angka kiriman form menjadi float.
     * Memakai normalisasi_angka agar "36.000.000" tidak menjadi 36
     * (cast (float) langsung berhenti di titik pertama).
     */
    protected function angka($nilai)
    {
        if ($nilai === null || $nilai === '') {
            return null;
        }
        return $this->monev_rkap->normalisasi_angka($nilai);
    }

    public function get($id)
    {
        return $this->db->select('e.*, u.nama_bagian, v.versi')
            ->from('mv_evaluasi e')
            ->join('bagian_upk u', 'u.id_bagian = e.id_upk', 'left')
            ->join('mv_target_versi v', 'v.id_versi = e.id_versi', 'left')
            ->where('e.id_evaluasi', (int) $id)
            ->get()->row();
    }

    public function get_periode($id_upk, $tahun, $bulan)
    {
        return $this->db->get_where('mv_evaluasi', [
            'id_upk' => (int) $id_upk,
            'tahun'  => (int) $tahun,
            'bulan'  => (int) $bulan,
        ])->row();
    }

    /**
     * Ambil header evaluasi; buat draft + snapshot target bila belum ada.
     * Mengembalikan array ['evaluasi'=>obj|null, 'pesan'=>string|null].
     */
    public function get_or_create($id_upk, $tahun, $bulan, $user = null)
    {
        $header = $this->get_periode($id_upk, $tahun, $bulan);
        if ($header) {
            $this->lengkapi_detail($header);
            return ['evaluasi' => $this->get($header->id_evaluasi), 'pesan' => null];
        }

        $target = $this->model_monev_target->target_bulan($tahun, $id_upk, $bulan);
        $indikator = $this->model_monev->indikator();
        $lengkap = count($target['nilai']) >= count($indikator) && count($indikator) > 0;

        if (!$target['id_versi'] || !$lengkap) {
            return [
                'evaluasi' => null,
                'pesan'    => 'Target RKAP untuk UPK ini pada periode tersebut belum lengkap. Silakan lengkapi target RKAP di menu Target RKAP.',
            ];
        }

        $this->db->trans_start();
        $this->db->insert('mv_evaluasi', [
            'id_upk'     => (int) $id_upk,
            'tahun'      => (int) $tahun,
            'bulan'      => (int) $bulan,
            'id_versi'   => (int) $target['id_versi'],
            'status'     => 'DRAFT',
            'user_input' => $user,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $id_evaluasi = (int) $this->db->insert_id();

        $detail = [];
        foreach ($indikator as $ind) {
            $detail[] = [
                'id_evaluasi'     => $id_evaluasi,
                'id_indikator'    => (int) $ind->id_indikator,
                'target'          => isset($target['nilai'][(int) $ind->id_indikator]) ? $target['nilai'][(int) $ind->id_indikator] : null,
                'updated_at'      => date('Y-m-d H:i:s'),
            ];
        }
        if ($detail) {
            $this->db->insert_batch('mv_evaluasi_detail', $detail);
        }
        $this->db->trans_complete();

        return ['evaluasi' => $this->get($id_evaluasi), 'pesan' => null];
    }

    /** Tambahkan detail yang belum ada (mis. indikator baru diaktifkan). */
    protected function lengkapi_detail($header)
    {
        $ada = $this->db->select('id_indikator')->where('id_evaluasi', $header->id_evaluasi)
            ->get('mv_evaluasi_detail')->result();
        $ada = array_map(function ($r) {
            return (int) $r->id_indikator;
        }, $ada);

        $target = $this->model_monev_target->target_bulan($header->tahun, $header->id_upk, $header->bulan);
        $baru = [];
        foreach ($this->model_monev->indikator() as $ind) {
            if (in_array((int) $ind->id_indikator, $ada, true)) {
                continue;
            }
            $baru[] = [
                'id_evaluasi'  => (int) $header->id_evaluasi,
                'id_indikator' => (int) $ind->id_indikator,
                'target'       => isset($target['nilai'][(int) $ind->id_indikator]) ? $target['nilai'][(int) $ind->id_indikator] : null,
                'updated_at'   => date('Y-m-d H:i:s'),
            ];
        }
        if ($baru) {
            $this->db->insert_batch('mv_evaluasi_detail', $baru);
        }
    }

    public function detail_rows($id_evaluasi)
    {
        return $this->db->select('d.*, i.kode, i.nama, i.kategori, i.satuan, i.jenis_penilaian, i.bobot,
                t.id_tl, t.masalah, t.tindakan')
            ->from('mv_evaluasi_detail d')
            ->join('mv_indikator i', 'i.id_indikator = d.id_indikator')
            ->join('mv_tindak_lanjut t', 't.id_detail = d.id_detail', 'left')
            ->where('d.id_evaluasi', (int) $id_evaluasi)
            ->order_by('i.urutan', 'ASC')
            ->get()->result();
    }

    /** Header + detail + skor untuk satu evaluasi. */
    public function lengkap($id_evaluasi)
    {
        $header = $this->get($id_evaluasi);
        if (!$header) {
            return null;
        }
        $detail = $this->detail_rows($id_evaluasi);
        return [
            'header'  => $header,
            'detail'  => $detail,
            'skor'    => $this->skor_dari_rows($detail),
            'lengkap' => $this->jumlah_terisi($detail) . '/' . count($detail),
        ];
    }

    public function jumlah_terisi(array $detail)
    {
        $n = 0;
        foreach ($detail as $row) {
            if ($row->realisasi !== null && $row->realisasi !== '') {
                $n++;
            }
        }
        return $n;
    }

    public function simpan($id_evaluasi, $nilai, $analisis, $tindak_lanjut, $catatan_upk, $user)
    {
        $header = $this->get($id_evaluasi);
        if (!$header) {
            return 'Evaluasi tidak ditemukan.';
        }
        if (!in_array($header->status, ['DRAFT', 'REVISION'], true)) {
            return 'Evaluasi berstatus ' . $header->status . ' dan tidak dapat diubah.';
        }
        if ($this->model_monev->periode_status($header->tahun, $header->bulan) === 'KUNCI') {
            return 'Periode ini sudah dikunci.';
        }

        $detail = $this->detail_rows($id_evaluasi);
        $map_kode = [];

        $this->db->trans_start();
        foreach ($detail as $row) {
            $id_ind = (int) $row->id_indikator;
            $map_kode[$id_ind] = $row;

            $realisasi = isset($nilai[$id_ind]) ? $this->angka($nilai[$id_ind]) : null;
            $target = $row->target !== null ? (float) $row->target : null;
            $capaian = $this->monev_rkap->hitung_capaian($target, $realisasi, $row->jenis_penilaian);
            $selisih = $this->monev_rkap->hitung_selisih($target, $realisasi);
            $status = $this->monev_rkap->status_indikator($capaian, $target, $realisasi, $row->jenis_penilaian);

            $this->db->where('id_detail', $row->id_detail)->update('mv_evaluasi_detail', [
                'realisasi'        => $realisasi,
                'selisih'          => $selisih,
                'capaian'          => $capaian,
                'status_indikator' => $status,
                'analisis'         => isset($analisis[$id_ind]) ? trim((string) $analisis[$id_ind]) : null,
                'updated_at'       => date('Y-m-d H:i:s'),
            ]);

            // UPK hanya mengisi permasalahan. Kolom tindak lanjut milik reviewer
            // jangan ikut terhapus saat UPK menyimpan draft.
            $masalah = isset($tindak_lanjut[$id_ind]['masalah'])
                ? trim((string) $tindak_lanjut[$id_ind]['masalah'])
                : '';
            $tl_lama = $this->db->get_where('mv_tindak_lanjut', ['id_detail' => (int) $row->id_detail])->row();
            if ($tl_lama) {
                $this->db->where('id_detail', (int) $row->id_detail)->update('mv_tindak_lanjut', [
                    'masalah'    => $masalah !== '' ? $masalah : null,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } elseif ($masalah !== '') {
                $this->db->insert('mv_tindak_lanjut', [
                    'id_detail'  => (int) $row->id_detail,
                    'masalah'    => $masalah,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        $this->db->where('id_evaluasi', $id_evaluasi)->update('mv_evaluasi', [
            'catatan_upk' => $catatan_upk,
            'user_input'  => $user,
            'updated_at'  => date('Y-m-d H:i:s'),
        ]);
        $this->db->trans_complete();

        return $this->db->trans_status() ? null : 'Gagal menyimpan evaluasi.';
    }

    /**
     * Simpan realisasi bulanan saja (dipakai form Target RKAP).
     * Analisis dan permasalahan yang sudah ada tidak diubah.
     *
     * @param array $nilai [id_indikator] => float|null
     */
    public function simpan_realisasi($id_evaluasi, array $nilai, $user = null)
    {
        $header = $this->get($id_evaluasi);
        if (!$header) {
            return 'Evaluasi tidak ditemukan.';
        }
        if (!in_array($header->status, ['DRAFT', 'REVISION'], true)) {
            return 'Evaluasi berstatus ' . $header->status . ' dan tidak dapat diubah.';
        }
        if ($this->model_monev->periode_status($header->tahun, $header->bulan) === 'KUNCI') {
            return 'Periode ini sudah dikunci.';
        }

        $this->db->trans_start();
        foreach ($this->detail_rows($id_evaluasi) as $row) {
            $id_ind = (int) $row->id_indikator;
            $realisasi = isset($nilai[$id_ind]) ? $this->angka($nilai[$id_ind]) : null;
            $target = $row->target !== null ? (float) $row->target : null;

            $this->db->where('id_detail', $row->id_detail)->update('mv_evaluasi_detail', [
                'realisasi'        => $realisasi,
                'selisih'          => $this->monev_rkap->hitung_selisih($target, $realisasi),
                'capaian'          => $this->monev_rkap->hitung_capaian($target, $realisasi, $row->jenis_penilaian),
                'status_indikator' => $this->monev_rkap->status_indikator(
                    $this->monev_rkap->hitung_capaian($target, $realisasi, $row->jenis_penilaian),
                    $target,
                    $realisasi,
                    $row->jenis_penilaian
                ),
                'updated_at'       => date('Y-m-d H:i:s'),
            ]);
        }

        $this->db->where('id_evaluasi', $id_evaluasi)->update('mv_evaluasi', [
            'user_input' => $user,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->trans_complete();

        return $this->db->trans_status() ? null : 'Gagal menyimpan realisasi.';
    }

    /**
     * Sinkronkan snapshot target pada detail evaluasi setelah target RKAP
     * diubah dari menu Target RKAP, lalu hitung ulang capaian/selisih/status.
     *
     * Tanpa ini menu admin/SPI (dashboard, ranking, detail evaluasi) tetap
     * menampilkan target lama karena detail evaluasi menyimpan snapshot.
     * Hanya berlaku saat evaluasi masih DRAFT/REVISION.
     *
     * @param array $nilai [id_indikator] => float|null
     */
    public function sinkron_target($id_evaluasi, array $nilai)
    {
        $header = $this->get($id_evaluasi);
        if (!$header) {
            return 'Evaluasi tidak ditemukan.';
        }
        if (!in_array($header->status, ['DRAFT', 'REVISION'], true)) {
            return 'Evaluasi berstatus ' . $header->status . ' dan target tidak dapat disinkronkan.';
        }

        $this->db->trans_start();
        foreach ($this->detail_rows($id_evaluasi) as $row) {
            $id_ind = (int) $row->id_indikator;
            if (!array_key_exists($id_ind, $nilai)) {
                continue;
            }

            $target = $nilai[$id_ind] !== null ? (float) $nilai[$id_ind] : null;
            $realisasi = $row->realisasi !== null ? (float) $row->realisasi : null;
            $capaian = $this->monev_rkap->hitung_capaian($target, $realisasi, $row->jenis_penilaian);

            $this->db->where('id_detail', $row->id_detail)->update('mv_evaluasi_detail', [
                'target'           => $target,
                'selisih'          => $this->monev_rkap->hitung_selisih($target, $realisasi),
                'capaian'          => $capaian,
                'status_indikator' => $this->monev_rkap->status_indikator($capaian, $target, $realisasi, $row->jenis_penilaian),
                'updated_at'       => date('Y-m-d H:i:s'),
            ]);
        }

        $this->db->where('id_evaluasi', $id_evaluasi)->update('mv_evaluasi', [
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        $this->db->trans_complete();

        return $this->db->trans_status() ? null : 'Gagal menyinkronkan target.';
    }

    /** Daftar indikator yang belum diisi realisasinya. */
    public function belum_lengkap($id_evaluasi)
    {
        $kurang = [];
        foreach ($this->detail_rows($id_evaluasi) as $row) {
            if ($row->realisasi === null || $row->realisasi === '') {
                $kurang[] = $row->nama;
            }
        }
        return $kurang;
    }

    public function submit($id_evaluasi, $user)
    {
        $header = $this->get($id_evaluasi);
        if (!$header) {
            return 'Evaluasi tidak ditemukan.';
        }
        if (!in_array($header->status, ['DRAFT', 'REVISION'], true)) {
            return 'Evaluasi tidak dapat disubmit pada status ini.';
        }
        if ($this->model_monev->periode_status($header->tahun, $header->bulan) === 'KUNCI') {
            return 'Periode ini sudah dikunci.';
        }
        $kurang = $this->belum_lengkap($id_evaluasi);
        if ($kurang) {
            return 'Realisasi belum lengkap: ' . implode(', ', $kurang);
        }

        // Analisis wajib untuk indikator yang tidak tercapai / melebihi batas.
        // Bila konfigurasi "Wajib analisis" = semua indikator, semua indikator wajib dianalisis.
        $wajib_semua = (int) $this->monev_rkap->cfg('wajib_analisis') === 1;
        $tanpa_analisis = [];
        foreach ($this->detail_rows($id_evaluasi) as $row) {
            $wajib = $wajib_semua || $row->status_indikator !== 'Tercapai';
            if ($wajib && trim((string) $row->analisis) === '') {
                $tanpa_analisis[] = $row->nama;
            }
        }
        if ($tanpa_analisis) {
            return ($wajib_semua ? 'Semua indikator wajib diberi analisis. ' : '')
                . 'Analisis penyebab belum diisi untuk indikator: ' . implode(', ', $tanpa_analisis);
        }

        // Catatan koreksi reviewer dianggap sudah ditindaklanjuti saat disubmit ulang.
        $this->db->where('id_evaluasi', $id_evaluasi)->update('mv_evaluasi_detail', [
            'catatan_review' => null,
        ]);

        $this->db->where('id_evaluasi', $id_evaluasi)->update('mv_evaluasi', [
            'status'     => 'SUBMITTED',
            'tgl_submit' => date('Y-m-d H:i:s'),
            'user_input' => $user,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        return null;
    }

    /**
     * Keputusan review: setujui (APPROVED, dikunci) atau kembalikan (REVISION).
     *
     * @param array $catatan_detail [id_indikator] => catatan koreksi per indikator
     */
    public function review($id_evaluasi, $keputusan, $catatan, $user, array $catatan_detail = [])
    {
        $header = $this->get($id_evaluasi);
        if (!$header) {
            return 'Evaluasi tidak ditemukan.';
        }
        if ($header->status !== 'SUBMITTED') {
            return 'Hanya evaluasi berstatus SUBMITTED yang dapat direview.';
        }
        $keputusan = $keputusan === 'APPROVE' ? 'APPROVE' : 'REVISI';
        if ($keputusan === 'REVISI' && trim((string) $catatan) === '') {
            return 'Catatan wajib diisi saat mengembalikan untuk revisi.';
        }

        $this->db->trans_start();

        // Catatan koreksi per indikator: disimpan saat revisi, dibersihkan
        // setelah disetujui karena sudah tidak relevan.
        foreach ($this->detail_rows($id_evaluasi) as $row) {
            $id_ind = (int) $row->id_indikator;
            $isi = isset($catatan_detail[$id_ind]) ? trim((string) $catatan_detail[$id_ind]) : '';
            $this->db->where('id_detail', (int) $row->id_detail)->update('mv_evaluasi_detail', [
                'catatan_review' => ($keputusan === 'REVISI' && $isi !== '') ? $isi : null,
            ]);
        }

        $this->db->where('id_evaluasi', $id_evaluasi)->update('mv_evaluasi', [
            'status'         => $keputusan === 'APPROVE' ? 'APPROVED' : 'REVISION',
            'user_review'    => $user,
            'tgl_review'     => date('Y-m-d H:i:s'),
            'catatan_review' => $catatan,
            'updated_at'     => date('Y-m-d H:i:s'),
        ]);
        $this->db->insert('mv_review', [
            'id_evaluasi' => (int) $id_evaluasi,
            'user_review' => $user,
            'keputusan'   => $keputusan,
            'catatan'     => $catatan,
            'created_at'  => date('Y-m-d H:i:s'),
        ]);
        $this->db->trans_complete();
        return $this->db->trans_status() ? null : 'Gagal menyimpan review.';
    }

    /**
     * Tindak lanjut diisi reviewer/SPI, bukan UPK.
     */
    public function simpan_tindak_lanjut($id_evaluasi, $tindak_lanjut)
    {
        $header = $this->get($id_evaluasi);
        if (!$header) {
            return 'Evaluasi tidak ditemukan.';
        }
        if ($header->status === 'DRAFT') {
            return 'Tindak lanjut baru dapat diisi setelah UPK menyimpan atau mensubmit evaluasi.';
        }

        $this->db->trans_start();
        foreach ($this->detail_rows($id_evaluasi) as $row) {
            $id_ind = (int) $row->id_indikator;
            if (!isset($tindak_lanjut[$id_ind])) {
                continue;
            }
            $tl = $tindak_lanjut[$id_ind];
            $tindakan = isset($tl['tindakan']) ? trim((string) $tl['tindakan']) : '';

            $lama = $this->db->get_where('mv_tindak_lanjut', ['id_detail' => (int) $row->id_detail])->row();
            if ($lama) {
                $this->db->where('id_detail', (int) $row->id_detail)->update('mv_tindak_lanjut', [
                    'tindakan'   => $tindakan !== '' ? $tindakan : null,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            } elseif ($tindakan !== '') {
                $this->db->insert('mv_tindak_lanjut', [
                    'id_detail'  => (int) $row->id_detail,
                    'tindakan'   => $tindakan,
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
        $this->db->trans_complete();

        return $this->db->trans_status() ? null : 'Gagal menyimpan tindak lanjut.';
    }

    public function riwayat_review($id_evaluasi)
    {
        return $this->db->where('id_evaluasi', (int) $id_evaluasi)
            ->order_by('id_review', 'ASC')->get('mv_review')->result();
    }

    protected function skor_dari_rows(array $rows)
    {
        $baris = [];
        foreach ($rows as $row) {
            $baris[] = [
                'capaian' => $row->capaian !== null ? (float) $row->capaian : null,
                'bobot'   => (float) $row->bobot,
            ];
        }
        return $this->monev_rkap->hitung_skor($baris);
    }

    public function skor($id_evaluasi)
    {
        return $this->skor_dari_rows($this->detail_rows($id_evaluasi));
    }

    /**
     * Daftar evaluasi satu periode.
     */
    public function daftar($tahun, $bulan = null, $id_upk = null, $status = null)
    {
        $this->db->select('e.*, u.nama_bagian, v.versi')
            ->from('mv_evaluasi e')
            ->join('bagian_upk u', 'u.id_bagian = e.id_upk', 'left')
            ->join('mv_target_versi v', 'v.id_versi = e.id_versi', 'left')
            ->where('e.tahun', (int) $tahun);
        if ($bulan) {
            $this->db->where('e.bulan', (int) $bulan);
        }
        if ($id_upk) {
            $this->db->where('e.id_upk', (int) $id_upk);
        }
        if ($status) {
            if (is_array($status)) {
                $this->db->where_in('e.status', $status);
            } else {
                $this->db->where('e.status', $status);
            }
        }
        return $this->model_monev->urutkan_upk($this->db->get()->result());
    }

    /** Skor + peringkat seluruh UPK untuk satu periode. */
    public function ranking($tahun, $bulan, array $status = ['SUBMITTED', 'APPROVED'], $id_upk = null)
    {
        $rows = $this->daftar($tahun, $bulan, $id_upk, $status);
        $hasil = [];
        foreach ($rows as $row) {
            $detail = $this->detail_rows($row->id_evaluasi);
            $hasil[] = [
                'evaluasi'  => $row,
                'skor'      => $this->skor_dari_rows($detail),
                'terisi'    => $this->jumlah_terisi($detail),
                'total'     => count($detail),
                'kategori'  => $this->monev_rkap->kategori_skor($this->skor_dari_rows($detail)),
            ];
        }

        usort($hasil, function ($a, $b) {
            if ($a['skor'] === null && $b['skor'] === null) {
                return strcmp($a['evaluasi']->nama_bagian, $b['evaluasi']->nama_bagian);
            }
            if ($a['skor'] === null) {
                return 1;
            }
            if ($b['skor'] === null) {
                return -1;
            }
            if ($a['skor'] == $b['skor']) {
                return strcmp($a['evaluasi']->nama_bagian, $b['evaluasi']->nama_bagian);
            }
            return $a['skor'] < $b['skor'] ? 1 : -1;
        });

        $rank = 0;
        $skor_sebelum = null;
        foreach ($hasil as $i => $row) {
            if ($row['skor'] !== null && $row['skor'] !== $skor_sebelum) {
                $rank = $i + 1;
                $skor_sebelum = $row['skor'];
            }
            $hasil[$i]['rank'] = $row['skor'] === null ? null : $rank;
        }
        return $hasil;
    }

    /**
     * Raport pengisian tiap UPK untuk satu periode: status target, jumlah
     * realisasi yang terisi, dan status evaluasi (Draft/Submit/Revisi/Approve).
     * Dipakai menu Master > Raport Pengisian UPK agar terlihat unit yang
     * belum mengerjakan.
     *
     * @return array daftar baris per UPK beserta ringkasan hitungan status
     */
    public function raport_upk($tahun, $bulan)
    {
        $tahun = (int) $tahun;
        $bulan = (int) $bulan;

        $indikator = $this->model_monev->indikator();
        $id_indikator = array_map(function ($ind) {
            return (int) $ind->id_indikator;
        }, $indikator);
        $total_indikator = count($id_indikator);

        // Jumlah sel target yang terisi per UPK pada periode ini.
        $target = [];
        $versi = $this->model_monev_target->versi_aktif($tahun);
        if ($versi && $id_indikator) {
            $rows = $this->db->select('id_upk, COUNT(*) AS jumlah, MAX(created_at) AS terakhir')
                ->where('id_versi', (int) $versi->id_versi)
                ->where('bulan', $bulan)
                ->where_in('id_indikator', $id_indikator)
                ->group_by('id_upk')
                ->get('mv_target')->result();
            foreach ($rows as $row) {
                $target[(int) $row->id_upk] = [
                    'jumlah'   => (int) $row->jumlah,
                    'terakhir' => $row->terakhir,
                ];
            }
        }

        // Header evaluasi + jumlah realisasi terisi per UPK.
        $evaluasi = [];
        if ($id_indikator) {
            $this->db->select('e.id_evaluasi, e.id_upk, e.status, e.tgl_submit, e.tgl_review, e.updated_at,
                    SUM(CASE WHEN d.realisasi IS NOT NULL THEN 1 ELSE 0 END) AS realisasi_terisi', false)
                ->from('mv_evaluasi e')
                ->join('mv_evaluasi_detail d', 'd.id_evaluasi = e.id_evaluasi', 'left')
                ->where('e.tahun', $tahun)
                ->where('e.bulan', $bulan)
                ->where_in('d.id_indikator', $id_indikator)
                ->group_by('e.id_evaluasi');
            foreach ($this->db->get()->result() as $row) {
                $evaluasi[(int) $row->id_upk] = $row;
            }
        }

        $hasil = [];
        $rekap = ['BELUM' => 0, 'TARGET' => 0, 'DRAFT' => 0, 'REVISION' => 0, 'SUBMITTED' => 0, 'APPROVED' => 0];
        foreach ($this->model_monev->upk_list() as $upk) {
            $id_upk = (int) $upk->id_bagian;
            $target_terisi = isset($target[$id_upk]) ? $target[$id_upk]['jumlah'] : 0;
            $ev = isset($evaluasi[$id_upk]) ? $evaluasi[$id_upk] : null;

            if ($ev) {
                $status = $ev->status;
            } elseif ($target_terisi > 0) {
                $status = 'TARGET';
            } else {
                $status = 'BELUM';
            }

            $rekap[$status] = isset($rekap[$status]) ? $rekap[$status] + 1 : 1;
            $hasil[] = [
                'id_upk'           => $id_upk,
                'nama_bagian'      => $upk->nama_bagian,
                'target_terisi'    => $target_terisi,
                'target_terakhir'  => isset($target[$id_upk]) ? $target[$id_upk]['terakhir'] : null,
                'id_evaluasi'      => $ev ? (int) $ev->id_evaluasi : null,
                'status'           => $status,
                'realisasi_terisi' => $ev ? (int) $ev->realisasi_terisi : 0,
                'tgl_submit'       => $ev ? $ev->tgl_submit : null,
                'tgl_review'       => $ev ? $ev->tgl_review : null,
                'updated_at'       => $ev ? $ev->updated_at : null,
            ];
        }

        return [
            'baris'            => $hasil,
            'rekap'            => $rekap,
            'total_upk'        => count($hasil),
            'total_indikator'  => $total_indikator,
        ];
    }

    public function rekap_status($tahun, $bulan)
    {
        $rows = $this->db->select('status, COUNT(*) AS jumlah')
            ->where(['tahun' => (int) $tahun, 'bulan' => (int) $bulan])
            ->group_by('status')->get('mv_evaluasi')->result();

        $rekap = ['DRAFT' => 0, 'SUBMITTED' => 0, 'REVISION' => 0, 'APPROVED' => 0, 'BELUM' => 0];
        $terisi = 0;
        foreach ($rows as $row) {
            $rekap[$row->status] = (int) $row->jumlah;
            $terisi += (int) $row->jumlah;
        }
        $rekap['BELUM'] = max(0, count($this->model_monev->upk_list()) - $terisi);
        return $rekap;
    }

    /** Total target & realisasi indikator keuangan/pelayanan satu periode. */
    public function ringkasan_periode($tahun, $bulan)
    {
        $rows = $this->db->select('i.kode, SUM(d.target) AS target, SUM(d.realisasi) AS realisasi')
            ->from('mv_evaluasi_detail d')
            ->join('mv_evaluasi e', 'e.id_evaluasi = d.id_evaluasi')
            ->join('mv_indikator i', 'i.id_indikator = d.id_indikator')
            ->where(['e.tahun' => (int) $tahun, 'e.bulan' => (int) $bulan])
            ->where_in('e.status', ['SUBMITTED', 'APPROVED'])
            ->group_by('i.kode')->get()->result();

        $hasil = [];
        foreach ($rows as $row) {
            $hasil[$row->kode] = [
                'target'    => $row->target !== null ? (float) $row->target : null,
                'realisasi' => $row->realisasi !== null ? (float) $row->realisasi : null,
            ];
        }
        return $hasil;
    }

    /**
     * Kumulatif Januari s.d. bulan tertentu per UPK.
     * Menggunakan metode_akumulasi tiap indikator (sum/avg/last).
     */
    public function kumulatif($tahun, $sampai_bulan, $id_upk = null)
    {
        $this->db->select('e.id_upk, u.nama_bagian, e.status, d.id_indikator, d.target, d.realisasi, e.bulan, i.metode_akumulasi')
            ->from('mv_evaluasi_detail d')
            ->join('mv_evaluasi e', 'e.id_evaluasi = d.id_evaluasi')
            ->join('bagian_upk u', 'u.id_bagian = e.id_upk', 'left')
            ->join('mv_indikator i', 'i.id_indikator = d.id_indikator')
            ->where('e.tahun', (int) $tahun)
            ->where('e.bulan <=', (int) $sampai_bulan)
            ->where_in('e.status', ['SUBMITTED', 'APPROVED']);
        if ($id_upk) {
            $this->db->where('e.id_upk', (int) $id_upk);
        }
        $rows = $this->db->order_by('u.nama_bagian', 'ASC')->order_by('e.bulan', 'ASC')->get()->result();

        $kumpul = [];
        foreach ($rows as $row) {
            $upk = (int) $row->id_upk;
            if (!isset($kumpul[$upk])) {
                $kumpul[$upk] = [
                    'id_upk'      => $upk,
                    'nama_bagian' => $row->nama_bagian,
                    'status'      => $row->status,
                    'indikator'   => [],
                ];
            }
            $id_ind = (int) $row->id_indikator;
            if (!isset($kumpul[$upk]['indikator'][$id_ind])) {
                $kumpul[$upk]['indikator'][$id_ind] = [
                    'metode'     => $row->metode_akumulasi,
                    'target'     => [],
                    'realisasi'  => [],
                ];
            }
            $kumpul[$upk]['indikator'][$id_ind]['target'][(int) $row->bulan] =
                $row->target !== null ? (float) $row->target : null;
            $kumpul[$upk]['indikator'][$id_ind]['realisasi'][(int) $row->bulan] =
                $row->realisasi !== null ? (float) $row->realisasi : null;
        }

        $indikator = $this->model_monev->indikator_map();
        $hasil = [];
        foreach ($kumpul as $upk) {
            $baris_skor = [];
            foreach ($indikator as $id_ind => $ind) {
                if (!isset($upk['indikator'][$id_ind])) {
                    continue;
                }
                $data = $upk['indikator'][$id_ind];
                $target = $this->monev_rkap->agregat($data['target'], $data['metode']);
                $realisasi = $this->monev_rkap->agregat($data['realisasi'], $data['metode']);
                $capaian = $this->monev_rkap->hitung_capaian($target, $realisasi, $ind->jenis_penilaian);
                $upk['indikator'][$id_ind]['target_kumulatif'] = $target;
                $upk['indikator'][$id_ind]['realisasi_kumulatif'] = $realisasi;
                $upk['indikator'][$id_ind]['capaian'] = $capaian;
                $upk['indikator'][$id_ind]['status'] = $this->monev_rkap->status_indikator($capaian, $target, $realisasi, $ind->jenis_penilaian);
                $baris_skor[] = ['capaian' => $capaian, 'bobot' => (float) $ind->bobot];
            }
            $upk['skor'] = $this->monev_rkap->hitung_skor($baris_skor);
            $upk['kategori'] = $this->monev_rkap->kategori_skor($upk['skor']);
            $hasil[] = $upk;
        }

        usort($hasil, function ($a, $b) {
            if ($a['skor'] === null) {
                return 1;
            }
            if ($b['skor'] === null) {
                return -1;
            }
            return $a['skor'] == $b['skor'] ? 0 : ($a['skor'] < $b['skor'] ? 1 : -1);
        });
        $rank = 0;
        $prev = null;
        foreach ($hasil as $i => $row) {
            if ($row['skor'] !== null && $row['skor'] !== $prev) {
                $rank = $i + 1;
                $prev = $row['skor'];
            }
            $hasil[$i]['rank'] = $row['skor'] === null ? null : $rank;
        }
        return $hasil;
    }

    /** Rata-rata skor per bulan untuk tren. */
    public function tren_skor($tahun, $id_upk = null)
    {
        $hasil = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $rows = $this->db->select('e.id_evaluasi')
                ->from('mv_evaluasi e')
                ->where(['e.tahun' => (int) $tahun, 'e.bulan' => $bulan])
                ->where_in('e.status', ['SUBMITTED', 'APPROVED']);
            if ($id_upk) {
                $this->db->where('e.id_upk', (int) $id_upk);
            }
            $rows = $this->db->get()->result();

            $skor = [];
            foreach ($rows as $row) {
                $s = $this->skor($row->id_evaluasi);
                if ($s !== null) {
                    $skor[] = $s;
                }
            }
            $hasil[$bulan] = $skor ? round(array_sum($skor) / count($skor), 2) : null;
        }
        return $hasil;
    }

    /** Matriks capaian semua UPK x indikator untuk satu periode. */
    public function perbandingan($tahun, $bulan, array $status = ['SUBMITTED', 'APPROVED'])
    {
        $daftar = $this->daftar($tahun, $bulan, null, $status);
        $indikator = $this->model_monev->indikator();
        $hasil = [];
        foreach ($daftar as $ev) {
            $baris = [];
            foreach ($this->detail_rows($ev->id_evaluasi) as $d) {
                $baris[(int) $d->id_indikator] = $d;
            }
            $hasil[] = [
                'evaluasi' => $ev,
                'detail'   => $baris,
                'skor'     => $this->skor_dari_rows(array_values($baris)),
            ];
        }
        usort($hasil, function ($a, $b) {
            if ($a['skor'] === null) {
                return 1;
            }
            if ($b['skor'] === null) {
                return -1;
            }
            return $a['skor'] == $b['skor'] ? 0 : ($a['skor'] < $b['skor'] ? 1 : -1);
        });
        return ['indikator' => $indikator, 'baris' => $hasil];
    }

    public function tindak_lanjut_belum($tahun, $bulan = null, $id_upk = null)
    {
        $this->db->from('mv_evaluasi_detail d')
            ->join('mv_evaluasi e', 'e.id_evaluasi = d.id_evaluasi')
            ->join('mv_tindak_lanjut t', 't.id_detail = d.id_detail', 'left')
            ->where('e.tahun', (int) $tahun)
            ->where('d.status_indikator !=', 'Tercapai')
            ->group_start()
                ->where('t.tindakan IS NULL', null, false)
                ->or_where('t.tindakan', '')
            ->group_end();
        if ($bulan) {
            $this->db->where('e.bulan', (int) $bulan);
        }
        if ($id_upk) {
            $this->db->where('e.id_upk', (int) $id_upk);
        }
        return (int) $this->db->count_all_results();
    }
}

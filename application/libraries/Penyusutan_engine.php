<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Mesin penyusutan sesuai SK 188/35/430.12/2022.
 *
 * Satu-satunya tempat rumus penyusutan. Semua laporan memakai kelas ini,
 * sehingga tidak ada lagi salinan rumus yang bisa berbeda pendapat.
 *
 * Padanan rumus di file Excel DINAMIS (sheet PERHITUNGAN):
 *   O  hp_awal        P  penambahan      Q  pengurangan     R  hp_akhir
 *   S  akm_awal       T  penyusutan      U  akm_akhir       V  nilai_buku
 *   W  tahun ke-      X  NBV awal        Y  dasar           Z  sisa maks
 */
class Penyusutan_engine
{
    private $CI;
    private $cache_master = null;
    private $cache_ledger = array();

    public function __construct()
    {
        $this->CI = &get_instance();
    }

    /* ------------------------------------------------------------------
     * Data dasar
     * ---------------------------------------------------------------- */

    public function master()
    {
        if ($this->cache_master === null) {
            $this->cache_master = $this->CI->db
                ->select('id_asset, kode_asset, golongan, kelompok, upk, nama_asset, tanggal,
                          umur, tarif, metode, harga_perolehan, tanggal_hapus, nilai_jual,
                          status, asal')
                ->from('asset_baru_master')
                ->order_by('CAST(SUBSTRING(kode_asset, 5) AS UNSIGNED)', 'ASC', false)
                ->get()->result();
        }

        return $this->cache_master;
    }

    public function ledger($tahun)
    {
        if (!isset($this->cache_ledger[$tahun])) {
            $rows = $this->CI->db->where('tahun', $tahun)->get('asset_baru_tahun')->result();
            $map = array();
            foreach ($rows as $r) {
                $map[(int)$r->id_asset] = $r;
            }
            $this->cache_ledger[$tahun] = $map;
        }

        return $this->cache_ledger[$tahun];
    }

    public function parameter($nama, $default = null)
    {
        $row = $this->CI->db->where('nama_parameter', $nama)->get('asset_baru_parameter')->row();

        return $row ? $row->nilai : $default;
    }

    /* ------------------------------------------------------------------
     * Inti perhitungan
     * ---------------------------------------------------------------- */

    /**
     * Menghitung satu tahun untuk seluruh aset.
     * $sebelum = baris tahun sebelumnya, key id_asset (null berarti mulai dari master).
     * Hasil tidak ditulis ke database; pemanggil yang menentukan.
     */
    public function hitung_dari($tahun, $sebelum)
    {
        $koreksi = $this->parameter('KoreksiResidual', 'TIDAK');
        $hasil = array();

        foreach ($this->master() as $a) {
            $prev = isset($sebelum[(int)$a->id_asset]) ? $sebelum[(int)$a->id_asset] : null;
            $hasil[(int)$a->id_asset] = $this->_satu_aset($a, $tahun, $prev, $koreksi);
        }

        return $hasil;
    }

    /**
     * Mengembalikan baris satu tahun.
     * - Kalau tahun itu sudah tersimpan di buku besar (IMPOR/TUTUP), pakai apa adanya.
     * - Kalau belum, dihitung berantai dari tahun tersimpan terakhir.
     */
    public function hitung($tahun)
    {
        $tersimpan = $this->ledger($tahun);
        if (!empty($tersimpan)) {
            return $this->lengkapi($tersimpan);
        }

        return $this->proyeksi($tahun);
    }

    /**
     * Melengkapi baris buku besar (yang hanya berisi angka) dengan data master,
     * sehingga bentuknya sama dengan hasil hitung langsung.
     * Dipakai supaya laporan tahun yang sudah ditutup tetap punya golongan/UPK.
     *
     * Aset yang belum punya baris di buku besar (misalnya baru diinput pada
     * tahun berjalan) ikut dihitung di sini agar langsung muncul di laporan.
     */
    public function lengkapi($tersimpan)
    {
        if (empty($tersimpan)) {
            return array();
        }

        $master = array();
        foreach ($this->master() as $a) {
            $master[(int)$a->id_asset] = $a;
        }

        $contoh = reset($tersimpan);
        $tahun = (int)$contoh->tahun;
        $koreksi = $this->parameter('KoreksiResidual', 'TIDAK');
        $sebelum = $this->ledger($tahun - 1);

        $hasil = array();
        foreach ($tersimpan as $id => $r) {
            $id = (int)$id;
            $a = isset($master[$id]) ? $master[$id] : null;
            $hasil[$id] = $this->_bentuk($a, $tahun, array(
                'hp_awal'     => $r->hp_awal,
                'penambahan'  => $r->penambahan,
                'pengurangan' => $r->pengurangan,
                'hp_akhir'    => $r->hp_akhir,
                'akm_awal'    => $r->akm_awal,
                'penyusutan'  => $r->penyusutan,
                'akm_akhir'   => $r->akm_akhir,
                'nilai_buku'  => $r->nilai_buku,
                'sumber_data' => isset($r->sumber_data) ? $r->sumber_data : 'HITUNG',
            ));
        }

        foreach ($master as $id => $a) {
            if (isset($hasil[$id])) {
                continue;
            }

            $prev = isset($sebelum[$id]) ? $sebelum[$id] : null;
            $row = $this->_satu_aset($a, $tahun, $prev, $koreksi);

            // Aset yang belum ada pada tahun ini tidak perlu ditampilkan.
            if (
                $row->hp_akhir == 0 && $row->penambahan == 0 && $row->pengurangan == 0
                && $row->akm_akhir == 0 && $row->nilai_buku == 0
            ) {
                continue;
            }

            $hasil[$id] = $row;
        }

        return $hasil;
    }

    /**
     * Menghitung tahun berjalan tanpa menulis apa pun.
     * Dipakai untuk laporan dan untuk melihat proyeksi tahun depan.
     */
    public function proyeksi($tahun_target)
    {
        $tahun_awal = (int)$this->CI->db
            ->select_max('tahun')
            ->where('tahun <=', $tahun_target - 1)
            ->get('asset_baru_tahun')->row()->tahun;

        if ($tahun_awal <= 0) {
            return array();
        }

        $rows = $this->hitung($tahun_awal);

        for ($y = $tahun_awal + 1; $y <= $tahun_target; $y++) {
            $rows = $this->hitung_dari($y, $rows);
        }

        return $rows;
    }

    /**
     * Menyimpan hasil satu tahun ke buku besar. Dipakai oleh Tutup Buku.
     */
    public function simpan($tahun, $sumber_data, $pengguna)
    {
        $rows = $this->hitung($tahun);

        if (empty($rows)) {
            return 0;
        }

        $this->CI->db->trans_start();
        $this->CI->db->where('tahun', $tahun)->delete('asset_baru_tahun');

        $data = array();
        $waktu = date('Y-m-d H:i:s');
        foreach ($rows as $r) {
            $data[] = $this->_data_simpan($r, $tahun, $sumber_data, $waktu);
        }

        $this->CI->db->insert_batch('asset_baru_tahun', $data, 500);
        $this->CI->db->trans_complete();

        $this->cache_ledger = array();

        return count($data);
    }

    /**
     * Melengkapi buku besar tanpa menghapus baris yang sudah ada.
     *
     * Dipakai saat menutup tahun yang sebagian barisnya berasal dari impor
     * (2026): angka impor dipertahankan, hanya aset baru yang ditambahkan.
     */
    public function simpan_tambahan($tahun, $sumber_data, $pengguna)
    {
        $rows = $this->hitung($tahun);
        $ada = $this->ledger($tahun);

        $waktu = date('Y-m-d H:i:s');
        $data = array();
        foreach ($rows as $id => $r) {
            if (isset($ada[$id])) {
                continue;
            }
            $data[] = $this->_data_simpan($r, $tahun, $sumber_data, $waktu);
        }

        if (empty($data)) {
            return 0;
        }

        $this->CI->db->insert_batch('asset_baru_tahun', $data, 500);
        $this->cache_ledger = array();

        return count($data);
    }

    /**
     * Susunan kolom satu baris buku besar.
     */
    private function _data_simpan($r, $tahun, $sumber_data, $waktu)
    {
        return array(
            'id_asset'    => $r->id_asset,
            'tahun'       => $tahun,
            'hp_awal'     => $r->hp_awal,
            'penambahan'  => $r->penambahan,
            'pengurangan' => $r->pengurangan,
            'hp_akhir'    => $r->hp_akhir,
            'akm_awal'    => $r->akm_awal,
            'penyusutan'  => $r->penyusutan,
            'akm_akhir'   => $r->akm_akhir,
            'nilai_buku'  => $r->nilai_buku,
            'sumber_data' => $sumber_data,
            'created_at'  => $waktu,
        );
    }

    /**
     * Membuang cache agar perubahan data langsung terlihat.
     */
    public function bersihkan_cache()
    {
        $this->cache_master = null;
        $this->cache_ledger = array();
    }

    /**
     * Rumus satu aset untuk satu tahun.
     */
    private function _satu_aset($a, $tahun, $prev, $koreksi)
    {
        $hp = (float)$a->harga_perolehan;
        $tarif = (float)$a->tarif;
        $umur = (int)$a->umur;
        $metode = strtoupper(trim((string)$a->metode));

        $thn_perolehan = $a->tanggal ? (int)substr($a->tanggal, 0, 4) : 0;
        $thn_hapus = $a->tanggal_hapus ? (int)substr($a->tanggal_hapus, 0, 4) : null;

        // O - harga perolehan awal tahun
        if ($hp <= 0) {
            $o = $hp;
        } elseif ($thn_hapus === null) {
            $o = ($thn_perolehan < $tahun) ? $hp : 0;
        } else {
            $o = ($thn_hapus < $tahun) ? 0 : (($thn_perolehan < $tahun) ? $hp : 0);
        }

        // P - penambahan
        $p = ($thn_perolehan == $tahun && ($thn_hapus === null || $thn_hapus >= $tahun)) ? $hp : 0;

        // Q - pengurangan
        $q = ($thn_hapus !== null && $thn_hapus == $tahun) ? $hp : 0;

        // R - harga perolehan akhir
        $r = $o + $p - $q;

        // S - akumulasi awal
        $s = $prev ? (float)$prev->akm_akhir : 0;

        $dihapus = ($thn_hapus !== null && $thn_hapus <= $tahun);
        $w = $thn_perolehan ? $tahun - $thn_perolehan : 0;
        $x = $hp - $s;
        $z = max(0, $x - 1);
        $y = ($metode === 'GL') ? $hp : $x;

        // T - penyusutan tahun ini
        if ($dihapus || $hp <= 0 || $metode === 'TIDAK' || $umur <= 0) {
            $t = 0;
        } elseif ($w <= 0) {
            $t = 0;
        } elseif ($w > $umur) {
            $t = ($koreksi === 'YA') ? $z : 0;
        } elseif ($w == $umur) {
            $t = $z;
        } else {
            $t = min(max(0, $this->_tarif_penyusutan($y, $tarif)), $z);
        }

        // U - akumulasi akhir
        $u = $dihapus ? 0 : $s + $t;

        // V - nilai buku
        $v = $r - $u;

        return $this->_bentuk($a, $tahun, array(
            'hp_awal'     => $o,
            'penambahan'  => $p,
            'pengurangan' => $q,
            'hp_akhir'    => $r,
            'akm_awal'    => $s,
            'penyusutan'  => $t,
            'akm_akhir'   => $u,
            'nilai_buku'  => $v,
            'sumber_data' => 'HITUNG',
        ));
    }

    /**
     * Menyusun objek baris laporan dari data master + angka hasil hitung.
     * Semua kolom turunan (tahun ke-, NBV awal, dasar, status, catatan)
     * dihitung di sini supaya bentuknya seragam untuk tahun tersimpan
     * maupun tahun proyeksi.
     */
    private function _bentuk($a, $tahun, $angka)
    {
        $hp = $a
            ? (float)$a->harga_perolehan
            : (float)$angka['hp_akhir'] + (float)$angka['pengurangan'];
        $s = (float)$angka['akm_awal'];
        $umur = $a ? (int)$a->umur : 0;
        $tarif = $a ? (float)$a->tarif : 0.0;
        $metode = $a ? strtoupper(trim((string)$a->metode)) : 'TIDAK';
        $tanggal = $a ? $a->tanggal : null;
        $tanggal_hapus = $a ? $a->tanggal_hapus : null;

        $thn_perolehan = $tanggal ? (int)substr($tanggal, 0, 4) : 0;
        $thn_hapus = $tanggal_hapus ? (int)substr($tanggal_hapus, 0, 4) : null;

        $w = $thn_perolehan ? $tahun - $thn_perolehan : 0;
        $x = $hp - $s;
        $z = max(0, $x - 1);
        $y = ($metode === 'GL') ? $hp : $x;
        $dihapus = ($thn_hapus !== null && $thn_hapus <= $tahun);

        if ($hp < 0) {
            $status_tahun = 'Penghapusan';
        } elseif ($dihapus) {
            $status_tahun = 'Dihapus';
        } elseif (!$a) {
            $status_tahun = 'Data master tidak ditemukan';
        } elseif ($metode === 'TIDAK' || $umur <= 0) {
            $status_tahun = 'Tidak disusutkan';
        } elseif ($thn_perolehan == $tahun) {
            $status_tahun = 'Baru';
        } elseif ($w > $umur) {
            $status_tahun = 'Lewat umur';
        } elseif ($w == $umur) {
            $status_tahun = 'Tahun terakhir';
        } else {
            $status_tahun = 'Aktif';
        }

        $catatan = '';
        if ($hp > 0 && $umur > 0 && $w > $umur && $x > 1) {
            $catatan = 'Residual ' . number_format($x - 1, 0, ',', '.') . ' belum ditulis off';
        }

        return (object)array(
            'id_asset'      => $a ? (int)$a->id_asset : 0,
            'kode_asset'    => $a ? $a->kode_asset : null,
            'golongan'      => $a ? $a->golongan : null,
            'kelompok'      => $a ? $a->kelompok : null,
            'upk'           => $a ? $a->upk : null,
            'nama_asset'    => $a ? $a->nama_asset : null,
            'tanggal'       => $tanggal,
            'umur'          => $umur,
            'tarif'         => $tarif,
            'metode'        => $metode,
            'harga_perolehan' => $hp,
            'tanggal_hapus' => $tanggal_hapus,
            'nilai_jual'    => $a ? (float)$a->nilai_jual : 0.0,
            'status'        => $a ? $a->status : null,
            'asal'          => $a ? $a->asal : null,
            'tahun'         => $tahun,
            'hp_awal'       => (float)$angka['hp_awal'],
            'penambahan'    => (float)$angka['penambahan'],
            'pengurangan'   => (float)$angka['pengurangan'],
            'hp_akhir'      => (float)$angka['hp_akhir'],
            'akm_awal'      => (float)$angka['akm_awal'],
            'penyusutan'    => (float)$angka['penyusutan'],
            'akm_akhir'     => (float)$angka['akm_akhir'],
            'nilai_buku'    => (float)$angka['nilai_buku'],
            'tahun_ke'      => $w,
            'nbv_awal'      => $x,
            'dasar'         => $y,
            'sisa_maks'     => $z,
            'status_tahun'  => $status_tahun,
            'catatan'       => $catatan,
            'sumber_data'   => $angka['sumber_data'],
        );
    }

    /**
     * ROUNDDOWN(dasar * tarif / 100, 0) seperti Excel.
     */
    private function _tarif_penyusutan($dasar, $tarif)
    {
        $nilai = $dasar * $tarif / 100;

        return (int)floor($nilai + 1e-9);
    }

    /* ------------------------------------------------------------------
     * Bantuan laporan
     * ---------------------------------------------------------------- */

    public function total($rows)
    {
        $t = array(
            'n' => 0, 'hp' => 0, 'hp_awal' => 0, 'penambahan' => 0, 'pengurangan' => 0, 'hp_akhir' => 0,
            'akm_awal' => 0, 'penyusutan' => 0, 'akm_akhir' => 0, 'nilai_buku' => 0,
        );

        foreach ($rows as $r) {
            $t['n']++;
            $t['hp'] += $r->harga_perolehan;
            $t['hp_awal'] += $r->hp_awal;
            $t['penambahan'] += $r->penambahan;
            $t['pengurangan'] += $r->pengurangan;
            $t['hp_akhir'] += $r->hp_akhir;
            $t['akm_awal'] += $r->akm_awal;
            $t['penyusutan'] += $r->penyusutan;
            $t['akm_akhir'] += $r->akm_akhir;
            $t['nilai_buku'] += $r->nilai_buku;
        }

        return $t;
    }

    /**
     * Mengelompokkan baris berdasarkan satu kolom (golongan / upk / kelompok).
     */
    public function kelompokkan($rows, $kolom)
    {
        $out = array();
        foreach ($rows as $r) {
            $k = (string)$r->$kolom;
            if (!isset($out[$k])) {
                $out[$k] = array(
                    'n' => 0, 'hp' => 0, 'akm_awal' => 0, 'penyusutan' => 0,
                    'akm_akhir' => 0, 'nilai_buku' => 0, 'penambahan' => 0,
                    'pengurangan' => 0
                );
            }
            $out[$k]['n']++;
            $out[$k]['hp'] += $r->harga_perolehan;
            $out[$k]['penambahan'] += $r->penambahan;
            $out[$k]['pengurangan'] += $r->pengurangan;
            $out[$k]['akm_awal'] += $r->akm_awal;
            $out[$k]['penyusutan'] += $r->penyusutan;
            $out[$k]['akm_akhir'] += $r->akm_akhir;
            $out[$k]['nilai_buku'] += $r->nilai_buku;
        }
        ksort($out);

        return $out;
    }
}

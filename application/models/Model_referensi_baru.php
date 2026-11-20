<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Referensi tarif penyusutan.
 *
 * Dua tabel:
 *   asset_baru_tarif          daftar klasifikasi sesuai SK Direktur
 *   asset_baru_tarif_kelompok klasifikasi default per golongan + kelompok
 *
 * Tabel ini hanya memberi saran di form Tambah/Sunting Aset. Perhitungan
 * penyusutan tetap memakai umur, tarif, dan metode yang tersimpan pada
 * masing-masing aset.
 */
class Model_referensi_baru extends CI_Model
{
    /* ------------------------------------------------------------------
     * Membaca referensi
     * ---------------------------------------------------------------- */

    /**
     * @param bool $hanya_aktif true = hanya baris dengan aktif = 1
     */
    public function daftar_tarif($hanya_aktif = false)
    {
        if ($hanya_aktif) {
            $this->db->where('aktif', 1);
        }

        return $this->db
            ->order_by('urutan', 'ASC')
            ->order_by('id_tarif', 'ASC')
            ->get('asset_baru_tarif')
            ->result();
    }

    public function get_tarif($id)
    {
        return $this->db
            ->get_where('asset_baru_tarif', array('id_tarif' => (int) $id))
            ->row();
    }

    /**
     * Peta "golongan|kelompok" => id_tarif.
     */
    public function peta_kelompok()
    {
        $peta = array();

        foreach ($this->db->get('asset_baru_tarif_kelompok')->result() as $r) {
            $peta[$r->golongan . '|' . $r->kelompok] = $r->id_tarif === null
                ? null
                : (int) $r->id_tarif;
        }

        return $peta;
    }

    /**
     * Semua pasangan golongan + kelompok yang dipakai aset, lengkap dengan
     * jumlah aset dan klasifikasi default yang sedang berlaku.
     */
    public function pasangan_kelompok()
    {
        return $this->db
            ->select(
                'm.golongan, m.kelompok, COUNT(*) AS jumlah, '
                . 'p.id_tarif, t.klasifikasi, t.umur, t.tarif_gl, t.tarif_sm, t.metode',
                false
            )
            ->from('asset_baru_master m')
            ->join(
                'asset_baru_tarif_kelompok p',
                'p.golongan = m.golongan AND p.kelompok = m.kelompok',
                'left'
            )
            ->join('asset_baru_tarif t', 't.id_tarif = p.id_tarif', 'left')
            ->group_by(array(
                'm.golongan', 'm.kelompok', 'p.id_tarif',
                't.klasifikasi', 't.umur', 't.tarif_gl', 't.tarif_sm', 't.metode',
            ))
            ->order_by('m.golongan', 'ASC')
            ->order_by('m.kelompok', 'ASC')
            ->get()
            ->result();
    }

    /* ------------------------------------------------------------------
     * Mencocokkan aset lama dengan klasifikasi
     * ---------------------------------------------------------------- */

    /**
     * Cari id_tarif yang paling cocok untuk umur/tarif/metode yang tersimpan.
     * Dipakai agar form Sunting bisa menampilkan klasifikasi awal.
     *
     * @return int|null
     */
    public function cocokkan($umur, $tarif, $metode)
    {
        $umur = (int) $umur;
        $tarif = round((float) $tarif, 3);
        $metode = strtoupper(trim((string) $metode));
        $daftar = $this->daftar_tarif(true);

        // Tidak disusutkan: cocokkan lebih dulu supaya tanah tidak tertukar.
        foreach ($daftar as $t) {
            if (strtoupper($t->metode) === 'TIDAK'
                && ($metode === 'TIDAK' || $umur === 0)) {
                return (int) $t->id_tarif;
            }
        }

        // Pass 1: umur, metode, dan tarif yang sesuai kolom metodenya.
        foreach ($daftar as $t) {
            if ((int) $t->umur !== $umur || strtoupper($t->metode) !== $metode) {
                continue;
            }

            $acuan = $metode === 'SM' && $t->tarif_sm !== null
                ? (float) $t->tarif_sm
                : (float) $t->tarif_gl;

            if (abs($acuan - $tarif) < 0.01) {
                return (int) $t->id_tarif;
            }
        }

        // Pass 2: metode sama, tetapi tarif ada di kolom satunya
        // (mis. data lama memakai tarif SM walau metodenya GL).
        foreach ($daftar as $t) {
            if ((int) $t->umur !== $umur || strtoupper($t->metode) !== $metode) {
                continue;
            }

            if ($this->tarif_cocok($t, $tarif)) {
                return (int) $t->id_tarif;
            }
        }

        // Pass 3: abaikan metode, cukup umur dan tarif.
        foreach ($daftar as $t) {
            if ((int) $t->umur === $umur && $this->tarif_cocok($t, $tarif)) {
                return (int) $t->id_tarif;
            }
        }

        return null;
    }

    private function tarif_cocok($t, $tarif)
    {
        if (abs((float) $t->tarif_gl - $tarif) < 0.01) {
            return true;
        }

        return $t->tarif_sm !== null && abs((float) $t->tarif_sm - $tarif) < 0.01;
    }

    /* ------------------------------------------------------------------
     * Menyimpan perubahan
     * ---------------------------------------------------------------- */

    /**
     * @param array $baris id_tarif => array(umur, tarif_gl, tarif_sm, metode,
     *                     keterangan, aktif)
     * @return bool
     */
    public function simpan_tarif($baris)
    {
        $this->db->trans_start();

        foreach ($baris as $id => $r) {
            $this->db
                ->where('id_tarif', (int) $id)
                ->update('asset_baru_tarif', array(
                    'umur'       => (int) $r['umur'],
                    'tarif_gl'   => (float) $r['tarif_gl'],
                    'tarif_sm'   => $r['tarif_sm'] === null ? null : (float) $r['tarif_sm'],
                    'metode'     => strtoupper((string) $r['metode']),
                    'keterangan' => $r['keterangan'],
                    'aktif'      => (int) $r['aktif'],
                ));
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }

    /**
     * @param array $baris daftar array(golongan, kelompok, id_tarif)
     * @return bool
     */
    public function simpan_peta($baris)
    {
        $this->db->trans_start();

        foreach ($baris as $r) {
            $ada = $this->db
                ->get_where('asset_baru_tarif_kelompok', array(
                    'golongan' => $r['golongan'],
                    'kelompok' => $r['kelompok'],
                ))
                ->row();

            $nilai = array('id_tarif' => $r['id_tarif'] === null ? null : (int) $r['id_tarif']);

            if ($ada) {
                $this->db
                    ->where('id', (int) $ada->id)
                    ->update('asset_baru_tarif_kelompok', $nilai);
            } else {
                $this->db->insert('asset_baru_tarif_kelompok', array(
                    'golongan' => $r['golongan'],
                    'kelompok' => $r['kelompok'],
                    'id_tarif' => $nilai['id_tarif'],
                ));
            }
        }

        $this->db->trans_complete();

        return $this->db->trans_status();
    }
}

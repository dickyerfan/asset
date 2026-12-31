<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Jejak aktivitas modul monitoring & evaluasi RKAP.
 *
 * Tabel mv_log dibuat otomatis saat pertama dipakai agar tidak perlu
 * menjalankan SQL manual di luar modul.
 */
class Model_monev_log extends CI_Model
{
    private static $tabel_siap = false;

    /** Catat satu aktivitas pengguna. */
    public function catat($aksi, $id_data = null, $keterangan = null)
    {
        $this->pastikan_tabel();

        // Jam server bisa UTC; simpan waktu dalam WIB agar cocok dengan jam sebenarnya.
        date_default_timezone_set('Asia/Jakarta');

        $pengguna = $this->session->userdata('nama_lengkap');
        if (!$pengguna) {
            $pengguna = $this->session->userdata('nama_pengguna');
        }

        return $this->db->insert('mv_log', array(
            'waktu'      => date('Y-m-d H:i:s'),
            'pengguna'   => $pengguna ? $pengguna : 'sistem',
            'aksi'       => (string) $aksi,
            'id_data'    => $id_data === null ? null : (string) $id_data,
            'keterangan' => $keterangan,
        ));
    }

    /** Aktivitas terbaru, urut dari yang paling akhir. */
    public function terakhir($batas = 15)
    {
        $this->pastikan_tabel();

        return $this->db
            ->order_by('id_log', 'DESC')
            ->limit((int) $batas)
            ->get('mv_log')
            ->result();
    }

    /** Buat tabel log sekali saja untuk setiap request. */
    private function pastikan_tabel()
    {
        if (self::$tabel_siap) {
            return;
        }

        $this->db->query(
            'CREATE TABLE IF NOT EXISTS `mv_log` ('
            . '`id_log` int(11) NOT NULL AUTO_INCREMENT,'
            . '`waktu` datetime NOT NULL,'
            . '`pengguna` varchar(100) DEFAULT NULL,'
            . '`aksi` varchar(30) NOT NULL,'
            . '`id_data` varchar(50) DEFAULT NULL,'
            . '`keterangan` varchar(255) DEFAULT NULL,'
            . 'PRIMARY KEY (`id_log`),'
            . 'KEY `waktu` (`waktu`)'
            . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
        );

        self::$tabel_siap = true;
    }
}

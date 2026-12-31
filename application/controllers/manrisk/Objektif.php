<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Objektif RKAP 2027 & rekonsiliasi (ISO 31000 Klausa 6.3 — sasaran organisasi).
 *
 * Objektif adalah acuan "kenapa risiko ini penting"; status rekonsiliasi
 * menandai apakah keterkaitan risiko -> objektif sudah dikonfirmasi.
 */
class Objektif extends MY_Controller
{
    private $tujuan = 'manrisk/objektif';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Model_mri_lingkup');
        $this->load->model('Model_mri_register');
        $this->load->model('Model_mri_pengaturan');
    }

    public function index()
    {
        $tahun = $this->tahunAktif();
        $aksesSemua = $this->aksesSemuaUnit();

        // Unit aktif: null untuk Admin/role lintas unit (kecuali memilih unit
        // pada filter), id unit untuk UPK/unit lain.
        $unitSaya = $aksesSemua ? null : $this->unitPaksa();

        // Filter Unit/Bagian hanya untuk role lintas unit (Administrator,
        // Keuangan, Auditor, Publik). UPK/PIC tetap terkunci pada unitnya.
        $unitFilter = $unitSaya;
        if ($aksesSemua) {
            $pilihUnit = $this->teks('id_upk');
            if ($pilihUnit !== '' && ctype_digit($pilihUnit)) {
                $unitFilter = (int) $pilihUnit;
            }
        }

        $status   = $this->teks('status_rekonsiliasi');
        $f = ['tahun' => $tahun];
        if ($unitFilter !== null) {
            $f['id_upk'] = $unitFilter;
        }
        if ($status !== '') {
            $f['status_rekonsiliasi'] = $status;
        }

        // UPK/PIC hanya melihat objektif unitnya sendiri. Role lintas unit
        // (Administrator/Keuangan/Publik/Auditor) melihat seluruh unit, atau
        // satu unit bila filter Unit dipilih. Bila akun unit belum terhubung
        // ke unit mana pun, kosongkan daftar agar data unit lain tidak tampil.
        if ($aksesSemua || $unitSaya !== null) {
            $daftar = $this->Model_mri_lingkup->getObjektif(
                $tahun,
                null,
                $status !== '' ? $status : null,
                $unitFilter
            );
        } else {
            $daftar = [];
        }

        // Daftar unit untuk filter (hanya dipakai role lintas unit).
        $unitList = $this->db->from('bagian_upk')->order_by('id_bagian', 'ASC')->get()->result();
        $unitNama = null;
        if ($unitFilter !== null) {
            foreach ($unitList as $u) {
                if ((int) $u->id_bagian === (int) $unitFilter) {
                    $unitNama = $u->nama_bagian;
                    break;
                }
            }
        }

        // jumlah risiko terikat per objektif
        $terikat = [];
        foreach ($this->db->select('id_objektif, COUNT(*) AS jml', false)
            ->group_by('id_objektif')
            ->get('mri_risiko_objektif')->result() as $row) {
            $terikat[(int) $row->id_objektif] = (int) $row->jml;
        }

        // Kartu rekap mengikuti unit yang sama dengan tabel (bukan angka seluruh organisasi).
        $rekap = $this->Model_mri_lingkup->rekapRekonsiliasi($tahun, $unitFilter, $unitFilter);

        // Admin selalu boleh mengubah. Role lain (UPK/Staf) hanya boleh saat
        // kunci objektif_risiko di menu Pengaturan berstatus terbuka (0).
        $isAdmin = false;
        if (isset($this->session) && method_exists($this->session, 'userdata')) {
            $bagian = $this->session->userdata('bagian');
            $level  = $this->session->userdata('level');
            if ($bagian === 'Administrator' || $level === 'Admin' || $level === 'Administrator') {
                $isAdmin = true;
            }
        }
        $boleh_tulis = $isAdmin
            || $this->Model_mri_pengaturan->bolehUbah('objektif_risiko', $tahun);

        $this->render('manrisk/view_objektif', [
            'title'       => 'OBJEKTIF RKAP',
            'tahun'       => $tahun,
            'filter'      => $f,
            'daftar'      => $daftar,
            'terikat'     => $terikat,
            'rekap'       => $rekap,
            'lingkup_list' => $this->Model_mri_lingkup->getLingkup($tahun),
            'daftar_tahun' => $this->daftarTahun($tahun),
            'unit_list'   => $unitList,
            'unit_nama'   => $unitNama,
            'akses_semua' => $aksesSemua,
            'boleh_tulis' => $boleh_tulis,
            'boleh_admin' => $this->bolehRekonsiliasi(),
        ]);
    }

    /** Rekonsiliasi satu objektif (POST) — hanya Administrator. */
    public function rekonsiliasi($id = null)
    {
        if (!$this->diposting()) {
            redirect($this->tujuan);
            return;
        }
        if (!$this->bolehRekonsiliasi()) {
            $this->pesan(
                '<strong>Maaf,</strong> rekonsiliasi objektif hanya dapat dilakukan Administrator. '
                    . 'UPK/PIC cukup mengisi objektif; status SELESAI ditetapkan Administrator.',
                'danger'
            );
            redirect($this->tujuan);
            return;
        }
        $o = $this->Model_mri_lingkup->getObjektifById($id);
        if (!$o) {
            $this->pesan('Objektif tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->unitBoleh($o)) {
            $this->pesan('Objektif berada di luar unit Anda.', 'warning');
            redirect($this->tujuan);
            return;
        }
        if (!$this->bolehAdmin() && !$this->Model_mri_pengaturan->bolehUbah('objektif_risiko', (int) $o->tahun)) {
            $this->pesan('Objektif RKAP sedang dikunci.', 'warning');
            redirect($this->tujuan);
            return;
        }

        $nilai = $this->teks('nilai_realisasi');
        if ($nilai === '') {
            $this->pesan('Nilai realisasi wajib diisi untuk merekonsiliasi.', 'warning');
            redirect($this->tujuan);
            return;
        }

        $status = $this->teks('status_rekonsiliasi');
        if (!in_array($status, ['BELUM', 'SELESAI'], true)) {
            $status = $o->status_rekonsiliasi;
        }

        $ok = $this->Model_mri_lingkup->rekonsiliasiObjektif($id, $nilai, $this->teks('alasan_rekonsiliasi'), $status);
        $this->pesan(
            $ok
                ? 'Objektif <strong>' . html_escape($o->indikator) . '</strong> ditandai <strong>' . html_escape($status) . '</strong>.'
                : 'Gagal menyimpan rekonsiliasi objektif.',
            $ok ? 'success' : 'danger'
        );
        redirect($this->tujuan);
    }

    /**
     * @return bool true bila tambah boleh dibuka.
     * Admin selalu boleh; role lain mengikuti status kunci objektif_risiko.
     */
    public function bolehTambah()
    {
        if ($this->bolehAdmin()) {
            return true;
        }
        if ($this->unitPaksa() === null) {
            $this->pesan('Akun Anda belum terhubung ke unit. Hubungi Administrator.', 'warning');
            redirect($this->tujuan);
            return false;
        }
        return $this->kunciTerbuka();
    }

    /** Form tambah objektif baru (GET). */
    public function tambah()
    {
        if (!$this->bolehTambah()) {
            $this->pesan('Objektif RKAP sedang dikunci. Hanya admin yang dapat mengubah.', 'warning');
            return;
        }
        $this->renderForm(null);
    }

    /** @return bool true bila ubah boleh dibuka (Admin selalu boleh). */
    public function bolehUbah()
    {
        if ($this->bolehAdmin()) {
            return true;
        }
        return $this->kunciTerbuka();
    }

    /** Form ubah objektif (GET). */
    public function ubah($id = null)
    {
        $o = $this->Model_mri_lingkup->getObjektifById($id);
        if (!$o) {
            $this->pesan('Objektif tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }
        // Objektif yang sudah direkonsiliasi (SELESAI) terkunci bagi unit.
        // Hanya Administrator yang dapat membuka/mengubahnya.
        if (!$this->bolehRekonsiliasi() && $o->status_rekonsiliasi === 'SELESAI') {
            $this->pesan(
                'Objektif <strong>' . html_escape($o->indikator) . '</strong> sudah direkonsiliasi '
                    . 'dan tidak dapat diubah lagi. Hubungi Administrator bila perlu koreksi.',
                'warning'
            );
            redirect($this->tujuan);
            return;
        }
        if (!$this->bolehAdmin() && !$this->kunciTerbuka((int) $o->tahun)) {
            $this->pesan('Objektif RKAP sedang dikunci. Hanya admin yang dapat mengubah.', 'warning');
            return;
        }

        if (!$this->unitBoleh($o)) {
            $this->pesan('Objektif berada di luar unit Anda.', 'warning');
            redirect($this->tujuan);
            return;
        }

        $this->renderForm($o);
    }

    /**
     * Simpan objektif: tambah baru bila id_objektif kosong, ubah bila terisi.
     * Perubahan nilai RKAP dicatat ke mri_objektif_revisi sebagai jejak audit.
     * Admin selalu boleh menyimpan; role lain hanya saat kunci terbuka dan
     * terbatas pada unitnya sendiri (dijaga oleh unitBoleh() dan id_upk).
     */
    public function simpan()
    {
        if (!$this->diposting()) {
            redirect($this->tujuan);
            return;
        }
        if (!$this->bolehTambah()) {
            return;
        }

        $id     = $this->angka('id_objektif');
        $tujuan = $id ? 'manrisk/objektif/ubah/' . $id : 'manrisk/objektif/tambah';

        $lama = null;
        if ($id) {
            $lama = $this->Model_mri_lingkup->getObjektifById($id);
            if (!$lama) {
                $this->pesan('Objektif tidak ditemukan.', 'warning');
                redirect($tujuan);
                return;
            }
            if (!$this->unitBoleh($lama)) {
                $this->pesan('Objektif berada di luar unit Anda.', 'warning');
                redirect($tujuan);
                return;
            }
            // Setelah direkonsiliasi, hanya Administrator yang boleh mengubah.
            if (!$this->bolehRekonsiliasi() && $lama->status_rekonsiliasi === 'SELESAI') {
                $this->pesan(
                    'Objektif <strong>' . html_escape($lama->indikator) . '</strong> sudah direkonsiliasi '
                        . 'dan tidak dapat diubah lagi. Hubungi Administrator bila perlu koreksi.',
                    'warning'
                );
                redirect($tujuan);
                return;
            }
        }

        $indikator = $this->teks('indikator');
        if ($indikator === '') {
            $this->pesan('Indikator objektif wajib diisi.', 'warning');
            redirect($tujuan);
            return;
        }

        $target = $this->teks('nilai_rkap');
        $target = $target === '' ? null : $this->angkaDesimal($target);
        $baseline = $this->teks('baseline_2026');
        $baseline = $baseline === '' ? null : $this->angkaDesimal($baseline);
        if (($this->teks('nilai_rkap') !== '' && $target === null)
            || ($this->teks('baseline_2026') !== '' && $baseline === null)
        ) {
            $this->pesan('Target RKAP / Baseline harus berupa angka yang valid.', 'warning');
            redirect($tujuan);
            return;
        }

        // Rekonsiliasi hanya wewenang Administrator. Unit tidak boleh menandai
        // SELESAI lewat form biasa; nilai status/catatan dipertahankan apa adanya.
        if ($this->bolehRekonsiliasi()) {
            $status  = $this->teks('status_rekonsiliasi');
            $catatan = $this->teks('catatan_rekonsiliasi') ?: null;
        } else {
            $status  = $lama ? $lama->status_rekonsiliasi : 'BELUM';
            $catatan = $lama ? $lama->catatan_rekonsiliasi : null;
        }

        $data = [
            'tahun'                => (int) $this->teks('tahun') ?: $this->tahunAktif(),
            'indikator'            => $indikator,
            'nilai_rkap'           => $target,
            'baseline_2026'        => $baseline,
            'satuan'               => $this->teks('satuan') ?: null,
            'sumber_nilai'         => $this->teks('sumber_nilai') ?: null,
            // UPK tidak boleh mengatribusikan objektif ke unit lain.
            'id_bagian'            => $this->aksesSemuaUnit()
                ? $this->angka('id_bagian')
                : $this->unitPaksa(),
            'id_proses'            => $this->angka('id_proses'),
            'id_lingkup'           => $this->angka('id_lingkup'),
            'status_rekonsiliasi'  => in_array($status, ['BELUM', 'SELESAI'], true) ? $status : 'BELUM',
            'catatan_rekonsiliasi' => $catatan,
            'status'               => 1,
            'id_upk'               => $this->aksesSemuaUnit() ? $this->angka('id_upk') : $this->unitPaksa(),
        ];

        $ok = $this->Model_mri_lingkup->simpanObjektif($id, $data);

        if ($ok && $lama) {
            $this->Model_mri_lingkup->catatRevisi(
                $id,
                $lama->nilai_rkap,
                $target,
                $this->teks('alasan_ubah')
            );
        }

        $this->pesan(
            $ok
                ? 'Objektif <strong>' . html_escape($indikator) . '</strong> '
                . ($id ? 'berhasil diubah.' : 'berhasil ditambahkan.')
                : 'Gagal menyimpan objektif.',
            $ok ? 'success' : 'danger'
        );
        redirect($tujuan);
    }

    /**
     * Hapus objektif (hanya untuk user dicky dengan role Administrator).
     * Menghapus row dari mri_objektif.
     */
    public function hapus($id = null)
    {
        // Tombol Hapus berupa tautan (GET), jadi tidak boleh mensyaratkan POST.
        // Cukup pastikan ID yang dikirim berupa angka.
        if (!ctype_digit((string) $id)) {
            $this->pesan('ID objektif tidak valid.', 'warning');
            redirect($this->tujuan);
            return;
        }

        // Hanya izinkan jika user = dicky dan role Administrator.
        // Login menyimpan nama pengguna pada key 'nama_pengguna' (Auth.php).
        $isDickyAdmin = false;
        if (isset($this->session) && method_exists($this->session, 'userdata')) {
            $username = strtolower(trim((string) $this->session->userdata('nama_pengguna')));
            $bagian = trim((string) $this->session->userdata('bagian'));
            if ($username === 'dicky' && $bagian === 'Administrator') {
                $isDickyAdmin = true;
            }
        }

        if (!$isDickyAdmin) {
            $this->pesan('Akses ditolak. Hanya user dicky dengan role Administrator yang dapat menghapus objektif.', 'warning');
            redirect($this->tujuan);
            return;
        }

        $o = $this->Model_mri_lingkup->getObjektifById($id);
        if (!$o) {
            $this->pesan('Objektif tidak ditemukan.', 'warning');
            redirect($this->tujuan);
            return;
        }

        $this->Model_mri_lingkup->hapusObjektif($id);
        $this->pesan('Objektif <strong>' . html_escape($o->indikator) . '</strong> berhasil dihapus.', 'success');
        redirect($this->tujuan);
    }

    /**
     * Hanya Admin yang dapat mengubah/RKAP/rekonsiliasi objektif RKAP.
     * Role lain (UPK, Staf, dan selain Administrator) tetap read-only saat kunci aktif.
     */
    private function bolehAdmin()
    {
        if (isset($this->session) && method_exists($this->session, 'userdata')) {
            $bagian = $this->session->userdata('bagian');
            $level  = $this->session->userdata('level');
            if ($bagian === 'Administrator' || $level === 'Admin' || $level === 'Administrator') {
                return true;
            }
        }
        return false;
    }

    /** Render form tambah / ubah objektif. */
    private function renderForm($o)
    {
        $tahun = $o ? (int) $o->tahun : $this->tahunAktif();

        // UPK hanya melihat unitnya sendiri pada pilihan Unit / Bagian.
        $unitList = $this->db->from('bagian_upk');
        if (!$this->aksesSemuaUnit()) {
            $unitList->where('id_bagian', (int) $this->unitPaksa());
        }
        $unitList = $unitList->order_by('id_bagian', 'ASC')->get()->result();

        $this->render('manrisk/view_objektif_tambah', [
            'title'        => $o ? 'UBAH OBJEKTF RKAP' : 'TAMBAH OBJEKTF RKAP',
            'objektif'     => $o,
            'tahun'        => $tahun,
            'unit_list'    => $unitList,
            'proses_list'  => $this->db->from('mri_proses')->order_by('kode_proses', 'ASC')->get()->result(),
            'lingkup_list' => $this->Model_mri_lingkup->getLingkup($tahun),
            'boleh_tulis'  => $this->bolehAdmin()
                || $this->Model_mri_pengaturan->bolehUbah('objektif_risiko', $tahun),
            'boleh_admin'  => $this->bolehRekonsiliasi(),
        ]);
    }

    /** @return bool false bila terkunci (sudah mengirim pesan & redirect). */
    private function kunciTerbuka($tahun = null)
    {
        if ($this->Model_mri_pengaturan->bolehUbah('objektif_risiko', $tahun)) {
            return true;
        }
        $this->pesan('Objektif RKAP sedang dikunci.', 'warning');
        redirect($this->tujuan);
        return false;
    }

    /** @return bool true bila objektif boleh disentuh unit pengguna. */
    private function unitBoleh($o)
    {
        if ($this->aksesSemuaUnit()) {
            return true;
        }
        $paks = $this->unitPaksa();
        if ($paks === null) {
            return false;
        }
        $paks = (int) $paks;
        // Cocokkan unit lewat id_bagian (kolom Unit/Bagian pada form) atau id_upk.
        return (int) $o->id_bagian === $paks
            || ($o->id_upk !== null && (int) $o->id_upk === $paks);
    }

    /**
     * Ubah input angka pengguna menjadi string desimal untuk kolom DECIMAL.
     * Mendukung format Indonesia ("10.613.952.106" / "157.800.000," / "500.000")
     * maupun format titik desimal ("8964652306.00").
     *
     * @return string|null null bila bukan angka
     */
    private function angkaDesimal($nilai)
    {
        $nilai = str_replace([' ', "\t"], '', (string) $nilai);
        $titik = strrpos($nilai, '.');
        $koma  = strrpos($nilai, ',');

        if (substr_count($nilai, '.') > 1 && $koma === false) {
            // "10.613.952.106" -> pemisah ribuan
            $nilai = str_replace('.', '', $nilai);
        } elseif ($koma !== false && ($titik === false || $koma > $titik)) {
            // "1.500.000,50" -> format Indonesia
            $nilai = str_replace('.', '', $nilai);
            $nilai = str_replace(',', '.', $nilai);
        } elseif (
            $koma === false && substr_count($nilai, '.') === 1
            && preg_match('/^\d{1,3}\.\d{3}$/', $nilai)
        ) {
            // "500.000" / "1.000" -> ribuan, bukan desimal
            $nilai = str_replace('.', '', $nilai);
        } else {
            $nilai = str_replace(',', '', $nilai);
        }

        return is_numeric($nilai) ? $nilai : null;
    }
}

<?php
/**
 * Seed data demo Monitoring & Evaluasi RKAP UPK tahun 2026.
 *
 * Jalankan dari root proyek:
 *   php sql/seed_demo_monev_2026.php
 *   php sql/seed_demo_monev_2026.php --reset
 *
 * Skrip ini hanya menyentuh data bertanda demo:
 * - user demo_* (demo_admin, demo_publik, demo_upk)
 * - versi target dengan keterangan "DEMO MONEV 2026"
 * - evaluasi dengan user_input berawalan "demo_"
 * Data RKAP 2027 dan data asli lainnya tidak diubah.
 */

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit("Skrip ini hanya boleh dijalankan lewat CLI.\n");
}

date_default_timezone_set('Asia/Jakarta');

define('BASEPATH', dirname(__DIR__) . '/system/');
define('ENVIRONMENT', 'development');

require dirname(__DIR__) . '/application/config/database.php';
$cfg = $db['default'];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($cfg['hostname'], $cfg['username'], $cfg['password'], $cfg['database']);
$conn->set_charset('utf8mb4');

require dirname(__DIR__) . '/application/libraries/Monev_rkap.php';

$konfig = [];
foreach ($conn->query('SELECT kunci, nilai FROM mv_konfigurasi') as $row) {
    $konfig[$row['kunci']] = $row['nilai'];
}
$monev = new Monev_rkap($konfig);

const DEMO_NOTE = 'DEMO MONEV 2026';
const DEMO_PASSWORD = 'demo123';
$demoUsers = [
    'demo_admin'  => ['nama_lengkap' => 'Administrator Demo', 'bagian' => 'Administrator'],
    'demo_publik' => ['nama_lengkap' => 'Publik Demo', 'bagian' => 'Publik'],
    'demo_upk'    => ['nama_lengkap' => 'Bondowoso', 'bagian' => 'UPK'],
];

$reset_only = in_array('--reset-only', $argv, true);
$reset = $reset_only || in_array('--reset', $argv, true);

function hapus_demo(mysqli $conn, array $users): void
{
    // Evaluasi demo dikenali dari penanda user_input ATAU dari versi target demo.
    // UPK yang menyimpan draft akan mengubah user_input menjadi nama akunnya,
    // sehingga id_versi juga harus dipakai agar seed tetap bisa diulang.
    $ids = [];
    $stmt = $conn->prepare('SELECT id_versi FROM mv_target_versi WHERE keterangan = ?');
    $note = DEMO_NOTE;
    $stmt->bind_param('s', $note);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($row = $res->fetch_assoc()) {
        $ids[] = (int) $row['id_versi'];
    }
    $stmt->close();

    $versiSql = $ids ? ' OR e.id_versi IN (' . implode(',', $ids) . ')' : '';
    $conn->query("DELETE r FROM mv_review r JOIN mv_evaluasi e ON e.id_evaluasi = r.id_evaluasi WHERE e.user_input LIKE 'demo\\_%'" . $versiSql);
    $conn->query("DELETE t FROM mv_tindak_lanjut t JOIN mv_evaluasi_detail d ON d.id_detail = t.id_detail JOIN mv_evaluasi e ON e.id_evaluasi = d.id_evaluasi WHERE e.user_input LIKE 'demo\\_%'" . $versiSql);
    $conn->query("DELETE d FROM mv_evaluasi_detail d JOIN mv_evaluasi e ON e.id_evaluasi = d.id_evaluasi WHERE e.user_input LIKE 'demo\\_%'" . $versiSql);
    $conn->query("DELETE FROM mv_evaluasi WHERE user_input LIKE 'demo\\_%'" . ($ids ? ' OR id_versi IN (' . implode(',', $ids) . ')' : ''));

    if ($ids) {
        $in = implode(',', $ids);
        $conn->query("DELETE FROM mv_target WHERE id_versi IN ($in)");
        $conn->query("DELETE FROM mv_target_versi WHERE id_versi IN ($in)");
    }

    $stmt = $conn->prepare('DELETE FROM user WHERE nama_pengguna = ?');
    foreach (array_keys($users) as $nama) {
        $stmt->bind_param('s', $nama);
        $stmt->execute();
    }
    $stmt->close();
}

function bulatkan(float $nilai, string $kode): float
{
    if (in_array($kode, ['EFISIENSI', 'POLA'], true)) {
        return round($nilai, 2);
    }
    return round($nilai);
}

function tanggal_iso(int $offsetHari = 0, string $jam = '09:00:00'): string
{
    return date('Y-m-d', strtotime(($offsetHari >= 0 ? '+' : '') . $offsetHari . ' day')) . ' ' . $jam;
}

$conn->begin_transaction();
try {
    hapus_demo($conn, $demoUsers);
    if ($reset_only) {
        $conn->commit();
        echo "Data demo 2026 sudah dihapus.\n";
        exit(0);
    }

    // ---------------------------------------------------------------------
    // Akun demo
    // ---------------------------------------------------------------------
    $hash = password_hash(DEMO_PASSWORD, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('INSERT INTO user (nama_pengguna, nama_lengkap, bagian, password, level, status) VALUES (?, ?, ?, ?, ?, 1)');
    foreach ($demoUsers as $nama => $info) {
        $level = 'Admin';
        $stmt->bind_param('sssss', $nama, $info['nama_lengkap'], $info['bagian'], $hash, $level);
        $stmt->execute();
    }
    $stmt->close();

    // ---------------------------------------------------------------------
    // Indikator aktif
    // ---------------------------------------------------------------------
    $indikator = [];
    foreach ($conn->query('SELECT * FROM mv_indikator WHERE aktif = 1 ORDER BY urutan') as $row) {
        $indikator[$row['kode']] = $row;
    }
    if (count($indikator) !== 11) {
        throw new RuntimeException('Jumlah indikator aktif bukan 11. Periksa tabel mv_indikator.');
    }

    $targetDasar = [
        'SR_BARU'    => 20,
        'PEMBUKAAN'  => 20,
        'PENUTUPAN'  => 30,
        'PENCABUTAN' => 10,
        'REKENING'   => 5700,
        'TERA'       => 100,
        'GANTI'      => 20,
        'EFISIENSI'  => 94,
        'PENDAPATAN' => 500000000,
        'PEMAKAIAN'  => 80000,
        'POLA'       => 13.5,
    ];

    // Skala target per UPK agar angka tiap unit tidak identik.
    $skala = [
        7 => 1.00, 9 => 0.55, 10 => 0.42, 11 => 0.33, 12 => 0.58,
        13 => 0.50, 14 => 0.36, 15 => 0.40, 16 => 0.28, 17 => 0.45,
        18 => 0.30, 19 => 0.25, 20 => 0.52, 21 => 0.32, 22 => 0.38,
    ];

    $upkList = [];
    foreach ($conn->query('SELECT id_bagian, nama_bagian FROM bagian_upk WHERE status_evkin = 1 ORDER BY id_bagian') as $row) {
        $upkList[(int) $row['id_bagian']] = $row['nama_bagian'];
    }

    // ---------------------------------------------------------------------
    // Versi target 2026 (satu versi aktif, Januari-Desember)
    // ---------------------------------------------------------------------
    $userPembuat = 'demo_admin';
    $note = DEMO_NOTE;
    $stmt = $conn->prepare("INSERT INTO mv_target_versi (tahun, versi, status, user_pembuat, keterangan, created_at) VALUES (2026, 1, 'aktif', ?, ?, NOW())");
    $stmt->bind_param('ss', $userPembuat, $note);
    $stmt->execute();
    $idVersi = (int) $conn->insert_id;
    $stmt->close();

    $stmtTarget = $conn->prepare("INSERT INTO mv_target (id_versi, tahun, id_upk, bulan, id_indikator, nilai, sumber, created_at) VALUES (?, 2026, ?, ?, ?, ?, 'manual', NOW())");
    $target = []; // [id_upk][bulan][id_indikator] => nilai
    foreach ($upkList as $idUpk => $namaUpk) {
        $faktor = $skala[$idUpk] ?? 0.30;
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            foreach ($targetDasar as $kode => $dasar) {
                $idInd = (int) $indikator[$kode]['id_indikator'];
                $nilai = bulatkan($dasar * $faktor, $kode);
                $stmtTarget->bind_param('iiiid', $idVersi, $idUpk, $bulan, $idInd, $nilai);
                $stmtTarget->execute();
                $target[$idUpk][$bulan][$idInd] = $nilai;
            }
        }
    }
    $stmtTarget->close();

    // ---------------------------------------------------------------------
    // Evaluasi contoh
    // ---------------------------------------------------------------------
    $narasi = [
        'SR_BARU'    => 'Penambahan sambungan baru terkendala antrean pemasangan dan keterbatasan pipa distribusi di beberapa wilayah layanan.',
        'PEMBUKAAN'  => 'Pembukaan sambungan mengikuti permohonan pelanggan yang sudah melunasi biaya penyambungan.',
        'PENUTUPAN'  => 'Penutupan sambungan didominasi pelanggan rumah tangga yang pindah domisili dan bangunan kosong.',
        'PENCABUTAN' => 'Pencabutan meter dilakukan pada pelanggan yang menunggak lebih dari tiga bulan dan tidak merespons teguran.',
        'REKENING'   => 'Jumlah rekening aktif tumbuh lebih lambat karena banyak sambungan baru masih dalam proses pemasangan.',
        'TERA'       => 'Jadwal tera meter bergeser karena keterbatasan petugas dan peralatan tera di lapangan.',
        'GANTI'      => 'Penggantian meter macet menunggu ketersediaan stok meter dari gudang pusat.',
        'EFISIENSI'  => 'Efisiensi penagihan turun akibat tunggakan pelanggan besar dan penyesuaian jadwal pembacaan meter.',
        'PENDAPATAN' => 'Pendapatan belum mencapai target karena konsumsi pelanggan industri menurun dan beberapa tagihan besar belum tertagih.',
        'PEMAKAIAN'  => 'Pemakaian air lebih rendah dari perkiraan akibat musim kemarau dan pengurangan operasional pelanggan niaga.',
        'POLA'       => 'Pola konsumsi per rekening turun seiring berkurangnya pemakaian pelanggan rumah tangga.',
    ];

    $faktorContoh = [
        'SUBMITTED' => [
            'SR_BARU' => 0.70, 'PEMBUKAAN' => 0.95, 'PENUTUPAN' => 0.93, 'PENCABUTAN' => 0.90,
            'REKENING' => 0.86, 'TERA' => 0.78, 'GANTI' => 0.82, 'EFISIENSI' => 0.97,
            'PENDAPATAN' => 0.84, 'PEMAKAIAN' => 0.91, 'POLA' => 0.96,
        ],
        'APPROVED_BAIK' => [
            'SR_BARU' => 1.04, 'PEMBUKAAN' => 1.00, 'PENUTUPAN' => 0.95, 'PENCABUTAN' => 0.90,
            'REKENING' => 1.02, 'TERA' => 1.00, 'GANTI' => 1.00, 'EFISIENSI' => 1.00,
            'PENDAPATAN' => 1.03, 'PEMAKAIAN' => 1.00, 'POLA' => 1.00,
        ],
        'APPROVED_SEDANG' => [
            'SR_BARU' => 0.97, 'PEMBUKAAN' => 0.99, 'PENUTUPAN' => 0.98, 'PENCABUTAN' => 0.97,
            'REKENING' => 0.97, 'TERA' => 0.98, 'GANTI' => 0.98, 'EFISIENSI' => 0.99,
            'PENDAPATAN' => 0.96, 'PEMAKAIAN' => 0.98, 'POLA' => 0.99,
        ],
        'APPROVED_RENDAH' => [
            'SR_BARU' => 0.90, 'PEMBUKAAN' => 0.94, 'PENUTUPAN' => 0.95, 'PENCABUTAN' => 0.95,
            'REKENING' => 0.91, 'TERA' => 0.93, 'GANTI' => 0.94, 'EFISIENSI' => 0.96,
            'PENDAPATAN' => 0.90, 'PEMAKAIAN' => 0.93, 'POLA' => 0.95,
        ],
    ];

    $stmtHeader = $conn->prepare('INSERT INTO mv_evaluasi (id_upk, tahun, bulan, id_versi, status, catatan_upk, user_input, tgl_submit, user_review, tgl_review, catatan_review, created_at, updated_at) VALUES (?, 2026, 10, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmtDetail = $conn->prepare('INSERT INTO mv_evaluasi_detail (id_evaluasi, id_indikator, target, realisasi, selisih, capaian, status_indikator, analisis, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmtTl = $conn->prepare('INSERT INTO mv_tindak_lanjut (id_detail, masalah, tindakan, updated_at) VALUES (?, ?, ?, ?)');
    $stmtReview = $conn->prepare('INSERT INTO mv_review (id_evaluasi, user_review, keputusan, catatan, created_at) VALUES (?, ?, ?, ?, ?)');

    $evaluasiContoh = [
        [
            'id_upk' => 7, 'status' => 'DRAFT', 'user_input' => 'demo_seed',
            'catatan_upk' => 'Draft menunggu pengisian realisasi Oktober 2026 oleh UPK Bondowoso.',
        ],
        [
            'id_upk' => 9, 'status' => 'SUBMITTED', 'faktor' => $faktorContoh['SUBMITTED'],
            'catatan_upk' => 'Realisasi Oktober 2026 sudah diisi, mohon review.',
            'tgl_submit' => tanggal_iso(-2, '14:20:00'),
        ],
        [
            'id_upk' => 10, 'status' => 'APPROVED', 'faktor' => $faktorContoh['APPROVED_BAIK'],
            'catatan_upk' => 'Seluruh target Oktober 2026 tercapai.',
            'tgl_submit' => tanggal_iso(-6, '10:10:00'),
            'catatan_review' => 'Data sudah sesuai target RKAP. Disetujui.',
        ],
        [
            'id_upk' => 11, 'status' => 'REVISION', 'faktor' => $faktorContoh['SUBMITTED'],
            'catatan_upk' => 'Realisasi Oktober 2026 mohon diperiksa.',
            'tgl_submit' => tanggal_iso(-4, '08:45:00'),
            'catatan_review' => 'Dikembalikan: analisis penyebab SR Baru dan Pendapatan belum diisi serta angka pendapatan perlu dicek ulang.',
            'analisis_skip' => ['SR_BARU', 'PENDAPATAN'],
        ],
        [
            'id_upk' => 12, 'status' => 'APPROVED', 'faktor' => $faktorContoh['APPROVED_SEDANG'],
            'catatan_upk' => 'Realisasi Oktober 2026.',
            'tgl_submit' => tanggal_iso(-5, '11:00:00'),
            'catatan_review' => 'Disetujui, beberapa indikator perlu perhatian pada bulan berikutnya.',
        ],
        [
            'id_upk' => 13, 'status' => 'APPROVED', 'faktor' => $faktorContoh['APPROVED_RENDAH'],
            'catatan_upk' => 'Realisasi Oktober 2026.',
            'tgl_submit' => tanggal_iso(-5, '13:30:00'),
            'catatan_review' => 'Disetujui dengan catatan agar tindak lanjut indikator pendapatan dipantau.',
        ],
    ];

    $ringkasan = [];
    foreach ($evaluasiContoh as $ev) {
        $status = $ev['status'];
        $idUpk = (int) $ev['id_upk'];
        $catatanUpk = $ev['catatan_upk'] ?? null;
        $userInput = $ev['user_input'] ?? 'demo_seed';
        $tglSubmit = $ev['tgl_submit'] ?? null;
        $userReview = in_array($status, ['APPROVED', 'REVISION'], true) ? 'demo_publik' : null;
        $tglReview = in_array($status, ['APPROVED', 'REVISION'], true)
            ? ($status === 'APPROVED' ? tanggal_iso(-3, '09:15:00') : tanggal_iso(-1, '16:00:00'))
            : null;
        $catatanReview = $ev['catatan_review'] ?? null;
        $created = tanggal_iso(-7, '08:00:00');
        $updated = $tglReview ?? $tglSubmit ?? $created;

        $stmtHeader->bind_param(
            'iisssssssss',
            $idUpk,
            $idVersi,
            $status,
            $catatanUpk,
            $userInput,
            $tglSubmit,
            $userReview,
            $tglReview,
            $catatanReview,
            $created,
            $updated
        );
        $stmtHeader->execute();
        $idEvaluasi = (int) $conn->insert_id;

        $skipAnalisis = $ev['analisis_skip'] ?? [];
        $skorBaris = [];
        $nonTercapai = 0;

        foreach ($targetDasar as $kode => $dasar) {
            $ind = $indikator[$kode];
            $idInd = (int) $ind['id_indikator'];
            $targetNilai = (float) $target[$idUpk][10][$idInd];
            $realisasi = null;
            $capaian = null;
            $selisih = null;
            $statusInd = null;

            if ($status !== 'DRAFT') {
                $faktor = $ev['faktor'][$kode] ?? 1.0;
                $realisasi = bulatkan($targetNilai * $faktor, $kode);
                $capaian = $monev->hitung_capaian($targetNilai, $realisasi, $ind['jenis_penilaian']);
                $selisih = $monev->hitung_selisih($targetNilai, $realisasi, $ind['jenis_penilaian']);
                $statusInd = $monev->status_indikator($capaian, $targetNilai, $realisasi, $ind['jenis_penilaian']);
                $skorBaris[] = ['capaian' => $capaian, 'bobot' => (float) $ind['bobot']];
                if ($statusInd !== 'Tercapai') {
                    $nonTercapai++;
                }
            }

            $analisis = null;
            if ($status !== 'DRAFT' && !in_array($kode, $skipAnalisis, true)) {
                $analisis = $narasi[$kode];
                if ($statusInd === 'Tercapai') {
                    $analisis = 'Target tercapai. ' . $narasi[$kode];
                }
            }

            $updatedDetail = $updated;
            $stmtDetail->bind_param(
                'iidddssss',
                $idEvaluasi,
                $idInd,
                $targetNilai,
                $realisasi,
                $selisih,
                $capaian,
                $statusInd,
                $analisis,
                $updatedDetail
            );
            $stmtDetail->execute();
            $idDetail = (int) $conn->insert_id;

            if ($status !== 'DRAFT' && $statusInd !== 'Tercapai') {
                $masalah = 'Capaian ' . number_format((float) $capaian, 2, ',', '.') . '% dari target. ' . $narasi[$kode];
                $tindakan = 'Evaluasi penyebab, percepatan operasional, dan penagihan dilakukan bersama kepala unit.';
                $stmtTl->bind_param('isss', $idDetail, $masalah, $tindakan, $updatedDetail);
                $stmtTl->execute();
            }
        }

        if (in_array($status, ['APPROVED', 'REVISION'], true)) {
            $keputusan = $status === 'APPROVED' ? 'APPROVE' : 'REVISI';
            $createdReview = $tglReview ?? tanggal_iso(-1, '16:00:00');
            $stmtReview->bind_param('issss', $idEvaluasi, $userReview, $keputusan, $catatanReview, $createdReview);
            $stmtReview->execute();
        }

        $ringkasan[] = [
            'upk'    => $upkList[$idUpk],
            'status' => $status,
            'skor'   => $skorBaris ? $monev->hitung_skor($skorBaris) : null,
            'belum'  => $nonTercapai,
        ];
    }

    $stmtHeader->close();
    $stmtDetail->close();
    $stmtTl->close();
    $stmtReview->close();

    $conn->commit();
} catch (Throwable $e) {
    $conn->rollback();
    fwrite(STDERR, 'Gagal: ' . $e->getMessage() . "\n");
    exit(1);
}

$jumlahTarget = (int) $conn->query("SELECT COUNT(*) AS c FROM mv_target WHERE tahun = 2026")->fetch_assoc()['c'];
$jumlahEval = (int) $conn->query("SELECT COUNT(*) AS c FROM mv_evaluasi WHERE tahun = 2026")->fetch_assoc()['c'];

echo "Data demo Monitoring & Evaluasi RKAP 2026 siap.\n\n";
echo "Target 2026 : {$jumlahTarget} sel (15 UPK x 11 indikator x 12 bulan)\n";
echo "Evaluasi    : {$jumlahEval} dokumen (Oktober 2026)\n\n";
echo "Akun demo (password: " . DEMO_PASSWORD . "):\n";
echo "  demo_upk     -> UPK Bondowoso\n";
echo "  demo_publik  -> Publik (reviewer)\n";
echo "  demo_admin   -> Administrator\n\n";
echo "Contoh data Oktober 2026:\n";
foreach ($ringkasan as $r) {
    $skor = $r['skor'] === null ? '-' : number_format((float) $r['skor'], 2, ',', '.');
    echo sprintf("  %-14s %-10s skor %-7s indikator belum tercapai: %d\n", $r['upk'], $r['status'], $skor, $r['belum']);
}
echo "\nBuka: /monev/dashboard (default Oktober 2026)\n";
echo "Reset: php sql/seed_demo_monev_2026.php --reset-only\n";

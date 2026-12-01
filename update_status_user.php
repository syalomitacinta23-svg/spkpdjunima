<?php
include "koneksi.php";
if (session_status() === PHP_SESSION_NONE) session_start();

// Aktifkan jika ingin membatasi hanya superadmin (sesuaikan nama session login Anda):
// if (($_SESSION['role'] ?? '') !== 'superadmin') { die('Akses ditolak.'); }

function berhenti($pesan) {
    echo "<div style='font-family:sans-serif;padding:20px'>";
    echo "<p>" . htmlspecialchars($pesan) . "</p>";
    echo "<a href='admin.php?url=data_golongan'>&larr; Kembali ke Data Pangkat/Golongan</a>";
    echo "</div>";
    exit;
}

$id_usulan = intval($_GET['id_usulan'] ?? $_POST['id_usulan'] ?? 0);
$status    = trim($_GET['status'] ?? $_POST['status'] ?? '');
$alasan    = trim($_POST['alasan'] ?? '');

// Pesan error dibuat spesifik supaya mudah dilacak
if ($id_usulan <= 0) {
    berhenti("Parameter tidak valid: id_usulan kosong atau 0. "
           . "Data diterima -> GET: " . json_encode($_GET) . " | POST: " . json_encode($_POST));
}
if (!in_array($status, ['Disetujui Pusat', 'Ditolak'], true)) {
    berhenti("Parameter tidak valid: status \"" . $status . "\" tidak dikenali "
           . "(hanya 'Disetujui Pusat' atau 'Ditolak').");
}
if ($status === 'Ditolak' && $alasan === '') {
    berhenti("Alasan penolakan wajib diisi.");
}

// 1. Update status berkas (hanya yang masih berstatus 'Diterima' = sudah disetujui unit kerja).
//    tanggal_unitsetuju sengaja TIDAK diubah, karena dipakai untuk membedakan
//    penolakan pusat dari penolakan unit kerja di halaman riwayat.
if ($status === 'Ditolak') {
    $stmt = $conn->prepare("
        UPDATE berkas_upload3
        SET status = ?, alasan_tolak = ?
        WHERE id_usulan = ? AND status = 'Diterima'
    ");
    $stmt->bind_param("ssi", $status, $alasan, $id_usulan);
} else {
    $stmt = $conn->prepare("
        UPDATE berkas_upload3
        SET status = ?
        WHERE id_usulan = ? AND status = 'Diterima'
    ");
    $stmt->bind_param("si", $status, $id_usulan);
}
$stmt->execute();

// Jika tidak ada berkas yang berubah, usulan mungkin sudah diproses sebelumnya
if ($stmt->affected_rows <= 0) {
    berhenti("Tidak ada berkas berstatus 'Diterima' untuk usulan #$id_usulan. "
           . "Kemungkinan sudah diproses sebelumnya.");
}

// 2. Samakan status di usulan_golongan supaya halaman pengguna ikut ter-update
//    3 = Disetujui Kepegawaian UNIMA, 5 = Ditolak Kepegawaian UNIMA
$statusUsulan = ($status === 'Disetujui Pusat') ? 3 : 5;

$stmt2 = $conn->prepare("UPDATE usulan_golongan SET status = ?, tanggal_setujuipusat = NOW() WHERE id = ?");
$stmt2->bind_param("ii", $statusUsulan, $id_usulan);
$stmt2->execute();

header("Location: admin.php?url=data_golongan");
exit;
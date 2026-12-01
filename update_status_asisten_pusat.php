<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require "koneksi.php";

// Hanya superadmin yang boleh memproses
if (!isset($_SESSION['admin_username']) || strtolower($_SESSION['role'] ?? '') !== 'superadmin') {
    header("Location: index2.php");
    exit();
}

// Tampilkan pesan lalu kembali / pindah halaman
function pesan($teks, $tujuan = null) {
    $js = json_encode($teks); // aman untuk dimasukkan ke JavaScript
    if ($tujuan) {
        echo "<script>alert($js); window.location.href=" . json_encode($tujuan) . ";</script>";
    } else {
        echo "<script>alert($js); history.back();</script>";
    }
    exit;
}

$halaman   = 'admin.php?url=data_asistenahli';
$id_usulan = intval($_GET['id_usulan'] ?? $_POST['id_usulan'] ?? 0);
$status    = trim($_GET['status'] ?? $_POST['status'] ?? '');
$alasan    = trim($_POST['alasan'] ?? '');

// Pesan error dibuat spesifik supaya mudah dilacak
if ($id_usulan <= 0) {
    pesan('Parameter tidak valid: id_usulan kosong atau 0.');
}
if (!in_array($status, ['Disetujui Pusat', 'Ditolak'], true)) {
    pesan('Parameter tidak valid: status "' . $status . '" tidak dikenali.');
}
if ($status === 'Ditolak' && $alasan === '') {
    pesan('Alasan penolakan wajib diisi.');
}

// 1. Update status berkas (hanya yang masih 'Diterima' = sudah disetujui unit kerja).
//    tanggal_unitsetuju sengaja TIDAK diubah, karena dipakai untuk membedakan
//    penolakan pusat dari penolakan unit kerja di halaman riwayat.
if ($status === 'Ditolak') {
    $stmt = $conn->prepare("
        UPDATE berkas_upload2
        SET status = ?, tanggal_pusatsetuju = NOW(), alasan_tolak = ?
        WHERE id_usulan = ? AND status = 'Diterima'
    ");
    $stmt->bind_param("ssi", $status, $alasan, $id_usulan);
} else {
    $stmt = $conn->prepare("
        UPDATE berkas_upload2
        SET status = ?, tanggal_pusatsetuju = NOW()
        WHERE id_usulan = ? AND status = 'Diterima'
    ");
    $stmt->bind_param("si", $status, $id_usulan);
}

if (!$stmt->execute()) {
    pesan('Gagal memperbarui status: ' . $conn->error);
}

// Jika tidak ada berkas yang berubah, usulan mungkin sudah diproses sebelumnya
if ($stmt->affected_rows <= 0) {
    pesan("Tidak ada berkas berstatus 'Diterima' untuk usulan #$id_usulan. Kemungkinan sudah diproses sebelumnya.", $halaman);
}

// 2. Samakan status di usulan_fungsional supaya halaman pengguna ikut ter-update
//    3 = Disetujui Kepegawaian UNIMA, 5 = Ditolak Kepegawaian UNIMA
$statusUsulan = ($status === 'Disetujui Pusat') ? 3 : 5;

$stmt2 = $conn->prepare("UPDATE usulan_fungsional SET status = ?, tanggal_setujuipusat = NOW() WHERE id = ?");
$stmt2->bind_param("ii", $statusUsulan, $id_usulan);
$stmt2->execute();

pesan("Status berkas Asisten Ahli berhasil diubah menjadi $status!", $halaman);
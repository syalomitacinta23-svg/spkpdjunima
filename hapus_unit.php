<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include "koneksi.php";

// Aktifkan jika ingin membatasi hanya superadmin yang boleh menghapus unit kerja
// (sama seperti pengecekan di update_status_*_pusat.php):
// if (!isset($_SESSION['admin_username']) || strtolower($_SESSION['role'] ?? '') !== 'superadmin') {
//     header("Location: index2.php");
//     exit();
// }

$halaman_daftar = 'admin.php?url=tabel_unit';

$id = intval($_GET['id'] ?? 0);

if ($id <= 0) {
    echo "<script>alert('ID unit kerja tidak valid!'); window.location='$halaman_daftar';</script>";
    exit;
}

try {
    // Daftar unit kerja ada di tabel admin (role selain superadmin).
    // Akun superadmin tidak boleh dihapus lewat halaman ini.
    $stmt = $conn->prepare("DELETE FROM admin WHERE id = ? AND role != 'superadmin'");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        echo "<script>alert('Unit kerja berhasil dihapus!'); window.location='$halaman_daftar';</script>";
    } else {
        echo "<script>alert('Unit kerja tidak ditemukan atau tidak boleh dihapus.'); window.location='$halaman_daftar';</script>";
    }
} catch (mysqli_sql_exception $e) {
    // Misalnya data masih terhubung dengan tabel lain (foreign key)
    $pesan = 'Gagal menghapus unit kerja: ' . $e->getMessage();
    echo "<script>alert(" . json_encode($pesan) . "); window.location=" . json_encode($halaman_daftar) . ";</script>";
}
exit;
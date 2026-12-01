<?php
include "koneksi.php";

// Pastikan session sesuai dengan username di URL
if (session_status() === PHP_SESSION_NONE) {
    if (isset($_GET['username'])) {
        session_name("session_" . md5($_GET['username']));
    }
    session_start();
}

// Cek apakah user sudah login
if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$id_user = $_SESSION['id_user'];
$username = $_SESSION['username'];

// Pastikan ada ID data yang akan dihapus
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Ambil data yang akan dihapus, pastikan milik user login
    $result = mysqli_query($conn, "SELECT file_path FROM berkas_upload WHERE id_upload = $id AND id_user = '$id_user'");
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        // Hapus file dari folder jika ada
        if (!empty($data['file_path']) && file_exists($data['file_path'])) {
            unlink($data['file_path']);
        }

        // Hapus data dari database
        mysqli_query($conn, "DELETE FROM berkas_upload WHERE id_upload = $id AND id_user = '$id_user'");
    }
}

// Setelah hapus, kembali ke halaman pengguna user yang sama
header("Location: pengguna.php?username=" . urlencode($username) . "&url=pangkat_fungsional");
exit;
?>

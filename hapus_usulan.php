<?php
// ============================================================
// HAPUS USULAN FUNGSIONAL (beserta semua berkasnya)
// ============================================================
session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$id_user      = $_SESSION['id_user'];
$username     = $_SESSION['username'];
$username_url = urlencode($username);

if (!isset($_GET['id_usulan'])) {
    header("Location: pengguna.php?url=pangkat_fungsional&username=$username_url");
    exit();
}

$id_usulan = intval($_GET['id_usulan']);

// Pastikan hanya bisa hapus usulan milik sendiri dan belum diajukan
$cek = mysqli_query($conn, "SELECT jenis_usulan, status FROM usulan_fungsional WHERE id='$id_usulan' AND id_pengguna='$id_user' LIMIT 1");
$data = mysqli_fetch_assoc($cek);

if (!$data) {
    echo "<script>alert('Usulan tidak ditemukan!'); window.location.href='pengguna.php?url=pangkat_fungsional&username=$username_url';</script>";
    exit();
}
if ($data['status'] != '0') {
    echo "<script>alert('Usulan yang sudah diajukan tidak bisa dihapus!'); window.location.href='pengguna.php?url=pangkat_fungsional&username=$username_url';</script>";
    exit();
}

// Hapus berkas terkait
$jenis = strtolower(trim($data['jenis_usulan']));
if ($jenis === 'lektor') {
    // Hapus file fisik
    $r = mysqli_query($conn, "SELECT file_path FROM berkas_upload WHERE id_usulan='$id_usulan'");
    while ($f = mysqli_fetch_assoc($r)) {
        if (!empty($f['file_path']) && file_exists($f['file_path'])) unlink($f['file_path']);
    }
    mysqli_query($conn, "DELETE FROM berkas_upload WHERE id_usulan='$id_usulan'");
} elseif ($jenis === 'asisten ahli') {
    $r = mysqli_query($conn, "SELECT file_path FROM berkas_upload2 WHERE id_usulan='$id_usulan'");
    while ($f = mysqli_fetch_assoc($r)) {
        if (!empty($f['file_path']) && file_exists($f['file_path'])) unlink($f['file_path']);
    }
    mysqli_query($conn, "DELETE FROM berkas_upload2 WHERE id_usulan='$id_usulan'");
}

// Hapus usulan utama
mysqli_query($conn, "DELETE FROM usulan_fungsional WHERE id='$id_usulan' AND id_pengguna='$id_user'");

echo "<script>
        alert('Usulan berhasil dihapus!');
        window.location.href='pengguna.php?url=pangkat_fungsional&username=$username_url';
      </script>";
exit();
?>

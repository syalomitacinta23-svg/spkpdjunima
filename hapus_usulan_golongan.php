<?php
// ============================================================
// HAPUS USULAN GOLONGAN (beserta semua berkasnya)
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
    header("Location: pengguna.php?url=pangkat_golongan&username=$username_url");
    exit();
}

$id_usulan = intval($_GET['id_usulan']);

$cek  = mysqli_query($conn, "SELECT status FROM usulan_golongan WHERE id='$id_usulan' AND id_pengguna='$id_user' LIMIT 1");
$data = mysqli_fetch_assoc($cek);

if (!$data) {
    echo "<script>alert('Usulan tidak ditemukan!'); window.location.href='pengguna.php?url=pangkat_golongan&username=$username_url';</script>";
    exit();
}
if ($data['status'] != '0') {
    echo "<script>alert('Usulan yang sudah diajukan tidak bisa dihapus!'); window.location.href='pengguna.php?url=pangkat_golongan&username=$username_url';</script>";
    exit();
}

// Hapus file fisik berkas terkait
$r = mysqli_query($conn, "SELECT file_path FROM berkas_upload3 WHERE id_usulan='$id_usulan'");
while ($f = mysqli_fetch_assoc($r)) {
    if (!empty($f['file_path']) && file_exists($f['file_path'])) unlink($f['file_path']);
}

// Hapus berkas & usulan
mysqli_query($conn, "DELETE FROM berkas_upload3 WHERE id_usulan='$id_usulan'");
mysqli_query($conn, "DELETE FROM usulan_golongan WHERE id='$id_usulan' AND id_pengguna='$id_user'");

echo "<script>
        alert('Usulan berhasil dihapus!');
        window.location.href='pengguna.php?url=pangkat_golongan&username=$username_url';
      </script>";
exit();
?>

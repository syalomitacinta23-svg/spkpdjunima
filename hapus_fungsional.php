<?php
// ============================================================
// HAPUS BERKAS FUNGSIONAL (Lektor / Asisten Ahli)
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

if (!isset($_GET['id'])) {
    header("Location: pengguna.php?url=pangkat_fungsional&username=$username_url");
    exit();
}

$id = intval($_GET['id']);

// Coba hapus dari berkas_upload (lektor)
$r1 = mysqli_query($conn, "SELECT file_path, id_usulan FROM berkas_upload WHERE id_upload='$id' AND id_user='$id_user' LIMIT 1");
if ($r1 && mysqli_num_rows($r1) > 0) {
    $d = mysqli_fetch_assoc($r1);
    if (!empty($d['file_path']) && file_exists($d['file_path'])) unlink($d['file_path']);
    mysqli_query($conn, "DELETE FROM berkas_upload WHERE id_upload='$id' AND id_user='$id_user'");
    header("Location: pengguna.php?url=detail_berkas&id_usulan={$d['id_usulan']}&username=$username_url");
    exit();
}

// Coba hapus dari berkas_upload2 (asisten ahli)
$r2 = mysqli_query($conn, "SELECT file_path, id_usulan FROM berkas_upload2 WHERE id_upload='$id' AND id_user='$id_user' LIMIT 1");
if ($r2 && mysqli_num_rows($r2) > 0) {
    $d = mysqli_fetch_assoc($r2);
    if (!empty($d['file_path']) && file_exists($d['file_path'])) unlink($d['file_path']);
    mysqli_query($conn, "DELETE FROM berkas_upload2 WHERE id_upload='$id' AND id_user='$id_user'");
    header("Location: pengguna.php?url=detail_berkas&id_usulan={$d['id_usulan']}&username=$username_url");
    exit();
}

// Jika tidak ditemukan
header("Location: pengguna.php?url=pangkat_fungsional&username=$username_url");
exit();
?>

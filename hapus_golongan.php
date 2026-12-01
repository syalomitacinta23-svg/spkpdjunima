<?php
// ============================================================
// HAPUS BERKAS GOLONGAN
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
    header("Location: pengguna.php?url=pangkat_golongan&username=$username_url");
    exit();
}

$id = intval($_GET['id']);

$result = mysqli_query($conn, "SELECT file_path, id_usulan FROM berkas_upload3 WHERE id_upload='$id' AND id_user='$id_user' LIMIT 1");
if ($result && mysqli_num_rows($result) > 0) {
    $data      = mysqli_fetch_assoc($result);
    $id_usulan = $data['id_usulan'];

    if (!empty($data['file_path']) && file_exists($data['file_path'])) {
        unlink($data['file_path']);
    }
    mysqli_query($conn, "DELETE FROM berkas_upload3 WHERE id_upload='$id' AND id_user='$id_user'");

    header("Location: pengguna.php?url=detailberkas_golongan&id_usulan={$id_usulan}&username=$username_url");
    exit();
}

header("Location: pengguna.php?url=pangkat_golongan&username=$username_url");
exit();
?>

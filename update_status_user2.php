<?php
session_start();
require "koneksi.php";

if (!isset($_SESSION['admin_username']) || strtolower($_SESSION['role']) !== 'admin_fakultas') {
    header("Location: index2.php");
    exit();
}

$id_usulan = intval($_GET['id_usulan'] ?? $_POST['id_usulan'] ?? 0);
$status    = $_GET['status']  ?? $_POST['status']  ?? '';
$alasan    = $_POST['alasan'] ?? '';

if ($id_usulan == 0 || empty($status)) {
    header("Location: admin_fakultas.php?url=data_golongan2");
    exit();
}

if ($status === 'Diterima') {
    mysqli_query($conn, "
        UPDATE usulan_golongan 
        SET status = '2', tanggal_setujuiunit = NOW()
        WHERE id = '$id_usulan'
    ");
    mysqli_query($conn, "
        UPDATE berkas_upload3 
        SET status = 'Diterima', tanggal_unitsetuju = NOW()
        WHERE id_usulan = '$id_usulan'
    ");
} elseif ($status === 'Ditolak') {
    $alasan_safe = mysqli_real_escape_string($conn, $alasan);
    // Gunakan status '4' khusus untuk "Ditolak" agar tidak tertukar
    // dengan status awal (0 = belum diajukan), supaya baris ini
    // tetap muncul di daftar dengan badge "Ditolak".
    mysqli_query($conn, "
        UPDATE usulan_golongan 
        SET status = '4', tanggal_setujuiunit = NULL
        WHERE id = '$id_usulan'
    ");
    mysqli_query($conn, "
        UPDATE berkas_upload3 
        SET status = 'Ditolak', alasan_tolak = '$alasan_safe'
        WHERE id_usulan = '$id_usulan'
    ");
}

header("Location: admin_fakultas.php?url=data_golongan2");
exit();
?>
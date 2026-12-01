<?php
session_start();
require "koneksi.php";

if (!isset($_SESSION['admin_username']) || strtolower($_SESSION['role']) !== 'admin_fakultas') {
    header("Location: index2.php");
    exit();
}

$id_usulan = intval($_GET['id_usulan'] ?? $_POST['id_usulan'] ?? 0);
$status    = $_GET['status']   ?? $_POST['status']   ?? '';
$alasan    = $_POST['alasan']  ?? '';

if ($id_usulan == 0 || empty($status)) {
    header("Location: admin_fakultas.php?url=data_lektor2");
    exit();
}

if ($status === 'Diterima') {
    // Update status usulan ke 2 (disetujui unit kerja)
    mysqli_query($conn, "
        UPDATE usulan_fungsional 
        SET status = '2', tanggal_setujuiunit = NOW()
        WHERE id = '$id_usulan'
    ");
    // Update semua berkas di berkas_upload untuk usulan ini
    mysqli_query($conn, "
        UPDATE berkas_upload 
        SET status = 'Diterima', tanggal_unitsetuju = NOW()
        WHERE id_usulan = '$id_usulan'
    ");
} elseif ($status === 'Ditolak') {
    $alasan_safe = mysqli_real_escape_string($conn, $alasan);
    // status 4 = Ditolak (dulu 0, diubah supaya tidak ambigu dengan status
    // sebelum diajukan, dan supaya baris ini tetap tampil di tabel dengan
    // badge "Ditolak" di data_lektor2.php)
    mysqli_query($conn, "
        UPDATE usulan_fungsional 
        SET status = '4', tanggal_setujuiunit = NULL
        WHERE id = '$id_usulan'
    ");
    mysqli_query($conn, "
        UPDATE berkas_upload 
        SET status = 'Ditolak', alasan_tolak = '$alasan_safe'
        WHERE id_usulan = '$id_usulan'
    ");
}

header("Location: admin_fakultas.php?url=data_lektor2");
exit();
?>
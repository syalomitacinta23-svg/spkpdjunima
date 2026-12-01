<?php
// ============================================================
// ROUTER: Arahkan ke berkas sesuai jenis usulan fungsional
// ============================================================
session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username  = $_SESSION['username'];
$id_usulan = isset($_GET['id_usulan']) ? intval($_GET['id_usulan']) : 0;

if ($id_usulan == 0) {
    header("Location: pengguna.php?url=pangkat_fungsional&username=" . urlencode($username));
    exit();
}

// Ambil jenis usulan
$q    = mysqli_query($conn, "SELECT jenis_usulan FROM usulan_fungsional WHERE id='$id_usulan' LIMIT 1");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    echo "<script>alert('Data usulan tidak ditemukan!'); window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';</script>";
    exit();
}

$jenis = strtolower(trim($data['jenis_usulan']));

if ($jenis === "lektor") {
    header("Location: berkas_lektor.php?id_usulan=$id_usulan&username=" . urlencode($username));
} elseif ($jenis === "asisten ahli") {
    header("Location: berkas_asistenahli.php?id_usulan=$id_usulan&username=" . urlencode($username));
} else {
    echo "<script>alert('Jenis usulan tidak dikenali: " . addslashes($data['jenis_usulan']) . "'); window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';</script>";
}
exit();
?>

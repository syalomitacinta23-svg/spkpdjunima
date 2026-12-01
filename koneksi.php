<?php
// ============================================================
// KONEKSI DATABASE
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$host = "localhost";
$user = "root";
$pass = "";
$db   = "kenaikanpangkat";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("<div style='padding:20px; color:red; font-family:Arial;'>
        <strong>Koneksi database gagal:</strong> " . mysqli_connect_error() . "
    </div>");
}

mysqli_set_charset($conn, "utf8");
?>

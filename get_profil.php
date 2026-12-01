<?php
// ============================================================
// ENDPOINT: Ambil data profil pengguna yang sedang login (JSON)
// ============================================================
session_start();
header('Content-Type: application/json');
require 'koneksi.php';

if (!isset($_SESSION['id_user'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Sesi tidak ditemukan, silakan login ulang.']);
    exit;
}

$id = intval($_SESSION['id_user']);
$result = mysqli_query($conn, "SELECT * FROM pengguna WHERE id_user=$id LIMIT 1");

if (!$result || mysqli_num_rows($result) === 0) {
    http_response_code(404);
    echo json_encode(['error' => 'Data pengguna tidak ditemukan.']);
    exit;
}

$row = mysqli_fetch_assoc($result);

// Jangan pernah kirim password ke frontend, walau ter-hash
unset($row['password']);
// id_user hanya untuk keperluan internal, tidak perlu ditampilkan di profil
unset($row['id_user']);
// role tidak perlu ditampilkan di profil
unset($row['role']);

echo json_encode(['data' => $row]);
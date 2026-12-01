<?php
session_start();
include "koneksi.php";
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

// Aktifkan jika ingin membatasi hanya superadmin (sesuaikan nama session login Anda):
// if (($_SESSION['role'] ?? '') !== 'superadmin') { die('Akses ditolak.'); }

function selesai($msg, $type) {
    $_SESSION['import_msg']  = $msg;
    $_SESSION['import_type'] = $type;
    header("Location: admin.php?url=tabel_pengguna");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['file_excel'])) {
    selesai("Tidak ada file yang diunggah.", "danger");
}

$file = $_FILES['file_excel'];
$ext  = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if ($file['error'] !== UPLOAD_ERR_OK || !in_array($ext, ['xlsx', 'xls', 'csv'])) {
    selesai("File tidak valid. Gunakan format .xlsx, .xls, atau .csv.", "danger");
}

try {
    $spreadsheet = IOFactory::load($file['tmp_name']);
    $rows = $spreadsheet->getActiveSheet()->toArray(null, true, true, false);
} catch (Exception $e) {
    selesai("Gagal membaca file: " . htmlspecialchars($e->getMessage()), "danger");
}

// Daftar fakultas valid (sama dengan dropdown di tambah_pengguna.php)
$fakultasValid = [];
$res = mysqli_query($conn, "SELECT DISTINCT fakultas FROM admin WHERE fakultas IS NOT NULL AND fakultas <> ''");
while ($f = mysqli_fetch_assoc($res)) {
    $fakultasValid[strtolower($f['fakultas'])] = $f['fakultas'];
}

// Ambil semua NIP yang sudah ada di database
$nipAda = [];
$resNip = mysqli_query($conn, "SELECT nip FROM pengguna");
while ($n = mysqli_fetch_assoc($resNip)) {
    $nipAda[trim((string)$n['nip'])] = true;
}

$cekUser = $conn->prepare("SELECT id_user FROM pengguna WHERE username = ?");
$insert  = $conn->prepare("INSERT INTO pengguna (nip, nama, username, password, fakultas, role) VALUES (?, ?, ?, ?, ?, 'user')");

$berhasil    = 0;
$nipDuplikat = []; // dilewati karena NIP sudah ada (di database atau di file yang sama)
$gagal       = []; // dilewati karena alasan lain

foreach ($rows as $i => $r) {
    if ($i === 0) continue; // lewati header
    $baris = $i + 1;

    $nip      = trim((string)($r[0] ?? ''));
    $nama     = trim((string)($r[1] ?? ''));
    $username = trim((string)($r[2] ?? ''));
    $password = trim((string)($r[3] ?? ''));
    $fakultas = trim((string)($r[4] ?? ''));

    // Lewati baris kosong
    if ($nip === '' && $nama === '' && $username === '' && $password === '') continue;

    if ($nip === '' || $nama === '' || $username === '' || $password === '') {
        $gagal[] = "Baris $baris: NIP, nama, username, atau password kosong.";
        continue;
    }

    // NIP sudah ada -> lewati (tidak ditambahkan lagi)
    if (isset($nipAda[$nip])) {
        $nipDuplikat[] = "Baris $baris: NIP $nip sudah ada ($nama).";
        continue;
    }

    if (preg_match('/\s/', $username)) {
        $gagal[] = "Baris $baris: username \"$username\" mengandung spasi.";
        continue;
    }

    $key = strtolower($fakultas);
    if (!isset($fakultasValid[$key])) {
        $gagal[] = "Baris $baris: fakultas \"$fakultas\" tidak ditemukan ($username).";
        continue;
    }
    $fakultas = $fakultasValid[$key]; // pakai penulisan resmi dari database

    // Username tidak boleh sama dengan pengguna lain
    $cekUser->bind_param("s", $username);
    $cekUser->execute();
    $cekUser->store_result();
    if ($cekUser->num_rows > 0) {
        $gagal[] = "Baris $baris: username \"$username\" sudah dipakai pengguna lain.";
        continue;
    }

    // Password disimpan apa adanya, sama seperti tambah_pengguna.php
    $insert->bind_param("sssss", $nip, $nama, $username, $password, $fakultas);

    if ($insert->execute()) {
        $berhasil++;
        $nipAda[$nip] = true; // cegah NIP yang sama muncul lagi di baris berikutnya dalam file
    } else {
        $gagal[] = "Baris $baris: gagal disimpan ($username).";
    }
}

// Susun pesan hasil
$msg = "<b>$berhasil</b> pengguna berhasil diimport.";

if ($nipDuplikat) {
    $msg .= "<br><b>" . count($nipDuplikat) . "</b> baris dilewati karena NIP sudah ada:<ul class='mb-0'>";
    foreach (array_slice($nipDuplikat, 0, 10) as $d) {
        $msg .= "<li>" . htmlspecialchars($d) . "</li>";
    }
    if (count($nipDuplikat) > 10) $msg .= "<li>... dan " . (count($nipDuplikat) - 10) . " lainnya</li>";
    $msg .= "</ul>";
}

if ($gagal) {
    $msg .= "<br><b>" . count($gagal) . "</b> baris dilewati karena data tidak valid:<ul class='mb-0'>";
    foreach (array_slice($gagal, 0, 10) as $g) {
        $msg .= "<li>" . htmlspecialchars($g) . "</li>";
    }
    if (count($gagal) > 10) $msg .= "<li>... dan " . (count($gagal) - 10) . " lainnya</li>";
    $msg .= "</ul>";
}

if ($berhasil === 0 && ($nipDuplikat || $gagal)) {
    $tipe = "warning";
} else {
    $tipe = ($nipDuplikat || $gagal) ? "warning" : "success";
}

selesai($msg, $tipe);
<?php
// ============================================================
// UPLOAD BERKAS LEKTOR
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
$id_usulan    = intval($_GET['id_usulan'] ?? 0);

if ($id_usulan == 0) {
    header("Location: pengguna.php?url=pangkat_fungsional&username=$username_url");
    exit();
}

// Proses input teks
if (isset($_POST['input']) && is_array($_POST['input'])) {
    foreach ($_POST['input'] as $id_lektor => $nilai_input) {
        if (!empty(trim($nilai_input))) {
            $nilai_input = mysqli_real_escape_string($conn, $nilai_input);

            // Hapus data lama jika ada
            mysqli_query($conn, "DELETE FROM berkas_upload WHERE id_lektor='$id_lektor' AND id_user='$id_user' AND id_usulan='$id_usulan'");

            $query = "INSERT INTO berkas_upload (id_lektor, id_user, nilai_input, id_usulan, tanggal_upload)
                      VALUES ('$id_lektor', '$id_user', '$nilai_input', '$id_usulan', NOW())";
            mysqli_query($conn, $query);
        }
    }
}

// Proses upload file
if (isset($_FILES['file']) && is_array($_FILES['file']['name'])) {
    foreach ($_FILES['file']['name'] as $id_lektor => $nama_file) {
        if (!empty($nama_file) && $_FILES['file']['error'][$id_lektor] === UPLOAD_ERR_OK) {
            $tmp    = $_FILES['file']['tmp_name'][$id_lektor];
            $folder = "uploads/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            if ($ekstensi !== 'pdf') {
                continue; // Skip non-PDF
            }

            $path = $folder . time() . "_" . basename($nama_file);

            if (move_uploaded_file($tmp, $path)) {
                // Hapus data lama
                $lama = mysqli_query($conn, "SELECT file_path FROM berkas_upload WHERE id_lektor='$id_lektor' AND id_user='$id_user' AND id_usulan='$id_usulan' LIMIT 1");
                if ($lama && mysqli_num_rows($lama) > 0) {
                    $lama_data = mysqli_fetch_assoc($lama);
                    if (!empty($lama_data['file_path']) && file_exists($lama_data['file_path'])) {
                        unlink($lama_data['file_path']);
                    }
                    mysqli_query($conn, "DELETE FROM berkas_upload WHERE id_lektor='$id_lektor' AND id_user='$id_user' AND id_usulan='$id_usulan'");
                }

                $query = "INSERT INTO berkas_upload (id_lektor, id_user, file_path, id_usulan, tanggal_upload)
                          VALUES ('$id_lektor', '$id_user', '$path', '$id_usulan', NOW())";
                mysqli_query($conn, $query);
            }
        }
    }
}

header("Location: pengguna.php?url=pangkat_fungsional&username=$username_url");
exit;
?>

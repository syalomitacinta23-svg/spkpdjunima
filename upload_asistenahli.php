<?php
// ============================================================
// UPLOAD BERKAS ASISTEN AHLI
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
    foreach ($_POST['input'] as $id_asistenahli => $nilai_input) {
        if (!empty(trim($nilai_input))) {
            $nilai_input = mysqli_real_escape_string($conn, $nilai_input);

            // Hapus lama
            mysqli_query($conn, "DELETE FROM berkas_upload2 WHERE id_asistenahli='$id_asistenahli' AND id_user='$id_user' AND id_usulan='$id_usulan'");

            $query = "INSERT INTO berkas_upload2 (id_asistenahli, id_user, nilai_input, file_path, id_usulan, tanggal_upload)
                      VALUES ('$id_asistenahli', '$id_user', '$nilai_input', NULL, '$id_usulan', NOW())";
            mysqli_query($conn, $query);
        }
    }
}

// Proses upload file
if (isset($_FILES['file']) && is_array($_FILES['file']['name'])) {
    foreach ($_FILES['file']['name'] as $id_asistenahli => $nama_file) {
        if (!empty($nama_file) && $_FILES['file']['error'][$id_asistenahli] === UPLOAD_ERR_OK) {
            $tmp    = $_FILES['file']['tmp_name'][$id_asistenahli];
            $folder = "uploads2/";

            if (!is_dir($folder)) {
                mkdir($folder, 0777, true);
            }

            $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));
            if ($ekstensi !== 'pdf') {
                continue;
            }

            $path = $folder . time() . "_" . basename($nama_file);

            if (move_uploaded_file($tmp, $path)) {
                // Hapus file lama
                $lama = mysqli_query($conn, "SELECT file_path FROM berkas_upload2 WHERE id_asistenahli='$id_asistenahli' AND id_user='$id_user' AND id_usulan='$id_usulan' LIMIT 1");
                if ($lama && mysqli_num_rows($lama) > 0) {
                    $lama_data = mysqli_fetch_assoc($lama);
                    if (!empty($lama_data['file_path']) && file_exists($lama_data['file_path'])) {
                        unlink($lama_data['file_path']);
                    }
                    mysqli_query($conn, "DELETE FROM berkas_upload2 WHERE id_asistenahli='$id_asistenahli' AND id_user='$id_user' AND id_usulan='$id_usulan'");
                }

                $query = "INSERT INTO berkas_upload2 (id_asistenahli, id_user, nilai_input, file_path, id_usulan, tanggal_upload)
                          VALUES ('$id_asistenahli', '$id_user', NULL, '$path', '$id_usulan', NOW())";
                mysqli_query($conn, $query);
            }
        }
    }
}

header("Location: pengguna.php?url=pangkat_fungsional&username=$username_url");
exit;
?>

<?php
// ============================================================
// UPLOAD / SIMPAN BERKAS GOLONGAN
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
    header("Location: pengguna.php?url=pangkat_golongan&username=$username_url");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: berkas_golongan.php?id_usulan=$id_usulan&username=$username_url");
    exit();
}

// Proses upload file
if (isset($_FILES['file']) && is_array($_FILES['file']['name'])) {
    foreach ($_FILES['file']['name'] as $id_golongan => $nama_file) {
        if (!empty($nama_file) && $_FILES['file']['error'][$id_golongan] === UPLOAD_ERR_OK) {
            $tmp      = $_FILES['file']['tmp_name'][$id_golongan];
            $ekstensi = strtolower(pathinfo($nama_file, PATHINFO_EXTENSION));

            if ($ekstensi !== "pdf") {
                echo "<script>alert('Hanya file PDF yang diperbolehkan!'); history.back();</script>";
                exit();
            }

            $folder = "uploads3/";
            if (!is_dir($folder)) mkdir($folder, 0777, true);

            $nama_baru = uniqid() . "_" . basename($nama_file);
            $path_baru = $folder . $nama_baru;

            // Cek dan hapus record lama
            $cek = mysqli_query($conn, "SELECT file_path FROM berkas_upload3 WHERE id_usulan='$id_usulan' AND id_golongan='$id_golongan' LIMIT 1");
            if ($cek && mysqli_num_rows($cek) > 0) {
                $lama = mysqli_fetch_assoc($cek);
                if (!empty($lama['file_path']) && file_exists($lama['file_path'])) {
                    unlink($lama['file_path']);
                }
                mysqli_query($conn, "DELETE FROM berkas_upload3 WHERE id_usulan='$id_usulan' AND id_golongan='$id_golongan'");
            }

            if (move_uploaded_file($tmp, $path_baru)) {
                $sql = "INSERT INTO berkas_upload3 (id_golongan, id_user, file_path, id_usulan, tanggal_upload)
                        VALUES ('$id_golongan', '$id_user', '$path_baru', '$id_usulan', NOW())";
                mysqli_query($conn, $sql);
            }
        }
    }
}

// Proses input teks
if (isset($_POST['input']) && is_array($_POST['input'])) {
    foreach ($_POST['input'] as $id_golongan => $nilai_input) {
        if (!empty(trim($nilai_input))) {
            $nilai_input = mysqli_real_escape_string($conn, $nilai_input);

            // Hapus record lama
            mysqli_query($conn, "DELETE FROM berkas_upload3 WHERE id_usulan='$id_usulan' AND id_golongan='$id_golongan'");

            $sql = "INSERT INTO berkas_upload3 (id_golongan, id_user, nilai_input, id_usulan, tanggal_upload)
                    VALUES ('$id_golongan', '$id_user', '$nilai_input', '$id_usulan', NOW())";
            mysqli_query($conn, $sql);
        }
    }
}

echo "<script>
        alert('Berkas berhasil disimpan!');
        window.location.href='pengguna.php?url=pangkat_golongan&username=$username_url';
      </script>";
exit();
?>

<?php
// ============================================================
// UBAH JENIS PENGAJUAN FUNGSIONAL
// ============================================================
// session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];

if (!isset($_GET['id_usulan'])) {
    echo "<script>alert('ID pengajuan tidak ditemukan!'); window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';</script>";
    exit();
}

$id_usulan = intval($_GET['id_usulan']);

$query = mysqli_query($conn, "SELECT * FROM usulan_fungsional WHERE id='$id_usulan' AND id_pengguna='$id_user' LIMIT 1");
if (!$query || mysqli_num_rows($query) == 0) {
    echo "<script>alert('Data pengajuan tidak ditemukan!'); window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';</script>";
    exit();
}

$data = mysqli_fetch_assoc($query);

// Cek status - jika sudah diajukan, tidak boleh diubah
if ($data['status'] != '0') {
    echo "<script>alert('Usulan yang sudah diajukan tidak bisa diubah!'); window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';</script>";
    exit();
}

if (isset($_POST['update'])) {
    $jenis_usulan = mysqli_real_escape_string($conn, $_POST['jenis_usulan']);

    $update = mysqli_query($conn, "
        UPDATE usulan_fungsional 
        SET jenis_usulan='$jenis_usulan'
        WHERE id='$id_usulan' AND id_pengguna='$id_user'
    ");

    if ($update) {
        echo "<script>
                alert('Data pengajuan berhasil diperbarui!');
                window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';
              </script>";
        exit();
    } else {
        echo "<script>alert('Gagal mengupdate data: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Ubah Pengajuan Pangkat Jabatan Fungsional</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Ubah Jenis Pengajuan Jabatan Fungsional</h6>
    </div>

    <div class="card-body">
        <form method="post">
            <div class="form-group">
               <label for="jenis_usulan">Jenis Pengajuan</label>
                <select name="jenis_usulan" id="jenis_usulan" class="form-control" required>
                    <option value="">-- Pilih Jenis Pengajuan --</option>
                    <option value="Lektor" <?= ($data['jenis_usulan'] == 'Lektor' ? 'selected' : '') ?>>Lektor</option>
                    <option value="Asisten Ahli" <?= ($data['jenis_usulan'] == 'Asisten Ahli' ? 'selected' : '') ?>>Asisten Ahli</option>
                </select>
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan Perubahan
            </button>
            <a href="pengguna.php?url=pangkat_fungsional&username=<?= urlencode($username); ?>" 
               class="btn btn-secondary">
               <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
  </div>
</div>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>
</body>
</html>

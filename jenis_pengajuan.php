<?php
// =====================================
// PEMILIHAN JENIS PENGAJUAN FUNGSIONAL
// =====================================
//session_start();
require_once "koneksi.php";

// CEK LOGIN
if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];

// ------------------------------------------------------------
// GUARD: 1 pengguna hanya boleh punya 1 pengajuan aktif.
// Aktif = status 0 (Dibuat), 1 (Diajukan), 2 (Disetujui Unit).
// Pengajuan baru hanya boleh jika yang terakhir berstatus 3, 4, atau 5.
// Guard ini berjalan untuk akses halaman DAN untuk proses simpan (POST).
// ------------------------------------------------------------
$id_user_esc = mysqli_real_escape_string($conn, $id_user);
$cek_aktif   = mysqli_query($conn, "
    SELECT COUNT(*) AS c FROM usulan_fungsional
    WHERE id_pengguna = '$id_user_esc' AND status IN ('0','1','2')
");
if ($cek_aktif && mysqli_fetch_assoc($cek_aktif)['c'] > 0) {
    echo "<script>
        alert('❌ Anda masih memiliki pengajuan yang sedang berjalan. Pengajuan baru hanya dapat dibuat setelah pengajuan sebelumnya berstatus disetujui Kepegawaian UNIMA, ditolak Unit Kerja, atau ditolak Kepegawaian.');
        window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';
    </script>";
    exit();
}

// SIMPAN KE DATABASE SAAT DIPILIH
if (isset($_POST['pilih']) && !empty($_POST['pilih'])) {
    $jenis_raw = $_POST['pilih'];

    // Hanya terima nilai yang valid
    if (!in_array($jenis_raw, ['Asisten Ahli', 'Lektor'], true)) {
        echo "<script>alert('Jenis pengajuan tidak valid!');</script>";
    } else {
        $jenis_usulan = mysqli_real_escape_string($conn, $jenis_raw);

        $sql    = "INSERT INTO usulan_fungsional (id_pengguna, jenis_usulan, tanggal_dibuat, status)
                   VALUES ('$id_user_esc', '$jenis_usulan', NOW(), 0)";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>
                    alert('Pengajuan " . addslashes($jenis_raw) . " berhasil ditambahkan!');
                    window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Terjadi kesalahan: " . addslashes(mysqli_error($conn)) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Pengajuan Pangkat Fungsional</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Pilih Jenis Pengajuan Fungsional</h6>
    </div>

    <div class="card-body">
        <form method="post">
            <div class="form-group">
                <label for="jenis_pengajuan">Jenis Pengajuan</label>
                <select name="pilih" class="form-control" id="jenis_pengajuan" required>
                    <option value="">Silahkan Pilih Pengajuan</option>
                    <option value="Asisten Ahli">Asisten Ahli</option>
                    <option value="Lektor">Lektor</option>
                </select>
            </div>
            <button type="submit" name="simpan" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="pengguna.php?url=pangkat_fungsional&username=<?= urlencode($username); ?>" class="btn btn-secondary">
                Kembali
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
<?php
include "koneksi.php";

// Halaman daftar tujuan setelah simpan / tombol Kembali.
// Sesuaikan jika menu "Berkas Golongan Fungsional Umum" memakai nama halaman lain.
$halaman_daftar = 'admin.php?url=edit_golongan';

$id    = intval($_GET['id'] ?? $_POST['id'] ?? 0);
$error = '';

if ($id <= 0) {
    echo "<script>alert('ID berkas tidak valid!'); window.location='$halaman_daftar';</script>";
    exit;
}

try {
    // --- Proses Update (tabel data_golongan_umum, kunci id_golumum) ---
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nama_berkas = trim($_POST['nama_berkas'] ?? '');
        $jenis_input = trim($_POST['jenis_input'] ?? '');
        $keterangan  = trim($_POST['keterangan'] ?? '');

        if ($nama_berkas === '' || $jenis_input === '' || $keterangan === '') {
            $error = 'Semua kolom wajib diisi.';
        } else {
            $stmt = $conn->prepare("UPDATE data_golongan_umum
                                    SET nama_berkas = ?, jenis_input = ?, keterangan = ?
                                    WHERE id_golumum = ?");
            $stmt->bind_param("sssi", $nama_berkas, $jenis_input, $keterangan, $id);
            $stmt->execute();

            echo "<script>alert('Data berkas berhasil diperbarui!'); window.location='$halaman_daftar';</script>";
            exit;
        }
    }

    // --- Ambil data (setelah update, supaya form selalu menampilkan data terbaru) ---
    $stmt = $conn->prepare("SELECT * FROM data_golongan_umum WHERE id_golumum = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();

    if (!$row) {
        echo "<script>alert('Data tidak ditemukan!'); window.location='$halaman_daftar';</script>";
        exit;
    }
} catch (mysqli_sql_exception $e) {
    // Biasanya karena nama tabel/kolom tidak cocok
    die("Terjadi kesalahan database: " . htmlspecialchars($e->getMessage()));
}

// Jika ada error validasi, tampilkan isian yang baru diketik
if ($error !== '') {
    $row['nama_berkas'] = $nama_berkas;
    $row['jenis_input'] = $jenis_input;
    $row['keterangan']  = $keterangan;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Berkas Golongan</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div id="wrapper">
    <?php include 'sidebar.php'; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php include 'topbar.php'; ?>

            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800">Edit Berkas Golongan Fungsional Umum</h1>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">

                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                            <?php endif; ?>

                            <input type="hidden" name="id" value="<?= $id; ?>">

                            <div class="form-group">
                                <label>Nama Berkas</label>
                                <input type="text" name="nama_berkas" class="form-control"
                                       value="<?= htmlspecialchars($row['nama_berkas'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Jenis Input</label>
                                <select name="jenis_input" class="form-control" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Inputan" <?= ($row['jenis_input'] ?? '') == "Inputan" ? "selected" : ""; ?>>Inputan</option>
                                    <option value="Upload" <?= ($row['jenis_input'] ?? '') == "Upload" ? "selected" : ""; ?>>Upload</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Keterangan</label>
                                <select name="keterangan" class="form-control" required>
                                    <option value="">-- Pilih Keterangan --</option>
                                    <option value="Wajib" <?= ($row['keterangan'] ?? '') == "Wajib" ? "selected" : ""; ?>>Wajib</option>
                                    <option value="TidakWajib" <?= ($row['keterangan'] ?? '') == "TidakWajib" ? "selected" : ""; ?>>Tidak Wajib</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                            <a href="<?= $halaman_daftar; ?>" class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                        </form>
                    </div>
                </div>
            </div>

        </div>

        <?php include 'footer.php'; ?>
    </div>
</div>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>
</body>
</html>
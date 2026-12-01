<?php
include "koneksi.php";

// PROSES TAMBAH DATA
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama_berkas']);
    $jenis  = mysqli_real_escape_string($conn, $_POST['jenis_input']);
    $ket    = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    $insert = mysqli_query($conn, "INSERT INTO data_golongan_umum (nama_berkas, jenis_input, keterangan, catatan) 
                         VALUES ('$nama', '$jenis', '$ket', " . ($catatan === '' ? "NULL" : "'$catatan'") . ")");

    if (!$insert) {
        // Query gagal — tampilkan pesan error asli dari MySQL untuk didiagnosis
        die("Gagal menyimpan data. Error MySQL: " . mysqli_error($conn));
    }

    header("Location: admin.php?url=edit_golongan");
    exit;
}

// Tandai menu "Berkas Golongan Fungsional Umum" sebagai aktif di sidebar
$_GET['url'] = 'edit_golongan';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tambah Berkas Lektor</title>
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
                <h1 class="h3 mb-4 text-gray-800">Tambah Berkas Fungsional Umum</h1>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
                            <div class="form-group">
                                <label>Nama Berkas</label>
                                <input type="text" name="nama_berkas" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Jenis Input</label>
                                <select name="jenis_input" class="form-control" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Inputan">Inputan</option>
                                    <option value="Upload">Upload</option>                             
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Keterangan</label>
                                <select name="keterangan" class="form-control" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Wajib">Wajib</option>
                                    <option value="TidakWajib">Tidak Wajib</option>                             
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Catatan <small class="text-muted">(opsional)</small></label>
                                <textarea name="catatan" class="form-control" rows="3" placeholder="Contoh: Hanya untuk perpindahan golongan (misal dari II ke III atau III ke IV)"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="admin.php?url=edit_golongan" class="btn btn-secondary">Kembali</a>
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
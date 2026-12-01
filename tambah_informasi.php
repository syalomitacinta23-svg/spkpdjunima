<?php
include "koneksi.php";

// === PROSES TAMBAH ===
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan'])) {
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi   = mysqli_real_escape_string($conn, $_POST['isi']);
    $file_path = null;

    // Pastikan folder upload ada
    $folder_upload = "uploads_informasi/";
    if (!is_dir($folder_upload)) {
        mkdir($folder_upload, 0777, true);
    }

    // Proses upload file (jika ada)
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $allowed_ext = ['pdf','jpg','jpeg','png']; // ekstensi yg diizinkan
        $nama_asli   = basename($_FILES['file']['name']);
        $ext         = strtolower(pathinfo($nama_asli, PATHINFO_EXTENSION));
        $nama_file   = time() . "_" . preg_replace("/[^a-zA-Z0-9\._-]/", "_", $nama_asli);
        $tujuan      = $folder_upload . $nama_file;

        if (in_array($ext, $allowed_ext)) {
            if (move_uploaded_file($_FILES['file']['tmp_name'], $tujuan)) {
                $file_path = $tujuan;
            } else {
                echo "<script>alert('Gagal memindahkan file ke folder tujuan');</script>";
            }
        } else {
            echo "<script>alert('Ekstensi file tidak diizinkan. Hanya PDF/JPG/PNG');</script>";
        }
    }

    // Simpan ke database
    $sql = "INSERT INTO informasi (judul, isi, file_path, tanggal) 
            VALUES ('$judul', '$isi', " . ($file_path ? "'$file_path'" : "NULL") . ", NOW())";

    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php?url=edit_informasi");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Tandai menu "Tambah Informasi" sebagai aktif di sidebar
$_GET['url'] = 'edit_informasi';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Tambah Informasi</title>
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
                <h1 class="h3 mb-4 text-gray-800">Tambah Informasi</h1>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Judul Informasi</label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>Isi Informasi</label>
                                <textarea name="isi" rows="5" class="form-control" required></textarea>
                            </div>
                            <div class="form-group">
                                <label>Upload File (Opsional, PDF/JPG/PNG)</label>
                                <input type="file" name="file" class="form-control">
                            </div>
                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="admin.php?url=edit_informasi" class="btn btn-secondary">Kembali</a>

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
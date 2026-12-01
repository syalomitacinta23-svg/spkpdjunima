<?php
include "koneksi.php";

// === PROSES TAMBAH UNIT ===
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $fakultas = mysqli_real_escape_string($conn, $_POST['fakultas']);

    // role default 'admin_fakultas' sesuai struktur tabel admin
    $query = "INSERT INTO admin (username, password, role, fakultas) VALUES ('$nama', '$password', 'admin_fakultas', '$fakultas')";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Unit Kerja berhasil ditambahkan!'); window.location='admin.php?url=tabel_unit';</script>";
        exit;
    } else {
        echo "Gagal menambahkan unit kerja: " . mysqli_error($conn);
    }
}

// Tandai menu "Unit Kerja" sebagai aktif di sidebar
$_GET['url'] = 'tabel_unit';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tambah Unit Kerja</title>
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>
    <!-- End of Sidebar -->

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

        <!-- Main Content -->
        <div id="content">

            <!-- Topbar -->
            <?php include 'topbar.php'; ?>
            <!-- End of Topbar -->

            <!-- Begin Page Content -->
            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800">Tambah Unit Kerja</h1>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">

                            <div class="form-group">
                                <label>Nama Unit Kerja</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Password</label>
                                <input type="text" name="password" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label>Fakultas</label>
                                <input type="text" name="fakultas" class="form-control">
                            </div>

                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>

                            <a href="admin.php?url=tabel_unit" class="btn btn-secondary">Kembali</a>

                        </form>
                    </div>
                </div>
            </div>
            <!-- End Page Content -->

        </div>
        <!-- End of Main Content -->

        <!-- Footer -->
        <?php include 'footer.php'; ?>
        <!-- End of Footer -->

    </div>
    <!-- End of Content Wrapper -->

</div>

<!-- Script -->
<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>

</body>
</html>
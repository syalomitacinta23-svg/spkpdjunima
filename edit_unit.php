<?php
// =======================================================
// BAGIAN 1: INISIALISASI SESSION UNIK UNTUK MULTI-USER
// =======================================================
if (session_status() === PHP_SESSION_NONE) {
    if (isset($_GET['username'])) {
        session_name("session_" . md5($_GET['username']));
    }
    session_start();
}

// Jika username dikirim lewat URL tapi belum ada di session
if (isset($_GET['username']) && !isset($_SESSION['username'])) {
    $_SESSION['username'] = $_GET['username'];
}

include "koneksi.php";

// =======================================================
// BAGIAN 2: AMBIL DATA UNIT KERJA BERDASARKAN ID
// =======================================================
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM admin WHERE id = $id");
    $data = mysqli_fetch_assoc($result);

    if (!$data) {
        echo "<script>alert('Data unit kerja tidak ditemukan!'); 
              window.location='admin.php?url=tabel_unit&username=" . urlencode($_SESSION['username']) . "';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID unit kerja tidak ditemukan!'); 
          window.location='admin.php?url=tabel_unit&username=" . urlencode($_SESSION['username']) . "';</script>";
    exit;
}

// =======================================================
// BAGIAN 3: PROSES UPDATE DATA UNIT KERJA
// =======================================================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['nama']);
    $fakultas = mysqli_real_escape_string($conn, $_POST['fakultas']);
    $password = $_POST['password'] ?? '';

    if ($password !== '') {
        // Password diisi -> ikut diupdate
        $password_esc = mysqli_real_escape_string($conn, $password);
        $sql = "UPDATE admin SET username = '$nama', password = '$password_esc', fakultas = '$fakultas' WHERE id = $id";
    } else {
        // Password dikosongkan -> tidak diubah
        $sql = "UPDATE admin SET username = '$nama', fakultas = '$fakultas' WHERE id = $id";
    }

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Data unit kerja berhasil diperbarui!'); 
              window.location='admin.php?url=tabel_unit&username=" . urlencode($_SESSION['username']) . "';</script>";
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Unit Kerja</title>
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
                <h1 class="h3 mb-4 text-gray-800">Edit Unit Kerja</h1>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
                            <div class="form-group">
                                <label>Nama Unit Kerja</label>
                                <input type="text" name="nama" class="form-control"
                                       value="<?= htmlspecialchars($data['username'] ?? ''); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="text" name="password" class="form-control"
                                       placeholder="Kosongkan jika tidak ingin mengubah password">
                                <small class="form-text text-muted">Isi hanya jika ingin mengganti password.</small>
                            </div>
                            <div class="form-group">
                                <label>Fakultas</label>
                                <input type="text" name="fakultas" class="form-control"
                                       value="<?= htmlspecialchars($data['fakultas'] ?? ''); ?>">
                            </div>

                            <button type="submit" name="update" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <?php
                            $username = isset($_SESSION['username']) ? urlencode($_SESSION['username']) : '';
                            ?>
                            <a href="admin.php?url=tabel_unit&username=<?= $username; ?>"
                               class="btn btn-secondary btn-sm me-2">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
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
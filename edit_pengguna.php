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

$sessUser = $_SESSION['username'] ?? '';

// =======================================================
// BAGIAN 2: AMBIL DATA PENGGUNA BERDASARKAN ID
// =======================================================
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM pengguna WHERE id_user = $id");
    $data = mysqli_fetch_assoc($result);
    if (!$data) {
        echo "<script>alert('Data pengguna tidak ditemukan!'); window.location='pengguna.php?username=" . urlencode($sessUser) . "';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID pengguna tidak ditemukan!'); window.location='pengguna.php?username=" . urlencode($sessUser) . "';</script>";
    exit;
}

// =======================================================
// BAGIAN 2B: AMBIL DAFTAR FAKULTAS DARI DATABASE (tabel admin)
// =======================================================
$daftar_fakultas = [];
$q_fakultas = mysqli_query($conn, "SELECT DISTINCT fakultas FROM admin 
                                   WHERE fakultas IS NOT NULL AND fakultas <> '' 
                                   ORDER BY fakultas ASC");
while ($row = mysqli_fetch_assoc($q_fakultas)) {
    $daftar_fakultas[] = $row['fakultas'];
}

// Jika fakultas pengguna saat ini belum ada di daftar, tambahkan agar data lama tidak hilang
if (!empty($data['fakultas']) && !in_array($data['fakultas'], $daftar_fakultas)) {
    $daftar_fakultas[] = $data['fakultas'];
}

// =======================================================
// BAGIAN 3: PROSES UPDATE DATA PENGGUNA
// =======================================================
$error = '';

// Nilai awal form = data dari database
$form = [
    'nip'      => $data['nip'] ?? '',
    'nama'     => $data['nama'] ?? '',
    'username' => $data['username'] ?? '',
    'password' => $data['password'] ?? '',
    'fakultas' => $data['fakultas'] ?? '',
];

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update'])) {
    // Jika ada error, isi form dengan data yang baru diketik
    $form['nip']      = trim($_POST['nip'] ?? '');
    $form['nama']     = trim($_POST['nama'] ?? '');
    $form['username'] = trim($_POST['username'] ?? '');
    $form['password'] = trim($_POST['password'] ?? '');
    $form['fakultas'] = trim($_POST['fakultas'] ?? '');

    if ($form['nip'] === '' || $form['nama'] === '' || $form['username'] === '' || $form['password'] === '' || $form['fakultas'] === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (preg_match('/\s/', $form['username'])) {
        $error = 'Username tidak boleh mengandung spasi.';
    } else {
        // Cek NIP/username tidak dipakai pengguna lain (kecuali pengguna ini sendiri)
        $cek = $conn->prepare("SELECT id_user FROM pengguna WHERE (nip = ? OR username = ?) AND id_user <> ?");
        $cek->bind_param("ssi", $form['nip'], $form['username'], $id);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = 'NIP atau username sudah dipakai pengguna lain.';
        } else {
            $stmt = $conn->prepare("UPDATE pengguna SET nip = ?, nama = ?, username = ?, password = ?, fakultas = ? WHERE id_user = ?");
            $stmt->bind_param("sssssi", $form['nip'], $form['nama'], $form['username'], $form['password'], $form['fakultas'], $id);

            if ($stmt->execute()) {
                echo "<script>alert('Data pengguna berhasil diperbarui!'); 
                      window.location='admin.php?url=tabel_pengguna&username=" . urlencode($sessUser) . "';</script>";
                exit;
            } else {
                $error = 'Gagal memperbarui data: ' . $conn->error;
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Edit Pengguna</title>
    <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

    <!-- Sidebar -->
    <?php $activeMenu = 'tabel_pengguna'; ?>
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
                <h1 class="h3 mb-4 text-gray-800">Edit Data Pengguna</h1>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">

                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label>NIP</label>
                                <input type="text" name="nip" class="form-control" value="<?= htmlspecialchars($form['nip']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($form['nama']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" pattern="\S+"
                                       title="Username tidak boleh mengandung spasi"
                                       value="<?= htmlspecialchars($form['username']); ?>" required>
                                <small class="text-muted">Tanpa spasi, contoh: budi.santoso</small>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="text" name="password" class="form-control" value="<?= htmlspecialchars($form['password']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Fakultas</label>
                                <select name="fakultas" class="form-control" required>
                                    <option value="">-- Pilih Fakultas --</option>
                                    <?php foreach ($daftar_fakultas as $f): ?>
                                        <option value="<?= htmlspecialchars($f); ?>" <?= ($form['fakultas'] === $f) ? 'selected' : ''; ?>>
                                            <?= htmlspecialchars($f); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <button type="submit" name="update" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Perubahan
                            </button>
                            <a href="admin.php?url=tabel_pengguna&username=<?= urlencode($sessUser); ?>"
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
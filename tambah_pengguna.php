<?php
include "koneksi.php";

$error = '';
$old = ['nip' => '', 'nama' => '', 'username' => '', 'password' => '', 'fakultas' => ''];

// === PROSES TAMBAH ===
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['simpan'])) {
    $old['nip']      = trim($_POST['nip'] ?? '');
    $old['nama']     = trim($_POST['nama'] ?? '');
    $old['username'] = trim($_POST['username'] ?? '');
    $old['password'] = trim($_POST['password'] ?? '');
    $old['fakultas'] = trim($_POST['fakultas'] ?? '');

    if ($old['nip'] === '' || $old['nama'] === '' || $old['username'] === '' || $old['password'] === '' || $old['fakultas'] === '') {
        $error = 'Semua kolom wajib diisi.';
    } elseif (preg_match('/\s/', $old['username'])) {
        $error = 'Username tidak boleh mengandung spasi.';
    } else {
        $cek = $conn->prepare("SELECT id_user FROM pengguna WHERE nip = ? OR username = ?");
        $cek->bind_param("ss", $old['nip'], $old['username']);
        $cek->execute();
        $cek->store_result();

        if ($cek->num_rows > 0) {
            $error = 'NIP atau username sudah terdaftar.';
        } else {
            $role = 'user';
            $stmt = $conn->prepare("INSERT INTO pengguna (nip, nama, username, password, fakultas, role) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $old['nip'], $old['nama'], $old['username'], $old['password'], $old['fakultas'], $role);

            if ($stmt->execute()) {
                echo "<script>alert('Pengguna berhasil ditambahkan!'); window.location='admin.php?url=tabel_pengguna';</script>";
                exit;
            } else {
                $error = 'Gagal menambahkan pengguna: ' . $conn->error;
            }
        }
    }
}

// Tandai menu "Pengguna" sebagai aktif di sidebar
$_GET['url'] = 'tabel_pengguna';

// Ambil daftar fakultas dari tabel admin (kolom fakultas), tanpa duplikat
$fakultas_list = [];
$res_fakultas = mysqli_query($conn, "
    SELECT DISTINCT fakultas
    FROM admin
    WHERE fakultas IS NOT NULL AND fakultas <> ''
    ORDER BY fakultas ASC
");
while ($row_fakultas = mysqli_fetch_assoc($res_fakultas)) {
    $fakultas_list[] = $row_fakultas['fakultas'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Tambah Pengguna</title>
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
                <h1 class="h3 mb-4 text-gray-800">Tambah Data Pengguna</h1>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">

                            <?php if ($error): ?>
                                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label>NIP</label>
                                <input type="text" name="nip" class="form-control" value="<?= htmlspecialchars($old['nip']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($old['nama']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" name="username" class="form-control" pattern="\S+"
                                       title="Username tidak boleh mengandung spasi" value="<?= htmlspecialchars($old['username']) ?>" required>
                                <small class="text-muted">Tanpa spasi, contoh: budi.santoso</small>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="text" name="password" class="form-control" value="<?= htmlspecialchars($old['password']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Fakultas</label>
                                <select name="fakultas" class="form-control" required>
                                    <option value="">-- Pilih Fakultas --</option>
                                    <?php foreach ($fakultas_list as $fak): ?>
                                        <option value="<?= htmlspecialchars($fak) ?>" <?= $old['fakultas'] === $fak ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($fak) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <button type="submit" name="simpan" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="admin.php?url=tabel_pengguna" class="btn btn-secondary">Kembali</a>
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
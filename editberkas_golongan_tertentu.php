<?php
include "koneksi.php";

$kategori_list = [
    'dosen'      => ['label' => 'Dosen',                                         'tabel' => 'data_golongan_tertentu_dosen'],
    'plp'        => ['label' => 'Pranata Laboratorium Pendidikan (PLP)',          'tabel' => 'data_golongan_tertentu_plp'],
    'pustakawan' => ['label' => 'Pustakawan',                                     'tabel' => 'data_golongan_tertentu_pustakawan'],
    'tendik'     => ['label' => 'Jabatan Fungsional Tenaga Kependidikan Lainnya', 'tabel' => 'data_golongan_tertentu_tendik'],
];

$kategori = $_GET['kategori'] ?? $_POST['kategori'] ?? 'dosen';
if (!array_key_exists($kategori, $kategori_list)) $kategori = 'dosen';

$tabel = $kategori_list[$kategori]['tabel'];
$label = $kategori_list[$kategori]['label'];

if (isset($_GET['id'])) {
    $id     = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM $tabel WHERE id=$id");
    $row    = mysqli_fetch_assoc($result);
    if (!$row) { echo "Data tidak ditemukan!"; exit; }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id          = intval($_POST['id']);
    $nama_berkas = mysqli_real_escape_string($conn, $_POST['nama_berkas']);
    $jenis_input = mysqli_real_escape_string($conn, $_POST['jenis_input']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);
    $update = mysqli_query($conn, "UPDATE $tabel SET nama_berkas='$nama_berkas', jenis_input='$jenis_input', keterangan='$keterangan' WHERE id=$id");
    if ($update) { header("Location: admin.php?url=edit_golongan_tertentu"); exit; }
    else echo "Gagal update: " . mysqli_error($conn);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Berkas - <?= htmlspecialchars($label) ?></title>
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
                <h1 class="h3 mb-4 text-gray-800">Edit Berkas Fungsional Tertentu</h1>
                <p class="text-muted">Kategori: <strong><?= htmlspecialchars($label) ?></strong></p>
                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                            <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori) ?>">
                            <div class="form-group">
                                <label>Nama Berkas</label>
                                <input type="text" name="nama_berkas" class="form-control"
                                       value="<?= htmlspecialchars($row['nama_berkas']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Jenis Input</label>
                                <select name="jenis_input" class="form-control" required>
                                    <option value="">-- Pilih Jenis --</option>
                                    <option value="Inputan" <?= $row['jenis_input']=='Inputan' ? 'selected' : '' ?>>Inputan</option>
                                    <option value="Upload"  <?= $row['jenis_input']=='Upload'  ? 'selected' : '' ?>>Upload</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Keterangan</label>
                                <select name="keterangan" class="form-control" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="Wajib"      <?= $row['keterangan']=='Wajib'      ? 'selected' : '' ?>>Wajib</option>
                                    <option value="TidakWajib" <?= $row['keterangan']=='TidakWajib' ? 'selected' : '' ?>>Tidak Wajib</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                            <a href="admin.php?url=edit_golongan_tertentu" class="btn btn-secondary">Kembali</a>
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
<script src="assets/js/sb-admin-2.min.js"></script>
</body>
</html>

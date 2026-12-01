<?php
include "koneksi.php";

// Ambil daftar kategori dari database (dinamis)
$kategori_list = [];
$q_kategori = mysqli_query($conn, "SELECT kode, label FROM kategori_golongan_tertentu ORDER BY urutan, label");
while ($k = mysqli_fetch_assoc($q_kategori)) {
    $kategori_list[$k['kode']] = $k['label'];
}

if (empty($kategori_list)) {
    echo "Belum ada kategori. Tambahkan dulu di menu Kelola Kategori.";
    exit;
}

$kategori = $_GET['kategori'] ?? $_POST['kategori'] ?? array_key_first($kategori_list);
if (!array_key_exists($kategori, $kategori_list)) {
    echo "Kategori tidak valid!";
    exit;
}
$label = $kategori_list[$kategori];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama  = $_POST['nama_berkas'];
    $jenis = $_POST['jenis_input'];
    $ket   = $_POST['keterangan'];

    $stmt = mysqli_prepare($conn, "INSERT INTO data_golongan_tertentu (kategori_kode, nama_berkas, jenis_input, keterangan) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "ssss", $kategori, $nama, $jenis, $ket);
    if (mysqli_stmt_execute($stmt)) {
        $redirect = "admin.php?url=edit_golongan_tertentu&kategori=" . urlencode($kategori);
        echo "<script>window.location.href='" . $redirect . "';</script>";
        exit;
    } else {
        echo "Gagal simpan: " . mysqli_error($conn);
        exit;
    }
}
?>
<h1 class="h3 mb-4 text-gray-800">Tambah Berkas Fungsional Tertentu</h1>

                <!-- Dropdown pilih kategori -->
                <form method="get" class="form-inline mb-3">
                    <input type="hidden" name="url" value="tambahberkas_golongan_tertentu">
                    <label class="mr-2">Kategori:</label>
                    <select name="kategori" class="form-control mr-2" onchange="this.form.submit()">
                        <?php foreach ($kategori_list as $kode => $lbl): ?>
                            <option value="<?= htmlspecialchars($kode) ?>" <?= $kode == $kategori ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lbl) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <form method="post">
                            <input type="hidden" name="kategori" value="<?= htmlspecialchars($kategori) ?>">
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
                                    <option value="">-- Pilih --</option>
                                    <option value="Wajib">Wajib</option>
                                    <option value="TidakWajib">Tidak Wajib</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                            <a href="admin.php?url=edit_golongan_tertentu&kategori=<?= htmlspecialchars($kategori) ?>" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
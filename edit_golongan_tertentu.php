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

// ---- Proses UPDATE (dari form edit) ----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    $id          = intval($_POST['id']);
    $nama_berkas = $_POST['nama_berkas'];
    $jenis_input = $_POST['jenis_input'];
    $keterangan  = $_POST['keterangan'];

    $stmt = mysqli_prepare($conn, "UPDATE data_golongan_tertentu SET nama_berkas=?, jenis_input=?, keterangan=? WHERE id=? AND kategori_kode=?");
    mysqli_stmt_bind_param($stmt, "sssis", $nama_berkas, $jenis_input, $keterangan, $id, $kategori);
    if (mysqli_stmt_execute($stmt)) {
        $redirect = "admin.php?url=edit_golongan_tertentu&kategori=" . urlencode($kategori);
        echo "<script>window.location.href='" . $redirect . "';</script>";
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($conn);
        exit;
    }
}

// ---- Proses HAPUS ----
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $stmt = mysqli_prepare($conn, "DELETE FROM data_golongan_tertentu WHERE id=? AND kategori_kode=?");
    mysqli_stmt_bind_param($stmt, "is", $id, $kategori);
    mysqli_stmt_execute($stmt);
    $redirect = "admin.php?url=edit_golongan_tertentu&kategori=" . urlencode($kategori);
    echo "<script>window.location.href='" . $redirect . "';</script>";
    exit;
}

// ---- Mode EDIT: ambil satu baris jika ada id di GET ----
$row = null;
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = mysqli_prepare($conn, "SELECT * FROM data_golongan_tertentu WHERE id=? AND kategori_kode=?");
    mysqli_stmt_bind_param($stmt, "is", $id, $kategori);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if (!$row) { echo "Data tidak ditemukan!"; exit; }
}

// ---- Mode LIST: ambil semua baris untuk kategori terpilih ----
if (!$row) {
    $stmt = mysqli_prepare($conn, "SELECT * FROM data_golongan_tertentu WHERE kategori_kode=? ORDER BY id");
    mysqli_stmt_bind_param($stmt, "s", $kategori);
    mysqli_stmt_execute($stmt);
    $daftar = mysqli_stmt_get_result($stmt);
}
?>
<h1 class="h3 mb-4 text-gray-800">Berkas Golongan Fungsional Tertentu</h1>

                <!-- Dropdown pilih kategori -->
                <form method="get" class="form-inline mb-3">
                    <input type="hidden" name="url" value="edit_golongan_tertentu">
                    <label class="mr-2">Kategori:</label>
                    <select name="kategori" class="form-control mr-2" onchange="this.form.submit()">
                        <?php foreach ($kategori_list as $kode => $lbl): ?>
                            <option value="<?= htmlspecialchars($kode) ?>" <?= $kode == $kategori ? 'selected' : '' ?>>
                                <?= htmlspecialchars($lbl) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>

                <?php if ($row): ?>
                <!-- ================= MODE EDIT ================= -->
                <div class="card shadow mb-4">
                    <div class="card-header">Edit Berkas - <?= htmlspecialchars($label) ?></div>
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
                            <a href="admin.php?url=edit_golongan_tertentu&kategori=<?= htmlspecialchars($kategori) ?>" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>

                <?php else: ?>
                <!-- ================= MODE LIST ================= -->
                <div class="card shadow mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <span>Daftar Berkas - <?= htmlspecialchars($label) ?></span>
                        <a href="admin.php?url=tambahberkas_golongan_tertentu&kategori=<?= htmlspecialchars($kategori) ?>" class="btn btn-sm btn-success">
                            <i class="fas fa-plus"></i> Tambah Berkas
                        </a>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered" width="100%">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Berkas</th>
                                    <th>Jenis Input</th>
                                    <th>Keterangan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php $no = 1; while ($d = mysqli_fetch_assoc($daftar)): ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($d['nama_berkas']) ?></td>
                                    <td><?= htmlspecialchars($d['jenis_input']) ?></td>
                                    <td><?= $d['keterangan'] == 'Wajib' ? 'Wajib' : 'Tidak Wajib' ?></td>
                                    <td>
                                        <a href="admin.php?url=edit_golongan_tertentu&kategori=<?= htmlspecialchars($kategori) ?>&id=<?= $d['id'] ?>"
                                           class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a>
                                        <a href="admin.php?url=edit_golongan_tertentu&kategori=<?= htmlspecialchars($kategori) ?>&hapus=<?= $d['id'] ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Hapus berkas ini?')"><i class="fas fa-trash"></i> Hapus</a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($no == 1): ?>
                                <tr><td colspan="5" class="text-center">Belum ada data untuk kategori ini.</td></tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php endif; ?>
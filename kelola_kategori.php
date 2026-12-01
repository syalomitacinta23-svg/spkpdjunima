<?php
include "koneksi.php";

// ---- Tambah kategori baru ----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aksi']) && $_POST['aksi'] == 'tambah') {
    $label = trim($_POST['label']);
    // buat kode otomatis dari label (slug)
    $kode = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '_', $label), '_'));

    if ($label === '' || $kode === '') {
        $error = "Label kategori tidak boleh kosong.";
    } else {
        $cek = mysqli_query($conn, "SELECT id FROM kategori_golongan_tertentu WHERE kode='" . mysqli_real_escape_string($conn, $kode) . "'");
        if (mysqli_num_rows($cek) > 0) {
            $error = "Kategori dengan kode '$kode' sudah ada.";
        } else {
            $label_esc = mysqli_real_escape_string($conn, $label);
            $kode_esc  = mysqli_real_escape_string($conn, $kode);
            $maxUrutan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT MAX(urutan) as m FROM kategori_golongan_tertentu"));
            $urutan    = intval($maxUrutan['m'] ?? 0) + 1;
            mysqli_query($conn, "INSERT INTO kategori_golongan_tertentu (kode, label, urutan) VALUES ('$kode_esc', '$label_esc', $urutan)");
            echo "<script>window.location.href='admin.php?url=kelola_kategori';</script>";
            exit;
        }
    }
}

// ---- Edit label kategori ----
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['aksi']) && $_POST['aksi'] == 'edit') {
    $id    = intval($_POST['id']);
    $label = mysqli_real_escape_string($conn, trim($_POST['label']));
    $urutan = intval($_POST['urutan'] ?? 0);
    if ($label !== '') {
        mysqli_query($conn, "UPDATE kategori_golongan_tertentu SET label='$label', urutan=$urutan WHERE id=$id");
    }
    echo "<script>window.location.href='admin.php?url=kelola_kategori';</script>";
    exit;
}

// ---- Hapus kategori (hanya jika tidak ada data terkait) ----
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT kode FROM kategori_golongan_tertentu WHERE id=$id"));
    if ($row) {
        $kode_esc = mysqli_real_escape_string($conn, $row['kode']);
        $cekData = mysqli_query($conn, "SELECT id FROM data_golongan_tertentu WHERE kategori_kode='$kode_esc' LIMIT 1");
        if (mysqli_num_rows($cekData) > 0) {
            $error = "Kategori '{$row['kode']}' masih punya data berkas, hapus datanya dulu.";
        } else {
            mysqli_query($conn, "DELETE FROM kategori_golongan_tertentu WHERE id=$id");
            echo "<script>window.location.href='admin.php?url=kelola_kategori';</script>";
            exit;
        }
    }
}

$daftar_kategori = mysqli_query($conn, "SELECT * FROM kategori_golongan_tertentu ORDER BY urutan, label");
?>
<h1 class="h3 mb-4 text-gray-800">Kelola Kategori Golongan Tertentu</h1>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <div class="card shadow mb-4">
                    <div class="card-header">Tambah Kategori Baru</div>
                    <div class="card-body">
                        <form method="post" class="form-inline">
                            <input type="hidden" name="aksi" value="tambah">
                            <input type="text" name="label" class="form-control mr-2" placeholder="Nama kategori (mis. Analis Kepegawaian)" required>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah</button>
                        </form>
                    </div>
                </div>

                <div class="card shadow mb-4">
                    <div class="card-body">
                        <table class="table table-bordered" width="100%">
                            <thead>
                                <tr><th>Urutan</th><th>Kode</th><th>Label</th><th>Aksi</th></tr>
                            </thead>
                            <tbody>
                            <?php while ($k = mysqli_fetch_assoc($daftar_kategori)): ?>
                                <tr>
                                    <form method="post">
                                        <input type="hidden" name="aksi" value="edit">
                                        <input type="hidden" name="id" value="<?= $k['id'] ?>">
                                        <td style="width:100px">
                                            <input type="number" name="urutan" class="form-control" value="<?= $k['urutan'] ?>">
                                        </td>
                                        <td><code><?= htmlspecialchars($k['kode']) ?></code></td>
                                        <td>
                                            <input type="text" name="label" class="form-control" value="<?= htmlspecialchars($k['label']) ?>">
                                        </td>
                                        <td>
                                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i></button>
                                            <a href="admin.php?url=kelola_kategori&hapus=<?= $k['id'] ?>"
                                               class="btn btn-sm btn-danger"
                                               onclick="return confirm('Hapus kategori ini?')">
                                               <i class="fas fa-trash"></i>
                                            </a>
                                        </td>
                                    </form>
                                </tr>
                            <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
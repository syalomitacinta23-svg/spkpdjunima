<?php
ob_start();
include "koneksi.php";

// === PROSES HAPUS INFORMASI ===
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);

    $getFile = mysqli_query($conn, "SELECT file_path FROM informasi WHERE id_informasi=$id");
    $dataFile = mysqli_fetch_assoc($getFile);

    if ($dataFile && !empty($dataFile['file_path']) && file_exists($dataFile['file_path'])) {
        unlink($dataFile['file_path']); 
    }

    $query = mysqli_query($conn, "DELETE FROM informasi WHERE id_informasi=$id");

    if ($query) {
        echo "<script>window.location='admin.php?url=edit_informasi&status=deleted';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data');</script>";
    }
}

// === PROSES EDIT INFORMASI ===
if (isset($_POST['update_informasi'])) {
    $id = intval($_POST['id_informasi']);
    $judul = mysqli_real_escape_string($conn, $_POST['judul']);
    $isi = mysqli_real_escape_string($conn, $_POST['isi']);

    $file_path = null;
    if (!empty($_FILES['file']['name'])) {
        $targetDir = "uploads/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = basename($_FILES["file"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $fileName;

        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFilePath)) {
            $file_path = $targetFilePath;
        }
    }

    if ($file_path) {
        $query = mysqli_query($conn, "UPDATE informasi SET judul='$judul', isi='$isi', file_path='$file_path' WHERE id_informasi=$id");
    } else {
        $query = mysqli_query($conn, "UPDATE informasi SET judul='$judul', isi='$isi' WHERE id_informasi=$id");
    }

    if ($query) {
        echo "<script>window.location='admin.php?url=edit_informasi&status=updated';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengupdate data');</script>";
    }
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Kelola Informasi</h1>

    <!-- Tombol Tambah -->
    <a href="tambah_informasi.php" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Informasi
    </a>

    <!-- Alert -->
    <?php if (isset($_GET['status']) && $_GET['status'] == 'deleted'): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            Informasi berhasil dihapus!
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php elseif (isset($_GET['status']) && $_GET['status'] == 'updated'): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            Informasi berhasil diperbarui!
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    <?php endif; ?>

    <!-- Daftar Informasi -->
    <div class="row">
        <?php
        $result = mysqli_query($conn, "SELECT * FROM informasi ORDER BY tanggal DESC");
        while ($row = mysqli_fetch_assoc($result)) {
            $isi_singkat = strlen($row['isi']) > 150 ? substr($row['isi'], 0, 150) . " ....." : $row['isi'];
        ?>
        <div class="col-md-12 mb-4">
            <div class="card p-4 border border-secondary shadow-sm">
                <h4 class="font-weight-bold mb-3"><?= htmlspecialchars($row['judul']); ?></h4>
                <p style="font-size: 1rem; line-height:1.6; text-align:justify;">
                    <?= nl2br(htmlspecialchars($isi_singkat)); ?>
                </p>
                <div class="d-flex justify-content-end mt-3">
                    <?php if (!empty($row['file_path'])): ?>
                        <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-outline-dark btn-sm mr-2">
                            FILE LAMPIRAN
                        </a>
                    <?php endif; ?>
                    <button class="btn btn-outline-dark btn-sm mr-2" data-toggle="modal" data-target="#modalInfo<?= $row['id_informasi']; ?>">
                        LIHAT SELENGKAPNYA
                    </button>
                    <button class="btn btn-warning btn-sm mr-2" data-toggle="modal" data-target="#modalEdit<?= $row['id_informasi']; ?>">
                        <i class="fas fa-edit"></i> Edit
                    </button>
                    <a href="edit_informasi.php?hapus=<?= $row['id_informasi']; ?>" 
                       class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus informasi ini?')">
                        <i class="fas fa-trash"></i> Hapus
                    </a>
                </div>
            </div>
        </div>

        <!-- Modal Lihat Selengkapnya -->
        <div class="modal fade" id="modalInfo<?= $row['id_informasi']; ?>" tabindex="-1" role="dialog" aria-labelledby="judulModal<?= $row['id_informasi']; ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title"><?= htmlspecialchars($row['judul']); ?></h5>
                        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                    </div>
                    <div class="modal-body" style="text-align: justify; line-height: 1.7;">
                        <?= nl2br(htmlspecialchars($row['isi'])); ?>
                    </div>
                    <div class="modal-footer">
                        <?php if (!empty($row['file_path'])): ?>
                            <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-outline-dark">
                                Lihat Lampiran
                            </a>
                        <?php endif; ?>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEdit<?= $row['id_informasi']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <form method="POST" enctype="multipart/form-data">
                        <div class="modal-header bg-warning">
                            <h5 class="modal-title text-dark"><i class="fas fa-edit"></i> Edit Informasi</h5>
                            <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_informasi" value="<?= $row['id_informasi']; ?>">
                            <div class="form-group">
                                <label>Judul</label>
                                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($row['judul']); ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Isi Informasi</label>
                                <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($row['isi']); ?></textarea>
                            </div>
                            <div class="form-group">
                                <label>File Lampiran (opsional)</label>
                                <input type="file" name="file" class="form-control-file">
                                <?php if (!empty($row['file_path'])): ?>
                                    <small>File saat ini: <a href="<?= $row['file_path']; ?>" target="_blank">Lihat</a></small>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" name="update_informasi" class="btn btn-success">Simpan Perubahan</button>
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php } ?>
    </div>
</div>

<!-- Styling -->
<style>
.card {
    border-radius: 4px;
    transition: box-shadow 0.2s ease-in-out;
}
.card:hover {
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
.btn-outline-dark {
    border: 1px solid #000;
    color: #000;
}
.btn-outline-dark:hover {
    background-color: #000;
    color: #fff;
}
</style>

<?php ob_end_flush(); ?>

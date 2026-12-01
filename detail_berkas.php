<?php
// ============================================================
// DETAIL BERKAS FUNGSIONAL - Pengguna
// ============================================================
//session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];
$id_user  = $_SESSION['id_user'];

if (!isset($_GET['id_usulan'])) {
    header("Location: pengguna.php?url=pangkat_fungsional&username=" . urlencode($username));
    exit();
}

$id_usulan = intval($_GET['id_usulan']);

// Ambil data usulan (termasuk status)
$query_jenis = mysqli_query($conn, "SELECT jenis_usulan, status FROM usulan_fungsional WHERE id = '$id_usulan' AND id_pengguna = '$id_user' LIMIT 1");
$data_jenis  = mysqli_fetch_assoc($query_jenis);

if (!$data_jenis) {
    die("<div class='alert alert-danger' style='margin:20px'>Data usulan tidak ditemukan.</div>");
}

$jenis_usulan = strtolower(trim($data_jenis['jenis_usulan']));
$status_usulan = $data_jenis['status'];

// Tentukan tabel berkas sesuai jabatan
if ($jenis_usulan === "asisten ahli") {
    $tabel_berkas    = "berkas_upload2";
    $kolom_id_berkas = "id_asistenahli";
    $tabel_data      = "data_asistenahli";
    $kolom_id_data   = "id_asistenahli";
} else {
    $tabel_berkas    = "berkas_upload";
    $kolom_id_berkas = "id_lektor";
    $tabel_data      = "data_lektor";
    $kolom_id_data   = "id_lektor";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Detail Berkas Pengajuan Jabatan Fungsional</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">
            Detail Berkas Pengajuan Jabatan Fungsional (<?= ucfirst($jenis_usulan); ?>)
        </h6>
        <div>
            <a href="pengguna.php?url=pangkat_fungsional&username=<?= urlencode($username); ?>" 
               class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <?php if ($status_usulan == '0') { ?>
            <!-- Tombol Edit hanya jika belum diajukan -->
            <a href="berkas_fungsional.php?id_usulan=<?= $id_usulan ?>&username=<?= urlencode($username); ?>" 
               class="btn btn-primary btn-sm">
                <i class="fas fa-edit"></i> Edit / Tambah Berkas
            </a>
            <?php } ?>
        </div>
    </div>

    <div class="card-body">
        <?php if ($status_usulan != '0') { ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle mr-1"></i>
            Usulan ini sudah diajukan. Berkas tidak dapat diedit atau dihapus.
        </div>
        <?php } ?>

        <div class="table-responsive">
            <table class="table table-bordered" id="tableFungsional" width="100%" cellspacing="0">
                <thead class="text-center">
                    <tr>
                        <th>No</th>
                        <th>Nama Berkas</th>
                        <th>NIP</th>
                        <th>Nama (Username)</th>
                        <th>Fakultas</th>
                        <th>Nilai Input</th>
                        <th>File</th>
                        <th>Tanggal Upload</th>
                        <?php if ($status_usulan == '0') { ?><th>Aksi</th><?php } ?>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no    = 1;
                    $query = mysqli_query($conn, "
                        SELECT b.*, d.nama_berkas, p.nip, p.username, p.fakultas
                        FROM $tabel_berkas b
                        JOIN $tabel_data d ON b.$kolom_id_berkas = d.$kolom_id_data
                        JOIN usulan_fungsional uf ON b.id_usulan = uf.id
                        JOIN pengguna p ON uf.id_pengguna = p.id_user
                        WHERE b.id_usulan = '$id_usulan'
                        ORDER BY b.tanggal_upload DESC
                    ");

                    if ($query && mysqli_num_rows($query) > 0) {
                        while ($row = mysqli_fetch_assoc($query)) {
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama_berkas'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['nip'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['username'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($row['fakultas'] ?? '-') ?></td>
                                <td><?= !empty($row['nilai_input']) ? htmlspecialchars($row['nilai_input']) : '-' ?></td>
                                <td>
                                    <?php if (!empty($row['file_path'])): ?>
                                        <a href="<?= htmlspecialchars($row['file_path']); ?>" target="_blank" class="btn btn-info btn-sm">
                                            <i class="fas fa-file-pdf"></i> Lihat File
                                        </a>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($row['tanggal_upload'] ?? '-') ?></td>
                                <?php if ($status_usulan == '0') { ?>
                                <td class="text-center">
                                    <a href="hapus_fungsional.php?id=<?= urlencode($row['id_upload']); ?>&username=<?= urlencode($username); ?>" 
                                       class="btn btn-danger btn-sm" 
                                       onclick="return confirm('Yakin hapus data ini?')">
                                        <i class="fas fa-trash"></i> Hapus
                                    </a>
                                </td>
                                <?php } ?>
                            </tr>
                            <?php
                        }
                    } else {
                        $colspan = ($status_usulan == '0') ? 9 : 8;
                        echo "<tr><td colspan='$colspan' class='text-center text-muted'>Belum ada berkas yang diinput.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
  </div>
</div>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>
<script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
<script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
<script>
$(document).ready(function() {
    $('#tableFungsional').DataTable({
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data",
            "paginate": { "first": "Awal", "last": "Akhir", "next": "→", "previous": "←" }
        }
    });
});
</script>
</body>
</html>

<?php
// ============================================================
// DETAIL BERKAS GOLONGAN - Pengguna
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
    header("Location: pengguna.php?url=pangkat_golongan&username=" . urlencode($username));
    exit();
}

$id_usulan = intval($_GET['id_usulan']);

// Ambil status + jenis usulan
$q_status = mysqli_query($conn, "SELECT status, jenis_usulan FROM usulan_golongan WHERE id='$id_usulan' AND id_pengguna='$id_user' LIMIT 1");
$d_status = mysqli_fetch_assoc($q_status);
if (!$d_status) {
    die("<div class='alert alert-danger' style='margin:20px'>Data usulan tidak ditemukan.</div>");
}
$status_usulan = $d_status['status'];
$jenis_usulan  = $d_status['jenis_usulan'];

// ------------------------------------------------------------
// Tentukan tabel sumber nama_berkas, sama seperti logika di
// berkas_golongan.php, supaya JOIN mengambil nama berkas dari
// tabel yang benar (bukan tertukar antar kategori).
// ------------------------------------------------------------
$is_umum = (stripos(trim($jenis_usulan), 'Fungsional Umum') !== false);

if ($is_umum) {
    // Sumber: data_golongan_umum (PK: id_golumum)
    $join_sql = "JOIN data_golongan_umum dg ON bg.id_golongan = dg.id_golumum";
} else {
    // Sumber: data_golongan_tertentu (PK: id)
    $join_sql = "JOIN data_golongan_tertentu dg ON bg.id_golongan = dg.id";
}

$query = mysqli_query($conn, "
    SELECT bg.*, dg.nama_berkas, p.nip, p.username, p.fakultas
    FROM berkas_upload3 bg
    $join_sql
    JOIN usulan_golongan ug ON bg.id_usulan = ug.id
    JOIN pengguna p ON ug.id_pengguna = p.id_user
    WHERE bg.id_usulan = '$id_usulan'
    ORDER BY bg.tanggal_upload DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Detail Berkas Pengajuan Jabatan Golongan</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Detail Berkas Pengajuan Jabatan Golongan</h6>
        <div>
            <a href="pengguna.php?url=pangkat_golongan&username=<?= urlencode($username); ?>" 
            class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
            <?php if ($status_usulan == '0') { ?>
            <a href="berkas_golongan.php?id_usulan=<?= $id_usulan ?>&username=<?= urlencode($username); ?>" 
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
            <table class="table table-bordered" id="tableGolongan" width="100%" cellspacing="0">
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
                    $no = 1;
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
                                    <a href="hapus_golongan.php?id=<?= urlencode($row['id_upload']); ?>&username=<?= urlencode($username); ?>" 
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
    $('#tableGolongan').DataTable({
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
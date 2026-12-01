<?php
include "koneksi.php";

// Halaman ini dimuat oleh admin.php SETELAH sidebar/topbar sudah menampilkan output,
// jadi header("Location: ...") tidak bisa dipakai di sini (menyebabkan
// "headers already sent"). Pengalihan dilakukan dengan JavaScript.
if (isset($_GET['hapus_golongan'])) {
    $id = intval($_GET['hapus_golongan']);

    $stmt = $conn->prepare("DELETE FROM data_golongan_umum WHERE id_golumum = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();

    echo "<script>window.location.href = 'admin.php?url=edit_golongan';</script>";
    exit;
}
?>

<h1 class="h3 mb-4 text-gray-800">Berkas Golongan Fungsional Umum</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Berkas Golongan Fungsional Umum</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="mb-3">
                <a href="tambahberkas_golongan.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>
            <table class="table table-bordered" id="tabelGolongan" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Berkas</th>
                        <th>Jenis Inputan</th>
                        <th>Keterangan</th>
                        <th>Catatan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM data_golongan_umum ORDER BY id_golumum ASC");
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>".$no++."</td>
                        <td>".htmlspecialchars($row['nama_berkas'])."</td>
                        <td>".htmlspecialchars($row['jenis_input'] ?? '')."</td>
                        <td>".htmlspecialchars($row['keterangan'] ?? '')."</td>
                        <td>".($row['catatan'] !== null ? htmlspecialchars($row['catatan']) : '-')."</td>
                        <td>
                            <a href='editberkas_golongan.php?id=".$row['id_golumum']."' class='btn btn-warning btn-sm'>
                                <i class='fas fa-edit'></i> Edit
                            </a>
                            <a href='admin.php?url=edit_golongan&hapus_golongan=".$row['id_golumum']."'
                               class='btn btn-danger btn-sm'
                               onclick=\"return confirm('Yakin hapus data ini?')\">
                                <i class='fas fa-trash'></i> Hapus
                            </a>
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    $('#tabelGolongan').DataTable();
});
</script>
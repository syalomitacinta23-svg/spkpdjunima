<?php
include "koneksi.php";

// ==== PROSES HAPUS DATA LEKTOR ====
if (isset($_GET['hapus_lektor'])) {
    $id = intval($_GET['hapus_lektor']);
    mysqli_query($conn, "DELETE FROM data_lektor WHERE id_lektor=$id");
    header("Location: admin.php?page=edit_fungsional"); 
    exit;
}
?>

<!-- Page Heading -->
<h1 class="h3 mb-4 text-gray-800">Berkas Fungsional Lektor</h1>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Data Berkas Lektor</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">

            <div class="mb-3">
                <a href="tambahberkas_lektor.php" class="btn btn-success">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>

            <table class="table table-bordered" id="tabelLektor" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Berkas</th>
                        <th>Jenis Inputan</th>
                        <th>Keterangan</th>
                        <th>Aksi</th>                
                    </tr>
                </thead>
                <tbody>
                <?php
                $result = mysqli_query($conn, "SELECT * FROM data_lektor ORDER BY id_lektor ASC");
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                        <td>".$no++."</td>
                        <td>".$row['nama_berkas']."</td>
                        <td>".$row['jenis_input']."</td>
                        <td>".$row['keterangan']."</td>
                        <td>
                            <a href='editberkas_lektor.php?id=".$row['id_lektor']."' class='btn btn-warning btn-sm'>
                                <i class='fas fa-edit'></i> Edit
                            </a>
                            <a href='adminhapus_lektor.php?id=".$row['id_lektor']."' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin hapus data ini?')\">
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
      $('#tabelLektor').DataTable();
  });
</script>
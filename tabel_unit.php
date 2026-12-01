<?php
include "koneksi.php";
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Kelola Unit Kerja</h1>

    <!-- Tombol Tambah -->
    <a href="tambah_unit.php" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Unit Kerja
    </a>

    <!-- Daftar Unit -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Unit Kerja</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tabelUnit" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Unit Kerja</th>
                            <th>Fakultas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM admin WHERE role != 'superadmin' ORDER BY id ASC");
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $fakultas = !empty($row['fakultas']) ? htmlspecialchars($row['fakultas']) : '-';
                            echo "<tr>
                                    <td>".$no++."</td>
                                    <td>".htmlspecialchars($row['username'])."</td>
                                    <td>".$fakultas."</td>
                                    <td>
                                        <a href='edit_unit.php?id=".$row['id']."' class='btn btn-warning btn-sm'>
                                            <i class='fas fa-edit'></i> Edit
                                        </a>
                                        <a href='hapus_unit.php?id=".$row['id']."' 
                                           class='btn btn-danger btn-sm'
                                           onclick=\"return confirm('Yakin hapus unit ini?')\">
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

</div>
<!-- /.container-fluid -->

<!-- DataTables -->
<script>
    $(document).ready(function() {
        $('#tabelUnit').DataTable();
    });
</script>
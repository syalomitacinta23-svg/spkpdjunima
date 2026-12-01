<?php
include "koneksi.php";
if (session_status() === PHP_SESSION_NONE) session_start();

// Daftar fakultas untuk pilihan export
$fakultas_export = [];
$res_fak = mysqli_query($conn, "SELECT DISTINCT fakultas FROM pengguna WHERE fakultas IS NOT NULL AND fakultas <> '' ORDER BY fakultas ASC");
while ($rf = mysqli_fetch_assoc($res_fak)) {
    $fakultas_export[] = $rf['fakultas'];
}
?>

<!-- Begin Page Content -->
<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Kelola Pengguna</h1>

    <a href="tambah_pengguna.php" class="btn btn-primary mb-3">
        <i class="fas fa-plus"></i> Tambah Pengguna
    </a>
    <button type="button" class="btn btn-success mb-3" data-toggle="modal" data-target="#modalImport">
        <i class="fas fa-file-excel"></i> Import Excel
    </button>

    <div class="btn-group mb-3">
        <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
            <i class="fas fa-file-export"></i> Export Excel
        </button>
        <div class="dropdown-menu">
            <a class="dropdown-item" href="export_pengguna.php">
                <i class="fas fa-users fa-sm fa-fw mr-2 text-gray-400"></i> Semua Pengguna
            </a>
            <?php if ($fakultas_export): ?>
                <div class="dropdown-divider"></div>
                <h6 class="dropdown-header">Per Fakultas</h6>
                <?php foreach ($fakultas_export as $fx): ?>
                    <a class="dropdown-item" href="export_pengguna.php?fakultas=<?= urlencode($fx) ?>">
                        <?= htmlspecialchars($fx) ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($_SESSION['import_msg'])): ?>
        <div class="alert alert-<?= $_SESSION['import_type'] ?? 'info' ?> alert-dismissible fade show">
            <?= $_SESSION['import_msg'] ?>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
        <?php unset($_SESSION['import_msg'], $_SESSION['import_type']); ?>
    <?php endif; ?>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Pengguna</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="tabelPengguna" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIP</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Fakultas</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = mysqli_query($conn, "SELECT * FROM pengguna ORDER BY id_user ASC");
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            $role = $row['role'] ?? 'user';
                            if ($role === 'superadmin') {
                                $badge = '<span class="badge badge-danger">Admin Pusat</span>';
                            } elseif ($role === 'admin_fakultas') {
                                $badge = '<span class="badge badge-warning">Admin Fakultas</span>';
                            } else {
                                $badge = '<span class="badge badge-info">Dosen/Staf</span>';
                            }
                            $nama = !empty($row['nama']) ? htmlspecialchars($row['nama']) : '<span class="text-muted">-</span>';
                            echo "<tr>
                                    <td>".$no++."</td>
                                    <td>".htmlspecialchars($row['nip'])."</td>
                                    <td>".$nama."</td>
                                    <td>".htmlspecialchars($row['username'])."</td>
                                    <td>".htmlspecialchars($row['fakultas'] ?? '-')."</td>
                                    <td>".$badge."</td>
                                    <td>
                                        <a href='edit_pengguna.php?id=".$row['id_user']."' class='btn btn-warning btn-sm'>
                                            <i class='fas fa-edit'></i> Edit
                                        </a>
                                        <a href='hapus_pengguna.php?id=".$row['id_user']."'
                                           class='btn btn-danger btn-sm'
                                           onclick=\"return confirm('Yakin hapus pengguna ini?')\">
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

<!-- Modal Import Excel -->
<div class="modal fade" id="modalImport" tabindex="-1">
    <div class="modal-dialog">
        <form action="import_pengguna.php" method="POST" enctype="multipart/form-data" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Import Pengguna dari Excel</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <p class="small text-muted">
                    Urutan kolom (baris 1 = header):<br>
                    <b>NIP | Nama | Username | Password | Fakultas</b><br>
                    <b>Semua kolom wajib diisi.</b> Username tidak boleh mengandung spasi.<br>
                    Semua pengguna hasil import otomatis berperan sebagai Dosen/Staf.
                </p>
                <div class="form-group">
                    <input type="file" name="file_excel" class="form-control-file" accept=".xlsx,.xls,.csv" required>
                </div>
                <a href="template_pengguna.php" class="small"><i class="fas fa-download"></i> Download template</a>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success">Import</button>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#tabelPengguna').DataTable();
    });
</script>
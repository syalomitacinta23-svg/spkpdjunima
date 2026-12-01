<?php
// ============================================================
// FORM INPUT BERKAS ASISTEN AHLI
// ============================================================
session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];

// id_usulan wajib ada
if (!isset($_GET['id_usulan'])) {
    header("Location: pengguna.php?url=pangkat_fungsional&username=" . urlencode($username));
    exit();
}

$id_usulan    = intval($_GET['id_usulan']);
$username_enc = urlencode($username);
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Berkas Asisten Ahli</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid mt-4">
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-success">Masukkan Berkas Asisten Ahli</h6>
        <span class="text-muted small">Login sebagai: <strong><?= htmlspecialchars($username) ?></strong></span>
    </div>

    <div class="card-body">
        <form action="upload_asistenahli.php?username=<?= $username_enc ?>&id_usulan=<?= $id_usulan ?>" method="POST" enctype="multipart/form-data">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="text-center">
                        <tr>
                            <th width="40%">Nama Berkas</th>
                            <th width="15%">Keterangan</th>
                            <th>Inputan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $sql = mysqli_query($conn, "SELECT * FROM data_asistenahli ORDER BY id_asistenahli ASC");
                        if ($sql && mysqli_num_rows($sql) > 0) {
                            while ($row = mysqli_fetch_assoc($sql)) {
                                $id       = $row['id_asistenahli'];
                                $nama     = $row['nama_berkas'];
                                $jenis    = strtolower($row['jenis_input']);
                                $ket      = strtolower($row['keterangan']);
                                $required = ($ket == "wajib") ? "required" : "";

                                echo "<tr>";
                                echo "<th>$nama</th>";

                                echo "<td class='text-center'>";
                                echo ($ket == 'wajib')
                                     ? "<span class='text-danger font-weight-bold'>Wajib</span>"
                                     : "<span class='text-muted'>Opsional</span>";
                                echo "</td>";

                                echo "<td>";
                                if ($jenis == "upload") {
                                    echo "<input type='file' name='file[$id]' accept='application/pdf' class='form-control' $required>";
                                } elseif ($jenis == "inputan") {
                                    echo "<input type='text' name='input[$id]' class='form-control' placeholder='Masukkan $nama' $required>";
                                }
                                echo "</td></tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3' class='text-center'>Belum ada menu berkas</td></tr>";
                        }
                        ?>
                        <tr>
                            <td colspan="3" class="text-center">
                                <button type="submit" class="btn btn-success btn-sm">
                                    <i class="fas fa-save"></i> Simpan
                                </button>
                                <a href="pengguna.php?url=pangkat_fungsional&username=<?= $username_enc ?>" 
                                   class="btn btn-secondary btn-sm">
                                    <i class="fas fa-arrow-left"></i> Kembali
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </form>
    </div>
  </div>
</div>

<script src="assets/vendor/jquery/jquery.min.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="assets/js/sb-admin-2.min.js"></script>
</body>
</html>
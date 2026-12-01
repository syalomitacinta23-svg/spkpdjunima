<?php
// ============================================================
// PANGKAT FUNGSIONAL - Halaman Pengguna
// ============================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];

// Proses Ajukan Usulan
if (isset($_GET['ajukan']) && isset($_GET['id_usulan'])) {
    $id_usulan = intval($_GET['id_usulan']);

    // Cek apakah ada berkas yang sudah diinput untuk usulan ini
    // Cek di berkas_upload (lektor) dan berkas_upload2 (asisten ahli)
    $jenis_q = mysqli_query($conn, "SELECT jenis_usulan FROM usulan_fungsional WHERE id='$id_usulan' AND id_pengguna='$id_user' LIMIT 1");
    $jenis_d = mysqli_fetch_assoc($jenis_q);

    if (!$jenis_d) {
        echo "<script>alert('Usulan tidak ditemukan!'); window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';</script>";
        exit;
    }

    $jenis_usulan = strtolower(trim($jenis_d['jenis_usulan']));

    // Pilih tabel berkas sesuai jenis
    if ($jenis_usulan === 'asisten ahli') {
        $tabel_berkas = 'berkas_upload2';
    } else {
        $tabel_berkas = 'berkas_upload';
    }

    $cek_berkas = mysqli_query($conn, "SELECT COUNT(*) as c FROM $tabel_berkas WHERE id_usulan='$id_usulan'");
    $jumlah     = mysqli_fetch_assoc($cek_berkas)['c'];

    if ($jumlah == 0) {
        echo "<script>alert('❌ Usulan belum bisa diajukan! Harap tambahkan berkas terlebih dahulu.'); window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';</script>";
        exit;
    }

    $update = mysqli_query($conn, "
        UPDATE usulan_fungsional 
        SET status = '1', tanggal_pengajuan = NOW()
        WHERE id = '$id_usulan' AND id_pengguna = '$id_user'
    ");

    if ($update) {
        echo "<script>
            alert('✅ Usulan berhasil diajukan ke Admin Fakultas!');
            window.location.href='pengguna.php?url=pangkat_fungsional&username=" . urlencode($username) . "';
        </script>";
        exit;
    } else {
        echo "<script>alert('❌ Gagal mengajukan usulan: " . addslashes(mysqli_error($conn)) . "');</script>";
    }
}

// ------------------------------------------------------------
// Cek apakah pengguna masih punya pengajuan aktif.
// Aktif = status 0 (Dibuat), 1 (Diajukan), 2 (Disetujui Unit).
// Pengajuan baru hanya boleh dibuat jika status terakhir 3, 4, atau 5.
// ------------------------------------------------------------
$id_user_esc = mysqli_real_escape_string($conn, $id_user);
$cek_aktif   = mysqli_query($conn, "
    SELECT COUNT(*) AS c FROM usulan_fungsional
    WHERE id_pengguna = '$id_user_esc' AND status IN ('0','1','2')
");
$ada_aktif = $cek_aktif && mysqli_fetch_assoc($cek_aktif)['c'] > 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Riwayat Pengajuan Pangkat Fungsional</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">
        <i class="fas fa-chalkboard-teacher mr-2"></i>Riwayat Pengajuan Pangkat Fungsional
      </h6>

      <?php if (!$ada_aktif) { ?>
        <a href="pengguna.php?url=jenis_pengajuan&username=<?= urlencode($username) ?>"
           class="btn btn-primary btn-sm">
          <i class="fas fa-plus"></i> Tambah Pengajuan Baru
        </a>
      <?php } else { ?>
        <button type="button" class="btn btn-secondary btn-sm" disabled
                title="Selesaikan pengajuan sebelumnya terlebih dahulu">
          <i class="fas fa-lock"></i> Tambah Pengajuan Baru
        </button>
      <?php } ?>
    </div>

    <div class="card-body">

      <?php if ($ada_aktif) { ?>
        <div class="alert alert-info">
          <i class="fas fa-info-circle"></i>
          Anda masih memiliki pengajuan yang sedang berjalan. Pengajuan baru dapat dibuat setelah
          pengajuan tersebut berstatus disetujui Kepegawaian UNIMA, ditolak Unit Kerja, atau ditolak Kepegawaian.
        </div>
      <?php } ?>

      <div class="table-responsive">
        <table class="table table-bordered table-hover" id="tableFungsional" width="100%" cellspacing="0">
          <thead class="thead-light text-center">
            <tr>
              <th>No</th>
              <th>Jenis Usulan</th>
              <th>Tanggal Dibuat</th>
              <th>Tanggal Pengajuan</th>
              <th>Tanggal Setujui Unit</th>
              <th>Tanggal Setujui Pusat</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $no    = 1;
            $sql   = "SELECT * FROM usulan_fungsional
                      WHERE id_pengguna = '$id_user_esc'
                      ORDER BY tanggal_dibuat DESC";
            $query = mysqli_query($conn, $sql);

            if (!$query) {
                echo "<tr><td colspan='8' class='text-center text-danger'>Query gagal: " . htmlspecialchars(mysqli_error($conn)) . "</td></tr>";
            } else {
                while ($row = mysqli_fetch_assoc($query)) {
                    switch ($row['status']) {
                        case '0': $status = "<span class='badge badge-warning'>Usulan Dibuat</span>"; break;
                        case '1': $status = "<span class='badge badge-primary'>Usulan Diajukan</span>"; break;
                        case '2': $status = "<span class='badge badge-info'>Disetujui Unit Kerja</span>"; break;
                        case '3': $status = "<span class='badge badge-success'>Disetujui Kepegawaian UNIMA</span>"; break;
                        case '4': $status = "<span class='badge badge-danger'>Ditolak Unit Kerja</span>"; break;
                        case '5': $status = "<span class='badge badge-danger'>Ditolak Kepegawaian UNIMA</span>"; break;
                        default:  $status = "<span class='badge badge-secondary'>Tidak Diketahui</span>"; break;
                    }

                    // Cek apakah ada berkas untuk usulan ini, dan tabel berkas sesuai jenis
                    $jenis_lower = strtolower(trim($row['jenis_usulan']));
                    $tbl = ($jenis_lower === 'asisten ahli') ? 'berkas_upload2' : 'berkas_upload';
                    $cek_b = mysqli_query($conn, "SELECT COUNT(*) as c FROM $tbl WHERE id_usulan='{$row['id']}'");
                    $ada_berkas = mysqli_fetch_assoc($cek_b)['c'] > 0;

                    // Ambil alasan penolakan (status Ditolak Unit Kerja atau Ditolak Pusat)
                    $alasan_tolak = '';
                    if ($row['status'] == '4' || $row['status'] == '5') {
                        $cek_alasan = mysqli_query($conn, "
                            SELECT alasan_tolak FROM $tbl 
                            WHERE id_usulan='{$row['id']}' AND alasan_tolak IS NOT NULL AND alasan_tolak <> ''
                            ORDER BY tanggal_upload DESC LIMIT 1
                        ");
                        if ($cek_alasan && mysqli_num_rows($cek_alasan) > 0) {
                            $alasan_tolak = mysqli_fetch_assoc($cek_alasan)['alasan_tolak'];
                        }
                    }
            ?>
            <tr class="text-center align-middle">
              <td><?= $no++ ?></td>
              <td class="text-left"><?= htmlspecialchars($row['jenis_usulan']) ?></td>
              <td><?= $row['tanggal_dibuat'] ?: "-" ?></td>
              <td><?= $row['tanggal_pengajuan'] ?: "-" ?></td>
              <td><?= $row['tanggal_setujuiunit'] ?: "-" ?></td>
              <td><?= $row['tanggal_setujuipusat'] ?: "-" ?></td>
              <td>
                <?= $status ?>
                <?php if (($row['status'] == '4' || $row['status'] == '5') && !empty($alasan_tolak)) { ?>
                  <br>
                  <button type="button" class="btn btn-link btn-sm p-0 mt-1 btn-lihat-alasan"
                          data-alasan="<?= htmlspecialchars($alasan_tolak) ?>"
                          data-toggle="modal" data-target="#modalAlasan">
                    <i class="fas fa-info-circle"></i> Lihat Alasan
                  </button>
                <?php } ?>
              </td>
              <td>
                <?php if ($row['status'] == '0') { ?>
                  <a href="pengguna.php?url=ubahberkas&id_usulan=<?= $row['id'] ?>&username=<?= urlencode($username) ?>"
                     class="btn btn-warning btn-sm mb-1">
                    <i class="fas fa-edit"></i> Ubah Jenis Usulan 
                  </a>

                  <!-- Status masih "Usulan Dibuat": label jadi "Tambah Berkas" -->
                  <a href="pengguna.php?url=detail_berkas&id_usulan=<?= $row['id'] ?>&username=<?= urlencode($username) ?>"
                     class="btn btn-info btn-sm mb-1">
                    <i class="fas fa-folder-plus"></i> Tambah Berkas
                  </a>

                  <?php if ($ada_berkas) { ?>
                  <a href="pengguna.php?url=pangkat_fungsional&ajukan=1&id_usulan=<?= $row['id'] ?>&username=<?= urlencode($username) ?>"
                     class="btn btn-primary btn-sm mb-1"
                     onclick="return confirm('Yakin ingin mengajukan usulan ini ke Admin Fakultas?')">
                    <i class="fas fa-paper-plane"></i> Ajukan
                  </a>
                  <?php } else { ?>
                  <button class="btn btn-primary btn-sm mb-1" disabled title="Harap tambahkan berkas terlebih dahulu">
                    <i class="fas fa-paper-plane"></i> Ajukan
                  </button>
                  <?php } ?>

                  <a href="pengguna.php?url=hapus_usulan&id_usulan=<?= $row['id'] ?>&username=<?= urlencode($username) ?>"
                     class="btn btn-danger btn-sm mb-1"
                     onclick="return confirm('Yakin hapus data ini?')">
                    <i class="fas fa-trash"></i> Hapus
                  </a>
                <?php } else { ?>
                  <!-- Status sudah diajukan/diproses: label jadi "Detail" -->
                  <a href="pengguna.php?url=detail_berkas&id_usulan=<?= $row['id'] ?>&username=<?= urlencode($username) ?>"
                     class="btn btn-info btn-sm mb-1">
                    <i class="fas fa-eye"></i> Detail
                  </a>
                <?php } ?>
              </td>
            </tr>
            <?php
                }
            }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Alasan Penolakan -->
<div class="modal fade" id="modalAlasan" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title"><i class="fas fa-times-circle mr-1"></i> Alasan Penolakan</h5>
        <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
      </div>
      <div class="modal-body">
        <p id="isiAlasanTolak" class="mb-0"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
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
        "pageLength": 5,
        "lengthMenu": [5, 10, 25, 50],
        "language": {
            "search": "Cari:",
            "lengthMenu": "Tampilkan _MENU_ data",
            "info": "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            "infoEmpty": "Tidak ada data",
            "paginate": { "first": "Awal", "last": "Akhir", "next": "→", "previous": "←" }
        }
    });

    $('.btn-lihat-alasan').on('click', function() {
        var alasan = $(this).data('alasan');
        $('#isiAlasanTolak').text(alasan);
    });
});
</script>
</body>
</html>
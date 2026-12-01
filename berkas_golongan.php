<?php
// ============================================================
// FORM INPUT / EDIT BERKAS GOLONGAN TERTENTU
// ============================================================
session_start();
require "koneksi.php";

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];
$username_url = urlencode($username);

if (!isset($_GET['id_usulan'])) {
    header("Location: pengguna.php?url=pangkat_golongan&username=$username_url");
    exit();
}

$id_usulan = intval($_GET['id_usulan']);

// Verifikasi usulan milik pengguna ini dan belum diajukan
$q_check = mysqli_query($conn, "SELECT status, jenis_usulan FROM usulan_golongan WHERE id='$id_usulan' AND id_pengguna='$id_user' LIMIT 1");
$d_check = mysqli_fetch_assoc($q_check);
if (!$d_check) {
    echo "<script>alert('Usulan tidak ditemukan!'); window.location.href='pengguna.php?url=pangkat_golongan&username=$username_url';</script>";
    exit();
}
if ($d_check['status'] != '0') {
    echo "<script>alert('Berkas tidak bisa diedit karena sudah diajukan!'); window.location.href='pengguna.php?url=pangkat_golongan&username=$username_url';</script>";
    exit();
}

// ------------------------------------------------------------
// Tentukan sumber daftar berkas:
// - "Fungsional Umum" -> ambil SEMUA baris dari tabel data_golongan
// - selain itu (Fungsional Tertentu - <kategori>) -> ambil dari
//   data_golongan_tertentu berdasarkan kategori_kode, mis.
//   "Fungsional Tertentu - Dosen" -> "dosen"
// ------------------------------------------------------------
$jenis_usulan = $d_check['jenis_usulan'];
// Gunakan pengecekan "mengandung" (bukan exact match), karena nilai jenis_usulan
// untuk kategori ini ternyata bisa tersimpan sebagai "Fungsional Umum - Fungsional Umum"
// (terduplikasi) di beberapa data, bukan cuma "Fungsional Umum" polos.
$is_umum = (stripos(trim($jenis_usulan), 'Fungsional Umum') !== false);

if ($is_umum) {
    $kategori_label = 'Fungsional Umum';
} else {
    // Ambil bagian label setelah "Fungsional Tertentu - " (bukan sekadar
    // teks setelah tanda '-' TERAKHIR), karena beberapa label seperti
    // "Pranata Laboratorium Pendidikan (PLP)" tidak mengandung dash,
    // tapi label lain di masa depan mungkin bisa. Cara ini juga aman
    // walau labelnya sendiri mengandung tanda '-'.
    $prefix = 'Fungsional Tertentu - ';
    if (stripos($jenis_usulan, $prefix) === 0) {
        $label_penuh = trim(substr($jenis_usulan, strlen($prefix)));
    } else {
        // fallback lama, kalau formatnya tidak sesuai prefix di atas
        $parts = explode('-', $jenis_usulan);
        $label_penuh = trim(end($parts));
    }

    // Cari kode aslinya dari tabel kategori_golongan_tertentu berdasarkan label,
    // supaya label panjang (mis. "Pranata Laboratorium Pendidikan (PLP)")
    // tetap dipetakan ke kode singkat yang benar (mis. "plp").
    $label_esc = mysqli_real_escape_string($conn, $label_penuh);
    $q_kode = mysqli_query($conn, "
        SELECT kode FROM kategori_golongan_tertentu
        WHERE LOWER(label) = LOWER('$label_esc')
        LIMIT 1
    ");
    $kode_row = mysqli_fetch_assoc($q_kode);

    // Fallback: kalau tidak ketemu di tabel kategori (mis. data lama/label berubah),
    // pakai label yang sudah di-lowercase sebagai upaya terakhir.
    $kategori_kode = $kode_row['kode'] ?? strtolower($label_penuh);
    $kategori_kode = mysqli_real_escape_string($conn, $kategori_kode);
    $kategori_label = $label_penuh !== '' ? $label_penuh : ucwords($kategori_kode);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>Berkas Golongan Tertentu</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">

<div class="container-fluid mt-4">
  <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
      <h6 class="m-0 font-weight-bold text-primary">
        Upload / Edit Berkas Golongan Tertentu
        <span class="badge badge-primary ml-2"><?= htmlspecialchars($kategori_label) ?></span>
      </h6>
      <span class="text-muted small">Login sebagai: <strong><?= htmlspecialchars($username) ?></strong></span>
    </div>

    <div class="card-body">
      <form action="upload_golongan.php?username=<?= $username_url ?>&id_usulan=<?= $id_usulan ?>" method="POST" enctype="multipart/form-data">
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
              if ($is_umum) {
                  // Sumber: data_golongan_umum (seluruh baris, tanpa filter kategori)
                  $sql = mysqli_query($conn, "
                      SELECT id_golumum AS id, nama_berkas, jenis_input, keterangan, catatan
                      FROM data_golongan_umum
                      ORDER BY id_golumum ASC
                  ");
              } else {
                  // Sumber: data_golongan_tertentu, difilter berdasarkan kategori_kode
                  $sql = mysqli_query($conn, "
                      SELECT id, nama_berkas, jenis_input, keterangan
                      FROM data_golongan_tertentu
                      WHERE kategori_kode='$kategori_kode'
                      ORDER BY id ASC
                  ");
              }

              if (!$sql) {
                  echo "<tr><td colspan='3' class='text-danger text-center'>Query gagal: " . mysqli_error($conn) . "</td></tr>";
              } elseif (mysqli_num_rows($sql) > 0) {
                  while ($row = mysqli_fetch_assoc($sql)) {
                      $id_golongan = $row['id'];
                      $nama        = htmlspecialchars($row['nama_berkas']);
                      $jenis       = strtolower($row['jenis_input']);
                      $ket         = strtolower($row['keterangan']);

                      // Cek apakah sudah ada data sebelumnya untuk usulan ini
                      $cek  = mysqli_query($conn, "SELECT * FROM berkas_upload3 WHERE id_usulan='$id_usulan' AND id_golongan='$id_golongan' LIMIT 1");
                      $data = mysqli_fetch_assoc($cek);

                      $required = (empty($data) && $ket == "wajib") ? "required" : "";

                      $catatan     = trim($row['catatan'] ?? '');

                      echo "<tr><th>$nama";
                      if ($catatan !== '') {
                          echo " <i class='fas fa-info-circle text-muted' 
                                    data-toggle='tooltip' 
                                    data-placement='right' 
                                    title='" . htmlspecialchars($catatan, ENT_QUOTES) . "'
                                    style='cursor:help;'></i>";
                      }
                      echo "</th>";
                      echo "<td class='text-center'>";
                      echo ($ket == 'wajib')
                           ? "<span class='text-danger font-weight-bold'>Wajib</span>"
                           : "<span class='text-muted'>Opsional</span>";
                      echo "</td><td>";

                      if ($jenis == "upload" || $jenis == "file") {
                          if (!empty($data['file_path'])) {
                              $fileName = basename($data['file_path']);
                              echo "<div class='mb-2'>
                                      <a href='{$data['file_path']}' target='_blank' class='btn btn-info btn-sm'>
                                        <i class='fas fa-eye'></i> {$fileName}
                                      </a>
                                    </div>";
                          }
                          echo "<input type='file' name='file[$id_golongan]' accept='application/pdf' class='form-control' $required>";
                      } elseif ($jenis == "inputan") {
                          $nilai = htmlspecialchars($data['nilai_input'] ?? '');
                          echo "<input type='text' name='input[$id_golongan]' class='form-control' value='$nilai' placeholder='Masukkan $nama'>";
                      }

                      echo "</td></tr>";
                  }
              } else {
                  echo "<tr><td colspan='3' class='text-center text-muted'>Belum ada daftar berkas untuk kategori <strong>" . htmlspecialchars($kategori_label) . "</strong>.</td></tr>";
              }
              ?>
              <tr>
                <td colspan="3" class="text-center">
                  <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-save"></i> Simpan Perubahan
                  </button>
                  <a href="pengguna.php?url=pangkat_golongan&username=<?= $username_url ?>" class="btn btn-secondary btn-sm">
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
<script>
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>
</body>
</html>
<?php
// =====================================
// PEMILIHAN JENIS PENGAJUAN GOLONGAN
// =====================================
// session_start();
require_once "koneksi.php";

if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$id_user  = $_SESSION['id_user'];
$username = $_SESSION['username'];

// ------------------------------------------------------------
// GUARD: 1 pengguna hanya boleh punya 1 pengajuan aktif.
// Aktif = status 0 (Dibuat), 1 (Diajukan), 2 (Disetujui Unit).
// Pengajuan baru hanya boleh jika yang terakhir berstatus 3, 4, atau 5.
// Guard ini berjalan untuk akses halaman DAN untuk proses simpan (POST).
// ------------------------------------------------------------
$id_user_esc = mysqli_real_escape_string($conn, $id_user);
$cek_aktif   = mysqli_query($conn, "
    SELECT COUNT(*) AS c FROM usulan_golongan
    WHERE id_pengguna = '$id_user_esc' AND status IN ('0','1','2')
");
if ($cek_aktif && mysqli_fetch_assoc($cek_aktif)['c'] > 0) {
    echo "<script>
        alert('❌ Anda masih memiliki pengajuan yang sedang berjalan. Pengajuan baru hanya dapat dibuat setelah pengajuan sebelumnya ditolak atau disetujui Kepegawaian UNIMA.');
        window.location.href='pengguna.php?url=pangkat_golongan&username=" . urlencode($username) . "';
    </script>";
    exit();
}

// SIMPAN KE DATABASE SAAT DIPILIH
if (isset($_POST['simpan'])) {
    $kategori_raw    = $_POST['kategori']    ?? '';
    $sub_pilihan_raw = $_POST['sub_pilihan'] ?? '';

    if ($kategori_raw === '' || $sub_pilihan_raw === '') {
        echo "<script>alert('Harap lengkapi semua pilihan!');</script>";
    } else {
        // Format: "Fungsional Umum - Dosen" atau "Fungsional Tertentu - Dosen"
        $jenis_usulan_raw = $kategori_raw . ' - ' . $sub_pilihan_raw;
        $jenis_usulan     = mysqli_real_escape_string($conn, $jenis_usulan_raw);

        $sql    = "INSERT INTO usulan_golongan (id_pengguna, jenis_usulan, tanggal_dibuat, status)
                   VALUES ('$id_user_esc', '$jenis_usulan', NOW(), 0)";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>
                    alert('Pengajuan " . addslashes($jenis_usulan_raw) . " berhasil ditambahkan!');
                    window.location.href='pengguna.php?url=pangkat_golongan&username=" . urlencode($username) . "';
                  </script>";
            exit();
        } else {
            echo "<script>alert('Terjadi kesalahan: " . addslashes(mysqli_error($conn)) . "');</script>";
        }
    }
}

// ======================================================
// Ambil daftar sub-pilihan "Fungsional Tertentu" dari DB
// ======================================================
$kategoriTertentu = [];
$qKategoriTertentu = mysqli_query($conn, "
    SELECT kode, label
    FROM kategori_golongan_tertentu
    ORDER BY urutan ASC, id ASC
");
if ($qKategoriTertentu) {
    while ($r = mysqli_fetch_assoc($qKategoriTertentu)) {
        $kategoriTertentu[] = $r['label'];
    }
}

// ======================================================
// Ambil daftar sub-pilihan "Fungsional Umum" dari DB
// ======================================================
$kategoriUmum = [];
$qKategoriUmum = mysqli_query($conn, "
    SELECT kode, label
    FROM kategori_golongan_umum
    ORDER BY urutan ASC, id_golumum ASC
");
if ($qKategoriUmum) {
    while ($r = mysqli_fetch_assoc($qKategoriUmum)) {
        $kategoriUmum[] = $r['label'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Pengajuan Pangkat Golongan</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <style>
    .pilihan-card {
        border: 1px solid #e3e6f0;
        border-radius: 8px;
        padding: 12px 10px;
        cursor: pointer;
        transition: all 0.15s;
        text-align: center;
        background: #fff;
    }
    .pilihan-card:hover {
        border-color: #4e73df;
        background-color: #f6f8ff;
    }
    .pilihan-card.active {
        border-color: #4e73df;
        background-color: #eaeffd;
    }
    .pilihan-card h6 {
        margin-bottom: 0;
        font-size: 0.9rem;
    }
    .pilihan-card .icon {
        font-size: 1.4rem;
        margin-bottom: 6px;
    }
    #sub-pilihan-wrapper {
        display: none;
    }
  </style>
</head>
<body id="page-top">

<div class="container-fluid">
  <div class="card shadow mb-4">
    <div class="card-header py-3">
      <h6 class="m-0 font-weight-bold text-primary">
        <i class="fas fa-layer-group mr-2"></i>Pilih Jenis Pengajuan Golongan
      </h6>
    </div>

    <div class="card-body">
      <form method="post" id="formPengajuan">
        <input type="hidden" name="kategori" id="inputKategori">
        <input type="hidden" name="sub_pilihan" id="inputSubPilihan">

        <!-- STEP 1: Pilih Kategori -->
        <div id="step1">
          <p class="font-weight-bold text-gray-700 mb-3">
            <span class="badge badge-primary mr-2">1</span> Pilih Kategori Pengajuan
          </p>
          <div class="row">
            <div class="col-6 col-md-3 mb-3">
              <div class="pilihan-card" onclick="pilihKategori('Fungsional Umum', this)">
                <div class="icon text-primary"><i class="fas fa-users"></i></div>
                <h6 class="font-weight-bold">Fungsional Umum</h6>
              </div>
            </div>
            <div class="col-6 col-md-3 mb-3">
              <div class="pilihan-card" onclick="pilihKategori('Fungsional Tertentu', this)">
                <div class="icon text-success"><i class="fas fa-user-tie"></i></div>
                <h6 class="font-weight-bold">Fungsional Tertentu</h6>
              </div>
            </div>
          </div>
        </div>

        <!-- STEP 2: Pilih Sub Pilihan -->
        <div id="sub-pilihan-wrapper" class="mt-4">
          <hr>
          <p class="font-weight-bold text-gray-700 mb-3">
            <span class="badge badge-primary mr-2">2</span>
            Pilih Jenis untuk <strong id="labelKategori"></strong>
          </p>

          <!-- Sub-pilihan untuk Fungsional Umum (dari tabel kategori_golongan_umum) -->
          <div id="subPilihanUmum" class="row" style="display:none;">
            <?php if (empty($kategoriUmum)): ?>
              <div class="col-12">
                <p class="text-muted">Belum ada jenis fungsional umum yang tersedia.</p>
              </div>
            <?php else: ?>
              <?php foreach ($kategoriUmum as $label): ?>
                <div class="col-6 col-md-2 mb-3">
                  <div class="pilihan-card" onclick="pilihSub('<?= htmlspecialchars($label, ENT_QUOTES) ?>', this)">
                    <h6 class="font-weight-bold"><?= htmlspecialchars($label) ?></h6>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>

          <!-- Sub-pilihan untuk Fungsional Tertentu (dari tabel kategori_golongan_tertentu) -->
          <div id="subPilihanTertentu" class="row" style="display:none;">
            <?php if (empty($kategoriTertentu)): ?>
              <div class="col-12">
                <p class="text-muted">Belum ada jenis fungsional tertentu yang tersedia.</p>
              </div>
            <?php else: ?>
              <?php foreach ($kategoriTertentu as $label): ?>
                <div class="col-6 col-md-2 mb-3">
                  <div class="pilihan-card" onclick="pilihSub('<?= htmlspecialchars($label, ENT_QUOTES) ?>', this)">
                    <h6 class="font-weight-bold"><?= htmlspecialchars($label) ?></h6>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

        <!-- Ringkasan Pilihan -->
        <div id="ringkasan-wrapper" class="mt-3" style="display:none;">
          <hr>
          <div class="alert alert-info">
            <i class="fas fa-info-circle mr-2"></i>
            Anda memilih: <strong id="labelRingkasan"></strong>
          </div>
          <button type="submit" name="simpan" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan Pengajuan
          </button>
          <a href="pengguna.php?url=pangkat_golongan&username=<?= urlencode($username) ?>" class="btn btn-secondary">
            Kembali
          </a>
        </div>

        <!-- Tombol kembali awal -->
        <div class="mt-3">
          <a href="pengguna.php?url=pangkat_golongan&username=<?= urlencode($username) ?>" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar
          </a>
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
var kategoriDipilih = '';
var subDipilih = '';

function pilihKategori(nilai, el) {
    kategoriDipilih = nilai;
    subDipilih = '';

    document.querySelectorAll('#step1 .pilihan-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');

    document.getElementById('labelKategori').textContent = nilai;
    document.getElementById('inputKategori').value = nilai;
    document.getElementById('inputSubPilihan').value = '';

    // Reset semua kartu sub-pilihan (dari kedua daftar)
    document.querySelectorAll('#sub-pilihan-wrapper .pilihan-card').forEach(c => c.classList.remove('active'));

    // Sembunyikan ringkasan sampai sub-pilihan dipilih
    document.getElementById('ringkasan-wrapper').style.display = 'none';

    // Tampilkan wrapper langkah 2, lalu pilih daftar sub-pilihan yang sesuai
    document.getElementById('sub-pilihan-wrapper').style.display = 'block';

    if (nilai === 'Fungsional Umum') {
        document.getElementById('subPilihanUmum').style.display = 'flex';
        document.getElementById('subPilihanTertentu').style.display = 'none';
    } else {
        document.getElementById('subPilihanUmum').style.display = 'none';
        document.getElementById('subPilihanTertentu').style.display = 'flex';
    }
}

function pilihSub(nilai, el) {
    subDipilih = nilai;

    document.querySelectorAll('#sub-pilihan-wrapper .pilihan-card').forEach(c => c.classList.remove('active'));
    el.classList.add('active');

    document.getElementById('inputSubPilihan').value = nilai;
    document.getElementById('labelRingkasan').textContent = kategoriDipilih + ' - ' + nilai;
    document.getElementById('ringkasan-wrapper').style.display = 'block';
}
</script>
</body>
</html>
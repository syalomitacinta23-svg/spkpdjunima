<?php
// ============================================================
// HALAMAN ADMIN FAKULTAS - Router
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['admin_username']) || strtolower($_SESSION['role']) !== 'admin_fakultas') {
    header("Location: index2.php");
    exit();
}

if (isset($_GET['url'])) {
    $url     = $_GET['url'];
    $allowed = [
        'data_golongan2', 'data_lektor2', 'data_asistenahli2', 'informasi',
    ];

    if (in_array($url, $allowed)) {
        $file = $url . ".php";
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<div class='alert alert-danger'><i class='fas fa-exclamation-circle mr-1'></i>Halaman tidak ditemukan!</div>";
        }
    } else {
        echo "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle mr-1'></i>Halaman tidak diizinkan.</div>";
    }
} else {
    // HOME ADMIN FAKULTAS
    $fakultas = isset($_SESSION['fakultas']) ? $_SESSION['fakultas'] : '-';

    $hari_indo   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan_indo  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $tanggal_ini = $hari_indo[date('w')] . ', ' . date('j') . ' ' . $bulan_indo[(int) date('n')] . ' ' . date('Y');
    $fa_safe  = mysqli_real_escape_string($conn, $fakultas);

    // Hitung total pengguna dari fakultas ini
    $total_pengguna = 0;
    $r1 = mysqli_query($conn, "SELECT COUNT(*) as c FROM pengguna WHERE LOWER(fakultas) = LOWER('$fa_safe')");
    if ($r1) $total_pengguna = mysqli_fetch_assoc($r1)['c'];

    // Hitung total pengajuan yang masuk (status >= 1) dari pengguna fakultas
    $total_golongan = 0;
    $r2 = mysqli_query($conn, "
        SELECT COUNT(*) as c FROM usulan_golongan ug
        JOIN pengguna p ON ug.id_pengguna = p.id_user
        WHERE LOWER(p.fakultas) = LOWER('$fa_safe')
          AND ug.status >= 1
    ");
    if ($r2) $total_golongan = mysqli_fetch_assoc($r2)['c'];

    $total_lektor = 0;
    $r3 = mysqli_query($conn, "
        SELECT COUNT(*) as c FROM usulan_fungsional uf
        JOIN pengguna p ON uf.id_pengguna = p.id_user
        WHERE LOWER(p.fakultas) = LOWER('$fa_safe')
          AND uf.jenis_usulan = 'Lektor'
          AND uf.status >= 1
    ");
    if ($r3) $total_lektor = mysqli_fetch_assoc($r3)['c'];

    $total_asisten = 0;
    $r4 = mysqli_query($conn, "
        SELECT COUNT(*) as c FROM usulan_fungsional uf
        JOIN pengguna p ON uf.id_pengguna = p.id_user
        WHERE LOWER(p.fakultas) = LOWER('$fa_safe')
          AND uf.jenis_usulan = 'Asisten Ahli'
          AND uf.status >= 1
    ");
    if ($r4) $total_asisten = mysqli_fetch_assoc($r4)['c'];

    $total_masuk = $total_golongan + $total_lektor + $total_asisten;
?>

<style>
    .fakultas-hero {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: linear-gradient(120deg, #0f766e 0%, #13855c 55%, #1cc88a 100%);
        padding: 34px;
        color: #fff;
    }
    .fakultas-hero::before {
        content: "";
        position: absolute;
        top: -60px; right: -60px;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
    }
    .fakultas-hero::after {
        content: "";
        position: absolute;
        bottom: -80px; right: 90px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }
    .fakultas-hero .hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.25rem;
    }
    .fakultas-hero .hero-avatar {
        width: 68px; height: 68px;
        border-radius: 50%;
        background: rgba(255,255,255,0.18);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .fakultas-hero .hero-tag {
        display: inline-block;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        background: rgba(255,255,255,0.16);
        padding: 0.25rem 0.7rem;
        border-radius: 999px;
        margin-bottom: 0.5rem;
    }

    .stat-card-af {
        border: none;
        border-radius: 14px;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .stat-card-af:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1) !important;
    }
    .stat-icon-circle-af {
        width: 48px; height: 48px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .menu-card-af {
        border-radius: 14px;
        transition: transform .2s ease, box-shadow .2s ease;
        text-decoration: none;
        display: block;
    }
    .menu-card-af:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,0.1) !important;
    }
    .menu-card-af .menu-icon-circle-af {
        width: 58px; height: 58px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.9rem;
    }
    .menu-card-af .menu-arrow-af {
        font-size: 0.76rem;
        font-weight: 700;
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .18s ease, transform .18s ease;
    }
    .menu-card-af:hover .menu-arrow-af {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<!-- HERO -->
<div class="row mb-4">
  <div class="col-12">
    <div class="fakultas-hero shadow">
      <div class="hero-inner">
        <div class="hero-avatar">
          <i class="fas fa-university fa-2x"></i>
        </div>
        <div>
          <span class="hero-tag"><i class="fas fa-calendar-alt mr-1"></i><?= $tanggal_ini ?></span>
          <h4 class="font-weight-bold mb-1">Dashboard Admin Fakultas</h4>
          <p class="mb-0" style="opacity:.9;">
            <i class="fas fa-building mr-1"></i>Fakultas: <strong><?= htmlspecialchars(ucfirst($fakultas)) ?></strong>
          </p>
        </div>
        <div class="ml-lg-auto text-center" style="min-width:110px;">
          <div class="h3 font-weight-bold mb-0"><?= $total_masuk ?></div>
          <div class="small" style="opacity:.8;">Total Pengajuan Masuk</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- STATS -->
<div class="row mb-4">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-af shadow-sm h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Pengguna Fakultas</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pengguna ?></div>
          </div>
          <div class="col-auto">
            <div class="stat-icon-circle-af" style="background:#eaeffd;">
              <i class="fas fa-users text-primary"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-af shadow-sm h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pengajuan Pangkat Golongan</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_golongan ?></div>
          </div>
          <div class="col-auto">
            <div class="stat-icon-circle-af" style="background:#e8f5ee;">
              <i class="fas fa-layer-group text-success"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-af shadow-sm h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Pengajuan Fungsional Lektor</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_lektor ?></div>
          </div>
          <div class="col-auto">
            <div class="stat-icon-circle-af" style="background:#e6f6fb;">
              <i class="fas fa-chalkboard-teacher text-info"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-af shadow-sm h-100 py-2">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pengajuan Asisten Ahli</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_asisten ?></div>
          </div>
          <div class="col-auto">
            <div class="stat-icon-circle-af" style="background:#fdf8ea;">
              <i class="fas fa-user-tie text-warning"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- MENU CARD -->
<div class="row">
  <div class="col-12 mb-3">
    <h6 class="font-weight-bold text-gray-700">
      <i class="fas fa-th-large mr-2"></i>Menu Utama
    </h6>
  </div>
  <?php
  $menus = [
    ['url' => 'data_golongan2',    'icon' => 'fa-layer-group',        'color' => '#1cc88a', 'bg' => '#e8f5ee', 'label' => 'Data Pangkat Golongan',       'desc' => 'Kelola pengajuan kenaikan pangkat golongan'],
    ['url' => 'data_lektor2',      'icon' => 'fa-chalkboard-teacher', 'color' => '#4e73df', 'bg' => '#eaeffd', 'label' => 'Data Fungsional Lektor',       'desc' => 'Kelola berkas pengajuan jabatan fungsional Lektor'],
    ['url' => 'data_asistenahli2', 'icon' => 'fa-user-tie',           'color' => '#f6c23e', 'bg' => '#fdf8ea', 'label' => 'Data Fungsional Asisten Ahli', 'desc' => 'Kelola berkas pengajuan jabatan fungsional Asisten Ahli'],
    ['url' => 'informasi',         'icon' => 'fa-info-circle',        'color' => '#36b9cc', 'bg' => '#e8f7fa', 'label' => 'Informasi',                    'desc' => 'Lihat pengumuman dan informasi terbaru'],
  ];
  foreach ($menus as $m): ?>
  <div class="col-md-3 mb-4">
    <a href="admin_fakultas.php?url=<?= $m['url'] ?>" class="menu-card-af">
      <div class="card shadow-sm h-100 text-center p-3" style="border-top:4px solid <?= $m['color'] ?>;">
        <div class="card-body">
          <div class="menu-icon-circle-af" style="background:<?= $m['bg'] ?>;">
            <i class="fas <?= $m['icon'] ?> fa-lg" style="color:<?= $m['color'] ?>"></i>
          </div>
          <h6 class="font-weight-bold text-gray-800"><?= $m['label'] ?></h6>
          <p class="text-muted small mb-2"><?= $m['desc'] ?></p>
          <span class="menu-arrow-af" style="color:<?= $m['color'] ?>;">Buka menu <i class="fas fa-arrow-right ml-1"></i></span>
        </div>
      </div>
    </a>
  </div>
  <?php endforeach; ?>
</div>

<?php } ?>
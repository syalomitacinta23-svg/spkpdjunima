<?php
// ============================================================
// HALAMAN ADMIN PUSAT - Router
// ============================================================
if (isset($_GET['url'])) {
    $url = $_GET['url'];
    $allowed = [
        'edit_fungsional', 'edit_fungsional2', 'edit_informasi', 'edit_golongan', 'edit_golongan_tertentu',
        'data_golongan', 'data_lektor', 'data_asistenahli',
        'tabel_pengguna', 'tabel_unit',
        'kelola_kategori', 'tambahberkas_golongan_tertentu',
    ];
    if (in_array($url, $allowed)) {
        $file = $url . ".php";
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<div class='alert alert-danger'>Halaman tidak ditemukan!</div>";
        }
    } else {
        echo "<div class='alert alert-warning'>Halaman tidak diizinkan.</div>";
    }
} else {
    // HOME ADMIN PUSAT
    $total_pengguna = 0; $total_golongan = 0; $total_lektor = 0; $total_asisten = 0;
    $r1 = mysqli_query($conn, "SELECT COUNT(*) as c FROM pengguna WHERE role='user'");
    if ($r1) $total_pengguna = mysqli_fetch_assoc($r1)['c'];
    $r2 = mysqli_query($conn, "SELECT COUNT(DISTINCT id_user) as c FROM berkas_upload3 WHERE status='Diterima'");
    if ($r2) $total_golongan = mysqli_fetch_assoc($r2)['c'];
    $r3 = mysqli_query($conn, "SELECT COUNT(DISTINCT id_user) as c FROM berkas_upload WHERE status='Diterima'");
    if ($r3) $total_lektor = mysqli_fetch_assoc($r3)['c'];
    $r4 = mysqli_query($conn, "SELECT COUNT(DISTINCT id_user) as c FROM berkas_upload2 WHERE status='Diterima'");
    if ($r4) $total_asisten = mysqli_fetch_assoc($r4)['c'];

    $total_disetujui = $total_golongan + $total_lektor + $total_asisten;

    $hari_indo   = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan_indo  = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $tanggal_ini = $hari_indo[date('w')] . ', ' . date('j') . ' ' . $bulan_indo[(int) date('n')] . ' ' . date('Y');
?>

<style>
    .admin-hero {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: linear-gradient(120deg, #224abe 0%, #4e73df 60%, #6f8cf0 100%);
        padding: 34px;
        color: #fff;
    }
    .admin-hero::before {
        content: "";
        position: absolute;
        top: -60px; right: -60px;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
    }
    .admin-hero::after {
        content: "";
        position: absolute;
        bottom: -80px; right: 90px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }
    .admin-hero .hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.25rem;
    }
    .admin-hero .hero-avatar {
        width: 68px; height: 68px;
        border-radius: 50%;
        background: rgba(255,255,255,0.18);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .admin-hero .hero-tag {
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

    .stat-card-ap {
        border: none;
        border-radius: 14px;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .stat-card-ap:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1) !important;
    }
    .stat-icon-circle-ap {
        width: 48px; height: 48px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .menu-card-ap {
        border-radius: 14px;
        transition: transform .2s ease, box-shadow .2s ease;
        text-decoration: none;
        display: block;
    }
    .menu-card-ap:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,0.1) !important;
    }
    .menu-card-ap .menu-icon-circle-ap {
        width: 56px; height: 56px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.9rem;
    }
    .menu-card-ap .menu-arrow-ap {
        font-size: 0.76rem;
        font-weight: 700;
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .18s ease, transform .18s ease;
    }
    .menu-card-ap:hover .menu-arrow-ap {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<!-- HERO -->
<div class="row mb-4">
  <div class="col-12">
    <div class="admin-hero shadow">
      <div class="hero-inner">
        <div class="hero-avatar">
          <i class="fas fa-user-shield fa-2x"></i>
        </div>
        <div>
          <span class="hero-tag"><i class="fas fa-calendar-alt mr-1"></i><?= $tanggal_ini ?></span>
          <h4 class="font-weight-bold mb-1">Dashboard Admin Pusat</h4>
          <p class="mb-0" style="opacity:.85;">Sistem Informasi Pengajuan Kenaikan Pangkat Dan Jabatan</p>
          <p class="mb-0 small" style="opacity:.7;"><i class="fas fa-university mr-1"></i>Universitas Negeri Manado</p>
        </div>
        <div class="ml-lg-auto text-center" style="min-width:120px;">
          <div class="h3 font-weight-bold mb-0"><?= $total_disetujui ?></div>
          <div class="small" style="opacity:.8;">Total Disetujui</div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- STATS -->
<div class="row mb-4">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-ap shadow-sm h-100 py-2">
      <div class="card-body"><div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pengguna</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_pengguna ?></div>
        </div>
        <div class="col-auto">
          <div class="stat-icon-circle-ap" style="background:#eaeffd;">
            <i class="fas fa-users text-primary"></i>
          </div>
        </div>
      </div></div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-ap shadow-sm h-100 py-2">
      <div class="card-body"><div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pangkat Golongan Disetujui</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_golongan ?></div>
        </div>
        <div class="col-auto">
          <div class="stat-icon-circle-ap" style="background:#e8f5ee;">
            <i class="fas fa-layer-group text-success"></i>
          </div>
        </div>
      </div></div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-ap shadow-sm h-100 py-2">
      <div class="card-body"><div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Fungsional Lektor Disetujui</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_lektor ?></div>
        </div>
        <div class="col-auto">
          <div class="stat-icon-circle-ap" style="background:#e6f6fb;">
            <i class="fas fa-chalkboard-teacher text-info"></i>
          </div>
        </div>
      </div></div>
    </div>
  </div>
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card stat-card-ap shadow-sm h-100 py-2">
      <div class="card-body"><div class="row no-gutters align-items-center">
        <div class="col mr-2">
          <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Asisten Ahli Disetujui</div>
          <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_asisten ?></div>
        </div>
        <div class="col-auto">
          <div class="stat-icon-circle-ap" style="background:#fdf8ea;">
            <i class="fas fa-user-tie text-warning"></i>
          </div>
        </div>
      </div></div>
    </div>
  </div>
</div>

<!-- MENU CARD -->
<div class="row">
  <div class="col-12 mb-3"><h6 class="font-weight-bold text-gray-700"><i class="fas fa-th-large mr-2"></i>Menu Cepat</h6></div>
  <?php
  $menus = [
    ['url'=>'data_golongan',   'icon'=>'fa-layer-group',        'color'=>'#1cc88a','bg'=>'#e8f5ee','label'=>'Data Pangkat Golongan',      'desc'=>'Lihat dan kelola data pengajuan kenaikan pangkat golongan'],
    ['url'=>'data_lektor',     'icon'=>'fa-chalkboard-teacher', 'color'=>'#4e73df','bg'=>'#eaeffd','label'=>'Data Fungsional Lektor',      'desc'=>'Lihat dan kelola data fungsional lektor yang disetujui fakultas'],
    ['url'=>'data_asistenahli','icon'=>'fa-user-tie',           'color'=>'#f6c23e','bg'=>'#fdf8ea','label'=>'Data Fungsional Asisten Ahli','desc'=>'Lihat dan kelola data asisten ahli yang disetujui fakultas'],
    ['url'=>'tabel_pengguna',  'icon'=>'fa-users',              'color'=>'#36b9cc','bg'=>'#e8f7fa','label'=>'Kelola Pengguna',             'desc'=>'Manajemen data akun pengguna sistem'],
    ['url'=>'tabel_unit',      'icon'=>'fa-building',           'color'=>'#858796','bg'=>'#f0f0f3','label'=>'Unit Kerja',                  'desc'=>'Kelola data unit kerja fakultas'],
    ['url'=>'edit_golongan_tertentu', 'icon'=>'fa-file-alt',    'color'=>'#e74a3b','bg'=>'#fbeceb','label'=>'Berkas Golongan Tertentu',    'desc'=>'Kelola daftar berkas untuk kategori fungsional tertentu'],
    ['url'=>'kelola_kategori', 'icon'=>'fa-tags',               'color'=>'#20c997','bg'=>'#e6f9f3','label'=>'Kelola Kategori',             'desc'=>'Tambah, ubah, atau hapus kategori golongan tertentu'],
  ];
  foreach ($menus as $m): ?>
  <div class="col-md-4 mb-4">
    <a href="admin.php?url=<?= $m['url'] ?>" class="menu-card-ap">
      <div class="card shadow-sm h-100 text-center p-3" style="border-top:4px solid <?= $m['color'] ?>;">
        <div class="card-body">
          <div class="menu-icon-circle-ap" style="background:<?= $m['bg'] ?>;">
            <i class="fas <?= $m['icon'] ?> fa-lg" style="color:<?= $m['color'] ?>"></i>
          </div>
          <h6 class="font-weight-bold text-gray-800"><?= $m['label'] ?></h6>
          <p class="text-muted small mb-2"><?= $m['desc'] ?></p>
          <span class="menu-arrow-ap" style="color:<?= $m['color'] ?>;">Buka menu <i class="fas fa-arrow-right ml-1"></i></span>
        </div>
      </div>
    </a>
  </div>
  <?php endforeach; ?>
</div>
<?php } ?>
<?php
// ============================================================
// HALAMAN UTAMA PENGGUNA (HOME CONTENT) - Router
// ============================================================
if (session_status() === PHP_SESSION_NONE) { session_start(); }

if (!isset($_SESSION['id_user'])) {
    // Fallback: coba ambil id_user dari username di session
    if (isset($_SESSION['username'])) {
        require_once 'koneksi.php';
        $u   = mysqli_real_escape_string($conn, $_SESSION['username']);
        $cek = mysqli_query($conn, "SELECT id_user FROM pengguna WHERE username='$u' LIMIT 1");
        if ($cek && mysqli_num_rows($cek) > 0) {
            $_SESSION['id_user'] = mysqli_fetch_assoc($cek)['id_user'];
        } else {
            header("Location: index.php");
            exit();
        }
    } else {
        header("Location: index.php");
        exit();
    }
}

if (isset($_GET['url'])) {
    $url     = $_GET['url'];
    $allowed = [
        'pangkat_fungsional', 'pangkat_golongan',
        'berkas_lektor', 'berkas_asistenahli',
        'jenis_pengajuan', 'jenis_pengajuan_golongan',
        'ubahberkas', 'ubahberkas_golongan',
        'detail_berkas', 'detailberkas_golongan',
        'hapus_usulan', 'hapus_usulan_golongan',
        'informasi',
        'tambahberkas_lektor', 'tambahberkas_asistenahli', 'tambahberkas_golongan',
        'editberkas_lektor', 'editberkas_asistenahli', 'editberkas_golongan',
    ];

    if (in_array($url, $allowed)) {
        $file = $url . ".php";
        if (file_exists($file)) {
            include $file;
        } else {
            echo "<div class='alert alert-danger'><i class='fas fa-exclamation-circle'></i> Halaman <strong>" . htmlspecialchars($url) . "</strong> tidak ditemukan!</div>";
        }
    } else {
        echo "<div class='alert alert-warning'><i class='fas fa-exclamation-triangle'></i> Halaman tidak diizinkan.</div>";
    }
} else {
    // HOME DASHBOARD PENGGUNA
    require_once 'koneksi.php';
    $username_display = isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username']) : 'Pengguna';
    $username_enc     = urlencode($_SESSION['username'] ?? '');
    $id_user          = intval($_SESSION['id_user']);

    $total_fungsional  = 0;
    $total_golongan    = 0;
    $proses_fungsional = 0;
    $proses_golongan   = 0;

    if ($id_user > 0) {
        $r1 = mysqli_query($conn, "SELECT COUNT(*) as c FROM usulan_fungsional WHERE id_pengguna='$id_user'");
        if ($r1) $total_fungsional = mysqli_fetch_assoc($r1)['c'];

        $r2 = mysqli_query($conn, "SELECT COUNT(*) as c FROM usulan_golongan WHERE id_pengguna='$id_user'");
        if ($r2) $total_golongan = mysqli_fetch_assoc($r2)['c'];

        $r3 = mysqli_query($conn, "SELECT COUNT(*) as c FROM usulan_fungsional WHERE id_pengguna='$id_user' AND status IN ('1','2')");
        if ($r3) $proses_fungsional = mysqli_fetch_assoc($r3)['c'];

        $r4 = mysqli_query($conn, "SELECT COUNT(*) as c FROM usulan_golongan WHERE id_pengguna='$id_user' AND status IN ('1','2')");
        if ($r4) $proses_golongan = mysqli_fetch_assoc($r4)['c'];
    }

    $total_semua  = $total_fungsional + $total_golongan;
    $hari_indo  = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
    $bulan_indo = ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'];
    $tanggal_ini = $hari_indo[date('w')] . ', ' . date('j') . ' ' . $bulan_indo[(int) date('n')] . ' ' . date('Y');
    $sapaan       = "Selamat Datang";
?>

<style>
    .home-hero {
        position: relative;
        border-radius: 16px;
        overflow: hidden;
        background: linear-gradient(120deg, #1e3a8a 0%, #2563eb 55%, #3b82f6 100%);
        padding: 34px 34px;
        color: #fff;
    }
    .home-hero::before {
        content: "";
        position: absolute;
        top: -60px; right: -60px;
        width: 220px; height: 220px;
        border-radius: 50%;
        background: rgba(255,255,255,0.08);
    }
    .home-hero::after {
        content: "";
        position: absolute;
        bottom: -80px; right: 90px;
        width: 160px; height: 160px;
        border-radius: 50%;
        background: rgba(255,255,255,0.06);
    }
    .home-hero .hero-inner {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.25rem;
    }
    .home-hero .hero-avatar {
        width: 72px; height: 72px;
        border-radius: 50%;
        background: rgba(255,255,255,0.18);
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }
    .home-hero .hero-tag {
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

    .stat-card {
        border: none;
        border-radius: 14px;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.1) !important;
    }
    .stat-icon-circle {
        width: 48px; height: 48px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        flex-shrink: 0;
    }

    .menu-card {
        border-radius: 14px;
        transition: transform .2s ease, box-shadow .2s ease;
        text-decoration: none;
    }
    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0,0,0,0.1) !important;
    }
    .menu-card .menu-icon-circle {
        width: 62px; height: 62px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 0.9rem;
    }
    .menu-card .menu-arrow {
        font-size: 0.78rem;
        font-weight: 700;
        opacity: 0;
        transform: translateY(4px);
        transition: opacity .18s ease, transform .18s ease;
    }
    .menu-card:hover .menu-arrow {
        opacity: 1;
        transform: translateY(0);
    }

    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.2rem;
        font-size: 0.83rem;
        color: #475569;
    }
    .status-dot {
        width: 10px; height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .panduan-step {
        position: relative;
        padding-left: 2.6rem;
        padding-bottom: 1.4rem;
    }
    .panduan-step:not(:last-child)::before {
        content: "";
        position: absolute;
        left: 15px; top: 34px; bottom: 0;
        width: 2px;
        background: #e2e8f0;
    }
    .panduan-step .step-num {
        position: absolute;
        left: 0; top: 0;
        width: 32px; height: 32px;
        border-radius: 50%;
        color: #fff;
        display: flex; align-items: center; justify-content: center;
        font-weight: 700; font-size: 0.85rem;
    }
</style>

<!-- ===== HERO WELCOME CARD ===== -->
<div class="row mb-4">
    <div class="col-12">
        <div class="home-hero shadow">
            <div class="hero-inner">
                <div class="hero-avatar">
                    <i class="fas fa-user-graduate fa-2x"></i>
                </div>
                <div>
                    <span class="hero-tag"><i class="fas fa-calendar-alt mr-1"></i><?= $tanggal_ini ?></span>
                    <h4 class="font-weight-bold mb-1"><?= $sapaan ?>, <?= $username_display ?>!</h4>
                    <p class="mb-0" style="opacity:.85;">Sistem Informasi Pengajuan Kenaikan Pangkat dan Jabatan</p>
                    <p class="mb-0 small" style="opacity:.7;"><i class="fas fa-university mr-1"></i>Universitas Negeri Manado</p>
                </div>
                <div class="ml-lg-auto text-center" style="min-width:110px;">
                    <div class="h3 font-weight-bold mb-0"><?= $total_semua ?></div>
                    <div class="small" style="opacity:.75;">Total Pengajuan</div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== STATISTIK ===== -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Total Pengajuan Fungsional</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_fungsional ?></div>
                    </div>
                    <div class="col-auto">
                        <div class="stat-icon-circle" style="background:#eaeffd;">
                            <i class="fas fa-file-alt text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pengajuan Golongan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $total_golongan ?></div>
                    </div>
                    <div class="col-auto">
                        <div class="stat-icon-circle" style="background:#e8f5ee;">
                            <i class="fas fa-layer-group text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Fungsional Dalam Proses</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $proses_fungsional ?></div>
                    </div>
                    <div class="col-auto">
                        <div class="stat-icon-circle" style="background:#e6f6fb;">
                            <i class="fas fa-hourglass-half text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card stat-card shadow-sm h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Golongan Dalam Proses</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $proses_golongan ?></div>
                    </div>
                    <div class="col-auto">
                        <div class="stat-icon-circle" style="background:#fdf8ea;">
                            <i class="fas fa-hourglass-half text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ===== MENU UTAMA ===== -->
<div class="row mb-4">
    <div class="col-12">
        <h6 class="font-weight-bold text-gray-700 mb-3"><i class="fas fa-th-large mr-2"></i>Menu Utama</h6>
    </div>
    <div class="col-md-4 mb-4">
        <a href="pengguna.php?url=pangkat_golongan&username=<?= $username_enc ?>" class="menu-card d-block">
            <div class="card shadow-sm h-100 text-center p-3" style="border-top:4px solid #1cc88a;">
                <div class="card-body">
                    <div class="menu-icon-circle" style="background:#e8f5ee;">
                        <i class="fas fa-layer-group fa-lg text-success"></i>
                    </div>
                    <h6 class="font-weight-bold text-gray-800">Pangkat / Golongan</h6>
                    <p class="text-muted small mb-2">Kelola pengajuan kenaikan pangkat golongan</p>
                    <span class="menu-arrow text-success">Buka menu <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-4">
        <a href="pengguna.php?url=pangkat_fungsional&username=<?= $username_enc ?>" class="menu-card d-block">
            <div class="card shadow-sm h-100 text-center p-3" style="border-top:4px solid #4e73df;">
                <div class="card-body">
                    <div class="menu-icon-circle" style="background:#eaeffd;">
                        <i class="fas fa-chalkboard-teacher fa-lg text-primary"></i>
                    </div>
                    <h6 class="font-weight-bold text-gray-800">Pangkat Fungsional</h6>
                    <p class="text-muted small mb-2">Kelola pengajuan kenaikan jabatan fungsional</p>
                    <span class="menu-arrow text-primary">Buka menu <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </div>
        </a>
    </div>
    <div class="col-md-4 mb-4">
        <a href="pengguna.php?url=informasi&username=<?= $username_enc ?>" class="menu-card d-block">
            <div class="card shadow-sm h-100 text-center p-3" style="border-top:4px solid #f6c23e;">
                <div class="card-body">
                    <div class="menu-icon-circle" style="background:#fdf8ea;">
                        <i class="fas fa-info-circle fa-lg text-warning"></i>
                    </div>
                    <h6 class="font-weight-bold text-gray-800">Informasi</h6>
                    <p class="text-muted small mb-2">Lihat pengumuman dan informasi terbaru</p>
                    <span class="menu-arrow text-warning">Buka menu <i class="fas fa-arrow-right ml-1"></i></span>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- ===== PANDUAN ===== -->
<div class="row">
    <div class="col-lg-8 mb-4">
        <div class="card shadow" style="border-radius:12px;">
            <div class="card-header py-3 d-flex align-items-center" style="background:#fff;border-bottom:1px solid #e3e6f0;">
                <i class="fas fa-list-ol text-primary mr-2"></i>
                <h6 class="m-0 font-weight-bold text-primary">Panduan Pengajuan Berkas</h6>
            </div>
            <div class="card-body">
                <?php foreach ([
                    ['1','#4e73df','Pilih Jenis Pengajuan','Pilih menu Pangkat/Golongan atau Jabatan Fungsional sesuai kebutuhan.'],
                    ['2','#4e73df','Tambah Pengajuan Baru','Klik tombol "Tambah Pengajuan Baru" dan pilih jenis usulan Anda.'],
                    ['3','#4e73df','Upload Berkas','Klik "Tambah Berkas" dan lengkapi semua berkas yang diperlukan.'],
                    ['4','#1cc88a','Ajukan ke Admin Fakultas','Setelah berkas lengkap, klik tombol "Ajukan" untuk mengirim ke Admin Fakultas.'],
                ] as $p): ?>
                <div class="panduan-step">
                    <div class="step-num" style="background:<?= $p[1] ?>;"><?= $p[0] ?></div>
                    <div><strong><?= $p[2] ?></strong><br><span class="text-muted small"><?= $p[3] ?></span></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4 mb-4">
        <div class="card shadow" style="border-radius:12px;">
            <div class="card-header py-3 d-flex align-items-center" style="background:#fff;border-bottom:1px solid #e3e6f0;">
                <i class="fas fa-info-circle text-info mr-2"></i>
                <h6 class="m-0 font-weight-bold text-info">Keterangan Status</h6>
            </div>
            <div class="card-body">
                <?php foreach ([
                    ['#f6c23e','Usulan Dibuat'],
                    ['#4e73df','Usulan Diajukan'],
                    ['#36b9cc','Disetujui Unit Kerja'],
                    ['#1cc88a','Disetujui Kepegawaian UNIMA'],
                    ['#e74a3b','Ditolak'],
                ] as $s): ?>
                <div class="status-pill">
                    <span class="status-dot" style="background:<?= $s[0] ?>;"></span> <?= $s[1] ?>
                </div><br>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php } ?>
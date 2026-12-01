<?php
// =====================================================
// Sidebar untuk Admin / Superadmin dengan Session Unik
// =====================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ambil username dan role dari session
$username = isset($_SESSION['username']) ? urlencode($_SESSION['username']) : '';
$role = isset($_SESSION['role']) ? $_SESSION['role'] : 'admin';

// Tentukan halaman utama berdasarkan role
$homePage = ($role === 'superadmin') ? 'admin.php' : 'admin.php';

// Menu aktif: bisa di-override dari halaman lain lewat $activeMenu
// (contoh: di edit_pengguna.php set $activeMenu = 'tabel_pengguna';)
$current_url = isset($activeMenu) ? $activeMenu : (isset($_GET['url']) ? $_GET['url'] : null);
?>

<style>
    #accordionSidebar {
        background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 55%, #2563eb 100%) !important;
    }

    #accordionSidebar .sidebar-brand {
        padding: 1.5rem 1rem 1rem;
        height: auto;
        display: flex;
        align-items: center;
        justify-content: flex-start !important;
        gap: 0.7rem;
    }

    #accordionSidebar .sidebar-brand-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.15);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    #accordionSidebar .sidebar-brand-icon i {
        color: #fff;
        font-size: 1.15rem;
    }

    #accordionSidebar .sidebar-brand-text {
        font-weight: 800;
        font-size: 0.95rem;
        line-height: 1.25;
        margin-left: 0 !important;
    }

    .sidebar-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        background: rgba(255, 255, 255, 0.1);
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.68rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        padding: 0.4rem 0.85rem;
        border-radius: 0.55rem;
        margin: 0 0.75rem 0.75rem;
    }

    #accordionSidebar .nav-item {
        position: relative;
        margin: 0.12rem 0.6rem;
    }

    #accordionSidebar .nav-item .nav-link {
        border-radius: 0.5rem;
        padding: 0.65rem 0.9rem;
        color: rgba(255, 255, 255, 0.75);
        font-size: 0.88rem;
        transition: background 0.18s ease, color 0.18s ease, transform 0.15s ease;
    }

    #accordionSidebar .nav-item .nav-link i {
        margin-right: 0.6rem;
        width: 1.1rem;
        text-align: center;
        opacity: 0.85;
        transition: transform 0.18s ease;
    }

    #accordionSidebar .nav-item .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        color: #fff;
        transform: translateX(3px);
    }

    #accordionSidebar .nav-item .nav-link:hover i {
        transform: scale(1.1);
    }

    #accordionSidebar .nav-item.active .nav-link {
        background: rgba(255, 255, 255, 0.16);
        color: #fff;
        font-weight: 700;
        box-shadow: inset 3px 0 0 #ffc107;
    }

    #accordionSidebar .nav-item.active .nav-link i {
        opacity: 1;
        color: #ffc107;
    }

    #accordionSidebar .sidebar-heading {
        color: rgba(255, 255, 255, 0.45);
        font-weight: 700;
        letter-spacing: 0.07em;
        font-size: 0.68rem;
        padding: 0.9rem 1.15rem 0.3rem;
    }

    #accordionSidebar .sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        margin: 0.4rem 1rem;
    }

    #accordionSidebar .nav-item .nav-link[href*="logout"] {
        color: rgba(255, 210, 210, 0.85);
    }

    #accordionSidebar .nav-item .nav-link[href*="logout"]:hover {
        background: rgba(220, 53, 69, 0.25);
        color: #fff;
    }

    #sidebarToggle {
        background: rgba(255, 255, 255, 0.12);
        transition: background 0.18s ease;
    }

    #sidebarToggle:hover {
        background: rgba(255, 255, 255, 0.22);
    }
</style>

<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand" href="<?php echo $homePage . '?username=' . $username; ?>">
        <div class="sidebar-brand-icon">
            <i class="fas fa-shield-alt"></i>
        </div>
        <div class="sidebar-brand-text">Admin<br>Pusat</div>
    </a>

    <div class="sidebar-role-badge">
        <i class="fas fa-user-shield"></i> <?= htmlspecialchars($role) ?>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?= $current_url === null ? 'active' : '' ?>">
        <a class="nav-link" href="<?php echo $homePage . '?username=' . $username; ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">Data Pengajuan Kenaikan Pangkat Dan Jabatan</div>

    <li class="nav-item <?= $current_url === 'data_golongan' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=data_golongan&username=<?php echo $username; ?>">
            <i class="fas fa-folder-open"></i>
            <span>Data Pangkat/Golongan</span>
        </a>
    </li>

    <li class="nav-item <?= $current_url === 'data_lektor' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=data_lektor&username=<?php echo $username; ?>">
            <i class="fas fa-folder-open"></i>
            <span>Data Fungsional Lektor</span>
        </a>
    </li>

    <li class="nav-item <?= $current_url === 'data_asistenahli' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=data_asistenahli&username=<?php echo $username; ?>">
            <i class="fas fa-folder-open"></i>
            <span>Data Fungsional Asisten Ahli</span>
        </a>
    </li>

    <hr class="sidebar-divider">
    <div class="sidebar-heading">Edit</div>

    <li class="nav-item <?= $current_url === 'edit_golongan' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=edit_golongan&username=<?php echo $username; ?>">
            <i class="fas fa-folder"></i>
            <span>Berkas Golongan Fungsional Umum</span>
        </a>
    </li>

    <li class="nav-item <?= $current_url === 'edit_golongan_tertentu' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=edit_golongan_tertentu&username=<?php echo $username; ?>">
            <i class="fas fa-folder"></i>
            <span>Berkas Golongan Fungsional Tertentu</span>
        </a>
    </li>

    <li class="nav-item <?= $current_url === 'edit_fungsional' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=edit_fungsional&username=<?php echo $username; ?>">
            <i class="fas fa-folder"></i>
            <span>Berkas Fungsional Lektor</span>
        </a>
    </li>

    <li class="nav-item <?= $current_url === 'edit_fungsional2' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=edit_fungsional2&username=<?php echo $username; ?>">
            <i class="fas fa-folder"></i>
            <span>Berkas Fungsional Asisten Ahli</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="sidebar-heading">Informasi</div>

    <li class="nav-item <?= $current_url === 'edit_informasi' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=edit_informasi&username=<?php echo $username; ?>">
            <i class="fas fa-info-circle"></i>
            <span>Tambah Informasi</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="sidebar-heading">Master Data</div>

    <li class="nav-item <?= $current_url === 'tabel_unit' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=tabel_unit&username=<?php echo $username; ?>">
            <i class="fas fa-folder"></i>
            <span>Unit Kerja</span>
        </a>
    </li>

    <li class="nav-item <?= $current_url === 'tabel_pengguna' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=tabel_pengguna&username=<?php echo $username; ?>">
            <i class="fas fa-folder"></i>
            <span>Pengguna</span>
        </a>
    </li>

    <li class="nav-item <?= $current_url === 'kelola_kategori' ? 'active' : '' ?>">
        <a class="nav-link" href="<?= $homePage ?>?url=kelola_kategori&username=<?php echo $username; ?>">
            <i class="fas fa-tags"></i>
            <span>Kelola Kategori Tertentu</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="logout.php">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
<!-- End of Sidebar -->
<?php $current_url = isset($_GET['url']) ? $_GET['url'] : null; ?>

<style>
    #accordionSidebar {
        background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 60%, #2563eb 100%) !important;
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
        margin: 0.15rem 0.6rem;
    }

    #accordionSidebar .nav-item .nav-link {
        border-radius: 0.5rem;
        padding: 0.7rem 0.9rem;
        color: rgba(255, 255, 255, 0.75);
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
        letter-spacing: 0.08em;
        padding: 1rem 1.15rem 0.35rem;
    }

    #accordionSidebar .sidebar-divider {
        border-top: 1px solid rgba(255, 255, 255, 0.12);
        margin: 0.5rem 1rem;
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
    <a class="sidebar-brand" href="admin.php">
        <div class="sidebar-brand-icon">
            <i class="fas fa-university"></i>
        </div>
        <div class="sidebar-brand-text">Admin<br>Fakultas</div>
    </a>

    <div class="sidebar-role-badge">
        <i class="fas fa-user-shield"></i>
        <?= isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : 'Admin' ?>
    </div>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item <?= $current_url === null ? 'active' : '' ?>">
        <a class="nav-link" href="<?php echo ($_SESSION['role'] === 'superadmin') ? 'admin.php' : 'admin_fakultas.php'; ?>">
            <i class="fas fa-home"></i>
            <span>Home</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Data Pengajuan Kenaikan Pangkat Dan Jabatan
    </div>

    <li class="nav-item <?= $current_url === 'data_golongan2' ? 'active' : '' ?>">
        <a class="nav-link" href="?url=data_golongan2">
            <i class="fas fa-folder"></i>
            <span>Data Pangkat/Golongan</span></a>
    </li>

    <li class="nav-item <?= $current_url === 'data_lektor2' ? 'active' : '' ?>">
        <a class="nav-link" href="?url=data_lektor2">
            <i class="fas fa-folder"></i>
            <span>Data Fungsional Lektor</span></a>
    </li>

    <li class="nav-item <?= $current_url === 'data_asistenahli2' ? 'active' : '' ?>">
        <a class="nav-link" href="?url=data_asistenahli2">
            <i class="fas fa-folder"></i>
            <span>Data Fungsional Asisten Ahli</span></a>
    </li>


    <hr class="sidebar-divider d-none d-md-block">

    <div class="sidebar-heading">Informasi</div>

    <li class="nav-item <?= $current_url === 'informasi' ? 'active' : '' ?>">
        <a class="nav-link" href="?url=informasi">
            <i class="fas fa-info-circle"></i>
            <span>Informasi</span></a>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item">
        <a class="nav-link" href="logout.php">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span></a>
    </li>

    <!-- Sidebar Toggler -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar -->
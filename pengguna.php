<?php
// ============================================================
// HALAMAN PENGGUNA
// ============================================================
ob_start();
session_start();
require 'koneksi.php';

// Jika username dikirim via GET dan belum ada di session, set session
if (isset($_GET['username']) && !isset($_SESSION['username'])) {
    $_SESSION['username'] = $_GET['username'];
}

// Cek login - harus ada session id_user dan username
if (!isset($_SESSION['id_user']) || !isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Halaman Pengguna - UNIMA</title>
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <style>
    #accordionSidebar {
        background: linear-gradient(180deg, #1e3a8a 0%, #1e40af 60%, #2563eb 100%) !important;
    }

    #accordionSidebar .sidebar-brand {
        padding: 1.5rem 1rem 1rem;
        height: auto;
    }

    #accordionSidebar .sidebar-brand-icon i {
        font-size: 1.5rem;
    }

    #accordionSidebar .sidebar-brand-text {
        font-weight: 800;
        letter-spacing: 0.05em;
    }

    .sidebar-user {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.9rem 1.15rem;
        margin: 0 0.75rem 0.5rem;
        background: rgba(255, 255, 255, 0.08);
        border-radius: 0.6rem;
        cursor: pointer;
        transition: background 0.18s ease, transform 0.15s ease;
    }

    .sidebar-user:hover {
        background: rgba(255, 255, 255, 0.16);
        transform: translateY(-1px);
    }

    .sidebar-user .avatar-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .sidebar-user .avatar-circle i {
        color: #fff;
        font-size: 0.95rem;
    }

    .sidebar-user .user-meta {
        overflow: hidden;
    }

    .sidebar-user .user-name {
        color: #fff;
        font-weight: 700;
        font-size: 0.85rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .sidebar-user .user-role {
        color: rgba(255, 255, 255, 0.6);
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    /* Modal profil */
    #modalProfil .modal-content {
        border: none;
        border-radius: 0.85rem;
        overflow: hidden;
    }

    #modalProfil .modal-header {
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        color: #fff;
        border: none;
        padding: 1.5rem;
    }

    #modalProfil .profil-avatar {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        font-weight: 700;
        margin-right: 0.9rem;
        flex-shrink: 0;
    }

    #modalProfil .modal-header .close {
        color: #fff;
        opacity: 0.8;
        text-shadow: none;
    }

    #modalProfil .profil-row {
        display: flex;
        justify-content: space-between;
        padding: 0.7rem 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
        gap: 1rem;
    }

    #modalProfil .profil-row:last-child {
        border-bottom: none;
    }

    #modalProfil .profil-label {
        color: #64748b;
        text-transform: capitalize;
        white-space: nowrap;
    }

    #modalProfil .profil-value {
        color: #1e293b;
        font-weight: 600;
        text-align: right;
        word-break: break-word;
    }

    #modalProfil .profil-loading,
    #modalProfil .profil-error {
        padding: 2rem 0;
        text-align: center;
        color: #64748b;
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

    .topbar {
        border-radius: 0 0 0.75rem 0.75rem;
        border-bottom: 3px solid #1e3a8a;
        padding: 0.85rem 1.5rem;
    }

    .topbar-brand {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .topbar-brand .topbar-icon {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a, #2563eb);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .topbar-brand .topbar-icon i {
        color: #fff;
        font-size: 1.05rem;
    }

    .topbar-brand .topbar-text .title {
        font-weight: 800;
        color: #1e293b;
        font-size: 1rem;
        line-height: 1.2;
    }

    .topbar-brand .topbar-text .subtitle {
        font-size: 0.72rem;
        color: #94a3b8;
        letter-spacing: 0.03em;
        text-transform: uppercase;
    }

    .topbar-user {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.4rem 0.9rem 0.4rem 0.4rem;
        border-radius: 999px;
        background: #f1f5f9;
        transition: background 0.18s ease;
    }

    .topbar-user:hover {
        background: #e2e8f0;
    }

    .topbar-user .topbar-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .topbar-user .topbar-user-meta {
        line-height: 1.2;
    }

    .topbar-user .topbar-user-meta .greet {
        font-size: 0.68rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .topbar-user .topbar-user-meta .name {
        font-weight: 700;
        color: #1e293b;
        font-size: 0.88rem;
    }
  </style>
</head>
<body id="page-top">

<div id="wrapper">

  <!-- SIDEBAR -->
  <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center"
       href="pengguna.php?username=<?= urlencode($_SESSION['username']) ?>">
      <div class="sidebar-brand-icon">
        <i class="fas fa-graduation-cap"></i>
      </div>
      <div class="sidebar-brand-text mx-3">UNIMA</div>
    </a>

    <div class="sidebar-user" data-toggle="modal" data-target="#modalProfil" title="Lihat profil saya">
      <div class="avatar-circle">
        <i class="fas fa-user"></i>
      </div>
      <div class="user-meta">
        <div class="user-name"><?= htmlspecialchars($_SESSION['username']) ?></div>
        <div class="user-role">Pengguna</div>
      </div>
    </div>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= !isset($_GET['url']) ? 'active' : '' ?>">
      <a class="nav-link" href="pengguna.php?username=<?= urlencode($_SESSION['username']) ?>">
        <i class="fas fa-home"></i>
        <span>Home</span>
      </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Pengajuan Kenaikan Pangkat Dan Jabatan</div>

    <li class="nav-item <?= (isset($_GET['url']) && $_GET['url'] === 'pangkat_golongan') ? 'active' : '' ?>">
      <a class="nav-link" href="pengguna.php?url=pangkat_golongan&username=<?= urlencode($_SESSION['username']) ?>">
        <i class="fas fa-layer-group"></i>
        <span>Pangkat / Golongan</span>
      </a>
    </li>

    <li class="nav-item <?= (isset($_GET['url']) && $_GET['url'] === 'pangkat_fungsional') ? 'active' : '' ?>">
      <a class="nav-link" href="pengguna.php?url=pangkat_fungsional&username=<?= urlencode($_SESSION['username']) ?>">
        <i class="fas fa-chalkboard-teacher"></i>
        <span>Jabatan Fungsional</span>
      </a>
    </li>

    <hr class="sidebar-divider">

    <li class="nav-item <?= (isset($_GET['url']) && $_GET['url'] === 'informasi') ? 'active' : '' ?>">
      <a class="nav-link" href="pengguna.php?url=informasi&username=<?= urlencode($_SESSION['username']) ?>">
        <i class="fas fa-info-circle"></i>
        <span>Informasi</span>
      </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <li class="nav-item">
      <a class="nav-link" href="logout.php">
        <i class="fas fa-sign-out-alt"></i>
        <span>Logout</span>
      </a>
    </li>

    <div class="text-center d-none d-md-inline">
      <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
  </ul>
  <!-- END SIDEBAR -->

  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

      <!-- TOPBAR -->
      <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
          <i class="fa fa-bars"></i>
        </button>

        <div class="topbar-brand">
          <div class="topbar-icon">
            <i class="fas fa-university"></i>
          </div>
          <div class="topbar-text">
            <div class="title">Universitas Negeri Manado</div>
            <div class="subtitle">Sistem Kenaikan Pangkat Dan Jabatan</div>
          </div>
        </div>
      </nav>
      <!-- END TOPBAR -->

      <div class="container-fluid">
        <?php include 'halaman_pengguna.php'; ?>
      </div>
    </div>

    <footer class="sticky-footer bg-white">
      <div class="container my-auto">
        <div class="copyright text-center my-auto">
          <span>Copyright &copy; UNIMA <?= date("Y") ?></span>
        </div>
      </div>
    </footer>
  </div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
  <i class="fas fa-angle-up"></i>
</a>

<!-- MODAL PROFIL PENGGUNA -->
<div class="modal fade" id="modalProfil" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
      <div class="modal-header d-flex align-items-center">
        <div class="profil-avatar" id="profilAvatarInitial">
          <?= strtoupper(substr($_SESSION['username'], 0, 1)) ?>
        </div>
        <div>
          <h5 class="modal-title mb-0" id="profilNamaTitle"><?= htmlspecialchars($_SESSION['username']) ?></h5>
          <small style="opacity:.85;">Profil Pengguna</small>
        </div>
        <button type="button" class="close ml-auto" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="profilBody">
        <div class="profil-loading">
          <i class="fas fa-spinner fa-spin mr-2"></i> Memuat data profil...
        </div>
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
$('#modalProfil').on('show.bs.modal', function () {
    var $body = $('#profilBody');
    $body.html('<div class="profil-loading"><i class="fas fa-spinner fa-spin mr-2"></i> Memuat data profil...</div>');

    $.getJSON('get_profil.php', function (res) {
        if (res.error) {
            $body.html('<div class="profil-error"><i class="fas fa-exclamation-circle mr-1"></i> ' + res.error + '</div>');
            return;
        }

        var data = res.data;
        var html = '';

        $.each(data, function (key, value) {
            var label = key.replace(/_/g, ' ');
            var display = (value === null || value === '') ? '-' : value;

            if ((key === 'fakultas' || key === 'role') && display !== '-') {
                display = display.toUpperCase();
            }

            html += '<div class="profil-row">'
                  + '<span class="profil-label">' + label + '</span>'
                  + '<span class="profil-value">' + $('<div>').text(display).html() + '</span>'
                  + '</div>';
        });

        $body.html(html || '<div class="profil-error">Tidak ada data untuk ditampilkan.</div>');

        // Judul modal tetap memakai username, karena tabel belum punya kolom nama terpisah
        if (data.username) {
            $('#profilNamaTitle').text(data.username);
            $('#profilAvatarInitial').text(data.username.charAt(0).toUpperCase());
        }
    }).fail(function () {
        $body.html('<div class="profil-error"><i class="fas fa-exclamation-circle mr-1"></i> Gagal memuat data profil.</div>');
    });
});
</script>
</body>
</html>
<?php ob_end_flush(); ?>
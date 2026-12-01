<?php
// ============================================================
// HALAMAN ADMIN PUSAT (SUPERADMIN)
// ============================================================
session_start();
require 'koneksi.php';

// CEK LOGIN - role harus superadmin
if (!isset($_SESSION['admin_username']) || strtolower($_SESSION['role']) !== 'superadmin') {
    header("Location: index2.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Halaman Admin Pusat - UNIMA</title>

  <!-- CSS -->
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:300,400,600,700,800" rel="stylesheet">
  <link href="assets/css/sb-admin-2.min.css" rel="stylesheet">
  <link href="assets/vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">

  <!--
    PENTING: jQuery & Bootstrap dipindah ke <head> (bukan di akhir <body>)
    supaya script inline di halaman-halaman yang di-include lewat
    halaman_admin.php (misalnya data_golongan.php) bisa langsung
    memakai variabel $ (jQuery) tanpa error "$ is not defined".
  -->
  <script src="assets/vendor/jquery/jquery.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="assets/vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="assets/vendor/datatables/dataTables.bootstrap4.min.js"></script>
</head>
<body id="page-top">

<div id="wrapper">
  <?php include 'sidebar.php'; ?>

  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
      <?php include 'topbar.php'; ?>

      <div class="container-fluid">
        <?php include 'halaman_admin.php'; ?>
      </div>
    </div>
    <?php include 'footer.php'; ?>
  </div>
</div>

<!--
  sb-admin-2.min.js tetap di bawah karena biasanya berisi script UI
  (sidebar toggle, scroll-to-top, dll) yang aman dijalankan setelah
  seluruh halaman selesai dirender.
-->
<script src="assets/js/sb-admin-2.min.js"></script>
</body>
</html>
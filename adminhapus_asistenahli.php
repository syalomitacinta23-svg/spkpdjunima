<?php
require "koneksi.php";

if (!isset($_SESSION['admin_username']) || $_SESSION['role'] !== 'superadmin') {
    header("Location: index2.php");
    exit();
}

if (isset($_GET['id'])) {
    $id  = intval($_GET['id']);
    $sql = "DELETE FROM data_asistenahli WHERE id_asistenahli = $id";
    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php?url=edit_fungsional2&status=deleted");
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($conn)) . "'); history.back();</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); history.back();</script>";
}
?>

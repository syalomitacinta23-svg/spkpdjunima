<?php
require "koneksi.php";

if (!isset($_SESSION['admin_username'])) {
    header("Location: index2.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    $cekFile = mysqli_query($conn, "SELECT file_path FROM informasi WHERE id_informasi=$id");
    $dataFile = mysqli_fetch_assoc($cekFile);
    if ($dataFile && !empty($dataFile['file_path']) && file_exists($dataFile['file_path'])) {
        unlink($dataFile['file_path']);
    }

    $sql = "DELETE FROM informasi WHERE id_informasi=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: admin.php?url=edit_informasi&status=deleted");
        exit();
    } else {
        echo "<script>alert('Error: " . addslashes(mysqli_error($conn)) . "'); history.back();</script>";
    }
} else {
    echo "<script>alert('ID tidak ditemukan!'); history.back();</script>";
}
?>

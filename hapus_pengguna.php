<?php
include "koneksi.php";

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Hapus data berdasarkan id_user
    $query = mysqli_query($conn, "DELETE FROM pengguna WHERE id_user = $id");

    if ($query) {
        // Redirect kembali ke halaman kelola pengguna dengan notifikasi
        header("Location: admin.php?url=tabel_pengguna&status=deleted");
        exit;
    } else {
        echo "Gagal menghapus data: " . mysqli_error($conn);
    }
} else {
    echo "ID tidak ditemukan!";
}
?>

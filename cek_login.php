<?php
// Mulai session default (tidak per-user) agar konsisten
session_start();

require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nip  = trim($_POST['nip'] ?? '');
    $pass = trim($_POST['password'] ?? '');

    if ($nip === '' || $pass === '') {
        echo "<script>alert('NIP atau password tidak boleh kosong!'); window.location='index.php';</script>";
        exit();
    }

    $stmt = $conn->prepare("SELECT id_user, nip, username, password FROM pengguna WHERE nip = ?");
    $stmt->bind_param("s", $nip);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $row = $result->fetch_assoc();

        if ($pass === $row['password']) {
            // Bersihkan session lama
            session_unset();

            // Simpan session pengguna
            $_SESSION['id_user']  = $row['id_user'];
            $_SESSION['nip']      = $row['nip'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role']     = 'pengguna';

            $stmt->close();
            $conn->close();

            header("Location: pengguna.php?username=" . urlencode($row['username']));
            exit();
        } else {
            $stmt->close();
            $conn->close();
            echo "<script>alert('Password salah!'); window.location='index.php';</script>";
            exit();
        }
    } else {
        if ($stmt) $stmt->close();
        $conn->close();
        echo "<script>alert('NIP tidak ditemukan!'); window.location='index.php';</script>";
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}
?>

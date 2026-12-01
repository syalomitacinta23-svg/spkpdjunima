<?php
ob_start();
session_start();
require 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = htmlspecialchars(trim($_POST['username']));
    $pass = htmlspecialchars(trim($_POST['password']));

    if (empty($user) || empty($pass)) {
        echo "<script>alert('Username dan password wajib diisi');window.location='index2.php';</script>";
        exit;
    }

    $query = $conn->prepare("SELECT * FROM admin WHERE username = ? LIMIT 1");
    $query->bind_param("s", $user);
    $query->execute();
    $result = $query->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        $role     = strtolower(trim($row['role']));
        $fakultas = strtolower(trim($row['fakultas'] ?? ''));

        if ($pass === $row['password']) {
            // Bersihkan session lama (khususnya session pengguna)
            session_unset();

            $_SESSION['admin_id']       = $row['id'];
            $_SESSION['admin_username'] = $row['username'];
            $_SESSION['role']           = $role;
            $_SESSION['fakultas']       = $fakultas;

            if ($role === 'superadmin') {
                header("Location: admin.php");
            } else {
                header("Location: admin_fakultas.php");
            }
            exit();
        } else {
            echo "<script>alert('Password salah');window.location='index2.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Username tidak ditemukan');window.location='index2.php';</script>";
        exit;
    }

    $query->close();
    $conn->close();
}

ob_end_flush();
?>

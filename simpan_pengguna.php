<?php
// require 'koneksi.php';
// $nip=$_POST['nip'];
// $email=$_POST['email'];
// $user=$_POST['username'];
// $pass=$_POST['password'];

// $conn = new mysqli($host, $username, $password, $dbname);

// $query = "insert into pengguna (nim, nama, username, password, telp) values ('$nip','$email','$user','$pass')";
// $result = mysqli_query($conn, $query);


// if ($query)
// {
    ?>
    <!-- <script type="text/javascript">
        alert ('Data berhasil disimpan, silahkan gunakan untuk login');
        window.location="index.php";
    </script> -->


    <?php
include "koneksi.php"; // pastikan file koneksi benar

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nip = $_POST['nip'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Simpan ke database (contoh MySQLi)
    $sql = "INSERT INTO pengguna (nip, email, username, password) 
            VALUES ('$nip', '$email', '$username', '$password')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "Data berhasil disimpan!";
        header("Location: index.php");
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>


<?php
//}
?>
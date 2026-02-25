<?php
require 'config/koneksi.php';

if (isset($_SESSION['admin'])) {
    header("Location: admin/dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Sistem Pendaftaran Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h2><i class="fa-solid fa-heart"></i> Sistem Pendaftaran Sekolah <i class="fa-solid fa-heart"></i></h2>
        <p style="text-align:center;">Selamat datang di sistem pendaftaran siswa baru 💕</p>
        <br>
        <a href="login.php"><button><i class="fa-solid fa-heart"></i> Login Admin</button></a>
        <br><br>
        <a href="daftar.php"><button><i class="fa-solid fa-heart"></i> Daftar Siswa Baru</button></a>
    </div>
</body>

</html>
<?php
require '../config/koneksi.php';
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h2><i class="fa-solid fa-heart"></i> Dashboard Admin <i class="fa-solid fa-heart"></i></h2>
        <a href="../daftar.php"><button><i class="fa-solid fa-heart"></i> Tambah Siswa</button></a><br><br>
        <a href="data.php"><button><i class="fa-solid fa-heart"></i> Lihat Data Siswa</button></a><br><br>
        <a href="../logout.php"><button><i class="fa-solid fa-heart"></i> Logout</button></a>
    </div>
</body>

</html>
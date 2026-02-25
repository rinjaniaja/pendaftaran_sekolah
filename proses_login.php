<?php
require 'config/koneksi.php';
$username = $_POST['username'];
$password = $_POST['password'];
$stmt = $pdo->prepare("SELECT * FROM admin WHERE username=? AND password=?");
$stmt->execute([$username, $password]);
$data = $stmt->fetch();
if ($data) {
    $_SESSION['admin'] = $data['username'];
    header("Location: admin/dashboard.php");
} else {
    echo "<p style='text-align:center;color:red;'>Login gagal 😢</p>";
    echo "<p style='text-align:center;'><a href='login.php'>Kembali</a></p>";
}

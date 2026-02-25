<?php
require '../config/koneksi.php';
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

$sql="UPDATE siswa SET nama=?, tempat_lahir=?, tanggal_lahir=?, jenis_kelamin=?, alamat=?, no_hp=?, asal_sekolah=? WHERE id=?";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    $_POST['nama'],
    $_POST['tempat_lahir'],
    $_POST['tanggal_lahir'],
    $_POST['jenis_kelamin'],
    $_POST['alamat'],
    $_POST['no_hp'],
    $_POST['asal_sekolah'],
    $_POST['id']
]);

header("Location: data.php");
?>
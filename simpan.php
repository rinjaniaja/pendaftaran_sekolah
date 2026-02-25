<?php
require 'config/koneksi.php';
$sql="INSERT INTO siswa (nama,tempat_lahir,tanggal_lahir,jenis_kelamin,alamat,no_hp,asal_sekolah) VALUES (?,?,?,?,?,?,?)";
$stmt=$pdo->prepare($sql);
$stmt->execute([
    $_POST['nama'],
    $_POST['tempat_lahir'],
    $_POST['tanggal_lahir'],
    $_POST['jenis_kelamin'],
    $_POST['alamat'],
    $_POST['no_hp'],
    $_POST['asal_sekolah']
]);
header("Location: admin/data.php");
?>
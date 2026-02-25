<?php
require '../config/koneksi.php';
if(!isset($_SESSION['admin'])){
    header("Location: ../login.php");
    exit;
}

if(!isset($_GET['id'])) exit("ID tidak ditemukan");

$stmt = $pdo->prepare("DELETE FROM siswa WHERE id=?");
$stmt->execute([$_GET['id']]);

header("Location: data.php");
?>
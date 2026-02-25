<?php
require '../config/koneksi.php';
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

if (!isset($_GET['id'])) exit("ID tidak ditemukan");

$stmt = $pdo->prepare("SELECT * FROM siswa WHERE id=?");
$stmt->execute([$_GET['id']]);
$s = $stmt->fetch();
if (!$s) exit("Data tidak ditemukan");
?>

<!DOCTYPE html>
<html>

<head>
    <title>Detail Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h2><i class="fa-solid fa-heart"></i> Detail Siswa <i class="fa-solid fa-heart"></i></h2>

        <table>
            <tr>
                <td>Nama</td>
                <td><?= htmlspecialchars($s['nama']) ?></td>
            </tr>
            <tr>
                <td>Tempat Lahir</td>
                <td><?= htmlspecialchars($s['tempat_lahir']) ?></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td><?= htmlspecialchars($s['tanggal_lahir']) ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td><?= htmlspecialchars($s['jenis_kelamin']) ?></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><?= htmlspecialchars($s['alamat']) ?></td>
            </tr>
            <tr>
                <td>No HP</td>
                <td><?= htmlspecialchars($s['no_hp']) ?></td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td><?= htmlspecialchars($s['asal_sekolah']) ?></td>
            </tr>
        </table>

        <br>
        <a href="data.php"><button><i class="fa-solid fa-heart"></i> Kembali</button></a>
    </div>
</body>

</html>
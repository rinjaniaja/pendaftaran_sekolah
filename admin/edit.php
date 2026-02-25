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
    <title>Edit Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h2><i class="fa-solid fa-heart"></i> Edit Siswa <i class="fa-solid fa-heart"></i></h2>

        <form action="update.php" method="POST">
            <input type="hidden" name="id" value="<?= $s['id'] ?>">

            Nama
            <input type="text" name="nama" value="<?= htmlspecialchars($s['nama']) ?>" required>

            Tempat Lahir
            <input type="text" name="tempat_lahir" value="<?= htmlspecialchars($s['tempat_lahir']) ?>" required>

            Tanggal Lahir
            <input type="date" name="tanggal_lahir" value="<?= $s['tanggal_lahir'] ?>" required>

            Jenis Kelamin
            <select name="jenis_kelamin">
                <option value="Laki-laki" <?= $s['jenis_kelamin'] == 'Laki-laki' ? 'selected' : '' ?>>Laki-laki</option>
                <option value="Perempuan" <?= $s['jenis_kelamin'] == 'Perempuan' ? 'selected' : '' ?>>Perempuan</option>
            </select>

            Alamat
            <textarea name="alamat" required><?= htmlspecialchars($s['alamat']) ?></textarea>

            No HP
            <input type="text" name="no_hp" value="<?= htmlspecialchars($s['no_hp']) ?>" required>

            Asal Sekolah
            <input type="text" name="asal_sekolah" value="<?= htmlspecialchars($s['asal_sekolah']) ?>" required>

            <button type="submit"><i class="fa-solid fa-heart"></i> Update</button>
        </form>

        <br>
        <a href="data.php"><button><i class="fa-solid fa-heart"></i> Kembali</button></a>
    </div>
</body>

</html>
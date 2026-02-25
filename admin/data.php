<?php
require '../config/koneksi.php';

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$stmt = $pdo->query("SELECT * FROM siswa ORDER BY id DESC");
$siswa = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Data Siswa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
    <div class="container">
        <h2><i class="fa-solid fa-heart"></i> Data Siswa <i class="fa-solid fa-heart"></i></h2>

        <table>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Asal Sekolah</th>
                <th>Aksi</th>
            </tr>

            <?php $no = 1;
            foreach ($siswa as $s): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= htmlspecialchars($s['nama']) ?></td>
                    <td><?= htmlspecialchars($s['jenis_kelamin']) ?></td>
                    <td><?= htmlspecialchars($s['asal_sekolah']) ?></td>
                    <td>
                        <a href="detail.php?id=<?= $s['id'] ?>"><button class="btn-kecil"><i class="fa-solid fa-heart"></i> Detail</button></a>
                        <a href="edit.php?id=<?= $s['id'] ?>"><button class="btn-kecil"><i class="fa-solid fa-heart"></i> Edit</button></a>
                        <a href="hapus.php?id=<?= $s['id'] ?>" onclick="return confirm('Yakin ingin menghapus?')"><button class="btn-kecil"><i class="fa-solid fa-heart"></i> Hapus</button></a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>

        <br>
        <a href="dashboard.php"><button><i class="fa-solid fa-heart"></i> Kembali ke Dashboard</button></a>

    </div>
</body>

</html>
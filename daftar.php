<!DOCTYPE html>
<html>

<head>
    <title>Pendaftaran Siswa</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h2><i class="fa-solid fa-heart"></i> Form Pendaftaran <i class="fa-solid fa-heart"></i></h2>
        <form action="simpan.php" method="POST">
            Nama
            <input type="text" name="nama" required>
            Tempat Lahir
            <input type="text" name="tempat_lahir" required>
            Tanggal Lahir
            <input type="date" name="tanggal_lahir" required>
            Jenis Kelamin
            <select name="jenis_kelamin">
                <option>Laki-laki</option>
                <option>Perempuan</option>
            </select>
            Alamat
            <textarea name="alamat" required></textarea>
            No HP
            <input type="text" name="no_hp" required>
            Asal Sekolah
            <input type="text" name="asal_sekolah" required>
            <button type="submit"><i class="fa-solid fa-heart"></i> Daftar</button>
        </form>
    </div>
</body>

</html>
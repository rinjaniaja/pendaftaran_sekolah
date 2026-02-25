<?php require 'config/koneksi.php'; ?>
<!DOCTYPE html>
<html>

<head>
    <title>Login Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="container">
        <h2><i class="fa-solid fa-heart"></i> Login Admin <i class="fa-solid fa-heart"></i></h2>
        <form action="proses_login.php" method="POST">
            Username
            <input type="text" name="username" required>
            Password
            <input type="password" name="password" required>
            <button type="submit"><i class="fa-solid fa-heart"></i> Login</button>
        </form>
    </div>
</body>

</html>
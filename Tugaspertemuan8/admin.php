<?php
require_once 'auth.php';

(new PenjagaAkses())->pastikanPeran(['admin']);

$jumlahLogin = (int) ($_COOKIE['login_count'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Admin</title>
</head>
<body>
    <h1>Area Admin</h1>
    <p>Halo, <?= esc($_SESSION['nama_pengguna']) ?>!</p>
    <p>Login berhasil di browser ini: <?= $jumlahLogin ?> kali.</p>
    <ul>
        <li><a href="users.php">Kelola pengguna</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</body>
</html>

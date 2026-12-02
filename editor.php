<?php
require_once 'auth.php';

(new PenjagaAkses())->pastikanPeran(['editor']);

$jumlahLogin = (int) ($_COOKIE['login_count'] ?? 0);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Area Editor</title>
</head>
<body>
    <h1>Area Editor</h1>
    <p>Halo, <?= esc($_SESSION['nama_pengguna']) ?>!</p>
    <p>Login berhasil di browser ini: <?= $jumlahLogin ?> kali.</p>
    <p><a href="logout.php">Logout</a></p>
</body>
</html>

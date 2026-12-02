<?php
require_once 'session.php';

$pesan = ambilPesan();
$sesiHabis = isset($_GET['expired']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk</title>
</head>
<body>
    <h2>Masuk ke Akun</h2>

    <?php if ($sesiHabis): ?>
        <p>Sesi Anda sudah berakhir, silakan login lagi.</p>
    <?php endif; ?>
    <?php if ($pesan !== ''): ?>
        <p><?= esc($pesan) ?></p>
    <?php endif; ?>

    <form action="login_proses.php" method="post">
        <p>
            <label for="nama">Nama</label><br>
            <input type="text" id="nama" name="nama" autocomplete="username" required>
        </p>
        <p>
            <label for="password">Password</label><br>
            <input type="password" id="password" name="password" autocomplete="current-password" required>
        </p>
        <button type="submit">Login</button>
    </form>
</body>
</html>

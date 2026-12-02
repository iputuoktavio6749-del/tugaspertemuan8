<?php
// Latihan cookie: tema, nama pengunjung, dan persetujuan.
require_once 'session.php';

const TEMA_VALID = ['terang', 'gelap'];
const SEBULAN = 30 * 86400;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = is_string($_POST['action'] ?? null) ? $_POST['action'] : '';

    switch ($aksi) {
        case 'theme':
            $pilihan = $_POST['theme'] ?? '';
            if (is_string($pilihan) && in_array($pilihan, TEMA_VALID, true)) {
                setcookie('tema', $pilihan, opsiCookie(time() + SEBULAN));
            }
            break;

        case 'reset-theme':
            setcookie('tema', '', opsiCookie(time() - 42000));
            break;

        case 'visitor':
            $nama = is_string($_POST['visitor_name'] ?? null) ? trim($_POST['visitor_name']) : '';
            if ($nama !== '' && strlen($nama) <= 80) {
                setcookie('visitor_name', $nama, opsiCookie(time() + SEBULAN));
            }
            break;

        case 'consent':
            setcookie('consent', 'yes', opsiCookie(time() + 365 * 86400));
            break;
    }

    pindah('cookie.php');
}

$tema = $_COOKIE['tema'] ?? 'terang';
if (!in_array($tema, TEMA_VALID, true)) {
    $tema = 'terang';
}
$warna = $tema === 'gelap'
    ? ['bg' => '#222', 'teks' => '#fff']
    : ['bg' => '#fff', 'teks' => '#000'];

$namaTamu = isset($_COOKIE['visitor_name']) && is_string($_COOKIE['visitor_name']) ? $_COOKIE['visitor_name'] : '';
$sudahSetuju = isset($_COOKIE['consent']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Cookie</title>
    <style>
        body { background: <?= $warna['bg'] ?>; color: <?= $warna['teks'] ?>; }
    </style>
</head>
<body>
    <h1>Latihan Cookie</h1>

    <section>
        <h2>Tema</h2>
        <form method="post">
            <input type="hidden" name="action" value="theme">
            <select name="theme" aria-label="Tema">
                <option value="terang" <?= $tema === 'terang' ? 'selected' : '' ?>>Terang</option>
                <option value="gelap" <?= $tema === 'gelap' ? 'selected' : '' ?>>Gelap</option>
            </select>
            <button type="submit">Simpan tema</button>
        </form>
        <form method="post"><button name="action" value="reset-theme">Reset tema</button></form>
    </section>

    <section>
        <h2>Nama pengunjung</h2>
        <?php if ($namaTamu !== ''): ?>
            <p>Selamat datang kembali, <?= esc($namaTamu) ?>.</p>
        <?php endif; ?>
        <form method="post">
            <input type="hidden" name="action" value="visitor">
            <input name="visitor_name" maxlength="80" required aria-label="Nama">
            <button type="submit">Simpan nama</button>
        </form>
    </section>

    <section>
        <h2>Persetujuan cookie</h2>
        <?php if ($sudahSetuju): ?>
            <p>Persetujuan sudah tersimpan.</p>
        <?php else: ?>
            <p>Situs ini memakai cookie untuk menyimpan preferensi latihan.</p>
            <form method="post"><button name="action" value="consent">Setuju</button></form>
        <?php endif; ?>
    </section>

    <p><a href="index.php">Kembali ke daftar latihan</a></p>
</body>
</html>

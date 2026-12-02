<?php
// Latihan session: penghitung kunjungan + keranjang belanja.
require_once 'session.php';

const KATALOG = [
    1 => ['nama' => 'Buku',       'harga' => 25000],
    2 => ['nama' => 'Pulpen',     'harga' => 5000],
    3 => ['nama' => 'Buku tulis', 'harga' => 10000],
];

if (!isset($_SESSION['keranjang']) || !is_array($_SESSION['keranjang'])) {
    $_SESSION['keranjang'] = [];
}

function tambahKeKeranjang(): void
{
    $idRaw  = $_POST['product_id'] ?? null;
    $qtyRaw = $_POST['quantity'] ?? null;
    if (!is_string($idRaw) || !is_string($qtyRaw)) {
        return;
    }

    $id  = filter_var($idRaw, FILTER_VALIDATE_INT);
    $qty = filter_var($qtyRaw, FILTER_VALIDATE_INT);

    if ($id === false || $qty === false || $qty < 1 || !array_key_exists($id, KATALOG)) {
        return;
    }
    $_SESSION['keranjang'][$id] = ($_SESSION['keranjang'][$id] ?? 0) + $qty;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['reset_count'])) {
        $_SESSION['jumlah_kunjungan'] = 0;
    } elseif (isset($_POST['clear_cart'])) {
        $_SESSION['keranjang'] = [];
    } else {
        tambahKeKeranjang();
    }
    pindah('latihan_session.php');
}

// Hanya request GET yang dihitung sebagai kunjungan.
$_SESSION['jumlah_kunjungan'] = ($_SESSION['jumlah_kunjungan'] ?? 0) + 1;

$baris = [];
$totalHarga = 0;
foreach ($_SESSION['keranjang'] as $id => $qty) {
    if (!isset(KATALOG[$id])) {
        continue;
    }
    $sub = KATALOG[$id]['harga'] * (int) $qty;
    $totalHarga += $sub;
    $baris[] = ['nama' => KATALOG[$id]['nama'], 'qty' => (int) $qty, 'sub' => $sub];
}

function rupiah(int $angka): string
{
    return 'Rp' . number_format($angka, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan Session</title>
</head>
<body>
    <h1>Latihan Session</h1>
    <p>Halaman ini sudah Anda buka sebanyak <?= (int) $_SESSION['jumlah_kunjungan'] ?> kali.</p>
    <form method="post"><button name="reset_count" value="1">Reset counter</button></form>

    <h2>Keranjang Belanja</h2>
    <form method="post">
        <label for="product_id">Produk</label>
        <select id="product_id" name="product_id">
            <?php foreach (KATALOG as $id => $item): ?>
                <option value="<?= $id ?>"><?= esc($item['nama']) ?> (<?= rupiah($item['harga']) ?>)</option>
            <?php endforeach; ?>
        </select>
        <label for="quantity">Jumlah</label>
        <input id="quantity" type="number" name="quantity" min="1" value="1" required>
        <button type="submit">Tambah</button>
    </form>

    <?php if (!$baris): ?>
        <p>Keranjang masih kosong.</p>
    <?php else: ?>
        <table border="1" cellpadding="4">
            <tr><th>Produk</th><th>Jumlah</th><th>Subtotal</th></tr>
            <?php foreach ($baris as $b): ?>
                <tr>
                    <td><?= esc($b['nama']) ?></td>
                    <td><?= $b['qty'] ?></td>
                    <td><?= rupiah($b['sub']) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr><th colspan="2">Total</th><th><?= rupiah($totalHarga) ?></th></tr>
        </table>
    <?php endif; ?>

    <form method="post"><button name="clear_cart" value="1">Kosongkan keranjang</button></form>
    <p><a href="index.php">Kembali</a></p>
</body>
</html>

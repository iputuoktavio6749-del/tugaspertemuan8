<?php
require_once 'auth.php';
require_once 'user.php';

(new PenjagaAkses())->pastikanPeran(['admin']);

$model  = new PenggunaModel();
$idSaya = (int) $_SESSION['id_pengguna'];
$info   = ambilPesan();
$galat  = '';
$daftarPeran = ['admin', 'editor', 'viewer'];

function kirimanTeks(string $kunci): string
{
    return isset($_POST[$kunci]) && is_string($_POST[$kunci]) ? $_POST[$kunci] : '';
}

// Validasi form tambah/ubah; mengembalikan pesan galat atau string kosong.
function cekForm(PenggunaModel $m, string $aksi, $id, string $nama, string $email, string $sandi, string $peran, int $idSaya, array $daftarPeran): string
{
    if ($nama === '' || strlen($nama) > 100 || strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return 'Nama atau email tidak valid.';
    }
    if (!in_array($peran, $daftarPeran, true)) {
        return 'Role tidak valid.';
    }
    if (($aksi === 'create' || $sandi !== '') && strlen($sandi) < 8) {
        return 'Password minimal 8 karakter.';
    }
    if ($aksi === 'update') {
        if ($id === false) {
            return 'ID pengguna tidak valid.';
        }
        if ($m->cariId($id) === null) {
            return 'Pengguna tidak ditemukan.';
        }
        if ($id === $idSaya && $peran !== 'admin' && $m->hitungAdmin() <= 1) {
            return 'Admin terakhir tidak dapat mengubah role-nya.';
        }
    }
    return '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = kirimanTeks('action');
    $id   = filter_var(kirimanTeks('id'), FILTER_VALIDATE_INT);

    if ($aksi === 'delete' && $id !== false) {
        $target = $model->cariId($id);

        if ($id === $idSaya) {
            $galat = 'Akun yang sedang digunakan tidak dapat dihapus.';
        } elseif ($target === null) {
            $galat = 'Pengguna tidak ditemukan.';
        } elseif ($target['role'] === 'admin' && $model->hitungAdmin() <= 1) {
            $galat = 'Admin terakhir tidak dapat dihapus.';
        } else {
            $model->hapus($id);
            setPesan('Pengguna berhasil dihapus.');
            pindah('users.php');
        }
    } elseif ($aksi === 'create' || $aksi === 'update') {
        $nama  = trim(kirimanTeks('nama'));
        $email = trim(kirimanTeks('email'));
        $sandi = kirimanTeks('password');
        $peran = kirimanTeks('role');

        $galat = cekForm($model, $aksi, $id, $nama, $email, $sandi, $peran, $idSaya, $daftarPeran);

        if ($galat === '') {
            try {
                $tujuan = 'users.php';

                if ($aksi === 'create') {
                    $model->tambah($nama, $email, $sandi, $peran);
                    setPesan('Pengguna berhasil ditambahkan.');
                } else {
                    $model->ubah($id, $nama, $email, $peran, $sandi);
                    setPesan('Pengguna berhasil diperbarui.');

                    if ($id === $idSaya) {
                        $_SESSION['nama_pengguna'] = $nama;
                        $_SESSION['peran'] = $peran;
                        if ($peran !== 'admin') {
                            $tujuan = 'dashboard.php';
                        }
                    }
                }
                pindah($tujuan);
            } catch (InvalidArgumentException $e) {
                $galat = $e->getMessage();
            }
        }
    } else {
        $galat = 'Permintaan tidak valid.';
    }
}

$sedangDiubah = null;
if (isset($_GET['edit']) && is_string($_GET['edit'])) {
    $idEdit = filter_var($_GET['edit'], FILTER_VALIDATE_INT);
    if ($idEdit !== false) {
        $sedangDiubah = $model->cariId($idEdit);
    }
}

$semuaUser = $model->semua();
$mode = $sedangDiubah ? 'update' : 'create';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna</title>
</head>
<body>
    <h1>Kelola Pengguna</h1>

    <?php if ($info !== ''): ?><p><?= esc($info) ?></p><?php endif; ?>
    <?php if ($galat !== ''): ?><p><?= esc($galat) ?></p><?php endif; ?>

    <h2><?= $sedangDiubah ? 'Ubah pengguna' : 'Tambah pengguna' ?></h2>
    <form method="post">
        <input type="hidden" name="action" value="<?= $mode ?>">
        <?php if ($sedangDiubah): ?>
            <input type="hidden" name="id" value="<?= (int) $sedangDiubah['id'] ?>">
        <?php endif; ?>

        <p>
            <label for="nama">Nama</label><br>
            <input id="nama" name="nama" maxlength="100" required value="<?= esc($sedangDiubah['nama'] ?? '') ?>">
        </p>
        <p>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" maxlength="100" required value="<?= esc($sedangDiubah['email'] ?? '') ?>">
        </p>
        <p>
            <label for="password">Password<?= $sedangDiubah ? ' baru (kosongkan bila tidak diganti)' : '' ?></label><br>
            <input id="password" type="password" name="password" <?= $sedangDiubah ? '' : 'required' ?>>
        </p>
        <p>
            <label for="role">Role</label><br>
            <select id="role" name="role" required>
                <?php foreach ($daftarPeran as $p): ?>
                    <option value="<?= $p ?>" <?= ($sedangDiubah['role'] ?? 'viewer') === $p ? 'selected' : '' ?>><?= ucfirst($p) ?></option>
                <?php endforeach; ?>
            </select>
        </p>
        <button type="submit"><?= $sedangDiubah ? 'Simpan perubahan' : 'Tambah pengguna' ?></button>
        <?php if ($sedangDiubah): ?><a href="users.php">Batal</a><?php endif; ?>
    </form>

    <h2>Daftar pengguna</h2>
    <table border="1" cellpadding="4">
        <thead>
            <tr><th>Nama</th><th>Email</th><th>Role</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            <?php foreach ($semuaUser as $u): ?>
                <tr>
                    <td><?= esc($u['nama']) ?></td>
                    <td><?= esc($u['email']) ?></td>
                    <td><?= esc($u['role']) ?></td>
                    <td>
                        <a href="users.php?edit=<?= (int) $u['id'] ?>">Ubah</a>
                        <?php if ((int) $u['id'] !== $idSaya): ?>
                            <form method="post" style="display:inline">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
                                <button type="submit">Hapus</button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <p><a href="admin.php">Kembali</a> | <a href="logout.php">Logout</a></p>
</body>
</html>

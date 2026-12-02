<?php
// Memproses form login lalu membuat session baru yang aman.
require_once 'session.php';
require_once 'auth.php';
require_once 'user.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Metode request tidak diizinkan.');
}

$nama  = isset($_POST['nama']) && is_string($_POST['nama']) ? trim($_POST['nama']) : '';
$sandi = isset($_POST['password']) && is_string($_POST['password']) ? $_POST['password'] : '';

if ($nama === '' || $sandi === '') {
    setPesan('Nama dan password harus diisi.');
    pindah('login.php');
}

$user = (new PenggunaModel())->verifikasiLogin($nama, $sandi);

if ($user === null) {
    setPesan('Login gagal, nama atau password tidak cocok.');
    pindah('login.php');
}

session_regenerate_id(true);
$_SESSION['sudah_login']        = true;
$_SESSION['id_pengguna']        = (int) $user['id'];
$_SESSION['nama_pengguna']      = $user['nama'];
$_SESSION['peran']              = $user['role'];
$_SESSION['aktivitas_terakhir'] = time();
$_SESSION['sidik_browser']      = PenjagaAkses::sidikSekarang();

// Cookie: jumlah login berhasil di browser ini.
$sebelumnya = $_COOKIE['login_count'] ?? '0';
$jumlah = (is_numeric($sebelumnya) ? (int) $sebelumnya : 0) + 1;
setcookie('login_count', (string) $jumlah, opsiCookie(time() + 30 * 86400));

pindah('dashboard.php');

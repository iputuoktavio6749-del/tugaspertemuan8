<?php
// Bootstrap session + fungsi bantu yang dipakai semua halaman.
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');

function koneksiAman(): bool
{
    return !empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off';
}

function opsiCookie(int $kadaluarsa = 0): array
{
    return [
        'expires'  => $kadaluarsa,
        'path'     => '/',
        'secure'   => koneksiAman(),
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

function esc($teks): string
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function setPesan(string $pesan): void
{
    $_SESSION['pesan_kilat'] = $pesan;
}

function ambilPesan(): string
{
    $pesan = $_SESSION['pesan_kilat'] ?? '';
    unset($_SESSION['pesan_kilat']);
    return $pesan;
}

function pindah(string $tujuan): void
{
    header('Location: ' . $tujuan);
    exit();
}

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'secure'   => koneksiAman(),
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();

<?php

// Penjaga akses: cek login, batas waktu idle, sidik browser, dan peran.
require_once 'session.php';

class PenjagaAkses
{
    private const BATAS_IDLE = 120; // detik

    public function pastikanLogin(): void
    {
        if (empty($_SESSION['sudah_login']) || empty($_SESSION['id_pengguna'])) {
            pindah('login.php');
        }

        if (!isset($_SESSION['aktivitas_terakhir'], $_SESSION['sidik_browser'])) {
            $this->tutupSesi();
            pindah('login.php?expired=1');
        }

        if (time() - (int) $_SESSION['aktivitas_terakhir'] > self::BATAS_IDLE) {
            $this->tutupSesi();
            pindah('login.php?expired=1');
        }

        if (!hash_equals($_SESSION['sidik_browser'], self::sidikSekarang())) {
            $this->tutupSesi();
            pindah('login.php');
        }

        $_SESSION['aktivitas_terakhir'] = time();
    }

    public function pastikanPeran(array $diizinkan): void
    {
        $this->pastikanLogin();

        $peran = $_SESSION['peran'] ?? null;
        if ($peran === null || !in_array($peran, $diizinkan, true)) {
            http_response_code(403);
            exit('403 - Akses ditolak.');
        }
    }

    public function keluar(): void
    {
        $this->tutupSesi();
    }

    public static function sidikSekarang(): string
    {
        return hash('sha256', (string) ($_SERVER['HTTP_USER_AGENT'] ?? ''));
    }

    private function tutupSesi(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires'  => time() - 42000,
                'path'     => $p['path'],
                'domain'   => $p['domain'],
                'secure'   => $p['secure'],
                'httponly' => $p['httponly'],
                'samesite' => $p['samesite'],
            ]);
        }

        session_destroy();
    }
}

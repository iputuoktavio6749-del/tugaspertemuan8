<?php
// Mengarahkan pengguna ke halaman sesuai perannya.
require_once 'auth.php';

(new PenjagaAkses())->pastikanLogin();

$tujuan = [
    'admin'  => 'admin.php',
    'editor' => 'editor.php',
    'viewer' => 'beranda.php',
];

$peran = $_SESSION['peran'] ?? '';

if (!isset($tujuan[$peran])) {
    http_response_code(403);
    exit('403 - Role pengguna tidak dikenal.');
}

pindah($tujuan[$peran]);

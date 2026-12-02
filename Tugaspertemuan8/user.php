<?php

// Model data pengguna (tabel users).
require_once 'database.php';

class PenggunaModel extends Koneksi
{
    private const DAFTAR_PERAN = ['admin', 'editor', 'viewer'];

    public function semua(): array
    {
        $hasil = $this->db->query('SELECT id, nama, email, role FROM users ORDER BY id ASC');
        return $hasil ? $hasil->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function cariId(int $id): ?array
    {
        $q = $this->db->prepare('SELECT id, nama, email, role FROM users WHERE id = ?');
        $q->bind_param('i', $id);
        $q->execute();
        $baris = $q->get_result()->fetch_assoc();
        $q->close();
        return $baris ?: null;
    }

    public function cariNama(string $nama): ?array
    {
        $q = $this->db->prepare('SELECT id, nama, password, role FROM users WHERE nama = ?');
        $q->bind_param('s', $nama);
        $q->execute();
        $baris = $q->get_result()->fetch_assoc();
        $q->close();
        return $baris ?: null;
    }

    public function tambah(string $nama, string $email, string $sandi, string $peran): int
    {
        $this->periksaPeran($peran);
        $this->periksaDuplikat($nama, $email, 0);

        $hash = password_hash($sandi, PASSWORD_DEFAULT);
        $q = $this->db->prepare('INSERT INTO users (nama, email, password, role) VALUES (?, ?, ?, ?)');
        $q->bind_param('ssss', $nama, $email, $hash, $peran);
        $q->execute();
        $q->close();

        return $this->db->insert_id;
    }

    public function ubah(int $id, string $nama, string $email, string $peran, string $sandiBaru = ''): void
    {
        $this->periksaPeran($peran);
        $this->periksaDuplikat($nama, $email, $id);

        if ($sandiBaru === '') {
            $q = $this->db->prepare('UPDATE users SET nama = ?, email = ?, role = ? WHERE id = ?');
            $q->bind_param('sssi', $nama, $email, $peran, $id);
        } else {
            $hash = password_hash($sandiBaru, PASSWORD_DEFAULT);
            $q = $this->db->prepare('UPDATE users SET nama = ?, email = ?, role = ?, password = ? WHERE id = ?');
            $q->bind_param('ssssi', $nama, $email, $peran, $hash, $id);
        }
        $q->execute();
        $q->close();
    }

    public function hapus(int $id): void
    {
        $q = $this->db->prepare('DELETE FROM users WHERE id = ?');
        $q->bind_param('i', $id);
        $q->execute();
        $q->close();
    }

    public function hitungAdmin(): int
    {
        $hasil = $this->db->query("SELECT COUNT(*) AS jml FROM users WHERE role = 'admin'");
        return (int) $hasil->fetch_assoc()['jml'];
    }

    // Mengembalikan data user bila nama + sandi cocok, selain itu null.
    public function verifikasiLogin(string $nama, string $sandi): ?array
    {
        $user = $this->cariNama($nama);
        if ($user === null) {
            return null;
        }

        $tersimpan = $user['password'];

        if (password_verify($sandi, $tersimpan)) {
            return $user;
        }

        // Dukungan data lama: password plaintext dimigrasi ke hash saat login pertama.
        $info = password_get_info($tersimpan);
        $bukanHash = empty($info['algo']);
        if ($bukanHash && hash_equals($tersimpan, $sandi)) {
            $hashBaru = password_hash($sandi, PASSWORD_DEFAULT);
            $q = $this->db->prepare('UPDATE users SET password = ? WHERE id = ?');
            $q->bind_param('si', $hashBaru, $user['id']);
            $q->execute();
            $q->close();
            return $user;
        }

        return null;
    }

    private function periksaPeran(string $peran): void
    {
        if (!in_array($peran, self::DAFTAR_PERAN, true)) {
            throw new InvalidArgumentException('Role pengguna tidak valid.');
        }
    }

    private function periksaDuplikat(string $nama, string $email, int $abaikanId): void
    {
        $q = $this->db->prepare('SELECT 1 FROM users WHERE (nama = ? OR email = ?) AND id != ? LIMIT 1');
        $q->bind_param('ssi', $nama, $email, $abaikanId);
        $q->execute();
        $ada = $q->get_result()->num_rows > 0;
        $q->close();

        if ($ada) {
            throw new InvalidArgumentException('Nama atau email sudah digunakan.');
        }
    }
}

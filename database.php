<?php

class Koneksi
{
    protected mysqli $db;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_OFF);
        $this->db = @new mysqli('localhost', 'root', '', 'web_db');

        if ($this->db->connect_errno) {
            exit('Koneksi database gagal: ' . $this->db->connect_error);
        }
        $this->db->set_charset('utf8mb4');
    }
}

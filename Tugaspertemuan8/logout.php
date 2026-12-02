<?php
require_once 'auth.php';

(new PenjagaAkses())->keluar();
pindah('login.php');

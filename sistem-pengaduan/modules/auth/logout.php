<?php
// modules/auth/logout.php
// Menghapus data sesi lalu mengembalikan pengguna ke halaman login.
require_once __DIR__ . '/../../config/helpers.php';

$_SESSION = [];
session_regenerate_id(true);

set_flash('success', 'Anda telah keluar. Terima kasih.');
redirect(BASE_URL . '/modules/auth/login.php');

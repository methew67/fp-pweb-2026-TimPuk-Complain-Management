<?php
/**
 * config/env.example.php
 * Salin file ini menjadi config/env.php lalu sesuaikan nilainya.
 * env.php tidak di-commit (lihat .gitignore) karena berisi kredensial database.
 */
return [
    'DB_HOST' => '127.0.0.1',
    'DB_PORT' => 3306,
    'DB_NAME' => 'complaintrack',
    'DB_USER' => 'root',
    'DB_PASS' => '',

    // BASE_URL kosong bila aplikasi berada di akar domain/folder web server.
    // Isi '/sistem-pengaduan' bila aplikasi diletakkan di subfolder.
    'BASE_URL' => '',
];

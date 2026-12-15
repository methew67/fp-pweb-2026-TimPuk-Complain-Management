<?php
/**
 * config/env.deploy.example.php
 * Salin file ini menjadi config/env.deploy.php lalu isi kredensial produksi.
 * env.deploy.php sudah masuk .gitignore sehingga tidak pernah ikut commit.
 *
 * File ini hanya dipakai saat menyusun zip siap-deploy. Isi config/env.php
 * di dalam zip dibuat dari env.deploy.php, bukan dari env.php lokal.
 */
return [
    'DB_HOST' => 'localhost',
    'DB_PORT' => 3306,
    'DB_NAME' => 'ISI_NAMA_DATABASE',
    'DB_USER' => 'ISI_AKUN_DATABASE',
    'DB_PASS' => 'ISI_PASSWORD_DATABASE',

    // Kosong karena aplikasi diletakkan langsung di root domain.
    // Isi '/nama-subfolder' hanya kalau aplikasi dipindah ke subfolder.
    'BASE_URL' => '',
];

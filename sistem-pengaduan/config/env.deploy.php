<?php
/**
 * config/env.deploy.php
 * Kredensial produksi untuk domain complaintracker.theicads.com.
 *
 * Berkas ini sudah masuk .gitignore, jadi tidak pernah ikut commit.
 * Isinya hanya dipakai oleh tools/siapkan_zip_deploy.php saat menyusun zip
 * siap-deploy.
 */
return [
    'DB_HOST' => 'localhost',
    'DB_PORT' => 3306,
    'DB_NAME' => 'thet8649_fppweb',
    'DB_USER' => 'thet8649_fppweb',
    'DB_PASS' => '01062007icadhebat',

    // Kosong karena aplikasi diletakkan langsung di root domain.
    'BASE_URL' => '',
];

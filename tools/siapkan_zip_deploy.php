<?php
/**
 * tools/siapkan_zip_deploy.php
 * Menyusun zip siap-deploy untuk ComplainTrack.
 *
 * Isi folder sistem-pengaduan/ dikemas apa adanya, kecuali:
 *   - config/env.php                konfigurasi lokal, diganti versi produksi
 *   - config/env.deploy.php         berisi kredensial, tidak boleh ikut paket
 *   - config/env.deploy.example.php
 *   - database/*.sql                skema, bukan berkas yang dijalankan aplikasi
 *   - README.md                     di folder aplikasi
 *   - semua berkas .gitignore
 *   - lampiran pengguna di uploads/lampiran/
 *
 * config/env.php di dalam zip dibuat dari config/env.deploy.php.
 *
 * Pemakaian:
 *   php tools/siapkan_zip_deploy.php complaintracker.theicads.com
 *
 * Hasil: dist/<domain>.zip. Berkas ini memuat password database, jadi jangan
 * dibagikan ke publik dan jangan di-commit.
 */

$root      = dirname(__DIR__);
$appDir    = $root . '/sistem-pengaduan';
$deployEnv = $appDir . '/config/env.deploy.php';
$distDir   = $root . '/dist';

$domain = $argv[1] ?? '';
if ($domain === '' || !preg_match('/^[a-z0-9.-]+$/i', $domain)) {
    fwrite(STDERR, "Pemakaian: php tools/siapkan_zip_deploy.php <domain>\n");
    fwrite(STDERR, "Contoh  : php tools/siapkan_zip_deploy.php complaintracker.theicads.com\n");
    exit(1);
}

if (!is_file($deployEnv)) {
    fwrite(STDERR, "config/env.deploy.php belum ada.\n");
    fwrite(STDERR, "Salin config/env.deploy.example.php menjadi config/env.deploy.php, lalu isi kredensialnya.\n");
    exit(1);
}

$kredensial = require $deployEnv;

$wajib = ['DB_HOST', 'DB_PORT', 'DB_NAME', 'DB_USER', 'DB_PASS', 'BASE_URL'];
foreach ($wajib as $kunci) {
    if (!array_key_exists($kunci, $kredensial)) {
        fwrite(STDERR, "config/env.deploy.php belum punya kunci {$kunci}.\n");
        exit(1);
    }
}

foreach ($kredensial as $kunci => $nilai) {
    if (is_string($nilai) && str_contains($nilai, 'ISI_')) {
        fwrite(STDERR, "config/env.deploy.php masih ada placeholder di kunci {$kunci}.\n");
        exit(1);
    }
}

if (trim((string) $kredensial['DB_NAME']) === '' || trim((string) $kredensial['DB_USER']) === '') {
    fwrite(STDERR, "DB_NAME dan DB_USER tidak boleh kosong.\n");
    exit(1);
}

if (trim((string) $kredensial['BASE_URL']) !== '') {
    fwrite(STDERR, "BASE_URL harus kosong untuk deployment di root domain.\n");
    exit(1);
}

function lewati(string $rel): bool
{
    $base = basename($rel);

    if ($base === '.gitignore' || $base === '.gitkeep') {
        return true;
    }
    if (in_array($rel, ['config/env.php', 'config/env.deploy.php', 'config/env.deploy.example.php'], true)) {
        return true;
    }
    if (preg_match('#^database/[^/]+\.sql$#', $rel)) {
        return true;
    }
    if ($rel === 'README.md') {
        return true;
    }
    if (str_starts_with($rel, 'uploads/lampiran/') && $base !== '.htaccess') {
        return true;
    }

    return false;
}

if (!is_dir($distDir) && !mkdir($distDir, 0755, true) && !is_dir($distDir)) {
    fwrite(STDERR, "Folder dist/ gagal dibuat.\n");
    exit(1);
}

$zipPath = $distDir . '/' . $domain . '.zip';
if (is_file($zipPath)) {
    unlink($zipPath);
}

$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
    fwrite(STDERR, "Zip gagal dibuat.\n");
    exit(1);
}

$itu = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($appDir, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::SELF_FIRST
);

$masuk = 0;
$lewati = 0;

foreach ($itu as $item) {
    $rel = ltrim(str_replace('\\', '/', substr($item->getPathname(), strlen($appDir))), '/');

    if ($item->isDir()) {
        continue;
    }
    if (lewati($rel)) {
        $lewati++;
        continue;
    }

    $zip->addFile($item->getPathname(), $rel);
    $masuk++;
}

// config/env.php versi produksi, dibuat dari env.deploy.php.
$isiEnv = "<?php\n"
    . "/**\n"
    . " * config/env.php\n"
    . " * Dibuat saat penyusunan zip siap-deploy. Jangan di-commit.\n"
    . " */\n"
    . "return [\n"
    . "    'DB_HOST' => " . var_export((string) $kredensial['DB_HOST'], true) . ",\n"
    . "    'DB_PORT' => " . var_export((int) $kredensial['DB_PORT'], true) . ",\n"
    . "    'DB_NAME' => " . var_export((string) $kredensial['DB_NAME'], true) . ",\n"
    . "    'DB_USER' => " . var_export((string) $kredensial['DB_USER'], true) . ",\n"
    . "    'DB_PASS' => " . var_export((string) $kredensial['DB_PASS'], true) . ",\n"
    . "\n"
    . "    // Kosong karena aplikasi berada di root domain.\n"
    . "    'BASE_URL' => " . var_export((string) $kredensial['BASE_URL'], true) . ",\n"
    . "];\n";

$zip->addFromString('config/env.php', $isiEnv);
$masuk++;

$zip->close();

echo "Zip siap-deploy: {$zipPath}\n";
echo "Berkas yang dikemas: {$masuk}, berkas yang dilewati: {$lewati}\n";
echo "SHA-256: " . hash_file('sha256', $zipPath) . "\n";
echo "Ingat: zip ini memuat password database. Jangan dibagikan dan jangan di-commit.\n";

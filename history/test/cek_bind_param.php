<?php
/**
 * Pemeriksa statis: memastikan jumlah tipe pada bind_param() sama dengan jumlah argumen.
 * Jalankan: php history/test/cek_bind_param.php
 */
$root = realpath(__DIR__ . '/../../sistem-pengaduan');
$files = [];
foreach (['modules', 'config'] as $dir) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$root/$dir"));
    foreach ($it as $f) {
        if ($f->isFile() && $f->getExtension() === 'php') {
            $files[] = $f->getPathname();
        }
    }
}
sort($files);

$total = 0;
$masalah = 0;
foreach ($files as $file) {
    $kode = file_get_contents($file);
    $offset = 0;
    while (($pos = strpos($kode, 'bind_param(', $offset)) !== false) {
        $offset = $pos + 11;
        // Ambil isi kurung dengan menghitung kedalaman.
        $mulai = $pos + 11;
        $depth = 1;
        $isi = '';
        $len = strlen($kode);
        for ($i = $mulai; $i < $len && $depth > 0; $i++) {
            $c = $kode[$i];
            if ($c === '(') { $depth++; }
            if ($c === ')') { $depth--; if ($depth === 0) { break; } }
            $isi .= $c;
        }
        $baris = substr_count(substr($kode, 0, $pos), "\n") + 1;
        $rel = str_replace('\\', '/', substr($file, strlen($root) + 1));

        // Pisahkan argumen tingkat atas.
        $args = []; $cur = ''; $d = 0; $q = null;
        for ($i = 0; $i < strlen($isi); $i++) {
            $c = $isi[$i];
            if ($q !== null) {
                $cur .= $c;
                if ($c === $q && $isi[$i - 1] !== '\\') { $q = null; }
                continue;
            }
            if ($c === "'" || $c === '"') { $q = $c; $cur .= $c; continue; }
            if ($c === '(' || $c === '[') { $d++; $cur .= $c; continue; }
            if ($c === ')' || $c === ']') { $d--; $cur .= $c; continue; }
            if ($c === ',' && $d === 0) { $args[] = trim($cur); $cur = ''; continue; }
            $cur .= $c;
        }
        $args[] = trim($cur);
        if (count($args) < 2) { continue; }

        $tipe = trim($args[0]);
        if (!preg_match("/^'([isdb]+)'$/", $tipe)) {
            echo "LEWAT  $rel:$baris  tipe dinamis (" . $tipe . ")\n";
            continue;
        }
        $jumlah_tipe = strlen(substr($tipe, 1, -1));
        $jumlah_arg  = count($args) - 1;
        $total++;
        if ($jumlah_tipe !== $jumlah_arg) {
            $masalah++;
            echo "MASALAH  $rel:$baris  tipe $tipe ($jumlah_tipe) vs argumen $jumlah_arg\n";
        }
    }
}
echo "----\n$total pemanggilan bind_param diperiksa, $masalah bermasalah\n";

<?php
/**
 * Safe BOM stripper untuk Laravel.
 * - Proses HANYA folder/berkas yang kamu pilih.
 * - SKIP vendor/, storage/, node_modules/, dll.
 * - Ekstensi default: php, json, js, css, html
 *
 * Jalankan: php strip_bom.php
 */

$BASE = __DIR__;

// === Pilihan kamu (boleh ubah) ===
$INCLUDE = [
    'app',
    'routes',
    'database',
    'resources',       // views/lang dkk (kalau perlu)
    'public/js',       // kalau punya asset custom
    // 'public/mix-manifest.json', // contoh file tunggal
];
$EXCLUDE = [
    'vendor',
    'storage',
    'node_modules',
    'public/vendor',
    'public/tinymce',
    'public/build',    // kalau ini hasil bundler, biasanya aman biarkan saja
];

$EXTS = ['php','json','js','css','html']; // tambahkan kalau perlu
$DRY_RUN = false; // true = hanya lapor, tidak menulis

// ============== IMPLEMENTASI ==============
function norm($p){ return str_replace('\\','/', $p); }
function starts_with($hay, $needle){ return substr($hay,0,strlen($needle)) === $needle; }

function isExcluded($path, $base, $excludes){
    $rel = ltrim(str_replace('\\','/', substr($path, strlen($base))), '/');
    foreach($excludes as $ex){
        $ex = trim($ex, '/');
        if ($rel === $ex || starts_with($rel, $ex.'/')) return true;
    }
    return false;
}

function hasUtf8Bom($bytes){
    return count($bytes) >= 3 && $bytes[0] === 0xEF && $bytes[1] === 0xBB && $bytes[2] === 0xBF;
}

function stripBomFile($file, $dryRun=false){
    $h = fopen($file, 'rb');
    if (!$h) return [false,false];
    $head = fread($h, 3);
    fclose($h);
    $bytes = array_map('ord', str_split($head));
    if (!hasUtf8Bom($bytes)) return [false,false];

    if ($dryRun) return [true,false];

    $data = file_get_contents($file);
    if ($data === false) return [true,false];
    // hapus 3 byte pertama
    $data = substr($data, 3);
    $ok = (file_put_contents($file, $data) !== false);
    return [true,$ok];
}

$processed=0; $removed=0; $failed=0; $skipped=0;

$queue = [];
foreach ($INCLUDE as $inc) {
    $full = $BASE . DIRECTORY_SEPARATOR . $inc;
    if (is_file($full)) {
        $queue[] = $full;
    } elseif (is_dir($full)) {
        $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($full, FilesystemIterator::SKIP_DOTS));
        foreach ($it as $f) {
            $queue[] = $f->getPathname();
        }
    }
}

foreach ($queue as $path) {
    $path = realpath($path);
    if ($path === false) { $skipped++; continue; }

    // exclude check
    if (isExcluded($path, $BASE, $EXCLUDE)) { $skipped++; continue; }

    if (is_dir($path)) { continue; }

    // cek ekstensi
    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
    if ($ext === '' && preg_match('~\.blade\.php$~i', $path)) {
        $ext = 'php'; // treat blade.php as php? Kita biarkan SKIP supaya aman.
        // NOTE: kalau mau bersihkan blade juga, hapus baris continue di bawah.
        continue; // default: SKIP blade (umumnya tidak perlu)
    }
    if (!in_array($ext, $EXTS, true)) { $skipped++; continue; }

    $processed++;
    [$hasBom, $ok] = stripBomFile($path, $DRY_RUN);
    if ($hasBom) {
        if ($DRY_RUN) {
            echo "[DRY] BOM detected: $path\n";
            $removed++;
        } else {
            if ($ok) { 
                echo "[OK ] BOM removed: $path\n"; 
                $removed++; 
            } else { 
                echo "[ERR] Failed write: $path\n"; 
                $failed++; 
            }
        }
    }
}

echo "Summary: processed=$processed, removed=$removed, failed=$failed, skipped=$skipped, dry_run=".($DRY_RUN?'yes':'no')."\n";

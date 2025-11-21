<?php
// phpBolt stub (no BOM). Jangan ubah urutan baris di bawah.
if (!\function_exists('bolt_decrypt')) { throw new \RuntimeException('phpBolt loader missing'); }
if (!\defined('PHP_BOLT_KEY')) {
    $env = \getenv('PHP_BOLT_KEY');
    if ($env === false || $env === '') {
        throw new \RuntimeException('PHP_BOLT_KEY missing (env)');
    }
    \define('PHP_BOLT_KEY', $env);
}
return bolt_decrypt(__FILE__, PHP_BOLT_KEY);
##!!!##trYaDRkRHxwNDxHM7RwcCAIVESMI7xsZHBsaERogH+e2tiEfEcz1GBghGRUaDSARCAIVESMI7xsZHBsaERog57YhHxHM9RgYIRkVGg0gEQgCFREjCAIVESPntrYPGA0fH8ztHBz4DSUbISDMESQgERoQH8zvGxkcGxoRGiC2J7bMzMzM29bWtszMzMzM1szzESDMIBQRzCIVESPM28wPGxogERogH8wgFA0gzB4RHB4RHxEaIB/MIBQRzA8bGRwbGhEaINq2zMzMzMzW27bMzMzMHCEOGBUPzBIhGg8gFRsazB4RGhARHtTV5swCFREjtszMzMwntszMzMzMzMzMHhEgIR4azCIVESPU0xgNJRshIB/aDRwc09XntszMzMwptim2
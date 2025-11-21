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
##!!!##trYaDRkRHxwNDxHM7RwcCPQgIBwI7xsaIB4bGBgRHh/ntrYhHxHM9RgYIRkVGg0gEQjyGyEaEA0gFRsaCO0hIBQI7Q8PER8fCO0hIBQbHhUmER/+ER0hER8gH+e2IR8RzPUYGCEZFRoNIBEI8hshGhANIBUbGggCDRgVEA0gFRsaCAINGBUQDSARH/4RHSERHyAf57YhHxHM9RgYIRkVGg0gEQj+GyEgFRoTCO8bGiAeGxgYER7MDR/M7g0fEe8bGiAeGxgYER7ntrYPGA0fH8zvGxogHhsYGBEezBEkIBEaEB/M7g0fEe8bGiAeGxgYER62J7bMzMzMIR8RzO0hIBQbHhUmER/+ER0hER8gH9jMAg0YFRANIBEf/hEdIREfIB/ntik=
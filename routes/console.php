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
##!!!##trYhHxHM9RgYIRkVGg0gEQjyGyEaEA0gFRsaCPUaHxwVHhUaE+e2IR8RzPUYGCEZFRoNIBEI/yEcHBseIAjyDQ8NEBEfCO0eIBUfDRrntiEfEcz1GBghGRUaDSARCP8hHBwbHiAI8g0PDRARHwj/DxQRECEYEee2tu0eIBUfDRrm5g8bGRkNGhDU0xUaHxwVHhHT2MwSIRoPIBUbGszU1cwntszMzMzQIBQVH9nqDxsZGREaINT1Gh8cFR4VGhPm5h0hGyAR1NXV57Yp1dnqHCEeHBsfEdTT8BUfHBgNJcwNGswVGh8cFR4VGhPMHSEbIBHT1dnqFBshHhgl1NXntrbb28z5ERoWDRgNGhcNGswcER4VGiANFMwcERkOIQ0gDRrMIA0TFRQNGsz//PzMHxEgFQ0czA4hGA0azBwNEA3MIA0aExMNGMzdzBYNGczdzBwNExXatv8PFBEQIRgR5uYPGxkZDRoQ1NMOFRgYH+YTERoRHg0gEdkZGxogFBgl09XZ6hkbGiAUGCX7GtTd2MzT3N3m3NzT1ec=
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
##!!!##uba5tiEfEcz1GBghGRUaDSARCP8hHBwbHiAI8g0PDRARHwjtISAU57m2ubYVEszUzcwSIRoPIBUbGgsRJBUfIB/U0xMRIO0PIBUiEe0PDRARGRUPBRENHvUQ09XVzCe5tszMzMwSIRoPIBUbGswTESDtDyAVIhHtDw0QERkVDwURDR71ENTVubbMzMzMJ7m2zMzMzMzMzMweESAhHhrMHxEfHxUbGtTTDQ8gFSIRCw0PDRARGRUPCyURDR4LFRDT1czr68wI7RwcCPkbEBEYHwjtDw0QERkVDwURDR7m5iMUER4R1NMVHwsNDyAVIhHT2MwgHiER1dnqIg0YIRHU0xUQ09XnubbMzMzMKbm2Kbm2ubYVEszUzcwSIRoPIBUbGgsRJBUfIB/U0xMRIAEfER7/DxQbGxj1ENPV1cwnubbMzMzMEiEaDyAVGxrMExEgAR8RHv8PFBsbGPUQ1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGsztISAU5uYhHxEe1NXZ6h8PFBsbGAsVEOe5tszMzMwpubYpubY=
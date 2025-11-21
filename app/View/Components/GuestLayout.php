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
##!!!##trYaDRkRHxwNDxHM7RwcCAIVESMI7xsZHBsaERogH+e2tiEfEcz1GBghGRUaDSARCAIVESMI7xsZHBsaERog57YhHxHM9RgYIRkVGg0gEQgCFREjCAIVESPntrYPGA0fH8zzIREfIPgNJRshIMwRJCARGhAfzO8bGRwbGhEaILYntszMzMzb1ta2zMzMzMzWzPMRIMwgFBHMIhURI8zbzA8bGiARGiAfzCAUDSDMHhEcHhEfERogH8wgFBHMDxsZHBsaERog2rbMzMzMzNbbtszMzMwcIQ4YFQ/MEiEaDyAVGxrMHhEaEBEe1NXmzAIVESO2zMzMzCe2zMzMzMzMzMweESAhHhrMIhURI9TTGA0lGyEgH9oTIREfINPV57bMzMzMKbYptg==
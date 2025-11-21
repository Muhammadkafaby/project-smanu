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
##!!!##trYaDRkRHxwNDxHM7RwcCPkbEBEYH+e2tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPINDyAbHhURHwj0DR/yDQ8gGx4l57YhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe2tg8YDR8fzP4REiEaEMwRJCARGhAfzPkbEBEYtie2zMzMzCEfEcz0DR/yDQ8gGx4l57a2zMzMzNvW1rbMzMzMzNbMABQRzA0gIB4VDiEgER/MIBQNIMwNHhHMGQ0fH8wNHx8VExoNDhgR2rbMzMzMzNa2zMzMzMzWzOwiDR7MDR4eDSXoFRog2MwfIB4VGhPqtszMzMzM1tu2zMzMzBweGyARDyAREMzQEhUYGA0OGBHM6cwHtszMzMzMzMzM0x8gIRARGiALFRDT2LbMzMzMzMzMzNMcDSUZERogCxUQ09i2zMzMzMzMzMzTDRkbIRog09i2zMzMzMzMzMzTHhENHxsa09i2zMzMzMzMzMzTIR8RHgsVENPYtszMzMzMzMzM0x4REiEaEAsQDSAR09i2zMzMzAnntrbMzMzM29bWtszMzMzM1szzESDMIBQRzB8gIRARGiDMIBQNIMwbIxofzCAUEcweERIhGhDatszMzMzM1tu2zMzMzBwhDhgVD8wSIRoPIBUbGswfICEQERog1NW2zMzMzCe2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T/ICEQERog5uYPGA0fH9XntszMzMwptrbMzMzM29bWtszMzMzM1szzESDMIBQRzBwNJRkRGiDMDR8fGw8VDSAREMwjFSAUzCAUEcweERIhGhDatszMzMzM1tu2zMzMzBwhDhgVD8wSIRoPIBUbGswcDSUZERog1NW2zMzMzCe2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T8DSUZERog5uYPGA0fH9XntszMzMwptrbMzMzM29bWtszMzMzM1szzESDMIBQRzCEfER7M1A4RGhANFA0eDdXMIxQbzBweGw8RHx8REMwgFBHMHhESIRoQ2rbMzMzMzNbbtszMzMwcIQ4YFQ/MEiEaDyAVGxrMIR8RHtTVtszMzMwntszMzMzMzMzMHhEgIR4azNAgFBUf2eoOERgbGhMfABvUAR8RHubmDxgNHx/V57bMzMzMKbYp
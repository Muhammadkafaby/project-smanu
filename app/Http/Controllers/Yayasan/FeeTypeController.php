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
##!!!##uba5thoNGREfHA0PEcztHBwI9CAgHAjvGxogHhsYGBEeHwgFDSUNHw0a57m2ubYhHxHM7RwcCPQgIBwI7xsaIB4bGBgRHh8I7xsaIB4bGBgRHue5tiEfEcztHBwI+RsQERgfCP8PFBsbGOe5trm2DxgNHx/M8hERACUcEe8bGiAeGxgYER7MESQgERoQH8zvGxogHhsYGBEeubYnubbMzMzMHCEOGBUPzBIhGg8gFRsazBUaEBEk1NW5tszMzMwnubbMzMzMzMzMzNAfDxQbGxgfzOnM/w8UGxsY5uYjFSAU1Ae5tszMzMzMzMzMzMzMzNvbzO0ZDhUYzA4VDSUNzBkNHx8NGMzXzCANExUUDRoaJQ25tszMzMzMzMzMzMzMzNMZDR8f8hERACUcER/aDhUYGB/T2Lm2ubbMzMzMzMzMzMzMzMzb28ztGQ4VGMwOFQ0lDcwVGhAVIhUQIQ0YzNfMIA0TFRQNGszXzBIREQAlHBHM18wfICEQERogubbMzMzMzMzMzMzMzMzTFRoQFSIVECENGPIREQAlHBEf2g4VGBgf2hIREQAlHBHT2Lm2zMzMzMzMzMzMzMzM0xUaEBUiFRAhDRjyEREAJRwRH9ofICEQERog07m2zMzMzMzMzMwJ1dnqExEg1NXnuba5tszMzMzMzMzMHhEgIR4azCIVESPU0yUNJQ0fDRraEhER2SAlHBEf2hUaEBEk09jMDxsZHA0PINTTHw8UGxsYH9PV1ee5tszMzMwpubYpubY=
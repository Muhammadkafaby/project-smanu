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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5trm2DxgNHx/M/hES/xcVGBjyFREYEMwRJCARGhAfzPkbEBEYubYnubbMzMzMHB4bIBEPIBEQzNAgDQ4YEczpzNMeERILHxcVGBgLEhURGBAf0+e5trm2zMzMzBweGyARDyAREMzQEhUYGA0OGBHM6cwH0w8bEBHT2MzTGg0ZEdPYzNMYESIRGNPYzNMVHwsNDyAVIhHTCee5trm2zMzMzBweGyARDyAREMzQDw0fIB/M6cwHubbMzMzMzMzMzNMVHwsNDyAVIhHTzOnqzNMOGxsYEQ0a09i5tszMzMwJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazBweGxMeDRkf1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqFA0f+Q0aJdT+ERL/FxUYGPweGxMeDRnm5g8YDR8f2MzTHxcVGBgLEhURGBALFRDT1ee5tszMzMwpubYpubY=
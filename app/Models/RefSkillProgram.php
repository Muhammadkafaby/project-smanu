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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5trm2DxgNHx/M/hES/xcVGBj8HhsTHg0ZzBEkIBEaEB/M+RsQERi5tie5tszMzMwcHhsgEQ8gERDM0CANDhgRzOnM0x4REgsfFxUYGAscHhsTHg0ZH9Pnuba5tszMzMzb28yOWDGbZDvM9A0cIR/M0xgRIhEY08wQDR4VzBIVGBgNDhgRzNQXGxgbGRolDcwNEA3MEBXMEhURGBDVubbMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAfTHxcVGBgLEhURGBALFRDT2MzTDxsQEdPYzNMaDRkR09jM0xUfCw0PIBUiEdMJ57m2ubbMzMzMHB4bIBEPIBEQzNAPDR8gH8zpzAe5tszMzMzMzMzM0xUfCw0PIBUiEdPM6erM0w4bGxgRDRrT2Lm2zMzMzAnnuba5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMEhURGBDU1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/hES/xcVGBjyFREYEObmDxgNHx/YzNMfFxUYGAsSFREYEAsVENPV57m2zMzMzCm5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswZDRYbHh/U1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoUDR/5DRol1P4REvkNFhse5uYPGA0fH9jM0x8XFRgYCxweGxMeDRkLFRDT1ee5tszMzMwpuba5tszMzMzb28wUERgcER7mzBIVGCARHswOER4QDR8NHhcNGswWERoWDRoTzBgRIw0gzBIVERgQ2hgRIhEYubbMzMzMHCEOGBUPzBIhGg8gFRsazB8PGxwR8hse+BEiERjU0B3YzB8gHhUaE8zQGBEiERjvGxAR1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAd2eojFBEeEfQNH9TTEhURGBDT2MwSGtTQI9XM6erM0CPZ6iMUER4R1NMYESIRGNPYzNAYESIRGO8bEBHV1ee5tszMzMwpubYpubY=
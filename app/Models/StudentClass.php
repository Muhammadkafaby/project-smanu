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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2IR8RzO0cHAj5GxARGB8IAB4NFSAfCO4RGBsaEx8AG/8PFBsbGOfM29vM6NnZzADt+e7t9O36uba5trm2DxgNHx/M/yAhEBEaIO8YDR8fzBEkIBEaEB/M+RsQERi5tie5tszMzMwhHxHM9A0f8g0PIBseJdjM7hEYGxoTHwAb/w8UGxsY58zb28zo2dnMAO357u307fq5trm2zMzMzBweGyARDyAREMzQIA0OGBHM6czTHyAhEBEaIAsPGA0fHxEf0+e5trm2zMzMzBweGyARDyAREMzQEhUYGA0OGBHM6cwHubbMzMzMzMzMzNMaDRkR09i5tszMzMzMzMzM0xkNFhseCxUQ09i5tszMzMzMzMzM0xMeDRARCxgRIhEY09i5tszMzMzMzMzM0x8PFBsbGAsVENPYubbMzMzMzMzMzNMNDw0QERkVDwslEQ0eCxUQ09i5tszMzMwJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazA0PDRARGRUPBRENHtTVubbMzMzMJ7m2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9TtDw0QERkVDwURDR7m5g8YDR8f1ee5tszMzMwpuba5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMERoeGxgYGREaIB/U1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoUDR/5DRol1P8gIRARGiDxGh4bGBgZERog5uYPGA0fH9jM0w8YDR8fCxUQ09XnubbMzMzMKbm2ubbMzMzM29bWubbMzMzMzNbMjkgxzPL1BPHw5sz5ERoNGQ4NFBcNGsweERgNHxXMFxHMGRsQERjM/w8UGxsY2rm2zMzMzMzW27m2zMzMzBwhDhgVD8wSIRoPIBUbGswfDxQbGxjU1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/w8UGxsY5uYPGA0fH9XnubbMzMzMKbm2zMzMzBwhDhgVD8wSIRoPIBUbGswZDRYbHtTVubbMzMzMJ7m2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T5DRYbHubmDxgNHx/YzNMZDRYbHgsVENPV57m2zMzMzCm5tik=
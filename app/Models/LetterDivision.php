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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCP4RGA0gFRsaHwjuERgbGhMfABv5DRol57m2IR8RzO0cHAj5GxARGB8IAB4NFSAfCO4RGBsaEx8AG/8PFBsbGOe5trm2DxgNHx/M+BEgIBEe8BUiFR8VGxrMESQgERoQH8z5GxARGLm2J7m2zMzMzCEfEczuERgbGhMfABv/DxQbGxjnubbMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAfTGg0ZEdPY0w8bEBHTCee5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswhHxEeH9TV5szuERgbGhMfABv5DRolzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoOERgbGhMfABv5DRol1AEfER7m5g8YDR8f2MzTEBUiFR8VGxoLIR8RHtPYzNMYESAgER4LEBUiFR8VGxoLFRDT2MzTIR8RHgsVENPV57m2zMzMzCm5tim5tg==
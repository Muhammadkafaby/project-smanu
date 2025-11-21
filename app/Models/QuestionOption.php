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
##!!!##ubYaDRkRHxwNDxHM7RwcCPkbEBEYH+e5trm2IR8RzPUYGCEZFRoNIBEI8A0gDQ4NHxEI8RgbHSERGiAI8g0PIBseFREfCPQNH/INDyAbHiXnubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5trm2DxgNHx/M/SERHyAVGxr7HCAVGxrMESQgERoQH8z5GxARGLm2J7m2zMzMzCEfEcz0DR/yDQ8gGx4l57m2ubbMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAe5tszMzMzMzMzM0x0hER8gFRsaCxUQ09i5tszMzMzMzMzM0w8bGiARGiALFCAZGNPYubbMzMzMzMzMzNMVHwsPGx4eEQ8g09i5tszMzMwJ57m2ubbMzMzM29vM/hEYDR8V5sz7HB8VzBUaFcwZFRgVF8wfDSAhzP8bDRi5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMHSERHyAVGxrU1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/SERHyAVGxrm5g8YDR8f1ee5tszMzMwpubYpubY=
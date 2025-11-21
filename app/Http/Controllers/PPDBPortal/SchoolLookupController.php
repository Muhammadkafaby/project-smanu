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
##!!!##trYaDRkRHxwNDxHM7RwcCPQgIBwI7xsaIB4bGBgRHh8I/Pzw7vwbHiANGOe2tiEfEcztHBwI9CAgHAjvGxogHhsYGBEeHwjvGxogHhsYGBEe57YhHxHM7RwcCPkbEBEYHwj/DxQbGxj+ERIRHhEaDxHnzNvbzOjZ2czw9fPt+gD1zBANHhXM/w8UGxsYtiEfEcz1GBghGRUaDSARCPQgIBwI/hEdIREfIOe2tg8YDR8fzP8PFBsbGPgbGxchHO8bGiAeGxgYER7MESQgERoQH8zvGxogHhsYGBEetie2zMzMzNvW1rbMzMzMzNbM+REaDw0eFcwfERcbGA0UzA4RHhANHw0eFw0azB0hER4lzCEaICEXzBAVEyEaDRcNGswbGBEUzAAbGf8RGBEPINq2zMzMzMzWtszMzMzM1szsHA0eDRnMzAj1GBghGRUaDSARCPQgIBwI/hEdIREfIMzM0B4RHSERHyC2zMzMzMzWzOweESAhHhrMCPUYGCEZFRoNIBEI9CAgHAj2Hxsa/hEfHBsaHxG2zMzMzMzW27bMzMzMHCEOGBUPzBIhGg8gFRsazB8RDR4PFNT+ER0hER8gzNAeER0hER8g1bbMzMzMJ7bMzMzMzMzMzNAfEQ0eDxT9IREeJczpzNAeER0hER8g2eoVGhwhINTTHdPYzNPT1ee2tszMzMzMzMzM29vM/SERHiXMFxHMIA0OERjMHw8UGxsYCx4REhEeERoPER+2zMzMzMzMzMzQHw8UGxsYH8zpzP8PFBsbGP4REhEeERoPEebmHSERHiXU1czb28zo2dnM8PXz7foA9cwQDR4VzP8PFBsbGObmHSERHiXU1bbMzMzMzMzMzMzMzMzZ6iMUER4R1NMaDRkR09jM0xUYFRcR09jM09HTzNrM0B8RDR4PFP0hER4lzNrM09HT1bbMzMzMzMzMzMzMzMzZ6hseEBEe7iXU0xoNGRHT1bbMzMzMzMzMzMzMzMzZ6hgVGRUg1N7c1bbMzMzMzMzMzMzMzMzZ6hMRINQH0xUQ09jM0xoNGRHMDR/MIBEkINPYzNMaHB8a0wnV57a2zMzMzMzMzMweESAhHhrMHhEfHBsaHxHU1dnqFh8bGtTQHw8UGxsYH9XntszMzMwptik=
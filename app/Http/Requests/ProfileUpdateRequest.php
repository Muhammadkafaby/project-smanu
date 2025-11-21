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
##!!!##trYaDRkRHxwNDxHM7RwcCPQgIBwI/hEdIREfIB/ntrYhHxHM7RwcCPkbEBEYHwgBHxEe57YhHxHM9RgYIRkVGg0gEQjyGyEaEA0gFRsaCPQgIBwI8hseGf4RHSERHyDntiEfEcz1GBghGRUaDSARCAINGBUQDSAVGxoI/iEYEee2tg8YDR8fzPweGxIVGBEBHBANIBH+ER0hER8gzBEkIBEaEB/M8hseGf4RHSERHyC2J7bMzMzM29bWtszMzMzM1szzESDMIBQRzCINGBUQDSAVGxrMHiEYER/MIBQNIMwNHBwYJcwgG8wgFBHMHhEdIREfINq2zMzMzMzWtszMzMzM1szsHhEgIR4azA0eHg0l6B8gHhUaE9jMCPUYGCEZFRoNIBEI7xsaIB4NDyAfCAINGBUQDSAVGxoIAg0YFRANIBUbGv4hGBEoDR4eDSXoGRUkERDqKB8gHhUaE+q2zMzMzMzW27bMzMzMHCEOGBUPzBIhGg8gFRsazB4hGBEf1NXmzA0eHg0ltszMzMwntszMzMzMzMzMHhEgIR4azAe2zMzMzMzMzMzMzMzM0xoNGRHTzOnqzAfTHhEdIRUeERDT2MzTHyAeFRoT09jM0xkNJObe4eHTCdi2zMzMzMzMzMzMzMzM0xEZDRUY08zp6swHtszMzMzMzMzMzMzMzMzMzMzTHhEdIRUeERDT2LbMzMzMzMzMzMzMzMzMzMzM0x8gHhUaE9PYtszMzMzMzMzMzMzMzMzMzMzTGBsjER4PDR8R09i2zMzMzMzMzMzMzMzMzMzMzNMRGQ0VGNPYtszMzMzMzMzMzMzMzMzMzMzTGQ0k5t7h4dPYtszMzMzMzMzMzMzMzMzMzMz+IRgR5uYhGhUdIRHUAR8RHubmDxgNHx/V2eoVExobHhHU0CAUFR/Z6iEfER7U1dnqFRDV2LbMzMzMzMzMzMzMzMwJ2LbMzMzMzMzMzAnntszMzMwptim2
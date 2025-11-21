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
##!!!##ubYaDRkRHxwNDxHM7RwcCPkbEBEYH+e5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPINDyAbHhURHwj0DR/yDQ8gGx4l57m2IR8RzPUYGCEZFRoNIBEI8A0gDQ4NHxEI8RgbHSERGiAI+RsQERjnubYPGA0fH8wAER8g7SAgERkcIMwRJCARGhAfzPkbEBEYubYnubbMzMzMIR8RzPQNH/INDyAbHiXnubbMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAfTHyAhEBEaIAsVENPYzNMfIA0eIAsgFRkR09jM0xEaEAsgFRkR09jM0x8PGx4R09jM0x0hER8gFRsaHwsbHhARHtPYzNMNGh8jER4f0wnnubbMzMzMHB4bIBEPIBEQzNAPDR8gH8zpzAe5tszMzMzMzMzM0x0hER8gFRsaHwsbHhARHtPM6erM0w0eHg0l09i5tszMzMzMzMzM0w0aHyMRHh/TzOnqzNMNHh4NJdPYubbMzMzMzMzMzNMfIA0eIAsgFRkR08zp6szTEA0gESAVGRHT2Lm2zMzMzMzMzMzTERoQCyAVGRHTzOnqzNMQDSARIBUZEdPYubbMzMzMCee5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMHyAhEBEaINTVzCfMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/yAhEBEaIObmDxgNHx/V58wpubYp
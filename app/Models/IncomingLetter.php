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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCP4RGA0gFRsaHwjuERgbGhMfABvnuba5tg8YDR8fzPUaDxsZFRoT+BEgIBEezBEkIBEaEB/M+RsQERi5tie5tszMzMwcHhsgEQ8gERDM0BIVGBgNDhgRzOnMB7m2zMzMzMzMzMzTHw8UGxsYCxUQ09jM0w0PDRARGRUPCyURDR4LFRDT2Mzb28zo2dnMAA0ZDg0UFw0azBUaFbm2zMzMzMzMzMzTGBEgIBEeCxAVIhUfFRsaCxUQ09jTEh4bGQsaDRkR09jTESQgER4aDRgLGiEZDhEe09jTHhEPERUiERALEA0gEdPYubbMzMzMzMzMzNMfIQ4WEQ8g09jTHw8NGgscDSAU09jTDx4RDSAREAsOJdO5tszMzMwJ57m2ubbMzMzMHB4bIBEPIBEQzNAPDR8gH8zpzAe5tszMzMzMzMzM0x4RDxEVIhEQCxANIBHTzOnqzNMQDSAR09i5tszMzMwJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazBAVIhUfFRsa1NXmzO4RGBsaEx8AG8wnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1PgRICARHvAVIhUfFRsa5uYPGA0fH9jM0xgRICARHgsQFSIVHxUbGgsVENPV57m2zMzMzCm5tim5tg==
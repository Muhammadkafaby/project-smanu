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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2ubYPGA0fH8z8HyAf8BUfDxUcGBUaEe8UEQ8XzBEkIBEaEB/M+RsQERi5tie5tszMzMwhHxHM9A0f8g0PIBseJee5trm2zMzMzBweGyARDyAREMzQIA0OGBHM6czTHB8gHwsQFR8PFRwYFRoRCw8UEQ8XH9PnubbMzMzMHB4bIBEPIBEQzNATIQ0eEBEQzOnMBwnnuba5tszMzMwcHhsgEQ8gERDM0A8NHyAfzOnMB7m2zMzMzMzMzMzTFA0VHgsbF9PMzMzMzMzMzOnqzNMOGxsYEQ0a09i5tszMzMzMzMzM0yEaFRIbHhkLGxfTzMzMzMzp6szTDhsbGBENGtPYubbMzMzMzMzMzNMNICARGhANGg8RCxsX08zM6erM0w4bGxgRDRrT2Lm2zMzMzMzMzMzTDxQRDxcREAsNINPMzMzMzOnqzNMQDSARIBUZEdPYubbMzMzMCee5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswfICEQERog1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1P8gIRARGiDm5g8YDR8f1ee5tszMzMwpuba5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMDxQRDxcRHtTVubbMzMzMJ7m2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9QBHxEe5uYPGA0fH9jM0w8UEQ8XERALDiXT1ee5tszMzMwpubYpubY=
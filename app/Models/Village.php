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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2ubYPGA0fH8wCFRgYDRMRzBEkIBEaEB/M+RsQERjMJ7m2zMzMzBwhDhgVD8zQIBUZER8gDRkcH8zpzBINGB8R57m2zMzMzBwhDhgVD8zQFRoPHhEZERogFRoTzOnMEg0YHxHnubbMzMzMHB4bIBEPIBEQzNAXESUAJRwRzOnM0x8gHhUaE9PnubbMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAfTFRDT2NMQFR8gHhUPIAsVENPY0xoNGRHTCee5tszMzMwcHhsgEQ8gERDM0CANDhgRzOnM0yIVGBgNExEf0+e5tim5tg==
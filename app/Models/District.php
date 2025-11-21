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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2ubYPGA0fH8zwFR8gHhUPIMwRJCARGhAfzPkbEBEYzCe5tszMzMwcIQ4YFQ/M0CAVGREfIA0ZHB/M6cwSDRgfEee5tszMzMwcIQ4YFQ/M0BUaDx4RGREaIBUaE8zpzBINGB8R57m2zMzMzBweGyARDyAREMzQFxElACUcEczpzNMfIB4VGhPT57m2zMzMzBweGyARDyAREMzQEhUYGA0OGBHM6cwH0xUQ09jTHhETERoPJQsVENPY0xoNGRHTCee5tszMzMwcHhsgEQ8gERDM0CANDhgRzOnM0xAVHyAeFQ8gH9PnubYpubY=
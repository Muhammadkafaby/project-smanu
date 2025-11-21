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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCP4RGA0gFRsaHwjuERgbGhMfABvnubYhHxHM7RwcCPkbEBEYHwgAHg0VIB8I7hEYGxoTHwAb/w8UGxsY57m2ubYPGA0fH8z4ESAgER7tICANDxQZERogzBEkIBEaEB/M+RsQERi5tie5tszMzMwhHxHM7hEYGxoTHwAb/w8UGxsY57m2zMzMzBweGyARDyAREMzQEhUYGA0OGBHM6cwH0xgRICARHgsVENPY0xwNIBTT2NMbHhUTFRoNGAsaDRkR0wnnuba5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMGBEgIBEe1NXmzO4RGBsaEx8AG8wnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1PgRICARHubmDxgNHx/V57m2zMzMzCm5tim5tg==
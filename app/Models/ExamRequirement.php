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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2ubYPGA0fH8zxJA0Z/hEdIRUeERkRGiDMESQgERoQH8z5GxARGLm2J7m2zMzMzCEfEcz0DR/yDQ8gGx4l57m2zMzMzBweGyARDyAREMzQEyENHhAREMzpzAcJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazBEkDRkAJRwR1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1PEkDRkAJRwR5uYPGA0fH9XnubbMzMzMKbm2zMzMzBwhDhgVD8wSIRoPIBUbGswSEREAJRwR1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1PIREQAlHBHm5g8YDR8f1ee5tszMzMwpubYp
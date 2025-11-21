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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2uba5tg8YDR8fzP8gIRARGiDtICARGhANGg8RzBEkIBEaEB/M+RsQERjMJ7m2zMzMzBweGyARDyAREMzQEyENHhAREMzpzAcJ57m2zMzMzBwhDhgVD8wSIRoPIBUbGswfICEQERog1NUnzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1P8gIRARGiDm5g8YDR8f1efMKbm2zMzMzBwhDhgVD8wSIRoPIBUbGswfDxQbGxjU1SfMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/w8UGxsY5uYPGA0fH9XnzCm5tim5tg==
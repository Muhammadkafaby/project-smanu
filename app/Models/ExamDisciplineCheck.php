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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2ubYPGA0fH8zxJA0Z8BUfDxUcGBUaEe8UEQ8XzBEkIBEaEB/M+RsQERi5tie5tszMzMwhHxHM9A0f8g0PIBseJee5tszMzMwcHhsgEQ8gERDM0BMhDR4QERDM6cwHCee5trm2zMzMzBweGyARDyAREMzQDw0fIB/M6cwHubbMzMzMzMzMzNMVHwsNHBweGyIRENPM6erM0w4bGxgRDRrT2Lm2zMzMzMzMzMzTDxQRDxcREAsNINPM6erM0xANIBEgFRkR09i5tszMzMwJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazBEkDRkAJRwR1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1PEkDRkAJRwR5uYPGA0fH9XnubbMzMzMKbm2ubbMzMzMHCEOGBUPzBIhGg8gFRsazB8gIRARGiDU1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/yAhEBEaIObmDxgNHx/V57m2zMzMzCm5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswPFBEPFxEe1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1AEfER7m5g8YDR8f2MzTDxQRDxcREAsOJQshHxEeCxUQ09XnubbMzMzMKbm2KQ==
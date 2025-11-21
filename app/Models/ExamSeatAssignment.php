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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2ubYPGA0fH8zxJA0Z/xENIO0fHxUTGhkRGiDMESQgERoQH8z5GxARGLm2J7m2zMzMzCEfEcz0DR/yDQ8gGx4l57m2ubbMzMzM29bWubbMzMzMzNbMABQRzA0gIB4VDiEgER/MIBQNIMwNHhHMGQ0fH8wNHx8VExoNDhgR2rm2zMzMzMzWubbMzMzMzNbM7CINHswNHh4NJegVGiDYzB8gHhUaE+q5tszMzMzM1tu5tszMzMwcHhsgEQ8gERDM0BMhDR4QERDM6cwHCee5trm2zMzMzNvW1rm2zMzMzMzWzPkRGhAREhUaFR8VFw0azB4RGA0fFczOGRUYFRfOzBcRzCANDhEYzA0PDR4NzCEWFQ0a2rm2zMzMzMzW27m2zMzMzBwhDhgVD8wSIRoPIBUbGswRJA0ZACUcEdTVubbMzMzMJ7m2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9TxJA0ZACUcEebmDxgNHx/V57m2zMzMzCm5trm2zMzMzNvW1rm2zMzMzMzWzPkRGhAREhUaFR8VFw0azB4RGA0fFczOGRUYFRfOzBcRzCANDhEYzB8VHyMN2rm2zMzMzMzW27m2zMzMzBwhDhgVD8wSIRoPIBUbGswfICEQERog1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1P8gIRARGiDm5g8YDR8f1ee5tszMzMwpubYp
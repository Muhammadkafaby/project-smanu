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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5trm2DxgNHx/M7R4eEQ0ezBEkIBEaEB/M+RsQERi5tie5tszMzMwcHhsgEQ8gERDM0BIVGBgNDhgRzOnMB7m2zMzMzMzMzMzTHyAhEBEaIAsVENPYubbMzMzMzMzMzNMNDw0QERkVDwslEQ0eCxUQ09i5tszMzMzMzMzM0yAlHBHT2Mzb28wPGxogGxTmzB8cHNjMGRscENjMGQ0gHhUXIRgNHxW5tszMzMzMzMzM0w0ZGyEaINPYubbMzMzMCee5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswfICEQERog1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1P8gIRARGiDm5g8YDR8f2MzTHyAhEBEaIAsVENPV57m2zMzMzCm5tim5tg==
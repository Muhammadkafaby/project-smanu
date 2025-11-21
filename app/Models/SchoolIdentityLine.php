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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5trm2DxgNHx/M/w8UGxsY9RARGiAVICX4FRoRzBEkIBEaEB/M+RsQERi5tie5tszMzMwcHhsgEQ8gERDM0CANDhgRzMzM6czTHw8UGxsYCxUQERogFSAlCxgVGhEf0+e5tszMzMwcHhsgEQ8gERDM0BMhDR4QERDM6cwHCee5tszMzMwcHhsgEQ8gERDM0A8NHyAfzMzM6cwHubbMzMzMzMzMzNMVHwsOGxgQ08zp6szTDhsbGBENGtPYubbMzMzMzMzMzNMSGxogCx8VJhHTzOnqzNMVGiARExEe09i5tszMzMzMzMzM0x8bHiALGx4QER7TzOnqzNMVGiARExEe09i5tszMzMwJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazB8PFBsbGNTVubbMzMzMJ7m2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T/DxQbGxjm5g8YDR8f1ee5tszMzMwpubYpubY=
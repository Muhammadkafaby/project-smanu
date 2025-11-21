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
##!!!##trYaDRkRHxwNDxHM7RwcCPkbEBEYH+e2tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPINDyAbHhURHwj0DR/yDQ8gGx4l57YhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe2tg8YDR8fzPwcEA7+ERMVHyAeDSAVGxrMESQgERoQH8z5GxARGLYntszMzMwhHxHM9A0f8g0PIBseJee2tszMzMwcHhsgEQ8gERDM0BIVGBgNDhgRzOnMB7bMzMzMzMzMzNMfICEQERogCxUQ09i2zMzMzMzMzMzTGQ0WGx4LFRDT2LbMzMzMzMzMzNMcDSUZERogCxUQ09i2zMzMzMzMzMzTHhETFR8gHg0gFRsaCxohGQ4RHtPYtszMzMwJ57a2zMzMzBwhDhgVD8wSIRoPIBUbGswfICEQERog1NW2zMzMzCe2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T/ICEQERog5uYPGA0fH9XntszMzMwptrbMzMzMHCEOGBUPzBIhGg8gFRsazBkNFhse1NW2zMzMzCe2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T5DRYbHubmDxgNHx/V57bMzMzMKba2zMzMzBwhDhgVD8wSIRoPIBUbGswcDSUZERog1NW2zMzMzCe2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T8DSUZERog5uYPGA0fH9XntszMzMwptik=
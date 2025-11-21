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
##!!!##thoNGREfHA0PEcztHBwI+RsQERgf57YhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee2IR8RzPUYGCEZFRoNIBEI8A0gDQ4NHxEI8RgbHSERGiAI+RsQERjntg8YDR8fzP8PFBsbGP4REhEeERoPEcwRJCARGhAfzPkbEBEYzCe2zMzMzCEfEcz0DR/yDQ8gGx4l57bMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAfTGg0ZEdPY0xocHxrT2NMYESIRGNPY0xAVHyAeFQ8g09jTHhETERoPJdPY0xweGyIVGg8R09jTHxshHg8R0wnntik=
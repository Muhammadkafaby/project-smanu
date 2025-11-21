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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgfCP8PGxwRH+e5trm2IR8RzPUYGCEZFRoNIBEI8A0gDQ4NHxEI8RgbHSERGiAI7iEVGBARHue5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2IR8RzPUYGCEZFRoNIBEI8A0gDQ4NHxEI8RgbHSERGiAI/w8bHBHnubYhHxHM9RgYIRkVGg0gEQj/IRwcGx4gCPINDw0QER8I7SEgFOe5trm2DxgNHx/M/w8UGxsY/w8bHBHMFRkcGBEZERogH8z/DxscEbm2J7m2zMzMzBwhDhgVD8wSIRoPIBUbGswNHBwYJdTuIRUYEBEezNAOIRUYEBEe2Mz5GxARGMzQGRsQERjVubbMzMzMJ7m2zMzMzMzMzMwVEszU7SEgFObmDxQRDxfU1czS0sztISAU5uYhHxEe1NXZ6h4bGBHMzenpzNMlDSUNHw0a09XMJ7m2zMzMzMzMzMzMzMzM0A4hFRgQER7Z6iMUER4R1NAZGxARGNnqExEgAA0OGBHU1czazNPaHw8UGxsYCxUQ09jM7SEgFObmIR8RHtTV2eofDxQbGxgLFRDV57m2zMzMzMzMzMwpubbMzMzMKbm2KQ==
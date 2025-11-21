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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgfCAAeDRUgH+e5trm2IR8RzO0cHAj5GxARGB8I/w8bHBEfCP8PFBsbGP8PGxwR57m2IR8RzO0cHAj5GxARGB8I/w8UGxsY57m2IR8RzPUYGCEZFRoNIBEI/yEcHBseIAjyDQ8NEBEfCO0hIBTnuba5tiAeDRUgzO4RGBsaEx8AG/8PFBsbGLm2J7m2zMzMzBweGyARDyAREMwfIA0gFQ/MEiEaDyAVGxrMDhsbIO4RGBsaEx8AG/8PFBsbGNTVubbMzMzMJ7m2zMzMzMzMzMwfIA0gFQ/m5g0QEPMYGw4NGP8PGxwR1BoRI8z/DxQbGxj/DxscEdXnuba5tszMzMzMzMzMHyANIBUP5uYPHhENIBUaE9QSIRoPIBUbGszU0BkbEBEY1cwnubbMzMzMzMzMzMzMzMwVEszU7SEgFObmDxQRDxfU1czS0sztISAU5uYhHxEe1NXZ6h4bGBHMzenpzNMlDSUNHw0a09XMJ7m2zMzMzMzMzMzMzMzMzMzMzNAZGxARGNnqHw8UGxsYCxUQzOnM7SEgFObmIR8RHtTV2eofDxQbGxgLFRDnubbMzMzMzMzMzMzMzMwpubbMzMzMzMzMzCnV57m2zMzMzCm5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswfDxQbGxjU1bm2zMzMzCe5tszMzMzMzMzMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/w8UGxsY5uYPGA0fH9XnubbMzMzMKbm2KQ==
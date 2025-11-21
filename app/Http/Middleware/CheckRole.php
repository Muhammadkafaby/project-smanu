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
##!!!##trYaDRkRHxwNDxHM7RwcCPQgIBwI+RUQEBgRIw0eEee2tiEfEczvGBsfIR4R57YhHxHM9RgYIRkVGg0gEQj0ICAcCP4RHSERHyDntiEfEcz1GBghGRUaDSARCP8hHBwbHiAI8g0PDRARHwjtISAU57a2DxgNHx/M7xQRDxf+GxgRtie2zMzMzBwhDhgVD8wSIRoPIBUbGswUDRoQGBHU/hEdIREfIMzQHhEdIREfINjM7xgbHyEeEczQGhEkINjM2tra0B4bGBEf1bbMzMzMJ7bMzMzMzMzMzNvW1szsIg0ezAjtHBwI+RsQERgfCAEfER4oGiEYGMzQIR8RHszW27bMzMzMzMzMzNAhHxEezOnMCPUYGCEZFRoNIBEI/yEcHBseIAjyDQ8NEBEfCO0hIBTm5iEfER7U1ee2tszMzMzMzMzMFRLM1M3QIR8RHswoKMzN0CEfER7Z6hQNH+0aJf4bGBHU0B4bGBEf1dXMJ8zb28yOSDHM/xwNIBURtszMzMzMzMzMzMzMzA0OGx4g1ODc39jM0+33//H/zPD1APv47ffT1ee2zMzMzMzMzMwptszMzMzMzMzMHhEgIR4azNAaESQg1NAeER0hER8g1ee2zMzMzCm2KbY=
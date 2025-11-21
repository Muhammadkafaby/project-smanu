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
##!!!##trYaDRkRHxwNDxHM7RwcCPQgIBwI7xsaIB4bGBgRHh8I7SEgFOe2tiEfEcztHBwI9CAgHAjvGxogHhsYGBEeHwjvGxogHhsYGBEe57YhHxHM9RgYIRkVGg0gEQj0ICAcCP4REBUeEQ8g/hEfHBsaHxHntiEfEcz1GBghGRUaDSARCPQgIBwI/hEdIREfIOe2tg8YDR8fzPEZDRUYAhEeFRIVDw0gFRsa+hsgFRIVDw0gFRsa7xsaIB4bGBgRHswRJCARGhAfzO8bGiAeGxgYER62J7bMzMzM29bWtszMzMzM1sz/ERoQzA3MGhEjzBEZDRUYzCIRHhUSFQ8NIBUbGswaGyAVEhUPDSAVGxratszMzMzM1tu2zMzMzBwhDhgVD8wSIRoPIBUbGswfIBseEdT+ER0hER8gzNAeER0hER8g1ebM/hEQFR4RDyD+ER8cGxofEbbMzMzMJ7bMzMzMzMzMzBUSzNTQHhEdIREfINnqIR8RHtTV2eoUDR8CER4VEhUREPEZDRUY1NXVzCe2zMzMzMzMzMzMzMzMHhEgIR4azB4REBUeEQ8g1NXZ6hUaIBEaEBEQ1B4bISAR1NMQDR8UDhsNHhDT2MwNDh8bGCEgEebMEg0YHxHV1ee2zMzMzMzMzMwptrbMzMzMzMzMzNAeER0hER8g2eohHxEe1NXZ6h8RGhDxGQ0VGAIRHhUSFQ8NIBUbGvobIBUSFQ8NIBUbGtTV57a2zMzMzMzMzMweESAhHhrMDg0PF9TV2eojFSAU1NMfIA0gIR/T2MzTIhEeFRIVDw0gFRsa2RgVGhfZHxEaINPV57bMzMzMKbYptg==
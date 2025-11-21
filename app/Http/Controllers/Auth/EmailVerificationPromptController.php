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
##!!!##trYaDRkRHxwNDxHM7RwcCPQgIBwI7xsaIB4bGBgRHh8I7SEgFOe2tiEfEcztHBwI9CAgHAjvGxogHhsYGBEeHwjvGxogHhsYGBEe57YhHxHM9RgYIRkVGg0gEQj0ICAcCP4REBUeEQ8g/hEfHBsaHxHntiEfEcz1GBghGRUaDSARCPQgIBwI/hEdIREfIOe2IR8RzPUYGCEZFRoNIBEIAhURIwgCFREj57a2DxgNHx/M8RkNFRgCER4VEhUPDSAVGxr8HhsZHCDvGxogHhsYGBEezBEkIBEaEB/M7xsaIB4bGBgRHrYntszMzMzb1ta2zMzMzMzWzPAVHxwYDSXMIBQRzBEZDRUYzCIRHhUSFQ8NIBUbGswcHhsZHCDatszMzMzM1tu2zMzMzBwhDhgVD8wSIRoPIBUbGswLCxUaIhsXEdT+ER0hER8gzNAeER0hER8g1ebM/hEQFR4RDyD+ER8cGxofESgCFREjtszMzMwntszMzMzMzMzMHhEgIR4azNAeER0hER8g2eohHxEe1NXZ6hQNHwIRHhUSFREQ8RkNFRjU1bbMzMzMzMzMzMzMzMzMzMzMzMzMzOvMHhEQFR4RDyDU1dnqFRogERoQERDUHhshIBHU0xANHxQOGw0eENPYzA0OHxsYISAR5swSDRgfEdXVtszMzMzMzMzMzMzMzMzMzMzMzMzM5swiFREj1NMNISAU2iIRHhUSJdkRGQ0VGNPV57bMzMzMKbYptg==
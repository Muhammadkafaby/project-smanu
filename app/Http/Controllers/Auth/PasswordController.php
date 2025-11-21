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
##!!!##trYaDRkRHxwNDxHM7RwcCPQgIBwI7xsaIB4bGBgRHh8I7SEgFOe2tiEfEcztHBwI9CAgHAjvGxogHhsYGBEeHwjvGxogHhsYGBEe57YhHxHM9RgYIRkVGg0gEQj0ICAcCP4REBUeEQ8g/hEfHBsaHxHntiEfEcz1GBghGRUaDSARCPQgIBwI/hEdIREfIOe2IR8RzPUYGCEZFRoNIBEI/yEcHBseIAjyDQ8NEBEfCPQNHxTntiEfEcz1GBghGRUaDSARCAINGBUQDSAVGxoI/iEYER8I/A0fHyMbHhDntrYPGA0fH8z8DR8fIxseEO8bGiAeGxgYER7MESQgERoQH8zvGxogHhsYGBEetie2zMzMzNvW1rbMzMzMzNbMARwQDSARzCAUEcwhHxEe0x/MHA0fHyMbHhDatszMzMzM1tu2zMzMzBwhDhgVD8wSIRoPIBUbGswhHBANIBHU/hEdIREfIMzQHhEdIREfINXmzP4REBUeEQ8g/hEfHBsaHxG2zMzMzCe2zMzMzMzMzMzQIg0YFRANIBEQzOnM0B4RHSERHyDZ6iINGBUQDSARAxUgFO4NE9TTIRwQDSAR/A0fHyMbHhDT2MwHtszMzMzMzMzMzMzMzNMPIR4eERogCxwNHx8jGx4Q08zp6swH0x4RHSEVHhEQ09jM0w8hHh4RGiALHA0fHyMbHhDTCdi2zMzMzMzMzMzMzMzM0xwNHx8jGx4Q08zp6swH0x4RHSEVHhEQ09jM/A0fHyMbHhDm5hAREg0hGCAf1NXYzNMPGxoSFR4ZERDTCdi2zMzMzMzMzMwJ1ee2tszMzMzMzMzM0B4RHSERHyDZ6iEfER7U1dnqIRwQDSAR1Ae2zMzMzMzMzMzMzMzM0xwNHx8jGx4Q08zp6sz0DR8U5uYZDRcR1NAiDRgVEA0gERAH0xwNHx8jGx4Q0wnV2LbMzMzMzMzMzAnV57a2zMzMzMzMzMweESAhHhrMDg0PF9TV2eojFSAU1NMfIA0gIR/T2MzTHA0fHyMbHhDZIRwQDSARENPV57bMzMzMKbYptg==
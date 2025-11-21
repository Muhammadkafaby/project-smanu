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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAjyDQ8gGx4VER8I9A0f8g0PIBseJee5tiEfEcz1GBghGRUaDSARCPANIA0ODR8RCPEYGx0hERogCPkbEBEY57m2ubYPGA0fH8zyERHxJBEZHCAVGxrMESQgERoQH8z5GxARGLm2J7m2zMzMzCEfEcz0DR/yDQ8gGx4l57m2ubbMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAe5tszMzMzMzMzM0x8PFBsbGAsVENPYubbMzMzMzMzMzNMNDw0QERkVDwslEQ0eCxUQ09i5tszMzMzMzMzM0x8gIRARGiALFRDT2Lm2zMzMzMzMzMzTEhERCyAlHBELFRDT2Lm2zMzMzMzMzMzTHyANHiALHBEeFRsQ09i5tszMzMzMzMzM0xEaEAscER4VGxDT2Lm2zMzMzMzMzMzTHhEfHBsaHxUOGBELHBEeHxsa09i5tszMzMzMzMzM0xobIBEf09i5tszMzMzMzMzM0w8eEQ0gERALDiXT2Lm2zMzMzAnnuba5tszMzMwcHhsgEQ8gERDM0A8NHyAfzOnMB7m2zMzMzMzMzMzTHyANHiALHBEeFRsQ08zp6szTEA0gEdPYubbMzMzMzMzMzNMRGhALHBEeFRsQ08zp6szTEA0gEdPYubbMzMzMCee5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswfICEQERog1NXMJ8weESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T/ICEQERog5uYPGA0fH9XnzCm5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMEhERACUcEdTVzCfMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU8hERACUcEebmDxgNHx/V58wpubbMzMzMHCEOGBUPzBIhGg8gFRsazA8eEQ0gGx7U1cwnzB4RICEeGszQIBQVH9nqDhEYGxoTHwAb1AEfER7m5g8YDR8f2MzTDx4RDSAREAsOJdPV58wpubYp
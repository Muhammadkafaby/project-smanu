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
##!!!##thoNGREfHA0PEcztHBwI/xEeIhUPER/ntrYhHxHM7RwcCPkbEBEYHwj/ICEQERog57YhHxHM7RwcCPkbEBEYHwj/ICEQERog8RoeGxgYGREaIOe2IR8RzO8NHg4bGgjvDR4OGxrntrYPGA0fH8z/ICEQERog8RoeGxgYGREaIP8RHiIVDxG2J7bMzMzMHCEOGBUPzB8gDSAVD8wSIRoPIBUbGswRGh4bGBjU/yAhEBEaIMzQHyAhEBEaINjM7w0eDhsazNAQDSAR1bbMzMzMJ7bMzMzMzMzMzB4RICEeGsz/ICEQERog8RoeGxgYGREaIObmDx4RDSAR1Ae2zMzMzMzMzMzMzMzM0x8gIRARGiALFRDTzOnqzNAfICEQERog2eoVENi2zMzMzMzMzMzMzMzM0x8gDR4gCxANIBHTzOnqzNAQDSAR2LbMzMzMzMzMzAnV57bMzMzMKba2zMzMzBwhDhgVD8wfIA0gFQ/MEiEaDyAVGxrMESQVINT/ICEQERogzNAfICEQERog2MzvDR4OGxrM0BANIBHVtszMzMwntszMzMzMzMzM0BEaHhsYGBkRGiDM6czQHyAhEBEaINnqDQ8gFSIR8RoeGxgYGREaINTV57bMzMzMzMzMzBUSzNTQERoeGxgYGREaINXMJ7bMzMzMzMzMzMzMzMzQERoeGxgYGREaINnqIRwQDSAR1AfTERoQCxANIBHTzOnqzNAQDSARCdXntszMzMzMzMzMKbbMzMzMzMzMzB4RICEeGszQERoeGxgYGREaIOe2zMzMzCm2tszMzMwcIQ4YFQ/MHyANIBUPzBIhGg8gFRsazB8UGyEYEO8eEQ0gEe4VGBjU/yAhEBEaIMzQHyAhEBEaINjM7w0eDhsazNAcER4VGxDVtszMzMwntszMzMzMzMzMHhEgIR4azNAfICEQERog2eoVH+0PIBUiEe0g1NAcER4VGxDV57bMzMzMKbYptg==
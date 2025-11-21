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
##!!!##ubYaDRkRHxwNDxHM7RwcCPEkHBseIB/nuba5tiEfEcz5DQ0gIxEOHxUgEQjxJA8RGAjvGxoPER4aHwjyHhsZ7xsYGBEPIBUbGue5tiEfEcz5DQ0gIxEOHxUgEQjxJA8RGAjvGxoPER4aHwgDFSAUABUgGBHnubYhHxHM+Q0NICMRDh8VIBEI8SQPERgI7xsaDxEeGh8IAxUgFPQRDRAVGhMf57m2ubYPGA0fH8z/IRkZDR4l/xQRESDMFRkcGBEZERogH8zyHhsZ7xsYGBEPIBUbGtjMAxUgFAAVIBgR2MwDFSAU9BENEBUaEx+5tie5tszMzMwcHhsgEQ8gERDM0BANIA3nubbMzMzMHCEOGBUPzBIhGg8gFRsazAsLDxsaHyAeIQ8g1A0eHg0lzNAQDSAN1cwnzNAgFBUf2eoQDSANzOnM0BANIA3nzCm5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMDxsYGBEPIBUbGtTVzCfMHhEgIR4azA8bGBgRDyDU0CAUFR/Z6hANIA3V58wpubbMzMzMHCEOGBUPzBIhGg8gFRsazCAVIBgR1NXmzB8gHhUaE8wnzB4RICEeGszT/hUaExcNHw0azAAbIA0Y0+fMKbm2zMzMzBwhDhgVD8wSIRoPIBUbGswUEQ0QFRoTH9TV5swNHh4NJcwnubbMzMzMzMzMzB4RICEeGswH0/cNIBETGx4V09jM0wAbIA0YzPAVIA0TFRTT2MzTABsgDRjMABEeDg0lDR7T2MzT/xUfDczUACEaExMNFw0a1dMJ57m2zMzMzCm5tik=
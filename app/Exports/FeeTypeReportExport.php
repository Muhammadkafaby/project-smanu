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
##!!!##uba5thoNGREfHA0PEcztHBwI8SQcGx4gH+e5trm2IR8RzPkNDSAjEQ4fFSARCPEkDxEYCO8bGg8RHhofCPEkHBseIA0OGBHnubYhHxHM+Q0NICMRDh8VIBEI8SQPERgI7xsaDxEeGh8IAxUgFPkhGCAVHBgR/xQRESAf57m2ubYPGA0fH8zyEREAJRwR/hEcGx4g8SQcGx4gzBUZHBgRGREaIB/MAxUgFPkhGCAVHBgR/xQRESAfubYnubbMzMzMIR8RzPEkHBseIA0OGBHnuba5tszMzMwcHhsgEQ8gERDM0B8cHPANIA3nubbMzMzMHB4bIBEPIBEQzNAaGxr/HBzwDSAN57m2zMzMzBweGyARDyAREMzQHyEZGQ0eJfANIA3nuba5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMCwsPGxofIB4hDyDUDR4eDSXM0B8hGRkNHiXwDSAN2MwNHh4NJczQHxwc8A0gDdjMDR4eDSXM0BobGv8cHPANIA3VubbMzMzMJ7m2zMzMzMzMzMzQIBQVH9nqHyEZGQ0eJfANIA3M6czQHyEZGQ0eJfANIA3nubbMzMzMzMzMzNAgFBUf2eofHBzwDSANzOnM0B8cHPANIA3nubbMzMzMzMzMzNAgFBUf2eoaGxr/HBzwDSANzOnM0BobGv8cHPANIA3nubbMzMzMKbm2ubbMzMzM29bWubbMzMzMzNbM7B4RICEeGswNHh4NJbm2zMzMzMzW27m2zMzMzBwhDhgVD8wSIRoPIBUbGswfFBERIB/U1ebMDR4eDSW5tszMzMwnubbMzMzMzMzMzNAfFBERIB/M6cwHCee5trm2zMzMzMzMzMzQHxQRESAfBwnM6cwaESPM/yEZGQ0eJf8UEREg1NAgFBUf2eofIRkZDR4l8A0gDdXnubbMzMzMzMzMzNAfFBERIB8HCczpzBoRI8z/HBz+ERwbHiD/FBERINTQIBQVH9nqHxwc8A0gDdXnubbMzMzMzMzMzNAfFBERIB8HCczpzBoRI8z6Gxr/HBz+ERwbHiD/FBERINTQIBQVH9nqGhsa/xwc8A0gDdXnuba5tszMzMzMzMzMHhEgIR4azNAfFBERIB/nubbMzMzMKbm2KQ==
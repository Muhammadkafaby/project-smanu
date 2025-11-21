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
##!!!##uba5thoNGREfHA0PEcztHBwI/B4bIhUQER4f57m2ubYhHxHM9RgYIRkVGg0gEQjtISAUCPEiERogHwj+ERMVHyARHhEQ57m2IR8RzPUYGCEZFRoNIBEI7SEgFAj4FR8gERoRHh8I/xEaEPEZDRUYAhEeFRIVDw0gFRsa+hsgFRIVDw0gFRsa57m2IR8RzPUYGCEZFRoNIBEI8hshGhANIBUbGgj/IRwcGx4gCPweGyIVEBEeHwjxIhEaIP8RHiIVDxH8HhsiFRARHswNH8z/ER4iFQ8R/B4bIhUQER7nubYhHxHM9RgYIRkVGg0gEQj/IRwcGx4gCPINDw0QER8I8SIRGiDnuba5tg8YDR8fzPEiERog/xEeIhUPEfweGyIVEBEezBEkIBEaEB/M/xEeIhUPEfweGyIVEBEeubYnubbMzMzM29bWubbMzMzMzNbMABQRzBEiERogzCAbzBgVHyARGhEezBkNHBwVGhMfzBIbHswgFBHMDRwcGBUPDSAVGxraubbMzMzMzNa5tszMzMzM1szsIg0ezA0eHg0l6A8YDR8f2R8gHhUaE9jMDR4eDSXoFRog2MwPGA0fH9kfIB4VGhPq6rm2zMzMzMzW27m2zMzMzBweGyARDyAREMzQGBUfIBEazOnMB7m2zMzMzMzMzMz+ERMVHyARHhEQ5uYPGA0fH8zp6swHubbMzMzMzMzMzMzMzMz/ERoQ8RkNFRgCER4VEhUPDSAVGxr6GyAVEhUPDSAVGxrm5g8YDR8f2Lm2zMzMzMzMzMwJ2Lm2zMzMzAnnuba5tszMzMzb1ta5tszMzMzM1sz+ERMVHyARHswNGiXMESIRGiAfzBIbHswlGyEezA0cHBgVDw0gFRsa2rm2zMzMzMzW27m2zMzMzBwhDhgVD8wSIRoPIBUbGswOGxsg1NXmzCIbFRC5tszMzMwnubbMzMzMzMzMzNvbubbMzMzMKbm2ubbMzMzM29bWubbMzMzMzNbM8BEgER4ZFRoRzBUSzBEiERogH8wNGhDMGBUfIBEaER4fzB8UGyEYEMwOEcwNISAbGQ0gFQ8NGBglzBAVHw8bIhEeERDaubbMzMzMzNbbubbMzMzMHCEOGBUPzBIhGg8gFRsazB8UGyEYEPAVHw8bIhEe8SIRGiAf1NXmzA4bGxi5tszMzMwnubbMzMzMzMzMzB4RICEeGswSDRgfEee5tszMzMwpubYp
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
##!!!##thoNGREfHA0PEcztHBwI9CAgHAjvGxogHhsYGBEeH+e2tiEfEcz1GBghGRUaDSARCPQgIBwI/hEdIREfIOe2tg8YDR8fzO0PDRARGRUPBRENHv8RHx8VGxrvGxogHhsYGBEezBEkIBEaEB/M7xsaIB4bGBgRHrYntszMzMwcIQ4YFQ/MEiEaDyAVGxrMHxEg1P4RHSERHyDM0B4RHSERHyDVtszMzMwntszMzMzMzMzM0B4RHSERHyDZ6iINGBUQDSAR1AfTDQ8NEBEZFQ8LJRENHgsVENPM6erM0x4RHSEVHhEQKBEkFR8gH+YNDw0QERkVDwslEQ0eH9gVENMJ1ee2zMzMzMzMzMwfER8fFRsa1AfTHxEYEQ8gERALDQ8NEBEZFQ8LJRENHgsVENPM6erM0B4RHSERHyDZ6g0PDRARGRUPCyURDR4LFRAJ1ee2zMzMzMzMzMweESAhHhrMHhEQFR4RDyDU1dnqDg0PF9TV2eojFSAU1NMfIQ8PER8f09jM0wANFCEazA0WDR4NGswOER4UDR8VGMwQFSEODRTa09XntszMzMwptik=
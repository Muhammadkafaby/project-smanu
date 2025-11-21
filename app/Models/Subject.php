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
##!!!##ubYaDRkRHxwNDxHM7RwcCPkbEBEYH+e5trm2IR8RzPUYGCEZFRoNIBEI8A0gDQ4NHxEI8RgbHSERGiAI8g0PIBseFREfCPQNH/INDyAbHiXnubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5tiEfEcztHBwI+RsQERgfCPkNFhse57m2IR8RzO0cHAj5GxARGB8I8RkcGBslERHnubYhHxHM7RwcCPkbEBEYHwj9IREfIBUbGue5trm2DxgNHx/M/yEOFhEPIMwRJCARGhAfzPkbEBEYubYnubbMzMzMIR8RzPQNH/INDyAbHiXnuba5tszMzMzb1ta5tszMzMzM1swAFBHMDSAgHhUOISARH8wgFA0gzA0eEcwZDR8fzA0fHxUTGg0OGBHaubbMzMzMzNa5tszMzMzM1szsIg0ezA0eHg0l6BUaINjMHyAeFRoT6rm2zMzMzMzW27m2zMzMzBweGyARDyAREMzQEhUYGA0OGBHM6cwHubbMzMzMzMzMzNMaDRkR09i5tszMzMzMzMzM0w8bEBHT2Lm2zMzMzAnnuba5trm2zMzMzNvW1rm2zMzMzMzWzPkRGhAREhUaFR8VFw0azA4NFCMNzB8NICHMGQ0gDcwcERgNFg0eDRrMDhUfDcwQFQ0WDR65tszMzMzM1swbGBEUzA4NGiUNF8wTIR4hzNQRGRwYGyUREdXaubbMzMzMzNbbubbMzMzMHCEOGBUPzBIhGg8gFRsazBEZHBgbJRERH9TVubbMzMzMJ7m2zMzMzMzMzMweESAhHhrM0CAUFR/Z6g4RGBsaEx8AG/kNGiXU8RkcGBslERHm5g8YDR8f2MzTERkcGBslERELHyEOFhEPINPV57m2zMzMzCm5trm2zMzMzNvW1rm2zMzMzMzWzPkRGhAREhUaFR8VFw0azA4NFCMNzB8NICHMGQ0gDcwcERgNFg0eDRrMGREZFRgVFxXMDg0aJQ0XubbMzMzMzNbMHxsNGMzUHSERHyAVGxrVzBAVzBANGA0ZzA4NGhfMHxsNGNq5tszMzMzM1tu5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMHSERHyAVGxof1NW5tszMzMwnubbMzMzMzMzMzB4RICEeGszQIBQVH9nqFA0f+Q0aJdT9IREfIBUbGubmDxgNHx/V57m2zMzMzCm5tim5tg==
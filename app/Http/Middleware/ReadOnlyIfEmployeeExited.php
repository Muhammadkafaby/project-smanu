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
##!!!##uba5thoNGREfHA0PEcztHBwI9CAgHAj5FRAQGBEjDR4R57m2ubYhHxHM7xgbHyEeEee5tiEfEcz1GBghGRUaDSARCPQgIBwI/hEdIREfIOe5trm2DxgNHx/M/hENEPsaGCX1EvEZHBgbJRER8SQVIBEQubYnubbMzMzMHCEOGBUPzBIhGg8gFRsazBQNGhAYEdT+ER0hER8gzNAeER0hER8g2MzvGBsfIR4RzNAaESQg1bm2zMzMzCe5tszMzMzMzMzM0CEfER7M6czQHhEdIREfINnqIR8RHtTV57m2ubbMzMzMzMzMzNvbzA4RDg0fzCEgF8wlDSUNHw0azNLMDRAZFRrMHxEXGxgNFLm2zMzMzMzMzMwVEszUzdAhHxEezCgozNAhHxEe2eoUDR/tGiX+GxgR1AfTJQ0lDR8NGtPY0w0QGRUaCx8RFxsYDRTTCdXVzCe5tszMzMzMzMzMzMzMzB4RICEeGszQGhEkINTQHhEdIREfINXnubbMzMzMzMzMzCm5trm2zMzMzMzMzMzb28wWFRcNzBwhGiUNzB4RGA0fFcwRGRwYGyUREcwQDRrMIBUQDRfMGREZFRgVFxXMERkcGBslGREaIMwNFyAVEsyOMj7MDg0gDR8VzCAhGBUfubbMzMzMzMzMzNARGRzM6czQIR8RHtnqERkcGBslERHnubbMzMzMzMzMzBUSzNTQERkczNLSzM3QERkc2eoUDR/tDyAVIhHxGRwYGyUZERog1NXVzCe5tszMzMzMzMzMzMzMzBUSzNTNFRoLDR4eDSXU0B4RHSERHyDZ6hkRIBQbENTV2MwH0/PxANPY0/Tx7fDT2NP7/AD1+/r/0wnV1cwnubbMzMzMzMzMzMzMzMzMzMzMDQ4bHiDU4Nzf2MzT7RchGsztGhANzBQNGiUNzBkRGRUYFRcVzA0XHxEfzA4NDw3M1BwREw0jDRXMFxEYIQ0e1drT1ee5tszMzMzMzMzMzMzMzCm5tszMzMzMzMzMKbm2zMzMzMzMzMweESAhHhrM0BoRJCDU0B4RHSERHyDV57m2zMzMzCm5tim5tg==
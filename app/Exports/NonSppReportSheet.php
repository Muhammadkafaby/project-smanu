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
##!!!##ubYaDRkRHxwNDxHM7RwcCPEkHBseIB/nuba5tiEfEcz5DQ0gIxEOHxUgEQjxJA8RGAjvGxoPER4aHwjyHhsZ7xsYGBEPIBUbGue5tiEfEcz5DQ0gIxEOHxUgEQjxJA8RGAjvGxoPER4aHwgDFSAUABUgGBHnubYhHxHM+Q0NICMRDh8VIBEI8SQPERgI7xsaDxEeGh8IAxUgFPQRDRAVGhMf57m2ubYPGA0fH8z6Gxr/HBz+ERwbHiD/FBERIMwVGRwYERkRGiAfzPIeGxnvGxgYEQ8gFRsa2MwDFSAUABUgGBHYzAMVIBT0EQ0QFRoTH7m2J7m2zMzMzBweGyARDyAREMzQEA0gDee5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMCwsPGxofIB4hDyDUDR4eDSXM0BANIA3VzCfM0CAUFR/Z6hANIA3M6czQEA0gDefMKbm2zMzMzBwhDhgVD8wSIRoPIBUbGswPGxgYEQ8gFRsa1NXMJ8weESAhHhrMDxsYGBEPINTQIBQVH9nqEA0gDdXnzCm5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMIBUgGBHU1ebMHyAeFRoTzCfMHhEgIR4azNP4DRwbHg0azO4VDSUNzPgNFRoaJQ3T58wpubbMzMzMHCEOGBUPzBIhGg8gFRsazBQRDRAVGhMf1NXmzA0eHg0lzCe5tszMzMzMzMzMHhEgIR4azAfT9hEaFR/M7hUNJQ3T2MzT8BUgDRMVFNPYzNMAER4ODSUNHtPYzNP/FR8N09jM0/8VHyMNzPghGg0f09jM0/8VHyMNzO4RGCEZzPghGg0f0wnnubbMzMzMKbm2KQ==
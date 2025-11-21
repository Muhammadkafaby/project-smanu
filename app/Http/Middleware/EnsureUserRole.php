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
##!!!##ubYaDRkRHxwNDxHM7RwcCPQgIBwI+RUQEBgRIw0eEee5trm2IR8RzO8YGx8hHhHnubYhHxHM9RgYIRkVGg0gEQj0ICAcCP4RHSERHyDnuba5tg8YDR8fzPEaHyEeEQEfER7+GxgRubYnubbMzMzMHCEOGBUPzBIhGg8gFRsazBQNGhAYEdT+ER0hER8gzNAeER0hER8g2MzvGBsfIR4RzNAaESQg2MwfIB4VGhPM0B4bGBHVubbMzMzMJ7m2zMzMzMzMzMwVEszUzdAeER0hER8g2eohHxEe1NXMKCjM0B4RHSERHyDZ6iEfER7U1dnqHhsYEczN6enM0B4bGBHVzCe5tszMzMzMzMzMzMzMzA0OGx4g1ODc39XnzNvbzA0gDSHMHhEQFR4RDyDU1dnqHhshIBHU0xANHxQOGw0eENPV57m2zMzMzMzMzMwpubbMzMzMzMzMzB4RICEeGszQGhEkINTQHhEdIREfINXnubbMzMzMKbm2KQ==
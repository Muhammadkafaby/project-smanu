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
##!!!##ubYaDRkRHxwNDxHM7RwcCPQgIBwI7xsaIB4bGBgRHh8I7RAZFRrnubYhHxHM7RwcCPQgIBwI7xsaIB4bGBgRHh8I7xsaIB4bGBgRHue5tiEfEcztHBwI+RsQERgfCAEfER7nubYhHxHM9RgYIRkVGg0gEQj0ICAcCP4RHSERHyDnubYhHxHM/xwNIBURCPwRHhkVHx8VGxoI+RsQERgfCPwRHhkVHx8VGxrnuba5tg8YDR8fzAEfER78ER4ZFR8fFRsa7xsaIB4bGBgRHswRJCARGhAfzO8bGiAeGxgYER65tie5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMCwsPGxofIB4hDyDU1cwnubbMzMzMzMzMzNAgFBUf2eoZFRAQGBEjDR4R1NMeGxgR5g0QGRUaCx8RFxsYDRTT1ee5tszMzMwpuba5tszMzMwcIQ4YFQ/MEiEaDyAVGxrMERAVINQBHxEezNAhHxEe1cwnubbMzMzMzMzMzNAcER4ZFR8fFRsaH8zpzPwRHhkVHx8VGxrm5hseEBEe7iXU0xoNGRHT1dnqExEg1NXZ6hMeGyEc7iXUEhrU0BzVzOnqzBEkHBgbEBHU09rT2MzQHNnqGg0ZEdUH3AnV57m2zMzMzMzMzMweESAhHhrMIhURI9TTDRAZFRraIR8RHh/aHBEeGRUfHxUbGh/T2MwPGxkcDQ8g1NMhHxEe09jM0xwRHhkVHx8VGxof09XV57m2zMzMzCm5trm2zMzMzBwhDhgVD8wSIRoPIBUbGswhHBANIBHU/hEdIREfIMzQHhEdIREfINjMAR8RHszQIR8RHtXMJ7m2zMzMzMzMzMzQHhEdIREfINnqIg0YFRANIBHUB9McER4ZFR8fFRsaH9PM6erM0xohGBgNDhgRKA0eHg0l0wnV57m2zMzMzMzMzMzQIR8RHtnqHyUaD/wRHhkVHx8VGxof1NAeER0hER8g2eoVGhwhINTTHBEeGRUfHxUbGh/T2MwHCdXV57m2zMzMzMzMzMweESAhHhrMHhEQFR4RDyDU1dnqHhshIBHU0w0QGRUa2hEZHBgbJRER2Q0PDxshGiAf2hUaEBEk09XZ6iMVIBTU0x8hDw8RHx/T2MzT9A0XzA0XHxEfzCEaICEXzNPa0CEfER7Z6hoNGRHa08wOER4UDR8VGMwQFRwRHg4NHiEV2tPV57m2zMzMzCm5tik=
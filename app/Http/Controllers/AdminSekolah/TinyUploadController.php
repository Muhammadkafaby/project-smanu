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
##!!!##uba5thoNGREfHA0PEcztHBwI9CAgHAjvGxogHhsYGBEeHwjtEBkVGv8RFxsYDRTnuba5tiEfEcztHBwI9CAgHAjvGxogHhsYGBEeHwjvGxogHhsYGBEe57m2IR8RzPUYGCEZFRoNIBEI9CAgHAj+ER0hER8g57m2IR8RzPUYGCEZFRoNIBEI/yEcHBseIAjyDQ8NEBEfCP8gGx4NExHnubYhHxHM9RgYIRkVGg0gEQj/IRwcGx4gCP8gHue5trm2DxgNHx/MABUaJQEcGBsNEO8bGiAeGxgYER7MESQgERoQH8zvGxogHhsYGBEeubYnubbMzMzMHCEOGBUPzBIhGg8gFRsazB8gGx4R1P4RHSERHyDM0B4RHSERHyDVubbMzMzMJ7m2zMzMzMzMzMzQHhEdIREfINnqIg0YFRANIBHUB7m2zMzMzMzMzMzMzMzM0xIVGBHTzOnqzNMeER0hFR4RECgVGQ0TESgZFRkRH+YcGhPYFhwT2BYcERPYExUS2CMRDhwoGQ0k5t7c4OTT2Lm2zMzMzMzMzMwJ1ee5trm2zMzMzMzMzMzQEhUYEczpzNAeER0hER8g2eoSFRgR1NMSFRgR09XnubbMzMzMzMzMzNAaDRkRzOnMGhsj1NXZ6hIbHhkNINTTBRkQC/QVH9PVzNrM0wvTzNrM/yAe5uYeDRoQGxnU5NXM2szT2tPM2szQEhUYEdnqExEg7xgVERog+x4VExUaDRjxJCARGh8VGxrU1ee5tszMzMzMzMzM0BwNIBTM6czQEhUYEdnqHyAbHhHtH9TTGBEgIBEeFBENEB/bERkOERAf09jM0BoNGRHYzNMcIQ4YFQ/T1ee5trm2zMzMzMzMzMweESAhHhrMHhEfHBsaHxHU1dnqFh8bGtQH0xgbDw0gFRsa08zp6swNHx8RINTTHyAbHg0TEdvT2tAcDSAU1QnV57m2zMzMzCm5tim5tg==
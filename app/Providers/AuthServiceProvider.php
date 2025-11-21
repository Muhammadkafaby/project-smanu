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
##!!!##uba5thoNGREfHA0PEcztHBwI/B4bIhUQER4f57m2ubbb28whHxHM9RgYIRkVGg0gEQj/IRwcGx4gCPINDw0QER8I8w0gEee5tiEfEcz1GBghGRUaDSARCPIbIRoQDSAVGxoI/yEcHBseIAj8HhsiFRARHh8I7SEgFP8RHiIVDxH8HhsiFRARHswNH8z/ER4iFQ8R/B4bIhUQER7nuba5tg8YDR8fzO0hIBT/ER4iFQ8R/B4bIhUQER7MESQgERoQH8z/ER4iFQ8R/B4bIhUQER65tie5tszMzMzb1ta5tszMzMzM1swAFBHMGRsQERjMIBvMHBsYFQ8lzBkNHBwVGhMfzBIbHswgFBHMDRwcGBUPDSAVGxraubbMzMzMzNa5tszMzMzM1szsIg0ezA0eHg0l6A8YDR8f2R8gHhUaE9jMDxgNHx/ZHyAeFRoT6rm2zMzMzMzW27m2zMzMzBweGyARDyAREMzQHBsYFQ8VER/M6cwHubbMzMzMzMzMzLm2zMzMzMzMzMwI7RwcCPkbEBEYHwjxGRwYGyUREebmDxgNHx/M6erMCO0cHAj8GxgVDxURHwjxGRwYGyUREfwbGBUPJebmDxgNHx/YubbMzMzMzMzMzAjtHBwI+RsQERgfCPgRICARHubmDxgNHx/M6erMCO0cHAj8GxgVDxURHwj4ESAgER78GxgVDyXm5g8YDR8f2Lm2zMzMzAnnuba5tszMzMzb1ta5tszMzMzM1sz+ERMVHyARHswNGiXMDSEgFBEaIBUPDSAVGxrM28wNISAUGx4VJg0gFRsazB8RHiIVDxEf2rm2zMzMzMzW27m2zMzMzBwhDhgVD8wSIRoPIBUbGswOGxsg1NXmzCIbFRC5tszMzMwnubbMzMzMzMzMzNvbubbMzMzMKbm2KQ==
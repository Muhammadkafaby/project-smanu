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
##!!!##uba5thoNGREfHA0PEcztHBwI+RsQERgf57m2ubYhHxHM9RgYIRkVGg0gEQjwDSANDg0fEQjxGBsdIREaIAj5GxARGOe5trm2DxgNHx/M8RkcGBslERH+GxgR7R8fFRMaGREaIMwRJCARGhAfzPkbEBEYubYnubbMzMzMHB4bIBEPIBEQzNASFRgYDQ4YEczpzAe5tszMzMzMzMzM0xEZHBgbJRERCxUQ09jTHw8UGxsYCxUQ09jTDQ8NEBEZFQ8LJRENHgsVENPYubbMzMzMzMzMzNMeGxgRCxoNGRHT2NMfIA0eIAsQDSAR09jTERoQCxANIBHT2NMNHx8VExoREAsOJdPY0xEaEBEQCw4l09i5tszMzMwJ57m2ubbMzMzMHB4bIBEPIBEQzNAPDR8gH8zpzAe5tszMzMzMzMzM0x8gDR4gCxANIBHTzOnqzNMQDSAR09i5tszMzMzMzMzM0xEaEAsQDSAR08zMzOnqzNMQDSAR09i5tszMzMwJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazBEZHBgbJRER1NXMJ8weESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9TxGRwYGyUREebmDxgNHx/V58wpubbMzMzMHCEOGBUPzBIhGg8gFRsazB8PFBsbGNTVzMzMJ8weESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9T/DxQbGxjm5g8YDR8f1efMKbm2zMzMzBwhDhgVD8wSIRoPIBUbGswNHx8VExoRHtTVzCfMHhEgIR4azNAgFBUf2eoOERgbGhMfABvUAR8RHubmDxgNHx/YzNMNHx8VExoREAsOJdPV58wpubbMzMzMHCEOGBUPzBIhGg8gFRsazBEaEBEe1NXMzMzMJ8weESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9QBHxEe5uYPGA0fH9jM0xEaEBEQCw4l09XnzCm5tim5tg==
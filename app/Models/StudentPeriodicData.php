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
##!!!##ubYaDRkRHxwNDxHM7RwcCPkbEBEYH+e5trm2IR8RzPUYGCEZFRoNIBEI8A0gDQ4NHxEI8RgbHSERGiAI+RsQERjnuba5tg8YDR8fzP8gIRARGiD8ER4VGxAVD/ANIA3MESQgERoQH8z5GxARGLm2J7m2zMzMzBweGyARDyAREMzQIA0OGBHM6czTHyAhEBEaIAscER4VGxAVDwsQDSAN0+e5tszMzMwcHhsgEQ8gERDM0BIVGBgNDhgRzOnMB7m2zMzMzMzMzMzTHyAhEBEaIAsVENPY0w0PDRARGRUPCyURDR4LFRDT2NMfERkRHyARHtPY0xIVGBgLEA0gEdPYubbMzMzMzMzMzNMUERUTFCDT2NMjERUTFCDT2NMUEQ0QCw8VHg8hGRIRHhEaDxHT2NMfFQ4YFRoTHwsPGyEaINPYubbMzMzMzMzMzNMQFR8gDRoPEQsgGwsfDxQbGxjT2NMUGw4OJdPY0w0ZDhUgFRsa09i5tszMzMwJ57m2ubbMzMzMHCEOGBUPzBIhGg8gFRsazB8gIRARGiDU1SfMHhEgIR4azNAgFBUf2eoOERgbGhMfABvU/yAhEBEaIObmDxgNHx/V58wpubbMzMzMHCEOGBUPzBIhGg8gFRsazA0PDRARGRUPBRENHtTVJ8weESAhHhrM0CAUFR/Z6g4RGBsaEx8AG9TtDw0QERkVDwURDR7m5g8YDR8f1efMKbm2KQ==
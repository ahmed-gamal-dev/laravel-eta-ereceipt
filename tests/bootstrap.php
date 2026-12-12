<?php

declare(strict_types=1);

require '/Users/ahmedgamal/Server/opensource/laravel-paypal/vendor/autoload.php';

spl_autoload_register(static function (string $class): void {
    $prefix = 'AhmedGamal\\EtaReceipt\\Tests\\';
    if (str_starts_with($class, $prefix)) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file = dirname(__DIR__).'/tests/'.$relative.'.php';
        if (is_file($file)) {
            require $file;
        }

        return;
    }

    $prefix = 'AhmedGamal\\EtaReceipt\\';
    if (! str_starts_with($class, $prefix)) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
    $file = dirname(__DIR__).'/src/'.$relative.'.php';
    if (is_file($file)) {
        require $file;
    }
});

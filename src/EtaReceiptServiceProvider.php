<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt;

use AhmedGamal\EtaReceipt\Auth\PosTokenProvider;
use AhmedGamal\EtaReceipt\Serialization\Canonicalizer;
use AhmedGamal\EtaReceipt\Signing\Signer;
use AhmedGamal\EtaReceipt\Signing\SoftwareSigner;
use AhmedGamal\EtaReceipt\Uuid\ReceiptUuid;
use AhmedGamal\EtaReceipt\Validation\ReceiptValidator;
use Illuminate\Contracts\Cache\Factory as CacheFactory;
use Illuminate\Http\Client\Factory as HttpFactory;
use Illuminate\Support\ServiceProvider;

final class EtaReceiptServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/eta-ereceipt.php', 'eta-ereceipt');
        $this->app->singleton(EtaReceiptConfig::class, fn ($app) => new EtaReceiptConfig($app['config']->get('eta-ereceipt')));
        $this->app->singleton(PosTokenProvider::class, fn ($app) => new PosTokenProvider(
            $app->make(HttpFactory::class),
            $app->make(CacheFactory::class)->store($app->make(EtaReceiptConfig::class)->cacheStore()),
            $app->make(EtaReceiptConfig::class),
        ));
        $this->app->singleton(Canonicalizer::class, fn () => new Canonicalizer);
        $this->app->singleton(ReceiptUuid::class, fn ($app) => new ReceiptUuid($app->make(Canonicalizer::class)));
        $this->app->singleton(Signer::class, fn ($app) => new SoftwareSigner(
            $app->make(EtaReceiptConfig::class)->certificatePath(),
            $app->make(EtaReceiptConfig::class)->privateKeyPath(),
            $app->make(EtaReceiptConfig::class)->privateKeyPassphrase(),
        ));
        $this->app->singleton(ReceiptValidator::class, fn ($app) => new ReceiptValidator(
            $app->make(Canonicalizer::class),
            $app->make(EtaReceiptConfig::class)->buyerThreshold(),
        ));
        $this->app->singleton(EtaReceiptClient::class, fn ($app) => new EtaReceiptClient(
            $app->make(HttpFactory::class),
            $app->make(PosTokenProvider::class),
            $app->make(EtaReceiptConfig::class),
            $app->make('events'),
        ));
        $this->app->singleton(EtaReceipt::class, fn ($app) => new EtaReceipt(
            $app->make(EtaReceiptClient::class),
            $app->make(Signer::class),
            $app->make(Canonicalizer::class),
            $app->make(ReceiptValidator::class),
            $app->make('events'),
        ));
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/eta-ereceipt.php' => config_path('eta-ereceipt.php'),
            ], 'eta-ereceipt-config');
        }
    }
}

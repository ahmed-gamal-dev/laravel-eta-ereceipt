<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt;

use AhmedGamal\EtaReceipt\Enums\Environment;
use AhmedGamal\EtaReceipt\Exceptions\ConfigurationException;

final readonly class EtaReceiptConfig
{
    public Environment $environment;

    public string $identityBaseUrl;

    public string $apiBaseUrl;

    /** @param array<string,mixed> $config */
    public function __construct(private array $config)
    {
        $environment = is_string($config['environment'] ?? null) ? Environment::tryFrom($config['environment']) : null;
        if ($environment === null) {
            throw new ConfigurationException('ETA eReceipt environment must be preprod or production.');
        }
        $this->environment = $environment;

        foreach (['client_id', 'client_secret', 'posserial', 'pososversion', 'posmodelframework', 'presharedkey'] as $key) {
            if (! is_string($config[$key] ?? null) || trim($config[$key]) === '') {
                throw new ConfigurationException("ETA eReceipt {$key} must be configured.");
            }
        }
        foreach (['token_expiry_buffer' => 0, 'timeout' => 1, 'connect_timeout' => 1] as $key => $minimum) {
            if (! is_int($config[$key] ?? null) || $config[$key] < $minimum) {
                throw new ConfigurationException("ETA eReceipt {$key} must be an integer >= {$minimum}.");
            }
        }

        $identityDefault = $environment === Environment::PreProduction
            ? 'https://id.preprod.eta.gov.eg'
            : 'https://id.eta.gov.eg';
        $apiDefault = $environment === Environment::PreProduction
            ? 'https://api.preprod.invoicing.eta.gov.eg'
            : 'https://api.invoicing.eta.gov.eg';
        $baseOverride = $config['base_url'] ?? null;
        $identityOverride = $config['identity_base_url'] ?? null;
        $apiOverride = $config['api_base_url'] ?? null;
        $this->identityBaseUrl = $this->origin(is_string($identityOverride) && $identityOverride !== ''
            ? $identityOverride
            : (is_string($baseOverride) && $baseOverride !== '' ? $baseOverride : $identityDefault), 'identity');
        $this->apiBaseUrl = $this->origin(is_string($apiOverride) && $apiOverride !== ''
            ? $apiOverride
            : (is_string($baseOverride) && $baseOverride !== '' ? $baseOverride : $apiDefault), 'API');
    }

    public function clientId(): string
    {
        return $this->config['client_id'];
    }

    public function clientSecret(): string
    {
        return $this->config['client_secret'];
    }

    public function posSerial(): string
    {
        return $this->config['posserial'];
    }

    public function posOsVersion(): string
    {
        return $this->config['pososversion'];
    }

    public function posModelFramework(): string
    {
        return $this->config['posmodelframework'];
    }

    public function preSharedKey(): string
    {
        return $this->config['presharedkey'];
    }

    public function cacheStore(): ?string
    {
        return $this->nullableString('cache_store');
    }

    public function tokenExpiryBuffer(): int
    {
        return $this->config['token_expiry_buffer'];
    }

    public function timeout(): int
    {
        return $this->config['timeout'];
    }

    public function connectTimeout(): int
    {
        return $this->config['connect_timeout'];
    }

    public function buyerThreshold(): string
    {
        return $this->nullableString('buyer_threshold') ?? '150000';
    }

    public function defaultSellerBranch(): ?string
    {
        return $this->nullableString('default_seller_branch');
    }

    public function defaultActivityCode(): ?string
    {
        return $this->nullableString('default_activity_code');
    }

    public function certificatePath(): ?string
    {
        return $this->nullableString('certificate_path');
    }

    public function privateKeyPath(): ?string
    {
        return $this->nullableString('private_key_path');
    }

    public function privateKeyPassphrase(): ?string
    {
        return $this->nullableString('private_key_passphrase');
    }

    public function tokenCacheKey(): string
    {
        return 'laravel-eta-ereceipt:pos-token:'.hash('sha256', json_encode([
            $this->environment->value,
            $this->identityBaseUrl,
            $this->clientId(),
            $this->posSerial(),
        ], JSON_THROW_ON_ERROR));
    }

    private function nullableString(string $key): ?string
    {
        $value = $this->config[$key] ?? null;

        return is_string($value) && trim($value) !== '' ? $value : null;
    }

    private function origin(string $url, string $label): string
    {
        $parts = parse_url($url);
        if (! is_array($parts) || ($parts['scheme'] ?? null) !== 'https'
            || empty($parts['host']) || isset($parts['user']) || isset($parts['pass'])
            || isset($parts['query']) || isset($parts['fragment'])
            || ! in_array($parts['path'] ?? '', ['', '/'], true)
            || preg_match('/[\x00-\x20\x7f]/', $url) === 1) {
            throw new ConfigurationException("ETA eReceipt {$label} base URL must be a valid HTTPS origin.");
        }

        return rtrim($url, '/');
    }
}

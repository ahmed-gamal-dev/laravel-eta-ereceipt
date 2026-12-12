<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Auth;

use AhmedGamal\EtaReceipt\EtaReceiptConfig;
use AhmedGamal\EtaReceipt\Exceptions\AuthenticationException;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Response;

final class PosTokenProvider
{
    public function __construct(
        private readonly Factory $http,
        private readonly Repository $cache,
        private readonly EtaReceiptConfig $config,
    ) {}

    public function token(): string
    {
        $cacheKey = $this->config->tokenCacheKey();
        $cached = $this->cache->get($cacheKey);
        if (is_string($cached) && $cached !== '') {
            return $cached;
        }

        return $this->login($cacheKey);
    }

    private function login(string $cacheKey): string
    {
        $response = $this->request();
        if (! $response->successful()) {
            $provider = $response->json('error');
            throw new AuthenticationException(is_string($provider) ? 'POS authentication failed: '.$provider : 'POS authentication failed.');
        }
        $token = $response->json('access_token');
        $expires = $response->json('expires_in');
        if (! is_string($token) || $token === '' || ! is_int($expires)) {
            throw new AuthenticationException('POS authentication returned an invalid token response.');
        }
        $ttl = max(1, $expires - $this->config->tokenExpiryBuffer());
        $this->cache->put($cacheKey, $token, $ttl);

        return $token;
    }

    private function request(): Response
    {
        return $this->http->asForm()->withHeaders([
            'posserial' => $this->config->posSerial(),
            'pososversion' => $this->config->posOsVersion(),
            'posmodelframework' => $this->config->posModelFramework(),
            'presharedkey' => $this->config->preSharedKey(),
        ])->timeout($this->config->timeout())->connectTimeout($this->config->connectTimeout())
            ->post($this->config->identityBaseUrl.'/connect/token', [
                'grant_type' => 'client_credentials',
                'client_id' => $this->config->clientId(),
                'client_secret' => $this->config->clientSecret(),
            ]);
    }

    public function retryAfterUnauthorized(callable $call): mixed
    {
        $cacheKey = $this->config->tokenCacheKey();
        $this->cache->forget($cacheKey);

        return $call($this->login($cacheKey));
    }
}

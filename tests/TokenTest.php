<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Auth\PosTokenProvider;
use Illuminate\Support\Facades\Http;

final class TokenTest extends TestCase
{
    public function test_four_device_headers_and_client_credentials_are_sent(): void
    {
        Http::fake([
            self::IDENTITY_URL.'/connect/token' => Http::response($this->tokenResponse()),
        ]);
        $token = $this->app->make(PosTokenProvider::class)->token();
        self::assertSame('test-access-token', $token);
        Http::assertSent(function ($request): bool {
            return $request['grant_type'] === 'client_credentials'
                && $request['client_id'] === 'test-client'
                && $request['client_secret'] === 'test-secret'
                && $request->header('posserial') === ['POS-001']
                && $request->header('pososversion') === ['1.0']
                && $request->header('posmodelframework') === ['1']
                && $request->header('presharedkey') === ['test-pre-shared-key'];
        });
    }

    public function test_token_is_cached_until_expiry_and_relogin_after_clear(): void
    {
        Http::fake([self::IDENTITY_URL.'/connect/token' => Http::sequence()
            ->push($this->tokenResponse(3600))
            ->push($this->tokenResponse(3600))]);
        $provider = $this->app->make(PosTokenProvider::class);
        self::assertSame('test-access-token', $provider->token());
        self::assertSame('test-access-token', $provider->token());
        Http::assertSentCount(1);
        $provider->retryAfterUnauthorized(fn () => 'relogin');
        Http::assertSentCount(2);
    }
}

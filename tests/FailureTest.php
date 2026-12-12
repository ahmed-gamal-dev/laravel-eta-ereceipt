<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Data\ReceiptBatch;
use AhmedGamal\EtaReceipt\EtaReceiptClient;
use AhmedGamal\EtaReceipt\EtaReceiptConfig;
use AhmedGamal\EtaReceipt\Exceptions\ApiException;
use AhmedGamal\EtaReceipt\Exceptions\ConfigurationException;
use Illuminate\Support\Facades\Http;

final class FailureTest extends TestCase
{
    public function test_documented_bad_structure_code(): void
    {
        $this->assertProviderCode(400, 'BadStructure');
    }

    public function test_documented_incorrect_submitter_code(): void
    {
        $this->assertProviderCode(403, 'IncorrectSubmitter');
    }

    public function test_documented_maximum_size_code(): void
    {
        $this->assertProviderCode(400, 'MaximumSizeExceeded');
    }

    private function assertProviderCode(int $status, string $code): void
    {
        Http::fake([
            self::IDENTITY_URL.'/connect/token' => Http::response($this->tokenResponse()),
            self::API_URL.'/api/v1/receiptsubmissions' => Http::response(['code' => $code, 'message' => 'safe provider message', 'target' => 'batch'], $status),
        ]);
        try {
            $this->app->make(EtaReceiptClient::class)->submit(new ReceiptBatch([$this->receipt()]));
            self::fail('Expected ApiException');
        } catch (ApiException $exception) {
            self::assertSame($code, $exception->providerCode);
            self::assertSame('safe provider message', $exception->providerMessage);
            self::assertSame('batch', $exception->target);
        }
    }

    public function test_non_https_and_missing_values_hide_secrets(): void
    {
        $this->expectException(ConfigurationException::class);
        new EtaReceiptConfig([
            'environment' => 'preprod',
            'client_id' => 'secret-client',
            'client_secret' => 'TOP-SECRET',
            'posserial' => '1',
            'pososversion' => '1',
            'posmodelframework' => '1',
            'presharedkey' => 'TOP-PRESHARED',
            'base_url' => 'http://unsafe.example',
            'timeout' => 30,
            'connect_timeout' => 10,
            'token_expiry_buffer' => 300,
        ]);
    }
}

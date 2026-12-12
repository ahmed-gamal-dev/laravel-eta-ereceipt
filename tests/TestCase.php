<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Data\BranchAddress;
use AhmedGamal\EtaReceipt\Data\Buyer;
use AhmedGamal\EtaReceipt\Data\DocumentType;
use AhmedGamal\EtaReceipt\Data\Header;
use AhmedGamal\EtaReceipt\Data\ItemData;
use AhmedGamal\EtaReceipt\Data\Receipt;
use AhmedGamal\EtaReceipt\Data\Seller;
use AhmedGamal\EtaReceipt\Data\TaxableItem;
use AhmedGamal\EtaReceipt\Data\TaxTotal;
use AhmedGamal\EtaReceipt\EtaReceiptServiceProvider;
use Illuminate\Support\Facades\Http;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected const IDENTITY_URL = 'https://id.preprod.eta.gov.eg';

    protected const API_URL = 'https://api.preprod.invoicing.eta.gov.eg';

    protected function getPackageProviders($app): array
    {
        return [EtaReceiptServiceProvider::class];
    }

    protected function getEnvironmentSetUp($app): void
    {
        $app['config']->set('eta-ereceipt', [
            'environment' => 'preprod',
            'client_id' => 'test-client',
            'client_secret' => 'test-secret',
            'posserial' => 'POS-001',
            'pososversion' => '1.0',
            'posmodelframework' => '1',
            'presharedkey' => 'test-pre-shared-key',
            'cache_store' => null,
            'token_expiry_buffer' => 300,
            'timeout' => 15,
            'connect_timeout' => 5,
            'base_url' => null,
            'identity_base_url' => null,
            'api_base_url' => null,
            'default_seller_branch' => '1',
            'default_activity_code' => '4620',
            'buyer_threshold' => '150000',
            'certificate_path' => null,
            'private_key_path' => null,
            'private_key_passphrase' => null,
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        Http::preventStrayRequests();
    }

    protected function tokenResponse(int $expiresIn = 3600): array
    {
        return ['access_token' => 'test-access-token', 'token_type' => 'Bearer', 'expires_in' => $expiresIn];
    }

    protected function receipt(string $uuid = '', string $previous = '', string $total = '114.00'): Receipt
    {
        $item = new ItemData(
            'ITEM-1',
            'Test item',
            'EGS',
            '10001774',
            'EA',
            '1',
            '100.00',
            '100.00',
            '100.00',
            '114.00',
            [],
            [],
            '0',
            '0',
            '0',
            [new TaxableItem('V001', '14.00', 'V001', '14')],
        );

        return new Receipt(
            new Header(gmdate('Y-m-d\TH:i:s\Z', time() - 60), 'POS-001-1', $uuid, $previous),
            new DocumentType('s', '1.2'),
            new Seller('113317713', 'Test Seller', '1', new BranchAddress('EG', 'Cairo', 'Nasr City', 'Test Street', '1'), 'POS-001', null, '4620'),
            new Buyer('P'),
            [$item],
            '100.00',
            '0',
            '0',
            [],
            '100.00',
            '0',
            $total,
            [new TaxTotal('V001', '14.00')],
            'C',
            '0',
        );
    }
}

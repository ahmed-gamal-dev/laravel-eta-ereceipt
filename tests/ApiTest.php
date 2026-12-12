<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Data\ReceiptBatch;
use AhmedGamal\EtaReceipt\Data\ReceiptDetails;
use AhmedGamal\EtaReceipt\Data\SubmissionStatus;
use AhmedGamal\EtaReceipt\EtaReceiptClient;
use AhmedGamal\EtaReceipt\Exceptions\ApiException;
use Illuminate\Support\Facades\Http;

final class ApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Http::fake([self::IDENTITY_URL.'/connect/token' => Http::response($this->tokenResponse())]);
    }

    public function test_submission_202_partial_rejection_and_errors(): void
    {
        Http::fake([
            self::IDENTITY_URL.'/connect/token' => Http::response($this->tokenResponse()),
            self::API_URL.'/api/v1/receiptsubmissions' => Http::response([
                'submissionUUID' => 'SUB-1',
                'acceptedDocuments' => [['uuid' => str_repeat('a', 64), 'longId' => 'LONG-1', 'receiptNumber' => 'R1']],
                'rejectedDocuments' => [['receiptNumber' => 'R2', 'uuid' => str_repeat('b', 64), 'error' => ['message' => 'bad', 'target' => 'uuid', 'propertyPath' => 'receipts.header.uuid', 'details' => []]]],
            ], 202),
        ]);
        $batch = new ReceiptBatch([$this->receipt()]);
        $result = $this->app->make(EtaReceiptClient::class)->submit($batch);
        self::assertCount(1, $result->accepted);
        self::assertCount(1, $result->rejected);
        self::assertSame('bad', $result->rejected[0]->error->message);
    }

    public function test_duplicate_submission_has_retry_after(): void
    {
        Http::fake([
            self::IDENTITY_URL.'/connect/token' => Http::response($this->tokenResponse()),
            self::API_URL.'/api/v1/receiptsubmissions' => Http::response(['code' => 'DuplicateSubmission', 'message' => 'duplicate'], 422, ['Retry-After' => '30']),
        ]);
        $this->expectException(ApiException::class);
        $this->app->make(EtaReceiptClient::class)->submit(new ReceiptBatch([$this->receipt()]));
    }

    public function test_details_search_recent_and_submission_status(): void
    {
        Http::fake([
            self::IDENTITY_URL.'/connect/token' => Http::response($this->tokenResponse()),
            '*' => Http::response(['status' => 'Valid', 'items' => []], 200),
        ]);
        $client = $this->app->make(EtaReceiptClient::class);
        self::assertInstanceOf(ReceiptDetails::class, $client->getReceiptDetails(str_repeat('a', 64)));
        self::assertInstanceOf(ReceiptDetails::class, $client->getReceipt(str_repeat('a', 64)));
        self::assertInstanceOf(ReceiptDetails::class, $client->search(['pageSize' => 10]));
        self::assertInstanceOf(ReceiptDetails::class, $client->recent(['pageSize' => 10]));
        self::assertInstanceOf(SubmissionStatus::class, $client->getSubmissionStatus('SUB-1', ['pageSize' => 10]));
    }
}

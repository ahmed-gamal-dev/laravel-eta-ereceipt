<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Data\ReceiptBatch;
use AhmedGamal\EtaReceipt\Serialization\Canonicalizer;

final class CanonicalizationTest extends TestCase
{
    public function test_single_receipt_and_batch_are_canonical(): void
    {
        $canonical = $this->app->make(Canonicalizer::class);
        $receipt = $this->receipt();
        $single = $canonical->serialize($receipt);
        self::assertStringStartsWith('"HEADER"', $single);
        self::assertStringContainsString('"TYPEVERSION"', $single);

        $batch = new ReceiptBatch([$receipt]);
        $whole = $canonical->serialize($batch);
        self::assertStringStartsWith('"RECEIPTS"', $whole);
        self::assertStringContainsString('"SIGNATURES"', $whole);
        self::assertSame($canonical->serialize($batch), $canonical->serialize($batch));
    }
}

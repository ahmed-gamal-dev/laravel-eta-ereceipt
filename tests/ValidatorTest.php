<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Data\Buyer;
use AhmedGamal\EtaReceipt\Data\Header;
use AhmedGamal\EtaReceipt\Data\Receipt;
use AhmedGamal\EtaReceipt\Uuid\ReceiptUuid;
use AhmedGamal\EtaReceipt\Validation\ReceiptValidator;

final class ValidatorTest extends TestCase
{
    public function test_passing_and_failing_core_rules(): void
    {
        $validator = $this->app->make(ReceiptValidator::class);
        $valid = $this->app->make(ReceiptUuid::class)->chain($this->receipt(), '');
        self::assertSame([], $validator->validateBatch([$valid]));

        $failures = $this->receipt('', '', '114.01');
        $failures = $failures->withHeader(new Header(
            'not-a-date',
            '',
            '',
            '',
            null,
            'USD',
            null,
        ));
        $violations = $validator->validateBatch([$failures]);
        self::assertNotEmpty($violations);
    }

    public function test_duplicate_tax_and_person_threshold_rules(): void
    {
        $receipt = $this->receipt(str_repeat('a', 64));
        $header = $receipt->header;
        $person = $receipt->buyer;
        $person = new Buyer('P', null, null);
        $copy = $receipt->withHeader($header);
        $copy = new Receipt(
            $copy->header,
            $copy->documentType,
            $copy->seller,
            $person,
            $copy->itemData,
            $copy->totalSales,
            $copy->totalCommercialDiscount,
            $copy->totalItemsDiscount,
            $copy->extraReceiptDiscountData,
            $copy->netAmount,
            $copy->feesAmount,
            '150000',
            $copy->taxTotals,
            $copy->paymentMethod,
            $copy->adjustment,
        );
        $violations = $this->app->make(ReceiptValidator::class)->validateBatch([$copy]);
        self::assertTrue((bool) array_filter($violations, fn ($v) => str_contains($v->rule, 'person buyer')));
    }
}

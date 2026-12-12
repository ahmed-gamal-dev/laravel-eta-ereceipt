<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Data\Header;
use AhmedGamal\EtaReceipt\Uuid\ReceiptUuid;

final class UuidTest extends TestCase
{
    public function test_uuid_is_deterministic_64_character_hex_and_ignores_empty_uuid(): void
    {
        $generator = $this->app->make(ReceiptUuid::class);
        $receipt = $this->receipt();
        $a = $generator->generate($receipt);
        $b = $generator->generate($receipt);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $a);
        self::assertSame($a, $b);
    }

    public function test_uuid_changes_when_content_or_previous_uuid_changes(): void
    {
        $generator = $this->app->make(ReceiptUuid::class);
        $a = $generator->generate($this->receipt('', ''));
        $b = $generator->generate($this->receipt('', str_repeat('b', 64)));
        $c = $generator->generate($this->receipt('', '')->withHeader(new Header(
            gmdate('Y-m-d\TH:i:s\Z', time() - 60),
            'POS-001-2',
        )));
        self::assertNotSame($a, $b);
        self::assertNotSame($a, $c);
    }

    public function test_chain_fills_uuid_and_previous_uuid(): void
    {
        $generator = $this->app->make(ReceiptUuid::class);
        $previous = str_repeat('a', 64);
        $receipt = $generator->chain($this->receipt('', $previous), $previous);
        self::assertSame($previous, $receipt->header->previousUUID);
        self::assertMatchesRegularExpression('/^[a-f0-9]{64}$/', $receipt->header->uuid);
    }
}

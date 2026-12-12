<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class ReceiptDetails
{
    /** @param array<string,mixed> $raw */
    public function __construct(public array $raw) {}
}

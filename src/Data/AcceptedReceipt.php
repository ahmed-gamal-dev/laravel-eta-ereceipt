<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class AcceptedReceipt
{
    public function __construct(public string $uuid, public string $longId, public string $receiptNumber) {}
}

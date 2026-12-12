<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class RejectedReceipt
{
    public function __construct(public string $receiptNumber, public string $uuid, public ?ApiError $error = null) {}
}

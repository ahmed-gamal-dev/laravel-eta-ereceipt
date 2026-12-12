<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Events;

use AhmedGamal\EtaReceipt\Data\ReceiptBatch;

final readonly class BatchSubmitted
{
    public function __construct(public ReceiptBatch $batch) {}
}

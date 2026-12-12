<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Events;

use AhmedGamal\EtaReceipt\Data\Receipt;
use AhmedGamal\EtaReceipt\Data\Violation;

final readonly class ReceiptValidated
{
    /** @param list<Violation> $violations */
    public function __construct(public Receipt $receipt, public array $violations) {}
}

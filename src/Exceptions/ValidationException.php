<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Exceptions;

use AhmedGamal\EtaReceipt\Data\Violation;

final class ValidationException extends EtaReceiptException
{
    /** @param list<Violation> $violations */
    public function __construct(public readonly array $violations)
    {
        parent::__construct('The receipt failed local validation.');
    }
}

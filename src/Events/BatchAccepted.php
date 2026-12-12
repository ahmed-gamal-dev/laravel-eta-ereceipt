<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Events;

use AhmedGamal\EtaReceipt\Data\SubmissionResult;

final readonly class BatchAccepted
{
    public function __construct(public SubmissionResult $result) {}
}

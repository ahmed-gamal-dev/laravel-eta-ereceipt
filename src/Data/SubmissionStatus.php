<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

use AhmedGamal\EtaReceipt\Enums\SubmissionStatus as SubmissionStatusEnum;

final readonly class SubmissionStatus
{
    /** @param array<string,mixed> $raw */
    public function __construct(public SubmissionStatusEnum $status, public array $raw = []) {}
}

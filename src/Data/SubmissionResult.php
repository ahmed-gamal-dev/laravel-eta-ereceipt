<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class SubmissionResult
{
    /** @param list<AcceptedReceipt> $accepted @param list<RejectedReceipt> $rejected */
    public function __construct(public string $submissionUUID, public array $accepted, public array $rejected) {}
}

<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class Violation
{
    public function __construct(public string $field, public string $rule) {}
}

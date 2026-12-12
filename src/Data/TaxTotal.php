<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class TaxTotal
{
    public function __construct(public string $taxType, public string $amount) {}

    /** @return array<string,string> */
    public function toArray(): array
    {
        return ['taxType' => $this->taxType, 'amount' => $this->amount];
    }
}

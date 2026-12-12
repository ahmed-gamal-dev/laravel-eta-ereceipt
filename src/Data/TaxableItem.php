<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class TaxableItem
{
    public function __construct(public string $taxType, public string $amount, public ?string $subType = null, public ?string $rate = null) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $result = ['taxType' => $this->taxType, 'amount' => $this->amount];
        if ($this->subType !== null) {
            $result['subType'] = $this->subType;
        }
        if ($this->rate !== null) {
            $result['rate'] = $this->rate;
        }

        return $result;
    }
}

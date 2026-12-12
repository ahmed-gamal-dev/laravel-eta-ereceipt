<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class Discount
{
    public function __construct(public string $amount, public ?string $description = null, public ?string $rate = null) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $result = ['amount' => $this->amount];
        if ($this->description !== null) {
            $result['description'] = $this->description;
        }
        if ($this->rate !== null) {
            $result['rate'] = $this->rate;
        }

        return $result;
    }
}

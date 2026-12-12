<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class Beneficiary
{
    public function __construct(public ?string $type = null, public ?string $id = null, public ?string $name = null) {}

    /** @return array<string,string> */
    public function toArray(): array
    {
        return array_filter(['type' => $this->type, 'id' => $this->id, 'name' => $this->name], fn ($v) => $v !== null);
    }
}

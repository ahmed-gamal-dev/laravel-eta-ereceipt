<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class Buyer
{
    public function __construct(public string $type, public ?string $id = null, public ?string $name = null) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $result = ['type' => $this->type];
        if ($this->id !== null) {
            $result['id'] = $this->id;
        }
        if ($this->name !== null) {
            $result['name'] = $this->name;
        }

        return $result;
    }
}

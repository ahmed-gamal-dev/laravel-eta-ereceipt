<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

use AhmedGamal\EtaReceipt\Enums\SignatureType;

final readonly class Signature
{
    public function __construct(public SignatureType $signatureType, public string $value) {}

    /** @return array<string,string> */
    public function toArray(): array
    {
        return ['signatureType' => $this->signatureType->value, 'value' => $this->value];
    }
}

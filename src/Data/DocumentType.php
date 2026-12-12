<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class DocumentType
{
    public function __construct(public string $receiptType, public string $typeVersion = '1.2') {}

    /** @return array<string,string> */
    public function toArray(): array
    {
        return ['receiptType' => $this->receiptType, 'typeVersion' => $this->typeVersion];
    }
}

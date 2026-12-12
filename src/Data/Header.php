<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class Header
{
    public function __construct(
        public string $dateTimeIssued,
        public string $receiptNumber,
        public string $uuid = '',
        public string $previousUUID = '',
        public ?string $referenceOldUUID = null,
        public string $currency = 'EGP',
        public ?string $exchangeRate = null,
        public ?string $sOrderNameCode = null,
        public ?string $orderdeliveryMode = null,
        public ?string $grossWeight = null,
        public ?string $netWeight = null,
    ) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $values = get_object_vars($this);
        $result = [];
        foreach ($values as $key => $value) {
            if ($value !== null) {
                $result[$key] = $value;
            }
        }

        return $result;
    }
}

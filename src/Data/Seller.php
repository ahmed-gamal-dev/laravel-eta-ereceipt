<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class Seller
{
    public function __construct(
        public string $rin,
        public string $companyTradeName,
        public string $branchCode,
        public BranchAddress $branchAddress,
        public string $deviceSerialNumber,
        public ?string $syndicateLicenseNumber = null,
        public ?string $activityCode = null,
    ) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $values = get_object_vars($this);
        $values['branchAddress'] = $this->branchAddress->toArray();

        return array_filter($values, fn ($value) => $value !== null);
    }
}

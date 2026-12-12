<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class BranchAddress
{
    /** @param array<string,mixed>|null $extra */
    public function __construct(public ?string $country, public ?string $governorate, public ?string $regionCity, public ?string $street, public ?string $buildingNumber, public ?string $postalCode = null, public ?string $floor = null, public ?string $room = null, public ?string $landmark = null, public ?string $additionalInformation = null) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $result = [];
        foreach (get_object_vars($this) as $name => $value) {
            if ($value !== null) {
                $result[$name] = $value;
            }
        }

        return $result;
    }
}

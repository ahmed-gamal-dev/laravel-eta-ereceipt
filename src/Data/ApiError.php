<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class ApiError
{
    /** @param list<ApiError> $details */
    public function __construct(public ?string $message = null, public ?string $target = null, public ?string $propertyPath = null, public array $details = []) {}
}

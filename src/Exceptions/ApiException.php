<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Exceptions;

final class ApiException extends EtaReceiptException
{
    public function __construct(
        public readonly ?string $providerCode,
        public readonly ?string $providerMessage,
        public readonly ?string $target,
        ?string $safeMessage = null,
    ) {
        parent::__construct($safeMessage ?? 'The ETA eReceipt API rejected the request.');
    }
}

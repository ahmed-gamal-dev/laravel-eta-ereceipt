<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Signing;

use AhmedGamal\EtaReceipt\Exceptions\InvalidSignatureException;

final readonly class Certificate
{
    public function __construct(
        public string $subject,
        public string $serial,
        public string $validFrom,
        public string $validTo,
        public ?string $registrationNumber,
        public string $pem,
    ) {}

    public static function fromPem(string $pem): self
    {
        $details = openssl_x509_parse($pem);
        if (! is_array($details) || ! isset($details['subject'], $details['serialNumber'], $details['validFrom_time_t'], $details['validTo_time_t'])) {
            throw new InvalidSignatureException('The configured certificate PEM could not be parsed.');
        }
        $subjectParts = [];
        foreach ($details['subject'] as $key => $value) {
            $subjectParts[] = $key.'='.(is_scalar($value) ? (string) $value : '');
        }

        return new self(
            implode(', ', $subjectParts),
            (string) $details['serialNumber'],
            gmdate('Y-m-d\TH:i:s\Z', (int) $details['validFrom_time_t']),
            gmdate('Y-m-d\TH:i:s\Z', (int) $details['validTo_time_t']),
            null,
            $pem,
        );
    }
}

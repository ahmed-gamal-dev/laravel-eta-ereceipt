<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Signing;

use AhmedGamal\EtaReceipt\Exceptions\InvalidSignatureException;

final class SoftwareSigner implements Signer
{
    private ?Certificate $certificate = null;

    private ?string $certificatePem = null;

    private ?string $privateKeyPem = null;

    public function __construct(private readonly ?string $certificatePath, private readonly ?string $privateKeyPath, private readonly ?string $passphrase = null) {}

    private function load(): void
    {
        if ($this->certificatePem !== null) {
            return;
        }
        if ($this->certificatePath === null || $this->privateKeyPath === null) {
            throw new InvalidSignatureException('The software signer certificate and private key must be configured.');
        }
        $certificatePem = is_file($this->certificatePath) ? file_get_contents($this->certificatePath) : false;
        $privateKeyPem = is_file($this->privateKeyPath) ? file_get_contents($this->privateKeyPath) : false;
        if (! is_string($certificatePem) || $certificatePem === '' || ! is_string($privateKeyPem) || $privateKeyPem === '') {
            throw new InvalidSignatureException('The certificate or private key file could not be read.');
        }
        $this->certificate = Certificate::fromPem($certificatePem);
        $this->certificatePem = $certificatePem;
        $this->privateKeyPem = $privateKeyPem;
    }

    public function sign(string $canonicalText): string
    {
        $this->load();

        return (new CadesBes)->build($canonicalText, $this->certificatePem, $this->privateKeyPem, $this->passphrase);
    }

    public function certificate(): Certificate
    {
        $this->load();

        return $this->certificate;
    }
}

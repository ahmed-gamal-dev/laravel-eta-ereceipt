<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Signing;

interface Signer
{
    public function sign(string $canonicalText): string;

    public function certificate(): Certificate;
}

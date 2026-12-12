<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Enums;

enum SignatureType: string
{
    case Issuer = 'I';
    case ServiceProvider = 'S';
}

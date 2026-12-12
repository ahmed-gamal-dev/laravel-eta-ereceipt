<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Enums;

enum Environment: string
{
    case PreProduction = 'preprod';
    case Production = 'production';
}

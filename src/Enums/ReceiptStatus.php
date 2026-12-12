<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Enums;

enum ReceiptStatus: string
{
    case Valid = 'Valid';
    case Invalid = 'Invalid';
    case Cancelled = 'Cancelled';
}

<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Enums;

enum ReceiptType: string
{
    case Sale = 's';
    case ProfessionalServicesSales = 'SP';
}

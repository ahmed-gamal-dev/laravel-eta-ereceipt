<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Enums;

enum SubmissionStatus: string
{
    case InProgress = 'InProgress';
    case Valid = 'Valid';
    case Invalid = 'Invalid';
}

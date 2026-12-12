<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Uuid;

use AhmedGamal\EtaReceipt\Data\Header;
use AhmedGamal\EtaReceipt\Data\Receipt;
use AhmedGamal\EtaReceipt\Serialization\Canonicalizer;

final readonly class ReceiptUuid
{
    public function __construct(private Canonicalizer $canonicalizer) {}

    public function generate(Receipt $receipt): string
    {
        $header = $receipt->header;
        $copy = $receipt->withHeader(new Header(
            $header->dateTimeIssued,
            $header->receiptNumber,
            '',
            $header->previousUUID,
            $header->referenceOldUUID,
            $header->currency,
            $header->exchangeRate,
            $header->sOrderNameCode,
            $header->orderdeliveryMode,
            $header->grossWeight,
            $header->netWeight,
        ));

        return bin2hex(hash('sha256', $this->canonicalizer->serialize($copy), true));
    }

    public function chain(Receipt $receipt, string $previousUuid): Receipt
    {
        $header = $receipt->header;
        $uuid = $this->generate($receipt->withHeader(new Header(
            $header->dateTimeIssued,
            $header->receiptNumber,
            '',
            $previousUuid,
            $header->referenceOldUUID,
            $header->currency,
            $header->exchangeRate,
            $header->sOrderNameCode,
            $header->orderdeliveryMode,
            $header->grossWeight,
            $header->netWeight,
        )));

        return $receipt->withHeader(new Header(
            $header->dateTimeIssued,
            $header->receiptNumber,
            $uuid,
            $previousUuid,
            $header->referenceOldUUID,
            $header->currency,
            $header->exchangeRate,
            $header->sOrderNameCode,
            $header->orderdeliveryMode,
            $header->grossWeight,
            $header->netWeight,
        ));
    }
}

<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class ReceiptBatch
{
    /** @param list<Receipt> $receipts @param list<Signature> $signatures */
    public function __construct(public array $receipts, public array $signatures = []) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'receipts' => array_map(fn (Receipt $receipt) => $receipt->toArray(), $this->receipts),
            'signatures' => array_map(fn (Signature $signature) => $signature->toArray(), $this->signatures),
        ];
    }
}

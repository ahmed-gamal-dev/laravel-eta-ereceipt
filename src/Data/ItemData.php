<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class ItemData
{
    /** @param list<Discount> $commercialDiscountData @param list<Discount> $itemDiscountData @param list<TaxableItem> $taxableItems */
    public function __construct(
        public string $internalCode,
        public string $description,
        public string $itemType,
        public string $itemCode,
        public string $unitType,
        public string $quantity,
        public string $unitPrice,
        public string $netSale,
        public string $totalSale,
        public string $total,
        public array $commercialDiscountData = [],
        public array $itemDiscountData = [],
        public string $additionalCommercialDiscount = '0',
        public string $additionalItemDiscount = '0',
        public string $valueDifference = '0',
        public array $taxableItems = [],
    ) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'internalCode' => $this->internalCode,
            'description' => $this->description,
            'itemType' => $this->itemType,
            'itemCode' => $this->itemCode,
            'unitType' => $this->unitType,
            'quantity' => $this->quantity,
            'unitPrice' => $this->unitPrice,
            'netSale' => $this->netSale,
            'totalSale' => $this->totalSale,
            'total' => $this->total,
            'commercialDiscountData' => array_map(fn (Discount $d) => $d->toArray(), $this->commercialDiscountData),
            'itemDiscountData' => array_map(fn (Discount $d) => $d->toArray(), $this->itemDiscountData),
            'additionalCommercialDiscount' => $this->additionalCommercialDiscount,
            'additionalItemDiscount' => $this->additionalItemDiscount,
            'valueDifference' => $this->valueDifference,
            'taxableItems' => array_map(fn (TaxableItem $t) => $t->toArray(), $this->taxableItems),
        ];
    }
}

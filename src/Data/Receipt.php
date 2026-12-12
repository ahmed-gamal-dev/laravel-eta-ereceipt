<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

final readonly class Receipt
{
    /** @param list<ItemData> $itemData @param list<Discount> $extraReceiptDiscountData @param list<TaxTotal> $taxTotals */
    public function __construct(
        public Header $header,
        public DocumentType $documentType,
        public Seller $seller,
        public Buyer $buyer,
        public array $itemData,
        public string $totalSales,
        public string $totalCommercialDiscount,
        public string $totalItemsDiscount,
        public array $extraReceiptDiscountData,
        public string $netAmount,
        public string $feesAmount,
        public string $totalAmount,
        public array $taxTotals,
        public string $paymentMethod,
        public string $adjustment = '0',
        public ?Contractor $contractor = null,
        public ?Beneficiary $beneficiary = null,
    ) {}

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        $array = [
            'header' => $this->header->toArray(),
            'documentType' => $this->documentType->toArray(),
            'seller' => $this->seller->toArray(),
            'buyer' => $this->buyer->toArray(),
            'itemData' => array_map(fn (ItemData $item) => $item->toArray(), $this->itemData),
            'totalSales' => $this->totalSales,
            'totalCommercialDiscount' => $this->totalCommercialDiscount,
            'totalItemsDiscount' => $this->totalItemsDiscount,
            'extraReceiptDiscountData' => array_map(fn (Discount $discount) => $discount->toArray(), $this->extraReceiptDiscountData),
            'netAmount' => $this->netAmount,
            'feesAmount' => $this->feesAmount,
            'totalAmount' => $this->totalAmount,
            'taxTotals' => array_map(fn (TaxTotal $tax) => $tax->toArray(), $this->taxTotals),
            'paymentMethod' => $this->paymentMethod,
            'adjustment' => $this->adjustment,
        ];
        if ($this->contractor !== null) {
            $array['contractor'] = $this->contractor->toArray();
        }
        if ($this->beneficiary !== null) {
            $array['beneficiary'] = $this->beneficiary->toArray();
        }

        return $array;
    }

    public function withHeader(Header $header): self
    {
        return new self(
            $header,
            $this->documentType,
            $this->seller,
            $this->buyer,
            $this->itemData,
            $this->totalSales,
            $this->totalCommercialDiscount,
            $this->totalItemsDiscount,
            $this->extraReceiptDiscountData,
            $this->netAmount,
            $this->feesAmount,
            $this->totalAmount,
            $this->taxTotals,
            $this->paymentMethod,
            $this->adjustment,
            $this->contractor,
            $this->beneficiary,
        );
    }
}

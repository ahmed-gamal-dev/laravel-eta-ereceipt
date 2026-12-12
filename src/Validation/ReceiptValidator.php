<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Validation;

use AhmedGamal\EtaReceipt\Data\Header;
use AhmedGamal\EtaReceipt\Data\Receipt;
use AhmedGamal\EtaReceipt\Data\Violation;
use AhmedGamal\EtaReceipt\Serialization\Canonicalizer;

final class ReceiptValidator
{
    public function __construct(
        private readonly Canonicalizer $canonicalizer,
        private readonly string $buyerThreshold = '150000',
    ) {}

    /** @param list<Receipt> $batch @return list<Violation> */
    public function validateBatch(array $batch, ?string $submissionWindowStart = null): array
    {
        $violations = [];
        $posSerial = null;
        foreach ($batch as $index => $receipt) {
            $prefix = "receipts[$index]";
            $taxTypes = [];
            foreach ($receipt->taxTotals as $tax) {
                if (in_array($tax->taxType, $taxTypes, true)) {
                    $violations[] = new Violation("$prefix.taxTotals", 'tax type must be unique');
                }
                $taxTypes[] = $tax->taxType;
            }
            if (trim($receipt->seller->rin) === '') {
                $violations[] = new Violation("$prefix.seller.rin", 'issuer id is required');
            }
            if (trim($receipt->seller->companyTradeName) === '') {
                $violations[] = new Violation("$prefix.seller.companyTradeName", 'issuer name is required');
            }
            if (! in_array($receipt->buyer->type, ['B', 'P', 'F'], true)) {
                $violations[] = new Violation("$prefix.buyer.type", 'receiver type is required');
            }
            if ($receipt->buyer->type !== 'P') {
                if ($receipt->buyer->id === null || trim($receipt->buyer->id) === '') {
                    $violations[] = new Violation("$prefix.buyer.id", 'receiver id is required');
                }
                if ($receipt->buyer->name === null || trim($receipt->buyer->name) === '') {
                    $violations[] = new Violation("$prefix.buyer.name", 'receiver name is required');
                }
            }
            if ($receipt->buyer->type === 'P' && bccomp($receipt->totalAmount, $this->buyerThreshold, 5) >= 0) {
                if ($receipt->buyer->id === null || trim($receipt->buyer->id) === '') {
                    $violations[] = new Violation("$prefix.buyer.id", 'person buyer id is required at configured threshold');
                }
                if ($receipt->buyer->name === null || trim($receipt->buyer->name) === '') {
                    $violations[] = new Violation("$prefix.buyer.name", 'person buyer name is required at configured threshold');
                }
            }
            if (trim($receipt->documentType->receiptType) === '') {
                $violations[] = new Violation("$prefix.documentType.receiptType", 'document type is required');
            }
            if ($receipt->documentType->typeVersion !== '1.2') {
                $violations[] = new Violation("$prefix.documentType.typeVersion", 'document type version must be 1.2');
            }
            if (trim($receipt->header->receiptNumber) === '') {
                $violations[] = new Violation("$prefix.header.receiptNumber", 'receipt number is required');
            }
            $issued = strtotime($receipt->header->dateTimeIssued);
            if ($issued === false) {
                $violations[] = new Violation("$prefix.header.dateTimeIssued", 'issuance date time format must be valid');
            } else {
                if ($issued > time()) {
                    $violations[] = new Violation("$prefix.header.dateTimeIssued", 'issuance date time cannot be in the future');
                }
                if ($receipt->header->referenceOldUUID === null && $submissionWindowStart !== null && $issued < strtotime($submissionWindowStart)) {
                    $violations[] = new Violation("$prefix.header.dateTimeIssued", 'issuance date time must be inside the submission window');
                }
            }
            if ($receipt->header->referenceOldUUID !== null && hash_equals($receipt->header->referenceOldUUID, $receipt->header->uuid)) {
                $violations[] = new Violation("$prefix.header.referenceOldUUID", 'reference old UUID must differ from UUID');
            }
            if ($receipt->buyer->type === 'B' && $receipt->seller->rin === $receipt->buyer->id) {
                $violations[] = new Violation("$prefix.buyer.id", 'issuer and business receiver cannot be the same');
            }
            if (trim($receipt->seller->branchCode) === '') {
                $violations[] = new Violation("$prefix.seller.branchCode", 'issuer branch id is required');
            }
            if ($receipt->header->currency !== 'EGP' && ($receipt->header->exchangeRate === null || trim($receipt->header->exchangeRate) === '')) {
                $violations[] = new Violation("$prefix.header.exchangeRate", 'exchange rate is required for non-EGP currency');
            }
            if ($receipt->header->currency === 'EGP' && $receipt->header->exchangeRate !== null) {
                $violations[] = new Violation("$prefix.header.exchangeRate", 'exchange rate is not required for EGP currency');
            }
            if ($receipt->documentType->receiptType === 's' && $receipt->header->referenceOldUUID !== null) {
                $violations[] = new Violation("$prefix.header.referenceOldUUID", 'reference old UUID is not allowed on sale receipt');
            }
            if (! preg_match('/^[a-fA-F0-9]{64}$/', $receipt->header->uuid)) {
                $violations[] = new Violation("$prefix.header.uuid", 'document UUID must be a 64-character hash');
            }
            if ($receipt->header->uuid !== '' && $receipt->header->uuid !== bin2hex(hash('sha256', $this->canonicalizer->serialize($receipt), true))) {
                // receipt serializes with its own uuid by default; compare requires empty uuid
                $header = $receipt->header;
                $copy = $receipt->withHeader(new Header(
                    $header->dateTimeIssued, $header->receiptNumber, '', $header->previousUUID,
                    $header->referenceOldUUID, $header->currency, $header->exchangeRate,
                    $header->sOrderNameCode, $header->orderdeliveryMode, $header->grossWeight, $header->netWeight
                ));
                $expected = bin2hex(hash('sha256', $this->canonicalizer->serialize($copy), true));
                if (! hash_equals(strtolower($receipt->header->uuid), $expected)) {
                    $violations[] = new Violation("$prefix.header.uuid", 'document UUID must match serialized content excluding UUID');
                }
            }
            if ($receipt->header->previousUUID !== '' && ! preg_match('/^[a-fA-F0-9]{64}$/', $receipt->header->previousUUID)) {
                $violations[] = new Violation("$prefix.header.previousUUID", 'previous UUID must be a 64-character hash');
            }
            if (bccomp($receipt->feesAmount, '0', 5) !== 0) {
                $violations[] = new Violation("$prefix.feesAmount", 'feesAmount accepts only zero');
            }
            if (bccomp($receipt->adjustment, '0', 5) !== 0) {
                $violations[] = new Violation("$prefix.adjustment", 'adjustment accepts only zero');
            }
            if ($posSerial === null) {
                $posSerial = $receipt->seller->deviceSerialNumber;
            }
            if ($posSerial !== $receipt->seller->deviceSerialNumber) {
                $violations[] = new Violation("$prefix.seller.deviceSerialNumber", 'all receipts in a POS submission must use the same POS');
            }

            // issuer/token, POS activation and taxpayer B2C eligibility intentionally cannot be checked locally.
        }

        return $violations;
    }
}

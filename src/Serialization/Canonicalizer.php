<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Serialization;

use AhmedGamal\EtaReceipt\Data\Receipt;
use AhmedGamal\EtaReceipt\Data\ReceiptBatch;
use AhmedGamal\EtaReceipt\Exceptions\ValidationException;

final class Canonicalizer
{
    public function serialize(Receipt|ReceiptBatch|array $value): string
    {
        if ($value instanceof Receipt) {
            $value = $value->toArray();
        }
        if ($value instanceof ReceiptBatch) {
            $value = $value->toArray();
        }

        return $this->serializeValue($value);
    }

    public function hash(Receipt|ReceiptBatch|array $value): string
    {
        return hash('sha256', $this->serialize($value), true);
    }

    private function serializeValue(mixed $value): string
    {
        if (is_array($value)) {
            return $this->serializeArray($value);
        }
        if (is_string($value)) {
            return '"'.$value.'"';
        }
        if (is_int($value)) {
            return '"'.(string) $value.'"';
        }
        if (is_bool($value)) {
            return '"'.($value ? 'true' : 'false').'"';
        }
        if ($value === null) {
            return '""';
        }
        throw new ValidationException([]);
    }

    private function serializeArray(array $value): string
    {
        if (array_is_list($value)) {
            throw new ValidationException([]);
        }
        $serialized = '';
        foreach ($value as $name => $element) {
            $property = '"'.strtoupper((string) $name).'"';
            if (is_array($element) && array_is_list($element)) {
                $serialized .= $property;
                foreach ($element as $item) {
                    $serialized .= $property.$this->serializeValue($item);
                }

                continue;
            }
            $serialized .= $property.$this->serializeValue($element);
        }

        return $serialized;
    }
}

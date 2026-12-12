<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Signing;

final class Der
{
    public static function tlv(int $tag, string $value): string
    {
        return chr($tag).self::length(strlen($value)).$value;
    }

    public static function sequence(string $value): string
    {
        return self::tlv(0x30, $value);
    }

    public static function set(string $value): string
    {
        return self::tlv(0x31, $value);
    }

    public static function oid(string $dots): string
    {
        $parts = array_map('intval', explode('.', $dots));
        $first = $parts[0] * 40 + $parts[1];
        $bytes = self::base128($first);
        for ($i = 2; $i < count($parts); $i++) {
            $bytes .= self::base128($parts[$i]);
        }

        return self::tlv(0x06, $bytes);
    }

    public static function integer(string $hex): string
    {
        if ($hex === '') {
            $hex = '00';
        }
        $bytes = hex2bin($hex);
        if ($bytes === false) {
            throw new \InvalidArgumentException('Integer hex is invalid.');
        }
        if ((ord($bytes[0]) & 0x80) !== 0) {
            $bytes = "\x00".$bytes;
        }

        return self::tlv(0x02, $bytes);
    }

    public static function octet(string $value): string
    {
        return self::tlv(0x04, $value);
    }

    public static function utc(string $value): string
    {
        return self::tlv(0x17, gmdate('ymdHis\Z', strtotime($value) ?: time()));
    }

    public static function context(int $number, string $value, bool $explicit = false): string
    {
        return self::tlv(0xA0 + $number, $value);
    }

    public static function null(): string
    {
        return "\x05\x00";
    }

    private static function length(int $length): string
    {
        if ($length < 128) {
            return chr($length);
        }
        $hex = strtoupper(str_pad(dechex($length), 2, '0', STR_PAD_LEFT));
        if (strlen($hex) % 2 !== 0) {
            $hex = '0'.$hex;
        }
        $bytes = hex2bin($hex);

        return chr(0x80 | strlen($bytes)).$bytes;
    }

    private static function base128(int $number): string
    {
        $stack = [];
        do {
            $stack[] = $number & 0x7F;
            $number >>= 7;
        } while ($number > 0);
        $out = '';
        while ($stack) {
            $byte = array_pop($stack);
            $out .= chr((count($stack) ? 0x80 : 0) | $byte);
        }

        return $out;
    }
}

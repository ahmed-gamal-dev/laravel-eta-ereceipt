<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Signing;

use AhmedGamal\EtaReceipt\Exceptions\InvalidSignatureException;

final class CadesBes
{
    public function build(string $canonicalText, string $pemCertificate, string $privateKey, ?string $passphrase = null): string
    {
        $key = $passphrase === null ? openssl_pkey_get_private($privateKey) : openssl_pkey_get_private($privateKey, $passphrase);
        if ($key === false) {
            throw new InvalidSignatureException('The configured private key could not be loaded.');
        }
        $derCertificate = $this->certificateDer($pemCertificate);
        $issuer = $this->certificateIssuer($derCertificate);
        $serial = $this->certificateSerial($derCertificate);

        $contentType = Der::oid('1.2.840.113549.1.7.1');
        $messageDigest = Der::octet(hash('sha256', $canonicalText, true));
        $signingTime = Der::utc(gmdate('Y-m-d\TH:i:s\Z'));
        $certificateHash = Der::octet(hash('sha256', $derCertificate, true));
        $attributes = Der::sequence(Der::sequence(Der::oid('1.2.840.113549.1.9.3').Der::set($contentType))
            .Der::sequence(Der::oid('1.2.840.113549.1.9.5').Der::set($signingTime))
            .Der::sequence(Der::oid('1.2.840.113549.1.9.4').Der::set($messageDigest))
            .Der::sequence(Der::oid('1.2.840.113549.1.9.16.2.47').Der::set(Der::sequence(Der::sequence($certificateHash)))));
        $attributesContent = substr($attributes, $this->derHeaderLength($attributes));
        $implicitAttributes = Der::context(0, $attributesContent, true);
        $signedAttrsForSigning = Der::set($attributesContent);
        $signature = '';
        if (! openssl_sign($signedAttrsForSigning, $signature, $key, OPENSSL_ALGO_SHA256)) {
            throw new InvalidSignatureException('The canonical text could not be signed.');
        }

        $digestAlgorithm = Der::sequence(Der::oid('2.16.840.1.101.3.4.2.1').Der::null());
        $encap = Der::sequence(Der::oid('1.2.840.113549.1.7.1'));
        $sid = Der::sequence($issuer.Der::integer($serial));
        $signerInfo = Der::sequence(Der::integer('01').$sid.Der::sequence(Der::oid('2.16.840.1.101.3.4.2.1').Der::null()).$implicitAttributes.Der::sequence(Der::oid('1.2.840.113549.1.1.1').Der::null()).Der::octet($signature));
        $signedData = Der::sequence(Der::integer('03').Der::set($digestAlgorithm).$encap.Der::context(0, $derCertificate, true).Der::set($signerInfo));
        $contentInfo = Der::sequence(Der::oid('1.2.840.113549.1.7.2').Der::context(0, $signedData, true));

        return base64_encode($contentInfo);
    }

    private function certificateDer(string $pem): string
    {
        if (! preg_match('/-----BEGIN CERTIFICATE-----([A-Za-z0-9+\/=\r\n]+)-----END CERTIFICATE-----/', $pem, $matches)) {
            throw new InvalidSignatureException('The configured certificate PEM could not be parsed.');
        }
        $der = base64_decode(preg_replace('/\s+/', '', $matches[1]), true);
        if ($der === false) {
            throw new InvalidSignatureException('The configured certificate is not valid base64.');
        }

        return $der;
    }

    private function certificateIssuer(string $der): string
    {
        $parsed = $this->parseChildren($der);
        $tbs = $parsed[0] ?? '';
        $children = $this->parseChildren($tbs);
        $index = 0;
        if (isset($children[0]) && ord($children[0][0]) === 0xA0) {
            $index++;
        }
        $index++;
        $index++;

        return $children[$index] ?? '';
    }

    private function certificateSerial(string $der): string
    {
        $parsed = $this->parseChildren($der);
        $tbs = $parsed[0] ?? '';
        $children = $this->parseChildren($tbs);
        $index = isset($children[0]) && ord($children[0][0]) === 0xA0 ? 1 : 0;
        $serialValue = $this->valueOf($children[$index] ?? "\x02\x01\x00");

        return bin2hex(ltrim($serialValue, "\x00"));
    }

    /** @return list<string> */
    private function parseChildren(string $tlv): array
    {
        $value = $this->valueOf($tlv);
        $children = [];
        $offset = 0;
        while ($offset < strlen($value)) {
            $length = $this->readTlv($value, $offset);
            $children[] = substr($value, $offset, $length['length']);
            $offset += $length['length'];
        }

        return $children;
    }

    private function valueOf(string $tlv): string
    {
        if (strlen($tlv) < 2) {
            return '';
        }
        $header = $this->readLength($tlv, 1);

        return substr($tlv, $header['header'], $header['length']);
    }

    private function readTlv(string $data, int $offset): array
    {
        $header = $this->readLength($data, $offset + 1);

        return ['length' => ($header['header'] - $offset) + $header['length']];
    }

    private function readLength(string $data, int $offset): array
    {
        $first = ord($data[$offset]);
        if (($first & 0x80) === 0) {
            return ['header' => $offset + 1, 'length' => $first];
        }
        $count = $first & 0x7F;
        $length = 0;
        for ($i = 1; $i <= $count; $i++) {
            $length = ($length << 8) | ord($data[$offset + $i]);
        }

        return ['header' => $offset + 1 + $count, 'length' => $length];
    }

    private function derHeaderLength(string $tlv): int
    {
        return $this->readLength($tlv, 1)['header'];
    }
}

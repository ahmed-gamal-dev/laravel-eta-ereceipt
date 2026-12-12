<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Serialization\Canonicalizer;
use AhmedGamal\EtaReceipt\Signing\CadesBes;

final class SigningTest extends TestCase
{
    private function certificateAndKey(): array
    {
        $key = openssl_pkey_new([
            'private_key_bits' => 2048,
            'private_key_type' => OPENSSL_KEYTYPE_RSA,
        ]);
        self::assertNotFalse($key);
        $dn = ['commonName' => 'Test Certificate', 'organizationName' => 'Self Signed Test Only'];
        $certificate = openssl_csr_new($dn, $key);
        $x509 = openssl_csr_sign($certificate, null, $key, 365);
        openssl_pkey_export($key, $privateKey);
        openssl_x509_export($x509, $certificatePem);

        return [$certificatePem, $privateKey];
    }

    public function test_cades_cms_parses_and_changed_amount_breaks_verification(): void
    {
        [$certificate, $privateKey] = $this->certificateAndKey();
        $canonical = $this->app->make(Canonicalizer::class)->serialize($this->receipt());
        $cmsBase64 = (new CadesBes)->build($canonical, $certificate, $privateKey);
        $cms = base64_decode($cmsBase64, true);
        self::assertIsString($cms);
        $cmsPath = tempnam(sys_get_temp_dir(), 'eta-cms-');
        $contentPath = tempnam(sys_get_temp_dir(), 'eta-content-');
        $certPath = tempnam(sys_get_temp_dir(), 'eta-cert-');
        file_put_contents($cmsPath, $cms);
        file_put_contents($contentPath, $canonical);
        file_put_contents($certPath, $certificate);

        exec('openssl cms -cmsout -print -inform DER -in '.escapeshellarg($cmsPath).' 2>&1', $output, $status);
        self::assertSame(0, $status, implode("\n", $output));
        $print = implode("\n", $output);
        self::assertStringContainsString('sha256', $print);
        preg_match('/-----BEGIN CERTIFICATE-----([A-Za-z0-9+\/=\r\n]+)-----END CERTIFICATE-----/', $certificate, $matches);
        $certificateDer = base64_decode(preg_replace('/\s+/', '', $matches[1]), true);
        self::assertIsString($certificateDer);
        self::assertStringContainsString(strtoupper(hash('sha256', $certificateDer)), $print);
        $messageDigestHex = bin2hex(hash('sha256', $canonical, true));
        $start = strpos($print, 'object: messageDigest');
        $end = strpos($print, 'object: id-smime-aa-signingCertificateV2', $start === false ? 0 : $start);
        self::assertNotFalse($start);
        self::assertNotFalse($end);
        $block = substr($print, (int) $start, (int) $end - (int) $start);
        self::assertStringContainsString('messageDigest', $block);

        exec('openssl cms -verify -noverify -binary -inform DER -in '.escapeshellarg($cmsPath).' -content '.escapeshellarg($contentPath).' -out /dev/null 2>&1', $verifyOutput, $verifyStatus);
        self::assertSame(0, $verifyStatus, implode("\n", $verifyOutput));

        file_put_contents($contentPath, $canonical.'changed');
        exec('openssl cms -verify -noverify -binary -inform DER -in '.escapeshellarg($cmsPath).' -content '.escapeshellarg($contentPath).' -out /dev/null 2>&1', $changedOutput, $changedStatus);
        self::assertNotSame(0, $changedStatus);

        @unlink($cmsPath);
        @unlink($contentPath);
        @unlink($certPath);
    }
}

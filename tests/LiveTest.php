<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use PHPUnit\Framework\TestCase;

final class LiveTest extends TestCase
{
    public function test_live_submission_is_explicitly_disabled(): void
    {
        $required = [
            'ETA_ERECEIPT_CLIENT_ID',
            'ETA_ERECEIPT_CLIENT_SECRET',
            'ETA_ERECEIPT_POS_SERIAL',
            'ETA_ERECEIPT_POS_OS_VERSION',
            'ETA_ERECEIPT_POS_MODEL_FRAMEWORK',
            'ETA_ERECEIPT_POS_PRESHARED_KEY',
            'ETA_ERECEIPT_CERTIFICATE_PATH',
            'ETA_ERECEIPT_PRIVATE_KEY_PATH',
        ];
        foreach ($required as $name) {
            if (! is_string(getenv($name)) || getenv($name) === '') {
                self::markTestSkipped('Live ETA eReceipt credentials and certificate are not configured.');
            }
        }
        self::markTestSkipped('Live submission test is intentionally not implemented.');
    }
}

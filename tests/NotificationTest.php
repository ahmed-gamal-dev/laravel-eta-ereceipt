<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Tests;

use AhmedGamal\EtaReceipt\Data\ReceiptNotification;
use PHPUnit\Framework\TestCase as PHPUnit;

final class NotificationTest extends PHPUnit
{
    public function test_multi_receipt_payload_is_typed(): void
    {
        $notifications = ReceiptNotification::fromArray([
            'deliveryId' => 'delivery-1',
            'type' => 'Receipt',
            'count' => 2,
            'message' => [
                ['type' => 'Validated', 'uuid' => 'a', 'submissionUUID' => 's1', 'longId' => 'l1', 'internalId' => 'r1', 'status' => 'Valid'],
                ['type' => 'Cancelled', 'uuid' => 'b', 'submissionUUID' => 's1', 'longId' => 'l2', 'internalId' => 'r2', 'status' => 'Cancelled'],
            ],
        ]);
        self::assertCount(2, $notifications);
        self::assertSame('delivery-1', $notifications[0]->deliveryId);
        self::assertSame('Valid', $notifications[0]->status->value);
    }
}

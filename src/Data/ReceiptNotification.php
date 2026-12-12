<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt\Data;

use AhmedGamal\EtaReceipt\Enums\ReceiptStatus;

final readonly class ReceiptNotification
{
    public function __construct(
        public string $deliveryId,
        public string $type,
        public int $count,
        public string $notificationType,
        public string $uuid,
        public string $submissionUUID,
        public string $longId,
        public string $internalId,
        public ReceiptStatus $status,
    ) {}

    /** @return list<ReceiptNotification> */
    public static function fromArray(array $payload): array
    {
        $deliveryId = (string) ($payload['deliveryId'] ?? '');
        $batchType = (string) ($payload['type'] ?? '');
        $count = (int) ($payload['count'] ?? 0);
        $messages = is_array($payload['message'] ?? null) ? $payload['message'] : [];
        $notifications = [];
        foreach ($messages as $message) {
            if (! is_array($message)) {
                continue;
            }
            $status = ReceiptStatus::tryFrom((string) ($message['status'] ?? ''));
            if ($status === null) {
                continue;
            }
            $notifications[] = new self(
                $deliveryId,
                $batchType,
                $count,
                (string) ($message['type'] ?? ''),
                (string) ($message['uuid'] ?? ''),
                (string) ($message['submissionUUID'] ?? ''),
                (string) ($message['longId'] ?? ''),
                (string) ($message['internalId'] ?? ''),
                $status,
            );
        }

        return $notifications;
    }
}

<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt;

use AhmedGamal\EtaReceipt\Data\ReceiptBatch;
use AhmedGamal\EtaReceipt\Data\ReceiptDetails;
use AhmedGamal\EtaReceipt\Data\Signature;
use AhmedGamal\EtaReceipt\Data\SubmissionResult;
use AhmedGamal\EtaReceipt\Data\SubmissionStatus;
use AhmedGamal\EtaReceipt\Enums\SignatureType;
use AhmedGamal\EtaReceipt\Events\BatchAccepted;
use AhmedGamal\EtaReceipt\Events\BatchRejected;
use AhmedGamal\EtaReceipt\Events\BatchSigned;
use AhmedGamal\EtaReceipt\Events\BatchSubmitted;
use AhmedGamal\EtaReceipt\Events\ReceiptValidated;
use AhmedGamal\EtaReceipt\Exceptions\ValidationException;
use AhmedGamal\EtaReceipt\Serialization\Canonicalizer;
use AhmedGamal\EtaReceipt\Signing\Signer;
use AhmedGamal\EtaReceipt\Validation\ReceiptValidator;
use Illuminate\Contracts\Events\Dispatcher;

final class EtaReceipt
{
    public function __construct(
        private readonly EtaReceiptClient $client,
        private readonly Signer $signer,
        private readonly Canonicalizer $canonicalizer,
        private readonly ReceiptValidator $validator,
        private readonly Dispatcher $events,
    ) {}

    public function validate(array $receipts, ?string $submissionWindowStart = null): array
    {
        $violations = $this->validator->validateBatch($receipts, $submissionWindowStart);
        foreach ($receipts as $receipt) {
            $this->events->dispatch(new ReceiptValidated($receipt, $violations));
        }

        return $violations;
    }

    public function signBatch(array $receipts): ReceiptBatch
    {
        $batch = new ReceiptBatch($receipts);
        $canonical = $this->canonicalizer->serialize($batch);
        $signature = new Signature(SignatureType::Issuer, $this->signer->sign($canonical));
        $signed = new ReceiptBatch($receipts, [$signature]);
        $this->events->dispatch(new BatchSigned($signed));

        return $signed;
    }

    public function submit(array $receipts): SubmissionResult
    {
        $violations = $this->validate($receipts);
        if ($violations !== []) {
            throw new ValidationException($violations);
        }
        $batch = $this->signBatch($receipts);
        $this->events->dispatch(new BatchSubmitted($batch));
        $result = $this->client->submit($batch);
        $this->events->dispatch($result->rejected === [] ? new BatchAccepted($result) : new BatchRejected($result));

        return $result;
    }

    public function details(string $uuid): ReceiptDetails
    {
        return $this->client->getReceiptDetails($uuid);
    }

    public function raw(string $uuid): ReceiptDetails
    {
        return $this->client->getReceipt($uuid);
    }

    public function search(array $query = []): ReceiptDetails
    {
        return $this->client->search($query);
    }

    public function recent(array $query = []): ReceiptDetails
    {
        return $this->client->recent($query);
    }

    public function submissionStatus(string $submissionUuid, array $query = []): SubmissionStatus
    {
        return $this->client->getSubmissionStatus($submissionUuid, $query);
    }
}

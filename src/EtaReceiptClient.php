<?php

declare(strict_types=1);

namespace AhmedGamal\EtaReceipt;

use AhmedGamal\EtaReceipt\Auth\PosTokenProvider;
use AhmedGamal\EtaReceipt\Data\AcceptedReceipt;
use AhmedGamal\EtaReceipt\Data\ApiError;
use AhmedGamal\EtaReceipt\Data\ReceiptBatch;
use AhmedGamal\EtaReceipt\Data\ReceiptDetails;
use AhmedGamal\EtaReceipt\Data\RejectedReceipt;
use AhmedGamal\EtaReceipt\Data\SubmissionResult;
use AhmedGamal\EtaReceipt\Data\SubmissionStatus;
use AhmedGamal\EtaReceipt\Enums\SubmissionStatus as SubmissionStatusEnum;
use AhmedGamal\EtaReceipt\Exceptions\ApiException;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Http\Client\Factory;
use Illuminate\Http\Client\Response;

final class EtaReceiptClient
{
    public function __construct(
        private readonly Factory $http,
        private readonly PosTokenProvider $tokens,
        private readonly EtaReceiptConfig $config,
        private readonly Dispatcher $events,
    ) {}

    public function submit(ReceiptBatch $batch, array $headers = []): SubmissionResult
    {
        $response = $this->send(function (string $token) use ($batch, $headers) {
            return $this->http->acceptJson()->withToken($token)->withHeaders($headers)
                ->timeout($this->config->timeout())->connectTimeout($this->config->connectTimeout())
                ->post($this->config->apiBaseUrl.'/api/v1/receiptsubmissions', $batch->toArray());
        });
        $this->assertSuccess($response, [202]);
        $accepted = [];
        foreach (($response->json('acceptedDocuments') ?? []) as $item) {
            $accepted[] = new AcceptedReceipt((string) ($item['uuid'] ?? ''), (string) ($item['longId'] ?? ''), (string) ($item['receiptNumber'] ?? ''));
        }
        $rejected = [];
        foreach (($response->json('rejectedDocuments') ?? []) as $item) {
            $error = is_array($item['error'] ?? null) ? $this->error($item['error']) : null;
            $rejected[] = new RejectedReceipt((string) ($item['receiptNumber'] ?? ''), (string) ($item['uuid'] ?? ''), $error);
        }

        return new SubmissionResult((string) $response->json('submissionUUID'), $accepted, $rejected);
    }

    public function getReceiptDetails(string $uuid): ReceiptDetails
    {
        $response = $this->send(fn (string $token) => $this->get('/api/v1/receipts/'.rawurlencode($uuid).'/details', $token));
        $this->assertSuccess($response, [200]);

        return new ReceiptDetails($response->json());
    }

    public function getReceipt(string $uuid): ReceiptDetails
    {
        $response = $this->send(fn (string $token) => $this->get('/api/v1/receipts/'.rawurlencode($uuid).'/raw', $token));
        $this->assertSuccess($response, [200]);

        return new ReceiptDetails($response->json());
    }

    /** @param array<string,mixed> $query */
    public function search(array $query = []): ReceiptDetails
    {
        $response = $this->send(fn (string $token) => $this->get('/api/v1/receipts/search', $token, $query));
        $this->assertSuccess($response, [200]);

        return new ReceiptDetails($response->json());
    }

    /** @param array<string,mixed> $query */
    public function recent(array $query = []): ReceiptDetails
    {
        $response = $this->send(fn (string $token) => $this->get('/api/v1/receipts/recent', $token, $query));
        $this->assertSuccess($response, [200]);

        return new ReceiptDetails($response->json());
    }

    /** @param array<string,mixed> $query */
    public function getSubmissionStatus(string $submissionUuid, array $query = []): SubmissionStatus
    {
        $response = $this->send(fn (string $token) => $this->get('/api/v1/receiptsubmissions/'.rawurlencode($submissionUuid).'/details', $token, $query));
        $this->assertSuccess($response, [200]);
        $status = SubmissionStatusEnum::tryFrom((string) $response->json('status')) ?? SubmissionStatusEnum::InProgress;

        return new SubmissionStatus($status, $response->json());
    }

    private function send(callable $call): Response
    {
        $response = $call($this->tokens->token());
        if ($response->status() === 401) {
            return $this->tokens->retryAfterUnauthorized(fn (string $token) => $call($token));
        }

        return $response;
    }

    private function get(string $path, string $token, array $query = []): Response
    {
        $request = $this->http->acceptJson()->withToken($token)->timeout($this->config->timeout())->connectTimeout($this->config->connectTimeout());

        return $query === [] ? $request->get($this->config->apiBaseUrl.$path) : $request->get($this->config->apiBaseUrl.$path, $query);
    }

    /** @param list<int> $expected */
    private function assertSuccess(Response $response, array $expected): void
    {
        if (! in_array($response->status(), $expected, true)) {
            $body = $response->json();
            $code = is_array($body) ? ($body['code'] ?? $body['error'] ?? null) : null;
            $message = is_array($body) ? ($body['message'] ?? null) : null;
            $target = is_array($body) ? ($body['target'] ?? null) : null;
            throw new ApiException(is_string($code) ? $code : null, is_string($message) ? $message : null, is_string($target) ? $target : null);
        }
    }

    private function error(array $error): ApiError
    {
        $details = [];
        foreach (is_array($error['details'] ?? null) ? $error['details'] : [] as $detail) {
            if (is_array($detail)) {
                $details[] = $this->error($detail);
            }
        }

        return new ApiError(
            is_string($error['message'] ?? null) ? $error['message'] : null,
            is_string($error['target'] ?? null) ? $error['target'] : null,
            is_string($error['propertyPath'] ?? null) ? $error['propertyPath'] : null,
            $details,
        );
    }
}

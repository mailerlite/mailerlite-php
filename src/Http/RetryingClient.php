<?php

namespace MailerLite\Http;

use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

final class RetryingClient implements ClientInterface
{
    /** @var ClientInterface */
    private $inner;

    /** @var int */
    private $maxAttempts;

    /** @var int */
    private $baseDelayMs;

    public function __construct(
        ClientInterface $inner,
        int $maxAttempts = 3,
        int $baseDelayMs = 300
    ) {
        $this->inner = $inner;
        $this->maxAttempts = $maxAttempts;
        $this->baseDelayMs = $baseDelayMs;
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $body = $request->getBody();
        // The transport may consume the stream. Only retry if we can replay the same bytes.
        if (!$body->isSeekable()) {
            return $this->inner->sendRequest($request);
        }
        try {
            $start = $body->tell();
        } catch (\RuntimeException $e) {
            return $this->inner->sendRequest($request);
        }

        $attempt = 0;

        do {
            $attempt++;
            $response = $this->inner->sendRequest($request);
            if (!$this->shouldRetry($response, $attempt)) {
                return $response;
            }

            try {
                $body->seek($start);
            } catch (\RuntimeException $e) {
                return $response;
            }
            $this->waitBeforeRetry($response, $attempt);
        } while ($attempt < $this->maxAttempts);

        return $response;
    }

    private function shouldRetry(ResponseInterface $response, int $attempt): bool
    {
        if ($attempt >= $this->maxAttempts) {
            return false;
        }
        $statusCode = $response->getStatusCode();
        return $statusCode === 429 || $statusCode >= 500;
    }

    private function waitBeforeRetry(ResponseInterface $response, int $attempt): void
    {
        $retryAfter = $response->getHeaderLine('Retry-After');
        $delayMs = $this->calculateDelayMs($retryAfter, $attempt);
        usleep($delayMs * 1000);
    }

    private function calculateDelayMs(string $retryAfter, int $attempt): int
    {
        if ($retryAfter !== '' && is_numeric($retryAfter)) {
            return (int) $retryAfter * 1000;
        }
        return $this->baseDelayMs * (2 ** ($attempt - 1));
    }
}

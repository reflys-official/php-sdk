<?php

declare(strict_types=1);

namespace Reflys\Api\Http;

use Reflys\Api\Exception\NetworkException;

/** Sends one HTTP request. Swap it out for tests or a custom HTTP stack. */
interface Transport
{
    /**
     * @param array<string, string> $headers
     *
     * @throws NetworkException when no HTTP response was received
     */
    public function send(string $method, string $url, array $headers, ?string $body, float $timeoutSeconds): Response;
}

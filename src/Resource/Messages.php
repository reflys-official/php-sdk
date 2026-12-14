<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Sending messages: scope messages:send. */
final class Messages extends Resource
{
    /**
     * `POST /messages`: ['contact_id' => .., 'text' => ..] or
     * ['contact_id' => .., 'template' => ['id' => .., 'variables' => [..]]].
     *
     * An Idempotency-Key is always sent (a UUID unless you pass one), so retries never send twice.
     */
    public function send(array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/messages', body: $body, idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }
}

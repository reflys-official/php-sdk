<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Comments on your Instagram and Facebook Page posts: scope comments:write. */
final class Comments extends Resource
{
    /**
     * `POST /comments/{id}/reply`: ['text' => .., 'mode' => 'public'|'private'] (default public).
     * `$id` is `comment.id` from a `comment.received` event.
     *
     * An Idempotency-Key is always sent (a UUID unless you pass one), so retries never reply twice.
     */
    public function reply(string $id, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/comments/' . self::seg($id) . '/reply', body: $body, idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }

    /** `POST /comments/{id}/hide` (an Idempotency-Key is always sent). */
    public function hide(string $id, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/comments/' . self::seg($id) . '/hide', idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }
}

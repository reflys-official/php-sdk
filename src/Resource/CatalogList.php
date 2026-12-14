<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Tags, fields and lists: a paginated list you can also add to. */
final class CatalogList extends SimpleList
{
    /**
     * `POST /tags` ['name' => ..], `POST /lists` ['name' => .., 'channel' => ..] or
     * `POST /fields` ['name' => .., 'type' => .., 'description' => ..].
     * When one with this name already exists it is returned as it is (`created` is false).
     *
     * An Idempotency-Key is always sent (a UUID unless you pass one), so a retry never creates twice.
     */
    public function create(array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', $this->path, body: $body, idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }
}

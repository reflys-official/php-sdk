<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** The template library, read only: scope templates:read. */
final class Templates extends Resource
{
    /** @param array<string, mixed> $params channel, status, q, limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/templates', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/templates', $params);
    }

    /** `GET /templates/{id}` (wa:12, ms:3, tl:5, sr:9). */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/templates/' . self::seg($id));
    }
}

<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Forms and their submissions: scope forms:read. */
final class Forms extends Resource
{
    /** @param array<string, mixed> $params status, limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/forms', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/forms', $params);
    }

    /** `GET /forms/{id}/submissions` (since, limit, cursor). */
    public function submissions(string $id, array $params = []): ?array
    {
        return $this->client->request('GET', '/forms/' . self::seg($id) . '/submissions', $params);
    }

    public function iterateSubmissions(string $id, array $params = []): \Generator
    {
        return $this->client->paginate('/forms/' . self::seg($id) . '/submissions', $params);
    }
}

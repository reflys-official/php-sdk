<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Saved contact segments (for campaigns): scope contacts:read. */
final class Segments extends Resource
{
    /** @param array<string, mixed> $params limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/segments', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/segments', $params);
    }
}

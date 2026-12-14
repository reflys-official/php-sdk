<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/**
 * A cursor-paginated list endpoint: tags, fields, lists, WhatsApp templates.
 * list() returns one page (data, next_cursor, has_more; 25 items unless you pass limit);
 * use iterate() or all() to get every item.
 */
class SimpleList extends Resource
{
    public function __construct(ReflysClient $client, protected readonly string $path)
    {
        parent::__construct($client);
    }

    /** One page. @param array<string, mixed> $params limit, cursor, and e.g. ['status' => 'approved'] for WhatsApp templates */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', $this->path, $params);
    }

    /**
     * Every item, following next_cursor.
     *
     * @param array<string, mixed> $params
     *
     * @return \Generator<int, array>
     */
    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate($this->path, $params);
    }

    /**
     * Every item as one array (fetches all pages).
     *
     * @param array<string, mixed> $params
     *
     * @return list<array>
     */
    public function all(array $params = []): array
    {
        return iterator_to_array($this->iterate($params), false);
    }
}

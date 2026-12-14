<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Orders: scope orders:read. */
final class Orders extends Resource
{
    /** @param array<string, mixed> $params contact_id, financial_status, fulfillment_status, updated_since, limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/orders', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/orders', $params);
    }

    /** `GET /orders/{id}`, including `notifications` (which order messages were sent). */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/orders/' . self::seg($id));
    }
}

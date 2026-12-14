<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** WhatsApp campaigns: scopes campaigns:read / campaigns:write. */
final class Campaigns extends Resource
{
    /** @param array<string, mixed> $params status, limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/campaigns', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/campaigns', $params);
    }

    /**
     * `POST /campaigns` (a draft): name, template_id, list_id or segment_id, start_at?, end_at?, recurring?.
     * Pass an $idempotencyKey to make the call safe to retry (no duplicate draft).
     */
    public function create(array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/campaigns', body: $body, idempotencyKey: $idempotencyKey);
    }

    /** `GET /campaigns/{id}` with stats. */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/campaigns/' . self::seg($id));
    }

    public function delete(string $id): ?array
    {
        return $this->client->request('DELETE', '/campaigns/' . self::seg($id));
    }

    /** `POST /campaigns/{id}/start`; pass an $idempotencyKey to make it safe to retry. */
    public function start(string $id, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/campaigns/' . self::seg($id) . '/start', idempotencyKey: $idempotencyKey);
    }

    public function pause(string $id): ?array
    {
        return $this->client->request('POST', '/campaigns/' . self::seg($id) . '/pause');
    }

    public function cancel(string $id): ?array
    {
        return $this->client->request('POST', '/campaigns/' . self::seg($id) . '/cancel');
    }
}

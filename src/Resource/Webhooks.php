<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Webhook endpoints: scope webhooks:manage. */
final class Webhooks extends Resource
{
    /** `GET /webhooks` (also returns the list of `events`). */
    public function list(): ?array
    {
        return $this->client->request('GET', '/webhooks');
    }

    /** `GET /webhooks/events`: every event with its label, description, group, sample `data` and fields. */
    public function events(): ?array
    {
        return $this->client->request('GET', '/webhooks/events');
    }

    /** `POST /webhooks`: url, events, description?. The `secret` is returned only here. */
    public function create(array $body): ?array
    {
        return $this->client->request('POST', '/webhooks', body: $body);
    }

    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/webhooks/' . self::seg($id));
    }

    /** `PATCH /webhooks/{id}`: url, events, description, active. */
    public function update(string $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/webhooks/' . self::seg($id), body: $body);
    }

    public function delete(string $id): ?array
    {
        return $this->client->request('DELETE', '/webhooks/' . self::seg($id));
    }

    public function rotateSecret(string $id): ?array
    {
        return $this->client->request('POST', '/webhooks/' . self::seg($id) . '/rotate-secret');
    }

    /** Queue a `ping` event to the endpoint. */
    public function test(string $id): ?array
    {
        return $this->client->request('POST', '/webhooks/' . self::seg($id) . '/test');
    }

    /** `GET /webhooks/{id}/deliveries` (status, limit, cursor), last 30 days. */
    public function listDeliveries(string $id, array $params = []): ?array
    {
        return $this->client->request('GET', '/webhooks/' . self::seg($id) . '/deliveries', $params);
    }

    public function iterateDeliveries(string $id, array $params = []): \Generator
    {
        return $this->client->paginate('/webhooks/' . self::seg($id) . '/deliveries', $params);
    }

    public function redeliver(string $id, string $deliveryId): ?array
    {
        return $this->client->request('POST', '/webhooks/' . self::seg($id) . '/deliveries/' . self::seg($deliveryId) . '/redeliver');
    }
}

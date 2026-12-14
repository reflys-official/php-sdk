<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Events from your own systems: scope events:write. */
final class Events extends Resource
{
    /**
     * `POST /events`: send an event (queued, 202; 200 with status `duplicate` when the `dedupe_key` was seen before).
     * An Idempotency-Key is always sent (a UUID unless you pass one).
     *
     * @param array<string, mixed> $event name, contact {phone|email|external_id, ...}, properties, fields,
     *                                    occurred_at, dedupe_key, create_contact, create_as
     */
    public function send(array $event, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request(
            'POST',
            '/events',
            body: $event,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid(),
        );
    }

    /** `GET /events/{id}`: what happened to an event. */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/events/' . self::seg($id));
    }
}

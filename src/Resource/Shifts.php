<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Dated staff shifts: scopes bookings:read and bookings:write. */
final class Shifts extends Resource
{
    /** `GET /team/{resource_id}/shifts`. @param array<string, mixed> $params from, to, time_zone */
    public function list(string $resourceId, array $params = []): ?array
    {
        return $this->client->request('GET', '/team/' . self::seg($resourceId) . '/shifts', $params);
    }

    /**
     * `POST /team/{resource_id}/shifts`. An Idempotency-Key is always sent (a UUID unless you pass one).
     *
     * @param array<string, mixed> $body starts_at, ends_at, note, repeat_weeks
     */
    public function create(string $resourceId, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/team/' . self::seg($resourceId) . '/shifts', body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }

    /** `PATCH /shifts/{id}`. @param array<string, mixed> $body starts_at, ends_at, note, scope (this|following) */
    public function update(string $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/shifts/' . self::seg($id), body: $body);
    }

    /** `DELETE /shifts/{id}`; scope `following` also removes the later shifts of its weekly repeat. */
    public function delete(string $id, ?string $scope = null): ?array
    {
        return $this->client->request('DELETE', '/shifts/' . self::seg($id), ['scope' => $scope]);
    }
}

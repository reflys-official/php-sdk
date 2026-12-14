<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Family members, dependants or pets under a contact: scopes contacts:read and contacts:write. */
final class Members extends Resource
{
    /** `GET /contacts/{id}/members`. */
    public function list(string $contactId): ?array
    {
        return $this->client->request('GET', '/contacts/' . self::seg($contactId) . '/members');
    }

    /**
     * `POST /contacts/{id}/members`. An Idempotency-Key is always sent (a UUID unless you pass one).
     *
     * @param array<string, mixed> $body name (required), relation, birth_date, notes, consent
     */
    public function create(string $contactId, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/contacts/' . self::seg($contactId) . '/members', body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }

    /** `GET /members/{id}`. */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/members/' . self::seg($id));
    }

    /** `PATCH /members/{id}`: send only what changes. @param array<string, mixed> $body */
    public function update(string $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/members/' . self::seg($id), body: $body);
    }

    /** `DELETE /members/{id}`: erases the member and their field values. */
    public function delete(string $id): ?array
    {
        return $this->client->request('DELETE', '/members/' . self::seg($id));
    }

    /** `PUT /members/{id}/fields`: null or '' clears a value. @param array<string, string|null> $values field id => value */
    public function setFields(string $id, array $values): ?array
    {
        return $this->client->request('PUT', '/members/' . self::seg($id) . '/fields', body: ['values' => (object) $values]);
    }
}

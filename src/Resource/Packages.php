<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Packages (sessions or credits a contact bought): scopes bookings:read and bookings:write. */
final class Packages extends Resource
{
    /** `GET /package-types`: the packages the brand sells (switched-off types are left out). */
    public function types(): ?array
    {
        return $this->client->request('GET', '/package-types');
    }

    /** `GET /contacts/{id}/packages`, newest first. @param array<string, mixed> $params status, limit, cursor */
    public function listForContact(string $contactId, array $params = []): ?array
    {
        return $this->client->request('GET', '/contacts/' . self::seg($contactId) . '/packages', $params);
    }

    public function iterateForContact(string $contactId, array $params = []): \Generator
    {
        return $this->client->paginate('/contacts/' . self::seg($contactId) . '/packages', $params);
    }

    /**
     * `POST /contacts/{id}/packages`. An Idempotency-Key is always sent (a UUID unless you pass one), so a retry
     * never gives it twice.
     *
     * @param array<string, mixed> $body package_type_id, price_paid, payment_method, member_id, notes
     */
    public function give(string $contactId, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/contacts/' . self::seg($contactId) . '/packages', body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }

    /** `GET /packages/{id}`. */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/packages/' . self::seg($id));
    }

    /**
     * `PATCH /packages/{id}`: `['adjust' => ['amount' => 3, 'reason' => '...']]` or `['status' => 'cancelled']`.
     * An Idempotency-Key is always sent, so a retried adjust is applied once.
     *
     * @param array<string, mixed> $body adjust {amount, reason}, status, reason
     */
    public function update(string $id, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('PATCH', '/packages/' . self::seg($id), body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }
}

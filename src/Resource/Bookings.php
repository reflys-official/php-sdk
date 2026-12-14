<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Reflys bookings: scopes bookings:read and bookings:write. */
final class Bookings extends Resource
{
    /** @param array<string, mixed> $params status, from, to, contact_id, service_id, resource_id, updated_since, limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/bookings', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/bookings', $params);
    }

    /** `GET /bookings/{id}`, with `notes` and `ics_url` (a signed link to the calendar file). */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/bookings/' . self::seg($id));
    }

    /**
     * `POST /bookings`: 201 when booked, 200 when the same Idempotency-Key was used before. A ConflictException with code
     * `SLOT_UNAVAILABLE` means the time was just taken: offer the next open time.
     * An Idempotency-Key is always sent (a UUID unless you pass one).
     *
     * For a service whose `location_type` is `customer_place`, send the customer's address in `customer.address`;
     * for `phone`, a number to call (`customer.phone` or the contact's phone).
     *
     * @param array<string, mixed> $body service_id, start_at (or session_id for a class), resource_id, contact_id,
     *                                   customer {name, email, phone, address}, seats, notes, time_zone, hold
     */
    public function create(array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/bookings', body: $body, idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }

    /**
     * `PATCH /bookings/{id}`: details (notes, customer incl. address, contact_id, time_zone), a move (start_at, resource_id)
     * and/or status (`confirmed` for a hold, `no_show`, `completed`).
     *
     * @param array<string, mixed> $body
     */
    public function update(string $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/bookings/' . self::seg($id), body: $body);
    }

    /** `POST /bookings/{id}/cancel` with an optional reason (an Idempotency-Key is always sent). */
    public function cancel(string $id, ?string $reason = null, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request(
            'POST',
            '/bookings/' . self::seg($id) . '/cancel',
            body: $reason === null ? null : ['reason' => $reason],
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid(),
        );
    }

    /**
     * `GET /availability`: open start times for a service.
     *
     * @param array<string, mixed> $params service_id (required), resource_id, from, to, seats, time_zone
     */
    public function availability(array $params): ?array
    {
        return $this->client->request('GET', '/availability', $params);
    }

    /** `GET /booking-services`: what can be booked, with its staff or resources. @param array<string, mixed> $params include_inactive */
    public function services(array $params = []): ?array
    {
        return $this->client->request('GET', '/booking-services', $params);
    }

    /**
     * `GET /booking-sessions`: class sessions with seats left. Book one with `create(['session_id' => ...])`.
     *
     * @param array<string, mixed> $params service_id, resource_id, from, to, time_zone, include_cancelled
     */
    public function sessions(array $params = []): ?array
    {
        return $this->client->request('GET', '/booking-sessions', $params);
    }

    /** `GET /booking-sessions/{id}`. */
    public function session(string $id): ?array
    {
        return $this->client->request('GET', '/booking-sessions/' . self::seg($id));
    }

    /** `GET /booking-sessions/{id}/waitlist`: every entry, oldest first. */
    public function waitlist(string $sessionId): ?array
    {
        return $this->client->request('GET', '/booking-sessions/' . self::seg($sessionId) . '/waitlist');
    }

    /**
     * `POST /booking-sessions/{id}/waitlist` on a full session. A ConflictException with code `SESSION_NOT_FULL`
     * means seats are left: book it instead. An Idempotency-Key is always sent.
     *
     * @param array<string, mixed> $body contact_id, customer {name, email, phone}, seats, time_zone
     */
    public function joinWaitlist(string $sessionId, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/booking-sessions/' . self::seg($sessionId) . '/waitlist', body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }

    /** `DELETE /booking-waitlist/{id}`: takes the entry off the waitlist. */
    public function removeWaitlistEntry(string $id): ?array
    {
        return $this->client->request('DELETE', '/booking-waitlist/' . self::seg($id));
    }

    /**
     * `POST /bookings/{id}/payment` for a booking with a deposit. An Idempotency-Key is always sent.
     *
     * @param array<string, mixed> $body action (mark_paid|waive|send_link), note, amount (mark_paid), send (send_link)
     */
    public function payment(string $id, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/bookings/' . self::seg($id) . '/payment', body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }

    /**
     * `POST /booking-quote`: the price, deposit and duration of a service with options and seats. Nothing is saved.
     *
     * @param array<string, mixed> $body service_id, options, seats
     */
    public function quote(array $body): ?array
    {
        return $this->client->request('POST', '/booking-quote', body: $body);
    }

    /**
     * `POST /bookings/plan`: books every visit of a series or none (a ConflictException with code `PLAN_CONFLICT`).
     * `preview => true` books nothing. An Idempotency-Key is always sent.
     *
     * @param array<string, mixed> $body service_id, start_at, count, every_n, every_unit (days|weeks), resource_id,
     *                                   contact_id, customer_name, customer_email, customer_phone, notes, seats,
     *                                   time_zone, package_id, use_package, payment, preview
     */
    public function bookPlan(array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/bookings/plan', body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid());
    }
}

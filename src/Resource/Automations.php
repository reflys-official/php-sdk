<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Automations: scope automations:trigger. */
final class Automations extends Resource
{
    /** @param array<string, mixed> $params published, limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/automations', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/automations', $params);
    }

    /**
     * `POST /automations/{id}/runs`: start an automation for a contact (queued, 202).
     * `$fields` are saved on the contact first; `$variables` are for this run only ({{run.<key>}} in its messages).
     * An Idempotency-Key is always sent (a UUID unless you pass one).
     *
     * @param list<array{field_id: string, value: mixed}>|null $fields
     * @param array<string, string|int|float|bool>|null $variables
     */
    public function run(
        string $automationId,
        string $contactId,
        ?string $idempotencyKey = null,
        ?array $fields = null,
        ?array $variables = null,
    ): ?array {
        $body = ['contact_id' => $contactId];
        if ($fields !== null) {
            $body['fields'] = $fields;
        }
        if ($variables !== null) {
            $body['variables'] = (object) $variables;
        }

        return $this->start($automationId, $body, $idempotencyKey);
    }

    /**
     * `POST /automations/{id}/runs` with the whole body: `contact_id`, or `phone` / `email` with
     * `create_if_missing`, plus optional `fields` and `variables`.
     *
     * @param array<string, mixed> $body
     */
    public function start(string $automationId, array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request(
            'POST',
            '/automations/' . self::seg($automationId) . '/runs',
            body: $body,
            idempotencyKey: $idempotencyKey ?? ReflysClient::uuid(),
        );
    }
}

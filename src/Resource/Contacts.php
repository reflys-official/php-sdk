<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Contacts: scopes contacts:read / contacts:write. */
final class Contacts extends Resource
{
    /**
     * `GET /contacts`.
     *
     * @param array<string, mixed> $params email, phone, channel, tag_id, list_id, updated_since, search, limit, cursor
     */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/contacts', $params);
    }

    /** Iterate over every matching contact, page by page. */
    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/contacts', $params);
    }

    /** `GET /contacts/{id}` with lists and custom fields. */
    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/contacts/' . self::seg($id));
    }

    /**
     * `POST /contacts`: create, or update the contact matched by phone/email (`created` tells which).
     * Pass an $idempotencyKey to make the call safe to retry (it is then also retried after a network error).
     */
    public function create(array $body, ?string $idempotencyKey = null): ?array
    {
        return $this->client->request('POST', '/contacts', body: $body, idempotencyKey: $idempotencyKey);
    }

    /** `PATCH /contacts/{id}` */
    public function update(string $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/contacts/' . self::seg($id), body: $body);
    }

    /** `DELETE /contacts/{id}`: deletes the contact and its conversation. */
    public function delete(string $id): ?array
    {
        return $this->client->request('DELETE', '/contacts/' . self::seg($id));
    }

    /** @param list<string> $tagIds Tags must already exist in the brand. */
    public function addTags(string $id, array $tagIds): ?array
    {
        return $this->client->request('POST', '/contacts/' . self::seg($id) . '/tags', body: ['tag_ids' => array_values($tagIds)]);
    }

    public function removeTag(string $id, string $tagId): ?array
    {
        return $this->client->request('DELETE', '/contacts/' . self::seg($id) . '/tags/' . self::seg($tagId));
    }

    /** @param list<string> $listIds A list's channel must match the contact's. */
    public function addLists(string $id, array $listIds): ?array
    {
        return $this->client->request('POST', '/contacts/' . self::seg($id) . '/lists', body: ['list_ids' => array_values($listIds)]);
    }

    public function removeList(string $id, string $listId): ?array
    {
        return $this->client->request('DELETE', '/contacts/' . self::seg($id) . '/lists/' . self::seg($listId));
    }

    /** `PUT /contacts/{id}/fields/{field_id}`; the value is checked against the field's type. */
    public function setField(string $id, string $fieldId, mixed $value): ?array
    {
        return $this->client->request('PUT', '/contacts/' . self::seg($id) . '/fields/' . self::seg($fieldId), body: ['value' => $value]);
    }

    public function clearField(string $id, string $fieldId): ?array
    {
        return $this->client->request('DELETE', '/contacts/' . self::seg($id) . '/fields/' . self::seg($fieldId));
    }

    /** `GET /contacts/{id}/fields/{field_id}/documents` (document checklist fields). */
    public function documents(string $id, string $fieldId): ?array
    {
        return $this->client->request('GET', '/contacts/' . self::seg($id) . '/fields/' . self::seg($fieldId) . '/documents');
    }

    /** `PUT /contacts/{id}/fields/{field_id}/documents/{key}` with `status` and/or `expires_on`. */
    public function updateDocument(string $id, string $fieldId, string $key, array $body): ?array
    {
        return $this->client->request('PUT', '/contacts/' . self::seg($id) . '/fields/' . self::seg($fieldId) . '/documents/' . self::seg($key), body: $body);
    }
}

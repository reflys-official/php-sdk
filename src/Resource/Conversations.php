<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Conversations: one contact's thread; its id is the contact id. */
final class Conversations extends Resource
{
    /** @param array<string, mixed> $params status, channel, assigned_team_member_id, updated_since, limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/conversations', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/conversations', $params);
    }

    public function get(string $id): ?array
    {
        return $this->client->request('GET', '/conversations/' . self::seg($id));
    }

    /** `PATCH /conversations/{id}` with status and/or assigned_team_member_id. */
    public function update(string $id, array $body): ?array
    {
        return $this->client->request('PATCH', '/conversations/' . self::seg($id), body: $body);
    }

    public function open(string $id): ?array
    {
        return $this->update($id, ['status' => 'open']);
    }

    public function close(string $id): ?array
    {
        return $this->update($id, ['status' => 'closed']);
    }

    /** Assign to a team member, or pass null to unassign. */
    public function assign(string $id, ?string $teamMemberId): ?array
    {
        return $this->update($id, ['assigned_team_member_id' => $teamMemberId]);
    }

    /** `GET /conversations/{id}/messages` (newest first). */
    public function listMessages(string $id, array $params = []): ?array
    {
        return $this->client->request('GET', '/conversations/' . self::seg($id) . '/messages', $params);
    }

    public function iterateMessages(string $id, array $params = []): \Generator
    {
        return $this->client->paginate('/conversations/' . self::seg($id) . '/messages', $params);
    }
}

<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Team members (to assign conversations): scope workspace:read. */
final class TeamMembers extends Resource
{
    /** @param array<string, mixed> $params limit, cursor */
    public function list(array $params = []): ?array
    {
        return $this->client->request('GET', '/team-members', $params);
    }

    public function iterate(array $params = []): \Generator
    {
        return $this->client->paginate('/team-members', $params);
    }
}

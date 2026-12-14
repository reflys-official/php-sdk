<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

/** Custom field types: scope contacts:read. */
final class FieldTypes extends Resource
{
    /** `GET /field-types`: every type a custom field can have, its settings, privacy class and input hints. */
    public function list(): ?array
    {
        return $this->client->request('GET', '/field-types');
    }
}

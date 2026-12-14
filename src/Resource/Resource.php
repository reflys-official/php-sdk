<?php

declare(strict_types=1);

namespace Reflys\Api\Resource;

use Reflys\Api\ReflysClient;

/** Base class for API resources. */
abstract class Resource
{
    public function __construct(protected readonly ReflysClient $client)
    {
    }

    /** URL-encode one path segment. */
    protected static function seg(string|int $value): string
    {
        return rawurlencode((string) $value);
    }
}

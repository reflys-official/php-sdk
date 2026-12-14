<?php

declare(strict_types=1);

namespace Reflys\Api\Exception;

/** 409: CONFLICT or CONTACT_BUSY (e.g. an Idempotency-Key still being processed). */
class ConflictException extends ReflysException
{
}

<?php

declare(strict_types=1);

namespace Reflys\Api\Exception;

/** 429: RATE_LIMITED. See $retryAfter and details['window'] ('second' or 'minute'). */
class RateLimitException extends ReflysException
{
}

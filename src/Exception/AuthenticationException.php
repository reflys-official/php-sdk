<?php

declare(strict_types=1);

namespace Reflys\Api\Exception;

/** 401: missing, revoked or expired API key (INVALID_API_KEY). */
class AuthenticationException extends ReflysException
{
}

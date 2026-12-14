<?php

declare(strict_types=1);

namespace Reflys\Api\Exception;

/** 5xx: SERVER_ERROR, CHANNEL_ERROR (502) or a gateway error. */
class ServerException extends ReflysException
{
}

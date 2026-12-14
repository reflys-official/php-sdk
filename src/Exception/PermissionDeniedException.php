<?php

declare(strict_types=1);

namespace Reflys\Api\Exception;

/** 403: SCOPE_REQUIRED, UPGRADE_REQUIRED, PLAN_LIMIT_REACHED, ACCOUNT_ON_HOLD, IP_NOT_ALLOWED... */
class PermissionDeniedException extends ReflysException
{
}

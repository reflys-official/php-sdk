<?php

declare(strict_types=1);

namespace Reflys\Api\Exception;

/** A webhook's Reflys-Signature header is missing, malformed, wrong or too old. */
class WebhookSignatureException extends \RuntimeException
{
}

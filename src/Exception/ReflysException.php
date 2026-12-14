<?php

declare(strict_types=1);

namespace Reflys\Api\Exception;

/**
 * Base class for every error the SDK throws.
 *
 * API errors have the shape {"error": {"code", "message", "details"}}; the
 * stable code is in $errorCode (PHP reserves getCode() for an integer).
 */
class ReflysException extends \RuntimeException
{
    /**
     * @param int|null              $status     HTTP status, or null when there was no response
     * @param string|null           $errorCode  Stable error code, e.g. "VALIDATION_FAILED"
     * @param array<string, mixed>  $details    Extra data, e.g. ['fields' => [...]]
     * @param int|float|null        $retryAfter Seconds to wait (from Retry-After, 429)
     * @param array<string, string> $headers    Response headers (lower-case names)
     */
    public function __construct(
        string $message,
        public readonly ?int $status = null,
        public readonly ?string $errorCode = null,
        public readonly array $details = [],
        public readonly int|float|null $retryAfter = null,
        public readonly array $headers = [],
        ?\Throwable $previous = null,
    ) {
        parent::__construct($message, $status ?? 0, $previous);
    }

    /**
     * Build the right exception for a non-2xx response.
     *
     * @param array<string, string> $headers
     */
    public static function fromResponse(int $status, mixed $body, array $headers = []): self
    {
        $error = is_array($body) && isset($body['error']) && is_array($body['error']) ? $body['error'] : [];
        $class = match (true) {
            $status === 401 => AuthenticationException::class,
            $status === 403 => PermissionDeniedException::class,
            $status === 404 => NotFoundException::class,
            $status === 409 => ConflictException::class,
            $status === 422 => ValidationException::class,
            $status === 429 => RateLimitException::class,
            $status >= 500 => ServerException::class,
            default => self::class,
        };
        $code = isset($error['code']) ? (string) $error['code'] : null;

        return new $class(
            (string) ($error['message'] ?? $code ?? "HTTP $status"),
            $status,
            $code,
            is_array($error['details'] ?? null) ? $error['details'] : [],
            self::parseRetryAfter($headers['retry-after'] ?? null),
            $headers,
        );
    }

    /** Parse a Retry-After header (seconds or HTTP date) into seconds. */
    public static function parseRetryAfter(?string $value): int|float|null
    {
        if ($value === null || trim($value) === '') {
            return null;
        }
        if (is_numeric($value)) {
            return max(0, $value + 0);
        }
        $time = strtotime($value);

        return $time === false ? null : max(0, $time - time());
    }
}

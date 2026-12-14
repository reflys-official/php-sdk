<?php

declare(strict_types=1);

namespace Reflys\Api;

use Reflys\Api\Exception\WebhookSignatureException;

/**
 * Verify incoming webhooks.
 *
 * Header: `Reflys-Signature: t=<unix seconds>,v1=<hex>` where
 * v1 = HMAC-SHA256(secret, "<t>.<raw body>").
 *
 *     $raw = file_get_contents('php://input');
 *     if (!Webhook::verifySignature($raw, $_SERVER['HTTP_REFLYS_SIGNATURE'] ?? '', $secret)) {
 *         http_response_code(400); exit;
 *     }
 */
final class Webhook
{
    public const DEFAULT_TOLERANCE_SECONDS = 300;

    /**
     * True only when a v1 signature matches and the timestamp is within the tolerance.
     *
     * @param string   $rawBody          The raw request body, exactly as received
     * @param string   $headerValue      The Reflys-Signature header
     * @param string   $secret           The endpoint's signing secret
     * @param int      $toleranceSeconds Maximum age; 0 disables the age check
     * @param int|null $now              Current unix time (for tests)
     */
    public static function verifySignature(
        string $rawBody,
        ?string $headerValue,
        string $secret,
        int $toleranceSeconds = self::DEFAULT_TOLERANCE_SECONDS,
        ?int $now = null,
    ): bool {
        $parsed = self::parseSignatureHeader((string) $headerValue);
        if ($parsed === null || $secret === '') {
            return false;
        }
        if ($toleranceSeconds > 0 && abs(($now ?? time()) - $parsed['timestamp']) > $toleranceSeconds) {
            return false;
        }
        $expected = self::computeSignature($rawBody, $secret, $parsed['timestamp']);
        foreach ($parsed['signatures'] as $signature) {
            if (hash_equals($expected, $signature)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Verify and decode the event, or throw WebhookSignatureException.
     *
     * @return array{id: string, type: string, created_at: string, workspace_id: string, data: mixed}
     */
    public static function constructEvent(string $rawBody, ?string $headerValue, string $secret, int $toleranceSeconds = self::DEFAULT_TOLERANCE_SECONDS): array
    {
        if (!self::verifySignature($rawBody, $headerValue, $secret, $toleranceSeconds)) {
            throw new WebhookSignatureException('Invalid or expired Reflys-Signature');
        }

        return json_decode($rawBody, true, 512, JSON_THROW_ON_ERROR);
    }

    /** Hex v1 signature for a payload. */
    public static function computeSignature(string $rawBody, string $secret, int $timestamp): string
    {
        return hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);
    }

    /** Build a Reflys-Signature header value (handy for testing your own endpoint). */
    public static function signPayload(string $rawBody, string $secret, ?int $timestamp = null): string
    {
        $timestamp ??= time();

        return 't=' . $timestamp . ',v1=' . self::computeSignature($rawBody, $secret, $timestamp);
    }

    /**
     * @return array{timestamp: int, signatures: list<string>}|null null when malformed
     */
    public static function parseSignatureHeader(string $headerValue): ?array
    {
        $timestamp = null;
        $signatures = [];
        foreach (explode(',', $headerValue) as $part) {
            $pair = explode('=', $part, 2);
            if (count($pair) !== 2) {
                continue;
            }
            [$key, $value] = [trim($pair[0]), trim($pair[1])];
            if ($key === 't' && ctype_digit($value)) {
                $timestamp = (int) $value;
            } elseif ($key === 'v1' && $value !== '') {
                $signatures[] = strtolower($value);
            }
        }

        return $timestamp === null || $signatures === [] ? null : ['timestamp' => $timestamp, 'signatures' => $signatures];
    }
}

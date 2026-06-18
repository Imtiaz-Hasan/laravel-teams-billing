<?php

namespace Crewkit\Billing;

/**
 * Verifies a Stripe webhook signature without the Stripe SDK. The signature header
 * looks like "t=timestamp,v1=hexsignature"; the signed payload is "timestamp.body".
 */
class StripeSignature
{
    public static function verify(string $payload, string $header, string $secret, int $tolerance = 300, ?int $now = null): bool
    {
        if ($secret === '' || $header === '') {
            return false;
        }

        $parts = self::parse($header);
        $timestamp = $parts['t'] ?? null;
        $signature = $parts['v1'] ?? null;

        if ($timestamp === null || $signature === null) {
            return false;
        }

        $expected = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        if (! hash_equals($expected, $signature)) {
            return false;
        }

        $now ??= time();

        return $tolerance <= 0 || abs($now - (int) $timestamp) <= $tolerance;
    }

    /** Build a signature header for a payload (used in tests and by senders). */
    public static function sign(string $payload, string $secret, int $timestamp): string
    {
        $signature = hash_hmac('sha256', $timestamp.'.'.$payload, $secret);

        return "t={$timestamp},v1={$signature}";
    }

    /** @return array<string, string> */
    protected static function parse(string $header): array
    {
        $parts = [];
        foreach (explode(',', $header) as $segment) {
            $pair = explode('=', trim($segment), 2);
            if (count($pair) === 2) {
                $parts[$pair[0]] = $pair[1];
            }
        }

        return $parts;
    }
}

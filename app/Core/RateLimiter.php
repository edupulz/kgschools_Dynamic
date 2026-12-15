<?php

declare(strict_types=1);

namespace App\Core;

final class RateLimiter
{
    private const SESSION_KEY = '_rate_limits';

    public static function tooManyAttempts(string $bucket, int $maxAttempts = 5, int $windowSeconds = 600): bool
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return false;
        }

        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $key = hash('sha256', $bucket . '|' . $ip);
        $now = time();

        $timestamps = (array) ($_SESSION[self::SESSION_KEY][$key] ?? []);
        $recent = array_values(array_filter(
            $timestamps,
            static fn ($ts): bool => is_int($ts) && ($now - $ts) < $windowSeconds
        ));
        $_SESSION[self::SESSION_KEY][$key] = $recent;

        return count($recent) >= $maxAttempts;
    }

    public static function hit(string $bucket): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }

        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
        $key = hash('sha256', $bucket . '|' . $ip);

        $timestamps = (array) ($_SESSION[self::SESSION_KEY][$key] ?? []);
        $timestamps[] = time();
        $_SESSION[self::SESSION_KEY][$key] = $timestamps;
    }
}

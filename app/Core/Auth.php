<?php

declare(strict_types=1);

namespace App\Core;

final class Auth
{
    private const SESSION_USER_KEY = '_auth_user';
    private const RATE_LIMIT_KEY = '_login_attempts';
    private const MAX_ATTEMPTS = 5;
    private const LOCKOUT_SECONDS = 900; // 15 minutes

    public static function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

        session_name((string) config('session.name', 'kg_schools_session'));
        session_set_cookie_params([
            'lifetime' => (int) config('session.lifetime', 7200),
            'path' => '/',
            'domain' => '',
            'secure' => (bool) config('session.secure', false) && $isHttps,
            'httponly' => (bool) config('session.httponly', true),
            'samesite' => (string) config('session.samesite', 'Lax'),
        ]);

        session_start();
    }

    public static function login(array $user): void
    {
        self::startSession();
        session_regenerate_id(true);

        $_SESSION[self::SESSION_USER_KEY] = [
            'id' => (int) $user['id'],
            'school_id' => (int) $user['school_id'],
            'school_name' => (string) ($user['school_name'] ?? 'KG SCHOOLS'),
            'role_id' => (int) $user['role_id'],
            'role_name' => (string) ($user['role_name'] ?? 'Admin'),
            'role_slug' => (string) ($user['role_slug'] ?? 'admin'),
            'permissions' => is_array($user['permissions'] ?? null) ? $user['permissions'] : [],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
            'avatar_path' => $user['avatar_path'] ?? null,
        ];

        unset($_SESSION[self::RATE_LIMIT_KEY]);
    }

    public static function refreshUser(array $user): void
    {
        self::startSession();
        if (empty($_SESSION[self::SESSION_USER_KEY])) {
            return;
        }

        $_SESSION[self::SESSION_USER_KEY]['name'] = (string) ($user['name'] ?? $_SESSION[self::SESSION_USER_KEY]['name']);
        $_SESSION[self::SESSION_USER_KEY]['email'] = (string) ($user['email'] ?? $_SESSION[self::SESSION_USER_KEY]['email']);
        if (array_key_exists('avatar_path', $user)) {
            $_SESSION[self::SESSION_USER_KEY]['avatar_path'] = $user['avatar_path'];
        }
        if (isset($user['role_id'])) {
            $_SESSION[self::SESSION_USER_KEY]['role_id'] = (int) $user['role_id'];
        }
        if (isset($user['role_name'])) {
            $_SESSION[self::SESSION_USER_KEY]['role_name'] = (string) $user['role_name'];
        }
        if (isset($user['role_slug'])) {
            $_SESSION[self::SESSION_USER_KEY]['role_slug'] = (string) $user['role_slug'];
        }
        if (isset($user['permissions']) && is_array($user['permissions'])) {
            $_SESSION[self::SESSION_USER_KEY]['permissions'] = $user['permissions'];
        }
    }

    public static function logout(): void
    {
        self::startSession();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public static function check(): bool
    {
        self::startSession();
        return !empty($_SESSION[self::SESSION_USER_KEY]['id']);
    }

    public static function user(): ?array
    {
        self::startSession();
        return $_SESSION[self::SESSION_USER_KEY] ?? null;
    }

    public static function id(): int
    {
        $user = self::user();
        return (int) ($user['id'] ?? 0);
    }

    public static function schoolId(): int
    {
        $user = self::user();
        return (int) ($user['school_id'] ?? 1);
    }

    public static function isSuperAdmin(): bool
    {
        $user = self::user();
        return $user !== null && ($user['role_slug'] ?? '') === 'super_admin';
    }

    public static function hasPermission(string $permission): bool
    {
        $user = self::user();
        if ($user === null) {
            return false;
        }

        if (($user['role_slug'] ?? '') === 'super_admin') {
            return true;
        }

        $permissions = $user['permissions'] ?? [];
        foreach ($permissions as $granted) {
            if ($granted === '*' || $granted === $permission) {
                return true;
            }
            if (is_string($granted) && str_ends_with($granted, '.*')) {
                $prefix = substr($granted, 0, -1); // keep trailing dot
                if (str_starts_with($permission, $prefix)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function requireAuth(?string $permission = null): bool
    {
        if (!self::check()) {
            redirect('/admin/login');
        }

        if ($permission !== null && !self::hasPermission($permission)) {
            http_response_code(403);
            $forbiddenView = base_path('views/admin/screens/403.php');
            if (is_file($forbiddenView)) {
                echo View::render('admin/screens/403', [
                    'pageTitle' => 'Access Denied',
                    'requiredPermission' => $permission,
                ], 'admin/layouts/main');
            } else {
                echo '403 Forbidden';
            }
            return false;
        }

        return true;
    }

    public static function guestOnly(): bool
    {
        if (self::check()) {
            redirect('/admin');
        }

        return true;
    }

    public static function isRateLimited(string $identifier): bool
    {
        self::startSession();
        $key = hash('sha256', strtolower(trim($identifier)));
        $record = $_SESSION[self::RATE_LIMIT_KEY][$key] ?? null;

        if ($record === null) {
            return false;
        }

        if (time() - (int) $record['last_attempt'] > self::LOCKOUT_SECONDS) {
            unset($_SESSION[self::RATE_LIMIT_KEY][$key]);
            return false;
        }

        return (int) $record['count'] >= self::MAX_ATTEMPTS;
    }

    public static function recordFailedAttempt(string $identifier): void
    {
        self::startSession();
        $key = hash('sha256', strtolower(trim($identifier)));
        $current = $_SESSION[self::RATE_LIMIT_KEY][$key] ?? ['count' => 0, 'last_attempt' => 0];
        $_SESSION[self::RATE_LIMIT_KEY][$key] = [
            'count' => (int) $current['count'] + 1,
            'last_attempt' => time(),
        ];
    }
}

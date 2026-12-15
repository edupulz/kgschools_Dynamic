<?php

declare(strict_types=1);

if (!function_exists('e')) {
    /**
     * Escape HTML output safely.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('config')) {
    /**
     * Retrieve a configuration value using dot notation (e.g. 'db.host').
     */
    function config(?string $key = null, mixed $default = null): mixed
    {
        static $config = null;

        if ($config === null) {
            $localPath = dirname(__DIR__, 2) . '/config/config.local.php';
            $examplePath = dirname(__DIR__, 2) . '/config/config.example.php';
            $path = is_file($localPath) ? $localPath : $examplePath;
            $config = is_file($path) ? require $path : [];
        }

        if ($key === null) {
            return $config;
        }

        $segments = explode('.', $key);
        $current = $config;
        foreach ($segments as $segment) {
            if (!is_array($current) || !array_key_exists($segment, $current)) {
                return $default;
            }
            $current = $current[$segment];
        }

        return $current;
    }
}

if (!function_exists('base_path')) {
    /**
     * Resolve an absolute path relative to the project root.
     */
    function base_path(string $path = ''): string
    {
        $root = dirname(__DIR__, 2);
        return $path === '' ? $root : $root . '/' . ltrim($path, '/');
    }
}

if (!function_exists('base_url')) {
    /**
     * Build a clean URL relative to the configured app URL or root.
     */
    function base_url(string $path = ''): string
    {
        $clean = '/' . ltrim($path, '/');
        return $path === '' ? '/' : $clean;
    }
}

if (!function_exists('asset')) {
    /**
     * Build a public asset URL.
     */
    function asset(string $path): string
    {
        return '/' . ltrim($path, '/');
    }
}

if (!function_exists('redirect')) {
    /**
     * Send an HTTP redirect response and exit.
     */
    function redirect(string $url, int $status = 302): never
    {
        header('Location: ' . $url, true, $status);
        exit;
    }
}

if (!function_exists('flash')) {
    /**
     * Get or set a session flash message.
     */
    function flash(string $key, ?string $message = null): ?string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return null;
        }

        if ($message !== null) {
            $_SESSION['_flash'][$key] = $message;
            return null;
        }

        $val = $_SESSION['_flash'][$key] ?? null;
        unset($_SESSION['_flash'][$key]);
        return $val;
    }
}

if (!function_exists('old')) {
    /**
     * Retrieve old form input flashed on validation error.
     */
    function old(string $key, string $default = ''): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return $default;
        }

        return (string) ($_SESSION['_old'][$key] ?? $default);
    }
}

if (!function_exists('purify_html')) {
    /**
     * Sanitize rich HTML content using HTML Purifier when available.
     */
    function purify_html(string $dirtyHtml): string
    {
        if ($dirtyHtml === '') {
            return '';
        }

        if (class_exists(\HTMLPurifier::class)) {
            static $purifier = null;
            if ($purifier === null) {
                $purifierConfig = \HTMLPurifier_Config::createDefault();
                $purifierConfig->set('HTML.Allowed', 'p,br,strong,em,b,i,u,ul,ol,li,a[href|title|target|rel],h2,h3,h4,blockquote,span');
                $purifierConfig->set('Attr.AllowedFrameTargets', ['_blank']);
                $purifier = new \HTMLPurifier($purifierConfig);
            }
            return $purifier->purify($dirtyHtml);
        }

        return strip_tags($dirtyHtml, '<p><br><strong><em><b><i><ul><ol><li><a><h2><h3><h4><blockquote><span>');
    }
}

if (!function_exists('log_error')) {
    /**
     * Append an application error message to storage/logs/app.log.
     */
    function log_error(string $message, array $context = []): void
    {
        $logDir = base_path('storage/logs');
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }

        $line = sprintf(
            "[%s] %s%s\n",
            date('Y-m-d H:i:s'),
            $message,
            $context !== [] ? ' ' . json_encode($context, JSON_UNESCAPED_SLASHES) : ''
        );

        @file_put_contents($logDir . '/app.log', $line, FILE_APPEND | LOCK_EX);
    }
}

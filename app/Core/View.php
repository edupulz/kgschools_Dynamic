<?php

declare(strict_types=1);

namespace App\Core;

final class View
{
    public static function render(string $template, array $data = [], ?string $layout = null): string
    {
        $content = self::renderPartial($template, $data);

        if ($layout === null) {
            return $content;
        }

        $data['content'] = $content;
        return self::renderPartial($layout, $data);
    }

    public static function renderPartial(string $template, array $data = []): string
    {
        $path = base_path('views/' . ltrim($template, '/') . '.php');
        if (!is_file($path)) {
            throw new \RuntimeException("View template not found: {$template}");
        }

        extract($data, EXTR_SKIP);

        ob_start();
        require $path;
        return (string) ob_get_clean();
    }
}

<?php

namespace App\Services\Content;

class AppCatalog
{
    public function keys(): array
    {
        return array_keys($this->raw());
    }

    public function has(string $slug): bool
    {
        return isset($this->raw()[$slug]);
    }

    public function all(): array
    {
        $apps = [];
        foreach ($this->keys() as $slug) {
            $app = $this->find($slug);
            if ($app !== null) {
                $apps[] = $app;
            }
        }

        return $apps;
    }

    public function find(string $slug): ?array
    {
        $page = $this->raw()[$slug] ?? null;
        if (! is_array($page)) {
            return null;
        }

        $page['slug'] = $slug;

        return $page;
    }

    public function assetExists(string $publicPath): bool
    {
        $relative = ltrim($publicPath, '/');

        return $relative !== '' && is_file(public_path($relative));
    }

    public static function linkify(string $text): string
    {
        $escaped = e($text);
        $linked = preg_replace_callback(
            '/(https?:\/\/[^\s<]+)/',
            static function (array $match): string {
                $url = $match[1];
                $href = html_entity_decode($url, ENT_QUOTES);

                return '<a href="'.e($href).'">'.$url.'</a>';
            },
            $escaped
        );

        return (string) preg_replace_callback(
            '/([A-Za-z0-9._%+\-]+@[A-Za-z0-9.\-]+\.[A-Za-z]{2,})/',
            static function (array $match): string {
                $email = html_entity_decode($match[1], ENT_QUOTES);

                return '<a href="mailto:'.e($email).'">'.$match[1].'</a>';
            },
            (string) $linked
        );
    }

    private function raw(): array
    {
        $path = dirname(base_path()).'/frontend/src/data/apps.json';
        if (! is_file($path)) {
            return [];
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        return is_array($decoded) ? $decoded : [];
    }
}

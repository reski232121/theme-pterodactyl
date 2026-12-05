<?php

namespace Pterodactyl\Extensions\Themes;

use Illuminate\Support\Arr;

/**
 * Read access to the panel theme manifest (theme.json).
 *
 * The manifest is the single source of truth for the theme name, brand, palette
 * and layout values. It is read once per request and merged over the defaults
 * below, so a missing or partial theme.json never breaks the panel.
 */
class ThemeManifest
{
    private const DEFAULTS = [
        'id' => 'pterotheme',
        'name' => 'PteroTheme',
        'version' => '1.0.0',
        'author' => '',
        'brand' => [
            'name' => 'PteroTheme',
            'url' => '/',
            'since' => 2026,
        ],
        'fonts' => [
            'sans' => '"IBM Plex Sans", "Roboto", system-ui, sans-serif',
            'header' => '"IBM Plex Sans", "Roboto", system-ui, sans-serif',
        ],
        'colors' => [
            'primary' => [
                '50' => '#eef2ff',
                '100' => '#e0e7ff',
                '200' => '#c7d2fe',
                '300' => '#a5b4fc',
                '400' => '#818cf8',
                '500' => '#6366f1',
                '600' => '#4f46e5',
                '700' => '#4338ca',
                '800' => '#3730a3',
                '900' => '#312e81',
            ],
            'black' => '#0f1117',
            'surface' => [
                '700' => '#171a22',
                '800' => '#1d202a',
                '900' => '#101218',
            ],
            'text' => [
                'main' => '#f4f4f5',
                'muted' => '#a1a1aa',
            ],
        ],
        'sidebar' => [
            'width' => '220px',
        ],
    ];

    private static ?array $manifest = null;

    /**
     * Return the full manifest with defaults applied.
     */
    public static function all(): array
    {
        if (is_null(self::$manifest)) {
            self::$manifest = array_replace_recursive(self::DEFAULTS, self::read());
        }

        return self::$manifest;
    }

    /**
     * Read a manifest value using dot notation, e.g. "colors.primary.600".
     *
     * @param mixed $default
     *
     * @return mixed
     */
    public static function get(string $key, $default = null)
    {
        return Arr::get(self::all(), $key, $default);
    }

    /**
     * Drop the cached manifest, e.g. after the file has been edited at runtime.
     */
    public static function flush(): void
    {
        self::$manifest = null;
    }

    /**
     * Decode theme.json from the project root, ignoring anything unreadable.
     */
    private static function read(): array
    {
        $path = base_path('theme.json');

        if (!is_file($path)) {
            return [];
        }

        $contents = file_get_contents($path);

        if ($contents === false) {
            return [];
        }

        $decoded = json_decode($contents, true);

        return is_array($decoded) ? $decoded : [];
    }
}

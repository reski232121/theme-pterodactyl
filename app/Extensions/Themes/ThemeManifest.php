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
        'id' => 'zerosix',
        'name' => 'ZeroSix',
        'version' => '1.0.0',
        'author' => '',
        'brand' => [
            'name' => 'ZeroSix',
            'url' => '/',
            'since' => 2026,
        ],
        'fonts' => [
            'sans' => '"IBM Plex Sans", "Roboto", system-ui, sans-serif',
            'header' => '"IBM Plex Sans", "Roboto", system-ui, sans-serif',
        ],
        'colors' => [
            'primary' => [
                '50' => '#ecfeff',
                '100' => '#cffafe',
                '200' => '#a5f3fc',
                '300' => '#67e8f9',
                '400' => '#22d3ee',
                '500' => '#06b6d4',
                '600' => '#0891b2',
                '700' => '#0e7490',
                '800' => '#155e75',
                '900' => '#164e63',
            ],
            'black' => '#0a0d11',
            'surface' => [
                '700' => '#101418',
                '800' => '#151a20',
                '900' => '#0a0d11',
            ],
            'text' => [
                'main' => '#e8f0f5',
                'muted' => '#94a3b8',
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

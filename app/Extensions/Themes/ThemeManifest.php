<?php

namespace Pterodactyl\Extensions\Themes;

use Illuminate\Support\Arr;

/**
 * Read access to the panel theme manifest (theme.json).
 *
 * The manifest in the project root is the single source of every theme value;
 * nothing is copied or defaulted here, so the palette can never drift from it.
 * When the file is missing or unreadable this returns an empty array and the
 * consumers fall back to their own defaults (the stylesheets in
 * resources/scripts/assets/css and config('app.name') for the brand).
 */
class ThemeManifest
{
    private static ?array $manifest = null;

    /**
     * Return the full manifest.
     */
    public static function all(): array
    {
        if (is_null(self::$manifest)) {
            self::$manifest = self::read();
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

<?php

namespace Pterodactyl\Extensions\Themes;

/**
 * Render the theme palette as CSS custom properties.
 *
 * These variables back the legacy stylesheets (resources/scripts/assets/css/sidebar.css),
 * which declare the same properties as fallback defaults. The rendered block is
 * emitted with a "html:root" selector so the manifest always wins over those defaults.
 */
final class ThemeCssVariables
{
    /**
     * Build the "--name: value;" lines for the given theme configuration.
     */
    public static function render(array $theme): string
    {
        $read = static function (string $path, string $default) use ($theme): string {
            $value = data_get($theme, $path);

            return is_scalar($value) ? (string) $value : $default;
        };

        $surface = static fn (string $shade, string $default) => $read("colors.surface.{$shade}", $default);
        $primary = static fn (string $shade, string $default) => $read("colors.primary.{$shade}", $default);
        $text = static fn (string $shade, string $default) => $read("colors.text.{$shade}", $default);

        $variables = [
            '--color-primary' => $surface('800', '#1d202a'),
            '--color-secondary' => $surface('700', '#171a22'),
            '--color-tertiary' => $surface('900', '#101218'),
            '--color-quaternary' => $text('muted', '#a1a1aa'),
            '--color-quinary' => $text('muted', '#a1a1aa'),
            '--button-color' => $surface('800', '#1d202a'),
            '--button-color-hover' => $surface('700', '#171a22'),
            '--button-color-active' => $primary('600', '#4f46e5'),
            '--button-color-disabled' => $text('muted', '#a1a1aa'),
            '--button-color-text' => $text('muted', '#a1a1aa'),
            '--text-main' => $text('main', '#f4f4f5'),
            '--text-secondary' => $text('main', '#f4f4f5'),
            '--text-tertiary' => $text('main', '#f4f4f5'),
            '--background-color' => $surface('800', '#1d202a'),
            '--invert' => '1000',
            '--sidebar-button-color' => $text('main', '#f4f4f5'),
            '--sidebar-button-color-hover' => $primary('700', '#4338ca'),
            '--card-bg' => $surface('700', '#171a22'),
            '--sidebar-size' => $read('sidebar.width', '220px'),
        ];

        $lines = [];

        foreach ($variables as $name => $value) {
            $lines[] = sprintf('    %s: %s;', $name, self::sanitize($value));
        }

        return implode(PHP_EOL, $lines);
    }

    /**
     * Strip characters that could break out of the CSS declaration block.
     */
    private static function sanitize(string $value): string
    {
        return trim(str_replace([';', '{', '}', '<', '>', "\n", "\r"], '', $value));
    }
}

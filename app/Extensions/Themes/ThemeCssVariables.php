<?php

namespace Pterodactyl\Extensions\Themes;

/**
 * Render the theme palette as CSS custom properties.
 *
 * Values come straight from the theme configuration, which is read from theme.json.
 * Nothing here repeats a colour: a variable whose value is missing is skipped, so the
 * fallback defaults declared in resources/scripts/assets/css/sidebar.css take over.
 * The rendered block is emitted with a "html:root" selector, which outranks those
 * "plain :root" fallbacks whenever theme.json does define the value. The accent,
 * border, sunken surface and state colours are new in 1.2.1 so the shell can use
 * semantic tokens instead of hardcoded colours.
 */
final class ThemeCssVariables
{
    /**
     * CSS custom property => dot path inside the theme configuration.
     */
    private const VARIABLES = [
        '--color-primary' => 'colors.surface.800',
        '--color-accent' => 'colors.primary.500',
        '--color-border' => 'colors.border',
        '--color-surface-sunken' => 'colors.surface.950',
        '--state-success' => 'colors.state.success',
        '--state-warning' => 'colors.state.warning',
        '--state-danger' => 'colors.state.danger',
        '--state-info' => 'colors.state.info',
        '--color-secondary' => 'colors.surface.700',
        '--color-tertiary' => 'colors.surface.900',
        '--color-quaternary' => 'colors.text.muted',
        '--color-quinary' => 'colors.text.muted',
        '--button-color' => 'colors.surface.800',
        '--button-color-hover' => 'colors.surface.700',
        '--button-color-active' => 'colors.primary.600',
        '--button-color-disabled' => 'colors.text.muted',
        '--button-color-text' => 'colors.text.muted',
        '--text-main' => 'colors.text.main',
        '--text-secondary' => 'colors.text.main',
        '--text-tertiary' => 'colors.text.main',
        '--background-color' => 'colors.surface.800',
        '--sidebar-button-color' => 'colors.text.main',
        '--sidebar-button-color-hover' => 'colors.primary.700',
        '--sidebar-bg' => 'colors.surface.950',
        '--card-bg' => 'colors.surface.700',
        '--sidebar-size' => 'sidebar.width',
    ];

    /**
     * Properties that are not part of the theme palette.
     */
    private const CONSTANTS = [
        '--invert' => '1000',
    ];

    /**
     * Build the "--name: value;" lines for the given theme configuration.
     */
    public static function render(array $theme): string
    {
        $lines = [];

        foreach (self::VARIABLES as $name => $path) {
            $value = self::read($theme, $path);

            if (!is_null($value)) {
                $lines[] = sprintf('    %s: %s;', $name, $value);
            }
        }

        foreach (self::CONSTANTS as $name => $value) {
            $lines[] = sprintf('    %s: %s;', $name, $value);
        }

        return implode(PHP_EOL, $lines);
    }

    /**
     * Read a scalar value from the theme configuration, sanitized for CSS.
     */
    private static function read(array $theme, string $path): ?string
    {
        $value = data_get($theme, $path);

        if (!is_scalar($value)) {
            return null;
        }

        $value = self::sanitize((string) $value);

        return $value === '' ? null : $value;
    }

    /**
     * Strip characters that could break out of the CSS declaration block.
     */
    private static function sanitize(string $value): string
    {
        return trim(str_replace([';', '{', '}', '<', '>', "\n", "\r"], '', $value));
    }
}

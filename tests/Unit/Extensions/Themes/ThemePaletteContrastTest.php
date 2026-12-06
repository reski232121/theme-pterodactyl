<?php

namespace Pterodactyl\Tests\Unit\Extensions\Themes;

use Pterodactyl\Tests\TestCase;
use Pterodactyl\Extensions\Themes\ThemeManifest;

/**
 * The panel draws text and accents on the dark surfaces from theme.json, so an
 * edit to the palette can silently make the theme unreadable. These are the pairs
 * the panel uses in practice, checked against the WCAG AA contrast for body text
 * (4.5:1); headings only need 3:1, so 4.5 keeps every pair on the safe side.
 */
class ThemePaletteContrastTest extends TestCase
{
    private const AA_NORMAL_TEXT = 4.5;

    /**
     * Foreground => background, using the keys of the palette in theme.json.
     */
    private const PAIRS = [
        'colors.text.main' => 'colors.black',
        'colors.text.main' => 'colors.surface.800',
        'colors.text.muted' => 'colors.black',
        'colors.text.muted' => 'colors.surface.800',
        'colors.primary.400' => 'colors.black',
        'colors.primary.600' => 'colors.black',
        'colors.primary.50' => 'colors.primary.800',
        'colors.primary.900' => 'colors.primary.50',
    ];

    /**
     * Every pair the panel renders must stay readable after a palette edit.
     */
    public function testPalettePairsMeetWcagAaContrast()
    {
        ThemeManifest::flush();

        foreach (self::PAIRS as $foreground => $background) {
            $ratio = $this->contrast($foreground, $background);

            $this->assertGreaterThanOrEqual(
                self::AA_NORMAL_TEXT,
                $ratio,
                sprintf(
                    '%s on %s is %.2f:1, below the %.1f:1 needed for body text.',
                    $foreground,
                    $background,
                    $ratio,
                    self::AA_NORMAL_TEXT
                )
            );
        }
    }

    /**
     * WCAG 2 contrast ratio for two manifest colours.
     */
    private function contrast(string $foreground, string $background): float
    {
        $light = $this->luminance($this->colour($foreground));
        $dark = $this->luminance($this->colour($background));

        return (max($light, $dark) + 0.05) / (min($light, $dark) + 0.05);
    }

    /**
     * Read a six digit hex colour from the manifest.
     */
    private function colour(string $key): string
    {
        $value = ThemeManifest::get($key);

        $this->assertIsString($value, "{$key} must be a string.");
        $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/i', $value, "{$key} must be a six digit hex colour.");

        return $value;
    }

    /**
     * WCAG relative luminance of a six digit hex colour.
     */
    private function luminance(string $hex): float
    {
        $channels = [];

        foreach (str_split(ltrim($hex, '#'), 2) as $channel) {
            $value = hexdec($channel) / 255;
            $channels[] = $value <= 0.03928 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }

        return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
    }
}

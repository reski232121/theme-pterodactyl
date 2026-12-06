<?php

namespace Pterodactyl\Tests\Unit\Extensions\Themes;

use Pterodactyl\Tests\TestCase;
use Pterodactyl\Extensions\Themes\ThemeManifest;

class ThemeManifestTest extends TestCase
{
    private const PRIMARY_SHADES = ['50', '100', '200', '300', '400', '500', '600', '700', '800', '900'];
    private const SURFACE_SHADES = ['700', '800', '900'];

    /**
     * The PHP side must not hold its own copy of the theme values.
     */
    public function testManifestReturnsThemeJsonVerbatim()
    {
        $path = base_path('theme.json');
        $this->assertFileExists($path, 'theme.json is the single source of the theme values.');

        $decoded = json_decode((string) file_get_contents($path), true);
        $this->assertIsArray($decoded, 'theme.json must contain a JSON object.');

        ThemeManifest::flush();

        $this->assertSame($decoded, ThemeManifest::all(), 'ThemeManifest must not add or override values from theme.json.');
    }

    /**
     * The build and the stylesheets need every shade the theme promises.
     */
    public function testManifestPaletteIsComplete()
    {
        ThemeManifest::flush();

        foreach (self::PRIMARY_SHADES as $shade) {
            $this->assertHex("colors.primary.{$shade}");
        }

        foreach (self::SURFACE_SHADES as $shade) {
            $this->assertHex("colors.surface.{$shade}");
        }

        $this->assertHex('colors.black');
        $this->assertHex('colors.text.main');
        $this->assertHex('colors.text.muted');

        // Tokens introduced for the 1.2.1 shell: the sidebar uses the sunken
        // surface and border, while status badges use the semantic state colours.
        $this->assertHex('colors.surface.950');
        foreach (['success', 'warning', 'danger', 'info'] as $state) {
            $this->assertHex("colors.state.{$state}");
        }

        $this->assertMatchesRegularExpression(
            '/^rgba\(255, 255, 255, 0\.06\)$/',
            (string) ThemeManifest::get('colors.border'),
            'colors.border must stay a translucent hairline that works on every surface.'
        );

        $this->assertNotEmpty(ThemeManifest::get('name'), 'theme.json must name the theme.');
        $this->assertNotEmpty(ThemeManifest::get('brand.name'), 'theme.json must name the brand.');
        $this->assertNotEmpty(ThemeManifest::get('fonts.header'), 'theme.json must set the header font.');
        $this->assertNotEmpty(ThemeManifest::get('sidebar.width'), 'theme.json must set the sidebar width.');
    }

    /**
     * A theme tag must pair with the panel base it was built on, so the version
     * it is compatible with is part of the manifest instead of the release text.
     */
    public function testManifestDeclaresThePanelVersionItIsBuiltOn()
    {
        $declared = ThemeManifest::get('pterodactyl');

        $this->assertIsString($declared, 'theme.json must declare the Pterodactyl version it is built on.');
        $this->assertMatchesRegularExpression(
            '/^\\d+\\.\\d+\\.\\d+$/',
            $declared,
            "theme.json must declare a Pterodactyl version such as 1.15.3, got '{$declared}'."
        );

        $this->assertSame(
            (string) config('app.version'),
            $declared,
            'theme.json must be built on the panel version it is compatible with.'
        );
    }

    private function assertHex(string $key): void
    {
        $value = ThemeManifest::get($key);

        $this->assertIsString($value, "{$key} must be a string.");
        $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/i', $value, "{$key} must be a six digit hex colour, got '{$value}'.");
    }
}

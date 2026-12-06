<?php

namespace Pterodactyl\Tests\Unit\Extensions\Themes;

use Pterodactyl\Tests\TestCase;
use Pterodactyl\Extensions\Themes\ThemeManifest;

class BrandingAndMaintenanceTest extends TestCase
{
    /**
     * Branding values live in theme.json so a rebrand never edits a view.
     */
    public function testBrandingAssetsAreDeclaredInTheManifest()
    {
        ThemeManifest::flush();

        $logo = ThemeManifest::get('brand.logo');
        $this->assertIsString($logo, 'theme.json must declare brand.logo.');
        $this->assertStringStartsWith('/', $logo, 'brand.logo must be a panel-relative path.');
        $this->assertFileExists(public_path(ltrim($logo, '/')), 'brand.logo must point at a file in public/.');

        foreach (['brand.favicon', 'brand.login_background'] as $key) {
            $value = ThemeManifest::get($key);
            $this->assertTrue(
                is_null($value) || (is_string($value) && $value !== ''),
                "{$key} must be null or a non-empty path."
            );
        }
    }

    /**
     * The admin header, the login page and the wrapper all read the manifest.
     */
    public function testViewsReadTheBrandingFromTheTheme()
    {
        $this->assertStringContainsString('theme.brand.logo', $this->contents('resources/views/layouts/admin.blade.php'));
        $this->assertStringContainsString('theme.brand.favicon', $this->contents('resources/views/layouts/admin.blade.php'));
        $this->assertStringContainsString('theme.brand.favicon', $this->contents('resources/views/templates/wrapper.blade.php'));
        $this->assertStringContainsString('ZeroSixBranding', $this->contents('resources/views/templates/wrapper.blade.php'));
        $this->assertStringContainsString('ZeroSixBranding', $this->contents('resources/scripts/components/auth/LoginFormContainer.tsx'));
        $this->assertStringContainsString('ZeroSixBranding', $this->contents('resources/scripts/components/auth/LoginContainer.tsx'));
    }

    /**
     * The 503 page is what a visitor sees during `php artisan down`.
     */
    public function testMaintenancePageUsesTheThemeIdentity()
    {
        $view = $this->contents('resources/views/errors/503.blade.php');

        $this->assertStringContainsString("include('layouts.theme')", $view);
        $this->assertStringContainsString("config('theme.brand'", $view);
        $this->assertStringContainsString('$brandName', $view);
        $this->assertStringContainsString('Maintenance', $view);
    }

    private function contents(string $path): string
    {
        $this->assertFileExists(base_path($path));

        return (string) file_get_contents(base_path($path));
    }
}

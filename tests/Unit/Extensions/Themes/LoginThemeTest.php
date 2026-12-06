<?php

namespace Pterodactyl\Tests\Unit\Extensions\Themes;

use Pterodactyl\Tests\TestCase;

class LoginThemeTest extends TestCase
{
    public function testLoginUsesADarkCardOnTheThemeTokens()
    {
        $form = $this->contents('resources/scripts/components/auth/LoginFormContainer.tsx');

        $this->assertStringNotContainsString('bg-white', $form);
        $this->assertStringContainsString('var(--color-primary', $form);
        $this->assertStringContainsString('var(--color-border', $form);
        $this->assertStringContainsString('rounded-2xl', $form);

        $login = $this->contents('resources/scripts/components/auth/LoginContainer.tsx');

        // Inputs use the dark input style instead of the light variant.
        $this->assertStringNotContainsString('<Field light', $login);
        $this->assertStringContainsString("t('client.auth.login_title')", $login);
        $this->assertStringContainsString('radial-gradient(900px 480px at 50% -20%', $login);
    }

    public function testAdminCardsAndButtonsUseTheStateTokens()
    {
        $theme = $this->contents('resources/views/layouts/admin/theme.blade.php');

        $this->assertStringContainsString('border: 1px solid var(--color-border', $theme);
        $this->assertStringContainsString('border-radius: 12px;', $theme);
        $this->assertStringContainsString('box-shadow: inset 2px 0 var(--color-accent', $theme);
        $this->assertStringContainsString('$tint($state', $theme);
        $this->assertStringContainsString('body.skin-blue .btn-success', $theme);
        $this->assertStringContainsString('body.skin-blue .btn-danger', $theme);

        // Small buttons keep AdminLTE's padding; only the radius changes.
        $this->assertStringContainsString('body.skin-blue .btn-xs', $theme);
        $this->assertStringContainsString('body.skin-blue .btn-sm', $theme);
        $this->assertStringNotContainsString('padding: 8px 14px;', $theme);

        $overview = $this->contents('resources/views/admin/index.blade.php');
        $this->assertStringNotContainsString('btn-warning', $overview);
        $this->assertStringNotContainsString('btn-success', $overview);
    }

    private function contents(string $path): string
    {
        $this->assertFileExists(base_path($path));

        return (string) file_get_contents(base_path($path));
    }
}

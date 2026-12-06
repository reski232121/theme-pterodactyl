<?php

namespace Pterodactyl\Tests\Unit\Extensions\Themes;

use Pterodactyl\Tests\TestCase;
use Pterodactyl\Extensions\Themes\ThemeManifest;
use Pterodactyl\Extensions\Themes\ThemeCssVariables;

class ThemeCssVariablesTest extends TestCase
{
    public function testSemanticTokensAreExposedToTheStylesheet()
    {
        ThemeManifest::flush();

        $css = ThemeCssVariables::render(ThemeManifest::all());

        $this->assertStringContainsString('--color-accent: ' . ThemeManifest::get('colors.primary.500') . ';', $css);
        $this->assertStringContainsString('--color-border: ' . ThemeManifest::get('colors.border') . ';', $css);
        $this->assertStringContainsString('--sidebar-bg: ' . ThemeManifest::get('colors.surface.950') . ';', $css);

        foreach (['success', 'warning', 'danger', 'info'] as $state) {
            $this->assertStringContainsString(
                sprintf('--state-%s: %s;', $state, ThemeManifest::get("colors.state.{$state}")),
                $css
            );
        }
    }
}

<?php

namespace Pterodactyl\Tests\Unit\Extensions\Themes;

use Pterodactyl\Tests\TestCase;

/**
 * The admin palette has to beat AdminLTE's skin-blue rules, which it only does
 * while every one of its selectors is scoped to the body class the admin layout
 * carries. These checks keep that scope, keep the palette on the single skin the
 * layout loads, and stop a selector from being declared twice.
 */
class AdminThemeScopeTest extends TestCase
{
    private const THEME_VIEW = 'resources/views/layouts/admin/theme.blade.php';
    private const LAYOUT_VIEW = 'resources/views/layouts/admin.blade.php';
    private const CLIENT_VIEW = 'resources/views/layouts/theme.blade.php';
    private const SKIN = 'skin-blue';

    /**
     * Every selector must start with the admin skin, or it loses to AdminLTE.
     */
    public function testEverySelectorIsScopedToTheAdminSkin()
    {
        $selectors = $this->selectors($this->styleBlock(self::THEME_VIEW));

        $this->assertNotEmpty($selectors, 'The admin palette must declare at least one rule.');

        foreach ($selectors as $selector) {
            $this->assertMatchesRegularExpression(
                '/^body\.skin-blue(?=$|[\s>+~:.\[])/',
                $selector,
                "'{$selector}' must be scoped to body.skin-blue."
            );
        }
    }

    /**
     * A selector repeated in two blocks means one of them is dead weight; the
     * palette keeps each selector in a single rule.
     */
    public function testNoSelectorIsDeclaredTwice()
    {
        $selectors = $this->selectors($this->styleBlock(self::THEME_VIEW));

        $duplicates = array_keys(array_filter(array_count_values($selectors), fn (int $count) => $count > 1));

        $this->assertSame([], $duplicates, 'These selectors are declared more than once: ' . implode(', ', $duplicates));
    }

    /**
     * The palette may only target the skin the admin layout actually loads, and
     * the layout must not carry a second skin that the palette never styles.
     */
    public function testOnlyTheLoadedAdminSkinIsUsed()
    {
        foreach ($this->selectors($this->styleBlock(self::THEME_VIEW)) as $selector) {
            preg_match_all('/\.skin-[a-z-]+/', $selector, $matches);

            foreach ($matches[0] as $skin) {
                $this->assertSame(
                    '.' . self::SKIN,
                    $skin,
                    "'{$selector}' targets an unused skin '{$skin}'."
                );
            }
        }

        $layout = $this->contents(self::LAYOUT_VIEW);

        $this->assertMatchesRegularExpression(
            '/<body\b[^>]*\bclass="[^"]*\b' . self::SKIN . '\b/',
            $layout,
            'The admin layout must carry the skin-blue body class the palette is scoped to.'
        );

        preg_match_all('/\bskin-[a-z-]+/', $layout, $matches);

        $this->assertSame(
            [self::SKIN],
            array_values(array_unique($matches[0])),
            'The admin layout must load skin-blue only.'
        );
    }

    /**
     * layouts/theme.blade.php only emits the client CSS variables on html:root,
     * so the admin palette must not repeat them or declare its own root custom
     * properties.
     */
    public function testAdminPaletteDoesNotRepeatTheClientVariables()
    {
        $admin = $this->styleBlock(self::THEME_VIEW);

        $this->assertStringNotContainsString(':root', $admin, 'The admin palette must not redeclare the client :root variables.');
        $this->assertDoesNotMatchRegularExpression('/--[a-z-]+\s*:/', $admin, 'The admin palette must not declare custom properties.');

        $client = $this->styleBlock(self::CLIENT_VIEW);

        $this->assertMatchesRegularExpression('/^\s*html:root\s*\{/', $client, 'The client theme view must only scope its variables to html:root.');
        $this->assertStringNotContainsString(self::SKIN, $client, 'The client theme view must not style the admin skin.');
    }

    /**
     * Read a view file that must exist.
     */
    private function contents(string $relativePath): string
    {
        $path = base_path($relativePath);

        $this->assertFileExists($path);

        return (string) file_get_contents($path);
    }

    /**
     * The CSS of the view's first style element, comments removed.
     */
    private function styleBlock(string $relativePath): string
    {
        $view = $this->contents($relativePath);

        $this->assertSame(1, preg_match('/<style\b[^>]*>(.*?)<\/style>/s', $view, $matches), "{$relativePath} must contain one style element.");

        $css = (string) preg_replace('#/\*.*?\*/#s', '', $matches[1]);

        // Blade interpolations carry their own braces; blank them out before parsing rules.
        return (string) preg_replace('/\{\{.*?\}\}/s', 'value', $css);
    }

    /**
     * Every individual selector of a stylesheet, in source order.
     *
     * @return string[]
     */
    private function selectors(string $css): array
    {
        preg_match_all('/([^{}]+)\{/', $css, $matches);

        $selectors = [];

        foreach ($matches[1] as $group) {
            foreach (explode(',', $group) as $selector) {
                $selector = trim(preg_replace('/\s+/', ' ', $selector));

                if ($selector !== '') {
                    $selectors[] = $selector;
                }
            }
        }

        return $selectors;
    }
}

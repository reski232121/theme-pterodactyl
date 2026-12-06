<?php

namespace Pterodactyl\Tests\Unit\Lang;

use Pterodactyl\Tests\TestCase;

class IndonesianLocaleTest extends TestCase
{
    /**
     * Files translated by the Indonesian language pack. Admin-only namespaces
     * fall back to English on purpose and are not listed here.
     */
    private const TRANSLATED = [
        'activity',
        'auth',
        'dashboard/account',
        'dashboard/index',
        'exceptions',
        'pagination',
        'passwords',
        'server/users',
        'strings',
        'validation',
    ];

    /**
     * A missing key would silently fall back to English, so every key must exist.
     */
    public function testIndonesianFilesCoverEveryEnglishKey()
    {
        foreach (self::TRANSLATED as $namespace) {
            $english = $this->load('en', $namespace);
            $indonesian = $this->load('id', $namespace);

            $this->assertSame(
                $this->flatten($english),
                $this->flatten($indonesian),
                "resources/lang/id/{$namespace}.php must translate every key from the English file."
            );
        }
    }

    /**
     * The client shell reads its labels from the "strings" namespace, so every
     * navigation entry and top-level page needs a key in both locales.
     */
    public function testClientShellHasTranslatedNavigationAndPages()
    {
        $english = $this->load('en', 'strings')['client'];
        $indonesian = $this->load('id', 'strings')['client'];

        foreach (['dashboard', 'admin', 'account_settings', 'console', 'files', 'databases', 'schedules', 'users', 'backups', 'network', 'startup', 'settings', 'activity', 'account', 'api_credentials', 'ssh_keys'] as $nav) {
            $this->assertArrayHasKey($nav, $english['nav']);
            $this->assertArrayHasKey($nav, $indonesian['nav']);
        }

        foreach (['auth', 'dashboard', 'summary', 'status', 'console', 'power', 'account', 'forms'] as $group) {
            $this->assertSame(
                $this->flatten($english[$group]),
                $this->flatten($indonesian[$group]),
                "resources/lang/id/strings.php client.{$group} must translate every client string."
            );
        }
    }

    /**
     * The account language change is a new activity event, so the log needs a label.
     */
    public function testLanguageChangeEventIsTranslated()
    {
        $this->assertArrayHasKey('language-changed', $this->load('en', 'activity')['user']['account']);
        $this->assertArrayHasKey('language-changed', $this->load('id', 'activity')['user']['account']);
    }

    /**
     * Only the locales the account form offers should be selectable.
     */
    public function testAccountLanguageRequestLimitsTheAvailableLocales()
    {
        $source = (string) file_get_contents(base_path('app/Http/Requests/Api/Client/Account/UpdateLanguageRequest.php'));

        $this->assertStringContainsString("'in:en,id'", $source);
        $this->assertDirectoryExists(base_path('resources/lang/id'));
    }

    private function load(string $locale, string $namespace): array
    {
        $path = base_path("resources/lang/{$locale}/{$namespace}.php");
        $this->assertFileExists($path);

        $values = require $path;
        $this->assertIsArray($values, "{$path} must return an array.");

        return $values;
    }

    /**
     * Compare dotted key paths so nested structures match exactly.
     */
    private function flatten(array $values, string $prefix = ''): array
    {
        $keys = [];

        foreach ($values as $key => $value) {
            $path = $prefix === '' ? (string) $key : "{$prefix}.{$key}";

            if (is_array($value)) {
                $keys = array_merge($keys, $this->flatten($value, $path));
                continue;
            }

            $keys[] = $path;
        }

        sort($keys);

        return $keys;
    }
}

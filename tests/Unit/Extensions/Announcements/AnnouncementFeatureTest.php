<?php

namespace Pterodactyl\Tests\Unit\Extensions\Announcements;

use Pterodactyl\Tests\TestCase;
use Pterodactyl\Models\Announcement;

class AnnouncementFeatureTest extends TestCase
{
    public function testModelExposesTheExpectedAttributes()
    {
        $model = new Announcement();

        foreach (['title', 'body', 'level', 'is_active', 'starts_at', 'ends_at'] as $attribute) {
            $this->assertContains($attribute, $model->getFillable());
        }

        $this->assertSame(['info', 'success', 'warning', 'danger'], Announcement::LEVELS);
        $this->assertSame('boolean', $model->getCasts()['is_active']);
    }

    public function testRouteModelBindingUsesTheNumericKey()
    {
        // The base panel model resolves routes by `uuid`, but this table only has
        // an auto-incrementing id, so the admin routes must bind on that instead.
        $this->assertSame('id', (new Announcement())->getRouteKeyName());

        $routes = $this->contents('routes/admin.php');
        $this->assertStringContainsString('/view/{announcement}', $routes);
        $this->assertStringNotContainsString('{announcement:uuid}', $routes);
    }

    public function testBannerIsDismissibleAndShownOnEveryPanelPage()
    {
        $banner = $this->contents('resources/views/partials/announcements/banner.blade.php');

        $this->assertStringContainsString('Announcement::query()->visibleFor(auth()->user())', $banner);
        $this->assertStringContainsString('zerosix:announcements:dismissed', $banner);
        $this->assertStringContainsString('data-zerosix-announcement', $banner);
        $this->assertStringContainsString("fetch('/announcements/' + id + '/dismiss'", $banner);

        $routes = $this->contents('routes/base.php');
        $this->assertStringContainsString('/announcements/{announcement}/dismiss', $routes);

        foreach (['resources/views/templates/base/core.blade.php', 'resources/views/templates/auth/core.blade.php'] as $template) {
            $this->assertStringContainsString("include('partials.announcements.banner')", $this->contents($template));
        }
    }

    public function testAdminPagesAndRoutesExist()
    {
        $this->assertFileExists(base_path('resources/views/admin/announcements/index.blade.php'));
        $this->assertFileExists(base_path('resources/views/admin/announcements/view.blade.php'));

        $routes = $this->contents('routes/admin.php');
        $this->assertStringContainsString('AnnouncementController', $routes);
        $this->assertStringContainsString("'admin.announcements'", $routes);

        $nav = $this->contents('resources/views/layouts/admin.blade.php');
        $this->assertStringContainsString("route('admin.announcements')", $nav);
    }

    public function testMigrationCreatesTheTable()
    {
        $migration = $this->contents('database/migrations/2026_12_06_000000_create_announcements_table.php');

        $this->assertStringContainsString("Schema::create('announcements'", $migration);
        $this->assertStringContainsString("'is_active'", $migration);
    }

    private function contents(string $path): string
    {
        $this->assertFileExists(base_path($path));

        return (string) file_get_contents(base_path($path));
    }
}

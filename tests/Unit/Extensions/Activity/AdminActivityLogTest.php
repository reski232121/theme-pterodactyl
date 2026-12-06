<?php

namespace Pterodactyl\Tests\Unit\Extensions\Activity;

use Pterodactyl\Tests\TestCase;

class AdminActivityLogTest extends TestCase
{
    public function testControllerOnlyReadsActivityLogs()
    {
        $controller = $this->contents('app/Http/Controllers/Admin/ActivityLogController.php');

        $this->assertStringContainsString('ActivityLog::query()', $controller);
        $this->assertStringContainsString('paginate(50)', $controller);
        $this->assertStringNotContainsString('->delete()', $controller);
        $this->assertStringNotContainsString('->update(', $controller);
    }

    public function testRouteAndNavigationAreRegistered()
    {
        $routes = $this->contents('routes/admin.php');

        $this->assertStringContainsString('ActivityLogController', $routes);
        $this->assertStringContainsString("'admin.activity'", $routes);
        $this->assertStringContainsString("route('admin.activity')", $this->contents('resources/views/layouts/admin.blade.php'));
    }

    public function testViewRendersTheTranslatedDescription()
    {
        $view = $this->contents('resources/views/admin/activity/index.blade.php');

        $this->assertStringContainsString("Lang::has('activity.'", $view);
        $this->assertStringContainsString("__('activity.'", $view);
        $this->assertStringContainsString('$log->actor->email', $view);
    }

    private function contents(string $path): string
    {
        $this->assertFileExists(base_path($path));

        return (string) file_get_contents(base_path($path));
    }
}

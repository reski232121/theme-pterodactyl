<?php

namespace Pterodactyl\Tests\Unit\Extensions\Dashboard;

use Pterodactyl\Tests\TestCase;

class DashboardSummaryTest extends TestCase
{
    public function testWidgetUsesTheExistingClientResourceEndpoint()
    {
        $widget = $this->contents('resources/scripts/components/dashboard/ServerResourceSummary.tsx');

        $this->assertStringContainsString("from '@/api/server/getServerResourceUsage'", $widget);
        $this->assertStringContainsString('MAX_SERVERS', $widget);
        $this->assertStringContainsString('POLL_INTERVAL', $widget);
        $this->assertStringContainsString('server.limits.memory', $widget);
        $this->assertStringContainsString('server.limits.disk', $widget);
    }

    public function testDashboardRendersTheWidgetAboveTheServerList()
    {
        $dashboard = $this->contents('resources/scripts/components/dashboard/DashboardContainer.tsx');

        $this->assertStringContainsString('ServerResourceSummary', $dashboard);
        $this->assertStringContainsString('<ServerResourceSummary servers={items} />', $dashboard);
    }

    private function contents(string $path): string
    {
        $this->assertFileExists(base_path($path));

        return (string) file_get_contents(base_path($path));
    }
}

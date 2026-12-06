<?php

namespace Pterodactyl\Tests\Unit\Extensions\Dashboard;

use Pterodactyl\Tests\TestCase;

class DashboardSummaryTest extends TestCase
{
    public function testSummaryReadsTheSharedResourceStore()
    {
        $widget = $this->contents('resources/scripts/components/dashboard/ServerResourceSummary.tsx');

        $this->assertStringContainsString("from '@/lib/serverResourceStore'", $widget);
        $this->assertStringContainsString('subscribeToServerResources', $widget);
        $this->assertStringNotContainsString('getServerResourceUsage(', $widget);
        $this->assertStringNotContainsString('setInterval', $widget);
        $this->assertStringContainsString('server.limits.memory', $widget);
        $this->assertStringContainsString('server.limits.disk', $widget);
    }

    public function testServerRowUsesTheSameStore()
    {
        $row = $this->contents('resources/scripts/components/dashboard/ServerRow.tsx');

        $this->assertStringContainsString('subscribeToServerResources', $row);
        $this->assertStringNotContainsString('setInterval', $row);
        $this->assertStringNotContainsString('getServerResourceUsage(', $row);
    }

    public function testStorePollsEachServerOnceAndStopsWhenUnused()
    {
        $store = $this->contents('resources/scripts/lib/serverResourceStore.ts');

        // One timer per server, only started by the first subscriber.
        $this->assertStringContainsString('if (entry.timer !== null) return;', $store);
        $this->assertStringContainsString('window.setInterval', $store);
        $this->assertStringContainsString('RESOURCE_POLL_INTERVAL', $store);

        // Subscribers share the cached snapshot and release the timer when the last one leaves.
        $this->assertStringContainsString('const isUsed =', $store);
        $this->assertStringContainsString('unique.forEach(release)', $store);
        $this->assertStringContainsString('if (entry.inFlight) return;', $store);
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

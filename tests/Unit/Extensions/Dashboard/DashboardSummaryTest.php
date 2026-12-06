<?php

namespace Pterodactyl\Tests\Unit\Extensions\Dashboard;

use Pterodactyl\Tests\TestCase;

class DashboardSummaryTest extends TestCase
{
    public function testSummaryReadsTheSharedResourceStore()
    {
        $widget = $this->contents('resources/scripts/components/dashboard/ServerResourceSummary.tsx');

        $this->assertStringContainsString("from '@/lib/serverResourceStore'", $widget);
        $this->assertStringContainsString('subscribeToActiveServerResources', $widget);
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

    public function testSummaryIsAAlignedMetricCardsWithThinMeters()
    {
        $widget = $this->contents('resources/scripts/components/dashboard/ServerResourceSummary.tsx');

        // Four equal cards on one row, each with a large value and a thin meter.
        $this->assertStringContainsString('grid grid-cols-2 gap-3 lg:grid-cols-4', $widget);
        $this->assertStringContainsString('h-1.5 w-full overflow-hidden rounded-full', $widget);
        $this->assertStringContainsString('tabular-nums', $widget);

        // The meter uses the semantic state tokens instead of raw Tailwind reds.
        $this->assertStringContainsString('bg-state-danger', $widget);
        $this->assertStringContainsString('bg-state-warning', $widget);
        $this->assertStringNotContainsString('bg-red-500', $widget);
    }

    public function testServerRowUsesStatusPillInsteadOfEdgeBar()
    {
        $row = $this->contents('resources/scripts/components/dashboard/ServerRow.tsx');

        $this->assertStringContainsString('StatusPill', $row);
        $this->assertStringContainsString('bg-state-success/10', $row);
        $this->assertStringContainsString('bg-state-warning/10', $row);
        $this->assertStringContainsString('bg-state-danger/10', $row);
        $this->assertStringContainsString('client.status.', $row);

        // The bar that used to hug the right edge is gone.
        $this->assertStringNotContainsString('status-bar', $row);
    }

    public function testRowsOnlyPollWhileVisibleOnScreen()
    {
        $row = $this->contents('resources/scripts/components/dashboard/ServerRow.tsx');

        $this->assertStringContainsString('useElementVisibility', $row);
        $this->assertStringContainsString('if (!isVisible || isSuspended || server.isNodeUnderMaintenance) return;', $row);
        $this->assertStringContainsString('ref={rowRef}', $row);

        $hook = $this->contents('resources/scripts/lib/useElementVisibility.ts');
        $this->assertStringContainsString("typeof IntersectionObserver === 'undefined'", $hook);
        $this->assertStringContainsString('observer.disconnect()', $hook);
    }

    public function testStorePollsEachServerOnceAndStopsWhenUnused()
    {
        $store = $this->contents('resources/scripts/lib/serverResourceStore.ts');

        // One timer per server, only started by the first subscriber.
        $this->assertStringContainsString('if (entry.timer !== null) return;', $store);
        $this->assertStringContainsString('window.setInterval', $store);
        $this->assertStringContainsString('RESOURCE_POLL_INTERVAL', $store);

        // Subscribers share the cached snapshot and release the timer when the last one leaves;
        // the summary follows the active set instead of keeping servers alive.
        $this->assertStringContainsString('const isUsed =', $store);
        $this->assertStringContainsString('!subscriber.dynamic', $store);
        $this->assertStringContainsString('subscribeToActiveServerResources', $store);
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

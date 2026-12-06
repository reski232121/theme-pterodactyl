<?php

namespace Pterodactyl\Tests\Unit\Extensions\Console;

use Pterodactyl\Tests\TestCase;

class ConsoleLayoutTest extends TestCase
{
    public function testStatBlockUsesStateTokensInsteadOfAnEdgeBar()
    {
        $block = $this->contents('resources/scripts/components/server/console/StatBlock.tsx');
        $style = $this->contents('resources/scripts/components/server/console/style.module.css');

        $this->assertStringContainsString('StatTone', $block);
        $this->assertStringContainsString('bg-state-warning', $block);
        $this->assertStringContainsString('bg-state-danger', $block);
        $this->assertStringNotContainsString('status_bar', $block);

        $this->assertStringNotContainsString('status_bar', $style);
        $this->assertStringContainsString('border: 1px solid var(--color-border);', $style);
        $this->assertStringContainsString('rounded-xl', $style);
    }

    public function testConsoleCopyIsTranslated()
    {
        $details = $this->contents('resources/scripts/components/server/console/ServerDetailsBlock.tsx');
        $this->assertStringContainsString("t('client.console.cpu_load')", $details);
        $this->assertStringContainsString("t('client.console.network_in')", $details);
        $this->assertStringNotContainsString("title={'CPU Load'}", $details);

        $power = $this->contents('resources/scripts/components/server/console/PowerButtons.tsx');
        $this->assertStringContainsString("t('client.power.start')", $power);
        $this->assertStringContainsString("t('client.power.kill')", $power);

        $graphs = $this->contents('resources/scripts/components/server/console/StatGraphs.tsx');
        $this->assertStringContainsString("t('client.console.network')", $graphs);
    }

    public function testUnlimitedLimitUsesTheTranslation()
    {
        $row = $this->contents('resources/scripts/components/dashboard/ServerRow.tsx');

        $this->assertStringContainsString("t('client.summary.unlimited')", $row);
        $this->assertStringNotContainsString("'Unlimited'", $row);
    }

    private function contents(string $path): string
    {
        $this->assertFileExists(base_path($path));

        return (string) file_get_contents(base_path($path));
    }
}

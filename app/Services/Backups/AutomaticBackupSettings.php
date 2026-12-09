<?php

namespace Pterodactyl\Services\Backups;

use Illuminate\Support\Arr;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;

/**
 * Reads and writes the automatic backup options. The options live in the
 * settings table so an administrator can change them from the panel without
 * editing files.
 */
class AutomaticBackupSettings
{
    public function __construct(private SettingsRepositoryInterface $settings)
    {
    }

    public function enabled(): bool
    {
        return (bool) config('backup.auto.enabled', false);
    }

    public function runAt(): string
    {
        $value = (string) config('backup.auto.run', '02:00');

        return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value) ? $value : '02:00';
    }

    public function name(): string
    {
        $name = trim((string) config('backup.auto.name', 'Automatic Backup [DATE]'));

        return $name === '' ? 'Automatic Backup [DATE]' : mb_substr($name, 0, 191);
    }

    public function days(): int
    {
        return max(0, (int) config('backup.auto.days', 7));
    }

    public function weeks(): int
    {
        return max(0, (int) config('backup.auto.weeks', 4));
    }

    public function months(): int
    {
        return max(0, (int) config('backup.auto.months', 11));
    }

    /**
     * @return int[]
     */
    public function excludedNodeIds(): array
    {
        $nodes = config('backup.auto.excluded_nodes', []);

        if (is_string($nodes)) {
            $nodes = json_decode($nodes, true) ?: [];
        }

        return array_values(array_filter(array_map('intval', Arr::wrap($nodes))));
    }

    /**
     * Persist the validated options.
     *
     * @param array{enabled: bool, run: string, days: int, weeks: int, months: int, name: string, excluded_nodes: int[]} $data
     */
    public function save(array $data): void
    {
        $this->settings->set('settings::backup:auto:enabled', $data['enabled'] ? 'true' : 'false');
        $this->settings->set('settings::backup:auto:run', $data['run']);
        $this->settings->set('settings::backup:auto:days', (string) $data['days']);
        $this->settings->set('settings::backup:auto:weeks', (string) $data['weeks']);
        $this->settings->set('settings::backup:auto:months', (string) $data['months']);
        $this->settings->set('settings::backup:auto:name', $data['name']);
        $this->settings->set('settings::backup:auto:excluded_nodes', json_encode(array_values($data['excluded_nodes'])));
    }
}

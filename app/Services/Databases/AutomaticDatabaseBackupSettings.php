<?php

namespace Pterodactyl\Services\Databases;

use Illuminate\Support\Arr;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;

/**
 * Reads and writes the automatic database backup options. Values are stored in
 * the settings table and reach config() through SettingsServiceProvider.
 */
class AutomaticDatabaseBackupSettings
{
    public function __construct(private SettingsRepositoryInterface $settings)
    {
    }

    public function enabled(): bool
    {
        return (bool) config('backup.database.auto.enabled', false);
    }

    public function runAt(): string
    {
        $value = (string) config('backup.database.auto.run', '03:00');

        return preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $value) ? $value : '03:00';
    }

    public function name(): string
    {
        $name = trim((string) config('backup.database.auto.name', 'Automatic Database Backup [DATE]'));

        return $name === '' ? 'Automatic Database Backup [DATE]' : mb_substr($name, 0, 191);
    }

    public function days(): int
    {
        return max(0, (int) config('backup.database.auto.days', 7));
    }

    public function weeks(): int
    {
        return max(0, (int) config('backup.database.auto.weeks', 4));
    }

    public function months(): int
    {
        return max(0, (int) config('backup.database.auto.months', 11));
    }

    /**
     * Database hosts that must not be dumped.
     *
     * @return int[]
     */
    public function excludedHostIds(): array
    {
        $hosts = config('backup.database.auto.excluded_hosts', []);

        if (is_string($hosts)) {
            $hosts = json_decode($hosts, true) ?: [];
        }

        return array_values(array_filter(array_map('intval', Arr::wrap($hosts))));
    }

    /**
     * @param array{enabled: bool, run: string, days: int, weeks: int, months: int, name: string, excluded_hosts: int[]} $data
     */
    public function save(array $data): void
    {
        $this->settings->set('settings::backup:database:auto:enabled', $data['enabled'] ? 'true' : 'false');
        $this->settings->set('settings::backup:database:auto:run', $data['run']);
        $this->settings->set('settings::backup:database:auto:days', (string) $data['days']);
        $this->settings->set('settings::backup:database:auto:weeks', (string) $data['weeks']);
        $this->settings->set('settings::backup:database:auto:months', (string) $data['months']);
        $this->settings->set('settings::backup:database:auto:name', $data['name']);
        $this->settings->set('settings::backup:database:auto:excluded_hosts', json_encode(array_values($data['excluded_hosts'])));
    }
}

<?php

namespace Pterodactyl\Services\Databases;

use Carbon\Carbon;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Database;
use Pterodactyl\Models\DatabaseBackup;

/**
 * Creates one SQL dump per server database each day and removes old automatic
 * dumps. Retention follows the same rule as the automatic file backup: keep
 * the day window, the first dump of each kept week and the first dump of each
 * kept month.
 */
class AutomaticDatabaseBackupService
{
    public function __construct(
        private AutomaticDatabaseBackupSettings $settings,
        private DatabaseBackupService $backupService,
    ) {
    }

    /**
     * Run the rule for every eligible database. Returns the number of dumps
     * that were written.
     */
    public function run(): int
    {
        $excluded = $this->settings->excludedHostIds();
        $started = 0;

        Server::query()
            ->whereNull('status')
            ->get()
            ->each(function (Server $server) use ($excluded, &$started) {
                $server->databases()
                    ->with('host')
                    ->when(!empty($excluded), fn ($query) => $query->whereNotIn('database_host_id', $excluded))
                    ->get()
                    ->each(function (Database $database) use ($server, &$started) {
                        try {
                            $this->backupService->create($server, $database, $this->name());
                            ++$started;
                        } catch (\Throwable $exception) {
                            $this->backupService->logFailure($database, $exception);
                        }

                        $this->rotate($database);
                    });
            });

        return $started;
    }

    /**
     * Remove old automatic dumps of one database.
     */
    public function rotate(Database $database): void
    {
        $days = $this->settings->days();
        $weeks = $this->settings->weeks();
        $months = $this->settings->months();

        // No retention limit means the dumps are kept forever.
        if ($days + $weeks + $months === 0) {
            return;
        }

        $backups = DatabaseBackup::query()
            ->where('database_id', $database->id)
            ->orderByDesc('created_at')
            ->get();

        $keptWeeks = [];
        $keptMonths = [];
        $now = Carbon::now();

        foreach ($backups as $index => $backup) {
            if ($index === 0) {
                continue;
            }

            $age = (int) $backup->created_at->diffInDays($now);

            if ($age <= $days) {
                continue;
            }

            $week = $backup->created_at->format('o-W');
            if ($age <= $days + ($weeks * 7) && !isset($keptWeeks[$week])) {
                $keptWeeks[$week] = true;

                continue;
            }

            $month = $backup->created_at->format('Y-m');
            if ($age <= $days + ($weeks * 7) + ($months * 30) && !isset($keptMonths[$month])) {
                $keptMonths[$month] = true;

                continue;
            }

            try {
                $this->backupService->delete($backup);
            } catch (\Throwable $exception) {
                $this->backupService->logFailure($database, $exception);
            }
        }
    }

    /**
     * The backup name with the current date in place of the date marker.
     */
    private function name(): string
    {
        return str_replace('[DATE]', Carbon::now()->format('Y-m-d'), $this->settings->name());
    }
}

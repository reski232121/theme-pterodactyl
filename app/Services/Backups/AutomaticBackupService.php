<?php

namespace Pterodactyl\Services\Backups;

use Carbon\Carbon;
use Pterodactyl\Models\Backup;
use Pterodactyl\Models\Server;
use Illuminate\Support\Facades\Log;
use Pterodactyl\Exceptions\Service\Backup\TooManyBackupsException;

/**
 * Creates one file backup for each server and removes old automatic backups.
 *
 * This is the panel-wide backup rule. A per-server schedule stays available on
 * the server page, so both ways of taking backups can be used together.
 */
class AutomaticBackupService
{
    public function __construct(
        private AutomaticBackupSettings $settings,
        private InitiateBackupService $initiateBackupService,
        private DeleteBackupService $deleteBackupService,
    ) {
    }

    /**
     * Run the rule for every eligible server. Returns the number of backups
     * that were started.
     */
    public function run(): int
    {
        $excluded = $this->settings->excludedNodeIds();

        $servers = Server::query()
            ->whereNull('status')
            ->when(!empty($excluded), fn ($query) => $query->whereNotIn('node_id', $excluded))
            ->get();

        $started = 0;

        foreach ($servers as $server) {
            if ($server->backup_limit < 1) {
                continue;
            }

            try {
                if ($this->createBackup($server)) {
                    ++$started;
                }
            } catch (\Throwable $exception) {
                Log::warning(sprintf('Automatic backup failed for server %s: %s', $server->uuidShort, $exception->getMessage()));
            }

            $this->rotate($server);
        }

        return $started;
    }

    /**
     * Start one automatic backup for a server. Returns false when the server
     * has no free backup slot left for an automatic backup.
     */
    public function createBackup(Server $server): bool
    {
        $this->freeSlot($server);

        $name = str_replace('[DATE]', Carbon::now()->format('Y-m-d'), $this->settings->name());

        try {
            $this->initiateBackupService
                ->setAutomatic(true)
                ->setIsLocked(false)
                ->handle($server, $name);
        } catch (TooManyBackupsException) {
            return false;
        }

        return true;
    }

    /**
     * Remove old automatic backups. The newest backup, every backup inside the
     * day window, the first backup of each kept week and the first backup of
     * each kept month are kept.
     */
    public function rotate(Server $server): void
    {
        $days = $this->settings->days();
        $weeks = $this->settings->weeks();
        $months = $this->settings->months();

        // No retention limit means automatic backups are kept forever.
        if ($days + $weeks + $months === 0) {
            return;
        }

        $backups = $server->backups()->automatic()->orderByDesc('created_at')->get();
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

            $this->delete($backup);
        }
    }

    /**
     * Delete the oldest automatic backup when the server has no free slot, so
     * the rule never removes a backup that a user created.
     */
    private function freeSlot(Server $server): void
    {
        $limit = (int) $server->backup_limit;
        $used = $server->backups()
            ->where(fn ($query) => $query->whereNull('completed_at')->orWhere('is_successful', true))
            ->count();

        if ($limit < 1 || $used < $limit) {
            return;
        }

        $oldest = $server->backups()
            ->automatic()
            ->where('is_locked', false)
            ->where('is_successful', true)
            ->orderBy('created_at')
            ->first();

        if (!$oldest) {
            return;
        }

        $this->delete($oldest);
    }

    private function delete(Backup $backup): void
    {
        try {
            $this->deleteBackupService->handle($backup);
        } catch (\Throwable $exception) {
            Log::warning(sprintf('Automatic backup cleanup failed for backup #%s: %s', $backup->id, $exception->getMessage()));
        }
    }
}

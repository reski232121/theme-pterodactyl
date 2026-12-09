<?php

namespace Pterodactyl\Console\Commands\Backups;

use Pterodactyl\Services\Backups\AutomaticBackupService;
use Pterodactyl\Services\Backups\AutomaticBackupSettings;
use Illuminate\Console\Command;

class AutomaticBackupCommand extends Command
{
    protected $signature = 'p:backups:auto';

    protected $description = 'Creates the daily automatic backup for every eligible server and removes old ones.';

    public function __construct(
        private AutomaticBackupService $service,
        private AutomaticBackupSettings $settings,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        if (!$this->settings->enabled()) {
            $this->line('Automatic backups are disabled. Nothing to do.');

            return self::SUCCESS;
        }

        $started = $this->service->run();

        $this->info(sprintf('Started %d automatic backup(s).', $started));

        return self::SUCCESS;
    }
}

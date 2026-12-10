<?php

namespace Pterodactyl\Console\Commands\Backups;

use Illuminate\Console\Command;
use Pterodactyl\Services\Databases\AutomaticDatabaseBackupService;
use Pterodactyl\Services\Databases\AutomaticDatabaseBackupSettings;

class AutomaticDatabaseBackupCommand extends Command
{
    protected $signature = 'p:dbbackups:auto';

    protected $description = 'Creates the daily automatic SQL dump for every server database and removes old ones.';

    public function __construct(
        private AutomaticDatabaseBackupService $service,
        private AutomaticDatabaseBackupSettings $settings,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        if (!$this->settings->enabled()) {
            $this->line('Automatic database backups are disabled. Nothing to do.');

            return self::SUCCESS;
        }

        $started = $this->service->run();

        $this->info(sprintf('Created %d automatic database backup(s).', $started));

        return self::SUCCESS;
    }
}

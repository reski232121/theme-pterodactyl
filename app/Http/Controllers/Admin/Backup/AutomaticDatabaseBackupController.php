<?php

namespace Pterodactyl\Http\Controllers\Admin\Backup;

use Illuminate\Http\RedirectResponse;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Services\Databases\AutomaticDatabaseBackupSettings;
use Pterodactyl\Http\Requests\Admin\Backup\AutomaticDatabaseBackupFormRequest;

class AutomaticDatabaseBackupController extends Controller
{
    public function __construct(
        private AlertsMessageBag $alert,
        private AutomaticDatabaseBackupSettings $settings,
    ) {
    }

    public function update(AutomaticDatabaseBackupFormRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->settings->save([
            'enabled' => $data['database_enabled'] === 'true',
            'run' => $data['database_run_at'],
            'days' => (int) $data['database_days'],
            'weeks' => (int) $data['database_weeks'],
            'months' => (int) $data['database_months'],
            'name' => trim(strip_tags($data['database_name'])),
            'excluded_hosts' => array_map('intval', $data['database_excluded_hosts'] ?? []),
        ]);

        $this->alert->success('Automatic database backup settings have been saved.')->flash();

        return redirect()->route('admin.backup');
    }
}

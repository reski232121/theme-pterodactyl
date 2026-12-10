<?php

namespace Pterodactyl\Http\Controllers\Admin\Backup;

use Illuminate\View\View;
use Pterodactyl\Models\Node;
use Pterodactyl\Models\DatabaseHost;
use Illuminate\Http\RedirectResponse;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Services\Backups\AutomaticBackupSettings;
use Pterodactyl\Services\Databases\AutomaticDatabaseBackupSettings;
use Pterodactyl\Http\Requests\Admin\Backup\AutomaticBackupFormRequest;

class AutomaticBackupController extends Controller
{
    public function __construct(
        private AlertsMessageBag $alert,
        private AutomaticBackupSettings $settings,
        private AutomaticDatabaseBackupSettings $databaseSettings,
    ) {
    }

    public function index(): View
    {
        return view('admin.backup.automatic', [
            'enabled' => $this->settings->enabled(),
            'runAt' => $this->settings->runAt(),
            'days' => $this->settings->days(),
            'weeks' => $this->settings->weeks(),
            'months' => $this->settings->months(),
            'name' => $this->settings->name(),
            'excludedNodes' => $this->settings->excludedNodeIds(),
            'nodes' => Node::query()->orderBy('name')->get(['id', 'name']),
            'databaseEnabled' => $this->databaseSettings->enabled(),
            'databaseRunAt' => $this->databaseSettings->runAt(),
            'databaseDays' => $this->databaseSettings->days(),
            'databaseWeeks' => $this->databaseSettings->weeks(),
            'databaseMonths' => $this->databaseSettings->months(),
            'databaseName' => $this->databaseSettings->name(),
            'excludedHosts' => $this->databaseSettings->excludedHostIds(),
            'databaseHosts' => DatabaseHost::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(AutomaticBackupFormRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $this->settings->save([
            'enabled' => $data['enabled'] === 'true',
            'run' => $data['run_at'],
            'days' => (int) $data['days'],
            'weeks' => (int) $data['weeks'],
            'months' => (int) $data['months'],
            'name' => trim(strip_tags($data['backup_name'])),
            'excluded_nodes' => array_map('intval', $data['excluded_nodes'] ?? []),
        ]);

        $this->alert->success('Automatic backup settings have been saved.')->flash();

        return redirect()->route('admin.backup');
    }
}

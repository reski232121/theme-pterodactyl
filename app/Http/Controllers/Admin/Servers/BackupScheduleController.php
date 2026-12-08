<?php

namespace Pterodactyl\Http\Controllers\Admin\Servers;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Pterodactyl\Models\Task;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Schedule;
use Illuminate\Http\RedirectResponse;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Http\Controllers\Controller;

class BackupScheduleController extends Controller
{
    public function __construct(private AlertsMessageBag $alert)
    {
    }

    public function index(Server $server): View
    {
        return view('admin.servers.view.backup-schedule', [
            'server' => $server,
            'schedules' => $server->schedules()->with('tasks')->orderByDesc('created_at')->get(),
        ]);
    }

    /**
     * Create a schedule with a single backup task. Existing panel schedules are
     * reused, so the standard scheduler and backup rotation keep working.
     */
    public function store(Request $request, Server $server): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'nullable|string|max:191',
            'frequency' => 'required|in:hourly,daily,weekly,custom',
            'cron_minute' => 'nullable|string|max:20',
            'cron_hour' => 'nullable|string|max:20',
            'cron_day_of_month' => 'nullable|string|max:20',
            'cron_month' => 'nullable|string|max:20',
            'cron_day_of_week' => 'nullable|string|max:20',
        ]);

        if ($server->backup_limit < 1) {
            $this->alert->danger('This server has a backup limit of 0, so automatic backups cannot be created.')->flash();

            return redirect()->route('admin.servers.view.backup-schedule', $server->id);
        }

        $cron = $this->cronFor($data);

        $schedule = Schedule::query()->create([
            'server_id' => $server->id,
            'name' => ($data['name'] ?? null) ?: 'Automatic backups',
            'cron_minute' => $cron['minute'],
            'cron_hour' => $cron['hour'],
            'cron_day_of_month' => $cron['day_of_month'],
            'cron_month' => $cron['month'],
            'cron_day_of_week' => $cron['day_of_week'],
            'is_active' => $request->boolean('is_active', true),
            'only_when_online' => $request->boolean('only_when_online'),
        ]);

        $schedule->tasks()->create([
            'sequence_id' => 1,
            'action' => Task::ACTION_BACKUP,
            'payload' => '',
            'time_offset' => 0,
            'continue_on_failure' => false,
        ]);

        $this->alert->success('Automatic backup schedule created successfully.')->flash();

        return redirect()->route('admin.servers.view.backup-schedule', $server->id);
    }

    public function destroy(Server $server, Schedule $schedule): RedirectResponse
    {
        if ($schedule->server_id !== $server->id) {
            abort(404);
        }

        $schedule->delete();
        $this->alert->success('Backup schedule removed successfully.')->flash();

        return redirect()->route('admin.servers.view.backup-schedule', $server->id);
    }

    /**
     * Turn the frequency preset into cron fields. The caller cannot inject a
     * cron expression for a preset, and custom fields are bounded by length.
     */
    private function cronFor(array $data): array
    {
        $custom = [
            'minute' => $data['cron_minute'] ?? '*',
            'hour' => $data['cron_hour'] ?? '*',
            'day_of_month' => $data['cron_day_of_month'] ?? '*',
            'month' => $data['cron_month'] ?? '*',
            'day_of_week' => $data['cron_day_of_week'] ?? '*',
        ];

        return match ($data['frequency']) {
            'hourly' => ['minute' => '0', 'hour' => '*', 'day_of_month' => '*', 'month' => '*', 'day_of_week' => '*'],
            'daily' => ['minute' => '0', 'hour' => '3', 'day_of_month' => '*', 'month' => '*', 'day_of_week' => '*'],
            'weekly' => ['minute' => '0', 'hour' => '3', 'day_of_month' => '*', 'month' => '*', 'day_of_week' => '0'],
            default => $custom,
        };
    }
}

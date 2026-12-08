<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Pterodactyl\Models\User;
use Pterodactyl\Models\ActivityLog;
use Illuminate\Database\Eloquent\Builder;
use Pterodactyl\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Pterodactyl\Extensions\ActivityLog\ActivityDescription;

class ActivityLogController extends Controller
{
    /**
     * Show the latest activity across every user, newest first.
     */
    public function index(Request $request): View
    {
        $filters = $this->filters($request);
        $logs = $this->query($filters)->paginate(50)->withQueryString();

        // Resolve the description on the server so the table never shows a raw
        // event key such as "auth:success" when a translation exists.
        $descriptions = $logs->getCollection()
            ->mapWithKeys(fn (ActivityLog $log) => [$log->id => ActivityDescription::forLog($log)]);

        return view('admin.activity.index', [
            'logs' => $logs,
            'filters' => $filters,
            'descriptions' => $descriptions,
        ]);
    }

    /**
     * Stream the filtered activity log as a CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $this->filters($request);

        return response()->streamDownload(function () use ($filters) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Timestamp', 'Actor', 'Event', 'Description', 'IP']);

            $this->query($filters)->chunk(500, function ($logs) use ($handle) {
                foreach ($logs as $log) {
                    /** @var ActivityLog $log */
                    $actor = $log->actor;
                    $actorName = $actor instanceof User
                        ? $actor->email
                        : ($log->apiKey ? 'API key #' . $log->api_key_id : 'System');

                    fputcsv($handle, [
                        optional($log->timestamp)->toIso8601String(),
                        $actorName,
                        $log->event,
                        ActivityDescription::forLog($log),
                        $log->ip,
                    ]);
                }
            });

            fclose($handle);
        }, 'activity-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }

    /**
     * @return array{event?: string|null, actor?: string|null, from?: string|null, to?: string|null}
     */
    private function filters(Request $request): array
    {
        return $request->validate([
            'event' => ['nullable', 'string', 'max:120'],
            'actor' => ['nullable', 'string', 'max:120'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);
    }

    /**
     * Build the filtered and ordered query shared by the page and the export.
     */
    private function query(array $filters): Builder
    {
        $query = ActivityLog::query()
            ->with(['actor', 'apiKey'])
            ->orderByDesc('timestamp')
            ->orderByDesc('id');

        if (!empty($filters['event'])) {
            $query->where('event', 'like', $filters['event'] . '%');
        }

        if (!empty($filters['actor'])) {
            $actors = User::query()
                ->where('email', 'like', '%' . $filters['actor'] . '%')
                ->orWhere('username', 'like', '%' . $filters['actor'] . '%')
                ->pluck('id');

            $query->where('actor_type', (new User())->getMorphClass())->whereIn('actor_id', $actors);
        }

        if (!empty($filters['from'])) {
            $query->whereDate('timestamp', '>=', $filters['from']);
        }

        if (!empty($filters['to'])) {
            $query->whereDate('timestamp', '<=', $filters['to']);
        }

        return $query;
    }
}

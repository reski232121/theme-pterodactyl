<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Pterodactyl\Models\User;
use Pterodactyl\Models\ActivityLog;
use Pterodactyl\Http\Controllers\Controller;

class ActivityLogController extends Controller
{
    /**
     * Show the latest activity across every user, newest first.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'event' => ['nullable', 'string', 'max:120'],
            'actor' => ['nullable', 'string', 'max:120'],
        ]);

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

        return view('admin.activity.index', [
            'logs' => $query->paginate(50)->withQueryString(),
            'filters' => $filters,
        ]);
    }
}

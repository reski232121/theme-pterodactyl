<?php

namespace Pterodactyl\Http\Controllers\Admin;

use Illuminate\View\View;
use Illuminate\Http\Request;
use Pterodactyl\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Http\Controllers\Controller;

class AnnouncementController extends Controller
{
    /**
     * AnnouncementController constructor.
     */
    public function __construct(private AlertsMessageBag $alert)
    {
    }

    /**
     * List every announcement with the form to create a new one.
     */
    public function index(): View
    {
        return view('admin.announcements.index', [
            'announcements' => Announcement::query()->orderByDesc('created_at')->orderByDesc('id')->paginate(20),
        ]);
    }

    /**
     * Edit a single announcement.
     */
    public function view(Announcement $announcement): View
    {
        return view('admin.announcements.view', ['announcement' => $announcement]);
    }

    /**
     * Store a new announcement.
     */
    public function store(Request $request): RedirectResponse
    {
        $announcement = Announcement::query()->create($this->normalize($request));
        $this->alert->success('Announcement was created successfully.')->flash();

        return redirect()->route('admin.announcements.view', $announcement->id);
    }

    /**
     * Update an existing announcement.
     */
    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $announcement->update($this->normalize($request));
        $this->alert->success('Announcement was updated successfully.')->flash();

        return redirect()->route('admin.announcements.view', $announcement->id);
    }

    /**
     * Delete an announcement.
     */
    public function delete(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();
        $this->alert->success('Announcement was deleted successfully.')->flash();

        return redirect()->route('admin.announcements');
    }

    /**
     * Validate the request and build the values stored on the model.
     */
    private function normalize(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:2000'],
            'level' => ['required', 'string', 'in:' . implode(',', Announcement::LEVELS)],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}

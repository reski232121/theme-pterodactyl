<?php

namespace Pterodactyl\Http\Controllers\Admin\Settings;

use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Prologue\Alerts\AlertsMessageBag;
use Pterodactyl\Models\DiscordEmbedMessage;
use Pterodactyl\Http\Controllers\Controller;
use Pterodactyl\Contracts\Repository\SettingsRepositoryInterface;
use Pterodactyl\Http\Requests\Admin\Settings\DiscordSettingsFormRequest;

class DiscordController extends Controller
{
    private const SETTINGS = [
        'webhook:discord_url',
        'webhook:discord_username',
        'webhook:discord_author',
        'webhook:discord_color',
        'webhook:notify_admin',
        'webhook:activity_title',
        'webhook:admin_title',
    ];

    public function __construct(
        private AlertsMessageBag $alert,
        private SettingsRepositoryInterface $settings,
    ) {
    }

    public function index(): View
    {
        return view('admin.settings.discord', [
            'messages' => DiscordEmbedMessage::query()->orderBy('event')->get(),
        ]);
    }

    public function update(DiscordSettingsFormRequest $request): RedirectResponse
    {
        foreach ($request->normalize(self::SETTINGS) as $key => $value) {
            $setting = 'settings::' . $key;

            if ($value === null || $value === '') {
                if ($key !== 'webhook:notify_admin') {
                    $this->settings->forget($setting);
                }

                continue;
            }

            $this->settings->set($setting, (string) $value);
        }

        $this->syncMessages($request->validated()['messages'] ?? []);

        $this->alert->success('Discord settings have been updated successfully.')->flash();

        return redirect()->route('admin.settings.discord');
    }

    /**
     * Replace the per-event text with the rows of the form. A row without an
     * event name is skipped.
     *
     * @param array<int, array{event?: string|null, title?: string|null, description?: string|null}> $rows
     */
    private function syncMessages(array $rows): void
    {
        $messages = collect($rows)
            ->filter(fn (array $row) => !empty($row['event']))
            ->map(fn (array $row) => [
                'event' => trim((string) $row['event']),
                'title' => !empty($row['title']) ? trim(strip_tags((string) $row['title'])) : null,
                'description' => !empty($row['description']) ? trim(strip_tags((string) $row['description'])) : null,
            ])
            ->unique('event')
            ->values();

        DB::transaction(function () use ($messages) {
            DiscordEmbedMessage::query()->whereNotIn('event', $messages->pluck('event')->all())->delete();

            foreach ($messages as $message) {
                DiscordEmbedMessage::query()->updateOrCreate(['event' => $message['event']], $message);
            }
        });
    }
}

<?php

namespace Pterodactyl\Listeners;

use Pterodactyl\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Pterodactyl\Events\ActivityLogged;
use Pterodactyl\Extensions\ActivityLog\ActivityDescription;

class DiscordWebhookListener
{
    private const SENSITIVE = '/password|token|api-key|secret|email-changed|reset-password/i';

    /**
     * Server activity is mirrored to Discord when a webhook URL is configured.
     * Sensitive events are skipped so credentials never leave the panel.
     */
    public function handle(ActivityLogged $event): void
    {
        $url = config('webhook.discord_url');

        if (empty($url) || !$event->isServerEvent() || $event->isSystem()) {
            return;
        }

        if (preg_match(self::SENSITIVE, $event->model->event)) {
            return;
        }

        $actor = $event->actor();
        $actorName = $actor instanceof User ? $actor->email : 'System';
        $description = ActivityDescription::forLog($event->model);

        try {
            Http::timeout(5)->post($url, [
                'embeds' => [[
                    'title' => 'ZeroSix activity',
                    'description' => $description,
                    'color' => 0x06B6D4,
                    'timestamp' => now()->toIso8601String(),
                    'fields' => [
                        ['name' => 'Event', 'value' => '`' . $event->model->event . '`', 'inline' => true],
                        ['name' => 'Actor', 'value' => $actorName, 'inline' => true],
                    ],
                ]],
            ]);
        } catch (\Throwable $exception) {
            // A failing webhook must never interrupt the panel action that
            // produced the activity entry.
            Log::warning('Discord webhook delivery failed: ' . $exception->getMessage());
        }
    }
}

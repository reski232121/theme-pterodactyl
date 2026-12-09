<?php

namespace Pterodactyl\Listeners;

use Pterodactyl\Events\ActivityLogged;
use Pterodactyl\Services\Discord\DiscordWebhookService;

class DiscordWebhookListener
{
    public function __construct(private DiscordWebhookService $service)
    {
    }

    /**
     * Server activity is mirrored to Discord when a webhook URL is set. A
     * server can use its own webhook, and sensitive events are skipped.
     */
    public function handle(ActivityLogged $event): void
    {
        if (!$event->isServerEvent() || $event->isSystem()) {
            return;
        }

        $this->service->postActivity($event->model);
    }
}

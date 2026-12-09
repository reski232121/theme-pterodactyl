<?php

namespace Pterodactyl\Http\Middleware;

use Illuminate\Http\Request;
use Pterodactyl\Services\Discord\DiscordWebhookService;

/**
 * Reports a successful administrator write action to Discord. The panel
 * settings page controls the webhook and can turn the report off.
 */
class NotifyDiscordOfAdminAction
{
    public function __construct(private DiscordWebhookService $service)
    {
    }

    public function handle(Request $request, \Closure $next): mixed
    {
        $response = $next($request);

        $status = method_exists($response, 'getStatusCode') ? $response->getStatusCode() : 200;

        try {
            $this->service->postAdminAction($request, $status);
        } catch (\Throwable) {
            // A webhook problem must never break the admin action.
        }

        return $response;
    }
}

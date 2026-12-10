<?php

namespace Pterodactyl\Services\Discord;

use Illuminate\Http\Request;
use Pterodactyl\Models\User;
use Pterodactyl\Models\Server;
use Illuminate\Support\Facades\Log;
use Pterodactyl\Models\ActivityLog;
use Illuminate\Support\Facades\Http;
use Pterodactyl\Rules\ValidDiscordWebhookUrl;
use Pterodactyl\Extensions\ActivityLog\ActivityDescription;

/**
 * Sends activity entries and administrator actions to Discord.
 *
 * Only Discord webhook addresses are accepted. Sensitive values are removed
 * before they leave the panel. A failed delivery never interrupts the action
 * that produced it.
 */
class DiscordWebhookService
{
    public function __construct(private DiscordEmbedText $text)
    {
    }

    private const SENSITIVE_EVENT = '/password|token|api-key|secret|email-changed|reset-password|webhook/i';

    private const SENSITIVE_FIELD = '/password|passwd|token|secret|api[-_]?key|authorization|cookie|_token|webhook/i';

    /**
     * Return the webhook for a server: the server's own URL when it is valid,
     * otherwise the panel-wide URL.
     */
    public function urlForServer(?Server $server): ?string
    {
        if ($server && ValidDiscordWebhookUrl::isValid($server->webhook_url)) {
            return $server->webhook_url;
        }

        $global = (string) config('webhook.discord_url');

        return ValidDiscordWebhookUrl::isValid($global) ? $global : null;
    }

    public function notifyAdminActions(): bool
    {
        return (bool) config('webhook.notify_admin', true) && ValidDiscordWebhookUrl::isValid((string) config('webhook.discord_url'));
    }

    /**
     * Mirror a server activity entry to Discord.
     */
    public function postActivity(ActivityLog $log): void
    {
        if (preg_match(self::SENSITIVE_EVENT, $log->event)) {
            return;
        }

        $server = $this->serverFor($log);
        $url = $this->urlForServer($server);

        if (!$url) {
            return;
        }

        $actor = $log->actor instanceof User ? $log->actor->email : 'System';
        $text = $this->text->forEvent(
            $log->event,
            ['server' => $server?->name ?? '-', 'actor' => $actor],
            ActivityDescription::forLog($log)
        );

        $fields = [
            $this->field('Event', $log->event),
            $this->field('Actor', $actor),
        ];

        if ($server) {
            $fields[] = $this->field('Server', $server->name);
        }

        $this->send($url, $text['title'], $text['description'], $fields);
    }

    /**
     * Send an administrator action to the panel webhook. Only successful
     * write requests are sent, and only the field names and short values.
     */
    public function postAdminAction(Request $request, int $status): void
    {
        if (!$this->notifyAdminActions() || $request->isMethodSafe() || $status >= 400) {
            return;
        }

        $route = $request->route();
        $name = $route ? ($route->getName() ?: $route->uri()) : $request->path();
        $user = $request->user();
        $actor = $user instanceof User ? $user->email : 'Unknown';

        $fields = [
            $this->field('Method', $request->method()),
            $this->field('Actor', $actor),
            $this->field('URL', $request->fullUrl()),
        ];

        foreach ($this->safeInput($request) as $key => $value) {
            if (count($fields) >= 25) {
                break;
            }

            $fields[] = $this->field($key, $value);
        }

        $text = $this->text->forAdminAction((string) $name, ['actor' => $actor]);

        $this->send((string) config('webhook.discord_url'), $text['title'], $text['description'], $fields);
    }

    /**
     * @return array<string, string>
     */
    private function safeInput(Request $request): array
    {
        $input = [];

        foreach ($request->except(['_token', '_method', 'files', 'file']) as $key => $value) {
            if (!is_string($key) || preg_match(self::SENSITIVE_FIELD, $key)) {
                continue;
            }

            if (is_array($value)) {
                $value = implode(', ', array_map(
                    fn ($item) => is_scalar($item) ? (string) $item : '[...]',
                    array_slice($value, 0, 10)
                ));
            } elseif (!is_scalar($value) && !is_null($value)) {
                continue;
            }

            $value = trim(strip_tags((string) $value));
            if ($value === '') {
                continue;
            }

            $input[$key] = mb_substr($value, 0, 200);
        }

        return $input;
    }

    private function serverFor(ActivityLog $log): ?Server
    {
        $subject = $log->subjects->firstWhere('subject_type', (new Server())->getMorphClass());

        return $subject?->subject instanceof Server ? $subject->subject : null;
    }

    /**
     * @return array{name: string, value: string, inline: bool}
     */
    private function field(string $name, string $value): array
    {
        $value = trim($value);

        return [
            'name' => mb_substr($name, 0, 256) ?: 'Value',
            'value' => mb_substr($value === '' ? '-' : $value, 0, 1024),
            'inline' => true,
        ];
    }

    /**
     * @param array<int, array{name: string, value: string, inline: bool}> $fields
     */
    private function send(string $url, string $title, string $description, array $fields): void
    {
        if (!ValidDiscordWebhookUrl::isValid($url)) {
            return;
        }

        $payload = [
            'username' => mb_substr((string) config('webhook.discord_username', 'ZeroSix'), 0, 80),
            'embeds' => [[
                'title' => mb_substr($title, 0, 256),
                'description' => mb_substr($description, 0, 4096),
                'color' => $this->color(),
                'timestamp' => now()->toIso8601String(),
                'author' => [
                    'name' => mb_substr((string) config('webhook.discord_author', 'ZeroSix Panel'), 0, 256),
                ],
                'fields' => array_slice($fields, 0, 25),
            ]],
        ];

        try {
            Http::timeout(4)->connectTimeout(2)->asJson()->post($url . '?wait=false', $payload);
        } catch (\Throwable $exception) {
            Log::warning('Discord webhook delivery failed: ' . $exception->getMessage());
        }
    }

    private function color(): int
    {
        $color = ltrim((string) config('webhook.discord_color', '06B6D4'), '#');

        return preg_match('/^[0-9a-fA-F]{6}$/', $color) ? (int) hexdec($color) : 0x06B6D4;
    }
}

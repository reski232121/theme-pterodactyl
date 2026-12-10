<?php

namespace Pterodactyl\Services\Discord;

use Pterodactyl\Models\DiscordEmbedMessage;

/**
 * Builds the title and description of a Discord embed.
 *
 * An administrator can set a title and a description for one activity event.
 * When no text is set, the configured template is used. A template can contain
 * these placeholders: :event, :server, :actor and :description.
 */
class DiscordEmbedText
{
    /**
     * @param array<string, string> $values
     *
     * @return array{title: string, description: string}
     */
    public function forEvent(string $event, array $values, string $defaultDescription): array
    {
        $message = DiscordEmbedMessage::query()->where('event', $event)->first();

        $values = array_merge($values, ['event' => $event, 'description' => $defaultDescription]);

        $title = $message?->title ?: (string) config('webhook.activity_title', ':event');
        $description = $message?->description ?: $defaultDescription;

        return [
            'title' => $this->render($title, $values, 256) ?: 'ZeroSix activity',
            'description' => $this->render($description, $values, 4096),
        ];
    }

    /**
     * @param array<string, string> $values
     */
    public function forAdminAction(string $action, array $values): array
    {
        $values = array_merge($values, ['action' => $action]);

        return [
            'title' => $this->render((string) config('webhook.admin_title', ':action'), $values, 256) ?: 'ZeroSix admin action',
            'description' => $this->render((string) $action, $values, 4096),
        ];
    }

    /**
     * @param array<string, string> $values
     */
    private function render(string $template, array $values, int $limit): string
    {
        $replace = [];
        foreach ($values as $key => $value) {
            $replace[':' . $key] = (string) $value;
        }

        $text = strtr($template, $replace);
        $text = trim(strip_tags($text));

        return mb_substr($text, 0, $limit);
    }
}

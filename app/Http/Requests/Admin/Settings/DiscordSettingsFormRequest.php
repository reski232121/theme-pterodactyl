<?php

namespace Pterodactyl\Http\Requests\Admin\Settings;

use Pterodactyl\Rules\ValidDiscordWebhookUrl;
use Pterodactyl\Http\Requests\Admin\AdminFormRequest;

class DiscordSettingsFormRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'webhook:discord_url' => ['nullable', 'string', 'max:500', new ValidDiscordWebhookUrl()],
            'webhook:discord_username' => 'nullable|string|max:80',
            'webhook:discord_author' => 'nullable|string|max:256',
            'webhook:discord_color' => ['nullable', 'string', 'regex:/^#?[0-9a-fA-F]{6}$/'],
            'webhook:notify_admin' => 'required|in:true,false',
            'webhook:activity_title' => 'nullable|string|max:256',
            'webhook:admin_title' => 'nullable|string|max:256',
            'messages' => 'array|max:100',
            'messages.*.event' => ['nullable', 'string', 'max:191', 'regex:/^[a-zA-Z0-9:._-]+$/'],
            'messages.*.title' => 'nullable|string|max:256',
            'messages.*.description' => 'nullable|string|max:4000',
        ];
    }

    public function attributes(): array
    {
        return [
            'webhook:discord_url' => 'Discord webhook URL',
            'webhook:discord_username' => 'Discord username',
            'webhook:discord_author' => 'Discord embed author',
            'webhook:discord_color' => 'Discord embed color',
            'webhook:notify_admin' => 'Report admin actions',
            'webhook:activity_title' => 'Activity embed title',
            'webhook:admin_title' => 'Admin embed title',
            'messages.*.event' => 'event name',
            'messages.*.title' => 'embed title',
            'messages.*.description' => 'embed description',
        ];
    }
}

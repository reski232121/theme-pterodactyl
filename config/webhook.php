<?php

/*
|--------------------------------------------------------------------------
| Discord Notifications
|--------------------------------------------------------------------------
|
| The webhook is stored by the Advanced settings page. When a webhook URL is
| set, server activity and (optionally) administrator actions are posted to the
| channel as Discord embeds. Only Discord addresses are accepted, and events
| that contain passwords, tokens or secrets are never sent.
|
*/

return [
    'discord_url' => env('ZEROSIX_DISCORD_WEBHOOK'),
    'discord_username' => env('ZEROSIX_DISCORD_USERNAME', 'ZeroSix'),
    'discord_author' => env('ZEROSIX_DISCORD_AUTHOR', 'ZeroSix Panel'),
    'discord_color' => env('ZEROSIX_DISCORD_COLOR', '06B6D4'),
    'notify_admin' => env('ZEROSIX_DISCORD_NOTIFY_ADMIN', true),
];

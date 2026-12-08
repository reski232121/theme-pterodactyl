<?php

/*
|--------------------------------------------------------------------------
| Webhooks
|--------------------------------------------------------------------------
|
| The Discord webhook URL is stored by the Advanced settings page. When it is
| set, server activity events are posted to the channel as Discord embeds.
|
*/

return [
    'discord_url' => env('ZEROSIX_DISCORD_WEBHOOK'),
];

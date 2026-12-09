<?php

/*
|--------------------------------------------------------------------------
| Automatic backup defaults
|--------------------------------------------------------------------------
|
| These values are the defaults for the automatic backup page. A saved value
| in the database (settings::backup:auto:*) replaces the value here.
|
| "retention" keeps the newest backup of each period. All three retention
| counters at 0 keeps every automatic backup. The newest automatic backup of a
| server is always kept, even when it is older than the retention window.
|
*/

return [
    'auto' => [
        'enabled' => false,
        'run' => '02:00',
        'days' => 7,
        'weeks' => 4,
        'months' => 11,
        'name' => 'Automatic Backup [DATE]',
        'excluded_nodes' => [],
    ],
];

<?php

/*
|--------------------------------------------------------------------------
| Admin Roles
|--------------------------------------------------------------------------
|
| A root administrator with no role (the default) keeps full access. Assign a
| role on the user page to limit which admin sections that account may open.
| The key is matched against the second segment of the admin route name, e.g.
| "admin.servers.view" grants the "servers" section. "overview" is the admin
| dashboard. "full" is a wildcard role.
|
*/

return [
    'roles' => [
        'full' => [
            'label' => 'Full access',
            'permissions' => ['*'],
        ],
        'moderator' => [
            'label' => 'Moderator',
            'permissions' => ['overview', 'servers', 'users', 'nodes', 'locations', 'databases', 'nests', 'mounts', 'announcements', 'activity'],
        ],
        'support' => [
            'label' => 'Support',
            'permissions' => ['overview', 'servers', 'users', 'announcements', 'activity'],
        ],
        'readonly' => [
            'label' => 'Read only',
            'permissions' => ['overview', 'servers', 'users', 'activity'],
        ],
    ],
];

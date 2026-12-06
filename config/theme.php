<?php

use Pterodactyl\Extensions\Themes\ThemeManifest;

/*
|--------------------------------------------------------------------------
| Theme
|--------------------------------------------------------------------------
|
| Every value below is read from theme.json in the project root, the single
| place where the panel is rebranded. No default is repeated here, so a change
| to the manifest can never be shadowed by a stale copy in PHP.
|
| ThemeManifest::flush() (or "php artisan config:clear" when the configuration
| is cached) picks up edits.
|
*/

return [
    'id' => ThemeManifest::get('id'),
    'name' => ThemeManifest::get('name'),
    'version' => ThemeManifest::get('version'),
    'pterodactyl' => ThemeManifest::get('pterodactyl'),
    'author' => ThemeManifest::get('author'),
    'brand' => ThemeManifest::get('brand', []),
    'colors' => ThemeManifest::get('colors', []),
    'fonts' => ThemeManifest::get('fonts', []),
    'sidebar' => ThemeManifest::get('sidebar', []),
];

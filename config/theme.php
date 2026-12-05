<?php

use Pterodactyl\Extensions\Themes\ThemeManifest;

return [
    /*
    |--------------------------------------------------------------------------
    | Theme Identity
    |--------------------------------------------------------------------------
    |
    | Every value below comes from theme.json in the project root, which is the
    | single place to rebrand the panel. Change the file, then run
    | "php artisan config:clear" if the configuration has been cached.
    |
    */

    'id' => ThemeManifest::get('id', 'pterotheme'),
    'name' => ThemeManifest::get('name', 'PteroTheme'),
    'version' => ThemeManifest::get('version', '1.0.0'),
    'author' => ThemeManifest::get('author', ''),

    'brand' => ThemeManifest::get('brand', []),

    /*
    |--------------------------------------------------------------------------
    | Palette & Typography
    |--------------------------------------------------------------------------
    |
    | Rendered into CSS custom properties by Pterodactyl\Extensions\Themes\ThemeCssVariables.
    |
    */

    'colors' => ThemeManifest::get('colors', []),
    'fonts' => ThemeManifest::get('fonts', []),

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    */

    'sidebar' => ThemeManifest::get('sidebar', []),
];

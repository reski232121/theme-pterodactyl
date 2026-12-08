<?php

/*
|--------------------------------------------------------------------------
| Subdomains
|--------------------------------------------------------------------------
|
| Values below are the fallback for the admin Subdomains settings page, which
| stores its own values in the database. When a Cloudflare API token and zone
| are configured the subdomain service creates a CNAME record for a server.
| Without them the subdomain is only recorded and must be pointed manually.
|
*/

return [
    'domain' => env('ZEROSIX_SUBDOMAIN_DOMAIN'),
    'target' => env('ZEROSIX_SUBDOMAIN_TARGET'),
    'cloudflare_token' => env('ZEROSIX_CLOUDFLARE_TOKEN'),
    'cloudflare_zone' => env('ZEROSIX_CLOUDFLARE_ZONE'),
];

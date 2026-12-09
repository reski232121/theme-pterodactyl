<?php

/*
|--------------------------------------------------------------------------
| Trusted Proxies
|--------------------------------------------------------------------------
|
| When the panel runs behind a reverse proxy (nginx, Traefik, Docker, a load
| balancer or Cloudflare) the request address is the proxy address, not the
| visitor address. The proxies listed here are trusted to report the real
| client address in the X-Forwarded-* headers.
|
| Set TRUSTED_PROXIES in the .env file to a comma separated list of proxy IP
| addresses or CIDR ranges. Use "*" to trust any proxy that connects directly
| to the panel, or "**" to also trust the proxies in front of it.
|
| When the variable is empty, loopback and private network ranges are trusted.
| This covers the common case of a reverse proxy on the same host or network.
| Never trust a public range you do not control, because a visitor can then
| forge the address that the activity log records.
|
*/

$proxies = env('TRUSTED_PROXIES');

$defaults = [
    '127.0.0.1',
    '::1',
    '10.0.0.0/8',
    '172.16.0.0/12',
    '192.168.0.0/16',
];

return [
    'proxies' => match (true) {
        in_array($proxies, ['*', '**'], true) => $proxies,
        is_null($proxies) || trim((string) $proxies) === '' => $defaults,
        default => array_values(array_filter(array_map('trim', explode(',', (string) $proxies)))),
    },
];

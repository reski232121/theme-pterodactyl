<?php

namespace Pterodactyl\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Http\Middleware\TrustProxies as Middleware;

/**
 * Resolves the real client address when the panel runs behind a reverse proxy
 * such as nginx, Traefik or Cloudflare.
 *
 * The proxy list comes from config/trustedproxy.php. Without it every request
 * would be logged with the proxy address (127.0.0.1), not the visitor address.
 */
class TrustProxies extends Middleware
{
    /**
     * The trusted proxies for this application.
     *
     * @var array<int, string>|string|null
     */
    protected $proxies;

    /**
     * The headers that should be used to detect proxies.
     *
     * @var int
     */
    protected $headers = Request::HEADER_X_FORWARDED_FOR
        | Request::HEADER_X_FORWARDED_HOST
        | Request::HEADER_X_FORWARDED_PORT
        | Request::HEADER_X_FORWARDED_PROTO
        | Request::HEADER_X_FORWARDED_PREFIX;

    public function __construct()
    {
        $this->proxies = config('trustedproxy.proxies');
    }
}

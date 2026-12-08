<?php

namespace Pterodactyl\Services\Subdomains;

use Pterodactyl\Models\Server;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class SubdomainService
{
    /**
     * Store the subdomain on the server. When Cloudflare credentials and a base
     * domain are configured, the matching CNAME is created or updated as well.
     *
     * @throws ValidationException
     */
    public function assign(Server $server, ?string $subdomain): void
    {
        $subdomain = is_null($subdomain) ? null : mb_strtolower(trim($subdomain));

        if ($subdomain === '') {
            $subdomain = null;
        }

        if (!is_null($subdomain) && !preg_match('/^[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$/', $subdomain)) {
            throw ValidationException::withMessages(['subdomain' => 'A subdomain may only contain lowercase letters, numbers and hyphens.']);
        }

        if (!is_null($subdomain) && Server::query()
            ->where('subdomain', $subdomain)
            ->whereKeyNot($server->getKey())
            ->exists()) {
            throw ValidationException::withMessages(['subdomain' => 'That subdomain is already used by another server.']);
        }

        $server->forceFill(['subdomain' => $subdomain])->save();

        if (!is_null($subdomain)) {
            $this->syncCloudflare($server, $subdomain);
        }
    }

    /**
     * Create or update a CNAME at Cloudflare when the integration is enabled.
     */
    private function syncCloudflare(Server $server, string $subdomain): void
    {
        $token = config('subdomain.cloudflare_token');
        $zone = config('subdomain.cloudflare_zone');
        $domain = trim((string) config('subdomain.domain'), '.');

        if (empty($token) || empty($zone) || $domain === '') {
            return;
        }

        $name = $subdomain . '.' . $domain;
        $target = config('subdomain.target') ?: $server->node->fqdn;

        try {
            $client = Http::withToken($token)->timeout(8);
            $existing = $client->get("https://api.cloudflare.com/client/v4/zones/{$zone}/dns_records", [
                'type' => 'CNAME',
                'name' => $name,
            ]);

            $record = $existing->successful() ? ($existing->json('result')[0] ?? null) : null;
            $payload = [
                'type' => 'CNAME',
                'name' => $name,
                'content' => $target,
                'proxied' => false,
                'ttl' => 1,
            ];

            if ($record && isset($record['id'])) {
                $client->patch("https://api.cloudflare.com/client/v4/zones/{$zone}/dns_records/{$record['id']}", $payload);
            } else {
                $client->post("https://api.cloudflare.com/client/v4/zones/{$zone}/dns_records", $payload);
            }
        } catch (\Throwable $exception) {
            // The panel keeps the subdomain even if DNS is temporarily
            // unreachable; an administrator can re-save to retry the sync.
            Log::warning("Cloudflare subdomain sync failed for server {$server->id}: {$exception->getMessage()}");
        }
    }
}

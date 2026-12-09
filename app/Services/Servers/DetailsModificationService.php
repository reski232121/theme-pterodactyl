<?php

namespace Pterodactyl\Services\Servers;

use Illuminate\Support\Arr;
use Pterodactyl\Models\Server;
use Pterodactyl\Jobs\RevokeSftpAccessJob;
use Illuminate\Database\ConnectionInterface;
use Pterodactyl\Traits\Services\ReturnsUpdatedModels;

class DetailsModificationService
{
    use ReturnsUpdatedModels;

    /**
     * DetailsModificationService constructor.
     */
    public function __construct(private ConnectionInterface $connection)
    {
    }

    /**
     * Update the details for a single server instance.
     *
     * @throws \Throwable
     */
    public function handle(Server $server, array $data): Server
    {
        return $this->connection->transaction(function () use ($data, $server) {
            $original = $server->user;

            $attributes = [
                'external_id' => Arr::get($data, 'external_id'),
                'owner_id' => Arr::get($data, 'owner_id'),
                'name' => Arr::get($data, 'name'),
                'description' => Arr::get($data, 'description') ?? '',
                'webhook_url' => Arr::get($data, 'webhook_url') ?: null,
            ];

            // A caller that leaves these fields out must not clear the stored value.
            if (array_key_exists('notes', $data)) {
                $attributes['notes'] = Arr::get($data, 'notes');
            }

            if (array_key_exists('tags', $data)) {
                $attributes['tags'] = $this->tags(Arr::get($data, 'tags'));
            }

            $server->forceFill($attributes)->saveOrFail();

            // If the owner_id value is changed we need to revoke any tokens that exist for the server
            // on the Wings instance so that the old owner no longer has any permission to access the
            // websockets.
            if (! $server->refresh()->user->is($original)) {
                RevokeSftpAccessJob::dispatch($original->uuid, $server);
            }

            return $server;
        });
    }

    /**
     * Accept a comma separated tag string and store a clean JSON array.
     */
    private function tags(?string $value): array
    {
        $tags = array_map('trim', explode(',', (string) $value));

        return array_values(array_filter($tags, fn (string $tag) => $tag !== ''));
    }
}

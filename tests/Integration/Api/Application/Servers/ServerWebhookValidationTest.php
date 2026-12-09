<?php

namespace Pterodactyl\Tests\Integration\Api\Application\Servers;

use Pterodactyl\Models\Egg;
use Pterodactyl\Models\Node;
use Pterodactyl\Models\User;
use Illuminate\Http\Response;
use Pterodactyl\Models\Server;
use Pterodactyl\Models\Location;
use Pterodactyl\Models\Allocation;
use Pterodactyl\Repositories\Wings\DaemonServerRepository;
use Pterodactyl\Tests\Integration\Api\Application\ApplicationApiIntegrationTestCase;

class ServerWebhookValidationTest extends ApplicationApiIntegrationTestCase
{
    private const WEBHOOK_URL = 'https://discord.com/api/webhooks/123456789012345678/abcdefghijklmnopqrstuvwxyz0123456789';

    /**
     * Test that a server creation request rejects a webhook that is not a Discord URL.
     */
    public function testCreateRejectsNonDiscordWebhookUrl()
    {
        $this->postJson('/api/application/servers', $this->createPayload([
            'webhook_url' => 'https://example.com/webhook',
        ]))
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonPath('errors.0.meta.source_field', 'webhook_url');
    }

    /**
     * Test that a valid Discord webhook is stored when the server is created.
     */
    public function testCreateStoresDiscordWebhookUrl()
    {
        $service = \Mockery::mock(DaemonServerRepository::class);
        $this->app->instance(DaemonServerRepository::class, $service);

        $service->expects('setServer')
            ->andReturnSelf()
            ->getMock()
            ->expects('create')
            ->andReturnUndefined();

        $this->postJson('/api/application/servers', $this->createPayload([
            'webhook_url' => self::WEBHOOK_URL,
        ]))
            ->assertStatus(Response::HTTP_CREATED);

        $server = Server::query()->orderByDesc('id')->firstOrFail();
        $this->assertSame(self::WEBHOOK_URL, $server->webhook_url);
    }

    /**
     * Test that a details update rejects a webhook that is not a Discord URL.
     */
    public function testUpdateRejectsNonDiscordWebhookUrl()
    {
        $server = $this->createServerModel();

        $this->patchJson("/api/application/servers/{$server->id}/details", [
            'name' => $server->name,
            'user' => $server->owner_id,
            'webhook_url' => 'https://example.com/webhook',
        ])
            ->assertStatus(Response::HTTP_UNPROCESSABLE_ENTITY)
            ->assertJsonPath('errors.0.meta.source_field', 'webhook_url');

        // The API rolls the request back when validation fails, so there is no row to
        // check afterwards. The 422 response with this field is the proof of rejection.
    }

    /**
     * Test that a details update without the webhook field keeps the stored URL.
     */
    public function testUpdateWithoutWebhookUrlKeepsStoredValue()
    {
        $server = $this->createServerModel(['webhook_url' => self::WEBHOOK_URL]);

        $this->patchJson("/api/application/servers/{$server->id}/details", [
            'name' => 'Renamed Server',
            'user' => $server->owner_id,
        ])->assertOk();

        $server->refresh();
        $this->assertSame('Renamed Server', $server->name);
        $this->assertSame(self::WEBHOOK_URL, $server->webhook_url);
    }

    /**
     * Build a valid server creation payload so only the webhook field can fail validation.
     */
    private function createPayload(array $overrides = []): array
    {
        /** @var Egg $egg */
        $egg = Egg::query()
            ->where('author', 'support@pterodactyl.io')
            ->where('name', 'Bungeecord')
            ->firstOrFail();

        /** @var Node $node */
        $node = Node::factory()->create(['location_id' => Location::factory()]);

        /** @var Allocation $allocation */
        $allocation = Allocation::factory()->create(['node_id' => $node->id]);

        /** @var User $user */
        $user = User::factory()->create();

        return array_merge([
            'name' => 'Webhook Test Server',
            'user' => $user->id,
            'egg' => $egg->id,
            'docker_image' => array_values($egg->docker_images)[0],
            'startup' => $egg->startup,
            'environment' => $egg->variables
                ->mapWithKeys(fn ($variable) => [$variable->env_variable => $variable->default_value])
                ->all(),
            'limits' => [
                'memory' => 512,
                'swap' => 0,
                'disk' => 1024,
                'io' => 500,
                'threads' => null,
                'cpu' => 100,
            ],
            'feature_limits' => [
                'databases' => 0,
                'allocations' => 0,
                'backups' => 0,
            ],
            'allocation' => ['default' => $allocation->id],
        ], $overrides);
    }
}

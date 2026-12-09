<?php

namespace Pterodactyl\Tests\Integration\Api\Client\Server;

use Pterodactyl\Models\Permission;
use Pterodactyl\Tests\Integration\Api\Client\ClientApiIntegrationTestCase;

class ServerWebhookVisibilityTest extends ClientApiIntegrationTestCase
{
    private const WEBHOOK_URL = 'https://discord.com/api/webhooks/123456789012345678/abcdefghijklmnopqrstuvwxyz0123456789';

    /**
     * Test that the server owner receives the webhook URL and a subuser receives null.
     */
    public function testWebhookUrlIsOnlyReturnedToTheServerOwner()
    {
        /** @var \Pterodactyl\Models\Server $server */
        [$subuser, $server] = $this->generateTestAccount([Permission::ACTION_SETTINGS_RENAME]);
        $server->update(['webhook_url' => self::WEBHOOK_URL]);

        $this->actingAs($subuser)
            ->getJson("/api/client/servers/$server->uuid")
            ->assertOk()
            ->assertJsonPath('attributes.server_owner', false)
            ->assertJsonPath('attributes.webhook_url', null);

        // The server list must not leak the value either.
        $this->actingAs($subuser)
            ->getJson('/api/client')
            ->assertOk()
            ->assertJsonPath('data.0.attributes.webhook_url', null);

        $this->actingAs($server->user)
            ->getJson("/api/client/servers/$server->uuid")
            ->assertOk()
            ->assertJsonPath('attributes.server_owner', true)
            ->assertJsonPath('attributes.webhook_url', self::WEBHOOK_URL);
    }
}

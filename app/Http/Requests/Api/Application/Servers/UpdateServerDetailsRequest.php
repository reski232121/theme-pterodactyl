<?php

namespace Pterodactyl\Http\Requests\Api\Application\Servers;

use Pterodactyl\Models\Server;
use Pterodactyl\Rules\ValidDiscordWebhookUrl;

class UpdateServerDetailsRequest extends ServerWriteRequest
{
    /**
     * Rules to apply to a server details update request.
     */
    public function rules(): array
    {
        $rules = Server::getRulesForUpdate($this->parameter('server', Server::class));

        return [
            'external_id' => $rules['external_id'],
            'name' => $rules['name'],
            'user' => $rules['owner_id'],
            'description' => array_merge(['nullable'], $rules['description']),
            'webhook_url' => ['nullable', 'string', 'max:500', new ValidDiscordWebhookUrl()],
        ];
    }

    /**
     * Convert the posted data into the correct format that is expected
     * by the application.
     */
    public function validated($key = null, $default = null): array
    {
        return [
            'external_id' => $this->input('external_id'),
            'name' => $this->input('name'),
            'owner_id' => $this->input('user'),
            'description' => $this->input('description'),
            // Keep the stored URL when the field is left out of the request.
            'webhook_url' => $this->has('webhook_url')
                ? ($this->input('webhook_url') ?: null)
                : $this->parameter('server', Server::class)->webhook_url,
        ];
    }

    /**
     * Rename some attributes in error messages to clarify the field
     * being discussed.
     */
    public function attributes(): array
    {
        return [
            'user' => 'User ID',
            'name' => 'Server Name',
        ];
    }
}

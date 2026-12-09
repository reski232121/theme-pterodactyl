<?php

namespace Pterodactyl\Http\Requests\Admin;

use Pterodactyl\Models\Server;
use Illuminate\Support\Collection;

class ServerDetailsFormRequest extends AdminFormRequest
{
    /**
     * Rules to apply to requests for updating a server's details
     * in the Admin CP.
     */
    public function rules(): array
    {
        $rules = Collection::make(
            Server::getRulesForUpdate($this->route()->parameter('server'))
        )->only([
            'external_id',
            'owner_id',
            'name',
            'description',
            'notes',
            'tags',
            'subdomain',
            'webhook_url',
        ])->toArray();

        $rules['description'][] = 'nullable';
        // The form sends a comma separated string. The service turns it into an array.
        $rules['tags'] = ['nullable', 'string', 'max:191'];
        $rules['webhook_url'] = ['nullable', 'string', 'max:500', new \Pterodactyl\Rules\ValidDiscordWebhookUrl()];
        $rules['subdomain'][] = 'regex:/^[a-z0-9]([a-z0-9-]{0,61}[a-z0-9])?$/';

        return $rules;
    }
}

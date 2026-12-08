<?php

namespace Pterodactyl\Http\Requests\Admin\Settings;

use Pterodactyl\Http\Requests\Admin\AdminFormRequest;

class SubdomainSettingsFormRequest extends AdminFormRequest
{
    public function rules(): array
    {
        return [
            'subdomain:domain' => 'nullable|string|max:191|regex:/^[a-zA-Z0-9.-]+$/',
            'subdomain:target' => 'nullable|string|max:191',
            'subdomain:cloudflare_token' => 'nullable|string|max:500',
            'subdomain:cloudflare_zone' => 'nullable|string|max:191',
        ];
    }

    public function attributes(): array
    {
        return [
            'subdomain:domain' => 'Base domain',
            'subdomain:target' => 'CNAME target',
            'subdomain:cloudflare_token' => 'Cloudflare API token',
            'subdomain:cloudflare_zone' => 'Cloudflare zone ID',
        ];
    }
}

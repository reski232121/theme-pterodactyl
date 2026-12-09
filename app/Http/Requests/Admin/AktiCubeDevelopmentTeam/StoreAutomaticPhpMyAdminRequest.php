<?php

namespace Pterodactyl\Http\Requests\Admin\AktiCubeDevelopmentTeam;

class StoreAutomaticPhpMyAdminRequest extends AutomaticPhpMyAdminFormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'url' => 'required|url:https',
            'cookie_name' => 'required|string|max:10|regex:/^[A-Za-z0-9_-]+$/',
            'cookie_domain' => 'required|string|max:191|regex:/^\.?[A-Za-z0-9][A-Za-z0-9.-]*$/',
            'encryption_key' => 'required|string|size:16',
            'encryption_iv' => 'required|string|size:16',
            'one_click_admin_login_enabled' => 'required|boolean',
            'linked_database_host' => 'nullable|integer',
            'phpmyadmin_server_id' => 'required|integer',
        ];
    }
}

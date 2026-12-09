<?php

namespace Pterodactyl\Http\Requests\Admin\AktiCubeDevelopmentTeam;

use Pterodactyl\Models\AutomaticPhpMyAdmin;
use Pterodactyl\Http\Requests\Admin\AdminFormRequest;

abstract class AutomaticPhpMyAdminFormRequest extends AdminFormRequest
{
    /**
     * The base rules only check the length. This adds the strength check so a
     * weak key or IV cannot be saved and later used to encrypt passwords.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            foreach (['encryption_key' => 'encryption key', 'encryption_iv' => 'encryption IV'] as $field => $label) {
                $value = $this->input($field);

                if (is_null($value) || $value === '') {
                    continue;
                }

                if (!AutomaticPhpMyAdmin::isStrongSecret((string) $value)) {
                    $validator->errors()->add($field, sprintf(
                        'The %s must have exactly 16 characters and use at least three of: lowercase, uppercase, numbers, symbols. Do not use a placeholder value.',
                        $label
                    ));
                }
            }
        });
    }
}
